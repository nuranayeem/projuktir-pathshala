<?php

namespace Tests\Site;

use App\Models\User;
use App\Site\WebsiteTexts;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

/* The pages to sign in, in the design of the website */
class SignInTest extends TestCase
{
    use RefreshDatabase;

    protected $seed = true;

    protected function setUp(): void
    {
        parent::setUp();
        Http::preventStrayRequests();
        $this->assertSame('dashboard_test', config('database.connections.mysql.database'));
        Mail::fake();
        Notification::fake();
        Storage::fake('public');
    }

    public function test_every_page_has_our_design_also_when_the_website_is_off(): void
    {
        foreach (['/ppi-admin', '/forgot-password', '/reset-password/abc'] as $page) {
            $this->get($page)->assertOk()
                ->assertSee('Build skills,')->assertSee('assets/site/sign-in.css')
                ->assertSee('http://website.test/images/logo.png')->assertDontSee('Eduex');
        }
    }

    public function test_the_texts_come_from_the_website(): void
    {
        Http::fake([
            'website.test/api/admin/sections/loginForm' => Http::response(['content' => ['button' => ['bn' => 'নতুন লেখা', 'en' => 'Changed text']]]),
            'website.test/api/admin/layout' => Http::response(['groups' => [['path' => '/offers', 'status' => 'hidden'], ['path' => '/about', 'status' => 'live']]]),
            '*' => Http::response('', 503),
        ]);
        $this->get('/ppi-admin')->assertOk()->assertSee('Changed text')->assertSee('Build skills,')
            ->assertDontSee('http://website.test/offers')->assertSee('http://website.test/about');
        $this->assertTrue(Cache::has('website.texts'));
        WebsiteTexts::forget();
        $this->assertFalse(Cache::has('website.texts'));
    }

    public function test_the_language_can_be_changed(): void
    {
        $this->from('/ppi-admin')->get('/site-language/bn')->assertRedirect('/ppi-admin')->assertCookie('website_editor_language', 'bn');
        $this->withCookie('website_editor_language', 'bn')->get('/ppi-admin')->assertSee('ড্যাশবোর্ডে লগইন')->assertSee('<html lang="bn">', false);
    }

    public function test_the_messages_are_in_bangla_too(): void
    {
        $this->withCookie('website_editor_language', 'bn');
        $this->from('/ppi-admin')->post('/login', ['email' => 'nobody@example.com', 'password' => 'wrong-one']);
        $this->get('/ppi-admin')->assertSee('ইমেইল অথবা পাসওয়ার্ড ঠিক নেই');
        $this->from('/ppi-admin')->post('/login', []);
        $this->get('/ppi-admin')->assertSee('এই ঘরটি পূরণ করুন');
    }

    public function test_students_and_teachers_sign_in_on_the_website(): void
    {
        $this->get('/login')->assertRedirect('http://website.test/sign-in');
        $this->get('/register')->assertRedirect('http://website.test/sign-in?mode=signup');
        $this->get('/become-instructor')->assertRedirect('http://website.test/sign-in?mode=signup&role=teacher');
        // The staff comes back from a new password
        $this->get('/login', ['referer' => url('/reset-password/abc')])->assertRedirect('/ppi-admin');
    }

    public function test_ppi_admin_is_the_door_of_the_dashboard(): void
    {
        $this->get('/ppi-admin')->assertOk()->assertSee('Dashboard login')->assertSee('action="'.route('login').'"', false)
            ->assertDontSee('Sign up');
        $this->get('/admin/courses')->assertRedirect('/ppi-admin');
        $this->get('/student/dashboard')->assertRedirect(route('login'));

        $this->from('/ppi-admin')->post('/login', ['email' => 'admin@eduex.com', 'password' => 'wrong-one'])->assertRedirect('/ppi-admin');
        $this->get('/ppi-admin')->assertSee('The provided credentials do not match our records.');

        foreach (['admin', 'instructor', 'student'] as $role) {
            $this->actingAs(User::where('email', "$role@eduex.com")->firstOrFail());
            $this->get('/ppi-admin')->assertRedirect("/$role/dashboard");
            $this->get('/login')->assertRedirect('/ppi-admin');
        }
    }

    public function test_signing_in(): void
    {
        $this->from('/ppi-admin')->post('/login', ['email' => 'admin@eduex.com', 'password' => 'wrong-one'])->assertRedirect('/ppi-admin');
        $this->get('/ppi-admin')->assertSee('The provided credentials do not match our records.')->assertSee('value="admin@eduex.com"', false);
        $this->assertGuest();

        $this->post('/login', ['email' => 'admin@eduex.com', 'password' => 'password', 'remember' => '1'])->assertRedirect();
        $this->assertAuthenticated();
    }

    public function test_a_new_password(): void
    {
        $user = User::where('email', 'student@eduex.com')->firstOrFail();
        $this->from('/forgot-password')->post('/forgot-password', ['email' => $user->email])->assertRedirect('/forgot-password')->assertSessionHasNoErrors();

        $token = Password::createToken($user);
        $this->get("/reset-password/$token?email={$user->email}")->assertSee('value="'.$token.'"', false)->assertSee('value="student@eduex.com"', false);
        $this->post('/reset-password', ['token' => $token, 'email' => $user->email, 'password' => 'long-enough-2', 'password_confirmation' => 'long-enough-2'])
            ->assertSessionHasNoErrors();
        $this->assertTrue(password_verify('long-enough-2', $user->refresh()->password));
    }

    public function test_the_page_for_a_code(): void
    {
        $user = User::where('email', 'student@eduex.com')->firstOrFail();
        $this->withSession(['otp_login_user_id' => $user->id])->get('/login/otp')->assertOk()
            ->assertSee('name="code"', false)->assertSee('Build skills,');
    }
}
