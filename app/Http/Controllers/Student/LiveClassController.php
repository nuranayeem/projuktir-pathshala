<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Events\StudentJoinedLiveClass;
use App\Models\Enrollment;
use App\Models\LiveClass;
use App\Models\User;
use App\Services\AttendanceService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;

/**
 * Student Live Class Controller
 *
 * Lists live classes from courses the student is enrolled in,
 * and acts as the Join Gateway to record attendance before redirecting to the meeting.
 *
 * @package App\Http\Controllers\Student
 */
class LiveClassController extends Controller
{
    public function __construct(
        protected AttendanceService $attendanceService
    ) {}

    /**
     * Display all live classes for the student's enrolled courses.
     */
    public function index()
    {
        $user = $this->currentUser();

        $enrolledCourseIds = Enrollment::where('user_id', $user->id)
            ->whereIn('status', ['approved', 'completed'])
            ->pluck('course_id');

        $liveClasses = LiveClass::whereIn('course_id', $enrolledCourseIds)
            ->with(['course', 'instructor', 'lesson', 'attendances' => fn($q) => $q->where('user_id', $user->id)])
            ->orderByRaw("FIELD(status, 'live', 'scheduled', 'ended', 'cancelled')")
            ->orderBy('scheduled_at', 'desc')
            ->paginate(15);

        return view('student.live-classes.index', compact('user', 'liveClasses'));
    }

    /**
     * Gateway Join Action: Logs student attendance then redirects to Google Meet / Zoom meeting URL.
     */
    public function join(int $id): RedirectResponse
    {
        $user = $this->currentUser();

        $liveClass = LiveClass::findOrFail($id);

        // Verify active enrollment or course access
        $isEnrolled = Enrollment::where('user_id', $user->id)
            ->where('course_id', $liveClass->course_id)
            ->whereIn('status', ['approved', 'completed'])
            ->exists();

        if (!$isEnrolled && !$user->hasRole(['admin', 'super-admin']) && $user->id !== $liveClass->instructor_id) {
            abort(403, 'You must be enrolled in this course to join this live class.');
        }

        // Record attendance and fire event
        event(new StudentJoinedLiveClass($liveClass, $user, 'web'));

        if (empty($liveClass->join_url)) {
            abort(404, 'Meeting link is not available.');
        }

        return redirect()->away($liveClass->join_url);
    }

    private function currentUser(): User
    {
        /** @var User $user */
        $user = Auth::user();

        return $user;
    }
}
