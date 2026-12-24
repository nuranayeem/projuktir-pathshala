<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 1. Seed Platform Settings
        $settings = [
            [
                'key' => 'attendance_enabled',
                'group' => 'attendance',
                'type' => 'boolean',
                'payload' => json_encode(['data' => true]),
            ],
            [
                'key' => 'attendance_allowed_time',
                'group' => 'attendance',
                'type' => 'integer',
                'payload' => json_encode(['data' => 10]),
            ],
            [
                'key' => 'attendance_delay_time',
                'group' => 'attendance',
                'type' => 'integer',
                'payload' => json_encode(['data' => 20]),
            ],
            [
                'key' => 'attendance_instructor_can_edit',
                'group' => 'attendance',
                'type' => 'boolean',
                'payload' => json_encode(['data' => true]),
            ],
        ];

        foreach ($settings as $setting) {
            DB::table('platform_settings')->updateOrInsert(
                ['key' => $setting['key']],
                [
                    'group'        => $setting['group'],
                    'type'         => $setting['type'],
                    'payload'      => $setting['payload'],
                    'is_encrypted' => 0,
                    'created_at'   => now(),
                    'updated_at'   => now(),
                ]
            );
        }

        // 2. Seed Permissions
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        $permissions = [
            'attendance.view',
            'attendance.manage',
            'attendance.settings',
        ];

        foreach ($permissions as $name) {
            Permission::firstOrCreate(['name' => $name, 'guard_name' => 'web']);
        }

        // Assign to super-admin & admin
        foreach (['super-admin', 'admin'] as $roleName) {
            $role = Role::where('name', $roleName)->first();
            if ($role) {
                $role->givePermissionTo($permissions);
            }
        }

        // Assign attendance.view and attendance.manage to instructor if role exists
        $instructorRole = Role::where('name', 'instructor')->first();
        if ($instructorRole) {
            $instructorRole->givePermissionTo(['attendance.view', 'attendance.manage']);
        }

        app()[PermissionRegistrar::class]->forgetCachedPermissions();
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::table('platform_settings')->where('group', 'attendance')->delete();
        Permission::whereIn('name', ['attendance.view', 'attendance.manage', 'attendance.settings'])->delete();
        app()[PermissionRegistrar::class]->forgetCachedPermissions();
    }
};

