<?php

namespace App\Site;

use App\Models\User;
use Closure;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Cookie;
use Symfony\Component\HttpFoundation\Response;

/* A student who is signed in here is signed in on the website too, and can buy a course there. The website asks who it
   is with the cookies of the visitor: server/src/controllers/accountController.js, signInFromDashboard */
class StudentSession
{
    /* Tells the pages of the website that it is worth asking. No secret, and nobody is signed in with it:
       client/src/context/AccountContext.jsx */
    public const HINT = 'pp-dashboard';

    /* Middleware of all pages */
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);
        $isStudent = $request->user()?->role === 'student' && ! self::isAdmin($request);
        if ($isStudent !== $request->cookies->has(self::HINT)) {
            $response->headers->setCookie(Cookie::create(self::HINT, $isStudent ? '1' : null, $isStudent ? 0 : 1)
                ->withSecure($request->isSecure())->withHttpOnly(false)->withSameSite('lax'));
        }

        return $response;
    }

    /* POST /api/site/session  { account }
       Gives { account }, the id on the website, or { account: null, user } for who has none there yet.
       account  the id of the new account on the website, which belongs to this student from now on */
    public function __invoke(Request $request): JsonResponse
    {
        $form = $request->validate(['account' => ['nullable', 'regex:/^[a-f0-9]{24}$/D']]);
        $user = Auth::guard('web')->user();
        if ($user?->role !== 'student' || self::isAdmin($request)) {
            return response()->json(['account' => null, 'user' => null]);
        }
        if (isset($form['account'])) {
            self::link($user, $form['account']);
        }
        $account = DB::table('site_accounts')->where('user_id', $user->id)->value('website_id');

        return response()->json([
            'account' => $account,
            'user' => $account ? null : [
                'name' => $user->name, 'email' => $user->email, 'phone' => $user->phone, 'passwordHash' => $user->password,
            ],
        ]);
    }

    /* The admin looks at the dashboard as this student ("Login as"), and must not buy as the student */
    private static function isAdmin(Request $request): bool
    {
        return $request->hasSession() && $request->session()->has('impersonating_admin_id');
    }

    /* Only a student who has no account on the website yet */
    public static function link(User $user, string $account): bool
    {
        return DB::transaction(function () use ($user, $account) {
            User::whereKey($user->id)->lockForUpdate()->first(); // two at the same moment: the second one waits
            if ($user->role !== 'student' || DB::table('site_accounts')->where('user_id', $user->id)->exists()) {
                return false;
            }
            DB::table('site_accounts')->insert([
                'website_id' => $account, 'user_id' => $user->id, 'created_at' => now(), 'updated_at' => now(),
            ]);
            $user->updateQuietly(['password' => Str::random(40)]); // only one place has the password

            return true;
        });
    }
}
