<?php

namespace App\Site;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Symfony\Component\HttpFoundation\Response;
use Throwable;

/* An email after every sign in at a door of the dashboard: the staff at /ppi-admin, and the apps. Students and
   teachers sign in on the website, which sends the same email by itself (server/src/utils/emails.js) */
class SignInEmail
{
    private const PAGES = ['login', 'login/otp'];

    private const APPS = ['api/auth/login', 'api/auth/login/otp/verify', 'api/instructor/auth/login', 'api/instructor/auth/login/otp/verify'];

    public function handle(Request $request, Closure $next): Response
    {
        $isPage = $request->isMethod('post') && $request->is(self::PAGES) && Auth::guest();
        $response = $next($request);

        $user = match (true) {
            config('website.url') === '' => null,
            $isPage => Auth::user(),
            $request->isMethod('post') && $request->is(self::APPS) && $this->hasToken($response) => User::where('email', $request->input('email'))->first(),
            default => null,
        };
        if ($user) {
            $language = $user->role === 'admin' && AdminLanguage::current() === 'bn' ? 'bn' : 'en';
            $request->attributes->set(self::class, [$user, $language, $this->readVisit($request)]);
        }

        return $response;
    }

    /* Laravel calls this when the visitor has the answer: nobody waits for the email */
    public function terminate(Request $request): void
    {
        if ($request->attributes->has(self::class)) {
            $this->send(...$request->attributes->get(self::class));
        }
    }

    private function send(User $user, string $language, array $visit): void
    {
        // The first admin has an address that is not ours: then the office gets the email
        $address = RealAccounts::isGmail($user->email) ? $user->email : config('website.office_email');
        if ($address === '') {
            return;
        }
        try {
            $role = $user->role === 'instructor' ? 'teacher' : $user->role;
            Mail::to($address)->send(new SiteMail("signed-in-$role", [
                'name' => $user->name, 'email' => $user->email, 'language' => $language,
                'visit' => ['course' => $user->specialization] + $visit,
                'link' => config('website.url').($role === 'admin' ? '/ppi-admin' : '/dashboard'),
            ]));
        } catch (Throwable $error) {
            report($error);
        }
    }

    private function hasToken(Response $response): bool
    {
        return $response->isSuccessful() && isset(json_decode((string) $response->getContent(), true)['token']);
    }

    /* The website stands before the dashboard and tells who it is: server/src/utils/visit.js */
    private function readVisit(Request $request): array
    {
        $visit = [];
        foreach (['place', 'device'] as $field) {
            $visit[$field] = mb_substr(rawurldecode((string) $request->header("X-Visitor-$field")), 0, 200);
        }

        return $visit;
    }
}
