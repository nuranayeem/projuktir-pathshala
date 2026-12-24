<?php

namespace App\Services;

use Exception;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RoleService
{
    /**
     * System reserved roles that cannot be deleted or have their core identity modified.
     *
     * @var array<string>
     */
    public const SYSTEM_ROLES = [
        'super-admin',
        'admin',
    ];

    /**
     * Get all administrative roles with user and permission counts (excluding student & instructor).
     */
    public function getAllRoles(?int $perPage = 15): LengthAwarePaginator|Collection
    {
        $query = Role::withCount(['users', 'permissions'])
            ->whereNotIn('name', ['instructor', 'student'])
            ->orderBy('name');

        if ($perPage) {
            return $query->paginate($perPage);
        }

        return $query->get();
    }

    /**
     * Get all roles available for staff assignment (excluding student & instructor).
     */
    public function getStaffAssignableRoles(): Collection
    {
        return Role::whereNotIn('name', ['instructor', 'student'])
            ->orderBy('name')
            ->get();
    }

    /**
     * Get all permissions organized by logical module groups.
     *
     * @return array<string, array<string, string>>
     */
    public function getGroupedPermissions(): array
    {
        return [
            'Dashboard' => [
                'dashboard.view' => 'View admin dashboard overview & metrics',
            ],
            'Course Management' => [
                'courses.view' => 'View all courses list & details',
                'courses.create' => 'Create new courses',
                'courses.edit' => 'Edit course information & curriculum',
                'courses.delete' => 'Delete or archive courses',
                'courses.approve' => 'Approve or reject pending courses',
                'bundles.manage' => 'Manage course bundles',
                'course_categories.manage' => 'Manage course categories',
                'course_languages.manage' => 'Manage course languages',
            ],
            'Instructors' => [
                'instructors.view' => 'View instructors list & details',
                'instructors.create' => 'Create new instructor accounts directly',
                'instructors.edit' => 'Edit instructor profile details',
                'instructors.approve' => 'Approve or reject instructor applications',
                'instructors.impersonate' => 'Impersonate instructor accounts',
            ],
            'Students' => [
                'students.view' => 'View students list & details',
                'students.create' => 'Create new student accounts directly',
                'students.edit' => 'Edit student profile details',
                'students.impersonate' => 'Impersonate student accounts',
            ],
            'Enrollments' => [
                'enrollments.view' => 'View course enrollments',
                'enrollments.manage' => 'Approve, reject, cancel, or complete enrollments',
            ],
            'Learning Activity' => [
                'quizzes.view' => 'View student quiz attempts & submissions',
                'assignments.view' => 'View student assignment submissions & grading',
            ],
            'Reports & Analytics' => [
                'reports.view' => 'View revenue, enrollment, and platform reports',
            ],
            'Certificates' => [
                'certificates.view' => 'View issued certificates',
                'certificates.manage' => 'Create, edit, delete certificate templates & builder',
            ],
            'Events' => [
                'events.view' => 'View event schedules & details',
                'events.manage' => 'Create, edit, delete, and publish events',
            ],
            'Frontend Management' => [
                'frontend.menus' => 'Manage header & footer navigation menus',
                'frontend.pages' => 'Manage custom pages, homepage, about, FAQ, and contact content',
                'frontend.theme' => 'Manage and upload frontend themes',
                'banners.manage' => 'Manage promotional app banners',
            ],
            'Financials & Payments' => [
                'payments.view' => 'View payment transactions and invoices',
                'payments.manage' => 'Approve or reject pending & offline payments',
                'withdrawals.view' => 'View instructor payout requests',
                'withdrawals.manage' => 'Approve, reject, and process payout requests',
            ],
            'Subscriptions & Coupons' => [
                'subscriptions.manage' => 'Manage subscription plans and user subscriptions',
                'coupons.manage' => 'Create, edit, and delete discount coupons',
            ],
            'Reviews & Feedback' => [
                'reviews.view' => 'View course reviews & ratings',
                'reviews.manage' => 'Approve, reject, and delete reviews or replies',
            ],
            'Communication & Marketing' => [
                'blogs.manage' => 'Manage blog posts, categories, and comments',
                'newsletter.manage' => 'Send newsletters and manage subscribers',
                'notifications.manage' => 'Create and send push notifications',
            ],
            'Support Tickets' => [
                'support_tickets.view' => 'View student and instructor support tickets & message threads',
                'support_tickets.manage' => 'Reply, assign, update status, change priority, and manage support tickets',
            ],
            'Compliance' => [
                'account_deletions.manage' => 'Review and process account deletion requests',
            ],
            'Live Class Attendance' => [
                'attendance.view' => 'View live class attendance history and session reports',
                'attendance.manage' => 'Update student attendance status and export CSV reports',
                'attendance.settings' => 'Manage live class attendance rules and delay settings',
            ],
            'Staff & Roles' => [
                'roles.view' => 'View roles and permissions matrix',
                'roles.manage' => 'Create, edit, and delete roles and manage permissions',
                'staff.view' => 'View staff members list',
                'staff.manage' => 'Create, edit, delete, and manage staff accounts & roles',
            ],
            'Settings & Maintenance' => [
                'settings.view' => 'View platform configurations & settings',
                'settings.edit' => 'Update platform, branding, email/SMTP, payment gateways, and tax settings',
                'languages.manage' => 'Manage languages and translation strings',
                'system.maintenance' => 'Access system status, cache management, error logs, backups, and updater',
            ],
        ];
    }

    /**
     * Create a new role and assign permissions.
     */
    public function createRole(array $data): Role
    {
        $role = Role::create([
            'name' => strtolower(trim($data['name'])),
            'guard_name' => 'web',
        ]);

        if (!empty($data['permissions'])) {
            $role->syncPermissions($data['permissions']);
        }

        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        return $role;
    }

    /**
     * Update an existing role and its permissions.
     */
    public function updateRole(Role $role, array $data): Role
    {
        // Disallow renaming system roles
        if (!$this->isSystemRole($role) && !empty($data['name'])) {
            $role->name = strtolower(trim($data['name']));
            $role->save();
        }

        if (isset($data['permissions'])) {
            // Super Admin always maintains all permissions
            if ($role->name === 'super-admin') {
                $role->syncPermissions(Permission::all());
            } else {
                $role->syncPermissions($data['permissions']);
            }
        }

        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        return $role;
    }

    /**
     * Delete a custom role with safety checks.
     *
     * @throws Exception
     */
    public function deleteRole(Role $role): bool
    {
        if ($this->isSystemRole($role)) {
            throw new Exception("The '{$role->name}' role is a protected system role and cannot be deleted.");
        }

        if ($role->users()->count() > 0) {
            throw new Exception("Cannot delete the role '{$role->name}' because it is currently assigned to {$role->users()->count()} user(s). Please reassign them first.");
        }

        $deleted = $role->delete();

        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        return $deleted;
    }

    /**
     * Check if a role is a protected system role.
     */
    public function isSystemRole(Role $role): bool
    {
        return in_array($role->name, self::SYSTEM_ROLES, true);
    }
}
