<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AssignmentSubmissionController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\InstructorController;
use App\Http\Controllers\Admin\StudentController;
use App\Http\Controllers\Admin\EnrollmentController;
use App\Http\Controllers\Admin\PaymentController;
use App\Http\Controllers\Admin\ReviewController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\CourseController;
use App\Http\Controllers\Admin\BundleController;
use App\Http\Controllers\Admin\ImpersonationController;
use App\Http\Controllers\Admin\AccountDeletionController;
use App\Http\Controllers\Admin\SettingsController;
use App\Http\Controllers\Admin\PaymentGatewayController;
use App\Http\Controllers\Admin\BlogCommentController as AdminBlogCommentController;
use App\Http\Controllers\Admin\BlogController as AdminBlogController;
use App\Http\Controllers\Admin\BlogCategoryController;
use App\Http\Controllers\Admin\CourseCategoryController;
use App\Http\Controllers\Admin\CourseLanguageController;
use App\Http\Controllers\Admin\FrontendSettingController;
use App\Http\Controllers\Admin\LanguageController;
use App\Http\Controllers\Admin\MenuController;
use App\Http\Controllers\Admin\MenuItemController;
use App\Http\Controllers\Admin\ProfileController;
use App\Http\Controllers\Admin\QuizAttemptController;
use App\Http\Controllers\Admin\WithdrawalController;
use App\Http\Controllers\Admin\CertificateController;
use App\Http\Controllers\Admin\ReportsController;
use App\Http\Controllers\Admin\SystemMaintenanceController;
use App\Http\Controllers\Admin\NewsletterController as AdminNewsletterController;
use App\Http\Controllers\Admin\EventManagementController;
use App\Http\Controllers\Admin\CustomPageController;
use App\Http\Controllers\Admin\BannerController;
use App\Http\Controllers\Admin\NotificationController;
use App\Http\Controllers\Admin\CouponController;
use App\Http\Controllers\Admin\SubscriptionPlanController;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Admin\StaffController;
use App\Http\Controllers\Admin\UserSubscriptionController;
use App\Http\Controllers\Admin\BackupController;
use App\Http\Controllers\Admin\SupportTicketController;

Route::middleware(['auth', 'role:admin', 'license'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard')->middleware('permission:dashboard.view');

    // Roles and Permissions Management
    Route::resource('roles', RoleController::class)->middleware('permission:roles.manage');

    // Staff Management
    Route::resource('staff', StaffController::class)->middleware('permission:staff.manage');

    // Settings Management (View: settings.view|settings.edit, Edit: settings.edit)
    Route::middleware('permission:settings.view|settings.edit')->group(function () {
        Route::get('/settings', [SettingsController::class, 'index'])->name('settings.index');
        Route::get('/settings/platform', [SettingsController::class, 'platform'])->name('settings.platform');
        Route::get('/settings/ai', [SettingsController::class, 'ai'])->name('settings.ai');
        Route::get('/settings/email-notifications', [SettingsController::class, 'emailNotifications'])->name('settings.email');
        Route::get('/settings/smtp', [SettingsController::class, 'smtp'])->name('settings.smtp');
        Route::get('/settings/account-deletion', [SettingsController::class, 'accountDeletion'])->name('settings.account_deletion');
        Route::get('/settings/course', [SettingsController::class, 'coursePolicies'])->name('settings.course');
        Route::get('/settings/branding', [SettingsController::class, 'branding'])->name('settings.branding');
        Route::get('/settings/chat', [SettingsController::class, 'chat'])->name('settings.chat');
        Route::get('/settings/contact', [SettingsController::class, 'contact'])->name('settings.contact');
        Route::get('/settings/authentication', [SettingsController::class, 'authentication'])->name('settings.authentication');
        Route::get('/settings/recaptcha', [SettingsController::class, 'recaptcha'])->name('settings.recaptcha');
        Route::get('/settings/revenue', [SettingsController::class, 'revenue'])->name('settings.revenue');
        Route::get('/settings/tax', [SettingsController::class, 'tax'])->name('settings.tax');
        Route::get('/settings/withdrawals', [SettingsController::class, 'withdrawals'])->name('settings.withdrawals');
        Route::get('/settings/support', [SettingsController::class, 'support'])->name('settings.support');
        Route::get('/settings/custom-scripts', [SettingsController::class, 'customScripts'])->name('settings.custom_scripts');
        Route::get('/settings/cron-setup', [SettingsController::class, 'cronSetup'])->name('settings.cron_setup');
        Route::get('/settings/live-class', [SettingsController::class, 'liveClassSettings'])->name('settings.live_class');
        Route::get('/settings/zoom', [SettingsController::class, 'zoom'])->name('settings.zoom');
        Route::get('/settings/google-meet', [SettingsController::class, 'googleMeet'])->name('settings.google_meet');
        Route::get('/settings/google-meet/connect', [SettingsController::class, 'connectGoogleMeet'])->name('settings.google_meet.connect');
        Route::get('/settings/google-meet/callback', [SettingsController::class, 'googleMeetCallback'])->name('settings.google_meet.callback');
        Route::get('/settings/push-notification', [SettingsController::class, 'pushNotification'])->name('settings.push_notification');
        Route::get('/settings/gateways', [PaymentGatewayController::class, 'index'])->name('settings.gateways.index');
    });

    Route::middleware('permission:settings.edit')->group(function () {
        Route::put('/settings/platform', [SettingsController::class, 'updatePlatform'])->name('settings.platform.update');
        Route::put('/settings/ai', [SettingsController::class, 'updateAi'])->name('settings.ai.update');
        Route::put('/settings/email-notifications', [SettingsController::class, 'updateEmailNotifications'])->name('settings.email.update');
        Route::put('/settings/smtp', [SettingsController::class, 'updateSmtp'])->name('settings.smtp.update');
        Route::put('/settings/account-deletion', [SettingsController::class, 'updateAccountDeletion'])->name('settings.account_deletion.update');
        Route::put('/settings/course', [SettingsController::class, 'updateCoursePolicies'])->name('settings.course.update');
        Route::put('/settings/branding', [SettingsController::class, 'updateBranding'])->name('settings.branding.update');
        Route::put('/settings/chat', [SettingsController::class, 'updateChat'])->name('settings.chat.update');
        Route::put('/settings/contact', [SettingsController::class, 'updateContact'])->name('settings.contact.update');
        Route::put('/settings/authentication', [SettingsController::class, 'updateAuthentication'])->name('settings.authentication.update');
        Route::put('/settings/recaptcha', [SettingsController::class, 'updateRecaptcha'])->name('settings.recaptcha.update');
        Route::put('/settings/revenue', [SettingsController::class, 'updateRevenue'])->name('settings.revenue.update');
        Route::put('/settings/tax', [SettingsController::class, 'updateTax'])->name('settings.tax.update');
        Route::put('/settings/withdrawals', [SettingsController::class, 'updateWithdrawals'])->name('settings.withdrawals.update');
        Route::put('/settings/support', [SettingsController::class, 'updateSupport'])->name('settings.support.update');
        Route::put('/settings/custom-scripts', [SettingsController::class, 'updateCustomScripts'])->name('settings.custom_scripts.update');
        Route::put('/settings/cron-setup', [SettingsController::class, 'updateCronSetup'])->name('settings.cron_setup.update');
        Route::put('/settings/live-class', [SettingsController::class, 'updateLiveClassSettings'])->name('settings.live_class.update');
        Route::put('/settings/zoom', [SettingsController::class, 'updateZoom'])->name('settings.zoom.update');
        Route::post('/settings/zoom/test', [SettingsController::class, 'testZoomConnection'])->name('settings.zoom.test');
        Route::put('/settings/google-meet', [SettingsController::class, 'updateGoogleMeet'])->name('settings.google_meet.update');
        Route::post('/settings/google-meet/test', [SettingsController::class, 'testGoogleMeetConnection'])->name('settings.google_meet.test');
        Route::post('/settings/google-meet/disconnect', [SettingsController::class, 'disconnectGoogleMeet'])->name('settings.google_meet.disconnect');
        Route::put('/settings/push-notification', [SettingsController::class, 'updatePushNotification'])->name('settings.push_notification.update');
        Route::put('/settings/gateways/{identifier}', [PaymentGatewayController::class, 'update'])->name('settings.gateways.update');
    });

    // Language Manager
    Route::middleware('permission:languages.manage')->group(function () {
        Route::get('/settings/languages', [LanguageController::class, 'index'])->name('languages.index');
        Route::get('/settings/languages/create', [LanguageController::class, 'create'])->name('languages.create');
        Route::post('/settings/languages', [LanguageController::class, 'store'])->name('languages.store');
        Route::delete('/settings/languages/{locale}', [LanguageController::class, 'destroy'])->name('languages.destroy');
        Route::get('/settings/languages/{locale}/translations', [LanguageController::class, 'editTranslations'])->name('languages.translations.edit');
        Route::post('/settings/languages/{locale}/translations', [LanguageController::class, 'updateTranslations'])->name('languages.translations.update');
        Route::post('/settings/languages/{locale}/translations/add-key', [LanguageController::class, 'addTranslationKey'])->name('languages.translations.add-key');
    });

    // System Maintenance & Backups
    Route::middleware('permission:system.maintenance')->group(function () {
        Route::prefix('settings/system')->name('settings.system.')->group(function () {
            Route::get('/status', [SystemMaintenanceController::class, 'status'])->name('status');
            Route::get('/cache', [SystemMaintenanceController::class, 'cache'])->name('cache');
            Route::post('/cache/clear', [SystemMaintenanceController::class, 'clearCache'])->name('cache.clear');
            Route::post('/storage-link', [SystemMaintenanceController::class, 'linkStorage'])->name('storage.link');
            Route::get('/logs', [SystemMaintenanceController::class, 'logs'])->name('logs');
        });

        // Database & File Backup Management
        Route::prefix('backups')->name('backups.')->group(function () {
            Route::get('/', [BackupController::class, 'index'])->name('index');
            Route::post('/create', [BackupController::class, 'create'])->name('create');
            Route::get('/download/{file}', [BackupController::class, 'download'])->name('download');
            Route::delete('/delete/{file}', [BackupController::class, 'destroy'])->name('destroy');
            Route::post('/clean', [BackupController::class, 'clean'])->name('clean');
            Route::post('/settings', [BackupController::class, 'updateSettings'])->name('settings.update');
        });
    });

    // System Updater
    Route::get('/updater', [\App\Http\Controllers\Admin\UpdaterController::class, 'index'])->name('updater.index');
    Route::post('/updater/run', [\App\Http\Controllers\Admin\UpdaterController::class, 'update'])->name('updater.update');

    // Newsletter Management
    Route::middleware('permission:newsletter.manage')->group(function () {
        Route::get('/settings/newsletter', [AdminNewsletterController::class, 'index'])->name('settings.newsletter.index');
        Route::post('/settings/newsletter/send', [AdminNewsletterController::class, 'send'])->name('settings.newsletter.send');
    });

    // Event management
    Route::get('/events', [EventManagementController::class, 'index'])->name('events.index')->middleware('permission:events.view');
    Route::get('/events/{event}', [EventManagementController::class, 'show'])->name('events.show')->middleware('permission:events.view');
    Route::patch('/events/{event}/toggle-publish', [EventManagementController::class, 'togglePublish'])->name('events.toggle-publish')->middleware('permission:events.manage');

    // Instructor management
    Route::middleware('permission:instructors.create')->group(function () {
        Route::get('/instructors/create', [InstructorController::class, 'create'])->name('instructors.create');
        Route::post('/instructors', [InstructorController::class, 'store'])->name('instructors.store');
    });
    Route::middleware('permission:instructors.view')->group(function () {
        Route::get('/instructors', [InstructorController::class, 'index'])->name('instructors.index');
        Route::get('/instructors/{id}', [InstructorController::class, 'show'])->name('instructors.show');
    });
    Route::middleware('permission:instructors.approve')->group(function () {
        Route::get('/instructors/pending', [InstructorController::class, 'pending'])->name('instructors.pending');
        Route::post('/instructors/{id}/approve', [InstructorController::class, 'approve'])->name('instructors.approve');
        Route::post('/instructors/{id}/reject', [InstructorController::class, 'reject'])->name('instructors.reject');
    });
    Route::middleware('permission:instructors.edit')->group(function () {
        Route::get('/instructors/{id}/edit', [InstructorController::class, 'edit'])->name('instructors.edit');
        Route::put('/instructors/{id}', [InstructorController::class, 'update'])->name('instructors.update');
    });

    // Student management
    Route::middleware('permission:students.create')->group(function () {
        Route::get('/students/create', [StudentController::class, 'create'])->name('students.create');
        Route::post('/students', [StudentController::class, 'store'])->name('students.store');
    });
    Route::middleware('permission:students.view')->group(function () {
        Route::get('/students', [StudentController::class, 'index'])->name('students.index');
        Route::get('/students/{id}', [StudentController::class, 'show'])->name('students.show');
    });
    Route::middleware('permission:students.edit')->group(function () {
        Route::get('/students/{id}/edit', [StudentController::class, 'edit'])->name('students.edit');
        Route::put('/students/{id}', [StudentController::class, 'update'])->name('students.update');
    });

    // Enrollment management
    Route::middleware('permission:enrollments.view')->group(function () {
        Route::get('/enrollments', [EnrollmentController::class, 'index'])->name('enrollments.index');
        Route::get('/enrollments/pending', [EnrollmentController::class, 'pending'])->name('enrollments.pending');
        Route::get('/enrollments/completed', [EnrollmentController::class, 'completed'])->name('enrollments.completed');
        Route::get('/enrollments/{id}', [EnrollmentController::class, 'show'])->name('enrollments.show');
    });
    Route::middleware('permission:enrollments.manage')->group(function () {
        Route::put('/enrollments/{id}/update-status', [EnrollmentController::class, 'updateStatus'])->name('enrollments.update-status');
        Route::post('/enrollments/{id}/approve', [EnrollmentController::class, 'approve'])->name('enrollments.approve');
        Route::post('/enrollments/{id}/reject', [EnrollmentController::class, 'reject'])->name('enrollments.reject');
        Route::post('/enrollments/{id}/cancel', [EnrollmentController::class, 'cancel'])->name('enrollments.cancel');
        Route::post('/enrollments/{id}/complete', [EnrollmentController::class, 'complete'])->name('enrollments.complete');
    });

    // Payment management
    Route::middleware('permission:payments.view')->group(function () {
        Route::get('/payments', [PaymentController::class, 'index'])->name('payments.index');
        Route::get('/payments/pending', [PaymentController::class, 'pending'])->name('payments.pending');
        Route::get('/payments/offline-pending', [PaymentController::class, 'offlinePending'])->name('payments.offline-pending');
        Route::get('/payments/{id}', [PaymentController::class, 'show'])->name('payments.show');
    });
    Route::middleware('permission:payments.manage')->group(function () {
        Route::put('/payments/{id}/update-status', [PaymentController::class, 'updateStatus'])->name('payments.update-status');
        Route::post('/payments/{id}/approve', [PaymentController::class, 'approve'])->name('payments.approve');
        Route::post('/payments/{id}/reject', [PaymentController::class, 'reject'])->name('payments.reject');
    });

    // Reports & Analytics
    Route::get('/reports', [ReportsController::class, 'index'])->name('reports.index')->middleware('permission:reports.view');

    // Certificate management & Builder
    Route::middleware('permission:certificates.view|certificates.manage')->group(function () {
        Route::prefix('certificates')->name('certificates.')->group(function () {
            Route::get('/', [CertificateController::class, 'index'])->name('index');
            Route::get('/templates', [CertificateController::class, 'templates'])->name('templates');
            Route::get('/builder/create', [CertificateController::class, 'create'])->name('builder.create');
            Route::get('/builder/{template?}', [CertificateController::class, 'builder'])->name('builder');
            Route::post('/templates', [CertificateController::class, 'store'])->name('store');
            Route::put('/templates/{template}', [CertificateController::class, 'update'])->name('update');
            Route::delete('/templates/{template}', [CertificateController::class, 'destroy'])->name('destroy');
            Route::post('/templates/{template}/set-default', [CertificateController::class, 'setDefault'])->name('set-default');
            Route::post('/templates/{template}/duplicate', [CertificateController::class, 'duplicate'])->name('duplicate');
            Route::post('/upload-bg', [CertificateController::class, 'uploadBackground'])->name('upload-bg');
            Route::post('/preview-pdf', [CertificateController::class, 'previewPdf'])->name('preview-pdf');
            Route::get('/{enrollment}/download', [CertificateController::class, 'download'])->name('download');
        });
    });

    // Payout management
    Route::get('/withdrawals', [WithdrawalController::class, 'index'])->name('withdrawals.index')->middleware('permission:withdrawals.view');
    Route::get('/withdrawals/{withdrawal}', [WithdrawalController::class, 'show'])->name('withdrawals.show')->middleware('permission:withdrawals.view');
    Route::put('/withdrawals/{withdrawal}/status', [WithdrawalController::class, 'updateStatus'])->name('withdrawals.status')->middleware('permission:withdrawals.manage');

    // Account deletion requests
    Route::middleware('permission:account_deletions.manage')->group(function () {
        Route::get('/account-deletions', [AccountDeletionController::class, 'index'])->name('account-deletions.index');
        Route::put('/account-deletions/{accountDeletionRequest}/approve', [AccountDeletionController::class, 'approve'])->name('account-deletions.approve');
        Route::put('/account-deletions/{accountDeletionRequest}/reject', [AccountDeletionController::class, 'reject'])->name('account-deletions.reject');
    });

    // Review management
    Route::middleware('permission:reviews.view')->group(function () {
        Route::get('/reviews', [ReviewController::class, 'index'])->name('reviews.index');
        Route::get('/reviews/pending', [ReviewController::class, 'pending'])->name('reviews.pending');
        Route::get('/reviews/{id}', [ReviewController::class, 'show'])->name('reviews.show');
    });
    Route::middleware('permission:reviews.manage')->group(function () {
        Route::post('/reviews/{id}/approve', [ReviewController::class, 'approve'])->name('reviews.approve');
        Route::post('/reviews/{id}/reject', [ReviewController::class, 'reject'])->name('reviews.reject');
        Route::delete('/reviews/{id}', [ReviewController::class, 'destroy'])->name('reviews.destroy');
        Route::delete('/reviews/{reviewId}/replies/{replyId}', [ReviewController::class, 'deleteReply'])->name('reviews.delete-reply');
    });

    // Impersonation
    Route::post('/impersonate/instructor/{id}', [ImpersonationController::class, 'impersonate'])->name('impersonate.instructor')->middleware('permission:instructors.impersonate');
    Route::post('/impersonate/student/{id}', [ImpersonationController::class, 'impersonateStudent'])->name('impersonate.student')->middleware('permission:students.impersonate');

    // General user view/management
    Route::resource('users', UserController::class)->only(['index', 'show', 'destroy'])->middleware('permission:students.view|instructors.view');

    // Course management
    Route::middleware('permission:courses.view')->group(function () {
        Route::get('/courses', [CourseController::class, 'index'])->name('courses.index');
        Route::get('/courses/pending', [CourseController::class, 'pending'])->name('courses.pending');
        Route::get('/courses/{id}', [CourseController::class, 'show'])->name('courses.show');
    });
    Route::middleware('permission:courses.approve')->group(function () {
        Route::post('/courses/{id}/approve', [CourseController::class, 'approve'])->name('courses.approve');
        Route::post('/courses/{id}/reject', [CourseController::class, 'reject'])->name('courses.reject');
    });
    Route::post('/courses/{id}/update-status', [CourseController::class, 'updateStatus'])->name('courses.update-status')->middleware('permission:courses.edit');
    Route::delete('/courses/{id}', [CourseController::class, 'destroy'])->name('courses.destroy')->middleware('permission:courses.delete');
    Route::delete('/courses/{id}/full-delete', [CourseController::class, 'fullDelete'])->name('courses.full-delete')->middleware('permission:courses.delete');

    // Bundle management
    Route::resource('bundles', BundleController::class)->middleware('permission:bundles.manage');
    Route::post('/bundles/{bundle}/approve', [BundleController::class, 'approve'])->name('bundles.approve')->middleware('permission:bundles.manage');
    Route::post('/bundles/{bundle}/reject', [BundleController::class, 'reject'])->name('bundles.reject')->middleware('permission:bundles.manage');

    Route::resource('course-categories', CourseCategoryController::class)->middleware('permission:course_categories.manage');
    Route::resource('course-languages', CourseLanguageController::class)->middleware('permission:course_languages.manage');
    Route::resource('blog-categories', BlogCategoryController::class)->middleware('permission:blogs.manage');

    // Frontend Manager
    Route::resource('banners', BannerController::class)->middleware('permission:banners.manage');
    Route::resource('custom-pages', CustomPageController::class)->only(['index', 'edit', 'update'])->middleware('permission:frontend.pages');
    Route::prefix('frontend')->name('frontend.')->middleware('permission:frontend.menus|frontend.pages|frontend.theme')->group(function () {
        Route::resource('menus', MenuController::class);
        Route::post('menus/{menu}/items/order', [MenuItemController::class, 'reorder'])->name('menus.items.reorder');
        Route::post('menus/{menu}/items', [MenuItemController::class, 'store'])->name('menus.items.store');
        Route::put('menus/{menu}/items/{menuItem}', [MenuItemController::class, 'update'])->name('menus.items.update');
        Route::delete('menus/{menu}/items/{menuItem}', [MenuItemController::class, 'destroy'])->name('menus.items.destroy');

        Route::get('settings', [FrontendSettingController::class, 'edit'])->name('settings.edit');
        Route::put('settings', [FrontendSettingController::class, 'update'])->name('settings.update');
        Route::get('faq', [FrontendSettingController::class, 'faq'])->name('faq.edit');
        Route::put('faq', [FrontendSettingController::class, 'updateFaq'])->name('faq.update');
        Route::get('seo', [FrontendSettingController::class, 'seo'])->name('seo.edit');
        Route::put('seo', [FrontendSettingController::class, 'updateSeo'])->name('seo.update');
        Route::get('marquee', [FrontendSettingController::class, 'marquee'])->name('marquee.edit');
        Route::put('marquee', [FrontendSettingController::class, 'updateMarquee'])->name('marquee.update');
        Route::get('home', [FrontendSettingController::class, 'homepage'])->name('home.edit');
        Route::put('home', [FrontendSettingController::class, 'updateHomepage'])->name('home.update');
        Route::get('about', [FrontendSettingController::class, 'about'])->name('about.edit');
        Route::put('about', [FrontendSettingController::class, 'updateAbout'])->name('about.update');
        Route::get('contact', [FrontendSettingController::class, 'contact'])->name('contact.edit');
        Route::put('contact', [FrontendSettingController::class, 'updateContact'])->name('contact.update');

        // Theme management routes
        Route::get('theme', [FrontendSettingController::class, 'theme'])->name('theme.edit');
        Route::put('theme', [FrontendSettingController::class, 'updateTheme'])->name('theme.update');
        Route::post('theme/upload', [FrontendSettingController::class, 'uploadTheme'])->name('theme.upload');
        Route::delete('theme', [FrontendSettingController::class, 'deleteTheme'])->name('theme.delete');
    });

    // Profile (all authenticated admin/staff can edit their own profile)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');

    // Learning activity
    Route::middleware('permission:quizzes.view')->group(function () {
        Route::get('/learning/quiz-attempts', [QuizAttemptController::class, 'index'])->name('quiz-attempts.index');
        Route::get('/learning/quiz-attempts/{quizAttempt}', [QuizAttemptController::class, 'show'])->name('quiz-attempts.show');
    });
    Route::middleware('permission:assignments.view')->group(function () {
        Route::get('/learning/assignment-submissions', [AssignmentSubmissionController::class, 'index'])->name('assignment-submissions.index');
        Route::get('/learning/assignment-submissions/{assignmentSubmission}', [AssignmentSubmissionController::class, 'show'])->name('assignment-submissions.show');
    });

    // Blog management
    Route::middleware('permission:blogs.manage')->group(function () {
        Route::resource('blog-posts', AdminBlogController::class);
        Route::get('blog-comments', [AdminBlogCommentController::class, 'index'])->name('blog-comments.index');
        Route::patch('blog-comments/{comment}/toggle', [AdminBlogCommentController::class, 'toggle'])->name('blog-comments.toggle');
        Route::delete('blog-comments/{comment}', [AdminBlogCommentController::class, 'destroy'])->name('blog-comments.destroy');
    });

    // Notifications
    Route::resource('notifications', NotificationController::class)->middleware('permission:notifications.manage');
    Route::post('notifications/{id}/resend', [NotificationController::class, 'resend'])->name('notifications.resend')->middleware('permission:notifications.manage');

    // Coupons
    Route::resource('coupons', CouponController::class)->middleware('permission:coupons.manage');

    // Subscriptions & Package Plans
    Route::middleware('permission:subscriptions.manage')->group(function () {
        Route::resource('subscription-plans', SubscriptionPlanController::class);
        Route::post('subscription-plans/{plan}/toggle-status', [SubscriptionPlanController::class, 'toggleStatus'])->name('subscription-plans.toggle-status');
        Route::get('subscriptions', [UserSubscriptionController::class, 'index'])->name('subscriptions.index');
        Route::post('subscriptions/assign', [UserSubscriptionController::class, 'assign'])->name('subscriptions.assign');
        Route::post('subscriptions/approve-offline/{paymentId}', [UserSubscriptionController::class, 'approveOffline'])->name('subscriptions.approve-offline');
    });

    // Support Tickets Console
    Route::middleware('permission:support_tickets.view|support_tickets.manage')->group(function () {
        Route::get('support-tickets', [SupportTicketController::class, 'index'])->name('support-tickets.index');
        Route::get('support-tickets/{support_ticket}', [SupportTicketController::class, 'show'])->name('support-tickets.show');
    });
    Route::middleware('permission:support_tickets.manage')->group(function () {
        Route::post('support-tickets/{support_ticket}/reply', [SupportTicketController::class, 'reply'])->name('support-tickets.reply');
        Route::put('support-tickets/{support_ticket}/status', [SupportTicketController::class, 'updateStatus'])->name('support-tickets.status');
        Route::put('support-tickets/{support_ticket}/priority', [SupportTicketController::class, 'updatePriority'])->name('support-tickets.priority');
        Route::put('support-tickets/{support_ticket}/assign', [SupportTicketController::class, 'assign'])->name('support-tickets.assign');
        Route::delete('support-tickets/{support_ticket}', [SupportTicketController::class, 'destroy'])->name('support-tickets.destroy');
    });

    // Live Class Attendance Management
    Route::middleware('permission:attendance.view|attendance.manage')->group(function () {
        Route::get('attendance', [\App\Http\Controllers\Admin\AttendanceController::class, 'index'])->name('attendance.index');
        Route::get('attendance/export', [\App\Http\Controllers\Admin\AttendanceController::class, 'export'])->name('attendance.export');
        Route::get('attendance/{liveClass}/export', [\App\Http\Controllers\Admin\AttendanceController::class, 'exportSession'])->name('attendance.export-session');
        Route::get('attendance/{liveClass}', [\App\Http\Controllers\Admin\AttendanceController::class, 'show'])->name('attendance.show');
        Route::put('attendance/{liveClass}/student/{user}', [\App\Http\Controllers\Admin\AttendanceController::class, 'updateStatus'])->name('attendance.update-status')->middleware('permission:attendance.manage');
    });
    Route::middleware('permission:attendance.settings')->group(function () {
        Route::get('attendance-settings', [\App\Http\Controllers\Admin\AttendanceController::class, 'settings'])->name('attendance.settings');
        Route::put('attendance-settings', [\App\Http\Controllers\Admin\AttendanceController::class, 'updateSettings'])->name('attendance.settings.update');
    });
});

