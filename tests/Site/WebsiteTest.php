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

    public function test_every_page_of_the_admin_area_has_a_way_back(): void
    {
        $this->actingAs($this->admin);
        Http::fake(['website.test/api/admin/layout' => Http::response(['groups' => []])]);
        foreach (['/admin/courses', '/admin/students', '/admin/course-categories/create', '/admin/website'] as $address) {
            $page = $this->get($address)->assertOk()->getContent();
            $this->assertSame(1, substr_count($page, 'data-site-back'), $address);
            $this->assertMatchesRegularExpression('~<div class="section-header">\s*<a href="[^"]*/admin/dashboard" class="site-back"~', $page);
        }
        $this->get('/admin/dashboard')->assertOk()->assertDontSee('data-site-back');
        $this->actingAs($this->mentor)->get('/instructor/dashboard')->assertDontSee('data-site-back');
    }

    public function test_only_an_admin_can_open_it(): void
    {
        $this->get('/admin/website')->assertRedirect('/ppi-admin');
        $this->actingAs($this->mentor)->get('/admin/website')->assertForbidden();
        $this->actingAs($this->mentor)->put('/admin/website/api/sections/hero')->assertForbidden();
        $this->actingAs($this->mentor)->post('/admin/website/courses')->assertForbidden();
    }

    public function test_the_videos_of_the_students(): void
    {
        $category = CourseCategory::where('is_active', true)->orderBy('id')->first();
        $title = ['bn' => 'গল্প', 'en' => 'Story'];
        $video = 'https://youtu.be/M7lc1UVf-VE';
        Http::fake([
            'website.test/api/admin/stories' => Http::response(['items' => [
                ['id' => 'a', 'title' => $title, 'category' => $category->slug, 'video' => $video, 'showOnHome' => true],
                ['id' => 'b', 'title' => $title, 'courseId' => 999999, 'image' => '/b.png'],
            ]]),
            'website.test/api/admin/stories/b' => Http::response(['item' => ['id' => 'b', 'title' => $title, 'courseId' => 999999, 'image' => '/b.png']]),
        ]);

        $page = $this->actingAs($this->admin)->get('/admin/website/lists/stories')->assertOk()
            ->assertSee('https://i.ytimg.com/vi/M7lc1UVf-VE/hqdefault.jpg')->getContent();
        $this->assertSame(1, substr_count($page, 'No video yet'));
        $this->assertSame(2, substr_count($page, 'class="site-tag'));
        $this->assertSame([1, 1], [substr_count($page, 'aria-pressed="true"'), substr_count($page, 'aria-pressed="false"')]);
        $this->assertStringContainsString('<b data-on-home>1</b>', $page);
        $this->get('/admin/website/lists/stories/edit/b')->assertOk()->assertSee('newCategory');
    }

    public function test_a_new_category_from_the_form_of_a_video(): void
    {
        $add = fn (array $names) => $this->postJson('/admin/website/categories', $names);
        $this->actingAs($this->mentor);
        $add(['en' => 'Data Science'])->assertForbidden();

        $this->actingAs($this->admin);
        $add(['en' => '', 'bn' => 'শুধু বাংলা'])->assertUnprocessable();
        $add(['en' => ' Data  Science ', 'bn' => 'ডেটা সায়েন্স'])->assertOk()->assertJson(['value' => 'data-science', 'text' => 'Data Science']);
        $category = CourseCategory::where('slug', 'data-science')->sole();
        $this->assertSame(['ডেটা সায়েন্স', true], [$category->name, $category->is_active]);
        $this->assertSame('Data Science', SiteDetail::of('course-category', $category->id)['name_en']);

        // The same name again, in small letters or in Bangla, is the same category
        $category->update(['slug' => 'data', 'is_active' => false]);
        $count = CourseCategory::count();
        $add(['en' => 'data science'])->assertOk()->assertJson(['value' => 'data']);
        $add(['en' => 'Data', 'bn' => 'ডেটা সায়েন্স'])->assertJson(['value' => 'data']);
        $this->assertSame($count, CourseCategory::count());
        $this->assertTrue($category->fresh()->is_active);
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

    public function test_the_courses_are_in_two_parts(): void
    {
        [$offline, $video, $free] = [$this->makeCourse(), $this->makeCourse(), $this->makeCourse()];
        foreach (['Campus course' => $offline, 'Video course' => $video, 'Gift course' => $free] as $title => $course) {
            $course->forceFill(['title' => $title, 'is_live_course' => $course === $free, 'pricing_model' => $course === $free ? 'free' : 'paid'])->save();
        }
        SiteDetail::store('course', $offline->id, ['type' => 'offline']);
        $this->actingAs($this->admin);

        $this->get('/admin/courses')->assertOk()->assertSee(['Campus course', 'Video course', 'Gift course'])
            ->assertSee(['All (3)', 'Online &amp; Offline (1)', 'Recorded (2)'], false);
        $this->get('/admin/courses?group=batch')->assertOk()->assertSee('Campus course')->assertDontSee(['Video course', 'Gift course'])
            ->assertSee('<input type="hidden" name="group" value="batch">', false);
        $this->get('/admin/courses?group=recorded&search=Video')->assertOk()->assertSee('Video course')->assertDontSee(['Campus course', 'Gift course']);
        $this->get('/admin/courses?group[]=x')->assertOk()->assertSee('Campus course');

        $this->get('/admin/website/details/course')->assertOk()->assertSee('Campus course')->assertDontSee(['Video course', 'Gift course']);
        $this->get('/admin/website/details/course?group=recorded')->assertOk()->assertSee(['Video course', 'Gift course'])->assertDontSee('Campus course');
        $this->get('/admin/website/details/mentor')->assertOk()->assertDontSee('site-tabs');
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

    public function test_the_dashboard_stays_and_the_shop_is_on_the_website(): void
    {
        foreach (['/ppi-admin', '/forgot-password'] as $page) {
            $this->get($page)->assertOk()->assertSee('href="http://website.test/"', false);
        }
        $this->get('/payment/bkash/callback')->assertDontSee('website.test');
        $this->getJson('/api/courses')->assertOk();

        $student = User::where('role', 'student')->firstOrFail();
        $course = $this->makeCourse();
        $this->actingAs($student)->get('/student/dashboard')->assertOk();
        $this->get("/courses/{$course->id}/checkout")->assertRedirect("http://website.test/courses/{$course->id}");
        foreach (['/courses', '/bundles', '/subscriptions'] as $page) {
            $this->get($page)->assertRedirect('http://website.test/courses');
        }
        $this->get('/')->assertRedirect('http://website.test/');
    }

    public function test_a_problem_looks_like_the_website(): void
    {
        $student = User::where('role', 'student')->firstOrFail();
        $this->get('/student')->assertRedirect('/student/dashboard');
        $this->get('/admin')->assertRedirect('/ppi-admin');
        foreach (['/student/nothing', '/user', '/admin/nothing', '/pages/nothing'] as $page) {
            $this->get($page)->assertNotFound()->assertSee('website.test\/page-not-found', false)->assertDontSee('mhq-error-section');
        }
        $this->actingAs($student)->get('/student/courses/999999/access')->assertNotFound()->assertSee('page-not-found');
        $this->get('/admin/dashboard')->assertForbidden()->assertSee('This page is not open for you')->assertSee('http://website.test/');
        // Not for scripts and pictures
        $this->getJson('/student/nothing')->assertNotFound()->assertJsonStructure(['message']);
        $this->get('/assets/nothing.png', ['Accept' => 'image/*'])->assertNotFound()->assertDontSee('page-not-found');

        config(['website.url' => '']);
        $this->get('/student/nothing')->assertNotFound()->assertDontSee('page-not-found');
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

    public function test_the_admin_searches_the_orders(): void
    {
        $order = ['id' => str_repeat('a', 24), 'number' => 'PP-223897', 'status' => 'confirmed', 'name' => 'Test Student', 'phone' => '01711111111',
            'createdAt' => '2026-12-24T06:00:00Z', 'total' => 3000, 'items' => [['title' => 'Logo Design', 'mode' => 'online']]];
        Http::fake(function (Request $request) use ($order) {
            parse_str((string) parse_url($request->url(), PHP_URL_QUERY), $query);

            return Http::response(['items' => $query['page'] > 7 ? [] : [$order], 'total' => 135, 'page' => (int) $query['page'], 'pages' => 7]);
        });
        $asked = function (array $expected) {
            parse_str((string) parse_url(Http::recorded()->last()[0]->url(), PHP_URL_QUERY), $query);
            $this->assertEquals($expected, $query);
        };
        $this->actingAs($this->admin)->get('/admin/website/orders')->assertOk()->assertSee('Showing 1–1 of 135');
        $asked(['status' => 'pending', 'sort' => 'newest', 'limit' => 20, 'page' => 1]);

        $page = $this->get('/admin/website/orders/all?search=+logo+&sort=total&limit=50&page=4')->assertOk();
        $asked(['search' => 'logo', 'sort' => 'total', 'limit' => 50, 'page' => 4]);
        $page->assertSee('Order ID: <strong>PP-223897</strong>', false)->assertSee('Showing 151–151 of 135')
            ->assertSee('value="logo"', false)->assertDontSee('value="confirmed"', false)->assertSee('value="cancelled"', false)
            ->assertSee(route('admin.website.orders', ['status' => 'pending', 'search' => 'logo', 'sort' => 'total', 'limit' => 50]))
            ->assertSeeInOrder(['>1</a>', '…', '>3</a>', '>4</a>', '>5</a>', '…', '>7</a>'], false);

        $this->get('/admin/website/orders/all?search[]=x&sort=gone&limit=7&page=-1')->assertOk();
        $asked(['sort' => 'newest', 'limit' => 20, 'page' => 1]);
        $this->get('/admin/website/orders/pending?page=9')->assertRedirect(route('admin.website.orders', ['status' => 'pending', 'page' => 7]));
        $this->get('/admin/website/orders/gone')->assertNotFound();
        $this->get('/admin/courses')->assertSee('<span>Orders</span>', false);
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
