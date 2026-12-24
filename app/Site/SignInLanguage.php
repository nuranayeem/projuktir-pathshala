<?php

namespace App\Site;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/* The pages to sign in, and the messages of their forms, are in the language chosen on them */
class SignInLanguage
{
    /* The dashboard has no Bangla for the messages of Laravel */
    private const MESSAGES = [
        'validation.required' => 'এই ঘরটি পূরণ করুন',
        'validation.email' => 'সঠিক ইমেইল লিখুন',
        'validation.unique' => 'এই ইমেইলে আগে থেকেই অ্যাকাউন্ট আছে',
        'validation.confirmed' => 'পাসওয়ার্ড দুটি মিলছে না',
        'validation.accepted' => 'শর্তাবলি মেনে নিতে টিক দিন',
        'validation.min.string' => 'কমপক্ষে :min অক্ষরের হতে হবে',
        'validation.max.string' => ':max অক্ষরের বেশি লেখা যাবে না',
        'validation.max.file' => 'ফাইলটি :max KB-এর বেশি বড়',
        'validation.digits' => ':digits সংখ্যার কোড লিখুন',
        'validation.image' => 'একটি ছবি দিন',
        'validation.mimes' => 'ফাইলটি এই ধরনের হতে হবে: :values',
        'validation.uploaded' => 'ফাইলটি আপলোড হয়নি, ছোট একটি ফাইল দিন',
        'passwords.reset' => 'পাসওয়ার্ড বদলানো হয়েছে',
        'passwords.sent' => 'পাসওয়ার্ড রিসেটের লিংক ইমেইলে পাঠানো হয়েছে',
        'passwords.throttled' => 'একটু পরে আবার চেষ্টা করুন',
        'passwords.token' => 'এই লিংকের মেয়াদ শেষ, নতুন লিংক নিন',
        'passwords.user' => 'এই ইমেইলে কোনো অ্যাকাউন্ট নেই',
    ];

    /* These are written in the code of the dashboard itself */
    private const FIXED = [
        'The provided credentials do not match our records.' => 'ইমেইল অথবা পাসওয়ার্ড ঠিক নেই',
        'Your email is not verified. A new verification link has been sent to your email.' => 'আপনার ইমেইল যাচাই করা হয়নি। নতুন লিংক ইমেইলে পাঠানো হয়েছে।',
        'Recaptcha verification failed. Please try again.' => 'যাচাই করা যায়নি, আবার চেষ্টা করুন',
        'The verification code is invalid or expired.' => 'কোডটি ঠিক নেই অথবা মেয়াদ শেষ',
        'Authentication failed.' => 'লগইন করা যায়নি, আবার চেষ্টা করুন',
    ];

    public static function message(string $text): string
    {
        return AdminLanguage::pick(self::FIXED[$text] ?? $text, $text);
    }

    public function handle(Request $request, Closure $next): Response
    {
        if (config('website.url') !== '' && $request->is('ppi-admin', 'login*', 'forgot-password', 'reset-password*')) {
            app()->setLocale(AdminLanguage::current());
            app('translator')->addLines(self::MESSAGES, 'bn');
        }

        return $next($request);
    }
}
