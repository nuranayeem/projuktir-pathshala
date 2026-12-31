<?php

namespace Tests\Site;

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\User;
use App\Site\Batch;
use App\Site\OrderedCourses;
use App\Site\Roll;
use App\Site\SiteDetail;
use App\Site\SiteMail;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Mhquickdev\LicenseClient\Http\Middleware\LicenseCheckMiddleware;
use Tests\TestCase;

/* The batches of the courses and the roll numbers of the students */
class BatchTest extends TestCase
{
    use RefreshDatabase;

    protected $seed = true;

    private User $admin;

    private User $teacher;

    protected function setUp(): void
    {
        parent::setUp();
        $this->assertSame('dashboard_test', config('database.connections.mysql.database'));
        $this->withoutMiddleware(LicenseCheckMiddleware::class);
        Mail::fake();
        Http::preventStrayRequests();
        Http::fake(['*' => Http::response('', 503)]);
        Carbon::setTestNow('2026-12-29 12:00:00');
        $this->admin = User::where('role', 'admin')->firstOrFail();
        $this->teacher = User::where('role', 'instructor')->firstOrFail();
        Enrollment::query()->delete();
        DB::table('site_rolls')->delete();
        DB::table('site_numbers')->update(['last' => 25]);
    }

    public function test_the_first_paid_course_gives_one_roll_for_ever(): void
    {
        [$web, $seo, $free] = [$this->makeCourse('Web'), $this->makeCourse('SEO', 'video'), $this->makeCourse('Free', 'video', 'free')];
        [$rahim, $karim, $salma] = [$this->makeStudent('Rahim'), $this->makeStudent('Karim'), $this->makeStudent('Salma')];

        $this->enrol($karim, $free);
        $pending = Enrollment::create(['user_id' => $salma->id, 'course_id' => $web->id, 'status' => 'pending']);
        $this->assertNull(Roll::of($karim->id));
        $this->assertNull(Roll::of($salma->id));

        $this->enrol($rahim, $web);
        $this->assertSame('PPI-12260026', Roll::of($rahim->id));
        $this->enrol($rahim, $seo); // one roll for all courses
        $this->assertSame('PPI-12260026', Roll::of($rahim->id));

        OrderedCourses::close($rahim, [$web->id, $seo->id]);
        $rahim->forceDelete();
        Carbon::setTestNow('2026-12-31 20:00:00'); // January in Dhaka
        $pending->update(['status' => 'approved', 'enrolled_at' => now()]);
        $this->assertSame('PPI-01270027', Roll::of($salma->id)); // the serial goes on, and no number is used again
        Roll::giveMissing();
        $this->assertSame('PPI-01270027', Roll::of($salma->id));
    }

    public function test_the_students_we_had_get_their_rolls_by_date(): void
    {
        $web = $this->makeCourse('Web');
        [$late, $early] = [$this->makeStudent('Late'), $this->makeStudent('Early')];
        Enrollment::withoutEvents(function () use ($web, $late, $early) {
            $this->enrol($late, $web, '2026-11-20');
            $this->enrol($early, $web, '2026-10-05');
        });
        Roll::giveMissing();
        $this->assertSame(['PPI-10260026', 'PPI-11260027'], [Roll::of($early->id), Roll::of($late->id)]);
    }

    public function test_the_code_of_a_course_makes_the_first_batch(): void
    {
        SiteDetail::store('course', ($web = $this->makeCourse('Web Design'))->id, ['type' => 'live', 'months' => 3]);
        $student = $this->makeStudent('Old');
        $this->enrol($student, $web, '2026-12-01');
        $empty = $this->makeCourse('Logo Design', 'offline');
        $video = $this->makeCourse('SEO Videos', 'video');

        $page = $this->actingAs($this->admin)->get('/admin/website/batches')->assertOk()->assertSee('Web Design')->assertSee('Logo Design');
        $page->assertDontSee('SEO Videos');
        $this->put("/admin/website/batches/codes/{$web->id}", ['code' => 'a b'])->assertSessionHasErrors('code');
        $this->put("/admin/website/batches/codes/{$video->id}", ['code' => 'SEO'])->assertNotFound();
        $this->put("/admin/website/batches/codes/{$web->id}", ['code' => 'web'])->assertSessionHasNoErrors();
        $this->put("/admin/website/batches/codes/{$empty->id}", ['code' => 'WEB'])->assertSessionHasErrors('code');
        $this->put("/admin/website/batches/codes/{$empty->id}", ['code' => 'LOG'])->assertSessionHasNoErrors();

        $first = Batch::firstWhere('name', 'WEB-01');
        $this->assertSame(['running', '2026-12-01', '2027-02-28', 1], [$first->state(), $first->starts_on->toDateString(), $first->ends_on->toDateString(), $first->taken]);
        $this->assertSame('draft', Batch::firstWhere('name', 'WEB-02')->state()); // the next one
        $this->assertSame('offline', Batch::firstWhere('name', 'LOG-01')->mode);
        $this->get('/admin/website/batches')->assertOk()->assertSee('WEB-01');

        // A code that was used stays, a mistake in the first minutes does not
        $this->assertFalse(Batch::setCode($web->id, 'WWW'));
        $this->assertTrue(Batch::setCode($empty->id, 'LOGO'));
        $this->assertSame('LOGO-01', Batch::where('course_id', $empty->id)->value('name'));
    }

    public function test_online_and_offline_count_together_and_the_dates_make_the_state(): void
    {
        $web = $this->makeCourse('Web');
        SiteDetail::store('course', $web->id, ['type' => 'live', 'days' => 7]);
        Batch::setCode($web->id, 'WEB');
        $this->actingAs($this->admin);

        $form = ['course_id' => $web->id, 'mode' => 'offline', 'status' => 'open', 'starts_on' => '2027-01-16', 'days' => ['6', '1'], 'time_from' => '20:30', 'time_to' => '22:00', 'seats' => 2];
        $this->post('/admin/website/batches', ['seats' => ''] + $form)->assertSessionHasErrors('seats');
        $this->post('/admin/website/batches', ['time_to' => ''] + $form)->assertSessionHasErrors('time_to');
        $this->post('/admin/website/batches', ['ends_on' => '2027-01-01'] + $form)->assertSessionHasErrors('ends_on');
        $this->post('/admin/website/batches', $form)->assertSessionHasNoErrors();

        $batch = Batch::firstWhere('name', 'WEB-02');
        $this->assertSame('2027-01-22', $batch->ends_on->toDateString()); // 7 days
        $this->assertSame(['bn' => 'শনি, সোম · রাত ৮:৩০ – রাত ১০:০০', 'en' => 'Sat, Mon · 8:30 PM – 10:00 PM'], $batch->time());
        $this->assertSame('open', $batch->state());
        foreach (['', '/create', "/{$batch->id}", "/{$batch->id}/edit", '/open', '/students', '/students?only=none'] as $page) {
            $this->get("/admin/website/batches$page")->assertOk();
        }

        Carbon::setTestNow('2027-01-16 01:00:00');
        $this->assertSame('running', $batch->fresh()->state());
        Batch::prepareNext();
        Batch::prepareNext();
        $this->assertSame(['WEB-01', 'WEB-02', 'WEB-03'], Batch::orderBy('number')->pluck('name')->all());
        $next = Batch::firstWhere('name', 'WEB-03');
        $this->assertSame(['draft', 'offline', 2, '20:30', null], [$next->state(), $next->mode, $next->seats, $next->time_from, $next->starts_on]);
        Carbon::setTestNow('2027-01-23 01:00:00');
        $this->assertSame('finished', $batch->fresh()->state());

        // Only a draft can go, and nobody saw its number
        $this->delete("/admin/website/batches/{$batch->id}")->assertRedirect();
        $this->delete("/admin/website/batches/{$next->id}")->assertRedirect();
        $this->assertSame(['WEB-01', 'WEB-02'], Batch::orderBy('number')->pluck('name')->all());
        $this->assertSame('WEB-03', Batch::add($web->id, ['mode' => 'online', 'status' => 'draft', 'days' => []])->name);
    }

    public function test_a_student_gets_the_ordered_batch_or_the_next_open_one(): void
    {
        $web = $this->makeCourse('Web');
        Batch::setCode($web->id, 'WEB');
        $online = $this->open($web, 'online', 1);
        $offline = $this->open($web, 'offline', 5);
        $students = array_map(fn ($i) => $this->makeStudent("Student $i"), range(0, 5));
        $order = fn ($student, $mode, $batch = null) => OrderedCourses::open($student, [$web->id], [['courseId' => $web->id, 'mode' => $mode, 'batch' => $batch]]);

        $order($students[0], 'online', $online->name);
        $this->assertSame($online->name, $this->batchOf($students[0], $web));
        $this->assertSame('draft', Batch::where('mode', 'online')->orderByDesc('number')->first()->state()); // full: the next one is prepared
        $order($students[1], 'online', $online->name); // full, and no other one is open
        $this->assertNull($this->batchOf($students[1], $web));

        $second = $this->open($web, 'online', 5);
        $order($students[2], 'online', $online->name);
        $this->assertSame($second->name, $this->batchOf($students[2], $web));
        $order($students[3], 'offline');
        $this->assertSame($offline->name, $this->batchOf($students[3], $web));
        $this->enrol($students[4], $web); // by the admin: nobody knows if online or offline
        $this->assertNull($this->batchOf($students[4], $web));

        // Cancelled: the seat is free
        OrderedCourses::close($students[0], [$web->id]);
        $this->assertNull($this->batchOf($students[0], $web));
        $order($students[1], 'online', $online->name);
        $this->assertSame($online->name, $this->batchOf($students[1], $web));

        // The admin moves a student, but not into a full batch
        $this->actingAs($this->admin)->get('/admin/website/batches/students?only=none')->assertOk()->assertSee('Student 4')->assertDontSee('Student 3');
        $move = fn ($student, $batch) => $this->put("/admin/website/batches/students/{$student->id}/{$web->id}", ['batch_id' => $batch->id]);
        $move($students[4], $online)->assertRedirect();
        $this->assertNull($this->batchOf($students[4], $web));
        $move($students[4], $offline)->assertRedirect();
        $this->assertSame($offline->name, $this->batchOf($students[4], $web));
        $other = $this->makeCourse('Other');
        Batch::setCode($other->id, 'OTH');
        $move($students[4], $this->open($other, 'online', 5))->assertSessionHasErrors('batch_id');
        $roll = Roll::of($students[4]->id);
        $this->get("/admin/website/batches/students?search=$roll")->assertOk()->assertSee('Student 4')->assertDontSee('Student 3');
        $this->get("/admin/website/batches/{$offline->id}")->assertOk()->assertSee($roll)->assertDontSee('Student 1');
    }

    public function test_everybody_sees_the_roll_and_batch_on_the_own_pages(): void
    {
        $web = $this->makeCourse('Web');
        Batch::setCode($web->id, 'WEB');
        $batch = $this->open($web, 'online', 5);
        $student = $this->makeStudent('Rahim');
        $this->enrol($student, $web);
        $roll = Roll::of($student->id);

        foreach (['/student/dashboard', '/student/my-courses'] as $page) {
            $this->actingAs($student)->get($page)->assertOk()->assertSee($roll)->assertSee($batch->name);
        }
        $this->actingAs($this->makeStudent('New'))->get('/student/dashboard')->assertOk()
            ->assertSee('You get it when your first paid course is confirmed')->assertDontSee('PPI-');
        $this->get('/instructor/batches')->assertForbidden();

        $this->actingAs($this->teacher)->get('/instructor/dashboard')->assertOk()->assertSee('/instructor/batches', false);
        $this->get('/instructor/batches')->assertOk()->assertSee($roll)->assertSee($batch->name)->assertDontSee('WEB-01'); // a draft
        $this->get('/instructor/batches?search='.urlencode($student->email))->assertOk()->assertDontSee($roll);
        $other = User::factory()->create(['role' => 'instructor', 'is_approved' => true]);
        $this->actingAs($other)->get("/instructor/batches?batch={$batch->id}")->assertOk()->assertDontSee($roll)->assertDontSee($batch->name);

        foreach (['/admin/students?search=Rahim', "/admin/students/{$student->id}", '/admin/enrollments'] as $page) {
            $this->actingAs($this->admin)->get($page)->assertOk()->assertSee($roll);
        }
    }

    public function test_the_website_and_the_emails_have_the_batch(): void
    {
        $web = $this->makeCourse('Web');
        SiteDetail::store('course', $web->id, ['type' => 'live', 'days' => 7]);
        $this->makeCourse('No Code');
        $student = $this->makeStudent('Rahim');
        DB::table('site_accounts')->insert(['website_id' => str_repeat('b', 24), 'user_id' => $student->id]);
        $courses = fn () => collect($this->getJson('/api/site-content')->assertOk()->json('courses'))->keyBy('title');

        Batch::setCode($web->id, 'WEB');
        $this->assertSame([], $courses()['Web']['batches']); // only a draft: no admission
        $this->assertSame(7, $courses()['Web']['days']);
        $this->assertArrayNotHasKey('batches', $courses()['No Code']);
        $batch = $this->open($web, 'online', 1);
        $sent = $courses()['Web']['batches'];
        $this->assertSame([['WEB-02', 'online', 'open', 1, 1]], array_map(fn ($one) => [$one['name'], $one['mode'], $one['status'], $one['seats'], $one['seatsLeft']], $sent));
        $this->assertSame('16 January 2027', $sent[0]['startDate']['en']);

        $order = ['number' => 'PP-7', 'name' => 'Rahim', 'phone' => '01733662435', 'email' => 'rahim@company.com', 'courses' => ['Web (online, WEB-02)'],
            'total' => 4990, 'method' => 'cash', 'status' => 'pending', 'account' => str_repeat('b', 24), 'courseIds' => [$web->id],
            'places' => [['courseId' => $web->id, 'mode' => 'online', 'batch' => 'WEB-02']]];
        $send = fn (array $more) => $this->withHeader('X-Dashboard-Key', config('website.key'))->postJson('/api/site/orders', $more + $order)->assertOk();
        $rows = fn (string $kind) => Mail::sent(SiteMail::class, fn ($mail) => $mail->kind === $kind)->last();

        $send([]);
        $rows('order-pending')->assertSeeInHtml('Batch')->assertSeeInHtml('WEB-02 (16 January 2027)')->assertDontSeeInHtml('Roll number');
        $send(['status' => 'confirmed', 'method' => 'eps', 'language' => 'bn']);
        $rows('order-confirmed')->assertSeeInHtml('WEB-02 (১৬ জানুয়ারি ২০২৭)')->assertSeeInHtml('রোল নম্বর')->assertSeeInText(Roll::of($student->id));
        $this->assertSame($batch->name, $this->batchOf($student, $web));
        $this->assertSame('full', $courses()['Web']['batches'][0]['status']);
    }

    public function test_new_batch_auto_codes_course_and_empty_upcoming_or_open_batch_can_be_deleted(): void
    {
        $figma = $this->makeCourse('Figma UI Design');
        $this->actingAs($this->admin);

        // Creating a batch without pre-setting a code auto-assigns one without creating an extra draft
        $this->post('/admin/website/batches', [
            'course_id' => $figma->id,
            'mode' => 'offline',
            'status' => 'upcoming',
            'starts_on' => '2027-01-10',
            'days' => ['6', '1'],
            'time_from' => '14:00',
            'time_to' => '15:00',
            'seats' => 25,
        ])->assertRedirect('/admin/website/batches');

        $batch = Batch::where('course_id', $figma->id)->first();
        $this->assertNotNull($batch);
        $this->assertSame(1, Batch::where('course_id', $figma->id)->count());
        $this->assertSame('FIG-01', $batch->name);
        $this->assertSame('upcoming', $batch->state());
        $this->assertTrue($batch->canDelete());

        // An upcoming batch with 0 students can be deleted directly
        $this->delete("/admin/website/batches/{$batch->id}")->assertRedirect('/admin/website/batches');
        $this->assertSame(0, Batch::where('course_id', $figma->id)->count());

        // An open batch with 0 students can also be deleted, and reuses number 01
        $open = $this->open($figma, 'online', 20);
        $this->assertSame('FIG-01', $open->name);
        $this->assertTrue($open->canDelete());
        $this->delete("/admin/website/batches/{$open->id}")->assertRedirect('/admin/website/batches');
        $this->assertSame(0, Batch::where('course_id', $figma->id)->count());
    }

    private function open(Course $course, string $mode, int $seats): Batch
    {
        return Batch::add($course->id, ['mode' => $mode, 'status' => 'open', 'days' => [6], 'starts_on' => '2027-01-16', 'ends_on' => '2027-02-15', 'seats' => $seats])->fresh();
    }

    private function batchOf(User $student, Course $course): ?string
    {
        return Batch::ofStudent($student->id)->get($course->id)?->name;
    }

    private function enrol(User $student, Course $course, ?string $date = null): Enrollment
    {
        return Enrollment::create(['user_id' => $student->id, 'course_id' => $course->id, 'status' => 'approved', 'enrolled_at' => $date ?? now()]);
    }

    private function makeStudent(string $name): User
    {
        return User::factory()->create(['name' => $name, 'role' => 'student']);
    }

    private function makeCourse(string $title, string $type = 'live', string $pricing = 'paid'): Course
    {
        $course = Course::create(['instructor_id' => $this->teacher->id, 'title' => $title, 'pricing_model' => $pricing, 'status' => 'published', 'visibility' => 'public']);
        SiteDetail::store('course', $course->id, ['type' => $type]);

        return $course;
    }
}
