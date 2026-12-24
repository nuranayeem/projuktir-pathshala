<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\SettingsRepository;
use App\Services\PaymentGatewayService;
use App\Services\TaxService;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    protected $repository;
    protected $paymentGatewayService;
    protected $taxService;

    public function __construct(
        SettingsRepository $repository,
        PaymentGatewayService $paymentGatewayService,
        TaxService $taxService
    ) {
        $this->repository = $repository;
        $this->paymentGatewayService = $paymentGatewayService;
        $this->taxService = $taxService;
    }

    /**
     * Get all public settings.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function index()
    {
        $settings = [
            'platform' => $this->repository->get('platform.general'),
            'branding' => $this->repository->get('branding.assets'),
            'contact' => $this->repository->get('contact.details'),
            'withdrawals' => $this->repository->get('withdrawals.settings'),
            'tax_settings' => $this->taxService->getSettings(),
        ];

        // Ensure branding assets have full URLs
        if (isset($settings['branding'])) {
            $settings['branding']['primary_logo_url'] = branding_asset('primary_logo_path');
            $settings['branding']['dark_logo_url'] = branding_asset('dark_logo_path');
            $settings['branding']['favicon_url'] = branding_asset('favicon_path');
        }

        // Format currency data for the app
        $currencyCode = $settings['platform']['default_currency'] ?? currency_code();
        $settings['currency'] = [
            'code' => $currencyCode,
            'symbol' => currency_symbol($currencyCode),
        ];

        // Push notification config (app_id only, no sensitive keys)
        $pushConfig = $this->repository->get('push_notification.config', []);
        $settings['push_notification'] = [
            'enabled' => (bool) ($pushConfig['enabled'] ?? false),
            'app_app_id' => !empty($pushConfig['enabled']) && !empty($pushConfig['app']['enabled'])
                ? ($pushConfig['app']['app_id'] ?? null)
                : null,
            'web_app_id' => !empty($pushConfig['enabled']) && !empty($pushConfig['web']['enabled'])
                ? ($pushConfig['web']['app_id'] ?? null)
                : null,
        ];

        $settings['payment_methods'] = $this->paymentGatewayService->onlineGateways()->map(function ($gateway) {
            return [
                'identifier' => $gateway->identifier,
                'name' => $gateway->name,
                'description' => $gateway->description,
                'type' => $gateway->type,
                'is_enabled' => $gateway->is_enabled,
            ];
        })->values();

        $offlineGateway = $this->paymentGatewayService->offlineGateway();
        if ($offlineGateway && $offlineGateway->is_enabled) {
            $settings['payment_methods'][] = [
                'identifier' => $offlineGateway->identifier,
                'name' => $offlineGateway->name,
                'description' => $offlineGateway->description,
                'type' => $offlineGateway->type,
                'is_enabled' => $offlineGateway->is_enabled,
                'instructions' => $offlineGateway->offline_instructions,
            ];
        }

        return response()->json([
            'success' => true,
            'data' => $settings
        ]);
    }
}
