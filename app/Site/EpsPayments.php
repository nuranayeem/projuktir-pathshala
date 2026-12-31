<?php

namespace App\Site;

use App\Models\Payment;
use App\Services\PaymentGateways\EpsGatewayService;
use Illuminate\Support\Facades\Log;

/* EPS as its guide wants it. The service of EduEx stays as it is, the dashboard gets this one:

   - customerState was not sent, but EPS needs it
   - the number of a payment has only digits. EduEx makes EPS_12_5_1767000000
   - "Success" counts only for this payment and with the right amount */
class EpsPayments extends EpsGatewayService
{
    public const SUCCESS = 'Success';

    private ?string $mode = null;

    /* Another account than the chosen one, "sandbox" or "live" */
    public function use(string $mode): static
    {
        $this->mode = $mode;

        return $this;
    }

    /* Both accounts are in GatewaySettings.php */
    public function credentials(): array
    {
        $settings = GatewaySettings::get('eps');
        $mode = $this->mode ?? $settings['mode'];

        return ['mode' => $mode] + $settings['accounts'][$mode] + parent::credentials();
    }

    public function createPaymentSession(...$fields): array
    {
        [$amount, $invoice, $user, $title, $callback, $cancel, $fail, $more] = $fields + array_fill(0, 8, null);
        $more = ($more ?? []) + ['customerState' => 'Dhaka', 'customerCountry' => 'BD'];

        return parent::createPaymentSession($amount, self::makeNumber($invoice), $user, $title, $callback, $cancel, $fail, $more);
    }

    /* The answer always has a Status: without one EduEx believes what stands in the address */
    public function checkPaymentStatus(string $invoiceId): array
    {
        $number = self::makeNumber($invoiceId);
        $answer = parent::checkPaymentStatus($number);
        $answer['Status'] = (string) ($answer['Status'] ?? '') ?: 'Unknown';
        $answer['EPSTransactionId'] ??= $answer['EpsTransactionId'] ?? null; // EduEx looks for the first name

        if (strcasecmp($answer['Status'], self::SUCCESS) === 0 && ! $this->isRight($number, $answer)) {
            Log::error("EPS: the payment $number is not the one of the order. Please look at it in the panel of EPS");
            $answer['Status'] = 'Mismatch';
        }

        return $answer;
    }

    /* EPS_12_5_1767000000 and EPS_SUB_3_5_1767000000: the time, 1 for a course or 2 for a subscription, its id
       and the id of the student. Everything else stays as it is */
    public static function makeNumber(string $invoice): string
    {
        return preg_match('/^EPS_(SUB_)?(\d+)_(\d+)_(\d+)$/D', $invoice, $parts)
            ? sprintf('%s%d%05d%07d', $parts[4], $parts[1] === '' ? 1 : 2, $parts[2], $parts[3])
            : $invoice;
    }

    private function isRight(string $number, array $answer): bool
    {
        $payment = Payment::where('eps_merchant_transaction_id', $number)->first();
        $total = $answer['TotalAmount'] ?? null;

        return $payment
            && (string) ($answer['MerchantTransactionId'] ?? '') === $number
            && is_numeric($total)
            && abs((float) $total - round($this->convertToBdt((float) $payment->amount), 2)) < 0.005;
    }
}
