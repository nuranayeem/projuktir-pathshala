<?php

namespace Tests\Site;

use App\Models\AssignmentSubmission;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Payment;
use App\Models\User;
use App\Site\OrderSync;
use App\Site\SiteMail;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Mhquickdev\LicenseClient\Http\Middleware\LicenseCheckMiddleware;
use Tests\TestCase;

/* From the order on the website to the last class: what the student can open, and who gets which email */
class OrderTest extends TestCase
{
    use RefreshDatabase;

    protected $seed = true;

    private User $admin;

    private User $teacher;

    private User $student;

    private array $answer = [];

    protected function setUp(): void
    {
        parent::setUp();
        $this->assertSame('dashboard_test', config('database.connections.mysql.database'));
        $this->withoutMiddleware(LicenseCheckMiddleware::class);
        config(['website.office_email' => '']); // only the emails to the person
        Mail::fake();
        Http::preventStrayRequests();
        Http::fake(['website.test/api/admin/orders/*' => fn () => Http::response($this->answer), '*' => Http::response('', 503)]);
        $this->admin = User::where('role', 'admin')->firstOrFail();
        $this->teacher = User::where('role', 'instructor')->firstOrFail();
        $this->student = User::where('role', 'student')->firstOrFail();
        Enrollment::query()->delete();
        DB::table('site_accounts')->insert(['website_id' => str_repeat('b', 24), 'user_id' => $this->student->id]);
    }

    public function test_the_course_opens_and_closes_with_the_order(): void
    {
        [$logo, $seo] = [$this->makeCourse('Logo Design')->id, $this->makeCourse('SEO')->id];
        Course::find($logo)->topics()->create(['title' => 'Start', 'order' => 0])->lessons()->create(['title' => 'Class', 'video_type' => 'url', 'order' => 0]);

        $this->change('pending', 'confirmed', [$logo, $seo], [$logo, $seo]);
        $this->assertSame(['approved', 'approved'], $this->statuses($logo, $seo));
        $this->actingAs($this->student)->get("/student/courses/$logo/access")->assertOk();

        // SEO is also in another order
        $this->change('confirmed', 'cancelled', [$logo, $seo], [$seo]);
        $this->assertSame(['cancelled', 'approved'], $this->statuses($logo, $seo));
        $this->actingAs($this->student)->get("/student/courses/$logo/access")->assertNotFound();

        $this->change('cancelled', 'confirmed', [$logo], [$logo, $seo]);
        $this->assertSame(['approved', 'approved'], $this->statuses($logo, $seo));
        $this->change('confirmed', 'pending', [$logo], [$seo]);
        $this->assertSame(['cancelled', 'approved'], $this->statuses($logo, $seo));
    }

    public function test_an_order_never_closes_what_it_did_not_open(): void
    {
        $logo = $this->makeCourse('Logo Design')->id;
        $enrollment = Enrollment::create(['user_id' => $this->student->id, 'course_id' => $logo, 'status' => 'completed', 'enrolled_at' => now()]);

        $this->change('pending', 'cancelled', [$logo], []); // was never paid
        $this->change('cancelled', 'cancelled', [$logo], []); // pressed twice
        $this->change('pending', 'confirmed', [$logo], [$logo]);
        $this->assertSame(['completed'], $this->statuses($logo));

        $payment = Payment::forceCreate(['enrollment_id' => $enrollment->id, 'amount' => 10, 'payment_method' => 'offline', 'status' => 'completed']);
        $enrollment->update(['payment_id' => $payment->id]);
        $this->change('confirmed', 'cancelled', [$logo], []); // paid here in the dashboard
        $this->assertSame(['completed'], $this->statuses($logo));

        // The admin closed it under "Enrollments": the next visit does not open it again
        OrderSync::without(fn () => $enrollment->update(['status' => 'cancelled'])); // with the website: SyncTest
        $this->website('/api/site/accounts/'.str_repeat('b', 24), ['isNew' => false, 'role' => 'student', 'name' => 'S', 'email' => 's@company.com', 'phone' => '01733662435', 'courses' => [$logo]])->assertOk();
        $this->assertSame(['cancelled'], $this->statuses($logo));
    }

    public function test_the_student_gets_an_email_about_every_step_of_the_order(): void
    {
        $logo = $this->makeCourse('Logo Design')->id;
        $order = ['number' => 'PP-7', 'name' => 'Rahim', 'phone' => '01733662435', 'email' => 'rahim@company.com', 'courses' => ['Logo Design (online)'],
            'total' => 4990, 'method' => 'cash', 'status' => 'pending', 'account' => str_repeat('b', 24), 'courseIds' => [$logo]];

        $this->website('/api/site/orders', $order)->assertOk();
        $this->assertMail('order-pending', ['Rahim', 'Logo Design (online)', 'PP-7', '৳4,990', 'Cash at the campus', 'http://website.test/orders']);
        $this->assertDatabaseMissing('enrollments', ['course_id' => $logo]);

        // Paid online or free: open at once
        $this->website('/api/site/orders', ['status' => 'confirmed', 'method' => 'eps', 'language' => 'bn'] + $order)->assertOk();
        $this->assertMail('order-confirmed', ['আপনার কোর্স চালু হয়েছে', 'অনলাইন (EPS)', 'http://website.test/dashboard?page=my-courses']);
        $this->assertSame(['approved'], $this->statuses($logo));

        Mail::fake();
        $this->change('pending', 'confirmed', [$logo], [$logo]);
        $this->assertMail('order-confirmed', ['Your course is open', 'PP-1', 'Course '.$logo]);
        $this->change('confirmed', 'confirmed', [$logo], [$logo]);
        $this->change('confirmed', 'pending', [$logo], []);
        Mail::assertSent(SiteMail::class, 1);
        $this->change('pending', 'cancelled', [$logo], []);
        $this->assertMail('order-cancelled', ['Your order is cancelled', 'http://website.test/contact']);
        Mail::assertSent(SiteMail::class, 2);
    }

    public function test_a_teacher_gets_an_email_after_the_approval(): void
    {
        $this->teacher->update(['is_approved' => false, 'email' => 'rahim@company.com']);
        Mail::assertNothingSent();
        $this->actingAs($this->admin)->post("/admin/instructors/{$this->teacher->id}/approve")->assertRedirect();
        $this->assertMail('teacher-approved', [$this->teacher->name, 'http://website.test/dashboard']);
        $this->teacher->refresh()->update(['name' => 'Other']); // only for the approval
        Mail::assertSent(SiteMail::class, 1);
    }

    public function test_all_classes_come_before_the_quiz(): void
    {
        $course = $this->makeCourse('Logo Design');
        $topic = $course->topics()->create(['title' => 'Start', 'order' => 0]);
        $lessons = array_map(fn ($i) => $topic->lessons()->create(['title' => "Class $i", 'video_type' => 'url', 'order' => $i]), [0, 1]);
        $quiz = $topic->quizzes()->create(['title' => 'Quiz', 'passing_score' => 60, 'order' => 0]);
        $task = $topic->assignments()->create(['title' => 'Task', 'order' => 0]);
        $this->change('pending', 'confirmed', [$course->id], [$course->id]);

        $this->actingAs($this->student);
        $url = "/student/courses/{$course->id}";
        $open = fn ($lesson) => $this->postJson("$url/lesson/load", ['course_id' => $course->id, 'lesson_id' => $lesson->id]);
        $complete = fn ($lesson) => $this->postJson("$url/lesson/complete", ['course_id' => $course->id, 'lesson_id' => $lesson->id])->assertOk();

        $open($lessons[1])->assertForbidden();
        $complete($lessons[0])->assertJsonPath('next_item', ['item_id' => $lessons[1]->id, 'type' => 'lesson']);
        $this->postJson("$url/quiz/{$quiz->id}/load")->assertForbidden();
        $open($lessons[1])->assertOk();
        $complete($lessons[1])->assertJsonPath('next_item', ['item_id' => $quiz->id, 'type' => 'quiz']);
        $this->postJson("$url/quiz/{$quiz->id}/load")->assertOk();
        $this->postJson("$url/assignment/{$task->id}/load")->assertForbidden();

        $this->assertSame([0, 0], [$quiz->fresh()->order, $task->fresh()->order]); // only while a student looks
    }

    public function test_the_student_sees_the_feedback_of_the_teacher(): void
    {
        $course = $this->makeCourse('Logo Design');
        $task = $course->topics()->create(['title' => 'Start', 'order' => 0])->assignments()->create(['title' => 'Task', 'order' => 0]);
        $this->change('pending', 'confirmed', [$course->id], [$course->id]);
        $work = AssignmentSubmission::create(['user_id' => $this->student->id, 'assignment_id' => $task->id, 'submission_text' => 'Mine', 'submitted_at' => now(),
            'enrollment_id' => Enrollment::where('course_id', $course->id)->value('id'), 'status' => 'pending']);

        $page = "/instructor/assignments/submissions/{$work->id}";
        $this->actingAs($this->teacher)->put($page, ['status' => 'graded', 'grade' => 90, 'feedback' => 'Use more space'])->assertSessionHasNoErrors();
        $this->assertSame('Use more space', $work->fresh()->instructor_notes);
        $this->get($page)->assertOk()->assertSee('Use more space');

        $html = $this->actingAs($this->student)->postJson("/student/courses/{$course->id}/assignment/{$task->id}/load")->assertOk()->json('html');
        $this->assertStringContainsString('Use more space', $html);
    }

    /* The admin changes an order, and the website answers */
    private function change(string $before, string $after, array $ordered, array $confirmed): void
    {
        $this->answer = ['before' => $before, 'courses' => $confirmed, 'item' => [
            'user' => str_repeat('b', 24), 'number' => 'PP-1', 'name' => 'Rahim', 'email' => 'rahim@company.com', 'total' => 500, 'status' => $after,
            'payment' => ['method' => 'cash'], 'items' => array_map(fn ($id) => ['courseId' => $id, 'title' => "Course $id", 'mode' => 'online'], $ordered),
        ]];
        $this->actingAs($this->admin)->put('/admin/website/orders/'.str_repeat('a', 24), ['status' => $after])->assertRedirect();
    }

    private function assertMail(string $kind, array $texts): void
    {
        Mail::assertSent(SiteMail::class, function ($mail) use ($kind, $texts) {
            if ($mail->kind !== $kind || ! $mail->hasTo('rahim@company.com')) {
                return false;
            }
            foreach ($texts as $text) {
                $mail->assertSeeInHtml($text);
                $mail->assertSeeInText($text);
            }

            return true;
        });
    }

    private function statuses(int ...$courses): array
    {
        return array_map(fn ($id) => Enrollment::where(['user_id' => $this->student->id, 'course_id' => $id])->value('status'), $courses);
    }

    private function website(string $address, array $data)
    {
        return $this->withHeader('X-Dashboard-Key', config('website.key'))->postJson($address, $data);
    }

    private function makeCourse(string $title): Course
    {
        return Course::create(['instructor_id' => $this->teacher->id, 'title' => $title, 'pricing_model' => 'paid', 'status' => 'published', 'visibility' => 'public']);
    }
}
