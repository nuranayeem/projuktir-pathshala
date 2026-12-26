<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Builder;

class SupportTicket extends Model
{
    protected $fillable = [
        'ticket_number',
        'user_id',
        'assigned_to',
        'role',
        'subject',
        'category',
        'priority',
        'status',
        'course_id',
        'payment_id',
        'withdrawal_id',
        'last_reply_at',
        'last_reply_by',
        'resolved_at',
        'closed_at',
    ];

    protected $casts = [
        'last_reply_at' => 'datetime',
        'resolved_at' => 'datetime',
        'closed_at' => 'datetime',
    ];

    public const STATUS_OPEN = 'open';
    public const STATUS_IN_PROGRESS = 'in_progress';
    public const STATUS_RESOLVED = 'resolved';
    public const STATUS_CLOSED = 'closed';

    public const PRIORITY_LOW = 'low';
    public const PRIORITY_MEDIUM = 'medium';
    public const PRIORITY_HIGH = 'high';
    public const PRIORITY_URGENT = 'urgent';

    // ── Relationships ──

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function assignedAgent(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function lastReplyUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'last_reply_by');
    }

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class, 'course_id');
    }

    public function payment(): BelongsTo
    {
        return $this->belongsTo(Payment::class, 'payment_id');
    }

    public function withdrawal(): BelongsTo
    {
        return $this->belongsTo(InstructorWithdrawal::class, 'withdrawal_id');
    }

    public function messages(): HasMany
    {
        return $this->hasMany(SupportTicketMessage::class)->orderBy('created_at', 'asc');
    }

    public function latestMessage(): HasOne
    {
        return $this->hasOne(SupportTicketMessage::class)->latestOfMany();
    }

    // ── Scopes ──

    public function scopeForUser(Builder $query, int $userId): Builder
    {
        return $query->where('user_id', $userId);
    }

    public function scopeOpen(Builder $query): Builder
    {
        return $query->whereIn('status', [self::STATUS_OPEN, self::STATUS_IN_PROGRESS]);
    }

    public function scopeResolved(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_RESOLVED);
    }

    public function scopeClosed(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_CLOSED);
    }

    public function scopeRoleFilter(Builder $query, string $role): Builder
    {
        return $query->where('role', $role);
    }

    public function scopePriorityFilter(Builder $query, string $priority): Builder
    {
        return $query->where('priority', $priority);
    }

    public function scopeStatusFilter(Builder $query, string $status): Builder
    {
        return $query->where('status', $status);
    }

    // ── Helper methods ──

    public function isOpen(): bool
    {
        return $this->status === self::STATUS_OPEN;
    }

    public function isInProgress(): bool
    {
        return $this->status === self::STATUS_IN_PROGRESS;
    }

    public function isResolved(): bool
    {
        return $this->status === self::STATUS_RESOLVED;
    }

    public function isClosed(): bool
    {
        return $this->status === self::STATUS_CLOSED;
    }

    public function getStatusBadgeClass(): string
    {
        return match ($this->status) {
            self::STATUS_OPEN => 'bg-info-subtle text-info',
            self::STATUS_IN_PROGRESS => 'bg-warning-subtle text-warning',
            self::STATUS_RESOLVED => 'bg-success-subtle text-success',
            self::STATUS_CLOSED => 'bg-secondary-subtle text-secondary',
            default => 'bg-light text-dark',
        };
    }

    public function getPriorityBadgeClass(): string
    {
        return match ($this->priority) {
            self::PRIORITY_LOW => 'bg-light text-secondary',
            self::PRIORITY_MEDIUM => 'bg-primary-subtle text-primary',
            self::PRIORITY_HIGH => 'bg-warning-subtle text-warning',
            self::PRIORITY_URGENT => 'bg-danger-subtle text-danger',
            default => 'bg-light text-dark',
        };
    }

    public static function generateTicketNumber(): string
    {
        $prefix = 'TKT-';
        $random = strtoupper(substr(uniqid(), -6));
        $number = $prefix . $random;

        while (self::where('ticket_number', $number)->exists()) {
            $random = strtoupper(substr(uniqid(), -6));
            $number = $prefix . $random;
        }

        return $number;
    }
}
