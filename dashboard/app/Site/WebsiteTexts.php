<?php

namespace App\Site;

use Illuminate\Http\Client\Pool;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Throwable;

/* The texts, logo and menu of the website, for the pages to sign in here. What is changed in "Edit website"
   changes here too. Signing in never waits for the website: when it does not answer, the last texts stay. */
class WebsiteTexts
{
    private const SECTIONS = [
        'logo', 'menuItems', 'welcomePanel', 'signInPage', 'loginForm', 'signUpForm', 'forgotPasswordForm', 'footer',
    ];

    private const NOW = 'website.texts';

    private const LAST = 'website.texts.last';

    private ?array $texts = null;

    /* text('loginForm.title') in the chosen language */
    public function text(string $path): string
    {
        return $this->pick($this->get($path));
    }

    public function pick(array|string|null $text): string
    {
        return is_array($text) ? AdminLanguage::pick($text['bn'] ?? '', $text['en'] ?? '') : (string) $text;
    }

    public function get(string $path): mixed
    {
        $this->texts ??= Cache::get(self::NOW) ?? $this->load();

        return data_get($this->texts, $path);
    }

    /* The address of a page or picture of the website */
    public function url(string $link): string
    {
        return str_starts_with($link, '/') ? config('website.url').$link : $link;
    }

    /* The first line of the menu, without what is hidden and what has no page yet */
    public function menu(): array
    {
        $hidden = $this->get('hiddenLinks') ?? [];

        return array_filter(
            $this->get('menuItems') ?? [],
            fn ($item) => ($item['link'] ?? '#') !== '#' && ! in_array($item['link'], $hidden, true)
        );
    }

    public static function forget(): void
    {
        Cache::forget(self::NOW);
    }

    private function load(): array
    {
        $texts = Cache::get(self::LAST)
            ?? json_decode(file_get_contents(resource_path('views/site/sign-in/texts.json')), true);
        $isComplete = true;

        try {
            $answers = Http::pool(fn (Pool $pool) => array_map(
                fn ($path) => $pool->as($path)
                    ->withHeaders(['X-Dashboard-Key' => config('website.key')])
                    ->acceptJson()
                    ->connectTimeout(2)
                    ->timeout(4)
                    ->get(config('website.url').'/api/admin/'.$path),
                ['layout', ...array_map(fn ($id) => "sections/$id", self::SECTIONS)]
            ));
        } catch (Throwable) {
            $answers = [];
        }

        foreach (self::SECTIONS as $id) {
            $content = $this->read($answers["sections/$id"] ?? null, 'content');
            $isComplete = $isComplete && $content !== null;
            $texts[$id] = $content ?? $texts[$id];
        }
        $groups = $this->read($answers['layout'] ?? null, 'groups');
        if ($groups !== null) {
            $texts['hiddenLinks'] = collect($groups)->where('status', '!=', 'live')->pluck('path')->filter()->values()->all();
        }

        if ($isComplete) {
            Cache::forever(self::LAST, $texts);
        }
        Cache::put(self::NOW, $texts, $isComplete ? 600 : 60);

        return $texts;
    }

    private function read(mixed $answer, string $field): ?array
    {
        $value = $answer instanceof Response && $answer->successful() ? $answer->json($field) : null;

        return is_array($value) ? $value : null;
    }
}
