<?php

namespace App\Site;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use RuntimeException;
use Throwable;

/* An answer to a message of the website, sent by email: a draft, planned for later, or sent
   files  [{ name, path, size }], on the private disk */
class Reply extends Model
{
    public const DISK = 'local';

    /* These can still change */
    public const OPEN = ['draft', 'scheduled', 'failed'];

    /* The server stopped in the middle of the work: nobody knows if the email is on its way */
    private const STUCK_AFTER = 10; // minutes

    protected $table = 'site_replies';

    protected $guarded = ['id'];

    protected $casts = ['files' => 'array', 'send_at' => 'datetime', 'sent_at' => 'datetime'];

    protected static function booted(): void
    {
        static::deleted(fn (Reply $reply) => Storage::disk(self::DISK)->delete(array_column($reply->files, 'path')));
    }

    public function scopeTo(Builder $query, string $kind, string $message): void
    {
        $query->where(['kind' => $kind, 'message_id' => $message]);
    }

    public function isOpen(): bool
    {
        return in_array($this->status, self::OPEN, true);
    }

    /* Gives false when it was not sent. Only one can send it: a second click finds nothing to do */
    public function send(): bool
    {
        $isMine = self::whereKey($this->id)->whereIn('status', self::OPEN)->update(['status' => 'sending', 'problem' => null]) === 1;

        return $isMine && $this->deliver();
    }

    /* What is due, every minute: php artisan site:send-replies. Gives how many were sent */
    public static function sendDue(): int
    {
        self::where('status', 'sending')->where('updated_at', '<', now()->subMinutes(self::STUCK_AFTER))
            ->update(['status' => 'failed', 'problem' => 'The server stopped while it was sending this. It may have arrived.']);

        $sent = 0;
        foreach (self::where('status', 'scheduled')->where('send_at', '<=', now())->orderBy('send_at')->pluck('id') as $id) {
            // Somebody may have changed the time in the meantime
            $isMine = self::whereKey($id)->where('status', 'scheduled')->where('send_at', '<=', now())
                ->update(['status' => 'sending', 'problem' => null]) === 1;
            if ($isMine && self::find($id)?->deliver()) {
                $sent++;
            }
        }

        return $sent;
    }

    /* A planned email should have left by now: the timer of the server does not run */
    public static function isTimerLate(): bool
    {
        return self::where('status', 'scheduled')->where('send_at', '<', now()->subMinutes(3))->exists();
    }

    /* With "log" or "array" no email leaves this computer */
    public static function canSend(): bool
    {
        return ! in_array(config('mail.default'), ['log', 'array'], true);
    }

    /* While somebody works on the dashboard the emails often go to a program on the same computer */
    public static function isOnlyTest(): bool
    {
        return ! self::canSend() || (app()->isLocal() && config('mail.default') === 'smtp'
            && in_array(config('mail.mailers.smtp.host'), ['127.0.0.1', 'localhost'], true));
    }

    private function deliver(): bool
    {
        $this->refresh();
        try {
            if (app()->isProduction() && ! self::canSend()) {
                throw new RuntimeException('There is no way to send emails: MAIL_MAILER, or Settings > SMTP');
            }
            Mail::to($this->email)->send($this->makeMail());
        } catch (Throwable $error) {
            report($error);
            $this->update(['status' => 'failed', 'problem' => mb_substr($error->getMessage(), 0, 1000)]);

            return false;
        }
        $this->update(['status' => 'sent', 'sent_at' => now(), 'send_at' => null]);

        return true;
    }

    public function makeMail(): SiteMail
    {
        $brand = config('mail.from.name');
        $mail = new SiteMail('reply', [
            'name' => $this->person,
            'email' => $this->email,
            // The words around the letter are in the language of the letter
            'language' => preg_match('/\p{Bengali}/u', $this->body) ? 'bn' : 'en',
            'link' => config('website.url'),
            'subject' => $this->subject,
            'text' => $this->body,
            'signature' => $this->sender_name,
            'message' => $this->quote,
        ]);
        // Always our own address: another one would be taken for spam
        $mail->from(config('mail.from.address'), $this->sender_name === $brand ? $brand : "$this->sender_name | $brand");
        if (config('website.reply_to') === '') {
            $mail->replyTo(config('website.contact_email'), $brand);
        }
        foreach ($this->files as $file) {
            $mail->attachFromStorageDisk(self::DISK, $file['path'], $file['name']);
        }

        return $mail;
    }
}
