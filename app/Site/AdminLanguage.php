<?php

namespace App\Site;

use Illuminate\Http\RedirectResponse;

/* The language of the "Edit website" pages and the pages to sign in, Bangla or English. It is kept in a cookie, so everybody
   has an own choice. The other pages of the dashboard do not change. */
class AdminLanguage
{
    public const LANGUAGES = ['en' => 'English', 'bn' => 'বাংলা'];

    private const COOKIE = 'website_editor_language';

    public static function current(): string
    {
        $language = request()->cookie(self::COOKIE);

        return is_string($language) && isset(self::LANGUAGES[$language]) ? $language : 'en';
    }

    /* pick('লেখা', 'Text') gives the one of the chosen language */
    public static function pick(string $bn, string $en): string
    {
        return self::current() === 'bn' ? $bn : $en;
    }

    /* The buttons at the top of our pages */
    public function change(string $language): RedirectResponse
    {
        return back(fallback: route('login'))->withCookie(cookie()->forever(self::COOKIE, $language));
    }
}
