<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\RoleRequest;
use App\Services\RoleService;
use Devrabiul\ToastMagic\Facades\ToastMagic;
use Exception;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Spatie\Permission\Models\Role;

/**
 * RoleController
 *
 * Handles management of roles and their granular permissions.
 *
 * @package App\Http\Controllers\Admin
 */
class RoleController extends Controller
{
    public function __construct(private RoleService $roleService)
    {
    }

    /**
     * Display a listing of all roles.
     */
    public function index(): View
    {
        $roles = $this->roleService->getAllRoles(15);

        return view('admin.roles.index', compact('roles'));
    }

    /**
     * Show the form for creating a new role.
     */
    public function create(): View
    {
        $groupedPermissions = $this->roleService->getGroupedPermissions();

        return view('admin.roles.create', compact('groupedPermissions'));
    }

    /**
     * Store a newly created role in storage.
     */
    public function store(RoleRequest $request): RedirectResponse
    {
        try {
            $this->roleService->createRole($request->validated());
            ToastMagic::success('Role created successfully with assigned permissions.');
            return redirect()->route('admin.roles.index');
        } catch (Exception $e) {
            ToastMagic::error($e->getMessage());
            return back()->withInput();
        }
    }

    /**
     * Show the form for editing the specified role.
     */
    public function edit(Role $role): View
    {
        $groupedPermissions = $this->roleService->getGroupedPermissions();
        $rolePermissions = $role->permissions()->pluck('name')->toArray();
        $isSystemRole = $this->roleService->isSystemRole($role);

        return view('admin.roles.edit', compact('role', 'groupedPermissions', 'rolePermissions', 'isSystemRole'));
    }

    /**
     * Update the specified role in storage.
     */
    public function update(RoleRequest $request, Role $role): RedirectResponse
    {
        try {
            $this->roleService->updateRole($role, $request->validated());
            ToastMagic::success('Role and permissions updated successfully.');
            return redirect()->route('admin.roles.index');
        } catch (Exception $e) {
            ToastMagic::error($e->getMessage());
            return back()->withInput();
        }
    }

    /**
     * Remove the specified role from storage.
     */
    public function destroy(Role $role): RedirectResponse
    {
        try {
            $this->roleService->deleteRole($role);
            ToastMagic::success('Role deleted successfully.');
        } catch (Exception $e) {
            ToastMagic::error($e->getMessage());
        }

        return redirect()->route('admin.roles.index');
    }
}
