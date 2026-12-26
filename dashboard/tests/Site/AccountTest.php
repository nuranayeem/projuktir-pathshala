<?php

namespace Tests\Site;

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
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
        $this->open($teacher)->assertOk()->assertExactJson(['status' => 'pending', 'reason' => '', 'address' => null]);
        $user = User::where('email', 'new@example.com')->sole();

        $admin = User::where('email', 'admin@eduex.com')->first();
        $this->actingAs($admin)->get('/admin/instructors/pending')->assertSee('new@example.com');
        $this->post("/admin/instructors/{$user->id}/reject", ['reason' => 'No experience']);
        $this->open($teacher)->assertJson(['status' => 'rejected', 'reason' => 'No experience', 'address' => null]);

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

    public function test_a_deleted_account_does_not_come_back(): void
    {
        $this->open()->assertOk();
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
