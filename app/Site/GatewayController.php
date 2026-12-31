<?php

namespace App\Site;

use App\Http\Controllers\Admin\PaymentGatewayController;
use Devrabiul\ToastMagic\Facades\ToastMagic;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\RequestException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use RuntimeException;
use Throwable;

/* "Save" in Settings > Payment Gateways. EPS and bKash have forms of their own (AddGatewayForms.php), the others the one of EduEx */
class GatewayController extends PaymentGatewayController
{
    public function update(Request $request, string $identifier): RedirectResponse
    {
        return isset(GatewaySettings::GATEWAYS[$identifier]) ? $this->save($request, $identifier) : parent::update($request, $identifier);
    }

    private function save(Request $request, string $gateway): RedirectResponse
    {
        ['name' => $title, 'fields' => $fields] = GatewaySettings::GATEWAYS[$gateway];
        $modes = array_keys(GatewaySettings::MODES);
        $form = $request->validate([
            'is_enabled' => 'nullable|boolean',
            'mode' => ['required', Rule::in($modes)],
            'gateway' => 'array:'.implode(',', $modes),
            'gateway.*' => 'array:'.implode(',', array_keys($fields)),
            'gateway.*.*' => 'nullable|string|max:500',
            'testers' => 'nullable|string|max:2000',
            'check' => ['nullable', Rule::in($modes)],
        ]);
        $testers = preg_split('/[\s,;]+/', mb_strtolower($form['testers'] ?? ''), -1, PREG_SPLIT_NO_EMPTY);
        foreach ($testers as $email) {
            if (! filter_var($email, FILTER_VALIDATE_EMAIL)) {
                throw ValidationException::withMessages(['testers' => "\"$email\" is not an email address."]);
            }
        }

        $before = GatewaySettings::get($gateway);
        $accounts = $before['accounts'];
        foreach ($modes as $mode) {
            foreach ($fields as $name => [, $isSecret]) {
                $value = trim($form['gateway'][$mode][$name] ?? '');
                // The page never shows a saved secret. An empty field keeps it
                if ($value !== '' || ! $isSecret) {
                    $accounts[$mode][$name] = $value;
                }
            }
        }
        $isOn = (bool) ($form['is_enabled'] ?? false);
        if ($isOn && ! GatewaySettings::isComplete($gateway, $accounts[$form['mode']])) {
            throw ValidationException::withMessages(['mode' => 'Please fill in all fields of '.GatewaySettings::MODES[$form['mode']].' first.']);
        }

        GatewaySettings::save($gateway, $isOn, $form['mode'], array_values(array_unique($testers)), $accounts);
        if ([$before['isOn'], $before['mode']] !== [$isOn, $form['mode']]) {
            Log::info("$title is ".($isOn ? $form['mode'] : 'off').' now, changed by the admin '.$request->user()->id);
        }
        isset($form['check'])
            ? $this->check($gateway, $form['check'])
            : ToastMagic::success($isOn ? "Saved. The website uses $title ".GatewaySettings::MODES[$form['mode']].' now.' : "Saved. $title is off on the website.");

        return redirect()->route('admin.settings.gateways.index')->withFragment("$gateway-form");
    }

    /* Signs in at EPS or bKash. No payment is made */
    private function check(string $gateway, string $mode): void
    {
        $title = GatewaySettings::GATEWAYS[$gateway]['name'];
        $name = GatewaySettings::MODES[$mode];
        $account = GatewaySettings::nameFields($gateway, GatewaySettings::get($gateway)['accounts'][$mode]);
        if (! $account) {
            ToastMagic::error("Saved. $name still has empty fields.");

            return;
        }
        try {
            $gateway === 'eps' ? app(EpsPayments::class)->use($mode)->getToken() : $this->checkBkash($mode, $account);
            ToastMagic::success("Saved. $title accepts the account of $name.");
        } catch (ConnectionException|RequestException $error) {
            Log::warning("The $mode account of $title was not checked: ".$error->getMessage());
            ToastMagic::error("Saved, but there was no answer. Please check $name again later.");
        } catch (Throwable $error) {
            Log::warning("$title did not accept the $mode account: ".$error->getMessage());
            ToastMagic::error("Saved, but $title did not accept $name. Please check every field.");
        }
    }

    /* The website signs in, because bKash allows only two sign ins in an hour: server/src/utils/bkash.js. It gets the
       account with the question, and does not have to ask us back */
    private function checkBkash(string $mode, array $account): void
    {
        $problem = Http::baseUrl(config('website.url').'/api/admin')
            ->withHeaders(['X-Dashboard-Key' => config('website.key')])
            ->acceptJson()->connectTimeout(5)->timeout(35)
            ->post('/payments/bkash/check', ['mode' => $mode] + $account)
            ->throw()->json('problem');
        if ($problem !== null) {
            throw new RuntimeException($problem);
        }
    }
}
