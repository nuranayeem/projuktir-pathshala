<?php

namespace App\Site;

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\User;
use Illuminate\Support\Facades\DB;

/* The courses a student ordered on the website. Open: the student is in the course. Closed: the order does not count
   any more, and the classes are gone. What the student did there is kept, for when the course opens again */
class OrderedCourses
{
    /* $account is the id of the student on the website. null when the account has no user here yet */
    public static function findStudent(string $account): ?User
    {
        $id = DB::table('site_accounts')->where('website_id', $account)->value('user_id');

        return $id ? User::where('role', 'student')->find($id) : null;
    }

    /* Right after the payment. A course that was closed is open again
       $places  [{ courseId, mode, batch }]: what the student chose, for the batch */
    public static function open(User $student, array $courses, array $places = []): void
    {
        self::place($student, $courses, $places);
        foreach (self::add($student, $courses) as $enrollment) {
            if ($enrollment->status !== Enrollment::STATUS_COMPLETED) {
                $enrollment->update(['status' => Enrollment::STATUS_APPROVED]);
            }
        }
    }

    /* Only what is missing: a course that the admin closed under "Enrollments" stays closed */
    public static function add(User $student, array $courses): array
    {
        return Course::whereIn('id', $courses)->pluck('id')->map(fn (int $id) => Enrollment::firstOrCreate(
            ['user_id' => $student->id, 'course_id' => $id],
            ['status' => Enrollment::STATUS_APPROVED, 'enrolled_at' => now()]
        ))->all();
    }

    /* Never what was paid here in the dashboard: that has a payment which did not come from the website */
    public static function close(User $student, array $courses): void
    {
        Enrollment::where('user_id', $student->id)->whereIn('course_id', $courses)
            ->where(fn ($query) => $query->whereNull('payment_id')->orWhereIn('payment_id', OrderPayments::ids()))
            ->get()->each(function (Enrollment $enrollment) {
                $enrollment->update(['status' => Enrollment::STATUS_CANCELLED]);
                DB::table('site_batch_students')->where($enrollment->only(['user_id', 'course_id']))->delete(); // the seat is free
            });
    }

    /* Before the course opens: Batch::enrolled would not know which batch the student chose */
    private static function place(User $student, array $courses, array $places): void
    {
        foreach ($places as $place) {
            if (in_array($place['courseId'], $courses) && isset(Batch::MODES[$place['mode'] ?? ''])) {
                Batch::place($student->id, $place['courseId'], $place['mode'], $place['batch'] ?? null);
            }
        }
    }
}
