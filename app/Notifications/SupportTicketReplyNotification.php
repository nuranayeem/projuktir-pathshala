<?php

namespace App\Notifications;

use App\Models\SupportTicket;
use App\Models\SupportTicketMessage;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Str;

class SupportTicketReplyNotification extends Notification
{
    use Queueable;

    public function __construct(
        public SupportTicket $ticket,
        public SupportTicketMessage $messageRecord,
        public User $sender,
        public string $targetUrl
    ) {}

    /**
     * Delivery channels.
     */
    public function via(object $notifiable): array
    {
        return ['database'];
    }

    /**
     * Array representation for database storage and in-app display.
     */
    public function toArray(object $notifiable): array
    {
        $senderName = $this->sender->name;
        $title = $this->messageRecord->is_admin_reply
            ? "Support Reply on Ticket #{$this->ticket->ticket_number}"
            : "New reply from {$senderName} on Ticket #{$this->ticket->ticket_number}";

        $messageExcerpt = Str::limit(strip_tags($this->messageRecord->message), 140);
        if (empty($messageExcerpt) && $this->messageRecord->attachments()->exists()) {
            $messageExcerpt = 'Attached files were sent.';
        }

        return [
            'title' => $title,
            'message' => $messageExcerpt,
            'type' => 'support_ticket_reply',
            'ticket_id' => $this->ticket->id,
            'ticket_number' => $this->ticket->ticket_number,
            'url' => $this->targetUrl,
            'image' => $this->sender->profile_photo ? asset($this->sender->profile_photo) : null,
            'sender_id' => $this->sender->id,
            'sender_name' => $this->sender->name,
            'role' => $this->ticket->role,
        ];
    }
}
