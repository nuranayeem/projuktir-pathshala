<?php

namespace Tests\Site;

use App\Models\PaymentGatewaySetting;
use App\Models\User;
use App\Services\PaymentGateways\EpsGatewayService;
use App\Services\PaymentGatewayService;
use App\Site\GatewaySettings;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Mhquickdev\LicenseClient\Http\Middleware\LicenseCheckMiddleware;
use Tests\TestCase;

/* The two accounts of EPS and of bKash in Settings > Payment Gateways, and how the website gets them */
class GatewaySettingsTest extends TestCase
{
    use RefreshDatabase;

    protected $seed = true;

    private const PAGE = '/admin/settings/gateways';

    private const DEMO = ['merchant_id' => 'demo-m', 'store_id' => 'demo-s', 'username' => 'demo@example.com', 'password' => 'demo-secret', 'hash_key' => 'demo-hash'];

    private const SHOP = ['merchant_id' => 'shop-m', 'store_id' => 'shop-s', 'username' => 'shop@example.com', 'password' => 'shop-secret', 'hash_key' => 'shop-hash'];

    private const BKASH = ['app_key' => 'app-k', 'app_secret' => 'app-secret', 'username' => 'bkash-u', 'password' => 'bkash-secret'];

    protected function setUp(): void
    {
        parent::setUp();
        $this->assertSame('dashboard_test', config('database.connections.mysql.database'));
        $this->withoutMiddleware(LicenseCheckMiddleware::class);
        Http::preventStrayRequests();
        $this->actingAs(User::where('email', 'admin@eduex.com')->first());
    }

    public function test_the_admin_changes_between_sandbox_and_live(): void
    {
        $this->send(['mode' => 'sandbox', 'gateway' => ['sandbox' => self::DEMO, 'live' => self::SHOP], 'testers' => "One@Example.com,\ntwo@example.com one@example.com"])
            ->assertSessionHasNoErrors()->assertRedirect(route('admin.settings.gateways.index').'#eps-form');
        $eps = $this->website();
        $this->assertSame([true, 'sandbox', ['one@example.com', 'two@example.com']], [$eps['isOn'], $eps['mode'], $eps['testers']]);
        $this->assertSame(['merchantId' => 'demo-m', 'storeId' => 'demo-s', 'username' => 'demo@example.com', 'password' => 'demo-secret', 'hashKey' => 'demo-hash'], $eps['accounts']['sandbox']);

        // The secrets are not on the page, not readable in the database, and stay when their fields are empty
        $page = $this->get(self::PAGE)->assertOk()->assertSee('eps-form')->assertSee('shop-m');
        $row = DB::table('payment_gateway_settings')->where('identifier', 'eps')->value('credentials');
        foreach (['demo-secret', 'demo-hash', 'shop-secret', 'shop-hash'] as $secret) {
            $page->assertDontSee($secret);
            $this->assertStringNotContainsString($secret, $row);
        }
        $empty = ['password' => '', 'hash_key' => ''];
        $this->send(['mode' => 'live', 'gateway' => ['sandbox' => $empty + self::DEMO, 'live' => $empty + self::SHOP]])->assertSessionHasNoErrors();
        $eps = $this->website();
        $this->assertSame(['live', 'shop-secret', 'demo-hash'], [$eps['mode'], $eps['accounts']['live']['password'], $eps['accounts']['sandbox']['hashKey']]);
        $this->assertSame('shop-secret', app(EpsGatewayService::class)->credentials()['password']);
        $this->assertSame('https://pgapi.eps.com.bd', app(EpsGatewayService::class)->getBaseUrl());

        $this->send(['is_enabled' => null, 'mode' => 'live'])->assertSessionHasNoErrors();
        $this->assertFalse($this->website()['isOn']);
    }

    public function test_an_account_with_empty_fields_can_not_be_chosen(): void
    {
        $this->send(['mode' => 'sandbox', 'gateway' => ['sandbox' => self::DEMO]])->assertSessionHasNoErrors();
        $this->send(['mode' => 'live', 'gateway' => ['sandbox' => self::DEMO, 'live' => ['hash_key' => ''] + self::SHOP]])->assertSessionHasErrors('mode');
        $this->assertNull(session()->getOldInput('gateway.live.password'));
        $this->assertSame('shop-m', session()->getOldInput('gateway.live.merchant_id'));
        $this->send(['mode' => 'other'])->assertSessionHasErrors('mode');
        $this->send(['mode' => 'sandbox', 'gateway' => ['sandbox' => self::DEMO], 'testers' => 'nobody'])->assertSessionHasErrors('testers');
        $eps = $this->website();
        $this->assertSame('sandbox', $eps['mode']);
        $this->assertNull($eps['accounts']['live']);
    }

    public function test_the_connection_is_checked_with_the_right_account(): void
    {
        Http::fake(['https://pgapi.eps.com.bd/*' => Http::response(['token' => 'token']), 'https://sandboxpgapi.eps.com.bd/*' => Http::response(['token' => null, 'errorMessage' => 'wrong'])]);
        $form = ['mode' => 'sandbox', 'gateway' => ['sandbox' => self::DEMO, 'live' => self::SHOP]];
        $this->send($form + ['check' => 'live'])->assertSessionHasNoErrors();
        Http::assertSent(fn (Request $request) => $request->url() === 'https://pgapi.eps.com.bd/v1/Auth/GetToken' && $request['userName'] === 'shop@example.com');
        $this->send($form + ['check' => 'sandbox'])->assertRedirect(); // says that EPS did not accept it
        Http::assertSentCount(2);
        $this->assertSame('sandbox', $this->website()['mode']);
    }

    public function test_bkash_is_switched_on_and_off_by_itself(): void
    {
        $eps = $this->website();
        $this->assertFalse($this->website('bkash')['isOn']);
        $this->send(['mode' => 'sandbox', 'form' => 'bkash'], 'bkash')->assertSessionHasErrors('mode'); // no account yet
        $this->get(self::PAGE)->assertOk()->assertSee('Please fill in all fields of Sandbox (test) first.')->assertSee('id="bkash-form"', false);

        $this->send(['mode' => 'sandbox', 'gateway' => ['sandbox' => self::BKASH]], 'bkash')
            ->assertSessionHasNoErrors()->assertRedirect(route('admin.settings.gateways.index').'#bkash-form');
        $bkash = $this->website('bkash');
        $this->assertSame([true, 'sandbox', null], [$bkash['isOn'], $bkash['mode'], $bkash['accounts']['live']]);
        $this->assertSame(['appKey' => 'app-k', 'appSecret' => 'app-secret', 'username' => 'bkash-u', 'password' => 'bkash-secret'], $bkash['accounts']['sandbox']);
        $this->assertSame($eps, $this->website()); // EPS did not change
        $this->get(self::PAGE)->assertSee('app-k')->assertDontSee('app-secret')->assertDontSee('bkash-secret');
        $this->assertStringNotContainsString('bkash-secret', DB::table('payment_gateway_settings')->where('identifier', 'bkash')->value('credentials'));

        $this->send(['is_enabled' => null, 'mode' => 'sandbox', 'gateway' => ['sandbox' => ['app_secret' => '', 'password' => ''] + self::BKASH]], 'bkash')->assertSessionHasNoErrors();
        $bkash = $this->website('bkash');
        $this->assertSame([false, 'app-secret'], [$bkash['isOn'], $bkash['accounts']['sandbox']['appSecret']]); // off, and still saved
    }

    public function test_the_website_checks_the_account_of_bkash(): void
    {
        config(['website.url' => 'http://website.test']);
        Http::fake(['http://website.test/api/admin/payments/bkash/check' => Http::sequence()->push(['problem' => null])->push(['problem' => '9999 Invalid'])->push('', 502)]);
        $form = ['mode' => 'sandbox', 'check' => 'sandbox', 'gateway' => ['sandbox' => self::BKASH]];
        foreach (['bKash accepts the account', 'bKash did not accept', 'there was no answer'] as $text) {
            $this->send($form, 'bkash')->assertSessionHasNoErrors();
            $this->get(self::PAGE)->assertSee($text);
        }
        Http::assertSent(fn (Request $request) => $request['mode'] === 'sandbox' && $request['appSecret'] === 'app-secret' && $request->hasHeader('X-Dashboard-Key'));
        $this->send(['is_enabled' => null, 'check' => 'live'] + $form, 'bkash');
        Http::assertSentCount(3); // nothing to check
    }

    public function test_what_the_form_of_eduex_saved_still_works(): void
    {
        PaymentGatewaySetting::where('identifier', 'eps')->first()->update(['is_enabled' => true, 'credentials' => ['mode' => 'live'] + self::SHOP]);
        $eps = $this->website();
        $this->assertSame(['live', 'shop-secret', null], [$eps['mode'], $eps['accounts']['live']['password'], $eps['accounts']['sandbox']]);
    }

    public function test_the_other_gateways_keep_the_form_of_eduex(): void
    {
        $this->put(self::PAGE.'/stripe', ['is_enabled' => 1, 'credentials' => ['key' => 'k', 'secret' => 's']])->assertRedirect();
        $this->assertSame(['key' => 'k', 'secret' => 's'], PaymentGatewaySetting::where('identifier', 'stripe')->value('credentials'));
        config(['website.show_unused' => true]);
        $this->get(self::PAGE)->assertOk()->assertSee('credentials[secret]', false)->assertDontSee('credentials[hash_key]', false);
    }

    public function test_nobody_else_gets_the_accounts(): void
    {
        $this->postJson('/api/site/payment-settings')->assertUnauthorized();
        $this->postJson('/api/site/payment-settings', [], ['X-Dashboard-Key' => 'wrong'])->assertUnauthorized();
        $this->actingAs(User::factory()->create(['role' => 'student']));
        $this->assertNotSame(200, $this->get(self::PAGE)->status());
        $this->send(['mode' => 'live', 'gateway' => ['live' => self::SHOP]]);
        $this->assertSame([], GatewaySettings::get('eps')['accounts']['live']);
    }

    private function send(array $form, string $gateway = 'eps')
    {
        return $this->from(self::PAGE)->put(self::PAGE."/$gateway", $form + ['is_enabled' => 1]);
    }

    private function website(string $gateway = 'eps'): array
    {
        return $this->postJson('/api/site/payment-settings', [], ['X-Dashboard-Key' => 'only-for-the-tests-only-for-the-tests'])->assertOk()->json($gateway);
    }
}
