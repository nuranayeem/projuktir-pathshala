<?php

namespace App\Site;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/* EduEx 3.0.1 has a few addresses without a page (error 500). They go to the page that has the same list.
   Its files stay as they are. When an update brings the page, take the line out. */
class RepairPages
{
    private const SAME_AS = [
        'admin.courses.pending' => ['admin.courses.index', ['status' => 'pending']],
        'admin.users.index' => ['admin.students.index', []],
    ];

    private const WRONG_WEBSITE = 'href="http://127.0.0.1:8000"';

    public function handle(Request $request, Closure $next): Response
    {
        $page = self::SAME_AS[$request->route()?->getName()] ?? null;

        return $page ? redirect()->route(...$page) : $this->repairWebsiteButton($next($request));
    }

    /* "Go to Website" of the students and teachers opens the computer of the developer */
    private function repairWebsiteButton(Response $response): Response
    {
        $isPage = $response instanceof \Illuminate\Http\Response;
        if ($isPage && config('website.url') !== '' && str_contains((string) $response->getContent(), self::WRONG_WEBSITE)) {
            $view = $response->original ?? null;
            $response->setContent(str_replace(self::WRONG_WEBSITE, 'href="'.e(config('website.url')).'"', $response->getContent()));
            $response->original = $view; // as in AddMenuItem
        }

        return $response;
    }
}
