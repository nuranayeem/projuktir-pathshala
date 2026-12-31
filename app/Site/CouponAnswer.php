<?php

namespace App\Site;

use App\Models\Coupon;
use App\Models\Course;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

/* POST /api/site/coupon: the coupon with this code from "Coupons", of the admin or of a teacher. The website counts what
   it takes off, and who has used it: useDashboardCoupon in server/src/utils/prices.js */
class CouponAnswer
{
    public function __invoke(Request $request): JsonResponse
    {
        $form = $request->validate(['code' => 'required|string|max:100']);
        $coupon = Coupon::where('code', $form['code'])->first();

        return response()->json(['coupon' => $coupon ? [
            'type' => $coupon->type,
            'value' => (float) $coupon->value,
            'isOpen' => $this->isOpen($coupon),
            'limit' => $coupon->usage_limit,
            'used' => (int) $coupon->used_count,
            'courseIds' => $this->courses($coupon), // null: all courses
        ] : null]);
    }

    /* The times were typed for the clock in Bangladesh. An end without a time is the whole day */
    private function isOpen(Coupon $coupon): bool
    {
        $now = now(config('website.timezone'))->format('Y-m-d H:i:s');
        $end = $coupon->valid_to?->format('H:i:s') === '00:00:00' ? $coupon->valid_to->endOfDay() : $coupon->valid_to;
        $text = fn (?Carbon $time) => $time?->format('Y-m-d H:i:s');

        return $coupon->status === 'active' && ($text($coupon->valid_from) ?? $now) <= $now && $now <= ($text($end) ?? $now);
    }

    private function courses(Coupon $coupon): ?array
    {
        return match (true) {
            $coupon->course_id !== null => [$coupon->course_id],
            $coupon->instructor_id !== null => Course::where('instructor_id', $coupon->instructor_id)->pluck('id')->all(),
            default => null,
        };
    }
}
