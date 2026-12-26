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
        $setting = DB::table('platform_settings')->where('key', 'branding.assets')->first();

        if ($setting) {
            $payload = json_decode($setting->payload, true) ?? [];
            if (isset($payload['data']) && is_array($payload['data'])) {
                if (!array_key_exists('og_image_path', $payload['data'])) {
                    $payload['data']['og_image_path'] = null;
                    DB::table('platform_settings')
                        ->where('key', 'branding.assets')
                        ->update([
                            'payload' => json_encode($payload),
                            'updated_at' => now(),
                        ]);
                }
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $setting = DB::table('platform_settings')->where('key', 'branding.assets')->first();

        if ($setting) {
            $payload = json_decode($setting->payload, true) ?? [];
            if (isset($payload['data']) && is_array($payload['data']) && array_key_exists('og_image_path', $payload['data'])) {
                unset($payload['data']['og_image_path']);
                DB::table('platform_settings')
                    ->where('key', 'branding.assets')
                    ->update([
                        'payload' => json_encode($payload),
                        'updated_at' => now(),
                    ]);
            }
        }
    }
};
