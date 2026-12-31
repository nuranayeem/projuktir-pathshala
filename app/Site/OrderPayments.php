<?php

namespace App\Site;

use App\Models\Coupon;
use App\Models\CouponUsage;
use App\Models\Enrollment;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

/* A confirmed order of the website is also a payment here, one for each course. So the student finds it under
   "Transaction", and the admin in Payments, Revenue and Reports. The table site_order_payments has which payment is
   for which order, so nothing is counted twice.

   The teacher of the course gets a share of it: TeacherShare.php.

   $order comes from the website (describePayment in server/src/utils/dashboard.js):
   { number, total, items: [{ courseId, price }], payment: { method, transactionId, paymentId, trxId, mode, paidAt }, updatedAt } */
class OrderPayments
{
    /* For validate(). $name is the field with the order */
    public static function rules(string $name): array
    {
        return [
            "$name.number" => "required_with:$name|string|max:20",
            "$name.total" => "required_with:$name|numeric|min:0",
            "$name.items" => "required_with:$name|array|max:100",
            "$name.items.*.courseId" => 'required|integer',
            "$name.items.*.price" => 'required|numeric|min:0',
            "$name.payment.method" => 'nullable|string|max:20',
            "$name.payment.transactionId" => 'nullable|string|max:100',
            "$name.payment.paymentId" => 'nullable|string|max:100',
            "$name.payment.trxId" => 'nullable|string|max:100',
            "$name.payment.mode" => 'nullable|in:sandbox,live',
            "$name.payment.paidAt" => 'nullable|date',
            "$name.updatedAt" => 'nullable|date',
            "$name.coupon" => 'nullable|string|max:100',
            "$name.items.*.discount" => 'nullable|numeric|min:0',
        ];
    }

    /* The student is in the courses already (OrderedCourses.php). Nothing for a free course
       $again  the order was cancelled and is confirmed now: its payments count again */
    public static function add(User $student, array $order, bool $again = false): void
    {
        $enrollments = Enrollment::where('user_id', $student->id)
            ->whereIn('course_id', array_column($order['items'], 'courseId'))->get()->keyBy('course_id');

        // The coupon of "Coupons" counts once for an order
        $coupon = isset($order['coupon']) ? Coupon::where('code', $order['coupon'])->value('id') : null;
        foreach (self::split($order) as ['courseId' => $course, 'price' => $price, 'paid' => $paid]) {
            if ($paid > 0 && $enrollments->has($course)) {
                $isUsed = $coupon && $paid < $price;
                self::addOne($enrollments[$course], $order, $price, $paid, $isUsed ? $coupon : null);
                $coupon = $isUsed ? null : $coupon;
            }
        }
        if ($again) {
            self::giveAgain($order['number']);
        }
    }

    /* The order does not count any more, or one course of it. The payment stays in the list, but in no sum
       $except  a payment that was changed already */
    public static function takeBack(string $number, ?int $course = null, ?int $except = null): void
    {
        foreach (self::ofOrder($number, $course)->where('status', Payment::STATUS_COMPLETED)->whereKeyNot($except ?? 0)->get() as $payment) {
            OrderSync::without(fn () => $payment->update(['status' => Payment::STATUS_REFUNDED]));
            self::freeCoupon($payment);
        }
    }

    public static function giveAgain(string $number, ?int $course = null, ?int $except = null): void
    {
        foreach (self::ofOrder($number, $course)->where('status', '!=', Payment::STATUS_COMPLETED)->whereKeyNot($except ?? 0)->get() as $payment) {
            OrderSync::without(fn () => $payment->update(['status' => Payment::STATUS_COMPLETED])); // EduEx counts the coupon
        }
    }

    /* The coupon of this payment can be used again */
    public static function freeCoupon(Payment $payment): void
    {
        if ($payment->coupon_id) {
            CouponUsage::where(['coupon_id' => $payment->coupon_id, 'enrollment_id' => $payment->enrollment_id])->delete();
            Coupon::whereKey($payment->coupon_id)->where('used_count', '>', 0)->decrement('used_count');
        }
    }

    /* The ids of all payments that came from the website */
    public static function ids(): \Illuminate\Database\Query\Builder
    {
        return DB::table('site_order_payments')->whereNotNull('payment_id')->select('payment_id');
    }

    private static function ofOrder(string $number, ?int $course): \Illuminate\Database\Eloquent\Builder
    {
        return Payment::whereIn('id', self::ids()->where('order_number', $number)->when($course, fn ($query) => $query->where('course_id', $course)));
    }

    /* The website says what the coupon takes off each course. Older orders do not have it: then every course gets its
       part of the whole, and the last one what is left, so the sum is right */
    private static function split(array $order): array
    {
        $items = array_values($order['items']);
        if (array_filter($items, fn ($item) => isset($item['discount']))) {
            return array_map(fn ($item) => ['paid' => max(0, $item['price'] - ($item['discount'] ?? 0))] + $item, $items);
        }
        $full = array_sum(array_column($items, 'price'));
        $left = (float) $order['total'];

        foreach ($items as $place => &$item) {
            $isLast = $place === count($items) - 1;
            $item['price'] = (float) ($item['price'] ?? 0);
            $item['paid'] = match (true) {
                $full <= 0 => 0.0,
                $isLast => round($left, 2),
                default => round($order['total'] * $item['price'] / $full),
            };
            $left -= $item['paid'];
        }

        return $items;
    }

    private static function addOne(Enrollment $enrollment, array $order, float $price, float $paid, ?int $coupon): void
    {
        DB::transaction(function () use ($enrollment, $order, $price, $paid, $coupon) {
            $key = ['order_number' => $order['number'], 'course_id' => $enrollment->course_id];
            // Two requests at the same moment: only one gets the row
            if (DB::table('site_order_payments')->insertOrIgnore($key + ['created_at' => now(), 'updated_at' => now()]) === 0) {
                return;
            }
            $method = $order['payment']['method'] ?? 'cash';
            $time = Carbon::parse($order['payment']['paidAt'] ?? $order['updatedAt'] ?? now())->timezone(config('app.timezone'));

            [$ours, $share, $teacher] = TeacherShare::of($enrollment, $paid, ($order['payment']['mode'] ?? '') === 'sandbox');

            $payment = Payment::forceCreate([
                'user_id' => $enrollment->user_id,
                'enrollment_id' => $enrollment->id,
                'payment_method' => match (true) {
                    $method === 'eps' => Payment::PAYMENT_METHOD_EPS,
                    $method === 'bkash' && isset($order['payment']['paymentId']) => Payment::PAYMENT_METHOD_BKASH,
                    default => Payment::PAYMENT_METHOD_OFFLINE, // also the oldest orders, with a bKash number and no check
                },
                'bkash_payment_id' => $order['payment']['paymentId'] ?? null,
                'bkash_trx_id' => $order['payment']['trxId'] ?? null,
                'amount' => $paid,
                'subtotal' => $paid,
                'discount_amount' => max(0, $price - $paid),
                'coupon_id' => $coupon,
                'platform_commission' => $ours,
                'instructor_earning' => $share,
                'commission_processed' => true, // or EduEx would give the share a second time
                'status' => Payment::STATUS_COMPLETED,
                'transaction_id' => $order['payment']['trxId'] ?? $order['payment']['transactionId'] ?? $order['number'],
                'notes' => "Order {$order['number']} of the website".(($order['payment']['mode'] ?? '') === 'sandbox' ? ', a test without real money' : ''),
                'created_at' => $time,
                'updated_at' => $time,
            ]);
            DB::table('site_order_payments')->where($key)->update(['payment_id' => $payment->id, 'teacher_id' => $teacher]);
            TeacherShare::pay($teacher, $share);
            if (! $enrollment->payment_id || self::ids()->where('payment_id', $enrollment->payment_id)->exists()) {
                $enrollment->forceFill(['payment_id' => $payment->id])->saveQuietly();
            }
        });
    }
}
