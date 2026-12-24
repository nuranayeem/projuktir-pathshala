<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * LiveClassAttendance Model
 *
 * Represents an attendance record for a student in a specific live class session.
 *
 * @package App\Models
 */
class LiveClassAttendance extends Model
{
    public const STATUS_PRESENT = 'present';
    public const STATUS_LATE    = 'late';
    public const STATUS_ABSENT  = 'absent';

    public const SOURCE_WEB = 'web';
    public const SOURCE_APP = 'app';

    protected $fillable = [
        'live_class_id',
        'user_id',
        'course_id',
        'instructor_id',
        'status',
        'joined_at',
        'delay_minutes',
        'source',
        'is_manually_adjusted',
        'adjusted_by_user_id',
        'notes',
    ];

    protected $casts = [
        'joined_at'            => 'datetime',
        'delay_minutes'        => 'integer',
        'is_manually_adjusted' => 'boolean',
    ];

    // ─── Relationships ────────────────────────────────────────────────────────

    public function liveClass(): BelongsTo
    {
        return $this->belongsTo(LiveClass::class, 'live_class_id');
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class, 'course_id');
    }

    public function instructor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'instructor_id');
    }

    public function adjustedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'adjusted_by_user_id');
    }

    // ─── Status Scopes ────────────────────────────────────────────────────────

    public function scopePresent(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_PRESENT);
    }

    public function scopeLate(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_LATE);
    }

    public function scopeAbsent(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_ABSENT);
    }

    // ─── Accessors / Helpers ──────────────────────────────────────────────────

    public function getStatusBadgeClassAttribute(): string
    {
        return match ($this->status) {
            self::STATUS_PRESENT => 'badge-success',
            self::STATUS_LATE    => 'badge-warning',
            default              => 'badge-danger',
        };
    }

    public function getStatusLabelAttribute(): string
    {
        if ($this->status === self::STATUS_LATE && $this->late_formatted) {
            return "Late ({$this->late_formatted})";
        }

        return match ($this->status) {
            self::STATUS_PRESENT => 'Present',
            self::STATUS_LATE    => 'Late',
            default              => 'Absent',
        };
    }

    public function getMinutesLateAttribute(): ?int
    {
        if ($this->delay_minutes !== null && $this->delay_minutes > 0) {
            return (int) $this->delay_minutes;
        }

        if (!$this->joined_at) {
            return null;
        }

        $liveClass = $this->liveClass;
        if (!$liveClass) {
            return null;
        }

        $startedAt = null;
        if (!empty($liveClass->meeting_meta['started_at'])) {
            try {
                $startedAt = Carbon::parse($liveClass->meeting_meta['started_at']);
            } catch (\Throwable $e) {}
        }
        $reference = $startedAt ?: $liveClass->scheduled_at;

        if (!$reference) {
            return null;
        }

        $diff = (int) $reference->diffInMinutes($this->joined_at, false);
        return $diff > 0 ? $diff : 0;
    }

    public function getLateFormattedAttribute(): ?string
    {
        $minutes = $this->minutes_late;
        if ($minutes === null || $minutes <= 0) {
            return null;
        }

        if ($minutes >= 60) {
            $h = floor($minutes / 60);
            $m = $minutes % 60;
            return $m > 0 ? "{$h}h {$m}m late" : "{$h}h late";
        }

        return "{$minutes}m late";
    }
}

