<?php

use App\Models\User;
use Illuminate\Database\Migrations\Migration;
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
        // Reset cached roles and permissions
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        // Grouped permissions definition
        $permissionGroups = [
            'Dashboard' => [
                'dashboard.view' => 'View admin dashboard overview & metrics',
            ],
            'Course Management' => [
                'courses.view' => 'View all courses list & details',
                'courses.create' => 'Create new courses',
                'courses.edit' => 'Edit course information & curriculum',
                'courses.delete' => 'Delete or archive courses',
                'courses.approve' => 'Approve or reject pending courses',
                'bundles.manage' => 'Manage course bundles (view, create, edit, delete, approve)',
                'course_categories.manage' => 'Manage course categories',
                'course_languages.manage' => 'Manage course languages',
            ],
            'Instructors' => [
                'instructors.view' => 'View instructors list & details',
                'instructors.edit' => 'Edit instructor profile details',
                'instructors.approve' => 'Approve or reject instructor applications',
                'instructors.impersonate' => 'Impersonate instructor accounts',
            ],
            'Students' => [
                'students.view' => 'View students list & details',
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
            'Compliance' => [
                'account_deletions.manage' => 'Review and process account deletion requests',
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

        // Seed all permissions
        $allPermissionNames = [];
        foreach ($permissionGroups as $group => $permissions) {
            foreach ($permissions as $name => $description) {
                Permission::firstOrCreate(
                    ['name' => $name, 'guard_name' => 'web'],
                    ['name' => $name, 'guard_name' => 'web']
                );
                $allPermissionNames[] = $name;
            }
        }

        // Create Default Roles
        $superAdminRole = Role::firstOrCreate(['name' => 'super-admin', 'guard_name' => 'web']);
        $adminRole = Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
        $staffRole = Role::firstOrCreate(['name' => 'staff', 'guard_name' => 'web']);
        $supportRole = Role::firstOrCreate(['name' => 'support-agent', 'guard_name' => 'web']);

        // Instructor and Student roles
        Role::firstOrCreate(['name' => 'instructor', 'guard_name' => 'web']);
        Role::firstOrCreate(['name' => 'student', 'guard_name' => 'web']);

        // Super Admin gets all permissions
        $superAdminRole->syncPermissions($allPermissionNames);

        // Standard Admin permissions (all except high-risk maintenance and role management)
        $adminExcluded = ['system.maintenance', 'roles.manage'];
        $adminPermissions = array_values(array_diff($allPermissionNames, $adminExcluded));
        $adminRole->syncPermissions($adminPermissions);

        // Staff permissions (operational focus: courses, enrollments, students, instructors, reviews, blogs)
        $staffPermissions = [
            'dashboard.view',
            'courses.view',
            'courses.create',
            'courses.edit',
            'courses.approve',
            'bundles.manage',
            'course_categories.manage',
            'course_languages.manage',
            'instructors.view',
            'students.view',
            'enrollments.view',
            'enrollments.manage',
            'quizzes.view',
            'assignments.view',
            'reviews.view',
            'reviews.manage',
            'blogs.manage',
            'banners.manage',
        ];
        $staffRole->syncPermissions($staffPermissions);

        // Support Agent permissions
        $supportPermissions = [
            'dashboard.view',
            'courses.view',
            'instructors.view',
            'students.view',
            'enrollments.view',
            'reviews.view',
            'quizzes.view',
            'assignments.view',
        ];
        $supportRole->syncPermissions($supportPermissions);

        // Assign super-admin role to all existing users with role = 'admin'
        $adminUsers = User::where('role', 'admin')->get();
        foreach ($adminUsers as $user) {
            if (!$user->hasRole('super-admin')) {
                $user->assignRole('super-admin');
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Keep permissions safe in rollback or reset if needed
    }
};
