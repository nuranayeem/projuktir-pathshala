<?php

namespace App\Site;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

/* Our forms for EPS and bKash in Settings > Payment Gateways, in the place of the ones of EduEx: both accounts, and the
   switch between them. The finished page is changed, as in AddMenuItem.php */
class AddGatewayForms
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);
        if ($request->route()?->getName() !== 'admin.settings.gateways.index' || ! AddMenuItem::isPage($response)) {
            return $response;
        }

        $view = $response->original ?? null;
        $html = $response->getContent();
        foreach (array_keys(GatewaySettings::GATEWAYS) as $gateway) {
            $form = view('site.gateway-form', ['gateway' => $gateway, 'settings' => GatewaySettings::get($gateway)] + GatewaySettings::GATEWAYS[$gateway])->render();
            $html = preg_replace_callback("~<form action=\"[^\"]*/settings/gateways/$gateway\".*?</form>~s", fn () => $form, $html, 1, $count) ?? $html;
            if ($count !== 1) {
                Log::warning("The form of $gateway has no place on the page any more: app/Site/AddGatewayForms.php");
            }
        }
        $response->setContent($html);
        $response->original = $view;

        return $response;
    }
}
