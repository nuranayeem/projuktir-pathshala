<?php

use App\Services\BackupService;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Send live class reminder notifications every 5 minutes
Schedule::command('live-classes:send-reminders')->everyFiveMinutes();

// Automated platform backup according to admin settings
Schedule::call(function () {
    $backupService = app(BackupService::class);
    $settings = $backupService->getSettings();

    if (!empty($settings['auto_backup_enabled'])) {
        $backupService->createBackup($settings['backup_type'] ?? 'db');
    }
})->dailyAt('01:00')->name('automated-platform-backup')->when(function () {
    $settings = app(BackupService::class)->getSettings();
    if (empty($settings['auto_backup_enabled'])) {
        return false;
    }
    $freq = $settings['frequency'] ?? 'daily';
    if ($freq === 'weekly') {
        return now()->isSunday();
    }
    if ($freq === 'monthly') {
        return now()->isFirstOfMonth();
    }
    return true;
});

// Automated cleanup of old backups according to retention policy
Schedule::call(function () {
    $backupService = app(BackupService::class);
    $settings = $backupService->getSettings();

    if (!empty($settings['auto_cleanup_enabled'])) {
        $backupService->cleanBackups();
    }
})->dailyAt('02:00')->name('automated-backup-cleanup')->when(function () {
    $settings = app(BackupService::class)->getSettings();
    return !empty($settings['auto_cleanup_enabled']);
});
