<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Checkout Request
 *
 * This request validates the data for checkout.
 *
 * @package App\Http\Requests
 */
class CheckoutRequest extends FormRequest
{
    public function authorize(): bool
    {
        /** @var \App\Models\User|null $user */
        $user = $this->user();
        return $user !== null && $user->isStudent();
    }

    public function rules(): array
    {
        $paymentMethod = $this->input('payment_method');
        $id = $this->route('id') ?? $this->input('id') ?? $this->input('course_id') ?? $this->input('bundle_id');
        $isBundle = $this->input('type') === 'bundle';
        
        $isFree = false;
        if ($isBundle) {
            $bundle = \App\Models\Bundle::find($id);
            if ($bundle && (float)$bundle->price <= 0) {
                $isFree = true;
            }
        } else {
            $course = \App\Models\Course::find($id);
            if ($course) {
                $price = $course->sale_price !== null ? (float)$course->sale_price : (float)$course->regular_price;
                if ($course->pricing_model === 'free' || $price <= 0) {
                    $isFree = true;
                } elseif ($this->filled('coupon_code')) {
                    $coupon = \App\Models\Coupon::where('code', $this->input('coupon_code'))->where('status', 'active')->first();
                    if ($coupon) {
                        if ($coupon->type === 'percentage' && (float)$coupon->value >= 100) {
                            $isFree = true;
                        } elseif ($coupon->type === 'fixed' && (float)$coupon->value >= $price) {
                            $isFree = true;
                        }
                    }
                }
            }
        }
        
        $validGateways = ['razorpay', 'offline', 'stripe', 'paystack', 'flutterwave', 'paypal', 'sslcommerz', 'mollie', 'bkash', 'xpay', 'eps', 'free'];

        $rules = [
            'payment_method' => [$isFree ? 'nullable' : 'required', Rule::in($validGateways)],
        ];

        if ($paymentMethod === 'offline') {
            $rules['transaction_id'] = ['required', 'string', 'max:255'];
            $rules['receipt_file'] = ['required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'];
        }

        return $rules;
    }

    public function messages(): array
    {
        return [
            'payment_method.required' => 'Please select a payment method.',
            'payment_method.in' => 'Invalid payment method selected.',
            'transaction_id.required' => 'Transaction ID is required for offline payments.',
            'receipt_file.required' => 'Receipt file is required for offline payments.',
            'receipt_file.mimes' => 'Receipt must be a PDF, JPG, JPEG, or PNG file.',
            'receipt_file.max' => 'Receipt file size must not exceed 5MB.',
        ];
    }
}
