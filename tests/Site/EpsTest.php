<?php

namespace Tests\Site;

use App\Models\Course;
use App\Models\Payment;
use App\Models\PaymentGatewaySetting;
use App\Models\SubscriptionPlan;
use App\Models\User;
use App\Services\PaymentGateways\EpsGatewayService;
use App\Services\PaymentGatewayService;
use App\Site\EpsPayments;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Notification;
use Laravel\Sanctum\Sanctum;
use Mhquickdev\LicenseClient\Http\Middleware\LicenseCheckMiddleware;
use Tests\TestCase;

/* The dashboard pays with EPS as the guide of EPS wants it. EPS itself is not asked here */
class EpsTest extends TestCase
{
    use RefreshDatabase;

    protected $seed = true;

    private User $student;

    private Course $course;

    private array $answer = [];

    private int $code = 200;

    protected function setUp(): void
    {
        parent::setUp();
        Http::preventStrayRequests();
        $this->assertSame('dashboard_test', config('database.connections.mysql.database'));
        $this->withoutMiddleware(LicenseCheckMiddleware::class);
        Notification::fake();

        PaymentGatewaySetting::where('identifier', 'eps')->firstOrFail()->update(['is_enabled' => true, 'credentials' => [
            'mode' => 'sandbox', 'merchant_id' => 'm', 'store_id' => 's', 'username' => 'u@example.com', 'password' => 'test', 'hash_key' => 'test',
        ]]);
        app(PaymentGatewayService::class)->refreshCache();

        $this->student = User::factory()->create(['role' => 'student']);
        $this->course = Course::create(['instructor_id' => User::where('role', 'instructor')->value('id'), 'title' => 'Logo Design',
            'pricing_model' => 'paid', 'regular_price' => 500, 'status' => 'published', 'visibility' => 'public']);

        Http::fake([
            '*/v1/Auth/GetToken' => Http::response(['token' => 'token']),
            '*/v1/EPSEngine/InitializeEPS' => Http::response(['RedirectURL' => 'https://eps.test/pay']),
            '*/v1/EPSEngine/CheckMerchantTransactionStatus*' => fn () => Http::response($this->answer, $this->code),
        ]);
    }

    public function test_the_request_has_what_the_guide_asks_for(): void
    {
        $payment = $this->order();
        $sent = Http::recorded(fn (Request $request) => str_ends_with($request->url(), 'InitializeEPS'))->sole()[0];

        foreach (['merchantId', 'storeId', 'CustomerOrderId', 'merchantTransactionId', 'transactionTypeId', 'totalAmount', 'successUrl', 'failUrl', 'cancelUrl',
            'customerName', 'customerEmail', 'customerAddress', 'customerCity', 'customerState', 'customerPostcode', 'customerCountry', 'customerPhone', 'productName'] as $field) {
            $this->assertNotEmpty($sent[$field] ?? null, $field);
        }
        $number = $payment->eps_merchant_transaction_id;
        $this->assertMatchesRegularExpression('/^\d{10,}$/', $number);
        $this->assertSame($number, $sent['merchantTransactionId']);
        $this->assertSame(base64_encode(hash_hmac('sha512', $number, 'test', true)), $sent->header('x-hash')[0]);
    }

    public function test_the_numbers_are_different(): void
    {
        $this->assertSame('17670000001000120000005', EpsPayments::makeNumber('EPS_12_5_1767000000'));
        $this->assertSame('17670000002000120000005', EpsPayments::makeNumber('EPS_SUB_12_5_1767000000'));
        $this->assertSame('17670000001000120000005', EpsPayments::makeNumber('17670000001000120000005'));
        $this->assertSame('EPS_12_5', EpsPayments::makeNumber('EPS_12_5'));
    }

    public function test_a_paid_order_opens_the_course(): void
    {
        $payment = $this->order();
        $this->eps($payment);
        $this->back($payment)->assertRedirect(route('enrollment.success', $payment->enrollment_id));

        $this->assertSame('completed', $payment->fresh()->status);
        $this->assertSame('EPS-77', $payment->fresh()->eps_transaction_id);
        $this->assertSame('approved', $payment->enrollment->fresh()->status);
        $this->assertAuthenticatedAs($this->student);

        $asked = count(Http::recorded());
        $this->back($payment)->assertRedirect(route('student.dashboard')); // again: nothing twice
        $this->assertCount($asked, Http::recorded());
    }

    public function test_success_in_the_address_is_not_a_payment(): void
    {
        $payment = $this->order();
        $answers = [
            [['Status' => 'Failed'], 200], [['Status' => 'Pending'], 200], [[], 200], [[], 500],
            [['Status' => 'Success', 'TotalAmount' => '1'], 200],
            [['Status' => 'Success', 'TotalAmount' => null], 200],
            [['Status' => 'Success', 'MerchantTransactionId' => '12345678901'], 200],
        ];
        foreach ($answers as [$answer, $code]) {
            $this->eps($payment, $answer, $code);
            $this->back($payment, ['Status' => 'Success', 'status' => 'paid'])->assertRedirect();
            $this->assertSame('pending', $payment->fresh()->status, json_encode($answer));
            $this->assertSame('pending', $payment->enrollment->fresh()->status);
        }
        $this->get('/payment/eps/callback?Status=Success&MerchantTransactionId=99999999999')->assertRedirect(route('courses'));
        $this->get('/payment/eps/callback?Status=Success&MerchantTransactionId[]=1')->assertRedirect(route('courses'));

        $this->eps($payment); // the answer came late
        $this->back($payment);
        $this->assertSame('completed', $payment->fresh()->status);
    }

    public function test_the_address_does_not_sign_anybody_in(): void
    {
        $payment = $this->order();
        $this->app['auth']->guard()->logout();
        $this->eps($payment);

        $this->back($payment)->assertRedirect('http://website.test/sign-in');
        $this->assertSame('completed', $payment->fresh()->status); // the money is not lost
        $this->assertGuest();
        $this->back($payment)->assertRedirect('http://website.test/sign-in');
        $this->assertGuest();
    }

    public function test_a_form_from_eps_becomes_an_address(): void
    {
        $payment = $this->order();
        $this->post('/payment/eps/callback', ['MerchantTransactionId' => $payment->eps_merchant_transaction_id, 'Status' => 'Success'])
            ->assertStatus(303)
            ->assertRedirect(route('payment.eps.callback', ['MerchantTransactionId' => $payment->eps_merchant_transaction_id]));
        $this->assertSame('pending', $payment->fresh()->status);
    }

    public function test_the_app_can_pay_too(): void
    {
        Sanctum::actingAs($this->student);
        $order = $this->postJson("/api/courses/{$this->course->id}/enroll", ['payment_method' => 'eps'])->assertOk();
        $payment = Payment::where('payment_method', 'eps')->latest('id')->firstOrFail();
        $this->assertMatchesRegularExpression('/^\d{10,}$/', $payment->eps_merchant_transaction_id);
        $check = fn () => $this->postJson('/api/payments/eps/verify', $order->json()); // with the number of EduEx

        $this->eps($payment, ['Status' => 'Success', 'TotalAmount' => '1']);
        $check()->assertStatus(400);
        $this->assertNotSame('completed', $payment->fresh()->status);

        $this->eps($payment);
        $check()->assertOk()->assertJson(['success' => true]);
        $this->assertSame('completed', $payment->fresh()->status);
    }

    public function test_a_subscription_is_paid_the_same_way(): void
    {
        $plan = SubscriptionPlan::create(['name' => 'Monthly', 'slug' => 'monthly', 'price' => 300, 'billing_period' => 'monthly', 'duration_days' => 30, 'status' => 'active']);
        $payment = Payment::create(['user_id' => $this->student->id, 'subscription_plan_id' => $plan->id, 'payment_method' => 'eps', 'amount' => 300,
            'status' => 'pending', 'eps_merchant_transaction_id' => "EPS_SUB_{$plan->id}_{$this->student->id}_1767000000"]);
        $this->actingAs($this->student);

        $this->eps($payment, ['Status' => 'Success', 'TotalAmount' => '1']);
        $this->back($payment, ['Status' => 'Success']);
        $this->assertSame('pending', $payment->fresh()->status);

        $this->eps($payment);
        $this->back($payment)->assertRedirect(route('student.subscription'));
        $this->assertSame('completed', $payment->fresh()->status);
        $this->assertNotNull($this->student->fresh()->activeSubscription());
    }

    private function order(): Payment
    {
        $this->actingAs($this->student)
            ->post("/courses/{$this->course->id}/checkout", ['payment_method' => 'eps'])
            ->assertRedirect('https://eps.test/pay');

        return Payment::where('payment_method', 'eps')->with('enrollment')->latest('id')->firstOrFail();
    }

    private function eps(Payment $payment, array $answer = ['Status' => 'Success'], int $code = 200): void
    {
        $this->code = $code;
        $this->answer = $answer === [] ? [] : $answer + [
            'MerchantTransactionId' => $payment->eps_merchant_transaction_id,
            'EpsTransactionId' => 'EPS-77',
            'TotalAmount' => number_format(app(EpsGatewayService::class)->convertToBdt((float) $payment->amount), 2, '.', ''),
        ];
    }

    private function back(Payment $payment, array $more = [])
    {
        return $this->get('/payment/eps/callback?'.http_build_query(['MerchantTransactionId' => $payment->eps_merchant_transaction_id] + $more));
    }
}
