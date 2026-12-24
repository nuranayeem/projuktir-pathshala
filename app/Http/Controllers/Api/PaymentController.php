<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PaymentController extends Controller
{
    /**
     * Get a list of payments for the authenticated user.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function index(Request $request)
    {
        $user = $request->user();

        $payments = Payment::query()
            ->where(function ($q) use ($user) {
                $q->where('user_id', $user->id)
                    ->orWhereHas('enrollment', function ($sq) use ($user) {
                        $sq->where('user_id', $user->id);
                    });
            })
            ->with(['enrollment.course', 'coupon', 'bundle', 'subscriptionPlan'])
            ->latest()
            ->paginate(20);

        // Transform the data to include receipt URL, item title, and full tax breakdown
        $payments->getCollection()->transform(function ($payment) {
            $itemTitle = 'Purchased Item';
            $itemType = 'course';

            if ($payment->bundle) {
                $itemTitle = $payment->bundle->title;
                $itemType = 'bundle';
            } elseif ($payment->subscriptionPlan) {
                $itemTitle = $payment->subscriptionPlan->name;
                $itemType = 'subscription';
            } elseif ($payment->enrollment && $payment->enrollment->course) {
                $itemTitle = $payment->enrollment->course->title;
                $itemType = 'course';
            }

            $totalTax = (float) ($payment->total_tax_amount ?? (($payment->vat_amount ?? 0) + ($payment->tax_amount ?? 0) + ($payment->gst_amount ?? 0)));
            $subtotal = (float) ($payment->subtotal ?? ($payment->amount - $totalTax));

            return [
                'id' => $payment->id,
                'amount' => (string) $payment->amount,
                'subtotal' => $subtotal,
                'vat_amount' => (float) ($payment->vat_amount ?? 0),
                'tax_amount' => (float) ($payment->tax_amount ?? 0),
                'gst_amount' => (float) ($payment->gst_amount ?? 0),
                'total_tax_amount' => $totalTax,
                'tax_details' => $payment->tax_details,
                'status' => $payment->status,
                'payment_method' => $payment->payment_method,
                'transaction_id' => $payment->transaction_id ?? $payment->razorpay_payment_id ?? $payment->stripe_payment_intent_id ?? $payment->paypal_payment_id ?? $payment->sslcommerz_tran_id ?? $payment->bkash_trx_id ?? $payment->flutterwave_transaction_id ?? $payment->paystack_reference,
                'created_at' => $payment->created_at->toIso8601String(),
                'course_title' => $itemTitle,
                'item_type' => $itemType,
                'receipt_url' => $payment->receipt_url,
                'is_offline' => $payment->isOffline(),
                'discount_amount' => (float) ($payment->discount_amount ?? 0),
                'coupon_code' => $payment->coupon?->code,
            ];
        });

        return response()->json([
            'success' => true,
            'data' => $payments
        ]);
    }

    /**
     * Download the receipt for a specific payment (Offline payments).
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Symfony\Component\HttpFoundation\StreamedResponse|\Illuminate\Http\JsonResponse
     */
    public function downloadReceipt(Request $request, $id)
    {
        $user = $request->user();

        $payment = Payment::query()
            ->join('enrollments', 'payments.enrollment_id', '=', 'enrollments.id')
            ->where('enrollments.user_id', $user->id)
            ->where('payments.id', $id)
            ->select('payments.*')
            ->firstOrFail();

        if (!$payment->receipt_file || !Storage::disk('public')->exists($payment->receipt_file)) {
            return response()->json([
                'success' => false,
                'message' => 'Receipt not found.'
            ], 404);
        }

        return Storage::disk('public')->download($payment->receipt_file);
    }
}
