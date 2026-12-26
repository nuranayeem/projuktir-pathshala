<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\View;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    /**
     * Get the dynamic list of supported locales from resources/lang directories.
     */
    public static function getSupportedLocales(): array
    {
        $compute = function () {
            $allLocales = [
                'en' => ['name' => 'English', 'native' => 'English', 'flag' => '🇺🇸'],
                'bn' => ['name' => 'Bengali', 'native' => 'বাংলা',  'flag' => '🇧🇩'],
                'es' => ['name' => 'Spanish', 'native' => 'Español', 'flag' => '🇪🇸'],
                'hi' => ['name' => 'Hindi', 'native' => 'हिन्दी',   'flag' => '🇮🇳'],
                'fr' => ['name' => 'French',  'native' => 'Français','flag' => '🇫🇷'],
                'de' => ['name' => 'German',  'native' => 'Deutsch', 'flag' => '🇩🇪'],
                'it' => ['name' => 'Italian', 'native' => 'Italiano', 'flag' => '🇮🇹'],
                'ja' => ['name' => 'Japanese','native' => '日本語',  'flag' => '🇯🇵'],
                'pt' => ['name' => 'Portuguese','native' => 'Português','flag' => '🇵🇹'],
                'ru' => ['name' => 'Russian', 'native' => 'Русский', 'flag' => '🇷🇺'],
                'zh' => ['name' => 'Chinese', 'native' => '中文',    'flag' => '🇨🇳'],
                'tr' => ['name' => 'Turkish', 'native' => 'Türkçe',  'flag' => '🇹🇷'],
            ];

            $locales = [];
            $langDir = resource_path('lang');
            if (is_dir($langDir)) {
                foreach (scandir($langDir) as $dir) {
                    if ($dir === '.' || $dir === '..' || $dir === 'vendor') {
                        continue;
                    }
                    if (is_dir($langDir . '/' . $dir)) {
                        $locales[$dir] = $allLocales[$dir] ?? [
                            'name' => strtoupper($dir),
                            'native' => strtoupper($dir),
                            'flag' => '🏳️',
                        ];
                    }
                }
            }

            // Sort by name
            uasort($locales, function ($a, $b) {
                return strcmp($a['name'], $b['name']);
            });

            return $locales;
        };

        try {
            return \Illuminate\Support\Facades\Cache::rememberForever('active_system_locales', $compute);
        } catch (\Throwable $e) {
            // Cache unavailable (e.g. DB cache driver during install) — compute without caching
            return $compute();
        }
    }


    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Skip for admin routes — admin area stays in the default locale
        if ($request->is('admin/*') || $request->routeIs('admin.*')) {
            return $next($request);
        }

        // Skip for install routes — DB may not be configured yet
        if ($request->is('install', 'install/*')) {
            return $next($request);
        }

        // Priority: query param > session > user preference > default
        $locale = $this->resolveLocale($request);

        // Persist the choice in the session
        if ($request->has('lang')) {
            session()->put('locale', $locale);
        }

        App::setLocale($locale);

        // Share locale info with all views for the language switcher
        View::share('currentLocale', $locale);
        View::share('availableLocales', self::getSupportedLocales());

        return $next($request);
    }

    /**
     * Resolve the locale from the request context.
     */
    protected function resolveLocale(Request $request): string
    {
        // 1. Explicit query parameter  ?lang=bn
        if ($request->has('lang') && $this->isSupported($request->query('lang'))) {
            return $request->query('lang');
        }

        // 2. Session (persisted from a previous switch)
        if (session()->has('locale') && $this->isSupported(session('locale'))) {
            return session('locale');
        }

        // 3. Authenticated user preference (if the column exists)
        if ($request->user() && !empty($request->user()->locale) && $this->isSupported($request->user()->locale)) {
            return $request->user()->locale;
        }

        // 4. Fall back to the platform default_language setting, then app config
        try {
            $platformDefault = settings('platform.general.default_language', config('app.locale', 'en'));

            if ($this->isSupported($platformDefault)) {
                return $platformDefault;
            }
        } catch (\Throwable $e) {
            // DB not available (e.g. during install)
        }

        return config('app.locale', 'en');
    }

    /**
     * Check whether the locale code is supported.
     */
    protected function isSupported(?string $locale): bool
    {
        return $locale && array_key_exists($locale, self::getSupportedLocales());
    }
}
