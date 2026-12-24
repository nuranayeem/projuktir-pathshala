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

    public function handle(Request $request, Closure $next): Response
    {
        $page = self::SAME_AS[$request->route()?->getName()] ?? null;

        return $page ? redirect()->route(...$page) : $next($request);
    }
}
