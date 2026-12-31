<?php

namespace App\Site;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/* "Pending Payments" and "Pending Enrollments" only know what was bought in the dashboard. An order of the website waits
   under "Orders", so these pages say how many there are. Added to the finished page, as in AddMenuItem.php */
class AddPendingOrders
{
    private const PAGES = ['admin.payments.pending', 'admin.payments.offline-pending', 'admin.enrollments.pending'];

    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);
        if (! in_array($request->route()?->getName(), self::PAGES, true) || ! AddMenuItem::isPage($response) || config('website.url') === ''
            || ! $request->user()?->can('frontend.pages')) {
            return $response;
        }
        $answer = WebsiteApi::send('get', '/summary');
        $count = $answer?->successful() ? (int) $answer->json('pendingOrders') : null;
        if ($count !== 0) {
            $view = $response->original ?? null;
            $box = view('site.pending-orders', ['count' => $count])->render();
            $response->setContent(preg_replace_callback('~<!-- Statistics Cards -->~', fn () => $box, $response->getContent(), 1));
            $response->original = $view; // as in AddMenuItem
        }

        return $response;
    }
}
