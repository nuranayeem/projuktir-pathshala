<?php

namespace App\Listeners;

use App\Models\User;
use App\Services\OneSignalService;
use Illuminate\Notifications\Events\NotificationSent;
use Illuminate\Support\Facades\Log;

/**
 * Send Push Notification Listener
 *
 * Automatically forwards database notifications to OneSignal push service.
 *
 * @package App\Listeners
 */
class SendPushNotification
{
    public function __construct(
        private OneSignalService $oneSignalService
    ) {
    }

    /**
     * Handle the event.
     */
    public function handle(NotificationSent $event): void
    {
        // Only trigger once per notification (on database channel)
        if ($event->channel !== 'database') {
            return;
        }

        $notifiable = $event->notifiable;
        if (!$notifiable instanceof User) {
            return;
        }

        if (!$this->oneSignalService->isEnabled()) {
            return;
        }

        try {
            $data = method_exists($event->notification, 'toArray')
                ? $event->notification->toArray($notifiable)
                : [];

            $title = $data['title'] ?? 'New Notification';
            $message = $data['message'] ?? '';
            $url = $data['url'] ?? ($data['join_url'] ?? null);
            $image = $data['image'] ?? null;

            if (empty($message) && empty($title)) {
                return;
            }

            $this->oneSignalService->sendToUser(
                $notifiable,
                $title,
                $message,
                $url,
                $image,
                $data
            );
        } catch (\Throwable $e) {
            Log::error('Failed to send push notification from event listener: ' . $e->getMessage(), [
                'exception' => $e,
                'user_id' => $notifiable->id ?? null,
            ]);
        }
    }
}
