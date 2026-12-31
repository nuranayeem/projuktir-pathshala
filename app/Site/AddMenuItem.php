<?php

namespace App\Site;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

/* Puts "Edit website" and "Orders" into the menu of the admin area, under "Dashboard". They are added to the finished
   page, so the menu file of the dashboard stays as it is, also after an update. */
class AddMenuItem
{
    private const MENU = '~<ul class="sidebar-menu">(\s*<li class="[^"]*">\s*<a href="[^"]*/admin/dashboard" class="nav-link">.*?</li>)?~s';

    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        if (! $request->is('admin', 'admin/*') || ! self::isPage($response)) {
            return $response;
        }
        $user = $request->user();
        if ($user?->role !== 'admin' || ! ($user->hasRole('super-admin') || $user->can('frontend.pages'))) {
            return $response;
        }

        $item = view('site.menu')->render();
        $html = preg_replace_callback(self::MENU, fn ($menu) => $menu[0].$item, $response->getContent(), 1, $count);

        if ($count === 1) {
            $view = $response->original ?? null;
            $response->setContent($html);
            $response->original = $view; // the tests and other code read the view from here
        } elseif (str_contains($response->getContent(), 'sidebar-wrapper')) {
            Log::warning('"Edit website" has no place in the menu any more: app/Site/AddMenuItem.php');
        }

        return $response;
    }

    public static function isPage(Response $response): bool
    {
        return $response instanceof \Illuminate\Http\Response
            && $response->isOk()
            && str_contains((string) $response->headers->get('Content-Type', 'text/html'), 'text/html');
    }
}
