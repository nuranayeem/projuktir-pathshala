<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\CreateBackupRequest;
use App\Http\Requests\Admin\UpdateBackupSettingsRequest;
use App\Services\BackupService;
use Devrabiul\ToastMagic\Facades\ToastMagic;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Throwable;

/**
 * BackupController
 *
 * Handles admin backup management: overview stats, creating backups,
 * downloading archives, deleting files, running cleanups, and automated scheduling.
 *
 * @package App\Http\Controllers\Admin
 */
class BackupController extends Controller
{
    public function __construct(
        protected BackupService $backupService,
        protected \App\Services\SettingsRepository $settingsRepository
    ) {
    }

    /**
     * Display the backup dashboard and management interface.
     */
    public function index(): View
    {
        $stats = $this->backupService->getOverviewStats();
        $backups = $this->backupService->getBackupsList();
        $settings = $this->backupService->getSettings();

        // Get or generate cron key for shared hosting webhook
        $cronKey = $this->settingsRepository->get('cron_key');
        if (empty($cronKey)) {
            $cronKey = bin2hex(random_bytes(16));
            $this->settingsRepository->set('cron_key', $cronKey, 'live_class', 'string');
        }

        return view('admin.backups.index', compact('stats', 'backups', 'settings', 'cronKey'));
    }

    /**
     * Trigger a new manual backup.
     */
    public function create(CreateBackupRequest $request): RedirectResponse
    {
        try {
            $type = $request->validated('backup_type', 'db');
            $result = $this->backupService->createBackup($type);

            if ($result['success']) {
                ToastMagic::success($result['message']);
            } else {
                ToastMagic::error($result['message']);
            }
        } catch (Throwable $e) {
            ToastMagic::error('Backup creation failed: ' . $e->getMessage());
        }

        return redirect()->route('admin.backups.index');
    }

    /**
     * Download a specific backup archive.
     */
    public function download(string $file): StreamedResponse
    {
        return $this->backupService->downloadBackup($file);
    }

    /**
     * Delete a specific backup archive.
     */
    public function destroy(string $file): RedirectResponse
    {
        try {
            $deleted = $this->backupService->deleteBackup($file);

            if ($deleted) {
                ToastMagic::success('Backup archive deleted successfully.');
            } else {
                ToastMagic::error('Failed to delete backup or file not found.');
            }
        } catch (Throwable $e) {
            ToastMagic::error('Error deleting backup: ' . $e->getMessage());
        }

        return redirect()->route('admin.backups.index');
    }

    /**
     * Run backup cleanup to remove old archives according to policy.
     */
    public function clean(): RedirectResponse
    {
        try {
            $result = $this->backupService->cleanBackups();

            if ($result['success']) {
                ToastMagic::success($result['message']);
            } else {
                ToastMagic::error($result['message']);
            }
        } catch (Throwable $e) {
            ToastMagic::error('Cleanup process failed: ' . $e->getMessage());
        }

        return redirect()->route('admin.backups.index');
    }

    /**
     * Update backup scheduling and notification settings.
     */
    public function updateSettings(UpdateBackupSettingsRequest $request): RedirectResponse
    {
        try {
            $this->backupService->updateSettings($request->validated());
            ToastMagic::success('Backup settings and schedule updated successfully.');
        } catch (Throwable $e) {
            ToastMagic::error('Failed to save settings: ' . $e->getMessage());
        }

        return redirect()->route('admin.backups.index');
    }
}
