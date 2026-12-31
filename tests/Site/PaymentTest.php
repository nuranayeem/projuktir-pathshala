<?php

namespace Tests\Site;

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Mhquickdev\LicenseClient\Http\Middleware\LicenseCheckMiddleware;
use Tests\TestCase;

/* The orders of the website as payments: OrderPayments.php, StudentPaymentController.php, AddPayments.php */
class PaymentTest extends TestCase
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
        config(['website.office_email' => '']);
        Mail::fake();
        Http::preventStrayRequests();
        Http::fake(['website.test/api/admin/orders*' => fn () => Http::response($this->answer), '*' => Http::response('', 503)]);
        $this->admin = User::where('role', 'admin')->firstOrFail();
        $this->teacher = User::where('role', 'instructor')->firstOrFail();
        $this->student = User::where('role', 'student')->firstOrFail();
        Payment::query()->delete();
        Enrollment::query()->delete();
        DB::table('site_accounts')->insert(['website_id' => str_repeat('b', 24), 'user_id' => $this->student->id]);
    }

    public function test_an_order_paid_with_eps_is_a_payment(): void
    {
        [$logo, $seo] = [$this->makeCourse('Logo Design'), $this->makeCourse('SEO')];
        $balance = $this->teacher->balance;
        $order = $this->order('PP-7', [[$logo, 1000], [$seo, 500]], 1400, 'eps', '20261230053527780971');
        $notice = ['number' => 'PP-7', 'name' => 'Rahim', 'phone' => '01733662435', 'email' => 'rahim@company.com', 'courses' => ['Logo Design'], 'total' => 1400,
            'method' => 'eps', 'status' => 'confirmed', 'account' => str_repeat('b', 24), 'courseIds' => [$logo->id, $seo->id], 'paid' => $order];

        $this->website('/api/site/orders', $notice)->assertOk();
        $this->website('/api/site/orders', $notice)->assertOk(); // never twice
        $this->visit([$logo->id, $seo->id], [$order]);

        $payments = Payment::orderByDesc('amount')->get();
        $this->assertSame(['933.00', '467.00'], $payments->pluck('amount')->all()); // the coupon took 100
        $this->assertSame(['67.00', '33.00'], $payments->pluck('discount_amount')->all());
        $this->assertSame(['eps'], $payments->pluck('payment_method')->unique()->all());
        $this->assertSame('2026-12-30 05:36:09', $payments[0]->created_at->format('Y-m-d H:i:s'));
        $this->assertSame([210.0, 1190.0], [(float) $payments->sum('instructor_earning'), (float) $payments->sum('platform_commission')]);
        $this->assertEquals($balance + 210, $this->teacher->fresh()->balance); // 15%, once

        $this->actingAs($this->student)->get('/student/payments')->assertOk()
            ->assertSee('Logo Design')->assertSee('SEO')->assertSee('20261230053527780971')->assertSee('EPS')->assertSee('11:36 AM')->assertSee('1,400');
        $this->get('/student/payments?method=eps')->assertSee('Logo Design');
        $this->get('/student/payments?method=offline')->assertDontSee('20261230053527780971');
        $this->get('/student/payments?search=SEO')->assertSee('467')->assertDontSee('933');
        $this->actingAs($this->admin)->get('/admin/payments')->assertOk()->assertSee('Logo Design');
        $this->get("/admin/payments/{$payments[0]->id}")->assertOk()->assertSee('PP-7');
        $this->get("/admin/students/{$this->student->id}")->assertOk()->assertSee('1,400.00');
    }

    public function test_the_share_of_the_teacher_follows_the_payment(): void
    {
        $balance = fn () => (float) $this->teacher->fresh()->balance;
        $start = $balance();
        $logo = $this->makeCourse('Logo Design');
        $this->change('pending', 'confirmed', $logo, [$logo->id]);
        $payment = Payment::sole();
        $this->assertSame(['748.50', '4241.50'], [$payment->instructor_earning, $payment->platform_commission]);
        $this->assertSame($start + 748.5, $balance());
        $this->actingAs($this->teacher)->get('/instructor/earnings')->assertOk()->assertSee('748.50');

        // Another teacher later: the money goes back from the one who got it
        $logo->update(['instructor_id' => $this->admin->id]);
        $this->change('confirmed', 'cancelled', $logo, []);
        $this->assertSame($start, $balance());
        $this->change('cancelled', 'confirmed', $logo, [$logo->id]);
        $this->assertSame($start + 748.5, $balance());

        // Another part for the institute counts from now on
        $this->actingAs($this->admin)->put('/admin/settings/revenue', ['mode' => 'percentage', 'value' => 80])->assertRedirect();
        $seo = $this->makeCourse('SEO');
        $order = fn (string $number, Course $course, string $mode) => array_replace_recursive($this->order($number, [[$course, 1000]], 1000, 'eps', $number), ['payment' => ['mode' => $mode]]);
        $this->visit([$logo->id, $seo->id], [$order('PP-20', $seo, 'live')]);
        $this->assertSame($start + 948.5, $balance());

        // No share for a test, and none for a course of the institute itself
        [$test, $own] = [$this->makeCourse('Test'), $this->makeCourse('Own')];
        $own->update(['instructor_id' => $this->admin->id]);
        $this->visit([$logo->id, $seo->id, $test->id, $own->id], [$order('PP-21', $test, 'sandbox'), $order('PP-22', $own, 'live')]);
        $this->assertSame(4, Payment::count());
        $this->assertSame($start + 948.5, $balance());
    }

    public function test_an_order_paid_with_bkash_is_a_payment(): void
    {
        $logo = $this->makeCourse('Logo Design');
        $order = $this->order('PP-8', [[$logo, 1000]], 1000, 'bkash', '20261230053527780972');
        $order['payment'] += ['paymentId' => 'TR0011', 'trxId' => 'DIK20PG0H4', 'mode' => 'sandbox'];
        $this->website('/api/site/orders', ['number' => 'PP-8', 'name' => 'Rahim', 'phone' => '01733662435', 'email' => 'rahim@company.com', 'courses' => ['Logo Design'],
            'total' => 1000, 'method' => 'bkash', 'status' => 'confirmed', 'account' => str_repeat('b', 24), 'courseIds' => [$logo->id], 'paid' => $order])->assertOk();

        $payment = Payment::sole();
        $this->assertSame(['bkash', 'TR0011', 'DIK20PG0H4', 'DIK20PG0H4', '1000.00'],
            [$payment->payment_method, $payment->bkash_payment_id, $payment->bkash_trx_id, $payment->transaction_id, $payment->amount]);
        $this->assertStringContainsString('without real money', $payment->notes);
        $this->actingAs($this->student)->get('/student/payments?method=bkash')->assertOk()->assertSee('Logo Design')->assertSee('DIK20PG0H4')->assertSee('bKash');
        $this->actingAs($this->admin)->get("/admin/payments/{$payment->id}")->assertOk()->assertSee('PP-8');
    }

    public function test_only_who_paid_opens_the_receipt(): void
    {
        config(['website.url' => 'http://website.test']);
        $logo = $this->makeCourse('Logo Design');
        $this->change('pending', 'confirmed', $logo, [$logo->id]);
        $address = '/student/payments/'.Payment::sole()->id.'/receipt';

        $this->actingAs($this->student)->get('/student/payments')->assertOk()->assertSee($address)->assertSee('Order PP-1');
        $this->get($address)->assertOk()->assertSee('Logo Design')->assertSee('4,990')->assertSee('PP-1')->assertSee('Cash')
            ->assertSee($this->student->name)->assertSee('Paid')->assertSee('href="'.route('student.payments').'"', false)->assertSee('30 December 2026, 11:36 AM');
        $this->actingAs(User::factory()->create(['role' => 'student']))->get($address)->assertNotFound();

        $this->change('confirmed', 'cancelled', $logo, []);
        $this->actingAs($this->student)->get($address)->assertOk()->assertSee('Refunded');
        Payment::sole()->update(['status' => 'failed']);
        $this->get($address)->assertNotFound();
        $this->get('/student/payments')->assertOk()->assertDontSee($address);
    }

    public function test_the_payment_follows_the_order(): void
    {
        $logo = $this->makeCourse('Logo Design');
        $this->change('pending', 'confirmed', $logo, [$logo->id]);
        $payment = Payment::sole();
        $this->assertSame(['offline', '4990.00', 'completed', 'PP-1'], [$payment->payment_method, $payment->amount, $payment->status, $payment->transaction_id]);

        $this->change('confirmed', 'cancelled', $logo, []);
        $this->assertSame('refunded', $payment->fresh()->status);
        $this->assertSame('cancelled', Enrollment::sole()->status);
        $this->actingAs($this->student)->get('/student/payments')->assertOk()->assertSee('Refunded')->assertViewHas('summary', fn ($sums) => $sums['total_amount'] === 0.0);

        // A visit does not bring it back, the admin does
        $this->visit([], []);
        $this->assertSame('refunded', $payment->fresh()->status);
        $this->change('cancelled', 'confirmed', $logo, [$logo->id]);
        $this->assertSame('completed', Payment::sole()->status);
        $this->assertSame('approved', Enrollment::sole()->status);
    }

    public function test_a_student_never_sees_the_payments_of_others(): void
    {
        $other = User::factory()->create(['role' => 'student']);
        $enrollment = Enrollment::create(['user_id' => $other->id, 'course_id' => $this->makeCourse('Secret Course')->id, 'status' => 'approved', 'enrolled_at' => now()]);
        Payment::forceCreate(['user_id' => $other->id, 'enrollment_id' => $enrollment->id, 'amount' => 10, 'payment_method' => 'eps', 'status' => 'completed', 'transaction_id' => '2026123099']);

        foreach (['', '?search=2026', '?search=Secret', '?search=%25', '?search[]=a&method[]=b'] as $query) {
            $this->actingAs($this->student)->get("/student/payments$query")->assertOk()->assertDontSee('Secret Course')->assertDontSee('2026123099');
        }
    }

    public function test_the_old_orders_get_their_payments_once(): void
    {
        [$logo, $free] = [$this->makeCourse('Logo Design'), $this->makeCourse('Free')];
        foreach ([$logo, $free] as $course) {
            Enrollment::create(['user_id' => $this->student->id, 'course_id' => $course->id, 'status' => 'approved', 'enrolled_at' => now()]);
        }
        $account = ['user' => str_repeat('b', 24)];
        $this->answer = ['pages' => 1, 'items' => [
            $account + $this->order('PP-1', [[$logo, 4990]], 4990, 'bkash', 'ABC123'),
            $account + $this->order('PP-2', [[$free, 0]], 0),
            ['user' => str_repeat('c', 24)] + $this->order('PP-3', [[$logo, 4990]], 4990), // has never opened the dashboard
        ]];

        $this->artisan('site:add-payments')->expectsOutput('1 payments added')->assertOk();
        $this->artisan('site:add-payments')->expectsOutput('0 payments added')->assertOk();
        $this->assertSame('ABC123', Payment::sole()->transaction_id);
        $this->assertSame('approved', Enrollment::where('course_id', $free->id)->value('status'));
    }

    private function order(string $number, array $items, int $total, string $method = 'cash', ?string $transaction = null): array
    {
        return [
            'number' => $number,
            'total' => $total,
            'updatedAt' => '2026-12-30T05:36:10.000Z',
            'items' => array_map(fn ($item) => ['courseId' => $item[0]->id, 'title' => $item[0]->title, 'price' => $item[1], 'mode' => 'online'], $items),
            ...($total > 0 ? ['payment' => ['method' => $method] + ($transaction ? ['transactionId' => $transaction, 'paidAt' => '2026-12-30T05:36:09.913Z'] : [])] : []),
        ];
    }

    /* The admin changes an order, and the website answers */
    private function change(string $before, string $after, Course $course, array $confirmed): void
    {
        $this->answer = ['before' => $before, 'courses' => $confirmed, 'item' => ['user' => str_repeat('b', 24), 'name' => 'Rahim', 'email' => 'rahim@company.com', 'status' => $after]
            + $this->order('PP-1', [[$course, 4990]], 4990)];
        $this->actingAs($this->admin)->put('/admin/website/orders/'.str_repeat('a', 24), ['status' => $after])->assertRedirect();
    }

    private function visit(array $courses, array $orders): void
    {
        $this->website('/api/site/accounts/'.str_repeat('b', 24), ['isNew' => false, 'role' => 'student', 'name' => 'S', 'email' => 's@company.com', 'phone' => '01733662435', 'courses' => $courses, 'orders' => $orders])->assertOk();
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
