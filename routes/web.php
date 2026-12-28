
<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Admin\PermissionController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\HomepageManagerController;
use App\Http\Controllers\Admin\GlobalNoticeController;
use App\Http\Controllers\Admin\ActivityLogController;
use App\Http\Controllers\Admin\StorageController;
use App\Http\Controllers\Admin\BackupController;
use App\Http\Controllers\Admin\SeoController;
use App\Http\Controllers\Admin\BlogController as AdminBlogController;
use App\Http\Controllers\Admin\ExtraPageController;

use App\Http\Controllers\BlogController as PublicBlogController;
use App\Http\Controllers\LegalPageController;
use App\Http\Controllers\FrontController;
use App\Http\Controllers\PublicContactController;
use App\Http\Controllers\NewsletterSubscriptionController;
use App\Http\Controllers\PublicSearchController;

use App\Http\Controllers\Admin\ContactMessageController;
use App\Http\Controllers\Admin\NewsletterSubscriberController;

use App\Http\Controllers\CustomerProfileController;
use App\Http\Controllers\CustomerAuthController;
use App\Http\Controllers\CustomerDashboardController;
use App\Http\Controllers\CustomerProfileSettingsController;
use App\Http\Controllers\CustomerProfileAccessRequestController;

use App\Http\Controllers\Admin\CustomerAccountController;
use App\Http\Controllers\Admin\ProfileAccessRequestController as AdminProfileAccessRequestController;
use App\Http\Controllers\Admin\ProfileController as AdminProfileController;
use App\Http\Controllers\Admin\NotificationController as AdminNotificationController;

use App\Http\Middleware\EnsureCustomerApproved;
use App\Http\Middleware\RedirectIfCustomerAuthenticated;


/*
|--------------------------------------------------------------------------
| PUBLIC WEBSITE ROUTES
|--------------------------------------------------------------------------
*/

// Homepage and public directories
Route::get('/', [FrontController::class, 'index'])
    ->name('site.home');

Route::get('/profiles', [FrontController::class, 'allProfiles'])
    ->name('site.profiles.index');

Route::get('/companies', [FrontController::class, 'companyProfilesDirectory'])
    ->name('site.companies.index');

Route::get('/entrepreneurs', [FrontController::class, 'personalProfilesDirectory'])
    ->name('site.entrepreneurs.index');

Route::get('/company-profile', [FrontController::class, 'companyProfile'])
    ->name('site.company-profile');

Route::get('/personal-profile', [FrontController::class, 'personalProfile'])
    ->name('site.personal-profile');

Route::get('/about-us', [FrontController::class, 'aboutUs'])
    ->name('site.about-us');

Route::get('/contact-us', [FrontController::class, 'contactUs'])
    ->name('site.contact-us');


// Public form submissions with rate limiting
Route::post('/contact-us', [PublicContactController::class, 'store'])
    ->middleware('throttle:5,1')
    ->name('site.contact.submit');

Route::post('/newsletter/subscribe', [NewsletterSubscriptionController::class, 'store'])
    ->middleware('throttle:5,1')
    ->name('newsletter.subscribe');


// Public search with rate limiting
Route::get('/ajax/search', PublicSearchController::class)
    ->middleware('throttle:60,1')
    ->name('site.search');


// Legal pages
Route::get('terms-and-conditions', [LegalPageController::class, 'terms'])
    ->name('site.terms');

Route::get('privacy-policy', [LegalPageController::class, 'privacy'])
    ->name('site.privacy');


/*
|--------------------------------------------------------------------------
| CUSTOMER AUTHENTICATION ROUTES
|--------------------------------------------------------------------------
|
| Customer authentication uses its own guard and never shares admin credentials.
|
*/

Route::middleware(RedirectIfCustomerAuthenticated::class)->group(function () {

    // Login
    Route::get('/customer-login', [CustomerAuthController::class, 'showLogin'])
        ->name('customer.login');

    Route::post('/customer-login', [CustomerAuthController::class, 'login'])
        ->middleware('throttle:5,1')
        ->name('customer.login.submit');


    // Registration
    Route::get('/customer-register', [CustomerAuthController::class, 'showRegistration'])
        ->name('customer.register');

    Route::post('/customer-register', [CustomerAuthController::class, 'register'])
        ->middleware('throttle:5,1')
        ->name('customer.register.submit');


    // Forgot password
    Route::get('/customer-forgot-password', [CustomerAuthController::class, 'showForgotPassword'])
        ->name('customer.forgot-password');

    Route::post('/customer-forgot-password', [CustomerAuthController::class, 'sendResetLink'])
        ->middleware('throttle:3,1')
        ->name('customer.password.email');


    // Reset password
    Route::get('/customer-reset-password/{token}', [CustomerAuthController::class, 'showResetForm'])
        ->name('customer.reset-password');

    Route::post('/customer-reset-password', [CustomerAuthController::class, 'resetPassword'])
        ->middleware('throttle:5,1')
        ->name('customer.password.update');

});


// Customer email verification
Route::get('/customer-email-verification-notice', [CustomerAuthController::class, 'verificationNotice'])
    ->name('customer.verification.notice');

Route::post('/customer-email-verification/resend', [CustomerAuthController::class, 'resendVerification'])
    ->middleware('throttle:3,1')
    ->name('customer.verification.resend');

Route::get('/customer-email-verification/{id}/{hash}', [CustomerAuthController::class, 'verifyEmail'])
    ->middleware(['signed', 'throttle:6,1'])
    ->name('customer.verification.verify');


/*
|--------------------------------------------------------------------------
| APPROVED CUSTOMER ROUTES
|--------------------------------------------------------------------------
*/

Route::middleware(EnsureCustomerApproved::class)->group(function () {

    // Customer logout and dashboard
    Route::post('/customer-logout', [CustomerAuthController::class, 'logout'])
        ->name('customer.logout');

    Route::get('/customer-dashboard', [CustomerDashboardController::class, 'index'])
        ->name('customer.dashboard');

    Route::get('/customer-profile-history', [CustomerDashboardController::class, 'history'])
        ->name('customer.profile-history');


    // Profile access requests
    Route::post('/customer-profile-requests', [CustomerProfileAccessRequestController::class, 'store'])
        ->middleware('throttle:5,1')
        ->name('customer.profile-requests.store');


    // Customer profile settings
    Route::get('/customer-profile', [CustomerProfileSettingsController::class, 'edit'])
        ->name('customer.profile');

    Route::put('/customer-profile', [CustomerProfileSettingsController::class, 'update'])
        ->name('customer.profile.update');


    // Company profile
    Route::get('/customer-company-profile-update', [CustomerProfileController::class, 'editCompany'])
        ->name('customer.company-profile-update');

    Route::post('/customer-company-profile-update', [CustomerProfileController::class, 'storeCompany'])
        ->middleware('throttle:10,1')
        ->name('customer.profiles.company.store');

    Route::put('/customer-company-profile-update/{profile}', [CustomerProfileController::class, 'updateCompany'])
        ->middleware('throttle:10,1')
        ->name('customer.profiles.company.update');


    // Personal profile
    Route::get('/customer-personal-profile-update', [CustomerProfileController::class, 'editPersonal'])
        ->name('customer.personal-profile-update');

    Route::post('/customer-personal-profile-update', [CustomerProfileController::class, 'storePersonal'])
        ->middleware('throttle:10,1')
        ->name('customer.profiles.personal.store');

    Route::put('/customer-personal-profile-update/{profile}', [CustomerProfileController::class, 'updatePersonal'])
        ->middleware('throttle:10,1')
        ->name('customer.profiles.personal.update');

});


/*
|--------------------------------------------------------------------------
| LEGACY HOME ROUTE
|--------------------------------------------------------------------------
|
| Prevent the default Laravel /home dashboard from being displayed.
|
*/

Route::get('/home', function () {

    $admin = \Illuminate\Support\Facades\Auth::guard('web')->user();

    if ($admin) {
        return $admin->can('access.admin')
            ? redirect()->route('admin.dashboard')
            : redirect()->route('site.home');
    }

    if (\Illuminate\Support\Facades\Auth::guard('customer')->check()) {
        return redirect()->route('customer.dashboard');
    }

    return redirect()->route('site.home');

})->name('home');


/*
|--------------------------------------------------------------------------
| PUBLIC BLOG ROUTES
|--------------------------------------------------------------------------
*/

Route::get('/blog', [PublicBlogController::class, 'index'])
    ->name('blog.index');

Route::get('/blog/{post:slug}', [PublicBlogController::class, 'show'])
    ->name('blog.show');


/*
|--------------------------------------------------------------------------
| ADMIN ROUTES
|--------------------------------------------------------------------------
*/

Route::prefix('admin')
    ->name('admin.')
    ->middleware(\App\Http\Middleware\RecordAdminActivity::class)
    ->group(function () {

        // Admin authentication
        Route::middleware(\App\Http\Middleware\RedirectIfAdminAuthenticated::class)->group(function () {

            Route::get('/login', [AuthController::class, 'loginPage'])
                ->name('login');

            Route::post('/login', [AuthController::class, 'login'])
                ->middleware('throttle:5,1')
                ->name('login.submit');

            Route::get('/forgot-password', [AuthController::class, 'forgotPasswordPage'])
                ->name('forgot');

            Route::post('/forgot-password', [AuthController::class, 'checkEmail'])
                ->middleware('throttle:3,1')
                ->name('forgot.submit');

            Route::get('/reset-password/{token}', [AuthController::class, 'resetPasswordPage'])
                ->name('reset.form');

            Route::post('/reset-password/{token}', [AuthController::class, 'resetPassword'])
                ->middleware('throttle:3,1')
                ->name('reset.submit');

        });


        // Admin logout
        Route::post('/logout', [AuthController::class, 'logout'])
            ->middleware(\App\Http\Middleware\EnsureAdminAuthenticated::class)
            ->name('logout');


        // Protected admin panel
        Route::middleware([
            \App\Http\Middleware\EnsureAdminAuthenticated::class,
            'can:access.admin'
        ])->group(function () {

            Route::get('/dashboard', [DashboardController::class, 'index'])
                ->name('dashboard');


            // Customer registration notifications
            Route::get('/notifications/customer-registrations', [AdminNotificationController::class, 'customerRegistrations'])
                ->middleware('can:customers.manage')
                ->name('notifications.customer-registrations');


            // Contact messages
            Route::get('/contact-messages', [ContactMessageController::class, 'index'])
                ->middleware('can:contact-messages.manage')
                ->name('contact-messages.index');

            Route::get('/contact-messages/{contactMessage}', [ContactMessageController::class, 'show'])
                ->middleware('can:contact-messages.manage')
                ->name('contact-messages.show');

            Route::post('/contact-messages/{contactMessage}/toggle-read', [ContactMessageController::class, 'toggleRead'])
                ->middleware('can:contact-messages.manage')
                ->name('contact-messages.toggle-read');

            Route::delete('/contact-messages/{contactMessage}', [ContactMessageController::class, 'destroy'])
                ->middleware('can:contact-messages.manage')
                ->name('contact-messages.destroy');


            // Newsletter subscribers
            Route::get('/newsletter-subscribers', [NewsletterSubscriberController::class, 'index'])
                ->middleware('can:settings.manage')
                ->name('newsletter-subscribers.index');

            Route::post('/newsletter-subscribers/{subscriber}/toggle-status', [NewsletterSubscriberController::class, 'toggleStatus'])
                ->middleware('can:settings.manage')
                ->name('newsletter-subscribers.toggle-status');

            Route::delete('/newsletter-subscribers/{subscriber}', [NewsletterSubscriberController::class, 'destroy'])
                ->middleware('can:settings.manage')
                ->name('newsletter-subscribers.destroy');


            // Customer accounts
            Route::get('/customer-accounts', [CustomerAccountController::class, 'index'])
                ->middleware('can:customers.manage')
                ->name('customer-accounts.index');

            Route::delete('/customer-accounts/bulk-delete', [CustomerAccountController::class, 'bulkDestroy'])
                ->middleware('can:customers.manage')
                ->name('customer-accounts.bulk-destroy');

            Route::get('/customer-accounts/{customer}/edit', [CustomerAccountController::class, 'edit'])
                ->middleware('can:customers.manage')
                ->name('customer-accounts.edit');

            Route::put('/customer-accounts/{customer}', [CustomerAccountController::class, 'update'])
                ->middleware('can:customers.manage')
                ->name('customer-accounts.update');

            Route::post('/customer-accounts/{customer}/toggle-status', [CustomerAccountController::class, 'toggleStatus'])
                ->middleware('can:customers.manage')
                ->name('customer-accounts.toggle-status');

            Route::post('/customer-accounts/{customer}/approve', [CustomerAccountController::class, 'approve'])
                ->middleware('can:customers.manage')
                ->name('customer-accounts.approve');

            Route::post('/customer-accounts/{customer}/reject', [CustomerAccountController::class, 'reject'])
                ->middleware('can:customers.manage')
                ->name('customer-accounts.reject');

            Route::delete('/customer-accounts/{customer}', [CustomerAccountController::class, 'destroy'])
                ->middleware('can:customers.manage')
                ->name('customer-accounts.destroy');


            // Profile access requests
            Route::get('/profile-requests', [AdminProfileAccessRequestController::class, 'index'])
                ->middleware('can:profile-requests.manage')
                ->name('profile-requests.index');

            Route::get('/profile-requests/{profileRequest}', [AdminProfileAccessRequestController::class, 'show'])
                ->middleware('can:profile-requests.manage')
                ->name('profile-requests.show');

            Route::post('/profile-requests/{profileRequest}/approve', [AdminProfileAccessRequestController::class, 'approve'])
                ->middleware('can:profile-requests.manage')
                ->name('profile-requests.approve');

            Route::post('/profile-requests/{profileRequest}/reject', [AdminProfileAccessRequestController::class, 'reject'])
                ->middleware('can:profile-requests.manage')
                ->name('profile-requests.reject');


            // Profile management
            Route::get('/profiles', [AdminProfileController::class, 'index'])
                ->middleware('can:profiles.manage')
                ->name('profiles.index');

            Route::get('/profiles/individual', [AdminProfileController::class, 'individualProfiles'])
                ->middleware('can:profiles.manage')
                ->name('profiles.individual');

            Route::get('/profiles/companies', [AdminProfileController::class, 'companyProfiles'])
                ->middleware('can:profiles.manage')
                ->name('profiles.companies');

            Route::get('/profiles/revision-history', [AdminProfileController::class, 'revisionHistory'])
                ->middleware('can:profiles.manage')
                ->name('profiles.revision-history');

            Route::get('/profiles/trash', [AdminProfileController::class, 'trash'])
                ->middleware('can:profiles.manage')
                ->name('profiles.trash');

            Route::post('/profiles/trash/restore', [AdminProfileController::class, 'bulkRestore'])
                ->middleware('can:profiles.manage')
                ->name('profiles.trash.bulk-restore');

            Route::post('/profiles/trash/{profile}/restore', [AdminProfileController::class, 'restore'])
                ->middleware('can:profiles.manage')
                ->name('profiles.trash.restore');

            Route::get('/profiles/verification-center', [AdminProfileController::class, 'verificationCenter'])
                ->middleware('can:profiles.manage')
                ->name('profiles.verification-center');

            Route::post('/profiles/{profile}/verification', [AdminProfileController::class, 'toggleVerification'])
                ->middleware('can:profiles.manage')
                ->name('profiles.verification.update');

            Route::post('/profiles/{profile}/toggle-status', [AdminProfileController::class, 'toggleStatus'])
                ->middleware('can:profiles.manage')
                ->name('profiles.toggle-status');

            Route::get('/profiles/submissions', [AdminProfileController::class, 'submissions'])
                ->middleware('can:profiles.manage')
                ->name('profiles.submissions');

            Route::get('/profiles/create', [AdminProfileController::class, 'create'])
                ->middleware('can:profiles.manage')
                ->name('profiles.create');

            Route::post('/profiles', [AdminProfileController::class, 'store'])
                ->middleware('can:profiles.manage')
                ->name('profiles.store');

            Route::get('/profiles/{profile}/edit', [AdminProfileController::class, 'edit'])
                ->middleware('can:profiles.manage')
                ->name('profiles.edit');

            Route::put('/profiles/{profile}', [AdminProfileController::class, 'update'])
                ->middleware('can:profiles.manage')
                ->name('profiles.update');

            Route::delete('/profiles/bulk-delete', [AdminProfileController::class, 'bulkDestroy'])
                ->middleware('can:profiles.manage')
                ->name('profiles.bulk-destroy');

            Route::delete('/profiles/{profile}', [AdminProfileController::class, 'destroy'])
                ->middleware('can:profiles.manage')
                ->name('profiles.destroy');

            Route::get('/profiles/{profile}/history', [AdminProfileController::class, 'history'])
                ->middleware('can:profiles.manage')
                ->name('profiles.history');

            Route::get('/profile-versions/{version}/review', [AdminProfileController::class, 'review'])
                ->middleware('can:profiles.manage')
                ->name('profiles.review');

            Route::post('/profile-versions/{version}/approve', [AdminProfileController::class, 'approve'])
                ->middleware('can:profiles.manage')
                ->name('profiles.approve');

            Route::post('/profile-versions/{version}/return', [AdminProfileController::class, 'returnForChanges'])
                ->middleware('can:profiles.manage')
                ->name('profiles.return');

            Route::post('/profile-versions/{version}/reject', [AdminProfileController::class, 'reject'])
                ->middleware('can:profiles.manage')
                ->name('profiles.reject');


            // User, role and permission management
            Route::resource('/users', UserController::class)
                ->except('show')
                ->middleware('can:users.manage');

            Route::resource('/roles', RoleController::class)
                ->except('show')
                ->middleware('can:roles.manage');

            Route::resource('/permissions', PermissionController::class)
                ->except('show')
                ->middleware('can:permissions.manage');


            // Settings
            Route::get('/settings', [SettingController::class, 'index'])
                ->middleware('can:settings.manage')
                ->name('settings.index');

            Route::put('/settings', [SettingController::class, 'update'])
                ->middleware('can:settings.manage')
                ->name('settings.update');


            // Homepage manager
            Route::get('/homepage-manager', [HomepageManagerController::class, 'index'])
                ->middleware('can:settings.manage')
                ->name('homepage-manager.index');

            Route::put('/homepage-manager', [HomepageManagerController::class, 'update'])
                ->middleware('can:settings.manage')
                ->name('homepage-manager.update');

            Route::post('/homepage-manager/profile-sections', [HomepageManagerController::class, 'storeProfileSection'])
                ->middleware('can:settings.manage')
                ->name('homepage-manager.profile-sections.store');

            Route::put('/homepage-manager/profile-sections/{section}', [HomepageManagerController::class, 'updateProfileSection'])
                ->middleware('can:settings.manage')
                ->name('homepage-manager.profile-sections.update');

            Route::delete('/homepage-manager/profile-sections/{section}', [HomepageManagerController::class, 'destroyProfileSection'])
                ->middleware('can:settings.manage')
                ->name('homepage-manager.profile-sections.destroy');


            // Global notice
            Route::get('/global-notice', [GlobalNoticeController::class, 'index'])
                ->middleware('can:settings.manage')
                ->name('global-notice.index');

            Route::put('/global-notice', [GlobalNoticeController::class, 'update'])
                ->middleware('can:settings.manage')
                ->name('global-notice.update');


            // Activity logs
            Route::get('/activity', [ActivityLogController::class, 'index'])
                ->middleware('can:activity.view')
                ->name('activity.index');

            Route::post('/activity/prune', [ActivityLogController::class, 'prune'])
                ->middleware(['can:activity.cleanup', 'throttle:5,1'])
                ->name('activity.prune');


            // Storage management
            Route::get('/storage', [StorageController::class, 'index'])
                ->middleware('can:storage.view')
                ->name('storage.index');

            Route::post('/storage/cleanup', [StorageController::class, 'cleanup'])
                ->middleware(['can:storage.cleanup', 'throttle:5,1'])
                ->name('storage.cleanup');


            // Backups
            Route::get('/backups', [BackupController::class, 'index'])
                ->middleware('can:backups.manage')
                ->name('backups.index');

            Route::post('/backups', [BackupController::class, 'create'])
                ->middleware(['can:backups.manage', 'throttle:3,1'])
                ->name('backups.create');

            Route::get('/backups/download/{filename}', [BackupController::class, 'download'])
                ->middleware('can:backups.manage')
                ->name('backups.download');

            Route::delete('/backups/{filename}', [BackupController::class, 'destroy'])
                ->middleware('can:backups.manage')
                ->name('backups.destroy');

            Route::post('/backups/maintenance', [BackupController::class, 'maintenance'])
                ->middleware('can:backups.manage')
                ->name('backups.maintenance');

            Route::post('/backups/clear-cache', [BackupController::class, 'clearCache'])
                ->middleware('can:backups.manage')
                ->name('backups.cache');


            // SEO management
            Route::get('/seo', [SeoController::class, 'index'])
                ->middleware('can:seo.manage')
                ->name('seo.index');

            Route::put('/seo/global', [SeoController::class, 'globalUpdate'])
                ->middleware('can:seo.manage')
                ->name('seo.global');

            Route::post('/seo/pages', [SeoController::class, 'store'])
                ->middleware('can:seo.manage')
                ->name('seo.pages.store');

            Route::put('/seo/pages/{page}', [SeoController::class, 'update'])
                ->middleware('can:seo.manage')
                ->name('seo.pages.update');

            Route::delete('/seo/pages/{page}', [SeoController::class, 'destroy'])
                ->middleware('can:seo.manage')
                ->name('seo.pages.destroy');


            // Admin blog
            Route::resource('/blog', AdminBlogController::class)
                ->except('show')
                ->middleware('can:blog.manage');


            // Extra pages
            Route::get('/extra-pages', [ExtraPageController::class, 'index'])
                ->middleware('can:extra-pages.manage')
                ->name('extra-pages.index');

            Route::put('/extra-pages/{extraPage}', [ExtraPageController::class, 'update'])
                ->middleware('can:extra-pages.manage')
                ->name('extra-pages.update');

        });

    });


/*
|--------------------------------------------------------------------------
| PUBLIC PROFILE ROUTE
|--------------------------------------------------------------------------
|
| Keep this catch-all route LAST.
|
*/

Route::get('/{profile:slug}', [FrontController::class, 'showProfile'])
    ->where('profile', '[A-Za-z0-9._-]+')
    ->name('site.profile.show');
