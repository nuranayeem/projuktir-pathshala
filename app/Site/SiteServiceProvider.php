<?php

namespace App\Site;

use Illuminate\Auth\Middleware\Authenticate;
use Illuminate\Auth\Middleware\RedirectIfAuthenticated;
use Illuminate\Contracts\Http\Kernel;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

/* Adds "Edit website" to the dashboard, and sends the public pages to the website: docs/site/README.md
   This is the only thing the dashboard knows about it: one line in bootstrap/providers.php */
class SiteServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        if (! $this->app->runningInConsole()) {
            OneDomain::useSharedAddress($this->app->make('request'));
        }
    }

    public function boot(): void
    {
        $this->app->make(Kernel::class)->prependMiddleware(OneDomain::class);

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
            ->post('/api/site/mail/{kind}', [MailController::class, 'send'])
            ->whereIn('kind', array_keys(SiteMail::TEXTS));
        Route::middleware('web')->get('/site-door/{token}', [AccountController::class, 'enter'])
            ->whereAlphaNumeric('token')->name('site.door');

        Route::pushMiddlewareToGroup('api', SafeVideoPath::class);
        Route::pushMiddlewareToGroup('api', RealAccounts::class);
        Route::pushMiddlewareToGroup('web', RealAccounts::class);
        Route::pushMiddlewareToGroup('api', SignInEmail::class);
        Route::pushMiddlewareToGroup('web', SignInEmail::class);
        Route::pushMiddlewareToGroup('web', RepairPages::class);
        Route::pushMiddlewareToGroup('web', ToWebsite::class);
        Route::pushMiddlewareToGroup('web', SignInLanguage::class);
        Route::pushMiddlewareToGroup('web', AddMenuItem::class);
        $this->addPages();
        $this->addAdminAddress();

        // The pages to sign in look like the website: our views are found before the ones of the dashboard
        if (config('website.url') !== '') {
            View::prependLocation(resource_path('views/site/theme'));
            $this->app->scoped(WebsiteTexts::class);
            Route::middleware('web')->get('/site-language/{language}', [AdminLanguage::class, 'change'])
                ->whereIn('language', array_keys(AdminLanguage::LANGUAGES))
                ->name('site.language');
        }

        if ($this->app->runningInConsole()) {
            $this->commands([ImportSite::class, UseBrand::class]);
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
            }
        });
    }

    private function addPages(): void
    {
        Route::middleware(['web', 'auth', 'role:admin', 'license', 'permission:frontend.pages'])
            ->prefix('admin/website')
            ->name('admin.website.')
            ->group(function () {
                Route::get('/language/{language}', [AdminLanguage::class, 'change'])
                    ->whereIn('language', array_keys(AdminLanguage::LANGUAGES))
                    ->name('language');

                Route::get('/orders/{status?}', [OrderController::class, 'index'])
                    ->whereIn('status', array_keys(OrderController::STATUSES))->name('orders');
                Route::put('/orders/{id}', [OrderController::class, 'update'])->where('id', '[a-f0-9]{24}')->name('orders.update');

                $this->addEditorPages();
                $this->addDetailPages();
                $this->addCoursePages();
            });
    }

    /* The texts and pictures of the website */
    private function addEditorPages(): void
    {
        $lists = 'reviews|stories|offers|seminars';

        Route::controller(WebsiteController::class)->group(function () use ($lists) {
            Route::get('/', 'index')->name('index');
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
