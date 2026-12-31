<?php

namespace Tests\Site;

use App\Models\User;
use App\Site\SiteMail;
use App\Site\TeacherForm;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;
use Mhquickdev\LicenseClient\Http\Middleware\LicenseCheckMiddleware;
use Tests\TestCase;

/* A new teacher: the locked dashboard, the form, and the review of the admin */
class TeacherFormTest extends TestCase
{
    use RefreshDatabase;

    protected $seed = true;

    private User $teacher;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->assertSame('dashboard_test', config('database.connections.mysql.database'));
        $this->withoutMiddleware(LicenseCheckMiddleware::class);
        Http::preventStrayRequests();
        Http::fake(['*' => Http::response('', 503)]);
        Notification::fake();
        Mail::fake();
        Storage::fake('local');
        config(['website.office_email' => 'office@company.com']);
        $this->admin = User::where('email', 'admin@eduex.com')->first();
        $this->teacher = User::create(['name' => 'Rahim', 'email' => 'rahim@company.com', 'phone' => '01711223344', 'password' => 'secret-1', 'role' => 'instructor', 'is_approved' => false]);
        $this->teacher->markEmailAsVerified();
    }

    public function test_everything_is_locked_before_the_approval(): void
    {
        $this->get('/instructor/application')->assertRedirect(); // not signed in
        $this->actingAs($this->teacher);
        foreach (['dashboard', 'pending', 'courses', 'courses/create', 'batches', 'settings', 'messages', 'earnings', 'support-tickets'] as $page) {
            $this->get("/instructor/$page")->assertRedirect(route('instructor.application'));
        }
        $this->post('/instructor/bundles', [])->assertRedirect(route('instructor.application'));
        $this->getJson('/instructor/courses')->assertForbidden();
        $this->get('/instructor/application')->assertOk()->assertSee('Your account is under review')
            ->assertSee('NID (front side)')->assertSee('instructorSidebar');

        $token = $this->teacher->createToken('app')->plainTextToken;
        app('auth')->forgetGuards();
        $api = $this->withToken($token);
        $api->getJson('/api/instructor/courses')->assertForbidden()->assertJson(['is_approved' => false]);
        $api->postJson('/api/instructor/settings/profile', [])->assertForbidden();
        $api->getJson('/api/instructor/user')->assertOk();
        $this->teacher->update(['is_approved' => true]);
        app('auth')->forgetGuards();
        $api->getJson('/api/instructor/courses')->assertOk();
    }

    public function test_the_teacher_sends_the_form_and_the_admin_reviews_it(): void
    {
        $this->actingAs($this->teacher)->send(['nid' => '123', 'full_name' => ''])->assertSessionHasErrors(['nid', 'full_name']);
        $this->send(['files' => ['id_front' => $this->picture()]])->assertSessionHasErrors(['files.id_back', 'files.bank', 'files.address', 'files.cv', 'files.selfie', 'video'])
            ->assertSessionDoesntHaveErrors(['files.tin', 'files.passport']);
        $this->postJson('/instructor/application', [])->assertUnprocessable()->assertJsonValidationErrors(['whatsapp', 'files.selfie']);
        $this->send(['tin' => '12', 'whatsapp' => 'https://evil.com/88', 'previous' => 'javascript:alert(1)'])->assertSessionHasErrors(['tin', 'whatsapp', 'previous']);
        $this->send(['files' => ['selfie' => UploadedFile::fake()->create('me.pdf', 10, 'application/pdf')] + $this->files()])->assertSessionHasErrors('files.selfie');
        // A real file: the type of a fake one comes from its name
        $wrong = tempnam(sys_get_temp_dir(), 'cv');
        file_put_contents($wrong, '<?php echo 1;');
        $this->send(['files' => ['bank' => new UploadedFile($wrong, 'cv.pdf', 'application/pdf', null, true)] + $this->files()])->assertSessionHasErrors('files.bank');
        unlink($wrong);
        $this->send(['files' => ['bank' => UploadedFile::fake()->image('big.png')->size(11000)] + $this->files()])->assertSessionHasErrors('files.bank');
        $this->assertSame(0, TeacherForm::count());
        $this->assertSame([], Storage::disk('local')->allFiles());

        $this->send(['agree' => null, 'phone' => 'abc', 'note' => str_repeat('a', 1001)])->assertSessionHasErrors(['agree', 'phone', 'note']);
        // A TIN: both or nothing
        $this->send(['tin' => '123456789012'])->assertSessionHasErrors('files.tin');
        $this->send(['files' => ['tin' => $this->picture()] + $this->files()])->assertSessionHasErrors('tin');
        // Word files
        $word = tempnam(sys_get_temp_dir(), 'cv');
        file_put_contents($word, "\xD0\xCF\x11\xE0\xA1\xB1\x1A\xE1".str_repeat("\0", 3000));
        $this->send(['files' => ['cv' => new UploadedFile($word, 'cv.doc', null, null, true)] + $this->files()])->assertSessionDoesntHaveErrors('files.cv')->assertSessionHasErrors('video');
        unlink($word);
        $this->postJson('/instructor/application/video', ['video' => UploadedFile::fake()->create('me.webm', 500, 'video/webm')])->assertJsonValidationErrors('video');
        $this->postJson('/instructor/application/video', ['video' => $this->picture()])->assertJsonValidationErrors('video');
        $this->sendVideo()->assertOk();
        $this->sendVideo()->assertOk(); // chose another one
        $this->assertCount(1, Storage::disk('local')->allFiles());
        $this->send(['nid' => '১২৩ ৪৫৬-7890', 'tin' => '১২৩৪ 5678 9012', 'whatsapp' => '০১৭১১-223344', 'previous' => 'youtube.com/watch?v=1', 'note' => 'Call me after 5', 'files' => ['tin' => $this->picture()] + $this->files()])->assertSessionHasNoErrors()->assertRedirect(route('instructor.application'));
        $form = TeacherForm::sole();
        $this->assertSame('1234567890', $form->nid);
        $this->assertStringNotContainsString('1234567890', DB::table('site_teacher_forms')->value('nid')); // encrypted
        $this->assertSame(['tin' => '123456789012', 'whatsapp' => 'https://wa.me/8801711223344', 'phone' => '01711223344', 'note' => 'Call me after 5', 'bank_to' => $this->day(1)],
            array_replace(array_flip(['tin', 'whatsapp', 'phone', 'note', 'bank_to']), array_intersect_key($form->details, array_flip(['tin', 'whatsapp', 'phone', 'note', 'bank_to']))));
        $this->assertNotEmpty($form->details['agreed_at']);
        $this->assertStringNotContainsString('123456789012', DB::table('site_teacher_forms')->value('details'));
        $this->assertSame(['selfie', 'video', 'id_front', 'id_back', 'bank', 'tin', 'address', 'cv'], array_column($form->files, 'key'));
        $this->assertCount(8, Storage::disk('local')->files(TeacherForm::FOLDER));
        $this->assertCount(8, Storage::disk('local')->allFiles());
        $this->sendVideo()->assertForbidden();
        Mail::assertSent(SiteMail::class, fn ($mail) => $mail->kind === 'office-teacher-form' && $mail->hasTo('office@company.com')
            && str_contains($mail->render(), "/admin/instructors/{$this->teacher->id}") && ! str_contains($mail->render(), '1234567890'));
        $this->get('/instructor/application')->assertOk()->assertSee('You sent this on')->assertDontSee('1234567890')->assertDontSee('Send for review');
        $this->send(['nid' => '9999999999'])->assertRedirect(); // sent already
        $this->assertSame('1234567890', $form->fresh()->nid);

        // The files are only for the staff
        $file = "/admin/instructor-form/$form->id/files/0";
        $this->get($file)->assertForbidden();
        $this->actingAs(User::where('role', 'student')->first())->get($file)->assertForbidden();
        $this->get('/instructor/application')->assertForbidden();
        $this->actingAs($this->admin)->get($file)->assertOk()->assertHeader('X-Content-Type-Options', 'nosniff')->assertHeader('Content-Type', 'image/png');
        $this->get("/admin/instructor-form/$form->id/files/9")->assertNotFound();
        $this->get('/admin/instructors/pending')->assertOk()->assertSee('Form sent')->assertSee('Application Form');
        $this->get("/admin/instructors/{$this->teacher->id}")->assertOk()->assertSee('1234567890')->assertSee('NID (back side)')->assertSee($file)
            ->assertSee('123456789012')->assertSee('https://wa.me/8801711223344')->assertSee('<video', false)->assertSee('Call me after 5');
        Storage::disk('local')->put($form->files[1]['path'], 'a small film'); // the browser asks for a part of it
        $this->withHeader('Range', 'bytes=0-3')->get("/admin/instructor-form/$form->id/files/1")->assertStatus(206)->assertHeader('Content-Type', 'video/mp4');
        $this->withoutHeader('Range');

        // No: the teacher hears why, repairs it and sends it again
        $this->post("/admin/instructors/{$this->teacher->id}/reject", ['reason' => 'The picture is not clear']);
        Mail::assertSent(SiteMail::class, fn ($mail) => $mail->kind === 'teacher-rejected' && $mail->hasTo('rahim@company.com') && str_contains($mail->render(), 'The picture is not clear'));
        $this->actingAs($this->teacher->fresh())->get('/instructor/application')->assertSee('The picture is not clear')->assertSee('Send for review');
        $old = array_column($form->files, 'path', 'key');
        $this->get('/instructor/application')->assertSee('Sent before: nid.png');
        // Only a new bank statement. All else stays, also a bill that was new enough then
        $this->send(['files' => [], 'address_type' => 'bank'])->assertSessionHasErrors('files.address'); // the bill is no statement
        $this->travel(40)->days();
        $this->send(['files' => ['bank' => $this->picture()], 'address_date' => ''])->assertSessionHasNoErrors();
        $this->travelBack();
        $this->assertNotEmpty($form->fresh()->details['address_date']);
        Storage::disk('local')->assertMissing([$old['bank'], $old['tin']])->assertExists([$old['id_front'], $old['id_back'], $old['selfie'], $old['video'], $old['address'], $old['cv']]);
        $this->assertCount(7, Storage::disk('local')->allFiles());
        $this->assertNull($this->teacher->fresh()->rejection_reason);

        // Yes
        $this->actingAs($this->admin)->post("/admin/instructors/{$this->teacher->id}/approve");
        Mail::assertSent(SiteMail::class, fn ($mail) => $mail->kind === 'teacher-approved');
        $this->actingAs($this->teacher->fresh())->get('/instructor/application')->assertRedirect(route('instructor.dashboard'));
        $this->get('/instructor/dashboard')->assertOk();

        $this->teacher->fresh()->delete();
        $this->assertSame([], Storage::disk('local')->allFiles());
    }

    public function test_the_admin_chooses_what_the_form_asks_for(): void
    {
        $this->actingAs($this->teacher)->get('/admin/instructor-form')->assertForbidden();
        $this->actingAs($this->admin)->get('/admin/instructor-form')->assertOk()->assertSee('Bank statement (last 90 days)');
        $save = fn (array $form) => $this->put('/admin/instructor-form', $form);
        $save(['isOn' => 1, 'documents' => implode("\n", range(1, 7))])->assertSessionHasErrors('documents');
        $save(['isOn' => 1, 'documents' => " Certificate \r\n\r\nCertificate\r\nPassport"])->assertSessionHasNoErrors();
        $this->assertSame(['Certificate', 'Passport'], TeacherForm::settings()['documents']);
        $this->assertSame('required', TeacherForm::settings()['items']['video']);
        $save(['isOn' => 1, 'items' => ['video' => 'maybe']])->assertSessionHasErrors('items.video');
        $save(['isOn' => 1, 'documents' => 'Certificate', 'items' => ['bank' => 'off', 'address' => 'optional', 'selfie' => 'off', 'video' => 'off', 'whatsapp' => 'optional', 'cv' => 'off', 'tin' => 'required', 'previous' => 'off', 'other' => 'off']])->assertSessionHasNoErrors();
        $this->actingAs($this->teacher)->get('/instructor/application')->assertSee('Certificate')->assertDontSee('Bank statement (last')->assertDontSee('file_video');
        $this->sendVideo()->assertForbidden();
        $key = 'more_'.substr(md5('Certificate'), 0, 12);
        $this->send(['id_type' => 'passport', 'nid' => 'ab 1234567', 'whatsapp' => '', 'files' => []])
            ->assertSessionHasErrors(['tin', 'files.passport', "files.$key"])->assertSessionDoesntHaveErrors(['nid', 'files.id_front', 'files.address', 'whatsapp', 'video']);
        $this->send(['id_type' => 'passport', 'nid' => 'ab 1234567', 'tin' => '123456789012', 'files' => ['passport' => $this->picture(), 'tin' => $this->picture(), $key => $this->picture()]])->assertSessionHasNoErrors();
        $this->assertSame(['AB1234567', 'Passport number'], [TeacherForm::sole()->nid, TeacherForm::sole()->idName()]);
        $this->assertCount(3, TeacherForm::sole()->files);
        TeacherForm::sole()->delete();

        $this->actingAs($this->admin);
        $save(['documents' => ''])->assertSessionHasNoErrors();
        $this->get('/admin/instructors/pending')->assertSee('Email confirmed')->assertDontSee('Form not sent yet');
        $this->actingAs($this->teacher)->get('/instructor/application')->assertSee('under review')->assertDontSee('Send for review');
        $this->send()->assertRedirect();
        $this->assertSame(0, TeacherForm::count());
    }

    public function test_the_statement_and_the_bill_are_new(): void
    {
        $this->travelTo('2026-12-30 06:00:00');
        $this->actingAs($this->teacher);
        $wrong = fn (array $dates, string $field) => $this->send($dates)->assertSessionHasErrors($field);
        $right = fn (array $dates) => $this->send($dates)->assertSessionDoesntHaveErrors(['bank_from', 'bank_to', 'address_date']);
        $wrong(['bank_from' => '2026-11-01', 'bank_to' => '2026-12-30'], 'bank_from');
        $wrong(['bank_from' => '2026-08-01', 'bank_to' => '2026-12-01'], 'bank_to');
        $wrong(['bank_from' => '2026-09-01', 'bank_to' => '2026-12-31'], 'bank_to');
        $wrong(['bank_from' => 'x', 'bank_to' => '2026-99-99'], 'bank_to');
        $right(['bank_from' => '2026-10-01', 'bank_to' => '2026-12-30']);
        $right(['bank_from' => '2026-09-24', 'bank_to' => '2026-12-23']);
        $wrong(['address_date' => '2026-11-30'], 'address_date');
        $right(['address_date' => '2026-12-01']);
        $right(['address_type' => 'bank', 'address_date' => '2026-11-30']);
        $wrong(['address_type' => 'bank', 'address_date' => '2026-09-30'], 'address_date');
    }

    public function test_the_admin_sees_who_has_not_confirmed_the_email(): void
    {
        $this->teacher->forceFill(['email_verified_at' => null])->save();
        $this->actingAs($this->admin)->get('/admin/instructors/pending')->assertSee('Email not confirmed');
        $this->get("/admin/instructors/{$this->teacher->id}")->assertSee('has not opened the link');
    }

    public function test_the_address_can_change_until_it_is_confirmed(): void
    {
        $ask = fn (array $more) => $this->withHeader('X-Dashboard-Key', config('website.key'))->postJson('/api/site/accounts/abcdefabcdefabcdefabcdef', $more + [
            'isNew' => false, 'role' => 'teacher', 'name' => 'New', 'email' => 'wrong@company.com', 'phone' => '01733445566', 'subject' => 'Design', 'experience' => '1',
        ]);
        $ask(['isNew' => true, 'isVerified' => false])->assertOk()->assertJson(['address' => null]);
        $user = User::where('email', 'wrong@company.com')->sole();
        $this->assertFalse($user->hasVerifiedEmail());
        $ask(['isVerified' => false, 'email' => 'student@eduex.com'])->assertConflict();
        $ask(['isVerified' => false, 'email' => 'right@company.com'])->assertOk();
        $address = $ask(['isVerified' => true, 'email' => 'right@company.com'])->assertJson(['status' => 'pending'])->json('address');
        $this->assertSame('right@company.com', $user->fresh()->email);
        $this->assertTrue($user->fresh()->hasVerifiedEmail());
        $ask(['email' => 'other@company.com'])->assertOk();
        $this->assertSame('right@company.com', $user->fresh()->email); // stays
        $this->followingRedirects()->get($address)->assertOk()->assertSee('Your account is under review');
    }

    private function send(array $more = [])
    {
        return $this->from('/instructor/application')->post('/instructor/application', $more + [
            'full_name' => 'Abdur Rahim', 'id_type' => 'nid', 'nid' => '1234567890', 'address_type' => 'utility', 'whatsapp' => '01711223344', 'phone' => '01711223344', 'agree' => 1,
            'bank_from' => $this->day(92), 'bank_to' => $this->day(1), 'address_date' => $this->day(0), 'files' => $this->files(),
        ]);
    }

    private function sendVideo()
    {
        return $this->postJson('/instructor/application/video', ['video' => UploadedFile::fake()->create('me.MP4', 500, 'video/mp4')]);
    }

    private function files(): array
    {
        return array_map(fn () => $this->picture(), array_flip(['id_front', 'id_back', 'bank', 'address', 'selfie', 'cv']));
    }

    private function day(int $ago): string
    {
        return now(config('website.timezone'))->subDays($ago)->toDateString();
    }

    private function picture(): UploadedFile
    {
        return UploadedFile::fake()->image('nid.png');
    }
}
