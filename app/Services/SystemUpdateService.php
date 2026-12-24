<?php

namespace App\Services;

use Database\Seeders\VersionUpdateSeeder;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Throwable;

/**
 * System Update Service
 *
 * Handles version checking and running system updates.
 *
 * @package App\Services
 */
class SystemUpdateService
{
    /**
     * Get the current installed system version.
     *
     * @return string
     */
    public function getCurrentVersion(): string
    {
        try {
            $setting = DB::table('platform_settings')
                ->where('group', 'general')
                ->where('key', 'system_version')
                ->first();

            if (!$setting) {
                $setting = DB::table('platform_settings')
                    ->where('key', 'system_version')
                    ->first();
            }

            if ($setting && !empty($setting->payload)) {
                $decoded = json_decode($setting->payload, true);
                if (is_string($decoded) && trim($decoded) !== '') {
                    return trim($decoded);
                }
            }
        } catch (Throwable $e) {
            // In case table or connection error occurs
        }

        return '1.0.0';
    }

    /**
     * Get the latest available system version.
     *
     * @return string
     */
    public function getAvailableVersion(): string
    {
        if (class_exists(VersionUpdateSeeder::class) && defined(VersionUpdateSeeder::class . '::NEW_VERSION')) {
            return VersionUpdateSeeder::NEW_VERSION;
        }

        return '1.0.0';
    }

    /**
     * Check if a newer version update is available.
     *
     * @return bool
     */
    public function isUpdateAvailable(): bool
    {
        $current = $this->getCurrentVersion();
        $available = $this->getAvailableVersion();

        return version_compare($available, $current, '>');
    }

    /**
     * Run the system update process.
     *
     * @return array
     */
    public function runUpdate(): array
    {
        // 1. Run Migrations
        Artisan::call('migrate', ['--force' => true]);

        // 2. Run Version Seeder
        Artisan::call('db:seed', ['--class' => 'VersionUpdateSeeder', '--force' => true]);
        $output = Artisan::output();

        // 3. Run Storage Link
        if (function_exists('ensure_storage_link')) {
            ensure_storage_link();
        }

        return [
            'success' => true,
            'version' => $this->getAvailableVersion(),
            'output' => $output,
        ];
    }
}
