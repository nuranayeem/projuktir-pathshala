<?php

namespace App\Services;

use App\Events\BackupCreatedEvent;
use App\Events\BackupDeletedEvent;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Spatie\Backup\BackupDestination\Backup;
use Spatie\Backup\BackupDestination\BackupDestination;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Throwable;

/**
 * BackupService
 *
 * Handles all business logic for managing database and file backups via Spatie Laravel Backup.
 *
 * @package App\Services
 */
class BackupService
{
    public function __construct(
        protected SettingsRepository $settingsRepository
    ) {
    }

    /**
     * Get the configured backup destination instance.
     */
    public function getBackupDestination(?string $disk = null): BackupDestination
    {
        $diskName = $disk ?? config('backup.backup.destination.disks.0', 'local');
        $backupName = config('backup.backup.name', config('app.name', 'Eduex'));

        return BackupDestination::create($diskName, $backupName);
    }

    /**
     * Get list of all available backups formatted for display.
     *
     * @return \Illuminate\Support\Collection
     */
    public function getBackupsList(): Collection
    {
        try {
            $destination = $this->getBackupDestination();
            $destination->fresh();

            return $destination->backups()
                ->map(function (Backup $backup) use ($destination) {
                    $fileName = basename($backup->path());
                    $sizeBytes = $backup->sizeInBytes();
                    $date = $backup->date();

                    return (object) [
                        'file_name' => $fileName,
                        'path' => $backup->path(),
                        'disk' => $destination->diskName(),
                        'size_bytes' => $sizeBytes,
                        'size_formatted' => $this->formatBytes($sizeBytes),
                        'date' => $date,
                        'date_formatted' => $date ? $date->format('M d, Y · h:i A') : 'N/A',
                        'age_human' => $date ? $date->diffForHumans() : 'N/A',
                        'exists' => $backup->exists(),
                    ];
                })
                ->sortByDesc('date')
                ->values();
        } catch (Throwable $e) {
            Log::error('Failed to retrieve backups list: ' . $e->getMessage(), ['trace' => $e->getTraceAsString()]);
            return collect();
        }
    }

    /**
     * Get overview statistics and health metrics for the backup dashboard.
     */
    public function getOverviewStats(): array
    {
        $destination = $this->getBackupDestination();
        $destination->fresh();
        $backups = $this->getBackupsList();
        $settings = $this->getSettings();

        $totalSizeBytes = $destination->usedStorage();
        $newest = $destination->newestBackup();

        $dumpBinaryPath = $settings['dump_binary_path'] ?? config('database.connections.mysql.dump.dump_binary_path') ?? $this->detectDumpBinaryPath();
        $dumpBinaryExists = !empty($dumpBinaryPath) && (File::exists(rtrim($dumpBinaryPath, '/') . '/mysqldump') || File::exists($dumpBinaryPath));

        return [
            'total_backups' => $backups->count(),
            'total_size_bytes' => $totalSizeBytes,
            'total_size_formatted' => $this->formatBytes($totalSizeBytes),
            'newest_backup' => $newest ? [
                'file_name' => basename($newest->path()),
                'date_formatted' => $newest->date()->format('M d, Y · h:i A'),
                'age_human' => $newest->date()->diffForHumans(),
                'size_formatted' => $this->formatBytes($newest->sizeInBytes()),
            ] : null,
            'is_reachable' => $destination->isReachable(),
            'disk_name' => $destination->diskName(),
            'app_name' => config('backup.backup.name', config('app.name', 'Eduex')),
            'db_name' => config('database.connections.mysql.database', env('DB_DATABASE', 'N/A')),
            'db_connection' => config('database.default', 'mysql'),
            'dump_binary_path' => $dumpBinaryPath,
            'dump_binary_exists' => $dumpBinaryExists,
            'settings' => $settings,
        ];
    }

    /**
     * Run a backup with specified type (db, files, or full).
     */
    public function createBackup(string $type = 'db'): array
    {
        $settings = $this->getSettings();
        $params = [];

        if ($type === 'db') {
            $params['--only-db'] = true;
        } elseif ($type === 'files') {
            $params['--only-files'] = true;
        }

        // Configure notifications if enabled
        if (empty($settings['notification_email']) || empty($settings['notify_on_success'])) {
            $params['--disable-notifications'] = true;
        }

        try {
            // Check if mysqldump path is needed and configure runtime if set
            if (!empty($settings['dump_binary_path'])) {
                config(['database.connections.mysql.dump.dump_binary_path' => $settings['dump_binary_path']]);
            }

            // Increase execution time limit for large archives
            @set_time_limit(600);

            $exitCode = Artisan::call('backup:run', $params);
            $output = Artisan::output();

            $success = ($exitCode === 0);
            $statusMessage = $success
                ? 'Backup completed successfully.'
                : 'Backup execution finished with warnings or errors. Check log output for details.';

            $this->updateLastBackupStatus($success ? 'success' : 'failed', $statusMessage);

            if ($success) {
                $destination = $this->getBackupDestination();
                $destination->fresh();
                $newest = $destination->newestBackup();

                event(new BackupCreatedEvent(
                    type: $type,
                    disk: $destination->diskName(),
                    filePath: $newest?->path(),
                    sizeBytes: $newest?->sizeInBytes()
                ));
            }

            return [
                'success' => $success,
                'message' => $statusMessage,
                'output' => $output,
            ];
        } catch (Throwable $e) {
            $errorMessage = $e->getMessage();
            Log::error('Backup creation failed: ' . $errorMessage, ['trace' => $e->getTraceAsString()]);

            $this->updateLastBackupStatus('failed', $errorMessage);

            return [
                'success' => false,
                'message' => 'Backup failed: ' . $errorMessage,
                'output' => $errorMessage,
            ];
        }
    }

    /**
     * Run backup cleanup to remove old archives according to policy.
     */
    public function cleanBackups(): array
    {
        try {
            $exitCode = Artisan::call('backup:clean');
            $output = Artisan::output();

            return [
                'success' => ($exitCode === 0),
                'message' => ($exitCode === 0)
                    ? 'Old backups cleaned up successfully according to retention policy.'
                    : 'Cleanup completed with warnings.',
                'output' => $output,
            ];
        } catch (Throwable $e) {
            Log::error('Backup cleanup failed: ' . $e->getMessage());

            return [
                'success' => false,
                'message' => 'Cleanup failed: ' . $e->getMessage(),
                'output' => $e->getMessage(),
            ];
        }
    }

    /**
     * Download a specific backup file.
     */
    public function downloadBackup(string $fileName): StreamedResponse
    {
        $safeFileName = basename($fileName);
        $destination = $this->getBackupDestination();
        $disk = Storage::disk($destination->diskName());

        $matchingBackup = $destination->backups()->first(function (Backup $backup) use ($safeFileName) {
            return basename($backup->path()) === $safeFileName;
        });

        if (!$matchingBackup || !$disk->exists($matchingBackup->path())) {
            abort(404, 'The requested backup file was not found.');
        }

        return $disk->download($matchingBackup->path(), $safeFileName, [
            'Content-Type' => 'application/zip',
        ]);
    }

    /**
     * Delete a specific backup file.
     */
    public function deleteBackup(string $fileName): bool
    {
        $safeFileName = basename($fileName);
        $destination = $this->getBackupDestination();

        $matchingBackup = $destination->backups()->first(function (Backup $backup) use ($safeFileName) {
            return basename($backup->path()) === $safeFileName;
        });

        if (!$matchingBackup) {
            return false;
        }

        $matchingBackup->delete();
        $isDeleted = !$matchingBackup->exists();

        if ($isDeleted) {
            event(new BackupDeletedEvent($safeFileName, $destination->diskName()));
        }

        return $isDeleted;
    }

    /**
     * Get backup settings from platform settings.
     */
    public function getSettings(): array
    {
        $defaults = [
            'auto_backup_enabled' => false,
            'frequency' => 'daily',
            'backup_type' => 'db',
            'auto_cleanup_enabled' => true,
            'notification_email' => config('mail.from.address'),
            'notify_on_success' => false,
            'notify_on_failure' => true,
            'dump_binary_path' => env('DB_DUMP_BINARY_PATH', $this->detectDumpBinaryPath() ?? ''),
            'last_backup_at' => null,
            'last_backup_status' => null,
            'last_backup_message' => null,
        ];

        $stored = $this->settingsRepository->get('backup.settings', []);

        return array_merge($defaults, is_array($stored) ? $stored : []);
    }

    /**
     * Update backup configuration in platform settings.
     */
    public function updateSettings(array $data): void
    {
        $current = $this->getSettings();
        $updated = array_merge($current, $data);

        $this->settingsRepository->set(
            'backup.settings',
            $updated,
            'backup',
            'array'
        );
    }

    /**
     * Update the last backup timestamp and status.
     */
    protected function updateLastBackupStatus(string $status, string $message): void
    {
        $settings = $this->getSettings();
        $settings['last_backup_at'] = now()->toDateTimeString();
        $settings['last_backup_status'] = $status;
        $settings['last_backup_message'] = $message;

        $this->settingsRepository->set(
            'backup.settings',
            $settings,
            'backup',
            'array'
        );
    }

    /**
     * Automatically detect mysqldump / mariadb-dump path on common host configurations.
     */
    public function detectDumpBinaryPath(): ?string
    {
        $candidates = [
            '/usr/local/Cellar/mysql-client/9.4.0/bin',
            '/usr/local/mysql/bin',
            '/Applications/XAMPP/xamppfiles/bin',
            '/opt/homebrew/bin',
            '/usr/local/bin',
            '/usr/bin',
        ];

        foreach ($candidates as $path) {
            if (File::exists($path . '/mysqldump') || File::exists($path . '/mariadb-dump')) {
                return $path;
            }
        }

        return null;
    }

    /**
     * Format bytes into human readable format.
     */
    public function formatBytes(?int $bytes, int $precision = 2): string
    {
        if ($bytes === null || $bytes <= 0) {
            return '0 B';
        }

        $units = ['B', 'KB', 'MB', 'GB', 'TB'];
        $base = log($bytes, 1024);
        $floor = (int) floor($base);

        return round(pow(1024, $base - $floor), $precision) . ' ' . ($units[$floor] ?? 'B');
    }
}
