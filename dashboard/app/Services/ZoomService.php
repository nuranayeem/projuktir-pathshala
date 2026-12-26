<?php

namespace App\Services;

use Carbon\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Throwable;

/**
 * Zoom Service
 *
 * Handles Server-to-Server OAuth authentication and Zoom REST API interactions
 * for automated meeting creation, updates, and cancellations.
 *
 * @package App\Services
 */
class ZoomService
{
    protected const OAUTH_URL = 'https://zoom.us/oauth/token';
    protected const API_BASE_URL = 'https://api.zoom.us/v2';
    protected const CACHE_KEY_TOKEN = 'zoom_server_to_server_token';

    public function __construct(
        protected SettingsRepository $settings
    ) {}

    /**
     * Check if Zoom integration is enabled and configured.
     */
    public function isEnabled(): bool
    {
        $enabled = (bool) $this->settings->get('zoom_enabled', false);
        $accountId = $this->getAccountId();
        $clientId = $this->getClientId();
        $clientSecret = $this->getClientSecret();

        return $enabled && !empty($accountId) && !empty($clientId) && !empty($clientSecret);
    }

    public function getAccountId(): ?string
    {
        return $this->settings->get('zoom_account_id');
    }

    public function getClientId(): ?string
    {
        return $this->settings->get('zoom_client_id');
    }

    public function getClientSecret(): ?string
    {
        return $this->settings->get('zoom_client_secret');
    }

    public function getDefaultHostEmail(): string
    {
        return $this->settings->get('zoom_host_email') ?: 'me';
    }

    /**
     * Get Server-to-Server OAuth access token with caching.
     */
    public function getAccessToken(): ?string
    {
        if (Cache::has(self::CACHE_KEY_TOKEN)) {
            return Cache::get(self::CACHE_KEY_TOKEN);
        }

        $accountId = $this->getAccountId();
        $clientId = $this->getClientId();
        $clientSecret = $this->getClientSecret();

        if (empty($accountId) || empty($clientId) || empty($clientSecret)) {
            Log::warning('Zoom credentials missing for access token request.');
            return null;
        }

        try {
            $response = Http::asForm()
                ->withBasicAuth($clientId, $clientSecret)
                ->timeout(15)
                ->post(self::OAUTH_URL, [
                    'grant_type' => 'account_credentials',
                    'account_id' => $accountId,
                ]);

            if ($response->successful()) {
                $data = $response->json();
                $token = $data['access_token'] ?? null;
                $expiresIn = (int) ($data['expires_in'] ?? 3600);

                if ($token) {
                    // Cache with 5-minute safety buffer
                    Cache::put(self::CACHE_KEY_TOKEN, $token, max(60, $expiresIn - 300));
                    return $token;
                }
            }

            Log::error('Zoom OAuth token request failed: ' . $response->body());
            return null;
        } catch (Throwable $e) {
            Log::error('Zoom OAuth exception: ' . $e->getMessage(), ['exception' => $e]);
            return null;
        }
    }

    /**
     * Create a scheduled meeting on Zoom.
     *
     * @param array $data Expected keys: title, scheduled_at, duration_minutes, description, settings (optional)
     * @param string|null $hostEmail Zoom user email or 'me'
     * @return array Meeting payload [id, join_url, start_url, password, raw]
     * @throws \RuntimeException If Zoom API returns an error
     */
    public function createMeeting(array $data, ?string $hostEmail = null): array
    {
        $token = $this->getAccessToken();
        if (!$token) {
            throw new \RuntimeException('Failed to authenticate with Zoom API. Please verify Zoom credentials in Admin Settings.');
        }

        $host = $hostEmail ?: $this->getDefaultHostEmail();
        $scheduledAt = Carbon::parse($data['scheduled_at']);
        $duration = (int) ($data['duration_minutes'] ?? 60);

        // Map meeting settings with system defaults
        $meetingSettings = [
            'host_video'        => (bool) ($data['settings']['host_video'] ?? $this->settings->get('zoom_host_video', true)),
            'participant_video' => (bool) ($data['settings']['participant_video'] ?? $this->settings->get('zoom_participant_video', true)),
            'join_before_host'  => false,
            'mute_upon_entry'   => (bool) ($data['settings']['mute_upon_entry'] ?? $this->settings->get('zoom_mute_upon_entry', true)),
            'waiting_room'      => (bool) ($data['settings']['waiting_room'] ?? $this->settings->get('zoom_waiting_room', false)),
            'auto_recording'    => $data['settings']['auto_recording'] ?? $this->settings->get('zoom_auto_recording', 'none'),
        ];

        $payload = [
            'topic'      => $data['title'] ?? 'EduEx Live Class',
            'type'       => 2, // Scheduled Meeting
            'start_time' => $scheduledAt->utc()->toIso8601String(),
            'duration'   => $duration,
            'timezone'   => config('app.timezone', 'UTC'),
            'agenda'     => $data['description'] ?? '',
            'settings'   => $meetingSettings,
        ];

        try {
            $response = Http::withToken($token)
                ->timeout(20)
                ->post(self::API_BASE_URL . "/users/{$host}/meetings", $payload);

            if ($response->successful()) {
                $result = $response->json();
                return [
                    'id'               => (string) ($result['id'] ?? ''),
                    'join_url'         => $result['join_url'] ?? '',
                    'start_url'        => $result['start_url'] ?? '',
                    'meeting_password' => $result['password'] ?? '',
                    'raw'              => $result,
                ];
            }

            $errorMsg = $response->json('message') ?: $response->body();
            Log::error("Zoom createMeeting failed (HTTP {$response->status()}): {$errorMsg}", [
                'payload'  => $payload,
                'response' => $response->json(),
            ]);

            throw new \RuntimeException("Zoom meeting creation failed: {$errorMsg}");
        } catch (Throwable $e) {
            if (!$e instanceof \RuntimeException) {
                Log::error('Zoom createMeeting exception: ' . $e->getMessage(), ['exception' => $e]);
                throw new \RuntimeException("Zoom connection error: {$e->getMessage()}");
            }
            throw $e;
        }
    }

    /**
     * Update an existing scheduled Zoom meeting.
     */
    public function updateMeeting(string $meetingId, array $data): bool
    {
        $token = $this->getAccessToken();
        if (!$token || empty($meetingId)) {
            return false;
        }

        $payload = array_filter([
            'topic'      => $data['title'] ?? null,
            'start_time' => isset($data['scheduled_at']) ? Carbon::parse($data['scheduled_at'])->utc()->toIso8601String() : null,
            'duration'   => isset($data['duration_minutes']) ? (int) $data['duration_minutes'] : null,
            'agenda'     => $data['description'] ?? null,
        ]);

        try {
            $response = Http::withToken($token)
                ->timeout(15)
                ->patch(self::API_BASE_URL . "/meetings/{$meetingId}", $payload);

            return $response->successful();
        } catch (Throwable $e) {
            Log::error("Zoom updateMeeting exception for ID {$meetingId}: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Delete a Zoom meeting.
     */
    public function deleteMeeting(string $meetingId): bool
    {
        $token = $this->getAccessToken();
        if (!$token || empty($meetingId)) {
            return false;
        }

        try {
            $response = Http::withToken($token)
                ->timeout(15)
                ->delete(self::API_BASE_URL . "/meetings/{$meetingId}");

            return $response->successful() || $response->status() === 404;
        } catch (Throwable $e) {
            Log::error("Zoom deleteMeeting exception for ID {$meetingId}: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Retrieve meeting details from Zoom API.
     */
    public function getMeeting(string $meetingId): ?array
    {
        $token = $this->getAccessToken();
        if (!$token || empty($meetingId)) {
            return null;
        }

        try {
            $response = Http::withToken($token)
                ->timeout(15)
                ->get(self::API_BASE_URL . "/meetings/{$meetingId}");

            return $response->successful() ? $response->json() : null;
        } catch (Throwable $e) {
            Log::error("Zoom getMeeting exception for ID {$meetingId}: " . $e->getMessage());
            return null;
        }
    }

    /**
     * Test Zoom connection using provided or stored credentials.
     *
     * @param array|null $overrideCredentials Optional [account_id, client_id, client_secret]
     * @return array [success => bool, message => string, account => array|null]
     */
    public function testConnection(?array $overrideCredentials = null): array
    {
        $accountId = $overrideCredentials['zoom_account_id'] ?? $this->getAccountId();
        $clientId = $overrideCredentials['zoom_client_id'] ?? $this->getClientId();
        $clientSecret = $overrideCredentials['zoom_client_secret'] ?? $this->getClientSecret();

        if (empty($accountId) || empty($clientId) || empty($clientSecret)) {
            return [
                'success' => false,
                'message' => 'Please enter Zoom Account ID, Client ID, and Client Secret to test connection.',
            ];
        }

        try {
            // Step 1: Request OAuth Token
            $authResponse = Http::asForm()
                ->withBasicAuth($clientId, $clientSecret)
                ->timeout(15)
                ->post(self::OAUTH_URL, [
                    'grant_type' => 'account_credentials',
                    'account_id' => $accountId,
                ]);

            if (!$authResponse->successful()) {
                $errorMsg = $authResponse->json('reason') ?? ($authResponse->json('error') ?? $authResponse->body());
                return [
                    'success' => false,
                    'message' => "Zoom Authentication Failed (HTTP {$authResponse->status()}): {$errorMsg}",
                ];
            }

            $token = $authResponse->json('access_token');
            if (!$token) {
                return [
                    'success' => false,
                    'message' => 'Zoom authenticated but no access token was returned.',
                ];
            }

            // Step 2: Test API Call to fetch user/account info
            $userResponse = Http::withToken($token)
                ->timeout(15)
                ->get(self::API_BASE_URL . '/users/me');

            if ($userResponse->successful()) {
                $userData = $userResponse->json();
                return [
                    'success' => true,
                    'message' => 'Connection verified successfully! Connected as: ' . ($userData['email'] ?? ($userData['first_name'] ?? 'Zoom Host')),
                    'user'    => [
                        'id'         => $userData['id'] ?? null,
                        'email'      => $userData['email'] ?? null,
                        'first_name' => $userData['first_name'] ?? null,
                        'type'       => $userData['type'] ?? null,
                    ],
                ];
            }

            return [
                'success' => true,
                'message' => 'OAuth token generated successfully! (Note: users/me returned HTTP ' . $userResponse->status() . ')',
            ];
        } catch (Throwable $e) {
            return [
                'success' => false,
                'message' => 'Connection test failed: ' . $e->getMessage(),
            ];
        }
    }
}
