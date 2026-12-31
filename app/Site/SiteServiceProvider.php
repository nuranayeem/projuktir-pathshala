<?php

namespace App\Site;

use App\Models\Enrollment;
use App\Models\Payment;
use App\Models\Review;
use App\Models\User;
use App\Services\PaymentGateways\EpsGatewayService;
use Database\Seeders\PlatformSettingSeeder;
use Illuminate\Contracts\Debug\ExceptionHandler;
use Illuminate\Auth\Middleware\Authenticate;
use Illuminate\Auth\Middleware\RedirectIfAuthenticated;
use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Contracts\Http\Kernel;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Mail\Events\MessageSending;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

/* Adds "Edit website" to the dashboard, and sends the public pages to the website: docs/site/README.md
   This is the only thing the dashboard knows about it: one line in bootstrap/providers.php */
class SiteServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(PlatformSettingSeeder::class, PlatformSettings::class);
        if (! $this->app->runningInConsole()) {
            OneDomain::useSharedAddress($this->app->make('request'));
        }
        $this->app->bind(EpsGatewayService::class, EpsPayments::class);
    }

    public function boot(): void
    {
        $this->app->make(Kernel::class)->prependMiddleware(OneDomain::class);

        Payment::creating(function (Payment $payment) {
            if ($payment->eps_merchant_transaction_id) {
                $payment->eps_merchant_transaction_id = EpsPayments::makeNumber($payment->eps_merchant_transaction_id);
            }
        });

        User::updating(fn (User $user) => AccountSync::updating($user));
        User::deleting(fn (User $user) => AccountSync::deleting($user));
        Enrollment::updating(fn (Enrollment $enrollment) => OrderSync::enrolling($enrollment));
        Enrollment::updated(fn (Enrollment $enrollment) => OrderSync::saved($enrollment));
        Payment::updating(fn (Payment $payment) => OrderSync::paying($payment));
        Payment::updated(fn (Payment $payment) => TeacherShare::changed($payment));
        Payment::updated(fn (Payment $payment) => OrderSync::saved($payment));
        Review::saving(fn (Review $review) => StudentReviewController::saving($review));
        Event::listen(MessageSending::class, [StudentReviewController::class, 'mailing']);
        User::updated(fn (User $user) => PersonNotice::reviewed($user));
        User::deleting(fn (User $user) => TeacherForm::where('user_id', $user->id)->first()?->delete());
        Enrollment::saved(fn (Enrollment $enrollment) => Batch::enrolled($enrollment));

        if (config('website.reply_to') !== '') {
            config(['mail.reply_to' => ['address' => config('website.reply_to'), 'name' => config('mail.from.name')]]);
        }

        // No limit for each visitor here: all requests come from the one server of the website
        Route::get('/api/site-content', fn (SiteContent $content) => $content->get());

        // The students and teachers of the website come to their dashboard: app/Site/AccountController.php
        Route::middleware(WebsiteOnly::class)
            ->post('/api/site/accounts/{account}', [AccountController::class, 'open'])
            ->where('account', '[a-f0-9]{24}');
        Route::middleware(WebsiteOnly::class)
            ->post('/api/site/accounts/{account}/photo', [AccountController::class, 'photo'])
            ->where('account', '[a-f0-9]{24}');
        Route::middleware(WebsiteOnly::class)
            ->post('/api/site/mail/{kind}', [MailController::class, 'send'])
            ->whereIn('kind', array_filter(array_keys(SiteMail::TEXTS), fn ($kind) => ! preg_match('/^(office-|order-|teacher-|reply$)/', $kind)));
        Route::middleware(WebsiteOnly::class)->post('/api/site/sign-in', [AccountController::class, 'signIn']);
        EncryptCookies::except(StudentSession::HINT);
        Route::middleware([WebsiteOnly::class, EncryptCookies::class, StartSession::class])
            ->post('/api/site/session', StudentSession::class);
        Route::middleware(WebsiteOnly::class)->post('/api/site/orders', [OfficeNotice::class, 'order']);
        Route::middleware(WebsiteOnly::class)->post('/api/site/payment-settings', fn () => response()->json(GatewaySettings::forWebsite())
            ->header('Cache-Control', 'no-store'));
        Route::middleware(WebsiteOnly::class)->post('/api/site/coupon', CouponAnswer::class);
        Route::middleware(WebsiteOnly::class)->post('/api/site/messages', [OfficeNotice::class, 'message']);
        Route::middleware('web')->get('/site-door/{token}', [AccountController::class, 'enter'])
            ->whereAlphaNumeric('token')->name('site.door');

        Route::pushMiddlewareToGroup('api', WebsiteApi::class);
        Route::pushMiddlewareToGroup('web', WebsiteApi::class);
        Route::pushMiddlewareToGroup('api', SafeVideoPath::class);
        Route::pushMiddlewareToGroup('api', EpsReturn::class);
        Route::pushMiddlewareToGroup('web', EpsReturn::class);
        Route::pushMiddlewareToGroup('api', RealAccounts::class);
        Route::pushMiddlewareToGroup('web', RealAccounts::class);
        Route::pushMiddlewareToGroup('api', SignInEmail::class);
        Route::pushMiddlewareToGroup('web', SignInEmail::class);
        Route::pushMiddlewareToGroup('web', RepairPages::class);
        Route::pushMiddlewareToGroup('api', ClassOrder::class);
        Route::pushMiddlewareToGroup('web', ClassOrder::class);
        ClassOrder::listen();
        Route::pushMiddlewareToGroup('web', CourseGroups::class);
        CourseGroups::listen();
        Route::pushMiddlewareToGroup('web', StudentSession::class); // before the next one: it changes the answer to signing out
        Route::pushMiddlewareToGroup('web', ToWebsite::class);
        Route::pushMiddlewareToGroup('web', SignInLanguage::class);
        Route::pushMiddlewareToGroup('web', AddMenuItem::class);
        Route::pushMiddlewareToGroup('web', AddBackButton::class);
        Route::pushMiddlewareToGroup('web', AddWishlist::class);
        Route::pushMiddlewareToGroup('web', AddBatches::class);
        Route::pushMiddlewareToGroup('web', AddTeacherForm::class);
        Route::pushMiddlewareToGroup('web', AddPendingOrders::class);
        Route::pushMiddlewareToGroup('web', HideUnused::class); // before the next one: it ends later
        Route::pushMiddlewareToGroup('web', AddGatewayForms::class);
        Route::pushMiddlewareToGroup('web', LockedTeacher::class);
        Route::pushMiddlewareToGroup('api', LockedTeacher::class);
        $this->addPages();
        $this->addAdminAddress();
        // The short addresses open the first page
        Route::middleware('web')->group(function () {
            foreach (['admin' => '/ppi-admin', 'student' => '/student/dashboard', 'instructor' => '/instructor/dashboard'] as $short => $page) {
                Route::get("/$short", fn () => redirect($page));
            }
        });
        $this->callAfterResolving(ExceptionHandler::class, fn (ExceptionHandler $handler) => ErrorPages::listen($handler));
        // After a mistake in the form the secrets of EPS and bKash are not kept in the session
        $this->callAfterResolving(ExceptionHandler::class, function (ExceptionHandler $handler) {
            if (method_exists($handler, 'dontFlash')) {
                $handler->dontFlash(GatewaySettings::secretFields());
            }
        });

        // The pages to sign in look like the website: our views are found before the ones of the dashboard
        if (config('website.url') !== '') {
            View::prependLocation(resource_path('views/site/theme'));
            $this->app->scoped(WebsiteTexts::class);
            Route::middleware('web')->get('/site-language/{language}', [AdminLanguage::class, 'change'])
                ->whereIn('language', array_keys(AdminLanguage::LANGUAGES))
                ->name('site.language');
        }

        if ($this->app->runningInConsole()) {
            $this->commands([ImportSite::class, UseBrand::class, SendReplies::class, AddPayments::class]);
            $this->callAfterResolving(Schedule::class, fn (Schedule $schedule) => $schedule->command(SendReplies::class)->everyMinute());
        }

        // The details of an item go with it
        foreach (config('site') as $type => ['model' => $model]) {
            $model::deleted(fn (Model $item) => SiteDetail::where(['type' => $type, 'item_id' => $item->getKey()])->delete());
        }
    }

    /* /ppi-admin is the door of the dashboard, like /wp-admin of WordPress */
    private function addAdminAddress(): void
    {
        Route::middleware('web')->get('/ppi-admin', AdminDoor::class)->name('ppi-admin');

        // An admin page without signing in goes there too
        Authenticate::redirectUsing(
            fn ($request) => route($request->is('admin', 'admin/*') ? 'ppi-admin' : 'login')
        );
        // Who is signed in and opens /login goes to the own dashboard, not to the website
        RedirectIfAuthenticated::redirectUsing(fn () => route('ppi-admin'));

        // "Pending Instructors" of the menu was not found: the page of one instructor took its address
        // (By its address: the list of names is not ready yet)
        $this->app->booted(function () {
            foreach (Route::getRoutes()->getRoutes() as $route) {
                if ($route->uri() === 'admin/instructors/{id}') {
                    $route->whereNumber('id');
                }
                if ($route->uri() === 'admin/settings/gateways/{identifier}') {
                    $route->uses([GatewayController::class, 'update']);
                }
                if ($route->uri() === 'student/payments') {
                    $route->uses([StudentPaymentController::class, 'index']);
                }
            }
        });
    }

    private function addPages(): void
    {
        Route::middleware(['web', 'auth', 'role:student', 'license'])->group(function () {
            Route::get('/student/reviews', [StudentReviewController::class, 'index'])->name('student.reviews');
            Route::get('/student/wishlist', [WishlistController::class, 'index'])->name('student.wishlist');
            Route::delete('/student/wishlist/{course}', [WishlistController::class, 'remove'])->whereNumber('course')->name('student.wishlist.remove');
            Route::get('/student/payments/{payment}/receipt', [StudentPaymentController::class, 'receipt'])->whereNumber('payment')->name('student.payments.receipt');
        });

        Route::middleware(['web', 'auth', 'role:instructor', 'license'])
            ->group(function () {
                Route::get('/instructor/batches', [BatchController::class, 'teacher'])->name('instructor.batches');
                // The only page of a teacher who is not approved yet
                Route::get('/instructor/application', [TeacherFormController::class, 'show'])->name('instructor.application');
                Route::post('/instructor/application', [TeacherFormController::class, 'send'])->name('instructor.application.send');
                Route::post('/instructor/application/video', [TeacherFormController::class, 'video'])->name('instructor.application.video');
            });

        Route::middleware(['web', 'auth', 'role:admin', 'license', 'permission:instructors.approve'])
            ->prefix('admin/instructor-form')
            ->name('admin.instructor-form.')
            ->controller(TeacherFormController::class)
            ->group(function () {
                Route::get('/', 'edit')->name('edit');
                Route::put('/', 'update')->name('update');
                Route::get('/{form}/files/{number}', 'file')->name('file')->whereNumber(['form', 'number']);
            });

        Route::middleware(['web', 'auth', 'role:admin', 'license', 'permission:frontend.pages'])
            ->prefix('admin/website')
            ->name('admin.website.')
            ->group(function () {
                Route::get('/language/{language}', [AdminLanguage::class, 'change'])
                    ->whereIn('language', array_keys(AdminLanguage::LANGUAGES))
                    ->name('language');

                Route::get('/orders/{status?}', [OrderController::class, 'index'])
                    ->whereIn('status', ['all', ...array_keys(OrderController::STATUSES)])->name('orders');
                Route::put('/orders/{id}', [OrderController::class, 'update'])->where('id', '[a-f0-9]{24}')->name('orders.update');

                $this->addBatchPages();
                $this->addMessagePages();
                $this->addEditorPages();
                $this->addDetailPages();
                $this->addCoursePages();
            });
    }

    /* The batches of the courses, and the roll numbers of the students */
    private function addBatchPages(): void
    {
        Route::controller(BatchController::class)->prefix('batches')->whereNumber(['batch', 'course', 'user'])->group(function () {
            Route::get('/{state?}', 'index')->name('batches')->whereIn('state', ['all', ...array_keys(Batch::STATES)]);
            Route::post('/', 'store')->name('batches.store');
            Route::get('/create', 'create')->name('batches.create');
            Route::get('/students', 'studentList')->name('batches.students');
            Route::put('/students/{user}/{course}', 'move')->name('batches.move');
            Route::put('/codes/{course}', 'code')->name('batches.code');
            Route::get('/{batch}', 'show')->name('batches.show');
            Route::get('/{batch}/edit', 'edit')->name('batches.edit');
            Route::put('/{batch}', 'update')->name('batches.update');
            Route::delete('/{batch}', 'destroy')->name('batches.destroy');
        });
    }

    /* What visitors send with the forms of the website, and the answers */
    private function addMessagePages(): void
    {
        Route::controller(MessageController::class)->prefix('messages')->group(function () {
            Route::get('/', 'index')->name('messages');
            Route::get('/{folder}', 'folder')->name('messages.folder')->whereIn('folder', ['drafts', 'scheduled', 'sent']);
            Route::delete('/replies/{reply}', 'destroyReply')->name('messages.reply.delete')->whereNumber('reply');
            Route::get('/replies/{reply}/files/{number}', 'file')->name('messages.file')->whereNumber(['reply', 'number']);

            Route::prefix('{kind}/{id}')->where(['kind' => implode('|', array_keys(MessageInbox::KINDS)), 'id' => '[a-f0-9]{24}'])->group(function () {
                Route::get('/', 'show')->name('messages.show');
                Route::put('/unread', 'unread')->name('messages.unread');
                Route::delete('/', 'destroy')->name('messages.delete');
                Route::post('/reply', 'reply')->name('messages.reply');
            });
        });
    }

    /* The texts and pictures of the website */
    private function addEditorPages(): void
    {
        $lists = 'reviews|stories|offers|seminars';

        Route::controller(WebsiteController::class)->group(function () use ($lists) {
            Route::get('/', 'index')->name('index');
            Route::post('/categories', 'addCategory')->middleware('permission:course_categories.manage')->name('categories.store');
            Route::get('/sections/{id}', 'section')->name('section')->where('id', '[A-Za-z]+');
            Route::get('/lists/{list}', 'items')->name('items')->where('list', $lists);
            Route::get('/lists/{list}/new', 'item')->name('items.new')->where('list', $lists);
            Route::get('/lists/{list}/edit/{id}', 'item')->name('items.edit')->where('list', $lists);
            Route::match(['post', 'put', 'delete'], '/api/{path}', 'api')->name('api')
                ->where('path', "media|(sections|seo)/[A-Za-z]+|layout/[A-Za-z]+(\.[A-Za-z]+)?|($lists)(/[A-Za-z0-9-]+)?");
            Route::get('/{path}', 'api')->name('seo')->where('path', 'seo/[A-Za-z]+');
        });
    }

    /* What the website needs of a course, mentor or post and the dashboard has no field for */
    private function addDetailPages(): void
    {
        Route::controller(DetailController::class)
            ->prefix('details/{type}')
            ->name('details.')
            ->whereIn('type', array_keys(config('site')))
            ->group(function () {
                Route::get('/', 'index')->name('index');
                Route::get('/{id}', 'edit')->name('edit')->whereNumber('id');
                Route::put('/{id}', 'update')->name('update')->whereNumber('id');
            });
    }

    /* A new or changed course, published without a review */
    private function addCoursePages(): void
    {
        Route::controller(AdminCourseController::class)->prefix('courses')->name('courses.')->group(function () {
            Route::middleware('permission:courses.create')->group(function () {
                Route::get('/create', 'create')->name('create');
                Route::post('/', 'store')->name('store');
            });
            Route::middleware('permission:courses.edit')->group(function () {
                Route::get('/{id}/edit', 'edit')->name('edit')->whereNumber('id');
                Route::put('/{id}', 'update')->name('update')->whereNumber('id');
            });
        });
    }
}
