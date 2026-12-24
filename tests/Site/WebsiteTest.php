<?php

namespace Tests\Site;

use App\Models\Course;
use App\Models\CourseCategory;
use App\Models\User;
use App\Site\SiteDetail;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use Mhquickdev\LicenseClient\Http\Middleware\LicenseCheckMiddleware;
use Tests\TestCase;

class WebsiteTest extends TestCase
{
    use RefreshDatabase;

    protected $seed = true;

    private User $admin;

    private User $mentor;

    protected function setUp(): void
    {
        parent::setUp();
        Http::preventStrayRequests();
        $this->assertSame('dashboard_test', config('database.connections.mysql.database'));
        // The licence belongs to a real address. The tests are only about our own pages
        $this->withoutMiddleware(LicenseCheckMiddleware::class);
        $this->admin = User::where('email', 'admin@eduex.com')->firstOrFail();
        $this->mentor = User::where('email', 'instructor@eduex.com')->firstOrFail();
    }

    public function test_the_menu_of_the_dashboard_has_one_more_item(): void
    {
        $page = $this->actingAs($this->admin)->get('/admin/courses')->assertOk()->getContent();

        $this->assertSame(1, substr_count($page, 'Edit website'));
        $this->assertGreaterThan(strpos($page, '<span>Dashboard</span>'), strpos($page, 'Edit website'));
        $this->assertLessThan(strpos($page, '<span>Courses</span>'), strpos($page, 'Edit website'));
        $this->assertStringContainsString('<html lang="en">', $page);
    }

    public function test_only_an_admin_can_open_it(): void
    {
        $this->get('/admin/website')->assertRedirect('/ppi-admin');
        $this->actingAs($this->mentor)->get('/admin/website')->assertForbidden();
        $this->actingAs($this->mentor)->put('/admin/website/api/sections/hero')->assertForbidden();
        $this->actingAs($this->mentor)->post('/admin/website/courses')->assertForbidden();
    }

    public function test_a_section_is_saved_on_the_website_with_the_key(): void
    {
        Http::fake(['website.test/api/admin/sections/hero' => Http::response(['id' => 'hero'])]);

        $this->actingAs($this->admin)
            ->call('PUT', '/admin/website/api/sections/hero', content: '{"content":{"title":""}}')
            ->assertOk();

        Http::assertSent(fn (Request $request) => $request->method() === 'PUT'
            && $request->hasHeader('X-Dashboard-Key', config('website.key'))
            && $request->body() === '{"content":{"title":""}}');
    }

    public function test_other_addresses_of_the_website_are_closed(): void
    {
        Http::fake();
        foreach (['users/1', 'orders', 'layout', 'layout/home.hero/x', 'layout/../orders', 'sections/hero/../../orders', 'messages'] as $path) {
            $this->actingAs($this->admin)->put("/admin/website/api/$path")->assertNotFound();
        }
        Http::assertNothingSent();
    }

    public function test_the_details_of_every_type_can_be_saved(): void
    {
        $this->makeCourse();
        foreach (array_keys(config('site')) as $type) {
            $model = config("site.$type.model");
            $id = $type === 'mentor' ? $this->mentor->id : $model::query()->value('id');
            $this->assertNotNull($id, $type);
            $field = isset(config("site.$type.fields")['name_en']) ? 'name_en' : 'order';
            $value = $field === 'order' ? '3' : 'English name';

            $this->actingAs($this->admin)->get("/admin/website/details/$type")->assertOk();
            $this->put("/admin/website/details/$type/$id", ['site' => [$field => $value, 'unknown' => 'x']])
                ->assertRedirect("/admin/website/details/$type/$id");
            $this->get("/admin/website/details/$type/$id")->assertOk()->assertSee("value=\"$value\"", false);
            $this->assertSame([$field => $value], SiteDetail::of($type, $id));
        }
    }

    public function test_a_student_is_not_a_mentor(): void
    {
        $student = User::where('role', 'student')->firstOrFail();
        $this->actingAs($this->admin)->get("/admin/website/details/mentor/{$student->id}")->assertNotFound();
    }

    public function test_a_new_course_is_published_for_the_chosen_mentor(): void
    {
        $page = $this->actingAs($this->admin)->get('/admin/website/courses/create')->assertOk()->getContent();
        $this->assertStringContainsString('action="'.url('/admin/website/courses').'"', $page);
        $this->assertStringContainsString('name="mentor_id"', $page);
        $this->assertStringContainsString('instructor-builder-body', $page);

        $this->postJson('/admin/website/courses', $this->courseFields())->assertJsonValidationErrors('mentor_id');
        $this->assertSame(0, Course::count());

        $id = $this->postJson('/admin/website/courses', ['mentor_id' => $this->mentor->id] + $this->courseFields())
            ->assertOk()->json('course.id');
        $course = Course::findOrFail($id);
        $this->assertSame('published', $course->status);
        $this->assertSame($this->mentor->id, $course->instructor_id);
        $this->assertSame($this->admin->id, auth()->id());

        $this->getJson('/api/site-content')->assertOk()->assertJsonPath('courses.0.title', 'Test course');
    }

    public function test_a_scheduled_course_comes_at_the_time_in_bangladesh(): void
    {
        $this->travelTo('2026-12-24 06:23:00'); // 12:23 in Dhaka, the dashboard itself runs in UTC
        $this->makeCourse()->update(['schedule_enabled' => true, 'schedule_date' => '2026-12-24 12:24:00']);
        $this->getJson('/api/site-content')->assertJsonCount(0, 'courses');

        $this->travelTo('2026-12-24 06:24:00');
        $this->getJson('/api/site-content')->assertJsonCount(1, 'courses');
    }

    public function test_a_draft_of_a_published_course_stays_on_the_website(): void
    {
        $course = $this->makeCourse();
        $page = $this->actingAs($this->admin)->get("/admin/website/courses/{$course->id}/edit")->assertOk()->getContent();
        $this->assertStringContainsString('action="'.url("/admin/website/courses/{$course->id}").'"', $page);

        $this->putJson(
            "/admin/website/courses/{$course->id}",
            ['mentor_id' => $this->mentor->id, 'title' => 'New name', 'status' => 'draft'] + $this->courseFields()
        )->assertOk();

        $this->assertSame(['New name', 'published'], [$course->refresh()->title, $course->status]);
    }

    public function test_the_language_is_only_for_our_pages(): void
    {
        $this->actingAs($this->admin)->get('/admin/website/details/course')
            ->assertOk()->assertSee('Edit website')->assertDontSee('ওয়েবসাইট এডিট');
        $this->get('/admin/website/language/bn')->assertCookie('website_editor_language', 'bn');
        $this->withCookie('website_editor_language', 'bn')->get('/admin/website/details/course')
            ->assertOk()->assertSee('ওয়েবসাইট এডিট')->assertSee('<html lang="en">', false);
    }

    public function test_the_list_starts_with_the_header_and_ends_with_the_footer(): void
    {
        $part = ['id' => 'hero', 'name' => ['bn' => 'হিরো', 'en' => 'Hero'], 'canHide' => true, 'status' => 'hidden', 'changedAt' => '2026-12-23T20:00:00.000Z'];
        $group = fn ($id, $more = []) => $more + [
            'id' => $id, 'icon' => 'fa-solid fa-house', 'name' => ['bn' => $id, 'en' => "Group $id"], 'canHide' => false,
            'hasSeo' => false, 'status' => 'live', 'changedAt' => null, 'parts' => [],
        ];
        Http::fake(['website.test/api/admin/layout' => Http::response(['groups' => [
            $group('header'),
            $group('home', ['path' => '/', 'hasSeo' => true, 'parts' => [$part]]),
            $group('reviews', ['path' => '/reviews', 'canHide' => true, 'parts' => [['list' => 'reviews'], ['list' => 'mentor'], $part]]),
            $group('footer'),
        ]])]);

        $page = $this->actingAs($this->admin)->get('/admin/website')->assertOk()
            ->assertSeeInOrder(['Group header', 'Group home', 'Hero', 'Dec 24, 2026', 'Group reviews', 'Student reviews', 'Mentors', 'Group footer'])
            ->assertSee('Same content on 1 more page')->getContent();
        $this->assertSame(1, substr_count($page, 'data-open-seo'));
        $this->assertSame(3, substr_count($page, 'data-delete-place'));
        $this->assertMatchesRegularExpression('/name="status-home.hero" value="hidden"\s+checked/', $page);
    }

    public function test_hide_and_seo_go_to_the_website(): void
    {
        Http::fake(['website.test/*' => Http::response(['ok' => true])]);
        $this->actingAs($this->admin);
        $this->call('PUT', '/admin/website/api/layout/home.hero', content: '{"status":"hidden"}')->assertOk();
        $this->get('/admin/website/seo/about')->assertOk();
        $this->call('PUT', '/admin/website/api/seo/about', content: '{}')->assertOk();

        Http::assertSentInOrder([
            fn (Request $request) => $request->url() === 'http://website.test/api/admin/layout/home.hero' && $request->body() === '{"status":"hidden"}',
            fn (Request $request) => $request->method() === 'GET' && $request->url() === 'http://website.test/api/admin/seo/about',
            fn (Request $request) => $request->method() === 'PUT' && $request->url() === 'http://website.test/api/admin/seo/about',
        ]);
    }

    public function test_the_public_pages_are_the_ones_of_the_website(): void
    {
        $pages = [
            '/' => '/', '/about' => '/about', '/contact' => '/contact', '/faq' => '/', '/testimonials' => '/reviews',
            '/instructors' => '/mentors', '/instructors/'.$this->mentor->id => '/mentors', '/courses' => '/courses',
            '/courses/7' => '/courses/7', '/bundles' => '/courses', '/blog' => '/blog', '/blog/ai-future' => '/blog/ai-future',
            '/pages/privacy-policy' => '/legal/privacy', '/events' => '/', '/subscriptions' => '/courses',
        ];
        foreach ($pages as $from => $to) {
            $this->get($from)->assertRedirect("http://website.test$to");
        }
        $this->actingAs($this->admin)->get('/')->assertRedirect('http://website.test/');
        $this->actingAs($this->admin)->get('/admin/dashboard')->assertOk();
    }

    public function test_the_dashboard_and_the_shop_of_a_student_stay(): void
    {
        foreach (['/ppi-admin', '/forgot-password'] as $page) {
            $this->get($page)->assertOk()->assertSee('href="http://website.test/"', false);
        }
        $this->get('/verify-certificate')->assertOk();
        $this->get('/payment/bkash/callback')->assertDontSee('website.test');
        $this->getJson('/api/courses')->assertOk();

        $student = User::where('role', 'student')->firstOrFail();
        $course = $this->makeCourse();
        $this->actingAs($student)->get('/student/dashboard')->assertOk();
        $this->get("/courses/{$course->id}")->assertOk();
        $this->get('/courses')->assertOk();
        $this->get('/')->assertRedirect('http://website.test/');
    }

    public function test_signing_out_ends_on_the_website(): void
    {
        $this->actingAs($this->admin)->get('/logout')->assertRedirect(route('home'));
        $this->assertGuest();
        $this->get(route('home'))->assertRedirect('http://website.test/');
    }

    public function test_without_a_website_the_own_pages_are_back(): void
    {
        config(['website.url' => '']);
        $this->get('/')->assertOk();
    }

    public function test_the_broken_pages_of_the_dashboard_work(): void
    {
        $this->actingAs($this->admin);
        $this->get('/admin/instructors/pending')->assertOk()->assertViewIs('admin.instructors.pending');
        $this->get("/admin/instructors/{$this->mentor->id}")->assertOk();
        $this->get('/admin/support-tickets')->assertOk();
        $this->get('/admin/courses/pending')->assertRedirect('/admin/courses?status=pending');
        $this->get('/admin/users')->assertRedirect('/admin/students');
        $this->get('/admin/dashboard')->assertSee(route('admin.support-tickets.index'));
        $this->assertFileExists(public_path('assets/images/avatar-1.png'));
    }

    public function test_the_admin_confirms_an_order_of_the_website(): void
    {
        $id = str_repeat('a', 24);
        $order = ['id' => $id, 'number' => 'PP-1', 'name' => 'Test Student', 'phone' => '01711111111', 'createdAt' => '2026-12-24T06:00:00Z', 'total' => 3000,
            'items' => [['title' => 'Logo Design', 'mode' => 'online']], 'payment' => ['method' => 'bkash', 'sender' => '01711111111', 'transactionId' => 'TRX123']];
        Http::fake(['website.test/api/admin/orders?*' => Http::response(['items' => [$order], 'page' => 1, 'pages' => 1]), 'website.test/api/admin/orders/*' => Http::response(['item' => []])]);

        $this->get('/admin/website/orders')->assertRedirect('/ppi-admin');
        $this->actingAs($this->mentor)->get('/admin/website/orders')->assertForbidden();
        $this->actingAs($this->admin)->get('/admin/website/orders')->assertOk()->assertSee('TRX123')->assertSee('Dec 24, 2026 12:00 PM');
        $this->from('/admin/website/orders')->put("/admin/website/orders/$id", ['status' => 'confirmed'])->assertRedirect('/admin/website/orders');
        $this->put("/admin/website/orders/$id", ['status' => 'gone'])->assertSessionHasErrors('status');
        Http::assertSent(fn (Request $request) => $request->method() === 'PUT' && $request->data() === ['status' => 'confirmed']);
    }

    public function test_a_page_says_when_the_website_does_not_answer(): void
    {
        Http::fake(['*' => Http::response('', 503)]);
        $this->actingAs($this->admin)->get('/admin/website')->assertOk()->assertSee('The website does not answer');
    }

    private function makeCourse(): Course
    {
        return Course::create([
            'instructor_id' => $this->mentor->id,
            'title' => 'Test course',
            'visibility' => 'public',
            'pricing_model' => 'free',
            'status' => 'published',
            'course_category_id' => CourseCategory::value('id'),
        ]);
    }

    private function courseFields(): array
    {
        return [
            'title' => 'Test course',
            'description' => 'About the course',
            'visibility' => 'public',
            'pricing_model' => 'free',
            'status' => 'published',
            'course_category_id' => CourseCategory::value('id'),
        ];
    }
}
