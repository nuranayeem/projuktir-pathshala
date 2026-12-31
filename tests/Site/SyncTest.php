<?php

namespace Tests\Site;

use App\Models\AccountDeletionRequest;
use App\Models\Coupon;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Payment;
use App\Models\PaymentGatewaySetting;
use App\Models\Review;
use App\Models\User;
use App\Site\SiteMail;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Mail\MailManager;
use Illuminate\Support\Facades\Mail;
use Mhquickdev\LicenseClient\Http\Middleware\LicenseCheckMiddleware;
use Tests\TestCase;

/* A change in the dashboard is on the website too: AccountSync.php, OrderSync.php. And what the website asks here:
   CouponAnswer.php, StudentReviewController.php. And AddPendingOrders.php, HideUnused.php */
class SyncTest extends TestCase
{
    use RefreshDatabase;

    private const ACCOUNT = 'bbbbbbbbbbbbbbbbbbbbbbbb';

    protected $seed = true;

    private User $admin;

    private User $student;

    private User $teacher;

    /* What the website answers: [status, body] */
    private array $answer = [200, []];

    private array $asked = [];

    protected function setUp(): void
    {
        parent::setUp();
        $this->assertSame('dashboard_test', config('database.connections.mysql.database'));
        $this->withoutMiddleware(LicenseCheckMiddleware::class);
        config(['website.office_email' => '']);
        Mail::fake();
        Http::preventStrayRequests();
        Http::fake(function (Request $request) {
            $this->asked[] = [$request->method(), str($request->url())->after('/api/admin')->toString(), $request->data()];
            $isRight = str_ends_with($request->url(), 'check-password');

            return $isRight ? Http::response(['isRight' => $request['password'] === 'on-the-website']) : Http::response($this->answer[1], $this->answer[0]);
        });
        $this->admin = User::where('role', 'admin')->firstOrFail();
        $this->teacher = User::where('role', 'instructor')->firstOrFail();
        $this->student = User::where('role', 'student')->firstOrFail();
        Payment::query()->delete();
        Enrollment::query()->delete();
        Review::query()->delete();
        DB::table('site_accounts')->insert(['website_id' => self::ACCOUNT, 'user_id' => $this->student->id]);
    }

    private function saveStudent(array $changes)
    {
        return $this->actingAs($this->admin)->put("/admin/students/{$this->student->id}", $changes + $this->student->only(['name', 'email', 'phone']));
    }

    public function test_a_new_name_goes_to_the_website(): void
    {
        $this->answer = [200, ['user' => ['name' => 'New Name', 'email' => 'other@company.com', 'phone' => '01733662299']]];
        $this->saveStudent(['name' => 'New Name', 'phone' => '+880 1733-662299'])->assertRedirect();

        $this->assertSame([['PUT', '/users/'.self::ACCOUNT.'/account', ['name' => 'New Name', 'phone' => '+880 1733-662299']]], $this->asked);
        $user = $this->student->fresh();
        $this->assertSame(['New Name', '01733662299', $this->student->email], [$user->name, $user->phone, $user->email]);

        $this->saveStudent(['name' => 'New Name', 'phone' => '']); // everybody has a number
        $this->assertSame('01733662299', $user->fresh()->phone);
        $this->assertCount(1, $this->asked);
    }

    public function test_nothing_changes_when_the_website_refuses(): void
    {
        $this->answer = [409, ['message' => ['bn' => 'x', 'en' => 'x'], 'fields' => ['email' => ['bn' => 'আছে', 'en' => 'There is already an account']]]];
        $this->saveStudent(['email' => 'used@company.com', 'name' => 'New Name']);
        $this->assertSame([$this->student->email, $this->student->name], [$this->student->fresh()->email, $this->student->fresh()->name]);
        $messages = session('laravel-toaster-magic::messages');
        $this->assertSame([['error', 'There is already an account']], array_map(fn ($one) => [$one['type'], $one['message']], $messages));

        $this->answer = [503, []];
        $this->saveStudent(['name' => 'New Name']);
        $this->assertSame($this->student->name, $this->student->fresh()->name);

        // Who has no account there is only here
        DB::table('site_accounts')->delete();
        $this->saveStudent(['name' => 'New Name']);
        $this->assertSame('New Name', $this->student->fresh()->name);
    }

    public function test_a_student_changes_the_password_of_the_website(): void
    {
        $form = $this->student->only(['name', 'email', 'phone']) + ['password' => 'new-password-1', 'password_confirmation' => 'new-password-1'];
        $this->actingAs($this->student->fresh())->post('/student/settings', ['current_password' => 'wrong'] + $form);
        $this->assertSame(['POST'], array_column($this->asked, 0));

        $this->actingAs($this->student->fresh())->post('/student/settings', ['current_password' => 'on-the-website'] + $form)->assertRedirect(route('student.settings'));
        [$method, , $body] = end($this->asked);
        $this->assertSame(['PUT', ['passwordHash']], [$method, array_keys($body)]);
        $this->assertTrue(Hash::check('new-password-1', $body['passwordHash']));
        foreach (['new-password-1', 'on-the-website'] as $password) {
            $this->assertFalse(Hash::check($password, $this->student->fresh()->password)); // only the website has it
        }
    }

    public function test_a_teacher_changes_the_password_too(): void
    {
        DB::table('site_accounts')->insert(['website_id' => str_repeat('c', 24), 'user_id' => $this->teacher->id]);
        $this->actingAs($this->teacher)->put('/instructor/settings/password', [
            'current_password' => 'on-the-website', 'new_password' => 'new-password-1', 'new_password_confirmation' => 'new-password-1',
        ])->assertRedirect(route('instructor.settings'));
        $this->assertTrue(Hash::check('new-password-1', end($this->asked)[2]['passwordHash']));
    }

    public function test_a_deleted_account_is_deleted_on_the_website(): void
    {
        $request = AccountDeletionRequest::create(['user_id' => $this->student->id, 'user_name' => 'x', 'user_email' => 'x', 'role' => 'student', 'status' => 'pending']);
        $approve = fn () => $this->actingAs($this->admin)->put("/admin/account-deletions/$request->id/approve");

        $this->answer = [503, []];
        $approve();
        $this->assertNotNull($this->student->fresh());
        $this->assertSame('pending', $request->fresh()->status); // can be tried again

        $this->answer = [200, []];
        $approve();
        $this->assertNull($this->student->fresh());
        $this->assertSame(['DELETE', '/users/'.self::ACCOUNT.'/account'], array_slice(end($this->asked), 0, 2));
        $this->assertSame('approved', $request->fresh()->status);
    }

    public function test_a_cancelled_enrollment_cancels_the_order(): void
    {
        [$enrollment, $payment] = $this->buy('PP-1');
        $this->answer = [200, ['orders' => [$this->order('confirmed', 'cancelled')], 'courses' => []]];
        $this->actingAs($this->admin)->post("/admin/enrollments/$enrollment->id/cancel");

        $this->assertSame([['PUT', '/users/'.self::ACCOUNT."/courses/$enrollment->course_id", ['isOpen' => false, 'numbers' => []]]], $this->asked);
        $this->assertSame(['cancelled', 'refunded'], [$enrollment->fresh()->status, $payment->fresh()->status]);
        Mail::assertSent(SiteMail::class, 1);

        $this->answer = [200, ['orders' => [$this->order('cancelled', 'confirmed')], 'courses' => [$enrollment->course_id]]];
        $this->post("/admin/enrollments/$enrollment->id/approve");
        $this->assertSame(['isOpen' => true, 'numbers' => ['PP-1']], end($this->asked)[2]);
        $this->assertSame(['approved', 'completed'], [$enrollment->fresh()->status, $payment->fresh()->status]);

        // The website does not answer: nothing changes
        $this->answer = [503, []];
        $this->post("/admin/enrollments/$enrollment->id/cancel");
        $this->put("/admin/payments/$payment->id/update-status", ['status' => 'refunded']);
        $this->assertSame(['approved', 'completed'], [$enrollment->fresh()->status, $payment->fresh()->status]);
    }

    public function test_a_refund_cancels_the_order(): void
    {
        [$enrollment, $payment] = $this->buy('PP-1');
        $set = fn (string $status) => $this->actingAs($this->admin)->put("/admin/payments/$payment->id/update-status", ['status' => $status]);

        $this->answer = [200, ['orders' => [$this->order('confirmed', 'cancelled')], 'courses' => []]];
        $set('refunded');
        $this->assertSame(['isOpen' => false, 'numbers' => ['PP-1']], $this->asked[0][2]);
        $this->assertSame(['cancelled', 'refunded'], [$enrollment->fresh()->status, $payment->fresh()->status]);

        $this->answer = [200, ['orders' => [$this->order('cancelled', 'confirmed')], 'courses' => [$enrollment->course_id]]];
        $set('completed');
        $this->assertSame(['approved', 'completed'], [$enrollment->fresh()->status, $payment->fresh()->status]);

        // Bought twice: the course stays open with the other order
        $this->answer = [200, ['orders' => [$this->order('confirmed', 'cancelled')], 'courses' => [$enrollment->course_id]]];
        $set('refunded');
        $this->assertSame(['approved', 'refunded'], [$enrollment->fresh()->status, $payment->fresh()->status]);
    }

    public function test_the_website_asks_for_a_coupon(): void
    {
        $course = $this->makeCourse();
        $this->ask('/api/site/coupon', ['code' => 'NONE'])->assertExactJson(['coupon' => null]);
        $this->withHeader('X-Dashboard-Key', 'wrong')->postJson('/api/site/coupon', ['code' => 'NONE'])->assertUnauthorized();

        $today = now('Asia/Dhaka')->format('Y-m-d');
        $coupon = Coupon::create(['code' => 'TEN', 'type' => 'percentage', 'value' => 10, 'status' => 'active', 'valid_to' => $today, 'usage_limit' => 5]);
        $this->ask('/api/site/coupon', ['code' => 'ten'])->assertJson(['coupon' => ['type' => 'percentage', 'value' => 10, 'isOpen' => true, 'limit' => 5, 'used' => 0, 'courseIds' => null]]);
        $coupon->update(['valid_from' => now('Asia/Dhaka')->addDay()->format('Y-m-d'), 'valid_to' => null]);
        $this->ask('/api/site/coupon', ['code' => 'TEN'])->assertJsonPath('coupon.isOpen', false);
        $coupon->update(['valid_from' => null, 'instructor_id' => $this->teacher->id]);
        $this->assertContains($course->id, $this->ask('/api/site/coupon', ['code' => 'TEN'])->assertJsonPath('coupon.isOpen', true)->json('coupon.courseIds'));

        // It counts once for an order, and not after a refund
        [$enrollment, $payment] = $this->buy('PP-1', ['coupon' => 'TEN'], 100);
        $this->assertSame([1, '900.00', '100.00'], [$coupon->fresh()->used_count, $payment->amount, $payment->discount_amount]);
        $this->answer = [200, ['orders' => [$this->order('confirmed', 'cancelled')], 'courses' => []]];
        $this->actingAs($this->admin)->post("/admin/enrollments/$enrollment->id/cancel");
        $this->assertSame(0, $coupon->fresh()->used_count);
    }

    public function test_the_cash_switch(): void
    {
        $this->ask('/api/site/payment-settings', [])->assertJsonPath('cash.isOn', (bool) PaymentGatewaySetting::where('identifier', 'offline')->value('is_enabled'));
        PaymentGatewaySetting::updateOrCreate(['identifier' => 'offline'], ['name' => 'Offline', 'type' => 'offline', 'is_enabled' => false]);
        $this->ask('/api/site/payment-settings', [])->assertJsonPath('cash.isOn', false);
    }

    public function test_a_review_is_on_the_website_after_the_admin_read_it(): void
    {
        [$enrollment] = $this->buy('PP-1');
        $course = $enrollment->course_id;
        $onWebsite = fn () => collect($this->getJson('/api/site-content')->json('courses'))->firstWhere('id', $course)['studentReviews'] ?? null;

        $this->actingAs($this->student)->get('/student/reviews')->assertOk()->assertSee('Logo Design')->assertSee('Send Review');
        $this->post("/courses/$course/reviews", ['rating' => 4, 'comment' => 'Very good classes']);
        $review = Review::sole();
        $this->assertFalse($review->is_approved);
        $this->assertNull($onWebsite());
        $this->get('/student/reviews')->assertSee('Very good classes')->assertSee('Waiting for approval');

        $this->actingAs($this->admin)->post("/admin/reviews/$review->id/approve");
        $this->assertSame([$this->student->name, 'Very good classes', 4], array_values(array_slice($onWebsite()[0], 0, 3)));

        $this->actingAs($this->student)->put("/courses/$course/reviews/$review->id", ['rating' => 5, 'comment' => 'Another text']);
        $this->assertNull($onWebsite()); // read again first
    }

    public function test_the_teacher_gets_one_email_about_a_review(): void
    {
        [$enrollment] = $this->buy('PP-1');
        config(['mail.default' => 'array']);
        Mail::swap(new MailManager($this->app)); // the real one: only it draws the email
        $sent = fn () => collect(Mail::mailer('array')->getSymfonyTransport()->messages())->map(fn ($mail) => $mail->getOriginalMessage())
            ->filter(fn ($mail) => str_starts_with($mail->getSubject(), 'New review on'))->values();

        $this->actingAs($this->student)->post("/courses/$enrollment->course_id/reviews", ['rating' => 4, 'comment' => 'Very good classes']);
        $this->assertCount(0, $sent()); // the admin reads it first
        $this->actingAs($this->admin)->post('/admin/reviews/'.Review::sole()->id.'/approve');
        $this->assertCount(1, $sent());
        $this->assertSame($enrollment->course->instructor->email, $sent()[0]->getTo()[0]->getAddress());
        foreach (['You have a new review', 'Very good classes', '4 of 5', '/instructor/reviews'] as $text) {
            $this->assertStringContainsString($text, $sent()[0]->getHtmlBody());
        }
    }

    public function test_a_course_shows_only_what_is_true(): void
    {
        [$enrollment] = $this->buy('PP-1');
        $course = $enrollment->course;
        $onWebsite = fn () => collect($this->getJson('/api/site-content')->json('courses'))->firstWhere('id', $course->id);
        $course->instructor->update(['years_experience' => '1 – 3 years', 'bio' => 'Designer']);
        $topic = $course->topics()->create(['title' => 'New', 'order' => 99]);
        $topic->lessons()->create(['title' => 'Closed', 'video_type' => 'url', 'video_url' => 'https://youtu.be/aaaaaaaaaaa', 'order' => 0]);
        $topic->lessons()->create(['title' => 'Free', 'video_type' => 'url', 'video_url' => 'https://youtu.be/M7lc1UVf-VE', 'is_preview' => true, 'order' => 1]);
        $topic->lessons()->create(['title' => 'Free, uploaded', 'video_type' => 'upload', 'video_path' => 'lessons/a.mp4', 'is_preview' => true, 'order' => 2]);

        $answer = $onWebsite();
        $this->assertSame([0, 0], [$answer['rating'], $answer['reviews']]);
        $this->assertArrayNotHasKey('stars', $answer);
        $this->assertSame(['bn' => '১ – ৩ বছর', 'en' => '1 – 3 years'], $answer['mentorYears']);
        $this->assertSame('Designer', $answer['mentorAbout']['en']);
        $free = array_values(array_filter($answer['freeLessons'], fn ($lesson) => $lesson['module'] === $course->topics()->count() - 1));
        $this->assertSame([1, 2], array_column($free, 'lesson'));
        $this->assertSame('https://youtu.be/M7lc1UVf-VE', $free[0]['video']);
        $this->assertStringEndsWith('lessons/a.mp4', $free[1]['video']);
        $this->assertStringNotContainsString('aaaaaaaaaaa', json_encode($answer)); // a closed class gives nothing away

        $this->actingAs($this->student)->post("/courses/$course->id/reviews", ['rating' => 4, 'comment' => 'Good']);
        $this->actingAs($this->admin)->post('/admin/reviews/'.Review::sole()->id.'/approve');
        $this->assertSame([4, 1, [0, 1, 0, 0, 0]], [$onWebsite()['rating'], $onWebsite()['reviews'], $onWebsite()['stars']]);
    }

    public function test_the_gateways_of_eduex_say_that_the_checkout_does_not_have_them(): void
    {
        $page = $this->actingAs($this->admin)->get('/admin/settings/gateways')->assertOk();
        $others = PaymentGatewaySetting::whereNotIn('identifier', ['eps', 'bkash', 'offline'])->pluck('identifier');
        $this->assertNotEmpty($others);
        $others->each(fn ($name) => $page->assertSee("gateways/$name\"", false));
        $this->assertSame($others->count(), substr_count($page->getContent(), 'Not in the checkout of the website yet'));
    }

    public function test_the_pending_pages_show_the_orders_of_the_website(): void
    {
        $this->actingAs($this->admin);
        $this->answer = [200, ['pendingOrders' => 3]];
        foreach (['/admin/payments/pending', '/admin/payments/offline-pending', '/admin/enrollments/pending'] as $page) {
            $this->get($page)->assertOk()->assertSee('3 orders of the website wait for you');
        }
        $this->get('/admin/payments')->assertDontSee('orders of the website');
        $this->answer = [200, ['pendingOrders' => 0]];
        $this->get('/admin/payments/pending')->assertDontSee('of the website wait');
    }

    public function test_what_the_website_does_not_use_is_not_in_the_menus(): void
    {
        $this->actingAs($this->admin)->get('/admin/students')->assertOk()
            ->assertDontSee('Course Bundles')->assertDontSee('Frontend Manager')->assertDontSee('Package Plans')->assertDontSee('Themes')->assertDontSee('Blog Comments')
            ->assertSee('All Courses')->assertSee('Coupons')->assertSee('All Posts')->assertSee('Edit website')->assertSee('System Updater');
        $this->get('/admin/settings')->assertOk()->assertDontSee('VAT, Tax')->assertDontSee('Contact Details')->assertSee('SMTP Credentials')->assertSee('Push Notifications');
        $this->get('/admin/settings/gateways')->assertOk()->assertSee('gateways/eps"', false)->assertSee('gateways/bkash"', false);
        $this->get('/admin/bundles')->assertOk(); // the page is still there
        $this->actingAs($this->student)->get('/student/dashboard')->assertOk()->assertSee('My Courses')->assertDontSee('/student/subscription"', false);

        config(['website.show_unused' => true]);
        $this->actingAs($this->admin)->get('/admin/students')->assertSee('Course Bundles')->assertSee('Frontend Manager');
    }

    /* An order of the website that is confirmed: [the enrollment, the payment] */
    private function buy(string $number, array $more = [], int $discount = 0): array
    {
        $course = $this->makeCourse();
        $this->ask('/api/site/orders', [
            'number' => $number, 'name' => 'Rahim', 'phone' => '01733662435', 'email' => 'rahim@company.com', 'courses' => ['Logo Design'], 'total' => 1000 - $discount,
            'method' => 'cash', 'status' => 'confirmed', 'account' => self::ACCOUNT, 'courseIds' => [$course->id],
            'paid' => $more + ['number' => $number, 'total' => 1000 - $discount, 'items' => [['courseId' => $course->id, 'price' => 1000, 'discount' => $discount]], 'payment' => ['method' => 'cash']],
        ])->assertOk();
        Mail::fake();
        $this->courseId = $course->id;

        return [Enrollment::where('course_id', $course->id)->sole(), Payment::latest('id')->first()];
    }

    private int $courseId;

    private function order(string $before, string $status): array
    {
        return ['number' => 'PP-1', 'before' => $before, 'status' => $status, 'name' => 'Rahim', 'email' => 'rahim@company.com', 'total' => 1000,
            'items' => [['courseId' => $this->courseId, 'title' => 'Logo Design', 'mode' => 'online', 'price' => 1000]], 'payment' => ['method' => 'cash']];
    }

    private function ask(string $address, array $data)
    {
        return $this->withHeader('X-Dashboard-Key', config('website.key'))->postJson($address, $data);
    }

    private function makeCourse(): Course
    {
        return Course::create(['instructor_id' => $this->teacher->id, 'title' => 'Logo Design', 'pricing_model' => 'paid', 'regular_price' => 1000, 'status' => 'published', 'visibility' => 'public', 'course_category_id' => DB::table('course_categories')->value('id')]);
    }
}
