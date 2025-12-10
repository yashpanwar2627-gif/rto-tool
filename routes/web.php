<?php

use App\Http\Controllers\Accessories;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\ApplicationController as AdminApplicationController;
use App\Http\Controllers\Admin\DocumentController as AdminDocumentController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Auth\PasswordResetController;
use App\Http\Controllers\Auth\ProfileController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Customer\ApplicationController;
use App\Http\Controllers\Customer\CustomerDashboardController;
use App\Http\Controllers\Customer\DocumentController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Section;
use App\Models\User;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return redirect()->route('login');
})->name('home');

/*
|--------------------------------------------------------------------------
| Guest Routes (Unauthenticated Users Only)
|--------------------------------------------------------------------------
*/

Route::middleware('guest')->group(function () {
    // Login
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);

    // Registration
    Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
    Route::post('/register', [RegisterController::class, 'register']);

    // Email Verification
    Route::get('/email/verify/{token}', [RegisterController::class, 'verify'])->name('verification.verify');
    Route::post('/email/resend', [RegisterController::class, 'resendVerification'])->name('verification.resend');

    // Password Reset
    Route::get('/password/forgot', [PasswordResetController::class, 'showForgotForm'])->name('password.request');
    Route::post('/password/forgot', [PasswordResetController::class, 'sendResetLink'])->name('password.email');
    Route::get('/password/reset/{token}', [PasswordResetController::class, 'showResetForm'])->name('password.reset');
    Route::post('/password/reset', [PasswordResetController::class, 'reset'])->name('password.update');
});

/*
|--------------------------------------------------------------------------
| Authenticated Routes
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {
    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Dashboard redirect based on role
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Profile
    Route::get('/profile', [ProfileController::class, 'show'])->name('profile');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [ProfileController::class, 'changePassword'])->name('profile.password');
    
    // Site Settings
    Route::get('/site-settings', [ProfileController::class, 'siteSettings'])->name('site-settings');
    Route::post('/site-settings', [ProfileController::class, 'updateSiteSettings'])->name('site-settings.update');
    
    // API for districts
    Route::get('/api/districts', [ProfileController::class, 'getDistricts'])->name('api.districts');

    /*
    |--------------------------------------------------------------------------
    | Vahan AFMS Route (for admin roles)
    |--------------------------------------------------------------------------
    */
    $adminRoles = implode(',', [
        User::ROLE_SUPER_ADMIN,
        User::ROLE_PARTNER,
        User::ROLE_ADMIN_STATE,
        User::ROLE_ADMIN_DISTRICT,
    ]);
    Route::middleware(['role:' . $adminRoles])->group(function () {
        Route::get('/vahan-afms', function () {
            return view('vahan.afms');
        })->name('vahan.afms');
    });

    /*
    |--------------------------------------------------------------------------
    | Super Admin & Partner Routes
    |--------------------------------------------------------------------------
    */
    Route::middleware(['role:' . User::ROLE_SUPER_ADMIN . ',' . User::ROLE_PARTNER])->prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
        Route::get('/api/district-users', [AdminDashboardController::class, 'getDistrictUsers'])->name('api.district-users');
        Route::get('/api/state-stats', [AdminDashboardController::class, 'getStateStats'])->name('api.state-stats');
        Route::get('/api/district-applications', [AdminDashboardController::class, 'getDistrictApplications'])->name('api.district-applications');
        Route::get('/api/district-users-list', [AdminDashboardController::class, 'getDistrictUsersList'])->name('api.district-users-list');
        Route::resource('users', UserController::class);
        
        // Application Management
        Route::resource('applications', AdminApplicationController::class)->except(['create', 'store']);
        Route::patch('/applications/{application}/status', [AdminApplicationController::class, 'updateStatus'])->name('applications.update-status');
        Route::post('/applications/{application}/reserve', [AdminApplicationController::class, 'reserve'])->name('applications.reserve');
        Route::post('/applications/{application}/confirm', [AdminApplicationController::class, 'confirm'])->name('applications.confirm');
        
        // Document Management
        Route::get('/documents/{document}', [AdminDocumentController::class, 'show'])->name('documents.show');
        Route::get('/documents/{document}/download', [AdminDocumentController::class, 'download'])->name('documents.download');
    });

    /*
    |--------------------------------------------------------------------------
    | State Admin Routes
    |--------------------------------------------------------------------------
    */
    Route::middleware(['role:' . User::ROLE_ADMIN_STATE])->prefix('state-admin')->name('state-admin.')->group(function () {
        Route::get('/dashboard', [\App\Http\Controllers\StateAdmin\StateAdminDashboardController::class, 'index'])->name('dashboard');
        Route::get('/api/district-stats', [\App\Http\Controllers\StateAdmin\StateAdminDashboardController::class, 'getDistrictStats'])->name('api.district-stats');
        
        // User Management for State Admin
        Route::resource('users', \App\Http\Controllers\StateAdmin\UserController::class);
        
        // Application Management
        Route::get('/applications', [\App\Http\Controllers\StateAdmin\ApplicationController::class, 'index'])->name('applications.index');
        Route::get('/applications/{application}', [\App\Http\Controllers\StateAdmin\ApplicationController::class, 'show'])->name('applications.show');
        Route::get('/applications/{application}/edit', [\App\Http\Controllers\StateAdmin\ApplicationController::class, 'edit'])->name('applications.edit');
        Route::put('/applications/{application}', [\App\Http\Controllers\StateAdmin\ApplicationController::class, 'update'])->name('applications.update');
        Route::post('/applications/{application}/reserve', [\App\Http\Controllers\StateAdmin\ApplicationController::class, 'reserve'])->name('applications.reserve');
        Route::post('/applications/{application}/confirm', [\App\Http\Controllers\StateAdmin\ApplicationController::class, 'confirm'])->name('applications.confirm');
        Route::delete('/applications/{application}', [\App\Http\Controllers\StateAdmin\ApplicationController::class, 'destroy'])->name('applications.destroy');
        
        // Document Management
        Route::get('/documents/{document}', [\App\Http\Controllers\StateAdmin\DocumentController::class, 'show'])->name('documents.show');
        Route::get('/documents/{document}/download', [\App\Http\Controllers\StateAdmin\DocumentController::class, 'download'])->name('documents.download');
    });

    /*
    |--------------------------------------------------------------------------
    | District Admin Routes
    |--------------------------------------------------------------------------
    */
    Route::middleware(['role:' . User::ROLE_ADMIN_DISTRICT])->prefix('district-admin')->name('district-admin.')->group(function () {
        Route::get('/dashboard', [\App\Http\Controllers\DistrictAdmin\DistrictAdminDashboardController::class, 'index'])->name('dashboard');
        
        // User Management for District Admin
        Route::resource('users', \App\Http\Controllers\DistrictAdmin\UserController::class);
        
        // Application Management for District Admin
        Route::get('/applications', [\App\Http\Controllers\DistrictAdmin\ApplicationController::class, 'index'])->name('applications.index');
        Route::get('/applications/{application}', [\App\Http\Controllers\DistrictAdmin\ApplicationController::class, 'show'])->name('applications.show');
        Route::get('/applications/{application}/edit', [\App\Http\Controllers\DistrictAdmin\ApplicationController::class, 'edit'])->name('applications.edit');
        Route::put('/applications/{application}', [\App\Http\Controllers\DistrictAdmin\ApplicationController::class, 'update'])->name('applications.update');
        Route::post('/applications/{application}/reserve', [\App\Http\Controllers\DistrictAdmin\ApplicationController::class, 'reserve'])->name('applications.reserve');
        Route::post('/applications/{application}/confirm', [\App\Http\Controllers\DistrictAdmin\ApplicationController::class, 'confirm'])->name('applications.confirm');
        Route::delete('/applications/{application}', [\App\Http\Controllers\DistrictAdmin\ApplicationController::class, 'destroy'])->name('applications.destroy');
        
        // Document Management
        Route::get('/documents/{document}', [\App\Http\Controllers\DistrictAdmin\DocumentController::class, 'show'])->name('documents.show');
        Route::get('/documents/{document}/download', [\App\Http\Controllers\DistrictAdmin\DocumentController::class, 'download'])->name('documents.download');
    });

    /*
    |--------------------------------------------------------------------------
    | Document Processor Routes
    |--------------------------------------------------------------------------
    */
    Route::middleware(['role:' . User::ROLE_DOCUMENT_PROCESSOR])->prefix('processor')->name('processor.')->group(function () {
        Route::get('/dashboard', [\App\Http\Controllers\Processor\ProcessorDashboardController::class, 'index'])->name('dashboard');
        
        // Applications
        Route::resource('applications', \App\Http\Controllers\Processor\ApplicationController::class)->only(['index', 'create', 'store', 'show', 'edit', 'update']);
        Route::post('/applications/{application}/submit', [\App\Http\Controllers\Processor\ApplicationController::class, 'submit'])->name('applications.submit');
        Route::post('/applications/{application}/assign-accessories', [\App\Http\Controllers\Processor\ApplicationController::class, 'assignToAccessories'])->name('applications.assign-accessories');
        
        // Documents
        Route::get('/documents/{document}', [\App\Http\Controllers\Processor\DocumentController::class, 'show'])->name('documents.show');
        Route::get('/documents/{document}/download', [\App\Http\Controllers\Processor\DocumentController::class, 'download'])->name('documents.download');
        Route::delete('/documents/{document}', [\App\Http\Controllers\Processor\DocumentController::class, 'destroy'])->name('documents.destroy');
    });

    /*
    |--------------------------------------------------------------------------
    | Billing Manager Routes
    |--------------------------------------------------------------------------
    */
    Route::middleware(['role:' . User::ROLE_BILLING_MANAGER])->prefix('billing')->name('billing.')->group(function () {
        Route::get('/dashboard', [\App\Http\Controllers\Billing\BillingDashboardController::class, 'index'])->name('dashboard');
        
        // Applications
        Route::get('/applications', [\App\Http\Controllers\Billing\ApplicationController::class, 'index'])->name('applications.index');
        Route::get('/applications/{application}', [\App\Http\Controllers\Billing\ApplicationController::class, 'show'])->name('applications.show');
        Route::post('/applications/{application}/mark-paid', [\App\Http\Controllers\Billing\ApplicationController::class, 'markPaid'])->name('applications.mark-paid');
        Route::post('/applications/{application}/mark-failed', [\App\Http\Controllers\Billing\ApplicationController::class, 'markFailed'])->name('applications.mark-failed');
        Route::post('/applications/{application}/refund', [\App\Http\Controllers\Billing\ApplicationController::class, 'refund'])->name('applications.refund');
    });

    /*
    |--------------------------------------------------------------------------
    | Accessories Manager Routes
    |--------------------------------------------------------------------------
    */
    Route::middleware(['role:' . User::ROLE_ACCESSORIES_MANAGER])->prefix('accessories')->name('accessories.')->group(function () {
        Route::get('/dashboard', [Accessories\AccessoriesDashboardController::class, 'index'])->name('dashboard');
        
        // Applications
        Route::get('/applications', [Accessories\ApplicationController::class, 'index'])->name('applications.index');
        Route::get('/applications/{application}', [Accessories\ApplicationController::class, 'show'])->name('applications.show');
        Route::post('/applications/{application}/assign-section', [Accessories\ApplicationController::class, 'assignToSection'])->name('applications.assign-section');
        Route::post('/applications/{application}/assign-billing', [Accessories\ApplicationController::class, 'assignToBilling'])->name('applications.assign-billing');
        Route::post('/applications/{application}/unassign-section', [Accessories\ApplicationController::class, 'unassignSection'])->name('applications.unassign-section');
        Route::post('/applications/{application}/unassign-billing', [Accessories\ApplicationController::class, 'unassignBilling'])->name('applications.unassign-billing');

        // Documents
        Route::get('/documents/{document}', [Accessories\DocumentController::class, 'show'])->name('documents.show');
        Route::get('/documents/{document}/download', [Accessories\DocumentController::class, 'download'])->name('documents.download');

        // Section Users Management
        Route::get('/section-users', [Accessories\SectionUserController::class, 'index'])->name('section-users.index');
        Route::get('/section-users/create', [Accessories\SectionUserController::class, 'create'])->name('section-users.create');
        Route::post('/section-users', [Accessories\SectionUserController::class, 'store'])->name('section-users.store');
        Route::get('/section-users/{sectionUser}', [Accessories\SectionUserController::class, 'show'])->name('section-users.show');
        Route::get('/section-users/{sectionUser}/edit', [Accessories\SectionUserController::class, 'edit'])->name('section-users.edit');
        Route::put('/section-users/{sectionUser}', [Accessories\SectionUserController::class, 'update'])->name('section-users.update');
        Route::delete('/section-users/{sectionUser}', [Accessories\SectionUserController::class, 'destroy'])->name('section-users.destroy');
    });

    /*
    |--------------------------------------------------------------------------
    | Accessory Section Routes (Fitness, GPS, Speed Cam, etc.)
    |--------------------------------------------------------------------------
    */
    $sectionRoles = implode(',', [
        User::ROLE_SECTION_FITNESS,
        User::ROLE_SECTION_GPS,
        User::ROLE_SECTION_SPEED_CAM,
        User::ROLE_SECTION_REFLECTIVE_TAPE,
        User::ROLE_SECTION_FIRE_CYLINDER,
        User::ROLE_SECTION_FIRST_AID,
    ]);
    Route::middleware(['role:' . $sectionRoles])->prefix('section')->name('section.')->group(function () {
        Route::get('/dashboard', [Section\SectionDashboardController::class, 'index'])->name('dashboard');
        
        // Applications
        Route::get('/applications', [Section\ApplicationController::class, 'index'])->name('applications.index');
        Route::get('/applications/{application}', [Section\ApplicationController::class, 'show'])->name('applications.show');
    });

    /*
    |--------------------------------------------------------------------------
    | Customer Routes
    |--------------------------------------------------------------------------
    */
    Route::middleware(['role:' . User::ROLE_CUSTOMER, 'profile.complete'])->prefix('customer')->name('customer.')->group(function () {
        // Dashboard
        Route::get('/dashboard', [CustomerDashboardController::class, 'index'])->name('dashboard');
        Route::get('/notifications', [CustomerDashboardController::class, 'notifications'])->name('notifications');
        
        // Application Download
        Route::get('/applications/{application}/download', [ApplicationController::class, 'download'])->name('applications.download');
    });
});
