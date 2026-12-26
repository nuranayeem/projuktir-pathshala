<?php

namespace App\Site;

use Illuminate\Mail\Mailable;

/* The email of "Forgot password" on the website, with the link to choose a new password */
class ResetPasswordMail extends Mailable
{
    private const TEXTS = [
        'en' => [
            'subject' => 'Reset your password',
            'hello' => 'Hello :name,',
            'text' => 'Somebody asked for a new password for your account. Press the button to choose one.',
            'button' => 'Choose a new password',
            'time' => 'The link works once, for :minutes minutes.',
            'not_you' => 'It was not you? Then do nothing: your password stays the same.',
        ],
        'bn' => [
            'subject' => 'পাসওয়ার্ড রিসেট করুন',
            'hello' => 'প্রিয় :name,',
            'text' => 'আপনার অ্যাকাউন্টের জন্য নতুন পাসওয়ার্ড চাওয়া হয়েছে। নিচের বাটনে চাপ দিয়ে নতুন পাসওয়ার্ড দিন।',
            'button' => 'নতুন পাসওয়ার্ড দিন',
            'time' => 'লিংকটি একবারই কাজ করবে, :minutes মিনিট পর্যন্ত।',
            'not_you' => 'আপনি চাননি? তাহলে কিছু করতে হবে না, আপনার পাসওয়ার্ড আগের মতোই থাকবে।',
        ],
    ];

    /** @param array{name: string, language: string, minutes: int, link: string} $request */
    public function __construct(private array $request)
    {
    }

    public function build(): self
    {
        ['name' => $name, 'language' => $language, 'minutes' => $minutes, 'link' => $link] = $this->request;
        $texts = array_map(
            fn (string $text) => strtr($text, [':name' => $name, ':minutes' => $minutes]),
            self::TEXTS[$language]
        );
        $data = ['texts' => $texts, 'link' => $link, 'language' => $language];

        return $this->subject($texts['subject'].' | '.config('mail.from.name'))
            ->view('site.mail.reset-password', $data)
            ->text('site.mail.reset-password-text', $data);
    }
}
