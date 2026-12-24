<?php

namespace App\Site;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/* The website and the dashboard share one address: https://projuktirpathshala.com/student/dashboard
   The website hands the pages of the dashboard over to this server (client/next.config.mjs), which has an address
   of its own that no visitor sees. It works when APP_URL and WEBSITE_URL are the same address. */
class OneDomain
{
    /* The API of the website asks for these at the address of this server */
    private const FOR_THE_WEBSITE = ['api/site-content', 'api/site/*', 'up'];

    public function handle(Request $request, Closure $next): Response
    {
        // Somebody opened the address of this server
        return ! self::useSharedAddress($request) && $request->isMethod('get') && ! $request->is(self::FOR_THE_WEBSITE)
            ? redirect()->away(rtrim(config('app.url'), '/').$request->getRequestUri())
            : $next($request);
    }

    /* false: the request did not come through the website.
       SiteServiceProvider calls it first, because EduEx looks at the address before any middleware */
    public static function useSharedAddress(Request $request): bool
    {
        $home = rtrim((string) config('app.url'), '/');
        if ($home === '' || $home !== config('website.url')) {
            return true; // two addresses
        }

        $isSecure = parse_url($home, PHP_URL_SCHEME) === 'https';
        $port = parse_url($home, PHP_URL_PORT);
        $host = parse_url($home, PHP_URL_HOST).($port ? ":$port" : '');
        $forwarded = trim(explode(',', (string) $request->headers->get('X-Forwarded-Host'))[0]);

        // Only our own address counts, so nobody can put another one into the links of an email
        if (! in_array($host, [$forwarded, $request->headers->get('Host')], true)) {
            return false;
        }
        $request->headers->set('Host', $host);
        $request->server->add([
            'HTTP_HOST' => $host,
            'HTTPS' => $isSecure ? 'on' : 'off',
            'SERVER_PORT' => $port ?? ($isSecure ? 443 : 80),
        ]);

        return true;
    }
}
