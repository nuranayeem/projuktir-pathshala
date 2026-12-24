<?php

namespace App\Http\Controllers\Api;

use App\Events\StudentJoinedLiveClass;
use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateStudentAttendanceRequest;
use App\Models\Enrollment;
use App\Models\LiveClass;
use App\Models\LiveClassAttendance;
use App\Services\AttendanceService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * LiveClassAttendanceController (API)
 *
 * Serves Flutter mobile apps for joining live classes with attendance logging,
 * and mobile instructor attendance management.
 *
 * @package App\Http\Controllers\Api
 */
class LiveClassAttendanceController extends Controller
{
    public function __construct(
        protected AttendanceService $attendanceService
    ) {}

    /**
     * Student Join API: Records attendance from mobile app and returns the meeting join_url.
     */
    public function join(Request $request, int $id): JsonResponse
    {
        $user = $request->user();
        $liveClass = LiveClass::findOrFail($id);

        $isEnrolled = Enrollment::where('user_id', $user->id)
            ->where('course_id', $liveClass->course_id)
            ->whereIn('status', [Enrollment::STATUS_APPROVED, Enrollment::STATUS_COMPLETED])
            ->exists();

        if (!$isEnrolled && !$user->hasRole(['admin', 'super-admin']) && $user->id !== $liveClass->instructor_id) {
            return response()->json([
                'status'  => false,
                'message' => 'You must be enrolled in this course to join this live class.',
            ], 403);
        }

        // Record attendance with source = 'app'
        $attendance = $this->attendanceService->recordJoin($liveClass, $user, 'app');
        event(new StudentJoinedLiveClass($liveClass, $user, 'app'));

        return response()->json([
            'status'  => true,
            'message' => 'Attendance logged successfully.',
            'data'    => [
                'attendance_id'     => $attendance->id,
                'attendance_status' => $attendance->status,
                'joined_at'         => $attendance->joined_at?->toIso8601String(),
                'join_url'          => $liveClass->join_url,
                'meeting_provider'  => $liveClass->meeting_provider,
            ],
        ]);
    }

    /**
     * Instructor Mobile API: Get session attendance sheet for a live class.
     */
    public function sessionAttendance(Request $request, int $id): JsonResponse
    {
        $user = $request->user();
        $liveClass = LiveClass::where('instructor_id', $user->id)->findOrFail($id);

        $attendees = $this->attendanceService->getSessionAttendanceSheet($liveClass);
        $settings = $this->attendanceService->getSettings();

        $sheet = $attendees->map(function (LiveClassAttendance $record) {
            return [
                'id'                   => $record->id,
                'user_id'              => $record->user_id,
                'student_name'         => $record->student?->name ?? 'Student',
                'student_email'        => $record->student?->email ?? '',
                'student_avatar'       => $record->student?->profile_photo ? asset('storage/' . $record->student->profile_photo) : null,
                'status'               => $record->status,
                'joined_at'            => $record->joined_at?->toIso8601String(),
                'delay_minutes'        => $record->minutes_late,
                'late_formatted'       => $record->late_formatted,
                'source'               => $record->source,
                'is_manually_adjusted' => (bool) $record->is_manually_adjusted,
                'notes'                => $record->notes,
            ];
        });

        $presentCount = $sheet->where('status', LiveClassAttendance::STATUS_PRESENT)->count();
        $lateCount    = $sheet->where('status', LiveClassAttendance::STATUS_LATE)->count();
        $absentCount  = $sheet->where('status', LiveClassAttendance::STATUS_ABSENT)->count();

        return response()->json([
            'status' => true,
            'data'   => [
                'live_class_id'       => $liveClass->id,
                'title'               => $liveClass->title,
                'instructor_can_edit' => $settings['attendance_instructor_can_edit'],
                'stats' => [
                    'total'   => $sheet->count(),
                    'present' => $presentCount,
                    'late'    => $lateCount,
                    'absent'  => $absentCount,
                ],
                'attendees' => $sheet->values(),
            ],
        ]);
    }

    /**
     * Instructor Mobile API: Update attendance status for a student.
     */
    public function updateStatus(UpdateStudentAttendanceRequest $request, int $id, int $userId): JsonResponse
    {
        $user = $request->user();
        $settings = $this->attendanceService->getSettings();

        if (empty($settings['attendance_instructor_can_edit'])) {
            return response()->json([
                'status'  => false,
                'message' => 'Attendance modification by instructors has been disabled by the administrator.',
            ], 403);
        }

        $liveClass = LiveClass::where('instructor_id', $user->id)->findOrFail($id);

        $attendance = LiveClassAttendance::firstOrNew([
            'live_class_id' => $liveClass->id,
            'user_id'       => $userId,
        ], [
            'course_id'     => $liveClass->course_id,
            'instructor_id' => $liveClass->instructor_id,
        ]);

        $this->attendanceService->updateStudentAttendance(
            $attendance,
            $request->input('status'),
            $user,
            $request->input('notes')
        );

        return response()->json([
            'status'  => true,
            'message' => 'Student attendance status updated successfully.',
            'data'    => [
                'user_id' => $userId,
                'status'  => $attendance->status,
            ],
        ]);
    }
}

