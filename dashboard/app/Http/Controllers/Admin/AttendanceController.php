<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateAttendanceSettingsRequest;
use App\Http\Requests\UpdateStudentAttendanceRequest;
use App\Models\Course;
use App\Models\LiveClass;
use App\Models\LiveClassAttendance;
use App\Models\User;
use App\Services\AttendanceService;
use Devrabiul\ToastMagic\Facades\ToastMagic;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * Admin AttendanceController
 *
 * Manages platform-wide live class attendance history, KPI analytics,
 * session attendance sheets, and attendance settings.
 *
 * @package App\Http\Controllers\Admin
 */
class AttendanceController extends Controller
{
    public function __construct(
        protected AttendanceService $attendanceService
    ) {}

    /**
     * Display Attendance History list with KPI counters and filters.
     */
    public function index(Request $request): View
    {
        $this->authorize('attendance.view');

        $filters = [
            'start_date'    => $request->input('start_date'),
            'end_date'      => $request->input('end_date'),
            'course_id'     => $request->input('course_id'),
            'instructor_id' => $request->input('instructor_id'),
            'source'        => $request->input('source', 'all'),
            'status_filter' => $request->input('status_filter', 'all'),
        ];

        $statistics = $this->attendanceService->getStatistics($filters);
        $sessions   = $this->attendanceService->getHistoryQuery($filters)->paginate(15)->withQueryString();

        $courses     = Course::orderBy('title')->get(['id', 'title']);
        $instructors = User::role('instructor')->orderBy('name')->get(['id', 'name']);

        return view('admin.attendance.index', compact(
            'statistics',
            'sessions',
            'courses',
            'instructors',
            'filters'
        ));
    }

    /**
     * Display Attendance Settings form.
     */
    public function settings(): View
    {
        $this->authorize('attendance.settings');

        $settings = $this->attendanceService->getSettings();

        return view('admin.attendance.settings', compact('settings'));
    }

    /**
     * Save Attendance Settings.
     */
    public function updateSettings(UpdateAttendanceSettingsRequest $request): RedirectResponse
    {
        $this->authorize('attendance.settings');

        $this->attendanceService->updateSettings([
            'attendance_enabled'             => $request->boolean('attendance_enabled'),
            'attendance_allowed_time'        => $request->integer('attendance_allowed_time'),
            'attendance_delay_time'          => $request->integer('attendance_delay_time'),
            'attendance_instructor_can_edit' => $request->boolean('attendance_instructor_can_edit'),
        ]);

        ToastMagic::success('Attendance settings updated successfully.');
        return redirect()->route('admin.attendance.settings');
    }

    /**
     * Display Session Attendance Sheet for a specific Live Class.
     */
    public function show(int $liveClassId): View
    {
        $this->authorize('attendance.view');

        $liveClass = LiveClass::with(['course', 'instructor'])->findOrFail($liveClassId);
        $attendances = $this->attendanceService->getSessionAttendanceSheet($liveClass, 15);

        return view('admin.attendance.show', compact('liveClass', 'attendances'));
    }

    /**
     * Export attendance sheet for this specific live class session to CSV.
     */
    public function exportSession(int $liveClassId): StreamedResponse
    {
        $this->authorize('attendance.manage');

        $liveClass = LiveClass::findOrFail($liveClassId);

        return $this->attendanceService->exportSessionCsv($liveClass);
    }

    /**
     * Update a student's attendance record status manually.
     */
    public function updateStatus(UpdateStudentAttendanceRequest $request, int $liveClassId, int $userId): RedirectResponse
    {
        $this->authorize('attendance.manage');

        $liveClass = LiveClass::findOrFail($liveClassId);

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
            $request->user(),
            $request->input('notes')
        );

        ToastMagic::success('Student attendance status updated successfully.');
        return back();
    }

    /**
     * Export attendance history as CSV/Excel.
     */
    public function export(Request $request): StreamedResponse
    {
        $this->authorize('attendance.manage');

        $filters = [
            'start_date'    => $request->input('start_date'),
            'end_date'      => $request->input('end_date'),
            'course_id'     => $request->input('course_id'),
            'instructor_id' => $request->input('instructor_id'),
            'source'        => $request->input('source', 'all'),
            'status_filter' => $request->input('status_filter', 'all'),
        ];

        return $this->attendanceService->exportCsv($filters);
    }
}

