<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * LiveClass Model
 *
 * Represents a scheduled live session linked to a course and optionally a lesson.
 *
 * @package App\Models
 */
class LiveClass extends Model
{
    public const STATUS_SCHEDULED = 'scheduled';
    public const STATUS_LIVE      = 'live';
    public const STATUS_ENDED     = 'ended';
    public const STATUS_CANCELLED = 'cancelled';

    public const PROVIDER_CUSTOM      = 'custom';
    public const PROVIDER_ZOOM        = 'zoom';
    public const PROVIDER_GOOGLE_MEET = 'google_meet';

    protected $fillable = [
        'course_id',
        'lesson_id',
        'instructor_id',
        'meeting_provider',
        'title',
        'description',
        'join_url',
        'meeting_id',
        'meeting_password',
        'start_url',
        'scheduled_at',
        'duration_minutes',
        'status',
        'recording_url',
        'recording_video_path',
        'meeting_meta',
    ];

    protected $casts = [
        'scheduled_at'     => 'datetime',
        'duration_minutes' => 'integer',
        'is_live'          => 'boolean',
        'meeting_meta'     => 'array',
    ];

    protected $appends = [
        'minutes_until',
        'is_upcoming',
        'is_currently_live',
        'recording_video_url',
        'provider_label',
        'host_url',
    ];

    // ─── Provider Helpers ─────────────────────────────────────────────────────

    public function isZoom(): bool
    {
        return $this->meeting_provider === self::PROVIDER_ZOOM;
    }

    public function isGoogleMeet(): bool
    {
        return $this->meeting_provider === self::PROVIDER_GOOGLE_MEET;
    }

    public function isCustom(): bool
    {
        return empty($this->meeting_provider) || $this->meeting_provider === self::PROVIDER_CUSTOM;
    }

    public function getProviderLabelAttribute(): string
    {
        return match ($this->meeting_provider) {
            self::PROVIDER_ZOOM        => 'Zoom Meeting',
            self::PROVIDER_GOOGLE_MEET => 'Google Meet',
            default                    => 'Custom Link',
        };
    }

    /**
     * Clean Google Meet join URL (ensures direct meet.google.com link).
     */
    public function getJoinUrlAttribute(?string $value): ?string
    {
        if ($this->isGoogleMeet() && !empty($value) && str_contains($value, 'calendar.google.com')) {
            $meetId = $this->attributes['meeting_id'] ?? null;
            if (!empty($meetId) && !str_contains($meetId, '@') && strlen($meetId) <= 15) {
                return "https://meet.google.com/{$meetId}";
            }
            return 'https://meet.google.com/new';
        }
        return $value;
    }

    /**
     * URL used by the host/instructor to launch the meeting (falls back to join_url).
     */
    public function getHostUrlAttribute(): string
    {
        $url = $this->start_url ?: $this->join_url;
        if ($this->isGoogleMeet() && (!empty($url) && str_contains($url, 'calendar.google.com'))) {
            $meetId = $this->attributes['meeting_id'] ?? null;
            if (!empty($meetId) && !str_contains($meetId, '@') && strlen($meetId) <= 15) {
                return "https://meet.google.com/{$meetId}";
            }
            return 'https://meet.google.com/new';
        }
        return $url ?: '';
    }

    /**
     * Clean meeting ID display.
     */
    public function getMeetingIdAttribute(?string $value): ?string
    {
        if ($this->isGoogleMeet() && !empty($value) && str_contains($value, '@')) {
            return null; // Don't show messy internal Google calendar event hash
        }
        return $value;
    }

    // ─── Relations ───────────────────────────────────────────────────────────

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    public function lesson(): BelongsTo
    {
        return $this->belongsTo(Lesson::class);
    }

    public function instructor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'instructor_id');
    }

    // ─── Accessors ───────────────────────────────────────────────────────────

    /**
     * Minutes remaining until the live class starts (negative if already past).
     */
    public function getMinutesUntilAttribute(): int
    {
        return (int) now()->diffInMinutes($this->scheduled_at, false);
    }

    /**
     * True when the class is scheduled and starts within the next 24 hours.
     */
    public function getIsUpcomingAttribute(): bool
    {
        return $this->status === self::STATUS_SCHEDULED
            && $this->scheduled_at->isFuture();
    }

    /**
     * True when the session is currently marked live.
     */
    public function getIsCurrentlyLiveAttribute(): bool
    {
        return $this->status === self::STATUS_LIVE;
    }

    /**
     * Streaming URL for uploaded recording.
     */
    public function getRecordingVideoUrlAttribute(): ?string
    {
        if (!$this->recording_video_path) {
            return null;
        }

        $path = ltrim($this->recording_video_path, '/');
        return url('/api/video/stream?path=' . urlencode($path));
    }

    // ─── Scopes ──────────────────────────────────────────────────────────────

    public function scopeUpcoming($query)
    {
        return $query->where('status', self::STATUS_SCHEDULED)
                     ->where('scheduled_at', '>', now());
    }

    public function scopeLive($query)
    {
        return $query->where('status', self::STATUS_LIVE);
    }

    public function scopeForCourse($query, int $courseId)
    {
        return $query->where('course_id', $courseId);
    }

    // ─── Attendance Relationship & Helpers ─────────────────────────────────────

    public function attendances(): HasMany
    {
        return $this->hasMany(LiveClassAttendance::class, 'live_class_id');
    }

    public function getPresentAttendeesCountAttribute(): int
    {
        return $this->attendances()->where('status', LiveClassAttendance::STATUS_PRESENT)->count();
    }

    public function getLateAttendeesCountAttribute(): int
    {
        return $this->attendances()->where('status', LiveClassAttendance::STATUS_LATE)->count();
    }

    public function getAbsentAttendeesCountAttribute(): int
    {
        return $this->attendances()->where('status', LiveClassAttendance::STATUS_ABSENT)->count();
    }
}
