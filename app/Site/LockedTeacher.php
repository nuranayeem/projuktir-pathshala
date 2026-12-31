<?php

namespace App\Site;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/* A teacher who is not approved is signed in, but the dashboard is locked: every page of it goes to the application
   (TeacherFormController.php). Some pages of the dashboard check this themselves, others do not. The API of the
   apps is closed in the same way */
class LockedTeacher
{
    private const PAGES = ['instructor', 'instructor/*'];

    private const API = ['api/instructor/*'];

    /* Open for everybody */
    private const OPEN = ['instructor/application', 'instructor/application/video', 'api/instructor/auth/*', 'api/instructor/user', 'api/instructor/logout', 'api/instructor/verify-certificate*'];

    public function handle(Request $request, Closure $next): Response
    {
        $isApi = $request->is(self::API);
        if ((! $isApi && ! $request->is(self::PAGES)) || $request->is(self::OPEN)) {
            return $next($request);
        }
        $user = $request->user($isApi ? 'sanctum' : null);
        if ($user?->role !== 'instructor' || $user->is_approved) {
            return $next($request);
        }

        return $isApi || $request->expectsJson()
            ? response()->json(['message' => 'Your application is under review.', 'is_approved' => false], 403)
            : redirect()->route('instructor.application');
    }
}
