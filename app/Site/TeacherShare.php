<?php

namespace App\Site;

use App\Models\Enrollment;
use App\Models\Payment;
use App\Models\User;
use App\Services\RevenueShareService;
use App\Services\SettingsRepository;
use Illuminate\Support\Facades\DB;

/* What a teacher earns from an order of the website. "Settings > Revenue Settings" has the part of the institute, and the
   teacher of the course gets the rest: 85 there is 15% for the teacher. It counts on what the student really paid.

   The money is in the balance of the teacher at once, and goes out of it when the payment is refunded. A balance can be
   below zero: the teacher had taken the money out before the refund. A test of the sandbox earns nothing.
   The table site_order_payments keeps who got it, because a course can get another teacher later. */
class TeacherShare
{
    /* 85% for the institute, 15% for the teacher, until the admin changes it */
    public static function setStart(SettingsRepository $settings): void
    {
        $settings->set('revenue.distribution', ['mode' => 'percentage', 'value' => 85.0], 'revenue', 'array');
    }

    /* [what the institute gets, what the teacher gets, the id of the teacher] */
    public static function of(Enrollment $enrollment, float $paid, bool $isTest): array
    {
        $teacher = $enrollment->course?->instructor;
        if ($isTest || $teacher?->role !== 'instructor') {
            return [$paid, 0.0, null];
        }
        $share = app(RevenueShareService::class)->calculate($paid);

        return [$share['platform_commission'], $share['instructor_earning'], $teacher->id];
    }

    public static function pay(?int $teacher, float $share): void
    {
        if ($teacher && $share != 0.0) {
            User::whereKey($teacher)->increment('balance', $share);
        }
    }

    /* A payment was refunded, or counts again */
    public static function changed(Payment $payment): void
    {
        $was = $payment->getOriginal('status') === Payment::STATUS_COMPLETED;
        $is = $payment->status === Payment::STATUS_COMPLETED;
        if ($was === $is) {
            return;
        }
        $teacher = DB::table('site_order_payments')->where('payment_id', $payment->id)->value('teacher_id');
        self::pay($teacher, $is ? (float) $payment->instructor_earning : -(float) $payment->instructor_earning);
    }
}
