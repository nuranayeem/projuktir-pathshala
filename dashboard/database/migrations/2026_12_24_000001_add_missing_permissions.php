<?php

use App\Services\RoleService;
use Illuminate\Database\Migrations\Migration;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

/* EduEx 3.0.1 asks for the permissions of the support tickets but never makes them, so the page was an
   error 500 and not in the menu. This makes every permission of its own list that is missing. */
return new class extends Migration
{
    public function up(): void
    {
        $names = collect(app(RoleService::class)->getGroupedPermissions())->flatMap(fn ($group) => array_keys($group));
        $missing = $names->diff(Permission::where('guard_name', 'web')->pluck('name'));

        foreach ($missing as $name) {
            Permission::create(['name' => $name, 'guard_name' => 'web']);
        }
        Role::whereIn('name', ['admin', 'super-admin'])->where('guard_name', 'web')->get()
            ->each(fn (Role $role) => $role->givePermissionTo($missing->all()));

        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }

    public function down(): void
    {
        // They belong to the dashboard: nothing to take back
    }
};
