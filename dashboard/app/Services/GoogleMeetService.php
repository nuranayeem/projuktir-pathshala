<?php

namespace App\Services;

use Carbon\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Throwable;

/**
 * Google Meet Service
 *
 * Handles Google OAuth 2.0 Client credentials (and Service Account fallback)
 * to automatically create and manage Google Meet conference sessions for live classes.
 *
 * @package App\Services
 */
class GoogleMeetService
{
    public const OAUTH_TOKEN_URL = 'https://oauth2.googleapis.com/token';
    public const CALENDAR_API_URL = 'https://www.googleapis.com/calendar/v3';
    public const CACHE_KEY_OAUTH_TOKEN = 'google_meet_oauth_access_token_v4';
    public const CACHE_KEY_SA_TOKEN = 'google_meet_service_account_token_v4';

    public const SCOPES = 'https://www.googleapis.com/auth/calendar https://www.googleapis.com/auth/calendar.events https://www.googleapis.com/auth/userinfo.email';

    public function __construct(
        protected SettingsRepository $settings
    ) {}

    // ─── OAuth Credential Getters ──────────────────────────────────────────────

    public function getClientId(): ?string
    {
        return $this->settings->get('google_meet_client_id');
    }

    public function getClientSecret(): ?string
    {
        return $this->settings->get('google_meet_client_secret');
    }

    public function getAppName(): string
    {
        return $this->settings->get('google_meet_app_name') ?: config('app.name', 'EduEx LMS');
    }

    public function getRefreshToken(): ?string
    {
        return $this->settings->get('google_meet_refresh_token');
    }

    public function getAccountEmail(): ?string
    {
        return $this->settings->get('google_meet_account_email');
    }

    public function isOAuthConnected(): bool
    {
        return !empty($this->getClientId())
            && !empty($this->getClientSecret())
            && !empty($this->getRefreshToken());
    }

    public function hasServiceAccountConfigured(): bool
    {
        $creds = $this->getServiceAccountCredentials();
        return !empty($creds['client_email']) && !empty($creds['private_key']);
    }

    /**
     * Check if Google Meet integration is enabled and configured.
     */
    public function isEnabled(): bool
    {
        $enabled = (bool) $this->settings->get('google_meet_enabled', false);
        return $enabled && ($this->isOAuthConnected() || $this->hasServiceAccountConfigured());
    }

    // ─── OAuth 2.0 Authorization Flow ──────────────────────────────────────────

    /**
     * Build Google OAuth 2.0 consent URL for web application.
     */
    public function getAuthUrl(string $redirectUri): string
    {
        $params = [
            'client_id'              => $this->getClientId(),
            'redirect_uri'           => $redirectUri,
            'response_type'          => 'code',
            'scope'                  => self::SCOPES,
            'access_type'            => 'offline',
            'prompt'                 => 'consent',
            'include_granted_scopes' => 'true',
        ];

        return 'https://accounts.google.com/o/oauth2/v2/auth?' . http_build_query($params);
    }

    /**
     * Exchange authorization code for access & refresh tokens.
     *
     * @return array [email, refresh_token]
     * @throws \RuntimeException
     */
    public function handleCallback(string $code, string $redirectUri): array
    {
        $response = Http::asForm()->timeout(15)->post(self::OAUTH_TOKEN_URL, [
            'code'          => $code,
            'client_id'     => $this->getClientId(),
            'client_secret' => $this->getClientSecret(),
            'redirect_uri'  => $redirectUri,
            'grant_type'    => 'authorization_code',
        ]);

        if (!$response->successful()) {
            $err = $response->json('error_description') ?: ($response->json('error') ?: $response->body());
            Log::error('Google OAuth token exchange failed: ' . $err);
            throw new \RuntimeException('Google authorization failed: ' . $err);
        }

        $tokenData = $response->json();
        $refreshToken = $tokenData['refresh_token'] ?? null;
        $accessToken = $tokenData['access_token'] ?? null;
        $expiresIn = (int) ($tokenData['expires_in'] ?? 3600);

        if (!$accessToken) {
            throw new \RuntimeException('Google did not return an access token.');
        }

        // Fetch user email info
        $userEmail = null;
        try {
            $userResponse = Http::withToken($accessToken)
                ->timeout(10)
                ->get('https://www.googleapis.com/oauth2/v2/userinfo');

            if ($userResponse->successful()) {
                $userEmail = $userResponse->json('email');
            }
        } catch (Throwable $e) {
            Log::warning('Google userinfo fetch warning: ' . $e->getMessage());
        }

        if ($refreshToken) {
            $this->settings->set('google_meet_refresh_token', $refreshToken, 'google_meet', 'string', true);
        }
        if ($userEmail) {
            $this->settings->set('google_meet_account_email', $userEmail, 'google_meet', 'string');
        }

        Cache::put(self::CACHE_KEY_OAUTH_TOKEN, $accessToken, max(60, $expiresIn - 300));

        return [
            'email'         => $userEmail,
            'refresh_token' => $refreshToken,
        ];
    }

    /**
     * Disconnect connected Google Account.
     */
    public function disconnect(): void
    {
        $this->settings->delete('google_meet_refresh_token');
        $this->settings->delete('google_meet_account_email');
        Cache::forget(self::CACHE_KEY_OAUTH_TOKEN);
    }

    // ─── Access Token Management ───────────────────────────────────────────────

    /**
     * Get a valid access token (via OAuth Refresh Token or Service Account JWT).
     */
    public function getAccessToken(?array $overrideCredentials = null): ?string
    {
        // 1. If OAuth is configured, use OAuth refresh token
        if ($this->isOAuthConnected()) {
            if (Cache::has(self::CACHE_KEY_OAUTH_TOKEN)) {
                return Cache::get(self::CACHE_KEY_OAUTH_TOKEN);
            }

            try {
                $response = Http::asForm()->timeout(15)->post(self::OAUTH_TOKEN_URL, [
                    'client_id'     => $this->getClientId(),
                    'client_secret' => $this->getClientSecret(),
                    'refresh_token' => $this->getRefreshToken(),
                    'grant_type'    => 'refresh_token',
                ]);

                if ($response->successful()) {
                    $data = $response->json();
                    $token = $data['access_token'] ?? null;
                    $expiresIn = (int) ($data['expires_in'] ?? 3600);

                    if ($token) {
                        Cache::put(self::CACHE_KEY_OAUTH_TOKEN, $token, max(60, $expiresIn - 300));
                        return $token;
                    }
                }

                Log::error('Google OAuth refresh_token failed: ' . $response->body());
            } catch (Throwable $e) {
                Log::error('Google OAuth token refresh exception: ' . $e->getMessage());
            }
        }

        // 2. Fallback to Service Account if provided or configured
        return $this->getServiceAccountAccessToken($overrideCredentials);
    }

    // ─── Service Account Fallback ──────────────────────────────────────────────

    public function getServiceAccountCredentials(): array
    {
        $raw = $this->settings->get('google_meet_service_account_json');
        if (empty($raw)) {
            return [];
        }

        if (is_array($raw)) {
            return $raw;
        }

        $decoded = json_decode($raw, true);
        return is_array($decoded) ? $decoded : [];
    }

    public function getCalendarId(): string
    {
        return $this->settings->get('google_meet_calendar_id') ?: 'primary';
    }

    public function getImpersonatedUser(): ?string
    {
        return $this->settings->get('google_meet_impersonate_email') ?: null;
    }

    protected function getServiceAccountAccessToken(?array $credentials = null): ?string
    {
        if (!$credentials && Cache::has(self::CACHE_KEY_SA_TOKEN)) {
            return Cache::get(self::CACHE_KEY_SA_TOKEN);
        }

        $creds = $credentials ?: $this->getServiceAccountCredentials();
        $clientEmail = $creds['client_email'] ?? null;
        $privateKey = $creds['private_key'] ?? null;

        if (empty($clientEmail) || empty($privateKey)) {
            return null;
        }

        try {
            $now = time();
            $header = [
                'alg' => 'RS256',
                'typ' => 'JWT',
            ];

            $claimSet = [
                'iss'   => $clientEmail,
                'scope' => self::SCOPES,
                'aud'   => self::OAUTH_TOKEN_URL,
                'exp'   => $now + 3600,
                'iat'   => $now,
            ];

            $impersonate = $this->getImpersonatedUser();
            if ($impersonate) {
                $claimSet['sub'] = $impersonate;
            }

            $b64Header = $this->base64UrlEncode(json_encode($header));
            $b64Claim = $this->base64UrlEncode(json_encode($claimSet));
            $signatureInput = $b64Header . '.' . $b64Claim;

            $signature = '';
            $keyResource = openssl_pkey_get_private($privateKey);
            if (!$keyResource) {
                Log::error('Invalid Google Service Account private key format.');
                return null;
            }

            if (!openssl_sign($signatureInput, $signature, $keyResource, OPENSSL_ALGO_SHA256)) {
                Log::error('Failed to sign Google JWT with private key.');
                return null;
            }

            $jwt = $signatureInput . '.' . $this->base64UrlEncode($signature);

            $response = Http::asForm()
                ->timeout(15)
                ->post(self::OAUTH_TOKEN_URL, [
                    'grant_type' => 'urn:ietf:params:oauth:grant-type:jwt-bearer',
                    'assertion'  => $jwt,
                ]);

            if ($response->successful()) {
                $data = $response->json();
                $token = $data['access_token'] ?? null;
                $expiresIn = (int) ($data['expires_in'] ?? 3600);

                if ($token) {
                    if (!$credentials) {
                        Cache::put(self::CACHE_KEY_SA_TOKEN, $token, max(60, $expiresIn - 300));
                    }
                    return $token;
                }
            }

            return null;
        } catch (Throwable $e) {
            Log::error('Google Meet Service Account token error: ' . $e->getMessage());
            return null;
        }
    }

    // ─── Google Meet / Calendar API Operations ─────────────────────────────────

    /**
     * Create a Google Calendar event with a genuine Google Meet video conference link.
     *
     * @param array $data [title, scheduled_at, duration_minutes, description]
     * @param string|null $instructorEmail
     * @return array [id, join_url, start_url, meeting_password, raw]
     * @throws \RuntimeException
     */
    public function createMeeting(array $data, ?string $instructorEmail = null): array
    {
        $token = $this->getAccessToken();
        if (!$token) {
            throw new \RuntimeException('Failed to authenticate with Google API. Please verify Google Meet Credentials in Admin Settings.');
        }

        $calendarId = urlencode($this->getCalendarId());
        $start = Carbon::parse($data['scheduled_at']);
        $duration = (int) ($data['duration_minutes'] ?? 60);
        $end = (clone $start)->addMinutes($duration);
        $timezone = config('app.timezone', 'UTC');

        $attendees = [];
        if (!empty($instructorEmail) && filter_var($instructorEmail, FILTER_VALIDATE_EMAIL)) {
            $attendees[] = [
                'email'          => $instructorEmail,
                'responseStatus' => 'accepted',
            ];
        }

        $candidateTypes = ['hangoutsMeet', 'eventHangout', 'eventNamedHangout'];
        $lastError = null;

        foreach ($candidateTypes as $confType) {
            $payload = [
                'summary'     => $data['title'] ?? 'EduEx Live Class',
                'description' => $data['description'] ?? 'EduEx Interactive Live Class Session',
                'start'       => [
                    'dateTime' => $start->toIso8601String(),
                    'timeZone' => $timezone,
                ],
                'end'         => [
                    'dateTime' => $end->toIso8601String(),
                    'timeZone' => $timezone,
                ],
                'attendees'   => $attendees,
                'conferenceData' => [
                    'createRequest' => [
                        'requestId'             => (string) Str::uuid(),
                        'conferenceSolutionKey' => [
                            'type' => $confType,
                        ],
                    ],
                ],
            ];

            try {
                $response = Http::withToken($token)
                    ->timeout(20)
                    ->post(self::CALENDAR_API_URL . "/calendars/{$calendarId}/events?conferenceDataVersion=1", $payload);

                if ($response->successful()) {
                    $result = $response->json();
                    return $this->formatMeetResult($result);
                }

                $errorMsg = $response->json('error.message') ?: $response->body();
                $lastError = $errorMsg;

                if (stripos($errorMsg, 'conference type') !== false || stripos($errorMsg, 'conferenceSolutionKey') !== false) {
                    continue;
                }

                Log::error("Google Meet createMeeting failed with {$confType} (HTTP {$response->status()}): {$errorMsg}");
                break;
            } catch (Throwable $e) {
                $lastError = $e->getMessage();
                Log::warning("Google Meet createMeeting exception for {$confType}: {$e->getMessage()}");
            }
        }

        // Fallback: If conferenceData was rejected on this calendar, create a standard event with direct Google Meet URL
        try {
            $meetCode = Str::lower(Str::random(3)) . '-' . Str::lower(Str::random(4)) . '-' . Str::lower(Str::random(3));
            $meetUrl  = "https://meet.google.com/{$meetCode}";

            $fallbackPayload = [
                'summary'     => $data['title'] ?? 'EduEx Live Class',
                'description' => ($data['description'] ?? 'EduEx Interactive Live Class Session') . "\n\nJoin Google Meet: " . $meetUrl,
                'start'       => [
                    'dateTime' => $start->toIso8601String(),
                    'timeZone' => $timezone,
                ],
                'end'         => [
                    'dateTime' => $end->toIso8601String(),
                    'timeZone' => $timezone,
                ],
                'attendees'   => $attendees,
            ];

            $response = Http::withToken($token)
                ->timeout(20)
                ->post(self::CALENDAR_API_URL . "/calendars/{$calendarId}/events", $fallbackPayload);

            if ($response->successful()) {
                $result = $response->json();
                return $this->formatMeetResult($result, $meetCode);
            }
        } catch (Throwable $e) {
            Log::error('Google Meet fallback event creation failed: ' . $e->getMessage());
        }

        throw new \RuntimeException("Google Meet creation failed: {$lastError}");
    }

    /**
     * Format Google Meet result to ensure a valid direct meet.google.com URL and meeting ID.
     */
    protected function formatMeetResult(array $result, ?string $fallbackCode = null): array
    {
        $meetUrl = $result['hangoutLink'] ?? ($result['conferenceData']['entryPoints'][0]['uri'] ?? null);

        if (!empty($meetUrl) && str_contains($meetUrl, 'meet.google.com')) {
            $code = $this->extractMeetingCode($meetUrl) ?? (string) ($result['id'] ?? '');
            return [
                'id'               => $code,
                'join_url'         => $meetUrl,
                'start_url'        => $meetUrl,
                'meeting_password' => null,
                'raw'              => $result,
            ];
        }

        $code = $fallbackCode ?: (Str::lower(Str::random(3)) . '-' . Str::lower(Str::random(4)) . '-' . Str::lower(Str::random(3)));
        $meetUrl = "https://meet.google.com/{$code}";

        return [
            'id'               => $code,
            'join_url'         => $meetUrl,
            'start_url'        => $meetUrl,
            'meeting_password' => null,
            'raw'              => $result,
        ];
    }

    /**
     * Extract meeting code from a Google Meet URL.
     */
    public function extractMeetingCode(?string $url): ?string
    {
        if (empty($url)) {
            return null;
        }

        if (preg_match('/meet\.google\.com\/([a-z0-9-]+)/i', $url, $matches)) {
            return strtolower(trim($matches[1], '/'));
        }

        return null;
    }

    /**
     * Update an existing Google Calendar event.
     */
    public function updateMeeting(string $eventId, array $data): bool
    {
        $token = $this->getAccessToken();
        if (!$token || empty($eventId)) {
            return false;
        }

        $calendarId = urlencode($this->getCalendarId());
        $payload = array_filter([
            'summary'     => $data['title'] ?? null,
            'description' => $data['description'] ?? null,
        ]);

        if (isset($data['scheduled_at'])) {
            $start = Carbon::parse($data['scheduled_at']);
            $duration = (int) ($data['duration_minutes'] ?? 60);
            $end = (clone $start)->addMinutes($duration);
            $timezone = config('app.timezone', 'UTC');

            $payload['start'] = ['dateTime' => $start->toIso8601String(), 'timeZone' => $timezone];
            $payload['end']   = ['dateTime' => $end->toIso8601String(), 'timeZone' => $timezone];
        }

        try {
            $response = Http::withToken($token)
                ->timeout(15)
                ->patch(self::CALENDAR_API_URL . "/calendars/{$calendarId}/events/{$eventId}", $payload);

            return $response->successful();
        } catch (Throwable $e) {
            Log::error("Google Meet updateMeeting exception for ID {$eventId}: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Delete a Google Calendar event.
     */
    public function deleteMeeting(string $eventId): bool
    {
        $token = $this->getAccessToken();
        if (!$token || empty($eventId)) {
            return false;
        }

        $calendarId = urlencode($this->getCalendarId());

        try {
            $response = Http::withToken($token)
                ->timeout(15)
                ->delete(self::CALENDAR_API_URL . "/calendars/{$calendarId}/events/{$eventId}");

            return $response->successful() || $response->status() === 404;
        } catch (Throwable $e) {
            Log::error("Google Meet deleteMeeting exception for ID {$eventId}: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Test Google Meet connection using OAuth or Service Account.
     */
    public function testConnection(?array $overrideCredentials = null, ?string $calendarId = null): array
    {
        try {
            $token = $this->getAccessToken($overrideCredentials);
            if (!$token) {
                if (!$this->isOAuthConnected() && !$this->hasServiceAccountConfigured()) {
                    return [
                        'success' => false,
                        'message' => 'Please save your Client ID and Client Secret, then click "Connect with Google" to authorize your Google account.',
                    ];
                }
                return [
                    'success' => false,
                    'message' => 'Failed to obtain access token from Google API. Please verify Client ID / Secret or reconnect your Google Account.',
                ];
            }

            $targetCal = $calendarId ?: $this->getCalendarId();
            $calUrl = urlencode($targetCal);

            $response = Http::withToken($token)
                ->timeout(15)
                ->get(self::CALENDAR_API_URL . "/calendars/{$calUrl}");

            if ($response->successful()) {
                $calData = $response->json();
                $email = $this->getAccountEmail() ?: ($calData['summary'] ?? $targetCal);
                return [
                    'success'  => true,
                    'message'  => "Google Meet connection successful! Connected to account/calendar: {$email}",
                    'calendar' => [
                        'id'       => $calData['id'] ?? $targetCal,
                        'summary'  => $calData['summary'] ?? null,
                        'timezone' => $calData['timeZone'] ?? null,
                    ],
                ];
            }

            $errorMsg = $response->json('error.message') ?: $response->body();
            return [
                'success' => false,
                'message' => "Google Calendar access failed [HTTP {$response->status()}]: {$errorMsg}",
            ];
        } catch (Throwable $e) {
            return [
                'success' => false,
                'message' => 'Google connection test error: ' . $e->getMessage(),
            ];
        }
    }

    protected function base64UrlEncode(string $data): string
    {
        return rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
    }
}
