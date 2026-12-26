<?php

namespace App\Site;

use Illuminate\Mail\Mailable;

/* The emails to who has an account: all look the same, only the texts are different.

   welcome, welcome-teacher  after signing up
   signed-in                 after every sign in, with the time, the place and the device
   reset-password            the link of "Forgot password" */
class SiteMail extends Mailable
{
    public const TEXTS = [
        'welcome' => [
            'en' => [
                'subject' => 'Welcome to our family',
                'text' => 'Your account is ready. This is how you start:',
                'button' => 'Go to my dashboard',
                'note' => 'It was not you? Then somebody typed your address by mistake: you can delete this email.',
            ],
            'bn' => [
                'subject' => 'আমাদের পরিবারে স্বাগতম',
                'text' => 'আপনার অ্যাকাউন্ট তৈরি হয়েছে। যেভাবে শুরু করবেন:',
                'button' => 'আমার ড্যাশবোর্ড',
                'note' => 'আপনি খোলেননি? তাহলে কেউ ভুলে আপনার ঠিকানা লিখেছেন, ইমেইলটি মুছে ফেলতে পারেন।',
            ],
        ],
        'welcome-teacher' => [
            'en' => [
                'subject' => 'We have your application',
                'text' => 'Thank you for joining us as a teacher. This happens now:',
                'button' => 'See my application',
                'note' => 'It was not you? Then somebody typed your address by mistake: you can delete this email.',
            ],
            'bn' => [
                'subject' => 'আপনার আবেদন পেয়েছি',
                'text' => 'শিক্ষক হিসেবে যোগ দেওয়ার জন্য ধন্যবাদ। এখন যা হবে:',
                'button' => 'আবেদনের অবস্থা দেখুন',
                'note' => 'আপনি খোলেননি? তাহলে কেউ ভুলে আপনার ঠিকানা লিখেছেন, ইমেইলটি মুছে ফেলতে পারেন।',
            ],
        ],
        'signed-in' => [
            'en' => [
                'subject' => 'New login to your account',
                'text' => 'Your account was used to log in just now.',
                'button' => 'It was not me',
                'note' => 'It was you? Then you do not have to do anything. If not, choose a new password at once.',
            ],
            'bn' => [
                'subject' => 'আপনার অ্যাকাউন্টে নতুন লগইন',
                'text' => 'এইমাত্র আপনার অ্যাকাউন্টে লগইন হয়েছে।',
                'button' => 'এটা আমি নই',
                'note' => 'আপনিই করেছেন? তাহলে কিছু করতে হবে না। না হলে এখনই নতুন পাসওয়ার্ড দিন।',
            ],
        ],
        'reset-password' => [
            'en' => [
                'subject' => 'Reset your password',
                'text' => 'Somebody asked for a new password for your account. Press the button to choose one.',
                'button' => 'Choose a new password',
                'note' => 'The link works once, for :minutes minutes. It was not you? Then do nothing: your password stays the same.',
            ],
            'bn' => [
                'subject' => 'পাসওয়ার্ড রিসেট করুন',
                'text' => 'আপনার অ্যাকাউন্টের জন্য নতুন পাসওয়ার্ড চাওয়া হয়েছে। নিচের বাটনে চাপ দিয়ে নতুন পাসওয়ার্ড দিন।',
                'button' => 'নতুন পাসওয়ার্ড দিন',
                'note' => 'লিংকটি একবারই কাজ করবে, :minutes মিনিট পর্যন্ত। আপনি চাননি? তাহলে কিছু করতে হবে না, পাসওয়ার্ড আগের মতোই থাকবে।',
            ],
        ],
    ];

    /* What comes next, one after the other */
    private const STEPS = [
        'welcome' => [
            'en' => ['Choose a course you like', 'Learn in your dashboard, any time', 'Finish the course and get your certificate'],
            'bn' => ['পছন্দের কোর্স বেছে নিন', 'নিজের ড্যাশবোর্ডে যেকোনো সময় শিখুন', 'কোর্স শেষ করে সার্টিফিকেট নিন'],
        ],
        'welcome-teacher' => [
            'en' => ['Our team reads your application', 'After the approval your dashboard opens', 'You add your first course'],
            'bn' => ['আমাদের টিম আপনার আবেদন দেখবে', 'অনুমোদন হলে আপনার ড্যাশবোর্ড চালু হবে', 'তারপর আপনি প্রথম কোর্স যোগ করবেন'],
        ],
    ];

    private const HELP = ['en' => 'Need help? Call us:', 'bn' => 'সাহায্য লাগবে? কল করুন:'];

    private const HELLO = ['en' => 'Hello :name,', 'bn' => 'প্রিয় :name,'];

    private const VISIT = [
        'en' => ['account' => 'Account', 'time' => 'Time', 'place' => 'Place', 'device' => 'Device', 'ip' => 'IP address'],
        'bn' => ['account' => 'অ্যাকাউন্ট', 'time' => 'সময়', 'place' => 'জায়গা', 'device' => 'ডিভাইস', 'ip' => 'IP ঠিকানা'],
    ];

    /** @param array{name: string, email: string, language: string, link: string, minutes?: int, visit?: array<string, ?string>} $details */
    public function __construct(public string $kind, private array $details)
    {
    }

    public function build(): self
    {
        ['name' => $name, 'language' => $language, 'link' => $link] = $this->details;
        $bangla = ['০', '১', '২', '৩', '৪', '৫', '৬', '৭', '৮', '৯'];
        $number = fn (int $value) => $language === 'bn' ? strtr((string) $value, $bangla) : (string) $value;
        $texts = array_map(
            fn (string $text) => strtr($text, [':name' => $name, ':minutes' => $number($this->details['minutes'] ?? 0)]),
            ['hello' => self::HELLO[$language], 'help' => self::HELP[$language]] + self::TEXTS[$this->kind][$language]
        );
        $data = [
            'texts' => $texts, 'number' => $number, 'link' => $link, 'language' => $language,
            'steps' => self::STEPS[$this->kind][$language] ?? [],
            'rows' => $this->describeVisit($language),
            'color' => $this->kind === 'signed-in' ? '#e3242b' : '#0f5fb4', // red: "It was not me"
            'website' => config('website.url'),
        ];

        return $this->subject($texts['subject'].' | '.config('mail.from.name'))
            ->view('site.mail.html', $data)
            ->text('site.mail.text', $data);
    }

    /* ['Time' => '26 Dec 2026, 8:30 PM', 'Place' => 'Dhaka, Bangladesh' …], without what is not known */
    private function describeVisit(string $language): array
    {
        if ($this->kind !== 'signed-in') {
            return [];
        }
        $time = now(config('website.timezone'))->format('j M Y, g:i A');
        $visit = ['account' => $this->details['email'], 'time' => $time] + ($this->details['visit'] ?? []);
        $rows = [];
        foreach (self::VISIT[$language] as $field => $label) {
            $rows[$label] = $visit[$field] ?? '';
        }

        return array_filter($rows);
    }
}
