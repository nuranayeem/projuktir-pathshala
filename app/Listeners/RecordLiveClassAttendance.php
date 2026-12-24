<?php

namespace App\Listeners;

use App\Events\StudentJoinedLiveClass;
use App\Services\AttendanceService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Log;
use Throwable;

class RecordLiveClassAttendance
{
    public function __construct(
        protected AttendanceService $attendanceService
    ) {}

    public function handle(StudentJoinedLiveClass $event): void
    {
        try {
            $this->attendanceService->recordJoin(
                $event->liveClass,
                $event->student,
                $event->source
            );
        } catch (Throwable $e) {
            Log::error('Failed to record live class attendance from event: ' . $e->getMessage(), [
                'live_class_id' => $event->liveClass->id,
                'user_id'       => $event->student->id,
                'source'        => $event->source,
            ]);
        }
    }
}

