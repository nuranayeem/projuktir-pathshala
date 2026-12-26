<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StaffRequest;
use App\Models\User;
use App\Services\RoleService;
use App\Services\StaffService;
use Devrabiul\ToastMagic\Facades\ToastMagic;
use Exception;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

/**
 * StaffController
 *
 * Handles staff member onboarding, updates, role assignment, and management.
 *
 * @package App\Http\Controllers\Admin
 */
class StaffController extends Controller
{
    public function __construct(
        private StaffService $staffService,
        private RoleService $roleService
    ) {
    }

    /**
     * Display a listing of staff members.
     */
    public function index(Request $request): View
    {
        $filters = [
            'search' => $request->get('search'),
            'role' => $request->get('role'),
            'is_approved' => $request->get('is_approved'),
        ];

        $staffMembers = $this->staffService->getAllStaff($filters, 15);
        $roles = $this->roleService->getStaffAssignableRoles();

        return view('admin.staff.index', compact('staffMembers', 'roles', 'filters'));
    }

    /**
     * Show the form for creating a new staff member.
     */
    public function create(): View
    {
        $roles = $this->roleService->getStaffAssignableRoles();

        return view('admin.staff.create', compact('roles'));
    }

    /**
     * Store a newly created staff member in storage.
     */
    public function store(StaffRequest $request): RedirectResponse
    {
        try {
            $this->staffService->createStaff(
                $request->validated(),
                $request->file('profile_photo')
            );

            ToastMagic::success('Staff member created and role assigned successfully.');
            return redirect()->route('admin.staff.index');
        } catch (Exception $e) {
            ToastMagic::error($e->getMessage());
            return back()->withInput();
        }
    }

    /**
     * Show the form for editing the specified staff member.
     */
    public function edit(User $staff): View|RedirectResponse
    {
        if ($staff->role !== 'admin') {
            ToastMagic::error('The selected user is not a staff member.');
            return redirect()->route('admin.staff.index');
        }

        $roles = $this->roleService->getStaffAssignableRoles();
        $currentRole = $staff->roles->first()?->name ?? 'staff';

        return view('admin.staff.edit', compact('staff', 'roles', 'currentRole'));
    }

    /**
     * Update the specified staff member in storage.
     */
    public function update(StaffRequest $request, User $staff): RedirectResponse
    {
        try {
            $this->staffService->updateStaff(
                $staff,
                $request->validated(),
                $request->file('profile_photo'),
                $request->user()
            );

            ToastMagic::success('Staff member details updated successfully.');
            return redirect()->route('admin.staff.index');
        } catch (Exception $e) {
            ToastMagic::error($e->getMessage());
            return back()->withInput();
        }
    }

    /**
     * Remove the specified staff member from storage.
     */
    public function destroy(Request $request, User $staff): RedirectResponse
    {
        try {
            $this->staffService->deleteStaff($staff, $request->user());
            ToastMagic::success('Staff account deleted successfully.');
        } catch (Exception $e) {
            ToastMagic::error($e->getMessage());
        }

        return redirect()->route('admin.staff.index');
    }
}
