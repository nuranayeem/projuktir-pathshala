<?php

namespace Tests\Site;

use App\Models\User;
use App\Site\Reply;
use App\Site\SiteMail;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Mhquickdev\LicenseClient\Http\Middleware\LicenseCheckMiddleware;
use Tests\TestCase;

/* "Messages": what visitors send, and the answers */
class MessageTest extends TestCase
{
    use RefreshDatabase;

    private const ID = '65f000000000000000000001';

    private const PAGE = '/admin/website/messages/contact/'.self::ID;

    protected $seed = true;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->assertSame('dashboard_test', config('database.connections.mysql.database'));
        $this->withoutMiddleware(LicenseCheckMiddleware::class);
        $this->travelTo('2026-12-29 06:00:00 UTC'); // 12:00 PM in Bangladesh
        Storage::fake(Reply::DISK);
        Mail::fake();
        Http::preventStrayRequests();
        $item = [
            'kind' => 'contact', 'id' => self::ID, 'time' => '2026-12-29T05:00:00Z', 'isRead' => false, 'name' => 'Rahim <Uddin>',
            'phone' => '01733333333', 'email' => 'rahim.uddin@gmail.com', 'subject' => 'Course price', 'message' => "How much?\nThank you",
        ];
        $unread = ['contact' => 3, 'seminar' => 0, 'newsletter' => 0, 'comment' => 1, 'all' => 4];
        $comment = ['kind' => 'comment', 'id' => '65f000000000000000000002', 'time' => '2026-12-28T05:00:00Z', 'isRead' => true, 'name' => 'Karim', 'message' => 'Nice', 'post' => 'gone-post'];
        $reader = ['kind' => 'newsletter', 'id' => '65f000000000000000000003', 'time' => '2026-12-27T05:00:00Z', 'isRead' => true, 'email' => 'reader@gmail.com'];
        Http::fake([
            'website.test/api/admin/inbox/unread' => Http::response($unread),
            'website.test/api/admin/inbox/contact/'.self::ID => Http::response(['item' => $item]),
            'website.test/api/admin/inbox/seminar/*' => Http::response(['message' => []], 404),
            'website.test/api/admin/inbox?*' => Http::response(['items' => [$item, $comment, $reader], 'total' => 3, 'page' => 1, 'pages' => 1, 'unread' => $unread]),
        ]);
        $this->admin = User::where('email', 'admin@eduex.com')->firstOrFail();
    }

    public function test_only_an_admin_sees_the_messages(): void
    {
        $this->get('/admin/website/messages')->assertRedirect('/ppi-admin');
        $this->actingAs(User::where('role', 'instructor')->first());
        $this->get('/admin/website/messages')->assertForbidden();
        $this->post(self::PAGE.'/reply', $this->form())->assertForbidden();
        $this->assertSame(0, Reply::count());
    }

    public function test_every_form_is_in_one_list(): void
    {
        $this->actingAs($this->admin)->get('/admin/courses')->assertOk()->assertSee('Messages')->assertSee('>4</b>', false);
        $page = $this->get('/admin/website/messages?kind=contact&unread=1&search=+rahim+&limit=50')->assertOk();
        $page->assertSee('Rahim <Uddin>')->assertSee('Course price')->assertSee('gone-post')->assertSee('reader@gmail.com')->assertSee('Dec 29, 11:00 AM');
        Http::assertSent(fn ($request) => str_contains($request->url(), '/inbox?kind=contact&unread=true&search=rahim&limit=50&page=1')
            && $request->hasHeader('X-Dashboard-Key', config('website.key')));
        foreach (['drafts', 'scheduled', 'sent'] as $folder) {
            $this->get("/admin/website/messages/$folder")->assertOk()->assertSee('Nothing here');
        }
        $this->get('/admin/website/messages/other')->assertNotFound();
        $this->get('/admin/website/messages?kind[]=x&search[]=y&page=-1')->assertOk();
    }

    public function test_opening_a_message_marks_it_as_read(): void
    {
        $this->actingAs($this->admin)->get(self::PAGE)->assertOk()->assertSee('How much?')->assertSee('Re: Course price')->assertSee('https://wa.me/8801733333333');
        Http::assertSent(fn ($request) => $request->method() === 'PUT' && $request['isRead'] === true);
        $this->put(self::PAGE.'/unread')->assertRedirect('/admin/website/messages');
        Http::assertSent(fn ($request) => $request->method() === 'PUT' && $request['isRead'] === false);
        $this->get('/admin/website/messages/seminar/'.self::ID)->assertRedirect('/admin/website/messages');
    }

    public function test_the_list_stays_beside_the_message(): void
    {
        $list = http_build_query(['folder' => 'inbox', 'kind' => 'contact', 'search' => 'rahim', 'page' => 1]);
        $address = self::PAGE.'?'.http_build_query(['list' => $list]);
        $page = $this->actingAs($this->admin)->get($address)->assertOk()->assertSee('reader@gmail.com')->assertSee('is-open')->assertSee('How much?');
        $page->assertSee('data-unread-all="3"', false); // this one is read now
        Http::assertSent(fn ($request) => str_contains($request->url(), '/inbox?kind=contact&search=rahim'));

        // Everything that happens to it comes back to the same list
        $this->post(self::PAGE.'/reply?'.http_build_query(['list' => $list]), $this->form())->assertRedirect($address);
        $this->delete($address)->assertRedirect(route('admin.website.messages', ['kind' => 'contact', 'search' => 'rahim', 'page' => 1]));
        $this->get(self::PAGE.'?list=folder%5B%5D%3Dx%26search%5B%5D%3Dy%26page%3Dz')->assertOk();
        $this->get(self::PAGE.'?list[]=x')->assertOk();
        $this->get('/admin/website/messages')->assertOk()->assertSee('Choose a message on the left');
        $this->get(self::PAGE.'?list=folder%3Dsent')->assertOk()->assertSee('How much?')->assertDontSee('reader@gmail.com');
    }

    public function test_an_answer_goes_out_in_the_chosen_name_with_its_files(): void
    {
        $teacher = User::where('role', 'instructor')->where('is_approved', true)->firstOrFail();
        $file = UploadedFile::fake()->create('Price list.pdf', 200);
        $form = $this->form(['sender' => $teacher->id, 'files' => [$file], 'subject' => "Re: Price\r\nBcc: x@y.com"]);
        $this->actingAs($this->admin)->post(self::PAGE.'/reply', $form)->assertSessionHasNoErrors()->assertRedirect(self::PAGE);

        $reply = Reply::sole();
        $this->assertSame(['sent', $teacher->name, $this->admin->id, 'Re: Price Bcc: x@y.com'], [$reply->status, $reply->sender_name, $reply->writer_id, $reply->subject]);
        Mail::assertSent(SiteMail::class, function (SiteMail $mail) use ($teacher, $reply) {
            $mail->build();

            return $mail->kind === 'reply' && $mail->hasTo('rahim.uddin@gmail.com') && $mail->subject === $reply->subject
                && $mail->from[0]['address'] === config('mail.from.address') && str_starts_with($mail->from[0]['name'], "$teacher->name | ")
                && $mail->hasAttachmentFromStorageDisk(Reply::DISK, $reply->files[0]['path'], 'Price list.pdf');
        });
        $this->get(self::PAGE)->assertSee('Price list.pdf')->assertSee($teacher->name);
        $this->get("/admin/website/messages/replies/$reply->id/files/0")->assertOk()->assertDownload('Price list.pdf');
        $this->get("/admin/website/messages/replies/$reply->id/files/1")->assertNotFound();

        // The button was pressed twice, and what is sent can not change or go
        $this->post(self::PAGE.'/reply', ['files' => [UploadedFile::fake()->create('Price list.pdf', 200)]] + $form);
        $this->post(self::PAGE.'/reply', $this->form(['reply' => $reply->id, 'body' => 'Other']));
        $this->delete("/admin/website/messages/replies/$reply->id");
        $this->assertSame('Hello, 5,000 taka :name', Reply::sole()->body);
        Mail::assertSentCount(1);
        $this->assertCount(1, Storage::disk(Reply::DISK)->allFiles());
    }

    public function test_the_letter(): void
    {
        $reply = new Reply(['person' => 'Rahim', 'email' => 'rahim.uddin@gmail.com', 'quote' => "How <b>much</b>?\nBye", 'sender_name' => 'Mr. Hasan', 'subject' => 'Re: Price', 'body' => "First :name\n\n<i>Second</i>", 'files' => []]);
        $mail = $reply->makeMail();
        $mail->assertHasSubject('Re: Price');
        $mail->assertSeeInText("First :name\n\n<i>Second</i>");
        $mail->assertDontSeeInText('Hello Rahim');
        foreach (['First :name', '<i>Second</i>', 'Mr. Hasan', 'Your message'] as $text) {
            $mail->assertSeeInHtml($text);
            $mail->assertSeeInText($text);
        }
        $mail->assertSeeInHtml('How <b>much</b>?');
        $mail->assertSeeInText("> How <b>much</b>?\n> Bye");
        $mail->assertDontSeeInHtml('new-message.png');
        $reply->body = 'দাম ৫০০০ টাকা';
        $reply->makeMail()->assertSeeInHtml('আপনার মেসেজ');
    }

    public function test_a_draft_is_kept_and_can_change(): void
    {
        $files = [UploadedFile::fake()->create('a.pdf', 10), UploadedFile::fake()->create('b.pdf', 10)];
        $this->actingAs($this->admin)->post(self::PAGE.'/reply', $this->form(['action' => 'draft', 'to' => '', 'subject' => '', 'files' => $files]));
        $draft = Reply::sole();
        $this->assertSame('draft', $draft->status);
        $this->get('/admin/website/messages/drafts')->assertSee('5,000 taka');
        $this->get(self::PAGE."?reply=$draft->id")->assertOk()->assertSee('Change the reply')->assertSee('a.pdf');

        $this->post(self::PAGE.'/reply', $this->form(['reply' => $draft->id, 'keep' => [1], 'files' => [UploadedFile::fake()->create('c.pdf', 10)]]))->assertSessionHasNoErrors();
        $draft->refresh();
        $this->assertSame(['sent', ['b.pdf', 'c.pdf']], [$draft->status, array_column($draft->files, 'name')]);
        $this->assertCount(2, Storage::disk(Reply::DISK)->allFiles());
        Mail::assertSentCount(1);
    }

    public function test_a_planned_answer_leaves_at_its_time_in_bangladesh(): void
    {
        $this->actingAs($this->admin)->post(self::PAGE.'/reply', $this->form(['action' => 'schedule', 'send_at' => '2026-12-29T15:30']))->assertSessionHasNoErrors();
        $reply = Reply::sole();
        $this->assertSame(['scheduled', '2026-12-29 09:30:00'], [$reply->status, $reply->send_at->toDateTimeString()]);
        $this->get('/admin/website/messages/scheduled')->assertSee('Dec 29, 3:30 PM');

        $this->travelTo('2026-12-29 09:29:59 UTC');
        $this->artisan('site:send-replies')->assertSuccessful();
        Mail::assertNothingSent();

        $this->travelTo('2026-12-29 09:34:00 UTC');
        $this->get('/admin/website/messages/scheduled')->assertSee('did not leave in time');
        $this->artisan('site:send-replies')->assertSuccessful();
        $this->artisan('site:send-replies')->assertSuccessful();
        Mail::assertSentCount(1);
        $this->assertSame('sent', $reply->refresh()->status);
    }

    public function test_a_planned_answer_can_become_a_draft_or_go(): void
    {
        $this->actingAs($this->admin);
        $plan = ['action' => 'schedule', 'send_at' => '2026-12-29T15:30'];
        $this->post(self::PAGE.'/reply', $this->form($plan));
        $this->post(self::PAGE.'/reply', $this->form($plan));
        [$first, $second] = Reply::all();
        $this->post(self::PAGE.'/reply', $this->form(['action' => 'draft', 'reply' => $first->id]));
        $this->delete("/admin/website/messages/replies/$second->id");
        $this->travelTo('2026-12-30');
        $this->artisan('site:send-replies');
        Mail::assertNothingSent();
        $this->assertSame('draft', Reply::sole()->status);
    }

    public function test_wrong_answers_are_refused(): void
    {
        $this->actingAs($this->admin);
        $student = User::where('role', 'student')->firstOrFail();
        $wrong = [
            'to' => ['to' => 'nobody'], 'subject' => ['subject' => ''], 'body' => ['body' => ' '], 'sender' => ['sender' => $student->id],
            'send_at' => ['action' => 'schedule', 'send_at' => '2026-12-29T11:59'], 'files.0' => ['files' => [UploadedFile::fake()->create('virus.exe', 1)]],
            'files' => ['files' => [UploadedFile::fake()->create('a.pdf', 9000), UploadedFile::fake()->create('b.pdf', 9000)]],
        ];
        foreach ($wrong as $field => $values) {
            $this->post(self::PAGE.'/reply', $this->form($values))->assertSessionHasErrors($field);
        }
        $this->post(self::PAGE.'/reply', $this->form(['action' => 'schedule']))->assertSessionHasErrors('send_at');
        $this->assertSame(0, Reply::count());
        $this->assertSame([], Storage::disk(Reply::DISK)->allFiles());
    }

    public function test_a_failure_is_told_and_can_be_tried_again(): void
    {
        Mail::swap(new \Illuminate\Mail\MailManager($this->app));
        config(['mail.default' => 'smtp', 'mail.mailers.smtp.host' => '127.0.0.1', 'mail.mailers.smtp.port' => 1, 'mail.mailers.smtp.timeout' => 2]);
        $this->actingAs($this->admin)->post(self::PAGE.'/reply', $this->form());
        $reply = Reply::sole();
        $this->assertSame('failed', $reply->status);
        $this->get(self::PAGE."?reply=$reply->id")->assertSee('Not sent')->assertSee('127.0.0.1');
        config(['mail.default' => 'array']);
        $this->post(self::PAGE.'/reply', $this->form(['reply' => $reply->id]));
        $this->assertSame(['sent', null], [$reply->refresh()->status, $reply->problem]);

        $reply->update(['status' => 'sending']); // the server stopped in the middle
        $this->travel(11)->minutes();
        Reply::sendDue();
        $this->assertSame('failed', $reply->refresh()->status);
    }

    public function test_a_deleted_message_takes_its_answers_with_it(): void
    {
        $this->actingAs($this->admin)->post(self::PAGE.'/reply', $this->form(['action' => 'draft', 'files' => [UploadedFile::fake()->create('a.pdf', 10)]]));
        $this->delete(self::PAGE)->assertRedirect('/admin/website/messages');
        Http::assertSent(fn ($request) => $request->method() === 'DELETE');
        $this->assertSame([0, []], [Reply::count(), Storage::disk(Reply::DISK)->allFiles()]);
    }

    private function form(array $changes = []): array
    {
        return $changes + [
            'action' => 'send', 'token' => (string) Str::uuid(), 'sender' => 'team', 'to' => 'rahim.uddin@gmail.com',
            'subject' => 'Re: Course price', 'body' => 'Hello, 5,000 taka :name',
        ];
    }
}
