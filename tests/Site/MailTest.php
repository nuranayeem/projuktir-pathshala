<?php

namespace Tests\Site;

use App\Models\User;
use App\Site\SiteMail;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Mhquickdev\LicenseClient\Http\Middleware\LicenseCheckMiddleware;
use Tests\TestCase;

/* The website sends its emails through the dashboard */
class MailTest extends TestCase
{
    use RefreshDatabase;

    private const URL = '/api/site/mail/reset-password';

    protected $seed = true;

    protected function setUp(): void
    {
        parent::setUp();
        $this->assertSame('dashboard_test', config('database.connections.mysql.database'));
        $this->withoutMiddleware(LicenseCheckMiddleware::class);
        Http::preventStrayRequests();
        Http::fake([
            'website.test/api/admin/sections/socialLinks' => Http::response(['content' => [
                ['name' => 'Facebook', 'link' => 'https://facebook.com/our-page'], ['name' => 'YouTube', 'link' => '#'],
            ]]),
            'website.test/api/admin/layout' => Http::response(['groups' => [['path' => '/blog', 'status' => 'hidden']]]),
            '*' => Http::response('', 503),
        ]);
    }

    public function test_the_look_of_every_email(): void
    {
        config(['website.office_email' => 'info@company.com']);
        foreach (SiteMail::TEXTS as $kind => $languages) {
            foreach (array_keys($languages) as $language) {
                $email = new SiteMail($kind, ['language' => $language] + $this->form());
                $html = $email->render();
                preg_match_all('#http://website\.test(/images/[\w/-]+\.png)#', $html, $pictures);
                $this->assertGreaterThanOrEqual(2, count($pictures[1]), $kind);
                $email->assertDontSeeInHtml('/images/email/signed-in.png');
                $email->assertDontSeeInHtml('/images/email/welcome.png');
                $email->assertDontSeeInHtml('/images/email/new-order.png');
                $email->assertDontSeeInHtml('/images/email/password.png');
                foreach (is_dir(base_path('../client/public')) ? $pictures[1] : [] as $picture) {
                    $this->assertFileExists(base_path('../client/public'.$picture));
                }
                $email->assertSeeInHtml('https://facebook.com/our-page');
                $email->assertDontSeeInHtml('youtube.png'); // has no link yet
                $email->assertDontSeeInHtml('http://website.test/blog'); // a hidden page
                $email->assertSeeInHtml('http://website.test/courses');

                $isOffice = str_starts_with($kind, 'office-');
                $email->assertSeeInHtml($isOffice ? 'info@company.com' : 'new@example.com');
                $this->assertSame(! $isOffice, str_contains($html, 'https://wa.me/8801733662435'));
            }
        }
    }

    public function test_only_the_website_may_send(): void
    {
        Mail::fake();
        $this->postJson(self::URL, $this->form())->assertUnauthorized();
        $this->ask(['link' => 'https://other.test/sign-in?mode=reset#abc'])->assertUnprocessable();
        $this->ask(['link' => 'http://website.test.other.test/sign-in?mode=reset#abc'])->assertUnprocessable();
        Mail::assertNothingSent();
    }

    public function test_the_email_has_the_link_in_the_language_of_the_visitor(): void
    {
        Mail::fake();
        $this->ask()->assertOk();
        $this->ask(['language' => 'bn'])->assertOk();
        Mail::assertSent(SiteMail::class, 2);
        Mail::assertSent(SiteMail::class, fn ($mail) => $mail->hasTo('new@example.com'));

        $email = new SiteMail('reset-password', ['name' => '<b>Rahim</b>'] + $this->form());
        $email->assertSeeInHtml('http://website.test/sign-in?mode=reset#abc');
        $email->assertSeeInHtml('<b>Rahim</b>'); // as a text, not as HTML
        $email->assertSeeInText('http://website.test/sign-in?mode=reset#abc');
        $email->assertSeeInText('60 minutes');
        (new SiteMail('reset-password', ['language' => 'bn'] + $this->form()))->assertSeeInHtml('নতুন পাসওয়ার্ড দিন');
    }

    public function test_answers_go_to_the_office(): void
    {
        config(['mail.default' => 'array']);
        $this->ask()->assertOk();
        $email = Mail::mailer('array')->getSymfonyTransport()->messages()->last()->getOriginalMessage();
        $this->assertSame('office@example.com', $email->getReplyTo()[0]->getAddress());
    }

    public function test_a_failure_is_told(): void
    {
        config(['mail.default' => 'smtp', 'mail.mailers.smtp.host' => '127.0.0.1', 'mail.mailers.smtp.port' => 1, 'mail.mailers.smtp.timeout' => 2]);
        $this->ask()->assertStatus(502);

        config(['mail.default' => 'log']);
        $this->app['env'] = 'production';
        $this->ask()->assertStatus(503);
    }

    public function test_the_other_emails_of_the_website(): void
    {
        Mail::fake();
        $form = ['name' => 'Rahim', 'email' => 'rahim.uddin@gmail.com', 'language' => 'en', 'link' => 'http://website.test/dashboard'];
        $visit = ['course' => 'Web Development', 'place' => 'Dhaka, Bangladesh', 'device' => ''];
        $send = fn (string $kind, array $more = []) => $this->withHeader('X-Dashboard-Key', config('website.key'))
            ->postJson("/api/site/mail/$kind", $more + $form);

        foreach (['welcome', 'welcome-teacher', 'signed-in-student', 'signed-in-teacher', 'signed-in-admin'] as $kind) {
            $send($kind)->assertOk();
            Mail::assertSent(SiteMail::class, fn ($mail) => $mail->kind === $kind && $mail->hasTo('rahim.uddin@gmail.com'));
        }
        $send('reset-password')->assertUnprocessable(); // needs its minutes
        $send('verify-email')->assertUnprocessable();
        $send('verify-email', ['minutes' => 1440])->assertOk();
        (new SiteMail('verify-email', ['minutes' => 1440] + $form))->assertSeeInHtml('for 24 hours');
        $send('teacher-rejected')->assertNotFound(); // only the dashboard itself sends this
        $send('signed-in-student', ['visit' => ['other' => 'x']])->assertUnprocessable();
        $send('other')->assertNotFound();

        $this->travelTo('2026-12-26 14:30:00 UTC');
        $email = new SiteMail('signed-in-teacher', ['visit' => $visit] + $form);
        foreach (['rahim.uddin@gmail.com', '26 Dec 2026, 8:30 PM', 'Dhaka, Bangladesh', 'Web Development', 'Congratulations', 'as a teacher'] as $text) {
            $email->assertSeeInHtml($text);
            $email->assertSeeInText($text);
        }
        $email->assertDontSeeInHtml('Device'); // not known
        $email->assertDontSeeInHtml('not me');
        $student = new SiteMail('signed-in-student', ['visit' => $visit] + $form);
        $student->assertSeeInHtml('as a student');
        $student->assertDontSeeInHtml('Web Development'); // only for a teacher
        $email->assertSeeInHtml('http://website.test/images/logo.png');
        (new SiteMail('welcome', $form))->assertSeeInHtml('Choose a course you like');
        (new SiteMail('reset-password', ['language' => 'bn', 'minutes' => 60] + $form))->assertSeeInHtml('৬০ মিনিট');
        (new SiteMail('signed-in-student', ['language' => 'bn', 'visit' => $visit] + $form))->assertSeeInHtml('জায়গা');
    }

    public function test_who_signs_in_at_the_dashboard_gets_an_email(): void
    {
        Mail::fake();
        config(['website.office_email' => 'info@company.com']);
        $admin = User::where('role', 'admin')->first();
        $admin->forceFill(['password' => bcrypt('local-password')])->save();
        $signIn = fn (string $password) => $this
            ->withHeaders(['X-Visitor-place' => 'Dhaka%2C%20Bangladesh', 'X-Visitor-device' => 'Chrome%2C%20Windows'])
            ->post('/login', ['email' => $admin->email, 'password' => $password]);

        $signIn('wrong-password');
        Mail::assertNothingSent();

        // One for the admin, one for the office
        $signIn('local-password');
        $this->assertAuthenticatedAs($admin);
        Mail::assertSent(SiteMail::class, 2);
        Mail::assertSent(SiteMail::class, fn ($mail) => $mail->kind === 'office-signed-in' && $mail->hasTo('info@company.com'));
        Mail::assertSent(SiteMail::class, function ($mail) use ($admin) {
            if ($mail->kind !== 'signed-in-admin') {
                return false;
            }
            $mail->assertSeeInHtml('Dhaka, Bangladesh');
            $mail->assertSeeInHtml('Chrome, Windows');
            $mail->assertSeeInHtml('as an admin');
            $mail->assertSeeInHtml('http://website.test/ppi-admin');

            return $mail->hasTo($admin->email);
        });

        $this->get('/admin/dashboard'); // only for signing in, not for every page
        Mail::assertSent(SiteMail::class, 2);
    }

    public function test_the_office_hears_about_everybody(): void
    {
        $form = ['name' => 'Rahim', 'email' => 'rahim@company.com', 'language' => 'bn', 'link' => 'http://website.test/dashboard',
            'visit' => ['course' => 'Web Development', 'place' => 'Dhaka, Bangladesh', 'device' => 'Chrome, Windows']];
        $send = fn (string $kind, array $more = []) => $this->withHeader('X-Dashboard-Key', config('website.key'))
            ->postJson("/api/site/mail/$kind", $more + $form);
        $kinds = [
            'welcome' => ['office-signed-up', 'Student'], 'welcome-teacher' => ['office-signed-up', 'Teacher'],
            'signed-in-student' => ['office-signed-in', 'Student'], 'signed-in-teacher' => ['office-signed-in', 'Teacher'],
        ];
        config(['website.office_email' => 'info@company.com']);
        foreach ($kinds as $kind => [$notice, $role]) {
            Mail::fake();
            $send($kind)->assertOk();
            Mail::assertSent(SiteMail::class, 2);
            Mail::assertSent(SiteMail::class, fn ($mail) => $mail->kind === $kind && $mail->hasTo('rahim@company.com'));
            Mail::assertSent(SiteMail::class, function ($mail) use ($notice, $role) {
                if ($mail->kind !== $notice) {
                    return false;
                }
                foreach (['Rahim', $role, 'rahim@company.com', 'Dhaka, Bangladesh', 'Chrome, Windows', 'http://website.test/ppi-admin'] as $text) {
                    $mail->assertSeeInHtml($text);
                    $mail->assertSeeInText($text);
                }

                return $mail->hasTo('info@company.com');
            });
        }

        // Never the link for a new password, and nobody can ask for a notice from outside
        Mail::fake();
        $send('reset-password', ['minutes' => 60])->assertOk();
        Mail::assertSent(SiteMail::class, 1);
        $send('office-signed-up')->assertNotFound();

        // Without an office only the person gets an email
        config(['website.office_email' => '']);
        Mail::fake();
        $send('welcome')->assertOk();
        Mail::assertSent(SiteMail::class, 1);
    }

    public function test_the_office_hears_about_an_order(): void
    {
        config(['website.office_email' => 'info@company.com']);
        $order = ['number' => 'PP-123456', 'name' => 'Rahim', 'phone' => '01733662435', 'email' => 'rahim@company.com',
            'courses' => ['Logo Design (online)', 'SEO (recorded)'], 'total' => 4990, 'method' => 'cash', 'status' => 'pending'];
        $send = fn (array $more = [], ?string $key = null) => $this
            ->withHeader('X-Dashboard-Key', $key ?? config('website.key'))->postJson('/api/site/orders', $more + $order);

        Mail::fake();
        $send([], 'wrong')->assertUnauthorized();
        $send(['method' => 'other'])->assertUnprocessable();
        Mail::assertNothingSent();

        $send()->assertOk();
        Mail::assertSent(SiteMail::class, 2); // the office and the student: OrderTest
        Mail::assertSent(SiteMail::class, function ($mail) {
            if ($mail->kind !== 'office-order') {
                return false;
            }
            foreach (['PP-123456', '৳4,990', 'Cash at the campus', 'Waiting for the money', 'Rahim', '01733662435', 'rahim@company.com',
                'Logo Design (online), SEO (recorded)', 'http://website.test/admin/website/orders/pending'] as $text) {
                $mail->assertSeeInHtml($text);
                $mail->assertSeeInText($text);
            }

            return $mail->hasTo('info@company.com');
        });
        $this->assertTrue(\Illuminate\Support\Facades\Route::has('admin.website.orders'));
        $this->assertStringEndsWith('/admin/website/orders/pending', route('admin.website.orders', 'pending'));
    }

    public function test_the_office_gets_the_messages(): void
    {
        config(['website.office_email' => '']); // the contact page has an address of its own
        $message = ['name' => 'Rahim', 'phone' => '01733662435', 'email' => null, 'subject' => 'Admission', 'message' => "First line\n<b>second</b>"];
        $send = fn (array $more = [], ?string $key = null) => $this
            ->withHeader('X-Dashboard-Key', $key ?? config('website.key'))->postJson('/api/site/messages', $more + $message);

        Mail::fake();
        $send([], 'wrong')->assertUnauthorized();
        $send(['phone' => '123'])->assertUnprocessable();
        Mail::assertNothingSent();

        $send()->assertOk();
        $send(['email' => 'rahim@company.com'])->assertOk();
        Mail::assertSent(SiteMail::class, 3); // two to the office, one to who gave an email address
        Mail::assertSent(SiteMail::class, function ($mail) {
            if ($mail->kind !== 'office-message') {
                return false;
            }
            foreach (['Rahim', '01733662435', 'Admission', "First line\n<b>second</b>", 'tel:+8801733662435'] as $text) {
                $mail->assertSeeInHtml($text); // as a text, not as HTML
                $mail->assertSeeInText($text);
            }

            $mail->assertSeeInHtml('info@projuktirpathshala.com'); // "sent to"

            return $mail->hasTo('info@projuktirpathshala.com');
        });

        Mail::assertSent(SiteMail::class, function ($mail) {
            if ($mail->kind !== 'message-received') {
                return false;
            }
            foreach (['Thank you, we have your message', 'Rahim', "First line\n<b>second</b>", '01733-662435', 'http://website.test/courses'] as $text) {
                $mail->assertSeeInHtml($text);
                $mail->assertSeeInText($text);
            }

            return $mail->hasTo('rahim@company.com');
        });

        Mail::fake();
        $send(['email' => 'rahim@company.com', 'language' => 'other'])->assertUnprocessable();
        $send(['email' => 'rahim@company.com', 'language' => 'bn'])->assertOk();
        Mail::assertSent(SiteMail::class, fn ($mail) => $mail->kind === 'message-received' && str_contains($mail->render(), 'ধন্যবাদ, আপনার মেসেজ পেয়েছি'));

        // A mail server that does not answer is no error for the visitor
        Mail::shouldReceive('to')->twice()->andThrow(new \RuntimeException('no mail'));
        $send(['email' => 'rahim@company.com'])->assertOk();
    }

    public function test_the_apps_and_a_mail_server_that_does_not_answer(): void
    {
        Mail::fake();
        $student = User::where('role', 'student')->first();
        $student->forceFill(['email' => 'rahim@company.com', 'password' => bcrypt('local-password'), 'email_verified_at' => now()])->save();
        $form = ['email' => $student->email, 'password' => 'local-password'];
        $this->postJson('/api/auth/login', ['password' => 'wrong'] + $form)->assertUnauthorized();
        Mail::assertNothingSent();
        $this->postJson('/api/auth/login', $form)->assertOk();
        Mail::assertSent(SiteMail::class, fn ($mail) => $mail->hasTo('rahim@company.com'));

        Mail::shouldReceive('to')->andThrow(new \RuntimeException('no mail'));
        $this->postJson('/api/auth/login', $form)->assertOk();
    }

    private function ask(array $changes = [])
    {
        return $this->withHeader('X-Dashboard-Key', config('website.key'))->postJson(self::URL, $changes + $this->form());
    }

    private function form(): array
    {
        return [
            'name' => 'Rahim', 'email' => 'new@example.com', 'language' => 'en', 'minutes' => 60,
            'link' => 'http://website.test/sign-in?mode=reset#abc',
        ];
    }
}
