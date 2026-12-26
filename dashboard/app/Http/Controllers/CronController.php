<?php

namespace App\Http\Controllers;

use App\Services\BackupService;
use App\Services\SettingsRepository;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Log;

/**
 * Cron Controller
 *
 * Handles execution of Laravel's scheduled tasks and direct automated backups via web route.
 * Secured by a secret cron key.
 *
 * @package App\Http\Controllers
 */
class CronController extends Controller
{
    public function __construct(protected SettingsRepository $settings)
    {
    }

    /**
     * Run the Laravel scheduler (executes all scheduled tasks due).
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function run(Request $request)
    {
        if (!$this->isAuthorized($request)) {
            return response()->json([
                'status' => 'error',
                'message' => 'Unauthorized. Invalid cron key.'
            ], 403);
        }

        $timestamp = date('Y-m-d H:i:s');
        $logFile = storage_path('logs/cron.log');

        try {
            $exitCode = Artisan::call('schedule:run');
            $outputStr = Artisan::output();
        } catch (\Throwable $e) {
            $exitCode = 1;
            $outputStr = $e->getMessage() . "\n" . $e->getTraceAsString();
        }

        // Format log entry
        $logEntry = "[{$timestamp}] (Web Route Scheduler) Exit Code: {$exitCode}\n";
        if (!empty($outputStr) && trim($outputStr) !== 'No scheduled commands are ready to run.') {
            $logEntry .= "Output: {$outputStr}\n";
        }
        $logEntry .= str_repeat('-', 60) . "\n";

        // Maintain log file size under 512KB
        if (file_exists($logFile) && filesize($logFile) > 512000) {
            $lines = file($logFile);
            $lines = array_slice($lines, -200); // Keep last 200 lines
            file_put_contents($logFile, implode('', $lines));
        }

        file_put_contents($logFile, $logEntry, FILE_APPEND);

        // Record last cron run timestamp for admin panel
        $statusFile = storage_path('app/cron_last_run.json');
        $statusData = json_encode([
            'last_run'  => $timestamp,
            'exit_code' => $exitCode,
            'project_root' => base_path(),
            'trigger' => 'web_route',
        ]);
        file_put_contents($statusFile, $statusData);

        return response()->json([
            'status' => $exitCode === 0 ? 'success' : 'error',
            'exit_code' => $exitCode,
            'output' => $outputStr,
        ]);
    }

    /**
     * Run automated backup directly via web URL (ideal for shared hosting cron jobs).
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function backup(Request $request)
    {
        if (!$this->isAuthorized($request)) {
            return response()->json([
                'status' => 'error',
                'message' => 'Unauthorized. Invalid cron key.'
            ], 403);
        }

        $type = $request->query('type', 'db');
        if (!in_array($type, ['db', 'files', 'full'])) {
            $type = 'db';
        }

        /** @var BackupService $backupService */
        $backupService = app(BackupService::class);
        $result = $backupService->createBackup($type);

        $timestamp = date('Y-m-d H:i:s');
        $logFile = storage_path('logs/cron.log');
        $logEntry = "[{$timestamp}] (Web Route Direct Backup: {$type}) Success: " . ($result['success'] ? 'YES' : 'NO') . " | {$result['message']}\n";
        $logEntry .= str_repeat('-', 60) . "\n";
        @file_put_contents($logFile, $logEntry, FILE_APPEND);

        return response()->json([
            'status' => $result['success'] ? 'success' : 'error',
            'type' => $type,
            'message' => $result['message'],
            'output' => $result['output'] ?? '',
            'timestamp' => $timestamp,
        ]);
    }

    /**
     * Validate the provided cron secret key.
     */
    protected function isAuthorized(Request $request): bool
    {
        $configuredKey = $this->settings->get('cron_key');
        $providedKey = $request->query('key') ?: $request->query('cron_key');

        // Check key if configured in DB
        if (!empty($configuredKey)) {
            return $providedKey === $configuredKey;
        }

        // Fallback to .env CRON_KEY
        $envKey = env('CRON_KEY');
        if (!empty($envKey)) {
            return $providedKey === $envKey;
        }

        return false;
    }
}
