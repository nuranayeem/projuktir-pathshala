<?php

namespace App\Services;

use App\Models\User;
use Exception;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Spatie\Permission\Models\Role;

class StaffService
{
    public function __construct(private FileUploadService $fileUploadService)
    {
    }

    /**
     * Get paginated staff members list with filters.
     */
    public function getAllStaff(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        $query = User::query()
            ->where('role', 'admin')
            ->with('roles');

        if (!empty($filters['search'])) {
            $search = trim($filters['search']);
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        if (!empty($filters['role'])) {
            $roleName = $filters['role'];
            $query->whereHas('roles', function ($q) use ($roleName) {
                $q->where('name', $roleName);
            });
        }

        if (isset($filters['is_approved']) && $filters['is_approved'] !== '') {
            $query->where('is_approved', (bool) $filters['is_approved']);
        }

        return $query->latest('id')->paginate($perPage)->withQueryString();
    }

    /**
     * Create a new staff account.
     */
    public function createStaff(array $data, ?UploadedFile $photo = null): User
    {
        $photoPath = null;
        if ($photo) {
            $photoPath = $this->fileUploadService->uploadProfilePhoto($photo, 'admins/photos');
        }

        $staff = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'role' => 'admin',
            'phone' => $data['phone'] ?? null,
            'bio' => $data['bio'] ?? null,
            'profile_photo' => $photoPath,
            'is_approved' => true,
            'email_verified_at' => now(),
        ]);

        if (!empty($data['role_name'])) {
            $role = Role::where('name', $data['role_name'])->first();
            if ($role) {
                $staff->assignRole($role);
            }
        }

        return $staff;
    }

    /**
     * Update an existing staff member.
     *
     * @throws Exception
     */
    public function updateStaff(User $staff, array $data, ?UploadedFile $photo = null, ?User $currentUser = null): User
    {
        // Safety: Ensure user being updated is actually an admin/staff
        if ($staff->role !== 'admin') {
            throw new Exception("The user is not an administrative staff member.");
        }

        // Safety: Prevent non-super-admin from editing a super-admin
        if ($staff->hasRole('super-admin') && $currentUser && !$currentUser->hasRole('super-admin')) {
            throw new Exception("Only a Super Admin can modify another Super Admin's account.");
        }

        // Update photo if provided
        if ($photo) {
            $newPhotoPath = $this->fileUploadService->uploadProfilePhoto($photo, 'admins/photos');

            if ($staff->profile_photo && Storage::disk('public')->exists($staff->profile_photo)) {
                Storage::disk('public')->delete($staff->profile_photo);
            }

            $staff->profile_photo = $newPhotoPath;
        }

        $staff->name = $data['name'];
        $staff->email = $data['email'];
        $staff->phone = $data['phone'] ?? null;
        $staff->bio = $data['bio'] ?? null;

        if (isset($data['is_approved'])) {
            // Cannot deactivate the only active super-admin or self
            if ($currentUser && $currentUser->id === $staff->id && !$data['is_approved']) {
                throw new Exception("You cannot deactivate your own account.");
            }
            $staff->is_approved = (bool) $data['is_approved'];
        }

        if (!empty($data['password'])) {
            $staff->password = Hash::make($data['password']);
        }

        $staff->save();

        // Update Spatie Role if provided
        if (!empty($data['role_name'])) {
            // Safety check: Prevent removing super-admin if it's the only one left
            if ($staff->hasRole('super-admin') && $data['role_name'] !== 'super-admin') {
                $superAdminCount = User::role('super-admin')->where('role', 'admin')->count();
                if ($superAdminCount <= 1) {
                    throw new Exception("Cannot remove the Super Admin role from the last remaining Super Admin.");
                }
            }

            $staff->syncRoles([$data['role_name']]);
        }

        return $staff;
    }

    /**
     * Delete a staff account with safety checks.
     *
     * @throws Exception
     */
    public function deleteStaff(User $staff, User $currentUser): bool
    {
        if ($staff->id === $currentUser->id) {
            throw new Exception("You cannot delete your own account.");
        }

        if ($staff->hasRole('super-admin')) {
            $superAdminCount = User::role('super-admin')->where('role', 'admin')->count();
            if ($superAdminCount <= 1) {
                throw new Exception("Cannot delete the only Super Admin account.");
            }

            if (!$currentUser->hasRole('super-admin')) {
                throw new Exception("Only a Super Admin can delete another Super Admin account.");
            }
        }

        if ($staff->profile_photo && Storage::disk('public')->exists($staff->profile_photo)) {
            Storage::disk('public')->delete($staff->profile_photo);
        }

        return $staff->delete();
    }
}
