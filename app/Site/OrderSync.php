<?php

namespace App\Site;

use App\Models\Enrollment;
use App\Models\Payment;
use App\Models\User;
use Closure;
use Illuminate\Support\Facades\DB;

/* An order of the website, its courses and its payments always say the same. "Orders" changes all three
   (OrderController.php). Here is the other way: the admin cancels or approves in "Enrollments", or refunds in "Payments".

   Only that course closes. The order is cancelled when no course of it is open any more, and the student can buy it
   again. The money of a course that was closed does not count, as with an order that was cancelled. */
class OrderSync
{
    private static bool $isOff = false;

    /* What is left to do after EduEx has saved, and the courses that stay open: they were bought twice */
    private static array $later = [];

    private static array $kept = [];

    public static function reset(): void
    {
        [self::$isOff, self::$later, self::$kept] = [false, [], []];
    }

    /* Changes that come from the website: it knows them already */
    public static function without(Closure $work): mixed
    {
        $before = self::$isOff;
        self::$isOff = true;
        try {
            return $work();
        } finally {
            self::$isOff = $before;
        }
    }

    public static function enrolling(Enrollment $enrollment): void
    {
        $old = $enrollment->getOriginal('status');
        $isClosing = $enrollment->status === Enrollment::STATUS_CANCELLED;
        $isOpening = $old === Enrollment::STATUS_CANCELLED && in_array($enrollment->status, [Enrollment::STATUS_APPROVED, Enrollment::STATUS_COMPLETED], true);
        if (self::$isOff || ! $enrollment->isDirty('status') || ! ($isClosing || $isOpening)) {
            return;
        }
        if ($isClosing && in_array($enrollment->id, self::$kept, true)) {
            $enrollment->status = $old;

            return;
        }
        $numbers = $isClosing ? [] : DB::table('site_order_payments')->join('payments', 'payments.id', '=', 'payment_id')
            ->where('enrollment_id', $enrollment->id)->orderByDesc('payments.id')->limit(1)->pluck('order_number')->all();

        if (! self::tell($enrollment, $isOpening, $numbers, 'enrollment'.$enrollment->id)) {
            $enrollment->status = $old;
        }
    }

    public static function paying(Payment $payment): void
    {
        $closed = [Payment::STATUS_FAILED, Payment::STATUS_REFUNDED];
        $old = $payment->getOriginal('status');
        $isClosing = $old === Payment::STATUS_COMPLETED && in_array($payment->status, $closed, true);
        $isOpening = in_array($old, $closed, true) && $payment->status === Payment::STATUS_COMPLETED;
        if (self::$isOff || ! ($isClosing || $isOpening) || ! $payment->enrollment) {
            return;
        }
        $number = DB::table('site_order_payments')->where('payment_id', $payment->id)->value('order_number');
        if ($number === null) {
            return; // paid here in the dashboard
        }
        if (! self::tell($payment->enrollment, $isOpening, [$number], 'payment'.$payment->id, $payment->id)) {
            $payment->status = $old;
        } elseif ($payment->coupon_id && $isClosing) {
            OrderPayments::freeCoupon($payment);
        }
    }

    /* EduEx has saved it */
    public static function saved(Enrollment|Payment $item): void
    {
        $key = ($item instanceof Payment ? 'payment' : 'enrollment').$item->id;
        $work = self::$later[$key] ?? null;
        unset(self::$later[$key]);
        $work && self::without($work);
    }

    /* false when the website did not take it
       $except  the payment that EduEx changes itself */
    private static function tell(Enrollment $enrollment, bool $isOpen, array $numbers, string $key, ?int $except = null): bool
    {
        $account = WebsiteApi::accountOf($enrollment->user_id);
        if (! $account) {
            return true;
        }
        $course = $enrollment->course_id;
        $answer = WebsiteApi::change('put', "/users/$account/courses/$course", ['isOpen' => $isOpen, 'numbers' => $numbers]);
        if ($answer === null) {
            return false;
        }
        $isKept = ! $isOpen && in_array($course, $answer['courses'] ?? [], true);
        if ($isKept) {
            self::$kept[] = $enrollment->id;
        }
        self::$later[$key] = fn () => self::finish($enrollment->fresh(), $answer['orders'] ?? [], $isOpen, $isKept, $except);

        return true;
    }

    private static function finish(Enrollment $enrollment, array $orders, bool $isOpen, bool $isKept, ?int $except): void
    {
        $student = User::find($enrollment->user_id);
        $course = $enrollment->course_id;
        foreach ($orders as $order) {
            $isOpen
                ? OrderPayments::giveAgain($order['number'], $course, $except)
                : OrderPayments::takeBack($order['number'], $course, $except);
            if ($isOpen) {
                OrderedCourses::open($student, [$course], $order['items']);
            }
        }
        if (! $isOpen && ! $isKept) {
            DB::table('site_batch_students')->where($enrollment->only(['user_id', 'course_id']))->delete(); // the seat is free
        }
        foreach ($orders as $order) {
            if ($order['before'] !== $order['status']) {
                PersonNotice::orderChanged($order, $student);
            }
        }
    }
}
