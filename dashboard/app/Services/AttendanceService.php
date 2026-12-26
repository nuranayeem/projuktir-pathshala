<?php

namespace App\Services;

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\LiveClass;
use App\Models\LiveClassAttendance;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * AttendanceService
 *
 * Handles attendance calculations, settings, session history, reporting,
 * and manual instructor/admin overrides for Live Classes.
 *
 * @package App\Services
 */
class AttendanceService
{
    public function __construct(
        protected SettingsRepository $settings
    ) {}

    // ─── Settings ─────────────────────────────────────────────────────────────

    /**
     * Retrieve global attendance configurations.
     */
    public function getSettings(): array
    {
        return [
            'attendance_enabled'             => (bool) $this->settings->get('attendance_enabled', true),
            'attendance_allowed_time'        => (int) $this->settings->get('attendance_allowed_time', 10),
            'attendance_delay_time'          => (int) $this->settings->get('attendance_delay_time', 20),
            'attendance_instructor_can_edit' => (bool) $this->settings->get('attendance_instructor_can_edit', true),
        ];
    }

    /**
     * Update global attendance configurations.
     */
    public function updateSettings(array $data): void
    {
        $enabled = isset($data['attendance_enabled']) ? (bool) $data['attendance_enabled'] : false;
        $allowedTime = max(1, (int) ($data['attendance_allowed_time'] ?? 10));
        $delayTime = max(1, (int) ($data['attendance_delay_time'] ?? 20));
        $instructorCanEdit = isset($data['attendance_instructor_can_edit']) ? (bool) $data['attendance_instructor_can_edit'] : false;

        $this->settings->set('attendance_enabled', $enabled, 'attendance', 'boolean');
        $this->settings->set('attendance_allowed_time', $allowedTime, 'attendance', 'integer');
        $this->settings->set('attendance_delay_time', $delayTime, 'attendance', 'integer');
        $this->settings->set('attendance_instructor_can_edit', $instructorCanEdit, 'attendance', 'boolean');
    }

    // ─── Gateway Join Logging ─────────────────────────────────────────────────

    /**
     * Record student attendance upon clicking "Join Live Class".
     *
     * @param LiveClass $liveClass
     * @param User $student
     * @param string $source 'web' or 'app'
     * @return LiveClassAttendance
     */
    public function recordJoin(LiveClass $liveClass, User $student, string $source = 'web'): LiveClassAttendance
    {
        $settings = $this->getSettings();
        $now = Carbon::now();

        // Calculate reference start time: use meeting_meta['started_at'] if available, else scheduled_at
        $startedAt = null;
        if (!empty($liveClass->meeting_meta['started_at'])) {
            try {
                $startedAt = Carbon::parse($liveClass->meeting_meta['started_at']);
            } catch (\Throwable $e) {}
        }
        $referenceTime = $startedAt ?: $liveClass->scheduled_at;

        // Calculate minutes elapsed since reference time
        $minutesDiff = 0;
        if ($referenceTime) {
            $minutesDiff = (int) $referenceTime->diffInMinutes($now, false);
        }

        // Determine attendance status
        $allowedMinutes = $settings['attendance_allowed_time'];
        $delayMinutes   = $settings['attendance_delay_time'];

        if ($minutesDiff <= $allowedMinutes) {
            $status = LiveClassAttendance::STATUS_PRESENT;
        } elseif ($minutesDiff <= $delayMinutes) {
            $status = LiveClassAttendance::STATUS_LATE;
        } else {
            // Joined after the allowed delay limit
            $status = LiveClassAttendance::STATUS_LATE;
        }

        // Find or create the student's attendance record for this session
        $attendance = LiveClassAttendance::firstOrNew([
            'live_class_id' => $liveClass->id,
            'user_id'       => $student->id,
        ]);

        // If manually adjusted by admin or instructor previously, do not overwrite status
        if ($attendance->exists && $attendance->is_manually_adjusted) {
            if (!$attendance->joined_at) {
                $attendance->joined_at = $now;
                $attendance->delay_minutes = max(0, $minutesDiff);
                $attendance->source = $source;
                $attendance->save();
            }
            return $attendance;
        }

        // If already marked present, do not downgrade on refresh/re-join
        if ($attendance->exists && $attendance->status === LiveClassAttendance::STATUS_PRESENT) {
            return $attendance;
        }

        $attendance->course_id     = $liveClass->course_id;
        $attendance->instructor_id = $liveClass->instructor_id;
        $attendance->status        = $status;
        $attendance->joined_at     = $attendance->joined_at ?: $now;
        $attendance->delay_minutes = max(0, $minutesDiff);
        $attendance->source        = $source;
        $attendance->save();

        return $attendance;
    }

    // ─── Querying & Statistics ────────────────────────────────────────────────

    /**
     * Build attendance history query for live class sessions.
     */
    public function getHistoryQuery(array $filters = [], ?User $instructor = null): Builder
    {
        $query = LiveClass::with(['course', 'instructor', 'attendances'])
            ->withCount([
                'attendances as present_count' => fn($q) => $q->where('status', LiveClassAttendance::STATUS_PRESENT),
                'attendances as late_count'    => fn($q) => $q->where('status', LiveClassAttendance::STATUS_LATE),
                'attendances as absent_count'  => fn($q) => $q->where('status', LiveClassAttendance::STATUS_ABSENT),
            ]);

        if ($instructor) {
            $query->where('instructor_id', $instructor->id);
        } elseif (!empty($filters['instructor_id'])) {
            $query->where('instructor_id', $filters['instructor_id']);
        }

        if (!empty($filters['course_id'])) {
            $query->where('course_id', $filters['course_id']);
        }

        if (!empty($filters['start_date'])) {
            try {
                $start = Carbon::parse($filters['start_date'])->startOfDay();
                $query->where('scheduled_at', '>=', $start);
            } catch (\Throwable $e) {}
        }

        if (!empty($filters['end_date'])) {
            try {
                $end = Carbon::parse($filters['end_date'])->endOfDay();
                $query->where('scheduled_at', '<=', $end);
            } catch (\Throwable $e) {}
        }

        if (!empty($filters['source']) && $filters['source'] !== 'all') {
            $query->where('meeting_provider', $filters['source']);
        }

        if (!empty($filters['status_filter']) && $filters['status_filter'] !== 'all') {
            $status = $filters['status_filter'];
            $query->whereHas('attendances', fn($q) => $q->where('status', $status));
        }

        return $query->orderBy('scheduled_at', 'desc');
    }

    /**
     * Get aggregate KPI statistics across sessions.
     */
    public function getStatistics(array $filters = [], ?User $instructor = null): array
    {
        $sessions = $this->getHistoryQuery($filters, $instructor)->get();

        $totalEnrolledAll = 0;
        $presentCount     = 0;
        $lateCount        = 0;
        $absentCount      = 0;

        foreach ($sessions as $session) {
            $enrolled = Enrollment::where('course_id', $session->course_id)
                ->whereIn('status', [Enrollment::STATUS_APPROVED, Enrollment::STATUS_COMPLETED])
                ->count();

            $p = $session->present_count;
            $l = $session->late_count;
            $a = max($session->absent_count, max(0, $enrolled - $p - $l));

            $totalEnrolledAll += $enrolled;
            $presentCount     += $p;
            $lateCount        += $l;
            $absentCount      += $a;
        }

        return [
            'total_attendance' => $totalEnrolledAll,
            'present_count'    => $presentCount,
            'late_count'       => $lateCount,
            'absent_count'     => $absentCount,
        ];
    }

    // ─── Session Attendance Sheet ─────────────────────────────────────────────

    /**
     * Get attendance sheet for a single live class, ensuring all enrolled students are represented.
     */
    public function getSessionAttendanceSheet(LiveClass $liveClass, ?int $perPage = null): Collection|LengthAwarePaginator
    {
        // 1. Get all actively enrolled students in this course
        $enrolledStudents = User::whereHas('enrollments', function ($q) use ($liveClass) {
            $q->where('course_id', $liveClass->course_id)
              ->whereIn('status', [Enrollment::STATUS_APPROVED, Enrollment::STATUS_COMPLETED]);
        })->get(['id', 'name', 'email', 'profile_photo', 'created_at']);

        // 2. Fetch existing attendance records
        $existingRecords = LiveClassAttendance::where('live_class_id', $liveClass->id)
            ->with(['student', 'adjustedBy'])
            ->get()
            ->keyBy('user_id');

        // 3. Assemble complete attendee sheet and ensure persistent records exist
        $sheet = $enrolledStudents->map(function ($student) use ($existingRecords, $liveClass) {
            if ($existingRecords->has($student->id)) {
                return $existingRecords->get($student->id);
            }

            // Persist initial record for enrolled student as absent
            $record = LiveClassAttendance::firstOrCreate(
                [
                    'live_class_id' => $liveClass->id,
                    'user_id'       => $student->id,
                ],
                [
                    'course_id'            => $liveClass->course_id,
                    'instructor_id'        => $liveClass->instructor_id,
                    'status'               => LiveClassAttendance::STATUS_ABSENT,
                    'joined_at'            => null,
                    'source'               => 'web',
                    'is_manually_adjusted' => false,
                ]
            );
            $record->setRelation('student', $student);
            return $record;
        });

        if ($perPage) {
            $page = Paginator::resolveCurrentPage() ?: 1;
            $items = $sheet->forPage($page, $perPage)->values();
            return new LengthAwarePaginator($items, $sheet->count(), $perPage, $page, [
                'path'  => Paginator::resolveCurrentPath(),
                'query' => request()->query(),
            ]);
        }

        return $sheet;
    }

    /**
     * Export attendance sheet for a single live class session to CSV.
     */
    public function exportSessionCsv(LiveClass $liveClass): StreamedResponse
    {
        $attendees = $this->getSessionAttendanceSheet($liveClass); // unpaginated

        $filename = 'attendance_' . Str::slug($liveClass->title ?: 'session') . '_' . date('Y_m_d_His') . '.csv';

        $headers = [
            'Content-Type'        => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
            'Pragma'              => 'no-cache',
            'Cache-Control'       => 'must-revalidate, post-check=0, pre-check=0',
            'Expires'             => '0',
        ];

        return response()->stream(function () use ($liveClass, $attendees) {
            $handle = fopen('php://output', 'w');
            fprintf($handle, chr(0xEF).chr(0xBB).chr(0xBF));

            fputcsv($handle, [
                'Student Name',
                'Student Email',
                'Course',
                'Session Title',
                'Scheduled Time',
                'Join Time',
                'Platform / Device',
                'Attendance Status',
                'Minutes Late',
                'Manual Adjustment',
                'Notes',
            ]);

            foreach ($attendees as $record) {
                $student = $record->student;
                $joinedAt = $record->joined_at ? $record->joined_at->format('Y-m-d H:i:s') : 'Not Joined';
                $platform = match($record->source) {
                    'app' => 'Mobile App',
                    'web' => 'Web Browser',
                    default => 'N/A',
                };
                $adjustment = $record->is_manually_adjusted
                    ? ('Adjusted by ' . ($record->adjustedBy?->name ?? 'Staff'))
                    : 'Automated';

                $lateMinutes = $record->status === 'late'
                    ? ($record->minutes_late ? $record->minutes_late . ' mins' : 'Late')
                    : ($record->status === 'present' ? '0 mins (On time)' : 'N/A');

                fputcsv($handle, [
                    $student?->name ?? 'Student',
                    $student?->email ?? '',
                    $liveClass->course?->title ?? 'N/A',
                    $liveClass->title,
                    $liveClass->scheduled_at ? $liveClass->scheduled_at->format('Y-m-d H:i:s') : 'N/A',
                    $joinedAt,
                    $platform,
                    ucfirst($record->status),
                    $lateMinutes,
                    $adjustment,
                    $record->notes ?? '',
                ]);
            }

            fclose($handle);
        }, 200, $headers);
    }

    /**
     * Sync absent status for all enrolled students who didn't join after session ends.
     */
    public function syncSessionEnrolledAbsentees(LiveClass $liveClass): void
    {
        $enrolledStudentIds = Enrollment::where('course_id', $liveClass->course_id)
            ->whereIn('status', [Enrollment::STATUS_APPROVED, Enrollment::STATUS_COMPLETED])
            ->pluck('user_id')
            ->toArray();

        foreach ($enrolledStudentIds as $studentId) {
            LiveClassAttendance::firstOrCreate(
                [
                    'live_class_id' => $liveClass->id,
                    'user_id'       => $studentId,
                ],
                [
                    'course_id'            => $liveClass->course_id,
                    'instructor_id'        => $liveClass->instructor_id,
                    'status'               => LiveClassAttendance::STATUS_ABSENT,
                    'joined_at'            => null,
                    'source'               => 'web',
                    'is_manually_adjusted' => false,
                ]
            );
        }
    }

    /**
     * Update attendance status manually by instructor or admin.
     */
    public function updateStudentAttendance(
        LiveClassAttendance $attendance,
        string $status,
        User $adjustedBy,
        ?string $notes = null
    ): LiveClassAttendance {
        $attendance->status               = $status;
        $attendance->is_manually_adjusted = true;
        $attendance->adjusted_by_user_id  = $adjustedBy->id;
        if ($notes !== null) {
            $attendance->notes = $notes;
        }
        $attendance->save();

        return $attendance;
    }

    // ─── Export ───────────────────────────────────────────────────────────────

    /**
     * Export attendance history to CSV.
     */
    public function exportCsv(array $filters = [], ?User $instructor = null): StreamedResponse
    {
        $query = $this->getHistoryQuery($filters, $instructor);
        $sessions = $query->get();

        $headers = [
            'Content-Type'        => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="attendance_history_' . date('Y_m_d_His') . '.csv"',
            'Pragma'              => 'no-cache',
            'Cache-Control'       => 'must-revalidate, post-check=0, pre-check=0',
            'Expires'             => '0',
        ];

        return response()->stream(function () use ($sessions) {
            $handle = fopen('php://output', 'w');
            // Write UTF-8 BOM
            fprintf($handle, chr(0xEF).chr(0xBB).chr(0xBF));

            // Header row
            fputcsv($handle, [
                'Course Title',
                'Session Title',
                'Instructor',
                'Session Date & Time',
                'Provider',
                'Total Enrolled',
                'Present Count',
                'Late Count',
                'Absent Count',
            ]);

            foreach ($sessions as $session) {
                $enrolledCount = Enrollment::where('course_id', $session->course_id)
                    ->whereIn('status', [Enrollment::STATUS_APPROVED, Enrollment::STATUS_COMPLETED])
                    ->count();

                $p = $session->present_count;
                $l = $session->late_count;
                $a = max($session->absent_count, max(0, $enrolledCount - $p - $l));

                fputcsv($handle, [
                    $session->course?->title ?? 'N/A',
                    $session->title,
                    $session->instructor?->name ?? 'N/A',
                    $session->scheduled_at ? $session->scheduled_at->format('Y-m-d H:i:s') : 'N/A',
                    $session->provider_label,
                    $enrolledCount,
                    $p,
                    $l,
                    $a,
                ]);
            }

            fclose($handle);
        }, 200, $headers);
    }
}
