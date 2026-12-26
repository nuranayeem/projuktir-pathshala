<?php

namespace App\Services;

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Lesson;
use App\Models\LiveClass;
use App\Models\User;
use App\Notifications\LiveClassNotification;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Notification;

/**
 * LiveClassService
 *
 * Handles all business logic for scheduling, managing, and notifying about live classes.
 *
 * @package App\Services
 */
class LiveClassService
{
    public function __construct(
        protected SettingsRepository $settings,
        protected FileUploadService $fileUploadService,
        protected ZoomService $zoomService,
        protected GoogleMeetService $googleMeetService,
    ) {}

    /**
     * Get list of allowed meeting providers configured by admin.
     */
    public function getAllowedProviders(): array
    {
        $allowed = $this->settings->get('live_class_allowed_providers', ['custom', 'zoom', 'google_meet']);
        if (!is_array($allowed)) {
            $allowed = ['custom', 'zoom', 'google_meet'];
        }

        $providers = [];
        if (in_array('zoom', $allowed) && $this->zoomService->isEnabled()) {
            $providers['zoom'] = 'Zoom Meeting (Automatic)';
        }
        if (in_array('google_meet', $allowed) && $this->googleMeetService->isEnabled()) {
            $providers['google_meet'] = 'Google Meet (Automatic)';
        }
        if (in_array('custom', $allowed)) {
            $providers['custom'] = 'Custom Meeting Link (Manual)';
        }

        // Always ensure at least custom is available if nothing else is configured
        if (empty($providers)) {
            $providers['custom'] = 'Custom Meeting Link (Manual)';
        }

        return $providers;
    }

    /**
     * Get default provider selected in admin settings.
     */
    public function getDefaultProvider(): string
    {
        $default = $this->settings->get('live_class_default_provider', 'custom');
        $allowed = $this->getAllowedProviders();

        return array_key_exists($default, $allowed) ? $default : array_key_first($allowed);
    }

    /**
     * Schedule a new live class with multi-provider integration.
     */
    public function schedule(array $data, User $instructor): LiveClass
    {
        $provider = $data['meeting_provider'] ?? LiveClass::PROVIDER_CUSTOM;
        $joinUrl = $data['join_url'] ?? '';
        $startUrl = null;
        $meetingId = null;
        $meetingPassword = null;
        $meetingMeta = null;

        if ($provider === LiveClass::PROVIDER_ZOOM) {
            if (!$this->zoomService->isEnabled()) {
                throw new \RuntimeException('Zoom integration is not enabled or credentials are missing. Please configure Zoom in Admin Settings.');
            }
            $zoomResult = $this->zoomService->createMeeting($data, $instructor->email);
            $joinUrl = $zoomResult['join_url'];
            $startUrl = $zoomResult['start_url'] ?? $zoomResult['join_url'];
            $meetingId = $zoomResult['id'] ?? null;
            $meetingPassword = $zoomResult['meeting_password'] ?? null;
            $meetingMeta = $zoomResult['raw'] ?? null;
        } elseif ($provider === LiveClass::PROVIDER_GOOGLE_MEET) {
            if (!$this->googleMeetService->isEnabled()) {
                throw new \RuntimeException('Google Meet integration is not enabled or credentials are missing. Please configure Google Meet in Admin Settings.');
            }
            $meetResult = $this->googleMeetService->createMeeting($data, $instructor->email);
            $joinUrl = $meetResult['join_url'];
            $startUrl = $meetResult['start_url'] ?? $meetResult['join_url'];
            $meetingId = $meetResult['id'] ?? null;
            $meetingMeta = $meetResult['raw'] ?? null;
        }

        if (empty($joinUrl)) {
            throw new \InvalidArgumentException('Meeting URL could not be generated. Please enter a valid meeting URL or check provider configuration.');
        }

        $liveClass = LiveClass::create([
            'course_id'        => $data['course_id'],
            'lesson_id'        => $data['lesson_id'] ?? null,
            'instructor_id'    => $instructor->id,
            'meeting_provider' => $provider,
            'title'            => $data['title'],
            'description'      => $data['description'] ?? null,
            'join_url'         => $joinUrl,
            'start_url'        => $startUrl,
            'meeting_id'       => $meetingId,
            'meeting_password' => $meetingPassword,
            'scheduled_at'     => $data['scheduled_at'],
            'duration_minutes' => $data['duration_minutes'] ?? 60,
            'status'           => LiveClass::STATUS_SCHEDULED,
            'meeting_meta'     => $meetingMeta,
        ]);

        // If linked to a lesson, mark lesson as live
        if (!empty($data['lesson_id'])) {
            Lesson::where('id', $data['lesson_id'])->update([
                'is_live'       => true,
                'live_class_id' => $liveClass->id,
            ]);
        }

        // Notify enrolled students
        $this->notifyEnrolledStudents($liveClass, 'scheduled');

        return $liveClass;
    }

    /**
     * Update an existing live class.
     */
    public function update(LiveClass $liveClass, array $data): LiveClass
    {
        // If it's a provider meeting, sync time/title changes
        if ($liveClass->isZoom() && $liveClass->meeting_id) {
            $this->zoomService->updateMeeting($liveClass->meeting_id, $data);
        } elseif ($liveClass->isGoogleMeet() && $liveClass->meeting_id) {
            $this->googleMeetService->updateMeeting($liveClass->meeting_id, $data);
        }

        $liveClass->update(array_filter([
            'course_id'        => $data['course_id'] ?? null,
            'lesson_id'        => array_key_exists('lesson_id', $data) ? $data['lesson_id'] : null,
            'title'            => $data['title'] ?? null,
            'description'      => array_key_exists('description', $data) ? $data['description'] : null,
            'join_url'         => (!empty($data['join_url']) && $liveClass->isCustom()) ? $data['join_url'] : null,
            'scheduled_at'     => $data['scheduled_at'] ?? null,
            'duration_minutes' => $data['duration_minutes'] ?? null,
        ]));

        return $liveClass->fresh();
    }

    /**
     * Cancel a scheduled live class.
     */
    public function cancel(LiveClass $liveClass): void
    {
        if ($liveClass->isZoom() && $liveClass->meeting_id) {
            $this->zoomService->deleteMeeting($liveClass->meeting_id);
        } elseif ($liveClass->isGoogleMeet() && $liveClass->meeting_id) {
            $this->googleMeetService->deleteMeeting($liveClass->meeting_id);
        }

        $liveClass->update(['status' => LiveClass::STATUS_CANCELLED]);
        $this->notifyEnrolledStudents($liveClass, 'cancelled');
    }

    /**
     * Mark session as live and notify enrolled students.
     */
    public function startSession(LiveClass $liveClass): void
    {
        $meta = $liveClass->meeting_meta ?? [];
        $meta['started_at'] = now()->toIso8601String();

        $liveClass->update([
            'status'       => LiveClass::STATUS_LIVE,
            'meeting_meta' => $meta,
        ]);
        $this->notifyEnrolledStudents($liveClass, 'starting_now');
    }

    /**
     * End session, optionally attach a recording.
     */
    public function endSession(
        LiveClass $liveClass,
        ?string $recordingUrl = null,
        ?UploadedFile $recordingFile = null
    ): void {
        $recordingPath = null;

        if ($recordingFile) {
            $recordingPath = $this->fileUploadService->uploadLessonVideo($recordingFile);
        }

        $liveClass->update([
            'status'               => LiveClass::STATUS_ENDED,
            'recording_url'        => $recordingUrl,
            'recording_video_path' => $recordingPath,
        ]);

        // Automatically sync absent attendance for enrolled students who did not attend
        try {
            app(AttendanceService::class)->syncSessionEnrolledAbsentees($liveClass);
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::warning('Could not sync session absentees: ' . $e->getMessage());
        }

        // If linked to a lesson, update lesson to carry the recording
        if ($liveClass->lesson_id) {
            $lesson = Lesson::find($liveClass->lesson_id);
            if ($lesson) {
                if ($recordingPath) {
                    $lesson->update([
                        'video_type' => 'upload',
                        'video_path' => $recordingPath,
                        'video_url'  => null,
                    ]);
                } elseif ($recordingUrl) {
                    $lesson->update([
                        'video_type' => 'url',
                        'video_url'  => $recordingUrl,
                        'video_path' => null,
                    ]);
                }
            }
        }
    }


    /**
     * Send reminder notifications to enrolled students (called by scheduler).
     */
    public function sendReminder(LiveClass $liveClass): void
    {
        $this->notifyEnrolledStudents($liveClass, 'reminder');
    }

    /**
     * Find all live classes that need reminders sent right now.
     */
    public function getDueForReminder(): \Illuminate\Database\Eloquent\Collection
    {
        $minutesBefore = (int) ($this->settings->get('live_class_reminder_minutes', 30));

        $windowStart = now()->addMinutes($minutesBefore - 2);
        $windowEnd   = now()->addMinutes($minutesBefore + 2);

        return LiveClass::where('status', LiveClass::STATUS_SCHEDULED)
            ->whereBetween('scheduled_at', [$windowStart, $windowEnd])
            ->whereDoesntHave('remindersAlreadySent') // uses meta check below
            ->with(['course', 'instructor'])
            ->get();
    }

    /**
     * Notify all enrolled (approved/completed) students of a course.
     */
    public function notifyEnrolledStudents(LiveClass $liveClass, string $notificationType): void
    {
        $liveClass->loadMissing(['course', 'instructor']);

        $students = User::whereHas('enrollments', function ($q) use ($liveClass) {
            $q->where('course_id', $liveClass->course_id)
              ->whereIn('status', ['approved', 'completed']);
        })->get();

        foreach ($students as $student) {
            try {
                $student->notify(new LiveClassNotification($liveClass, $notificationType));
            } catch (\Throwable $e) {
                \Illuminate\Support\Facades\Log::error("Failed to send Live Class notification to student ID {$student->id}: " . $e->getMessage());
            }
        }
    }

    /**
     * Get upcoming live classes for a student (enrolled courses only).
     */
    public function getUpcomingForStudent(User $student): ?\App\Models\LiveClass
    {
        $enrolledCourseIds = Enrollment::where('user_id', $student->id)
            ->whereIn('status', ['approved', 'completed'])
            ->pluck('course_id');

        return LiveClass::whereIn('course_id', $enrolledCourseIds)
            ->where(function ($q) {
                $q->where('status', LiveClass::STATUS_SCHEDULED)
                  ->orWhere('status', LiveClass::STATUS_LIVE);
            })
            ->where('scheduled_at', '>=', now()->subHours(2)) // still show if started up to 2h ago
            ->orderBy('scheduled_at')
            ->with('course')
            ->first();
    }

    /**
     * Get all upcoming live classes for a student.
     */
    public function getAllUpcomingForStudent(User $student): \Illuminate\Database\Eloquent\Collection
    {
        $enrolledCourseIds = Enrollment::where('user_id', $student->id)
            ->whereIn('status', ['approved', 'completed'])
            ->pluck('course_id');

        return LiveClass::whereIn('course_id', $enrolledCourseIds)
            ->where(function ($q) {
                $q->where('status', LiveClass::STATUS_SCHEDULED)
                  ->orWhere('status', LiveClass::STATUS_LIVE);
            })
            ->where('scheduled_at', '>=', now()->subHours(2))
            ->orderBy('scheduled_at')
            ->with('course')
            ->get();
    }
}
