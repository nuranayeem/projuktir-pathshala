<?php

namespace App\Site;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Response;

/* The public pages of the dashboard are not used: the website (Next.js) is there for the visitors.
   Every public page goes to the same page of the website, so signing out ends there too.

   Not here, because the dashboard and its apps need them: /ppi-admin, payments, certificates, the API. */
class ToWebsite
{
    /* The name of a route and its page on the website. {id} and {slug} come from the address */
    private const PAGES = [
        'home' => '/',
        'about' => '/about',
        'contact' => '/contact',
        'faq' => '/',
        'testimonials.index' => '/reviews',
        'instructors.index' => '/mentors',
        'instructors.show' => '/mentors',
        'blog.index' => '/blog',
        'blog.show' => '/blog/{slug}',
        'pages.show' => '/legal/{page}',
        'pages.legacy' => '/legal/{page}',
        // Courses are bought on the website, also by a student who is signed in here
        'courses' => '/courses',
        'courses.show' => '/courses/{course}',
        'bundles.index' => '/courses',
        'bundles.show' => '/courses',
        'subscriptions.index' => '/courses',
        'events.index' => '/',
        'events.show' => '/',
        'courses.checkout' => '/courses/{course}',
        'bundles.checkout' => '/courses',
        'subscriptions.checkout' => '/courses',
        'enrollment.success' => '/student/my-courses',
    ];

    /* Students and teachers have their accounts on the website. The staff signs in at /ppi-admin */
    private const ACCOUNTS = [
        'login' => '/sign-in',
        'register' => '/sign-in?mode=signup',
        'instructor.register' => '/sign-in?mode=signup&role=teacher',
    ];

    private const STAFF = 'ppi-admin';

    private const POLICIES = ['terms-and-conditions' => 'terms', 'privacy-policy' => 'privacy'];

    public function handle(Request $request, Closure $next): Response
    {
        $path = $request->isMethod('get') && ! $request->expectsJson() ? $this->findPath($request) : null;

        if ($path === self::STAFF) {
            $request->session()->reflash(); // with the message for the next page

            return redirect()->route('ppi-admin');
        }

        // Students and teachers signed in on the website, so signing out ends there too
        if ($request->routeIs('logout') && $request->user()?->role !== 'admin' && config('website.url') !== '') {
            $next($request);

            return redirect()->away(config('website.url').'/sign-in?mode=out');
        }

        // Not cached by the browser: without WEBSITE_URL the own pages are back
        return $path === null || config('website.url') === ''
            ? $next($request)
            : redirect()->away(config('website.url').$path)->header('Cache-Control', 'no-store');
    }

    private function findPath(Request $request): ?string
    {
        $route = $request->route();
        $name = $route?->getName();
        // After a new password or a wrong code the staff goes on at /ppi-admin
        $isStaff = Str::contains((string) $request->headers->get('referer'), ['/ppi-admin', '/reset-password', '/forgot-password', '/login/otp']);
        if (isset(self::ACCOUNTS[$name]) && ! $request->user()) {
            return $name === 'login' && $isStaff ? self::STAFF : self::ACCOUNTS[$name];
        }

        $path = self::PAGES[$name] ?? null;

        if ($path === null || ! str_contains($path, '{')) {
            return $path;
        }
        $value = $route->originalParameter('customPage');

        return strtr($path, [
            '{slug}' => rawurlencode((string) $route->originalParameter('slug')),
            '{course}' => rawurlencode((string) ($route->originalParameter('course') ?? $route->originalParameter('id'))),
            '{page}' => self::POLICIES[$value] ?? 'terms',
        ]);
    }
}
