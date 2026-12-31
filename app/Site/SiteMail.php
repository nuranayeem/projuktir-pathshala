<?php

namespace App\Site;

use Illuminate\Mail\Mailable;

/* The emails to who has an account: all look the same, only the texts are different.

   welcome, welcome-teacher  after signing up
   verify-email              to a new teacher: the link that shows that the address is real
   signed-in-…               after every sign in, for a student, teacher or admin: congratulations, with the time, place
                             and device. A teacher also sees the course
   reset-password            the link of "Forgot password"
   message-received          to who wrote on the contact page: a thank you, with the own message
   order-…                   to the student: ordered, confirmed or cancelled. PersonNotice.php
   teacher-…                 to the teacher, when the admin says yes or no. PersonNotice.php
   reply                     an answer to a message, written in "Messages": Reply.php
   office-…                  to the office: somebody signed up or in, ordered a course, wrote a message, or sent
                             the form of a new teacher. OfficeNotice.php */
class SiteMail extends Mailable
{
    public const TEXTS = [
        'welcome' => [
            'en' => [
                'subject' => 'Welcome to our family',
                'text' => 'Your account is ready. Here is how to start.',
                'button' => 'Go to my dashboard',
                'note' => 'It was not you? Then somebody typed your address by mistake: you can delete this email.',
            ],
            'bn' => [
                'subject' => 'আমাদের পরিবারে স্বাগতম',
                'text' => 'আপনার অ্যাকাউন্ট তৈরি হয়েছে। শুরু করা খুব সহজ।',
                'button' => 'আমার ড্যাশবোর্ড',
                'note' => 'আপনি খোলেননি? তাহলে কেউ ভুলে আপনার ঠিকানা লিখেছেন, ইমেইলটি মুছে ফেলতে পারেন।',
            ],
        ],
        'welcome-teacher' => [
            'en' => [
                'subject' => 'We have your application',
                'text' => 'Thank you for joining us as a teacher. Here is what happens next.',
                'button' => 'See my application',
                'note' => 'It was not you? Then somebody typed your address by mistake: you can delete this email.',
            ],
            'bn' => [
                'subject' => 'আপনার আবেদন পেয়েছি',
                'text' => 'শিক্ষক হিসেবে যোগ দেওয়ার জন্য ধন্যবাদ। এরপর যা হবে, নিচে দেখুন।',
                'button' => 'আবেদনের অবস্থা দেখুন',
                'note' => 'আপনি খোলেননি? তাহলে কেউ ভুলে আপনার ঠিকানা লিখেছেন, ইমেইলটি মুছে ফেলতে পারেন।',
            ],
        ],
        'verify-email' => [
            'en' => [
                'subject' => 'Confirm your email address',
                'text' => 'Thank you for joining us as a teacher. Press the button to confirm your address. Your dashboard opens right after.',
                'button' => 'Confirm my email',
                'note' => 'The link works once, for :hours hours. It was not you? Then do nothing: you can delete this email.',
            ],
            'bn' => [
                'subject' => 'আপনার ইমেইল নিশ্চিত করুন',
                'text' => 'শিক্ষক হিসেবে যোগ দেওয়ার জন্য ধন্যবাদ। নিচের বাটনে চাপ দিয়ে ইমেইল নিশ্চিত করুন। এরপরই আপনার ড্যাশবোর্ড খুলবে।',
                'button' => 'ইমেইল নিশ্চিত করুন',
                'note' => 'লিংকটি একবারই কাজ করবে, :hours ঘণ্টা পর্যন্ত। আপনি খোলেননি? তাহলে কিছু করতে হবে না, ইমেইলটি মুছে ফেলতে পারেন।',
            ],
        ],
        'signed-in-student' => [
            'en' => ['subject' => 'Congratulations, you are in!', 'text' => 'You logged in as a student. Enjoy learning!', 'button' => 'Go to my dashboard'],
            'bn' => ['subject' => 'অভিনন্দন, লগইন সফল হয়েছে', 'text' => 'আপনি স্টুডেন্ট হিসেবে লগইন করেছেন। আপনার শেখা আনন্দের হোক!', 'button' => 'আমার ড্যাশবোর্ড'],
        ],
        'signed-in-teacher' => [
            'en' => ['subject' => 'Congratulations, you are in!', 'text' => 'You logged in as a teacher. Thank you for teaching with us!', 'button' => 'Go to my dashboard'],
            'bn' => ['subject' => 'অভিনন্দন, লগইন সফল হয়েছে', 'text' => 'আপনি টিচার হিসেবে লগইন করেছেন। আমাদের সাথে শেখানোর জন্য ধন্যবাদ!', 'button' => 'আমার ড্যাশবোর্ড'],
        ],
        'signed-in-admin' => [
            'en' => ['subject' => 'Congratulations, you are in!', 'text' => 'You logged in as an admin. Have a good day at work!', 'button' => 'Go to my dashboard'],
            'bn' => ['subject' => 'অভিনন্দন, লগইন সফল হয়েছে', 'text' => 'আপনি অ্যাডমিন হিসেবে লগইন করেছেন। আপনার কাজের দিনটি ভালো কাটুক!', 'button' => 'আমার ড্যাশবোর্ড'],
        ],
        'message-received' => [
            'en' => [
                'subject' => 'Thank you, we have your message',
                'text' => 'Our team will contact you soon. Until then, have a look at our courses.',
                'button' => 'See our courses',
                'note' => 'It was not you? Then somebody typed your address by mistake: you can delete this email.',
            ],
            'bn' => [
                'subject' => 'ধন্যবাদ, আপনার মেসেজ পেয়েছি',
                'text' => 'আমাদের টিম শিগগিরই আপনার সাথে যোগাযোগ করবে। ততক্ষণে আমাদের কোর্সগুলো দেখতে পারেন।',
                'button' => 'কোর্সগুলো দেখুন',
                'note' => 'আপনি লেখেননি? তাহলে কেউ ভুলে আপনার ঠিকানা দিয়েছেন, ইমেইলটি মুছে ফেলতে পারেন।',
            ],
        ],
        'order-pending' => [
            'en' => [
                'subject' => 'We have your order',
                'text' => 'Thank you! Please pay at our campus. Your course opens as soon as we have confirmed the payment.',
                'button' => 'See my orders',
            ],
            'bn' => [
                'subject' => 'আপনার অর্ডার পেয়েছি',
                'text' => 'ধন্যবাদ! আমাদের ক্যাম্পাসে এসে টাকা জমা দিন। পেমেন্ট নিশ্চিত হলেই আপনার কোর্স চালু হবে।',
                'button' => 'আমার অর্ডার দেখুন',
            ],
        ],
        'order-confirmed' => [
            'en' => [
                'subject' => 'Your course is open',
                'text' => 'Your order is confirmed. You can start learning now.',
                'button' => 'Start learning',
            ],
            'bn' => [
                'subject' => 'আপনার কোর্স চালু হয়েছে',
                'text' => 'আপনার অর্ডার নিশ্চিত হয়েছে। এখনই শেখা শুরু করতে পারেন।',
                'button' => 'শেখা শুরু করুন',
            ],
        ],
        'order-cancelled' => [
            'en' => [
                'subject' => 'Your order is cancelled',
                'text' => 'This order does not count any more. If you think this is a mistake, please talk to us.',
                'button' => 'Contact us',
            ],
            'bn' => [
                'subject' => 'আপনার অর্ডার বাতিল হয়েছে',
                'text' => 'এই অর্ডারটি আর কার্যকর নেই। ভুল মনে হলে আমাদের সাথে যোগাযোগ করুন।',
                'button' => 'যোগাযোগ করুন',
            ],
        ],
        'teacher-approved' => [
            'en' => [
                'subject' => 'You are approved',
                'text' => 'Welcome to our team! Your instructor dashboard is open, and you can add your first course.',
                'button' => 'Go to my dashboard',
            ],
        ],
        'teacher-review' => [
            'en' => [
                'subject' => 'You have a new review',
                'text' => 'A student wrote about your course. You can answer in your dashboard.',
                'button' => 'See my reviews',
            ],
        ],
        'teacher-rejected' => [
            'en' => [
                'subject' => 'Your application needs a change',
                'text' => 'We could not approve your application yet. Please read the reason, and open your dashboard to see what you can do.',
                'button' => 'See my application',
            ],
        ],
        'reply' => ['en' => ['subject' => ':subject', 'text' => ':text'], 'bn' => ['subject' => ':subject', 'text' => ':text']],
        'office-signed-up' => [
            'en' => ['subject' => 'New sign-up: :name', 'text' => 'Somebody opened a new account.', 'button' => 'Open the dashboard'],
        ],
        'office-signed-in' => [
            'en' => ['subject' => 'New login: :name', 'text' => 'Somebody logged in.', 'button' => 'Open the dashboard'],
        ],
        'office-order' => [
            'en' => ['subject' => 'New order from :name', 'text' => 'Somebody ordered a course on the website.', 'button' => 'Open the orders'],
        ],
        'office-teacher-form' => [
            'en' => ['subject' => 'Application form from :name', 'text' => 'A new teacher sent the form and the documents. Please review them.', 'button' => 'Review the application'],
        ],
        'office-message' => [
            'en' => ['subject' => 'New message from :name', 'text' => 'Somebody wrote to you on the contact page and waits for a call.', 'button' => 'Call :name'],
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

    /* What comes next, one after the other, each with its icon */
    private const STEPS = [
        'welcome' => [
            'en' => ['courses' => 'Choose a course you like', 'learn' => 'Learn in your dashboard, any time', 'certificate' => 'Finish it and get your certificate'],
            'bn' => ['courses' => 'পছন্দের কোর্স বেছে নিন', 'learn' => 'নিজের ড্যাশবোর্ডে যেকোনো সময় শিখুন', 'certificate' => 'কোর্স শেষ করে সার্টিফিকেট নিন'],
        ],
        'welcome-teacher' => [
            'en' => ['application' => 'Our team reads your application', 'approved' => 'After the approval your dashboard opens', 'teach' => 'You add your first course'],
            'bn' => ['application' => 'আমাদের টিম আপনার আবেদন দেখবে', 'approved' => 'অনুমোদন হলে আপনার ড্যাশবোর্ড চালু হবে', 'teach' => 'তারপর আপনি প্রথম কোর্স যোগ করবেন'],
        ],
    ];

    /* In place of "application" while new teachers fill in the form: TeacherForm.php */
    private const FORM_STEP = [
        'en' => 'You fill in the form in your dashboard, and our team checks it',
        'bn' => 'আপনি ড্যাশবোর্ডের ফর্মটি পূরণ করবেন, আমাদের টিম তা যাচাই করবে',
    ];

    /* The picture at the top: client/public/images/email of the website */
    private const PICTURES = [
        'welcome' => 'welcome', 'welcome-teacher' => 'application', 'verify-email' => 'new-message', 'reset-password' => 'password', 'message-received' => 'new-message',
        'order-pending' => 'new-order', 'order-confirmed' => 'new-order', 'order-cancelled' => 'new-order', 'teacher-approved' => 'welcome', 'teacher-review' => 'new-message', 'teacher-rejected' => 'application',
        'office-signed-up' => 'new-account', 'office-signed-in' => 'new-login', 'office-teacher-form' => 'new-account', 'office-order' => 'new-order', 'office-message' => 'new-message',
    ];

    /* The same in every email */
    private const FRAME = [
        'en' => [
            'step' => 'Step',
            'help' => 'We are here for you',
            'help-text' => 'A question? Talk to our team, we are happy to help.',
            'about' => 'Freelancing and IT training, online and offline',
            'sent-to' => 'This email was sent to',
        ],
        'bn' => [
            'step' => 'ধাপ',
            'help' => 'আমরা আপনার পাশে আছি',
            'help-text' => 'কোনো প্রশ্ন আছে? আমাদের টিমের সাথে কথা বলুন।',
            'about' => 'অনলাইন ও অফলাইনে ফ্রিল্যান্সিং ও আইটি প্রশিক্ষণ',
            'sent-to' => 'ইমেইলটি পাঠানো হয়েছে',
        ],
    ];

    private const WAYS = [
        'en' => ['phone' => 'Call us', 'chat' => 'WhatsApp', 'place' => 'Visit us'],
        'bn' => ['phone' => 'কল করুন', 'chat' => 'হোয়াটসঅ্যাপ', 'place' => 'ক্যাম্পাসে আসুন'],
    ];

    private const PAGES = [
        'en' => ['/courses' => 'All courses', '/blog' => 'Blog', '/contact' => 'Contact'],
        'bn' => ['/courses' => 'সব কোর্স', '/blog' => 'ব্লগ', '/contact' => 'যোগাযোগ'],
    ];

    /* The icons there are. A network without a link on the website is left out */
    private const NETWORKS = ['facebook', 'youtube', 'linkedin', 'behance', 'whatsapp', 'instagram', 'telegram', 'pinterest'];

    private const HELLO = ['en' => 'Hello :name,', 'bn' => 'প্রিয় :name,'];

    private const QUOTE = ['en' => 'Your message', 'bn' => 'আপনার মেসেজ'];

    private const VISIT = [
        'en' => ['name' => 'Name', 'role' => 'Role', 'course' => 'Course', 'account' => 'Account', 'time' => 'Time', 'place' => 'Place', 'device' => 'Device'],
        'bn' => ['course' => 'কোর্স', 'account' => 'অ্যাকাউন্ট', 'time' => 'সময়', 'place' => 'জায়গা', 'device' => 'ডিভাইস'],
    ];

    /** @param array{name: string, email: ?string, language: string, link: string, minutes?: int, visit?: array<string, ?string>, message?: ?string, subject?: string, text?: string, signature?: string, rows?: array<string, string>} $details */
    public function __construct(public string $kind, private array $details)
    {
    }

    public function build(): self
    {
        ['name' => $name, 'language' => $language, 'link' => $link] = $this->details;
        $bangla = ['০', '১', '২', '৩', '৪', '৫', '৬', '৭', '৮', '৯'];
        $number = fn (int $value) => $language === 'bn' ? strtr((string) $value, $bangla) : (string) $value;
        $isOffice = str_starts_with($this->kind, 'office-');
        $texts = array_map(
            fn (string $text) => strtr($text, [
                ':name' => $name, ':minutes' => $number($this->details['minutes'] ?? 0),
                ':hours' => $number(intdiv($this->details['minutes'] ?? 0, 60)),
                ':subject' => $this->details['subject'] ?? '', ':text' => $this->details['text'] ?? '',
            ]),
            self::TEXTS[$this->kind][$language] + self::FRAME[$language]
        );
        // The name stands out, so it is apart from the words around it
        [$before, $after] = explode(':name', self::HELLO[$language]);
        $site = app(WebsiteTexts::class);
        $rows = $this->describeVisit($language);
        $data = [
            'hello' => match (true) {
                $isOffice => ['Hello,', '', ''],
                $this->kind === 'reply' => ['', '', ''], // it is in the letter
                default => [$before, $name, $after],
            },
            'picture' => self::PICTURES[$this->kind] ?? 'signed-in',
            'pictures' => config('website.url').'/images/email',
            'ways' => $isOffice ? [] : $this->describeWays($language, $number),
            'pages' => array_diff_key(self::PAGES[$language], array_flip($site->get('hiddenLinks') ?? [])),
            'social' => $this->findSocial($site->get('socialLinks') ?? []),
            'sentTo' => $isOffice ? ($this->details['office'] ?? config('website.office_email')) : $this->details['email'],
            // A letter has no picture and button, but the name of who wrote it, and what it answers
            'letter' => $this->kind === 'reply' ? [
                'signature' => $this->details['signature'] ?? '', 'quote' => $this->details['message'] ?? '', 'title' => self::QUOTE[$language],
            ] : null,
            'texts' => $texts, 'number' => $number, 'link' => $link, 'language' => $language,
            'steps' => $this->findSteps($language),
            'rows' => $rows,
            'tiles' => $this->pairUp($rows),
            'website' => config('website.url'),
        ];

        return $this->subject($this->kind === 'reply' ? $texts['subject'] : $texts['subject'].' | '.config('mail.from.name'))
            ->view('site.mail.html', $data)
            ->text('site.mail.text', $data);
    }

    private function findSteps(string $language): array
    {
        $steps = self::STEPS[$this->kind][$language] ?? [];
        if (isset($steps['application']) && TeacherForm::isOn()) {
            $steps['application'] = self::FORM_STEP[$language];
        }

        return $steps;
    }

    /* Two in a row. With an odd number the first is alone, and a message always */
    private function pairUp(array $rows): array
    {
        $alone = $this->kind === 'office-message' ? 1 : count($rows) % 2;

        return array_filter([array_slice($rows, 0, $alone, true), ...array_chunk(array_slice($rows, $alone, null, true), 2, true)]);
    }

    private function describeWays(string $language, callable $number): array
    {
        $digits = '88'.str_replace('-', '', config('website.phone'));
        $phone = implode('', array_map(fn ($sign) => is_numeric($sign) ? $number((int) $sign) : $sign, str_split(config('website.phone'))));
        $address = config('website.address')[$language];
        $ways = [
            'phone' => ['text' => $phone, 'link' => "tel:+$digits"],
            'chat' => ['text' => $phone, 'link' => "https://wa.me/$digits"],
            'place' => ['text' => $address, 'link' => 'https://www.google.com/maps/search/?api=1&query='.rawurlencode(config('website.address')['en'])],
        ];

        foreach (self::WAYS[$language] as $icon => $title) {
            $ways[$icon]['title'] = $title;
        }

        return $ways;
    }

    /* ['Facebook' => ['icon' => 'facebook', 'link' => 'https://…']]: the links of the website, changed in "Edit website" */
    private function findSocial(array $links): array
    {
        $found = [];
        foreach ($links as $item) {
            $icon = strtolower($item['name'] ?? '');
            if (in_array($icon, self::NETWORKS, true) && str_starts_with($item['link'] ?? '', 'https://')) {
                $found[$item['name']] = ['icon' => $icon, 'link' => $item['link']];
            }
        }

        return $found;
    }

    /* ['Time' => '26 Dec 2026, 8:30 PM', 'Place' => 'Dhaka, Bangladesh' …], without what is not known */
    private function describeVisit(string $language): array
    {
        if ($this->kind === 'message-received') {
            return array_filter([self::QUOTE[$language] => $this->details['message'] ?? '']);
        }
        if (str_starts_with($this->kind, 'order-') || in_array($this->kind, ['teacher-rejected', 'teacher-review'], true)) {
            return array_filter($this->details['rows'] ?? []);
        }
        $isOffice = str_starts_with($this->kind, 'office-');
        if (! $isOffice && ! str_starts_with($this->kind, 'signed-in-')) {
            return [];
        }
        $time = now(config('website.timezone'))->format('j M Y, g:i A');
        if (isset($this->details['rows'])) {
            return array_filter($this->details['rows'] + ['Email' => $this->details['email'], 'Time' => $time]);
        }
        $visit = ['account' => $this->details['email'], 'time' => $time] + ($this->details['visit'] ?? []);
        if (! $isOffice && $this->kind !== 'signed-in-teacher') {
            unset($visit['course']);
        }
        $rows = [];
        foreach (self::VISIT[$language] as $field => $label) {
            $rows[$label] = $visit[$field] ?? '';
        }

        return array_filter($rows);
    }
}
