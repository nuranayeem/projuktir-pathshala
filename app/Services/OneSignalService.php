<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * OneSignal Service
 *
 * Handles sending push notifications to Web and Mobile apps via OneSignal REST API.
 *
 * @package App\Services
 */
class OneSignalService
{
    private const API_URL = 'https://onesignal.com/api/v1/notifications';

    public function __construct(
        private SettingsRepository $settingsRepository
    ) {
    }

    /**
     * Get push notification configuration.
     */
    public function getConfig(): array
    {
        return $this->settingsRepository->get('push_notification.config', [
            'enabled' => false,
            'web' => [
                'enabled' => false,
                'app_id' => '',
                'rest_api_key' => '',
            ],
            'app' => [
                'enabled' => false,
                'app_id' => '',
                'rest_api_key' => '',
            ],
        ]);
    }

    /**
     * Check if push notifications are enabled overall or for a specific channel.
     */
    public function isEnabled(?string $channel = null): bool
    {
        $config = $this->getConfig();

        if (!($config['enabled'] ?? false)) {
            return false;
        }

        if ($channel === null) {
            return ($config['web']['enabled'] ?? false) || ($config['app']['enabled'] ?? false);
        }

        return (bool) ($config[$channel]['enabled'] ?? false);
    }

    /**
     * Send push notification to a single user.
     */
    public function sendToUser(
        User $user,
        string $title,
        string $message,
        ?string $url = null,
        ?string $imageUrl = null,
        array $additionalData = []
    ): bool {
        if (!$this->isEnabled()) {
            return false;
        }

        $playerId = $user->onesignal_player_id;
        $userId = (string) $user->id;

        $results = [];

        // If user has a registered player_id, send directly using player_id / external_user_id
        $config = $this->getConfig();

        // 1. Send to Mobile App if enabled
        if (!empty($config['app']['enabled']) && !empty($config['app']['app_id']) && !empty($config['app']['rest_api_key'])) {
            $payload = $this->buildPayload(
                $config['app']['app_id'],
                $title,
                $message,
                $url,
                $imageUrl,
                $additionalData
            );

            if ($playerId) {
                $payload['include_player_ids'] = [$playerId];
            } else {
                $payload['include_external_user_ids'] = [$userId];
                $payload['channel_for_external_user_ids'] = 'push';
            }

            $results[] = $this->dispatchNotification($payload, $config['app']['rest_api_key']);
        }

        // 2. Send to Web if enabled (using external_user_id or player_id)
        if (!empty($config['web']['enabled']) && !empty($config['web']['app_id']) && !empty($config['web']['rest_api_key'])) {
            $payload = $this->buildPayload(
                $config['web']['app_id'],
                $title,
                $message,
                $url,
                $imageUrl,
                $additionalData
            );

            if ($playerId) {
                $payload['include_player_ids'] = [$playerId];
            } else {
                $payload['include_external_user_ids'] = [$userId];
                $payload['channel_for_external_user_ids'] = 'push';
            }

            $results[] = $this->dispatchNotification($payload, $config['web']['rest_api_key']);
        }

        return in_array(true, $results, true);
    }

    /**
     * Send push notification to multiple users.
     */
    public function sendToUsers(
        iterable $users,
        string $title,
        string $message,
        ?string $url = null,
        ?string $imageUrl = null,
        array $additionalData = []
    ): bool {
        if (!$this->isEnabled()) {
            return false;
        }

        $usersCollection = $users instanceof Collection ? $users : collect($users);
        if ($usersCollection->isEmpty()) {
            return false;
        }

        $playerIds = $usersCollection->pluck('onesignal_player_id')->filter()->values()->all();
        $externalUserIds = $usersCollection->pluck('id')->map(fn($id) => (string) $id)->values()->all();

        $config = $this->getConfig();
        $results = [];

        // Send to Mobile App
        if (!empty($config['app']['enabled']) && !empty($config['app']['app_id']) && !empty($config['app']['rest_api_key'])) {
            $payload = $this->buildPayload(
                $config['app']['app_id'],
                $title,
                $message,
                $url,
                $imageUrl,
                $additionalData
            );

            if (!empty($playerIds)) {
                $payload['include_player_ids'] = $playerIds;
            } else {
                $payload['include_external_user_ids'] = $externalUserIds;
                $payload['channel_for_external_user_ids'] = 'push';
            }

            $results[] = $this->dispatchNotification($payload, $config['app']['rest_api_key']);
        }

        // Send to Web
        if (!empty($config['web']['enabled']) && !empty($config['web']['app_id']) && !empty($config['web']['rest_api_key'])) {
            $payload = $this->buildPayload(
                $config['web']['app_id'],
                $title,
                $message,
                $url,
                $imageUrl,
                $additionalData
            );

            if (!empty($playerIds)) {
                $payload['include_player_ids'] = $playerIds;
            } else {
                $payload['include_external_user_ids'] = $externalUserIds;
                $payload['channel_for_external_user_ids'] = 'push';
            }

            $results[] = $this->dispatchNotification($payload, $config['web']['rest_api_key']);
        }

        return in_array(true, $results, true);
    }

    /**
     * Send push notification to all subscribers (Web + Mobile).
     */
    public function sendToAll(
        string $title,
        string $message,
        ?string $url = null,
        ?string $imageUrl = null,
        array $additionalData = []
    ): bool {
        if (!$this->isEnabled()) {
            return false;
        }

        $config = $this->getConfig();
        $results = [];

        // Mobile App
        if (!empty($config['app']['enabled']) && !empty($config['app']['app_id']) && !empty($config['app']['rest_api_key'])) {
            $payload = $this->buildPayload(
                $config['app']['app_id'],
                $title,
                $message,
                $url,
                $imageUrl,
                $additionalData
            );
            $payload['included_segments'] = ['Total Subscriptions'];

            $results[] = $this->dispatchNotification($payload, $config['app']['rest_api_key']);
        }

        // Web
        if (!empty($config['web']['enabled']) && !empty($config['web']['app_id']) && !empty($config['web']['rest_api_key'])) {
            $payload = $this->buildPayload(
                $config['web']['app_id'],
                $title,
                $message,
                $url,
                $imageUrl,
                $additionalData
            );
            $payload['included_segments'] = ['Total Subscriptions'];

            $results[] = $this->dispatchNotification($payload, $config['web']['rest_api_key']);
        }

        return in_array(true, $results, true);
    }

    /**
     * Build base notification payload.
     */
    private function buildPayload(
        string $appId,
        string $title,
        string $message,
        ?string $url = null,
        ?string $imageUrl = null,
        array $additionalData = []
    ): array {
        $payload = [
            'app_id' => $appId,
            'headings' => ['en' => $title],
            'contents' => ['en' => $message],
        ];

        if ($url) {
            $payload['url'] = $url;
            $payload['web_url'] = $url;
            $payload['app_url'] = $url;
        }

        if ($imageUrl) {
            $payload['big_picture'] = $imageUrl;
            $payload['chrome_web_image'] = $imageUrl;
            $payload['adm_big_picture'] = $imageUrl;
            $payload['ios_attachments'] = ['image' => $imageUrl];
        }

        $data = array_merge([
            'url' => $url,
            'image' => $imageUrl,
        ], $additionalData);

        $payload['data'] = array_filter($data, fn($v) => $v !== null);

        return $payload;
    }

    /**
     * Dispatch HTTP POST request to OneSignal API.
     */
    private function dispatchNotification(array $payload, string $apiKey): bool
    {
        try {
            $response = Http::withHeaders([
                'Authorization' => 'Basic ' . trim($apiKey),
                'Content-Type' => 'application/json',
                'Accept' => 'application/json',
            ])->timeout(10)->post(self::API_URL, $payload);

            if ($response->successful()) {
                Log::info('OneSignal push notification sent successfully', [
                    'app_id' => $payload['app_id'] ?? null,
                    'response' => $response->json(),
                ]);
                return true;
            }

            Log::warning('OneSignal push notification failed', [
                'app_id' => $payload['app_id'] ?? null,
                'status' => $response->status(),
                'response' => $response->json() ?? $response->body(),
            ]);
            return false;
        } catch (\Throwable $e) {
            Log::error('OneSignal push notification exception: ' . $e->getMessage(), [
                'exception' => $e,
            ]);
            return false;
        }
    }
}
