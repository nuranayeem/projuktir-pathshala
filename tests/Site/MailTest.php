<?php

namespace Tests\Site;

use App\Site\ResetPasswordMail;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Mhquickdev\LicenseClient\Http\Middleware\LicenseCheckMiddleware;
use Tests\TestCase;

/* The website sends the email of "Forgot password" through the dashboard */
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
        Mail::assertSent(ResetPasswordMail::class, 2);
        Mail::assertSent(ResetPasswordMail::class, fn ($mail) => $mail->hasTo('new@example.com'));

        $email = new ResetPasswordMail(['name' => '<b>Rahim</b>'] + $this->form());
        $email->assertSeeInHtml('http://website.test/sign-in?mode=reset#abc');
        $email->assertSeeInHtml('<b>Rahim</b>'); // as a text, not as HTML
        $email->assertSeeInText('http://website.test/sign-in?mode=reset#abc');
        $email->assertSeeInText('60 minutes');
        (new ResetPasswordMail(['language' => 'bn'] + $this->form()))->assertSeeInHtml('নতুন পাসওয়ার্ড দিন');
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
