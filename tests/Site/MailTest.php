<?php

namespace Tests\Site;

use App\Models\User;
use App\Site\SiteMail;
use Illuminate\Foundation\Testing\RefreshDatabase;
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
        config(['website.office_email' => 'office.person@gmail.com']);
        $admin = User::where('role', 'admin')->first();
        $admin->forceFill(['password' => bcrypt('local-password')])->save();
        $signIn = fn (string $password) => $this
            ->withHeaders(['X-Visitor-place' => 'Dhaka%2C%20Bangladesh', 'X-Visitor-device' => 'Chrome%2C%20Windows'])
            ->post('/login', ['email' => $admin->email, 'password' => $password]);

        $signIn('wrong-password');
        Mail::assertNothingSent();

        // An address that is not Gmail: the office gets it
        $signIn('local-password');
        $this->assertAuthenticatedAs($admin);
        Mail::assertSent(SiteMail::class, 1);
        Mail::assertSent(SiteMail::class, function ($mail) {
            $mail->assertSeeInHtml('Dhaka, Bangladesh');
            $mail->assertSeeInHtml('Chrome, Windows');
            $mail->assertSeeInHtml('as an admin');
            $mail->assertSeeInHtml('http://website.test/ppi-admin');

            return $mail->kind === 'signed-in-admin' && $mail->hasTo('office.person@gmail.com');
        });

        $this->get('/admin/dashboard'); // only for signing in, not for every page
        Mail::assertSent(SiteMail::class, 1);
    }

    public function test_the_apps_and_a_mail_server_that_does_not_answer(): void
    {
        Mail::fake();
        $student = User::where('role', 'student')->first();
        $student->forceFill(['email' => 'rahim.uddin@gmail.com', 'password' => bcrypt('local-password'), 'email_verified_at' => now()])->save();
        $form = ['email' => $student->email, 'password' => 'local-password'];
        $this->postJson('/api/auth/login', ['password' => 'wrong'] + $form)->assertUnauthorized();
        Mail::assertNothingSent();
        $this->postJson('/api/auth/login', $form)->assertOk();
        Mail::assertSent(SiteMail::class, fn ($mail) => $mail->hasTo('rahim.uddin@gmail.com'));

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
