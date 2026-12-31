<?php

namespace App\Site;

use App\Models\PaymentGatewaySetting;
use App\Services\PaymentGatewayService;
use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Log;

/* EPS and bKash, the online payments of the website. Each has two accounts: "sandbox" for tests, without real money, and
   "live". Both are kept, so the admin changes between them with one click in Settings > Payment Gateways. The checkout of
   the website asks for them here (server/src/utils/paymentSettings.js).

   They are in the rows "eps" and "bkash" of EduEx. The column "credentials" has { mode, testers, secret }, and "secret" is
   both accounts, encrypted with the APP_KEY: a copy of the database does not give them away. */
class GatewaySettings
{
    public const MODES = ['sandbox' => 'Sandbox (test)', 'live' => 'Live (real money)'];

    /* fields: name => [title, is it a secret, its name in the API of the website] */
    public const GATEWAYS = [
        'eps' => ['name' => 'EPS', 'title' => 'EPS (Easy Payment System)', 'fields' => [
            'merchant_id' => ['Merchant ID', false, 'merchantId'],
            'store_id' => ['Store ID', false, 'storeId'],
            'username' => ['Username', false, 'username'],
            'password' => ['Password', true, 'password'],
            'hash_key' => ['Hash Key', true, 'hashKey'],
        ]],
        'bkash' => ['name' => 'bKash', 'title' => 'bKash', 'fields' => [
            'app_key' => ['App Key', false, 'appKey'],
            'app_secret' => ['App Secret', true, 'appSecret'],
            'username' => ['Username', false, 'username'],
            'password' => ['Password', true, 'password'],
        ]],
    ];

    /** @return array{isOn: bool, mode: string, testers: string[], accounts: array<string, array<string, string>>} */
    public static function get(string $gateway): array
    {
        $row = PaymentGatewaySetting::where('identifier', $gateway)->first();
        $saved = $row?->credentials ?? [];
        $mode = strtolower((string) ($saved['mode'] ?? '')) === 'live' ? 'live' : 'sandbox';

        return [
            'isOn' => (bool) $row?->is_enabled,
            'mode' => $mode,
            'testers' => $saved['testers'] ?? [],
            // Saved with the form of EduEx: only one account, the one of the mode
            'accounts' => (isset($saved['secret']) ? self::open($saved['secret']) : [$mode => array_intersect_key($saved, self::GATEWAYS[$gateway]['fields'])])
                + ['sandbox' => [], 'live' => []],
        ];
    }

    /** @param array<string, array<string, string>> $accounts */
    public static function save(string $gateway, bool $isOn, string $mode, array $testers, array $accounts): void
    {
        $row = PaymentGatewaySetting::firstOrNew(['identifier' => $gateway], ['name' => self::GATEWAYS[$gateway]['title'], 'type' => 'online']);
        $row->is_enabled = $isOn;
        $row->credentials = array_intersect_key($row->credentials ?? [], ['exchange_rate' => 1])
            + ['mode' => $mode, 'testers' => $testers, 'secret' => Crypt::encryptString(json_encode($accounts))];
        $row->save();
        app(PaymentGatewayService::class)->refreshCache();
    }

    public static function isComplete(string $gateway, array $account): bool
    {
        foreach (self::GATEWAYS[$gateway]['fields'] as $name => $field) {
            if (($account[$name] ?? '') === '') {
                return false;
            }
        }

        return true;
    }

    /* For the API of the website: { cash, eps, bkash }. Cash is "Offline" here, and on when EduEx has no such row */
    public static function forWebsite(): array
    {
        $answer = ['cash' => ['isOn' => (bool) (PaymentGatewaySetting::where('identifier', 'offline')->value('is_enabled') ?? true)]];
        foreach (array_keys(self::GATEWAYS) as $gateway) {
            $settings = self::get($gateway);
            $settings['accounts'] = array_map(fn (array $account) => self::nameFields($gateway, $account), $settings['accounts']);
            $answer[$gateway] = $settings;
        }

        return $answer;
    }

    /* With the names of the website, or null while something is missing */
    public static function nameFields(string $gateway, array $account): ?array
    {
        if (! self::isComplete($gateway, $account)) {
            return null;
        }

        return array_combine(
            array_column(self::GATEWAYS[$gateway]['fields'], 2),
            array_map(fn ($name) => $account[$name], array_keys(self::GATEWAYS[$gateway]['fields'])),
        );
    }

    /* The secrets in the form, such as "gateway.live.password" */
    public static function secretFields(): array
    {
        $fields = [];
        foreach (self::GATEWAYS as ['fields' => $all]) {
            foreach (array_keys(array_filter($all, fn ($field) => $field[1])) as $name) {
                foreach (array_keys(self::MODES) as $mode) {
                    $fields[] = "gateway.$mode.$name";
                }
            }
        }

        return array_values(array_unique($fields));
    }

    private static function open(string $secret): array
    {
        try {
            return json_decode(Crypt::decryptString($secret), true) ?: [];
        } catch (DecryptException) {
            Log::error('The accounts of a payment gateway can not be read: they were saved with another APP_KEY. Please type them again');

            return [];
        }
    }
}
