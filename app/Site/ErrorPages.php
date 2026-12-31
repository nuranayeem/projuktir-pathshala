<?php

namespace App\Site;

use Illuminate\Contracts\Debug\ExceptionHandler;
use Illuminate\Foundation\Exceptions\Handler;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/* A wrong address of the dashboard shows the "page not found" of the website, and the other problems a page that
   looks like it, not the ones of EduEx and Laravel */
class ErrorPages
{
    /* An address the website does not have either */
    private const NOT_FOUND = '/page-not-found';

    /* status => [icon, title in Bangla and English, text in Bangla and English] */
    private const TEXTS = [
        403 => ['fa-lock', 'এই পেজটি আপনার জন্য খোলা নয়', 'This page is not open for you', 'অন্য অ্যাকাউন্ট দিয়ে সাইন ইন করতে হতে পারে।', 'You may need to sign in with another account.'],
        419 => ['fa-clock', 'পেজটি অনেকক্ষণ খোলা ছিল', 'This page was open for too long', 'ফিরে গিয়ে পেজটি রিফ্রেশ করে আবার চেষ্টা করুন।', 'Please go back, refresh the page and try again.'],
        429 => ['fa-hourglass-half', 'অনেকবার চেষ্টা করা হয়েছে', 'Too many tries', 'এক মিনিট পর আবার চেষ্টা করুন।', 'Please try again in a minute.'],
        500 => ['fa-screwdriver-wrench', 'কিছু একটা সমস্যা হয়েছে', 'Something went wrong', 'কিছুক্ষণ পর আবার চেষ্টা করুন, দরকার হলে আমাদের ফোন করুন।', 'Please try again in a moment, or give us a call.'],
        503 => ['fa-screwdriver-wrench', 'সাময়িকভাবে বন্ধ', 'Back soon', 'কাজ চলছে। কিছুক্ষণ পর আবার চেষ্টা করুন।', 'We are working on it. Please try again in a moment.'],
    ];

    public static function listen(ExceptionHandler $handler): void
    {
        // "php artisan" has another one, that shows errors in the terminal
        if ($handler instanceof Handler) {
            $handler->respondUsing(fn (Response $response, $error, Request $request) => self::change($response, $request));
        }
    }

    private static function change(Response $response, Request $request): Response
    {
        $status = $response->getStatusCode();
        if (config('website.url') === '' || ! self::isPage($request) || ($status === 500 && config('app.debug'))) {
            return $response;
        }
        if ($status === 404) {
            // The status stays, so this is no redirect
            return self::answer('site.not-found', ['address' => config('website.url').self::NOT_FOUND], $response);
        }
        if (! isset(self::TEXTS[$status])) {
            return $response;
        }
        [$icon, $bangla, $english, $banglaText, $englishText] = self::TEXTS[$status];

        return self::answer('site.error', [
            'status' => $status,
            'icon' => $icon,
            'title' => AdminLanguage::pick($bangla, $english),
            'text' => AdminLanguage::pick($banglaText, $englishText),
        ], $response);
    }

    /* Not a picture, a file or a question of a script */
    private static function isPage(Request $request): bool
    {
        return ! $request->is('api/*') && ! $request->expectsJson()
            && str_contains((string) $request->headers->get('Accept'), 'text/html')
            && in_array($request->headers->get('Sec-Fetch-Dest', 'document'), ['document', 'iframe'], true);
    }

    private static function answer(string $view, array $data, Response $old): Response
    {
        $new = response()->view($view, $data, $old->getStatusCode());
        foreach ($old->headers->getCookies() as $cookie) {
            $new->headers->setCookie($cookie);
        }
        if ($old->headers->has('Retry-After')) {
            $new->headers->set('Retry-After', $old->headers->get('Retry-After'));
        }

        return $new;
    }
}
