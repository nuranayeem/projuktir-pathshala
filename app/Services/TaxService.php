<?php

namespace App\Services;

/**
 * Tax Service
 *
 * Encapsulates VAT, Tax, and GST configuration and calculations across Courses, Bundles, and Subscriptions.
 *
 * @package App\Services
 */
class TaxService
{
    public const DEFAULT_SETTINGS = [
        'vat' => [
            'enabled' => false,
            'title' => 'VAT',
            'type' => 'percentage', // 'percentage' | 'fixed'
            'rate' => 0.0,
            'tax_number' => '',
        ],
        'tax' => [
            'enabled' => false,
            'title' => 'Tax',
            'type' => 'percentage', // 'percentage' | 'fixed'
            'rate' => 0.0,
            'tax_number' => '',
        ],
        'gst' => [
            'enabled' => false,
            'title' => 'GST',
            'type' => 'percentage', // 'percentage' | 'fixed'
            'rate' => 0.0,
            'tax_number' => '',
        ],
        'tax_number' => '',
    ];

    public function __construct(private SettingsRepository $settingsRepository)
    {
    }

    /**
     * Retrieve current active tax settings from Platform Settings repository.
     *
     * @return array
     */
    public function getSettings(): array
    {
        $saved = $this->settingsRepository->get('tax.settings', []);
        if (!is_array($saved)) {
            $saved = [];
        }

        return [
            'vat' => array_merge(self::DEFAULT_SETTINGS['vat'], $saved['vat'] ?? []),
            'tax' => array_merge(self::DEFAULT_SETTINGS['tax'], $saved['tax'] ?? []),
            'gst' => array_merge(self::DEFAULT_SETTINGS['gst'], $saved['gst'] ?? []),
            'tax_number' => $saved['tax_number'] ?? '',
        ];
    }

    /**
     * Calculate VAT, Tax, and GST breakdown for a given subtotal.
     *
     * @param float $subtotal Net price after any coupon discount
     * @param string|null $itemType Optional type descriptor ('course', 'bundle', 'subscription')
     * @return array
     */
    public function calculate(float $subtotal, ?string $itemType = null): array
    {
        $subtotal = max(0.0, round($subtotal, 2));
        $settings = $this->getSettings();

        $vatAmount = 0.0;
        $taxAmount = 0.0;
        $gstAmount = 0.0;
        $breakdown = [];

        if ($subtotal > 0) {
            // 1. VAT Calculation
            if (!empty($settings['vat']['enabled'])) {
                $vatConfig = $settings['vat'];
                $vatRate = (float) ($vatConfig['rate'] ?? 0);
                $vatType = $vatConfig['type'] ?? 'percentage';

                if ($vatType === 'fixed') {
                    $vatAmount = min($subtotal, round($vatRate, 2));
                } else {
                    $vatAmount = round($subtotal * (max(0, $vatRate) / 100), 2);
                }

                $breakdown[] = [
                    'key' => 'vat',
                    'title' => $vatConfig['title'] ?: 'VAT',
                    'type' => $vatType,
                    'rate' => $vatRate,
                    'amount' => $vatAmount,
                    'tax_number' => $vatConfig['tax_number'] ?? '',
                ];
            }

            // 2. Standard Tax Calculation
            if (!empty($settings['tax']['enabled'])) {
                $taxConfig = $settings['tax'];
                $tRate = (float) ($taxConfig['rate'] ?? 0);
                $tType = $taxConfig['type'] ?? 'percentage';

                if ($tType === 'fixed') {
                    $taxAmount = min($subtotal, round($tRate, 2));
                } else {
                    $taxAmount = round($subtotal * (max(0, $tRate) / 100), 2);
                }

                $breakdown[] = [
                    'key' => 'tax',
                    'title' => $taxConfig['title'] ?: 'Tax',
                    'type' => $tType,
                    'rate' => $tRate,
                    'amount' => $taxAmount,
                    'tax_number' => $taxConfig['tax_number'] ?? '',
                ];
            }

            // 3. GST Calculation
            if (!empty($settings['gst']['enabled'])) {
                $gstConfig = $settings['gst'];
                $gstRate = (float) ($gstConfig['rate'] ?? 0);
                $gstType = $gstConfig['type'] ?? 'percentage';

                if ($gstType === 'fixed') {
                    $gstAmount = min($subtotal, round($gstRate, 2));
                } else {
                    $gstAmount = round($subtotal * (max(0, $gstRate) / 100), 2);
                }

                $breakdown[] = [
                    'key' => 'gst',
                    'title' => $gstConfig['title'] ?: 'GST',
                    'type' => $gstType,
                    'rate' => $gstRate,
                    'amount' => $gstAmount,
                    'tax_number' => $gstConfig['tax_number'] ?? '',
                ];
            }
        }

        $totalTax = round($vatAmount + $taxAmount + $gstAmount, 2);
        $grandTotal = round($subtotal + $totalTax, 2);

        return [
            'subtotal' => $subtotal,
            'vat_amount' => $vatAmount,
            'tax_amount' => $taxAmount,
            'gst_amount' => $gstAmount,
            'total_tax' => $totalTax,
            'grand_total' => $grandTotal,
            'has_tax' => $totalTax > 0,
            'item_type' => $itemType,
            'breakdown' => $breakdown,
            'tax_details' => [
                'vat' => [
                    'enabled' => !empty($settings['vat']['enabled']),
                    'title' => $settings['vat']['title'] ?? 'VAT',
                    'type' => $settings['vat']['type'] ?? 'percentage',
                    'rate' => (float) ($settings['vat']['rate'] ?? 0),
                    'amount' => $vatAmount,
                    'tax_number' => $settings['vat']['tax_number'] ?? '',
                ],
                'tax' => [
                    'enabled' => !empty($settings['tax']['enabled']),
                    'title' => $settings['tax']['title'] ?? 'Tax',
                    'type' => $settings['tax']['type'] ?? 'percentage',
                    'rate' => (float) ($settings['tax']['rate'] ?? 0),
                    'amount' => $taxAmount,
                    'tax_number' => $settings['tax']['tax_number'] ?? '',
                ],
                'gst' => [
                    'enabled' => !empty($settings['gst']['enabled']),
                    'title' => $settings['gst']['title'] ?? 'GST',
                    'type' => $settings['gst']['type'] ?? 'percentage',
                    'rate' => (float) ($settings['gst']['rate'] ?? 0),
                    'amount' => $gstAmount,
                    'tax_number' => $settings['gst']['tax_number'] ?? '',
                ],
                'tax_number' => $settings['tax_number'] ?? '',
                'calculated_at' => now()->toIso8601String(),
            ],
        ];
    }
}
