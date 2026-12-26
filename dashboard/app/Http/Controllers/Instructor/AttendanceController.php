<?php

namespace App\Http\Controllers\Instructor;

use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateStudentAttendanceRequest;
use App\Models\Course;
use App\Models\LiveClass;
use App\Models\LiveClassAttendance;
use App\Services\AttendanceService;
use Devrabiul\ToastMagic\Facades\ToastMagic;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * Instructor AttendanceController
 *
 * Provides instructors with live class attendance records, session attendance sheets,
 * manual status overrides (if enabled by admin), and CSV exports.
 *
 * @package App\Http\Controllers\Instructor
 */
class AttendanceController extends Controller
{
    public function __construct(
        protected AttendanceService $attendanceService
    ) {}

    /**
     * Display Attendance History for the authenticated instructor.
     */
    public function index(Request $request): View
    {
        $instructor = $request->user();

        $filters = [
            'start_date'    => $request->input('start_date'),
            'end_date'      => $request->input('end_date'),
            'course_id'     => $request->input('course_id'),
            'source'        => $request->input('source', 'all'),
            'status_filter' => $request->input('status_filter', 'all'),
        ];

        $statistics = $this->attendanceService->getStatistics($filters, $instructor);
        $sessions   = $this->attendanceService->getHistoryQuery($filters, $instructor)->paginate(15)->withQueryString();
        $courses    = Course::where('instructor_id', $instructor->id)->orderBy('title')->get(['id', 'title']);

        return view('instructor.attendance.index', compact(
            'statistics',
            'sessions',
            'courses',
            'filters'
        ));
    }

    /**
     * Display Session Attendance Sheet for a specific Live Class owned by this instructor.
     */
    public function show(Request $request, int $liveClassId): View
    {
        $instructor = $request->user();
        $liveClass  = LiveClass::where('instructor_id', $instructor->id)
            ->with(['course', 'instructor'])
            ->findOrFail($liveClassId);

        $attendances = $this->attendanceService->getSessionAttendanceSheet($liveClass, 15);
        $settings    = $this->attendanceService->getSettings();

        return view('instructor.attendance.show', compact('liveClass', 'attendances', 'settings'));
    }

    /**
     * Export attendance sheet for this specific live class session to CSV.
     */
    public function exportSession(Request $request, int $liveClassId): StreamedResponse
    {
        $instructor = $request->user();
        $liveClass  = LiveClass::where('instructor_id', $instructor->id)->findOrFail($liveClassId);

        return $this->attendanceService->exportSessionCsv($liveClass);
    }

    /**
     * Update student attendance status if allowed by platform settings.
     */
    public function updateStatus(UpdateStudentAttendanceRequest $request, int $liveClassId, int $userId): RedirectResponse
    {
        $instructor = $request->user();
        $settings   = $this->attendanceService->getSettings();

        if (empty($settings['attendance_instructor_can_edit'])) {
            ToastMagic::error('Attendance modification by instructors has been disabled by the administrator.');
            return back();
        }

        $liveClass = LiveClass::where('instructor_id', $instructor->id)->findOrFail($liveClassId);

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
            $instructor,
            $request->input('notes')
        );

        ToastMagic::success('Student attendance updated successfully.');
        return back();
    }

    /**
     * Export instructor's attendance history to CSV.
     */
    public function export(Request $request): StreamedResponse
    {
        $instructor = $request->user();

        $filters = [
            'start_date'    => $request->input('start_date'),
            'end_date'      => $request->input('end_date'),
            'course_id'     => $request->input('course_id'),
            'source'        => $request->input('source', 'all'),
            'status_filter' => $request->input('status_filter', 'all'),
        ];

        return $this->attendanceService->exportCsv($filters, $instructor);
    }
}

