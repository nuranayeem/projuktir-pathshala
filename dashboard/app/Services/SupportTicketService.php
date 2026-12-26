<?php

namespace App\Services;

use App\Models\SupportTicket;
use App\Models\SupportTicketMessage;
use App\Models\SupportTicketAttachment;
use App\Models\User;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Payment;
use App\Models\InstructorWithdrawal;
use App\Notifications\SupportTicketReplyNotification;
use Illuminate\Http\UploadedFile;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class SupportTicketService
{
    public function __construct(
        protected OneSignalService $oneSignalService,
        protected ?NotificationPreferenceService $notificationPreferenceService = null
    ) {}
    /**
     * Create a new support ticket with initial message and attachments
     */
    public function createTicket(User $user, array $data, ?array $files = null): SupportTicket
    {
        return DB::transaction(function () use ($user, $data, $files) {
            $ticket = SupportTicket::create([
                'ticket_number' => SupportTicket::generateTicketNumber(),
                'user_id' => $user->id,
                'role' => $user->role === 'instructor' ? 'instructor' : 'student',
                'subject' => $data['subject'],
                'category' => $data['category'] ?? 'general',
                'priority' => $data['priority'] ?? SupportTicket::PRIORITY_MEDIUM,
                'status' => SupportTicket::STATUS_OPEN,
                'course_id' => !empty($data['course_id']) ? $data['course_id'] : null,
                'payment_id' => !empty($data['payment_id']) ? $data['payment_id'] : null,
                'withdrawal_id' => !empty($data['withdrawal_id']) ? $data['withdrawal_id'] : null,
                'last_reply_at' => now(),
                'last_reply_by' => $user->id,
            ]);

            $message = SupportTicketMessage::create([
                'support_ticket_id' => $ticket->id,
                'user_id' => $user->id,
                'message' => $data['message'],
                'is_admin_reply' => false,
                'is_internal_note' => false,
                'read_at' => now(),
            ]);

            if (!empty($files)) {
                $this->uploadAttachments($message, $files);
            }

            return $ticket;
        });
    }

    /**
     * Reply to a support ticket
     */
    public function replyTicket(
        SupportTicket $ticket,
        User $user,
        string $messageText,
        ?array $files = null,
        bool $isAdmin = false,
        bool $isInternalNote = false
    ): SupportTicketMessage {
        return DB::transaction(function () use ($ticket, $user, $messageText, $files, $isAdmin, $isInternalNote) {
            $message = SupportTicketMessage::create([
                'support_ticket_id' => $ticket->id,
                'user_id' => $user->id,
                'message' => $messageText,
                'is_admin_reply' => $isAdmin,
                'is_internal_note' => $isInternalNote,
                'read_at' => now(),
            ]);

            if (!empty($files)) {
                $this->uploadAttachments($message, $files);
            }

            if (!$isInternalNote) {
                $ticketUpdates = [
                    'last_reply_at' => now(),
                    'last_reply_by' => $user->id,
                ];

                if ($isAdmin && $ticket->status === SupportTicket::STATUS_OPEN) {
                    $ticketUpdates['status'] = SupportTicket::STATUS_IN_PROGRESS;
                } elseif (!$isAdmin && in_array($ticket->status, [SupportTicket::STATUS_RESOLVED, SupportTicket::STATUS_CLOSED])) {
                    $ticketUpdates['status'] = SupportTicket::STATUS_OPEN;
                    $ticketUpdates['resolved_at'] = null;
                    $ticketUpdates['closed_at'] = null;
                }

                $ticket->update($ticketUpdates);
            }

            if (!$isInternalNote) {
                $this->notifyReply($ticket, $user, $message, $isAdmin);
            }

            return $message;
        });
    }

    /**
     * Dispatch in-app and push notifications for a support ticket reply
     */
    public function notifyReply(SupportTicket $ticket, User $sender, SupportTicketMessage $message, bool $isAdmin): void
    {
        try {
            if ($isAdmin) {
                // Admin or Staff replied -> Notify Student or Instructor owner
                $recipient = $ticket->user;
                if ($recipient && $recipient->id !== $sender->id) {
                    $targetUrl = $ticket->role === 'instructor'
                        ? route('instructor.support-tickets.show', ['support_ticket' => $ticket->id])
                        : route('student.support-tickets.show', ['support_ticket' => $ticket->id]);

                    // 1. In-App Notification (Database)
                    $recipient->notify(new SupportTicketReplyNotification($ticket, $message, $sender, $targetUrl));

                    // 2. Push Notification (OneSignal - Web & Mobile)
                    $title = "Support Reply on Ticket #{$ticket->ticket_number}";
                    $bodyText = Str::limit(strip_tags($message->message), 140);
                    if (empty($bodyText)) {
                        $bodyText = 'You have received an update on your support ticket.';
                    }

                    $image = $sender->profile_photo ? asset($sender->profile_photo) : null;

                    $this->oneSignalService->sendToUser(
                        $recipient,
                        $title,
                        $bodyText,
                        $targetUrl,
                        $image,
                        [
                            'type' => 'support_ticket_reply',
                            'ticket_id' => $ticket->id,
                            'ticket_number' => $ticket->ticket_number,
                            'role' => $ticket->role,
                            'sender_id' => $sender->id,
                            'sender_name' => $sender->name,
                        ]
                    );
                }
            } else {
                // Student or Instructor replied -> Notify Assigned Agent or Admins
                $targetUrl = route('admin.support-tickets.show', ['support_ticket' => $ticket->id]);
                $title = "User Reply on Ticket #{$ticket->ticket_number}";
                $bodyText = Str::limit(strip_tags($message->message), 140);
                if (empty($bodyText)) {
                    $bodyText = "New reply from {$sender->name}";
                }
                $image = $sender->profile_photo ? asset($sender->profile_photo) : null;

                if ($ticket->assignedAgent && $ticket->assignedAgent->id !== $sender->id) {
                    $agent = $ticket->assignedAgent;
                    $agent->notify(new SupportTicketReplyNotification($ticket, $message, $sender, $targetUrl));

                    $this->oneSignalService->sendToUser(
                        $agent,
                        $title,
                        $bodyText,
                        $targetUrl,
                        $image,
                        [
                            'type' => 'support_ticket_reply',
                            'ticket_id' => $ticket->id,
                            'ticket_number' => $ticket->ticket_number,
                            'role' => 'admin',
                            'sender_id' => $sender->id,
                            'sender_name' => $sender->name,
                        ]
                    );
                } else {
                    // Notify system admin(s)
                    $admins = User::where('role', 'admin')->take(5)->get();
                    foreach ($admins as $adminUser) {
                        if ($adminUser->id !== $sender->id) {
                            $adminUser->notify(new SupportTicketReplyNotification($ticket, $message, $sender, $targetUrl));
                        }
                    }
                }
            }
        } catch (\Throwable $e) {
            Log::error('Failed to send support ticket notification: ' . $e->getMessage(), [
                'ticket_id' => $ticket->id,
                'sender_id' => $sender->id,
                'is_admin' => $isAdmin,
            ]);
        }
    }

    /**
     * Upload attachments for a ticket message
     */
    protected function uploadAttachments(SupportTicketMessage $message, array $files): void
    {
        foreach ($files as $file) {
            if ($file instanceof UploadedFile && $file->isValid()) {
                $originalName = $file->getClientOriginalName();
                $extension = $file->getClientOriginalExtension();
                $filename = time() . '_' . uniqid() . '.' . $extension;
                $path = $file->storeAs('support-tickets/' . $message->support_ticket_id, $filename, 'public');

                SupportTicketAttachment::create([
                    'support_ticket_message_id' => $message->id,
                    'file_name' => $originalName,
                    'file_path' => $path,
                    'file_type' => $file->getClientMimeType(),
                    'file_size' => $file->getSize(),
                ]);
            }
        }
    }

    /**
     * Update ticket status
     */
    public function updateStatus(SupportTicket $ticket, string $status, ?User $user = null): SupportTicket
    {
        $data = ['status' => $status];

        if ($status === SupportTicket::STATUS_RESOLVED) {
            $data['resolved_at'] = now();
        } elseif ($status === SupportTicket::STATUS_CLOSED) {
            $data['closed_at'] = now();
        } elseif (in_array($status, [SupportTicket::STATUS_OPEN, SupportTicket::STATUS_IN_PROGRESS])) {
            $data['resolved_at'] = null;
            $data['closed_at'] = null;
        }

        $ticket->update($data);

        return $ticket;
    }

    /**
     * Update ticket priority
     */
    public function updatePriority(SupportTicket $ticket, string $priority): SupportTicket
    {
        $ticket->update(['priority' => $priority]);
        return $ticket;
    }

    /**
     * Assign ticket to an admin/staff agent
     */
    public function assignTicket(SupportTicket $ticket, ?int $assignedTo): SupportTicket
    {
        $ticket->update(['assigned_to' => $assignedTo]);
        return $ticket;
    }

    /**
     * Get eligible courses based on user role
     */
    public function getUserEligibleCourses(User $user)
    {
        if ($user->role === 'instructor') {
            return Course::where('instructor_id', $user->id)->orderBy('title', 'asc')->get(['id', 'title', 'featured_image']);
        }

        return Course::whereHas('enrollments', function ($q) use ($user) {
            $q->where('user_id', $user->id);
        })->orderBy('title', 'asc')->get(['id', 'title', 'featured_image']);
    }

    /**
     * Get eligible payments / transactions for user
     */
    public function getUserEligiblePayments(User $user)
    {
        if ($user->role === 'instructor') {
            return Payment::whereHas('enrollment.course', function ($q) use ($user) {
                $q->where('instructor_id', $user->id);
            })->latest()->take(30)->get(['id', 'amount', 'payment_method', 'status', 'created_at']);
        }

        return Payment::where('user_id', $user->id)
            ->latest()
            ->take(30)
            ->get(['id', 'amount', 'payment_method', 'status', 'created_at']);
    }

    /**
     * Get eligible withdrawals for instructor
     */
    public function getUserEligibleWithdrawals(User $user)
    {
        if ($user->role !== 'instructor') {
            return collect();
        }

        return InstructorWithdrawal::where('instructor_id', $user->id)
            ->latest()
            ->take(30)
            ->get(['id', 'amount', 'currency', 'method', 'status', 'created_at']);
    }

    /**
     * Filter tickets for Admin
     */
    public function getFilteredTicketsForAdmin(array $filters = []): LengthAwarePaginator
    {
        $query = SupportTicket::with([
            'user:id,name,email,profile_photo,role',
            'assignedAgent:id,name,email,profile_photo',
            'latestMessage.user:id,name',
            'course:id,title,featured_image',
            'payment',
            'withdrawal',
        ]);

        if (!empty($filters['role']) && in_array($filters['role'], ['student', 'instructor'])) {
            $query->where('role', $filters['role']);
        }

        if (!empty($filters['status']) && $filters['status'] !== 'all') {
            $query->where('status', $filters['status']);
        }

        if (!empty($filters['priority']) && $filters['priority'] !== 'all') {
            $query->where('priority', $filters['priority']);
        }

        if (!empty($filters['category']) && $filters['category'] !== 'all') {
            $query->where('category', $filters['category']);
        }

        if (!empty($filters['search'])) {
            $search = trim($filters['search']);
            $query->where(function ($q) use ($search) {
                $q->where('ticket_number', 'like', "%{$search}%")
                  ->orWhere('subject', 'like', "%{$search}%")
                  ->orWhereHas('user', function ($uq) use ($search) {
                      $uq->where('name', 'like', "%{$search}%")
                         ->orWhere('email', 'like', "%{$search}%");
                  });
            });
        }

        $perPage = $filters['per_page'] ?? 20;

        return $query->orderBy('last_reply_at', 'desc')->paginate($perPage)->withQueryString();
    }

    /**
     * Filter tickets for a specific Student or Instructor
     */
    public function getFilteredTicketsForUser(User $user, array $filters = []): LengthAwarePaginator
    {
        $query = SupportTicket::where('user_id', $user->id)
            ->with([
                'assignedAgent:id,name,email,profile_photo',
                'latestMessage.user:id,name',
                'course:id,title,featured_image',
                'payment',
                'withdrawal',
            ]);

        if (!empty($filters['status']) && $filters['status'] !== 'all') {
            $query->where('status', $filters['status']);
        }

        if (!empty($filters['priority']) && $filters['priority'] !== 'all') {
            $query->where('priority', $filters['priority']);
        }

        if (!empty($filters['search'])) {
            $search = trim($filters['search']);
            $query->where(function ($q) use ($search) {
                $q->where('ticket_number', 'like', "%{$search}%")
                  ->orWhere('subject', 'like', "%{$search}%");
            });
        }

        $perPage = $filters['per_page'] ?? 20;

        return $query->orderBy('last_reply_at', 'desc')->paginate($perPage)->withQueryString();
    }

    /**
     * Get ticket metrics summary for admin or user
     */
    public function getMetrics(?User $user = null): array
    {
        $query = SupportTicket::query();

        if ($user && $user->role !== 'admin') {
            $query->where('user_id', $user->id);
        }

        return [
            'total' => (clone $query)->count(),
            'open' => (clone $query)->where('status', SupportTicket::STATUS_OPEN)->count(),
            'in_progress' => (clone $query)->where('status', SupportTicket::STATUS_IN_PROGRESS)->count(),
            'resolved' => (clone $query)->where('status', SupportTicket::STATUS_RESOLVED)->count(),
            'closed' => (clone $query)->where('status', SupportTicket::STATUS_CLOSED)->count(),
            'student_tickets' => (clone $query)->where('role', 'student')->count(),
            'instructor_tickets' => (clone $query)->where('role', 'instructor')->count(),
        ];
    }
}
