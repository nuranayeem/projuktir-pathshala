<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $existing = DB::table('platform_settings')->where('key', 'backup.settings')->first();

        if (!$existing) {
            DB::table('platform_settings')->insert([
                'group' => 'backup',
                'key' => 'backup.settings',
                'type' => 'array',
                'payload' => json_encode([
                    'data' => [
                        'auto_backup_enabled' => false,
                        'frequency' => 'daily',
                        'backup_type' => 'db',
                        'auto_cleanup_enabled' => true,
                        'notification_email' => null,
                        'notify_on_success' => false,
                        'notify_on_failure' => true,
                        'dump_binary_path' => env('DB_DUMP_BINARY_PATH', ''),
                        'last_backup_at' => null,
                        'last_backup_status' => null,
                        'last_backup_message' => null,
                    ]
                ]),
                'is_encrypted' => 0,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::table('platform_settings')->where('key', 'backup.settings')->delete();
    }
};
