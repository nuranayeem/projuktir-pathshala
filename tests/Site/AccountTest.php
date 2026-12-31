<?php

namespace Tests\Site;

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Notification;
use Mhquickdev\LicenseClient\Http\Middleware\LicenseCheckMiddleware;
use Tests\TestCase;

/* Students and teachers of the website come to their dashboard, signed in */
class AccountTest extends TestCase
{
    use RefreshDatabase;

    private const URL = '/api/site/accounts/abcdefabcdefabcdefabcdef';

    protected $seed = true;

    protected function setUp(): void
    {
        parent::setUp();
        Http::preventStrayRequests();
        $this->assertSame('dashboard_test', config('database.connections.mysql.database'));
        $this->withoutMiddleware(LicenseCheckMiddleware::class);
        Notification::fake();
    }

    public function test_only_the_website_may_ask(): void
    {
        $this->postJson(self::URL, $this->person())->assertUnauthorized();
        $this->withHeader('X-Dashboard-Key', 'wrong')->postJson(self::URL, $this->person())->assertUnauthorized();
        $this->assertFalse(User::where('email', 'new@example.com')->exists());
    }

    public function test_a_student_comes_to_the_student_dashboard_once(): void
    {
        $course = Course::create(['instructor_id' => User::where('role', 'instructor')->value('id'), 'title' => 'Logo Design', 'pricing_model' => 'free', 'status' => 'published', 'visibility' => 'public']);
        $address = $this->open(['courses' => [$course->id, 99999]])->assertOk()->assertJson(['status' => 'active'])->json('address');
        $this->open(['isNew' => false, 'courses' => [$course->id]])->assertOk(); // again: nothing twice
        $user = User::where('email', 'new@example.com')->sole();
        $this->assertSame(1, Enrollment::where('user_id', $user->id)->where('status', 'approved')->count());

        $this->get($address)->assertRedirect(route('student.dashboard'));
        $this->assertAuthenticatedAs($user);
        foreach (['/student/dashboard', '/student/my-courses', '/student/settings'] as $page) {
            $this->get($page)->assertOk();
        }
        $this->get('/student/my-courses')->assertSee('Logo Design');
        $this->get('/instructor/dashboard')->assertStatus(403);
        $this->get('/logout')->assertRedirect('http://website.test/sign-in?mode=out');
        $this->assertGuest();

        $this->get($address)->assertRedirect('http://website.test/sign-in'); // used
        $this->assertGuest();
    }

    public function test_the_website_shows_the_picture_of_the_dashboard(): void
    {
        config(['app.url' => 'https://public.test']);
        $photo = fn () => $this->withHeader('X-Dashboard-Key', 'only-for-the-tests-only-for-the-tests')->postJson(self::URL.'/photo')->assertOk()->json('photo');
        $this->postJson(self::URL.'/photo')->assertUnauthorized();
        $this->assertNull($photo()); // no such account
        $this->open()->assertOk();
        $this->assertSame('https://public.test/assets/front/img/home-1/courses/client-01.png', $photo());
        User::where('email', 'new@example.com')->update(['profile_photo' => 'profiles/me.png']);
        $this->assertSame('https://public.test/storage/profiles/me.png', $photo());
    }

    public function test_an_address_can_open_another_page_of_the_dashboard(): void
    {
        $go = function (string $query) {
            $isNew = ! User::where('email', 'new@example.com')->exists();

            return $this->get($this->open(['isNew' => $isNew])->json('address').$query);
        };
        $go('?page=my-courses')->assertRedirect(route('student.my-courses'));
        $go('?page=certificates')->assertRedirect(route('student.certificates'));
        $go('?page=settings')->assertRedirect(route('student.settings'));
        foreach (['?page=https://other.test', '?page=admin.dashboard', '?page[]=settings', '?page='] as $wrong) {
            $go($wrong)->assertRedirect(route('student.dashboard'));
        }
    }

    public function test_a_class_can_be_completed_without_playing_the_video(): void
    {
        $teacher = User::where('role', 'instructor')->value('id');
        [$mine, $other] = array_map(function (string $title) use ($teacher) {
            $course = Course::create(['instructor_id' => $teacher, 'title' => $title, 'pricing_model' => 'paid', 'status' => 'published', 'visibility' => 'public']);

            return [$course->id, $course->topics()->create(['title' => 'Start', 'order' => 0])->lessons()->create(['title' => 'Class', 'video_type' => 'url', 'order' => 0])->id];
        }, ['Logo Design', 'Other course']);
        $this->get($this->open(['courses' => [$mine[0]]])->json('address'));

        $this->get("/student/courses/{$mine[0]}/access")->assertOk()->assertSee('#video-player-container .video-js', false);
        $complete = fn ($course, $lesson) => $this->postJson("/student/courses/$course/lesson/complete", ['course_id' => $course, 'lesson_id' => $lesson]);
        $complete($other[0], $other[1])->assertNotFound(); // not bought
        $complete($mine[0], $other[1])->assertNotFound();
        $this->assertDatabaseCount('lesson_progress', 0);
        $complete($mine[0], $mine[1])->assertOk();
        $this->assertDatabaseHas('lesson_progress', ['lesson_id' => $mine[1], 'is_completed' => true]);
    }

    public function test_the_wishlist_of_the_website_is_in_the_dashboard(): void
    {
        $list = 'website.test/api/admin/users/abcdefabcdefabcdefabcdef/wishlist';
        $answers = [['items' => []], ['items' => [['id' => 26, 'title' => 'Logo <Design>', 'image' => '/logo.png', 'mentor' => ['bn' => 'ক', 'en' => 'Karim'], 'price' => 700, 'oldPrice' => 900]]]];
        Http::fake([
            "$list/26" => Http::response([]),
            $list => Http::sequence()->push($answers[0])->push($answers[1])->pushStatus(503),
        ]);
        $this->get('/student/wishlist')->assertRedirect(); // not signed in
        $this->get($this->open()->json('address'));

        $this->get('/student/my-courses')->assertSee('/student/wishlist"', false);
        $this->get('/student/wishlist')->assertOk()->assertSee('Your wishlist is empty');
        $this->get('/student/wishlist')->assertOk()->assertSee('Logo <Design>')->assertSee('৳700')
            ->assertSee('http://website.test/courses/26')->assertSee('Karim');
        $this->get('/student/wishlist')->assertOk()->assertSee('can not be shown right now');
        $this->delete('/student/wishlist/26')->assertRedirect(route('student.wishlist'));
        Http::assertSent(fn ($request) => $request->method() === 'DELETE' && str_ends_with($request->url(), '/wishlist/26')
            && $request->hasHeader('X-Dashboard-Key'));

        $this->actingAs(User::where('role', 'instructor')->first())->get('/student/wishlist')->assertForbidden();
    }

    public function test_an_address_only_works_for_a_minute(): void
    {
        $address = $this->open()->json('address');
        $this->travel(61)->seconds();
        $this->get($address)->assertRedirect('http://website.test/sign-in');
        $this->assertGuest();
    }

    public function test_a_teacher_waits_for_the_admin(): void
    {
        $teacher = ['role' => 'teacher', 'subject' => 'Design', 'experience' => '1 – 3 years'];
        $this->open(['isVerified' => false] + $teacher)->assertOk()->assertExactJson(['status' => 'pending', 'reason' => '', 'address' => null]);
        $user = User::where('email', 'new@example.com')->sole();

        $admin = User::where('email', 'admin@eduex.com')->first();
        $this->actingAs($admin)->get('/admin/instructors/pending')->assertSee('new@example.com');
        $this->post("/admin/instructors/{$user->id}/reject", ['reason' => 'No experience']);
        $this->open(['isVerified' => false] + $teacher)->assertJson(['status' => 'rejected', 'reason' => 'No experience', 'address' => null]);
        $this->assertStringContainsString('/site-door/', $this->open($teacher)->assertJson(['status' => 'rejected'])->json('address'));

        $this->actingAs($admin)->post("/admin/instructors/{$user->id}/approve");
        $address = $this->open($teacher)->assertJson(['status' => 'active'])->json('address');
        $this->get($address)->assertRedirect(route('instructor.dashboard')); // in place of the admin
        $this->assertAuthenticatedAs($user);
        $this->get('/instructor/dashboard')->assertOk();
        $this->get('/instructor/courses/create')->assertOk();
        $this->get('/admin/dashboard')->assertStatus(403);
    }

    public function test_an_account_of_somebody_else_is_not_taken_over(): void
    {
        foreach (['admin@eduex.com', 'instructor@eduex.com', 'student@eduex.com'] as $email) {
            $this->open(['email' => $email])->assertConflict();
        }
        $this->open()->assertOk();
        User::where('email', 'new@example.com')->update(['role' => 'admin']);
        $this->open(['isNew' => false])->assertNotFound(); // the staff only signs in at /ppi-admin
    }

    public function test_who_the_admin_added_signs_in_on_the_website(): void
    {
        $this->postJson('/api/site/sign-in', ['email' => 'x@example.com', 'password' => 'secret-1'])->assertUnauthorized();
        $ask = fn (string $email, string $password = 'secret-1') => $this->withHeader('X-Dashboard-Key', config('website.key'))
            ->postJson('/api/site/sign-in', ['email' => $email, 'password' => $password]);
        $admin = User::where('email', 'admin@eduex.com')->first();
        $this->actingAs($admin)->post('/admin/instructors', [
            'name' => 'Added', 'email' => 'added@example.com', 'password' => 'secret-1', 'password_confirmation' => 'secret-1',
        ])->assertSessionHasNoErrors();
        $user = User::where('email', 'added@example.com')->sole();

        $ask('added@example.com', 'wrong-1')->assertExactJson(['status' => 'wrong']);
        $ask('nobody@example.com')->assertExactJson(['status' => 'wrong']);
        $address = $ask('added@example.com')->assertJson(['status' => 'active', 'user' => ['role' => 'teacher']])->json('address');
        $this->get($address)->assertRedirect(route('instructor.dashboard'));
        $this->assertAuthenticatedAs($user);
        $this->get('/instructor/dashboard')->assertOk();

        $user->update(['is_approved' => false]);
        $this->get($ask('added@example.com')->json('address'))->assertRedirect(route('instructor.dashboard'));
        $this->get('/instructor/dashboard')->assertRedirect(route('instructor.application'));
        $user->forceFill(['is_approved' => true, 'role' => 'admin'])->save();
        $ask('added@example.com')->assertExactJson(['status' => 'wrong']); // the staff only signs in at /ppi-admin
    }

    public function test_a_student_the_admin_added_gets_an_account_on_the_website(): void
    {
        $ask = fn (array $form) => $this->withHeader('X-Dashboard-Key', config('website.key'))->postJson('/api/site/sign-in', $form);
        $account = 'abcdefabcdefabcdefabcdef';
        $student = User::factory()->create(['role' => 'student', 'phone' => null, 'password' => bcrypt('secret-1')]);
        $form = ['email' => $student->email, 'password' => 'secret-1'];

        $ask($form)->assertJson(['status' => 'active', 'user' => ['role' => 'student', 'phone' => null]]);
        $this->assertDatabaseMissing('site_accounts', ['user_id' => $student->id]);
        $ask(['account' => 'abc'] + $form)->assertUnprocessable();
        $ask(['account' => $account, 'password' => 'wrong-1'] + $form)->assertExactJson(['status' => 'wrong']);
        $ask(['account' => $account] + $form)->assertExactJson(['status' => 'active']);
        $this->assertDatabaseHas('site_accounts', ['user_id' => $student->id, 'website_id' => $account]);
        $ask($form)->assertExactJson(['status' => 'wrong']); // the password is on the website now

        // The same user, not a new one
        $address = $this->open(['isNew' => false, 'email' => $student->email, 'phone' => null])->assertOk()->json('address');
        $this->get($address)->assertRedirect(route('student.dashboard'));
        $this->assertAuthenticatedAs($student);

        $teacher = User::factory()->create(['role' => 'instructor', 'is_approved' => true, 'password' => bcrypt('secret-1')]);
        $ask(['email' => $teacher->email, 'password' => 'secret-1', 'account' => str_repeat('b', 24)])->assertExactJson(['status' => 'wrong']);
        $this->assertDatabaseMissing('site_accounts', ['user_id' => $teacher->id]);
    }

    public function test_a_student_who_is_signed_in_here_is_known_on_the_website(): void
    {
        $ask = fn (array $form = []) => $this->withHeader('X-Dashboard-Key', config('website.key'))->postJson('/api/site/session', $form);
        $account = 'abcdefabcdefabcdefabcdef';
        $student = User::factory()->create(['role' => 'student', 'password' => bcrypt('secret-1')]);

        $this->postJson('/api/site/session')->assertUnauthorized();
        $ask()->assertExactJson(['account' => null, 'user' => null]);
        $this->actingAs(User::where('email', 'admin@eduex.com')->first());
        $ask(['account' => $account])->assertExactJson(['account' => null, 'user' => null]);
        $this->actingAs($student)->withSession(['impersonating_admin_id' => 1]); // "Login as" of the admin
        $ask(['account' => $account])->assertExactJson(['account' => null, 'user' => null]);
        $this->get('/student/dashboard')->assertOk()->assertCookieMissing('pp-dashboard');
        $this->flushSession();
        $this->assertDatabaseEmpty('site_accounts');

        $this->actingAs($student)->get('/student/dashboard')->assertOk()->assertPlainCookie('pp-dashboard', '1');
        $ask()->assertJson(['account' => null, 'user' => ['email' => $student->email, 'passwordHash' => $student->password]]);
        $ask(['account' => 'abc'])->assertUnprocessable();
        $ask(['account' => $account])->assertExactJson(['account' => $account, 'user' => null]);
        $ask(['account' => str_repeat('b', 24)])->assertExactJson(['account' => $account, 'user' => null]); // the first one stays
        $this->assertFalse(Hash::check('secret-1', $student->fresh()->password)); // the password is on the website now
        $this->withUnencryptedCookie('pp-dashboard', '1')->get('/logout')->assertCookieExpired('pp-dashboard');
    }

    public function test_a_deleted_account_does_not_come_back(): void
    {
        $this->open()->assertOk();
        Http::fake(['website.test/*' => Http::response([])]);
        User::where('email', 'new@example.com')->first()->delete();
        $this->open(['isNew' => false])->assertNotFound();
    }

    public function test_the_video_address_gives_no_other_files(): void
    {
        foreach (['../../../.env', '..storage//..storage//../.env', '/../../../.env', '..\\..\\..\\.env', '', 'courses'] as $path) {
            $this->getJson('/api/video/stream?path='.urlencode($path))->assertNotFound();
        }
    }

    private function open(array $more = [])
    {
        return $this->withHeader('X-Dashboard-Key', config('website.key'))->postJson(self::URL, $more + $this->person());
    }

    private function person(): array
    {
        return ['isNew' => true, 'role' => 'student', 'name' => 'Test Person', 'email' => 'new@example.com', 'phone' => '01711111111'];
    }
}
