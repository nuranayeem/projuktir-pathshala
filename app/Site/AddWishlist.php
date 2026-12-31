<?php

namespace App\Site;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

/* Puts "Wishlist" and "Reviews" into the menu of the students, under "My Courses". Added to the finished page, as in AddMenuItem.php */
class AddWishlist
{
    private const MY_COURSES = '~<li class="eduex-menu-item">\s*<a href="[^"]*/student/my-courses".*?</li>~s';

    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);
        if ($request->user()?->role !== 'student' || ! AddMenuItem::isPage($response) || config('website.url') === '') {
            return $response;
        }

        $item = view('site.wishlist-menu')->render().view('site.reviews-menu')->render();
        $html = preg_replace_callback(self::MY_COURSES, fn ($place) => $place[0].$item, $response->getContent(), 1, $count);

        if ($count === 1) {
            $view = $response->original ?? null;
            $response->setContent($html);
            $response->original = $view; // as in AddMenuItem
        } elseif (str_contains($response->getContent(), 'eduex-sidebar-menu-wrap')) {
            Log::warning('"Wishlist" has no place in the menu any more: app/Site/AddWishlist.php');
        }

        return $response;
    }
}
