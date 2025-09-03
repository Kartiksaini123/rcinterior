<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\backend\DashboardController;
use App\Http\Controllers\backend\WebsiteSettingsController;
use App\Http\Controllers\backend\FinancialTermController;
use App\Http\Controllers\backend\ProjectExecutionTermController;
use App\Http\Controllers\backend\ScopeMaterialTermController;
use App\Http\Controllers\backend\WarrantyLegalTermController;
use App\Http\Controllers\backend\ForceMajeureTermController;
use App\Http\Controllers\backend\ImportantNoticeController;
use App\Http\Controllers\backend\ProjectTypeController;
use App\Http\Controllers\backend\ItemController;
use App\Http\Controllers\frontend\Auth\LoginController;
use App\Http\Controllers\frontend\Auth\RegisterController;
use App\Http\Controllers\frontend\Auth\ResetPasswordController;
use App\Http\Controllers\frontend\Auth\ConfirmAccountController;
use App\Http\Controllers\frontend\Auth\ForgotPasswordController;
use App\Http\Controllers\frontend\Auth\PasswordExpiredController;
use App\Http\Controllers\frontend\Auth\SocialLoginController;
use App\Http\Controllers\frontend\Auth\UpdatePasswordController;



Route::get('/', [HomeController::class, 'index'])->name('welcome');
Route::get('/clients/search', [ClientController::class, 'search'])->name('clients.search');

Route::post('/clients/store', [ClientController::class, 'store'])->name('clients.store');
Route::get('/clients/{id}/preview', [ClientController::class, 'preview'])->name('clients.preview');
Route::get('/clients/{id}/print', [ClientController::class, 'print'])->name('clients.print');
Route::get('/clients/{client}/download-pdf', [ClientController::class, 'downloadPdf'])->name('clients.download');




// Auth 

Route::get('login', [LoginController::class, 'showLoginForm'])->name('frontend.auth.login.form');
Route::post('login', [LoginController::class, 'login'])->name('frontend.auth.login');
Route::post('logout', [LoginController::class, 'logout'])->name('frontend.auth.logout');
Route::get('/logout', function () {
    Auth::logout();
    return redirect('/');
});

Route::get('/register', [RegisterController::class, 'showshowRegistrationFormForm'])->name('frontend.auth.register');

Route::post('/register', [RegisterController::class, 'showRegistrationForm'])->name('frontend.auth.register');
Route::prefix('auth')->name('frontend.auth.')->group(function () {

    // Reset Password Routes
    Route::get('password/reset', [ForgotPasswordController::class, 'showLinkRequestForm'])->name('password.request');
    Route::post('password/email', [ForgotPasswordController::class, 'sendResetLinkEmail'])->name('password.email');
    Route::get('password/reset/{token}', [ResetPasswordController::class, 'showResetForm'])->name('password.reset');
    Route::post('password/reset', [ResetPasswordController::class, 'reset'])->name('password.update');

    // Confirm Account Routes
    Route::get('account/confirm/{token}', [ConfirmAccountController::class, 'confirm'])->name('account.confirm');
    Route::get('account/confirm/resend/{user}', [ConfirmAccountController::class, 'resend'])->name('account.confirm.resend');

    // Password Expired Routes
    Route::get('password/expired', [PasswordExpiredController::class, 'showExpiredForm'])->name('password.expired');
    Route::post('password/expired', [PasswordExpiredController::class, 'update'])->name('password.expired.update');

    // Social Login Routes
    Route::get('social/{provider}', [SocialLoginController::class, 'redirect'])->name('social.redirect');
    Route::get('social/{provider}/callback', [SocialLoginController::class, 'callback'])->name('social.callback');

    // Update Password Routes
    Route::get('password/update', [UpdatePasswordController::class, 'showUpdateForm'])->name('password.update.form');
    Route::post('password/update', [UpdatePasswordController::class, 'update'])->name('password.update');
});
// admin Routes 

Route::middleware('auth')->get('/admin/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');
Route::middleware(['auth'])->group(function () {
    Route::get('/admin/website-settings', [WebsiteSettingsController::class, 'index'])->name('admin.website-settings.index');
    Route::post('/admin/admin/website-settings', [WebsiteSettingsController::class, 'update'])->name('admin.website-settings.update');
   Route::get('/admin/financial-terms', [FinancialTermController::class, 'index'])
        ->name('admin.financial-terms.index');

    Route::post('/admin/financial-terms', [FinancialTermController::class, 'store'])
        ->name('admin.financial-terms.store');

    Route::get('/admin/project-execution-terms', [ProjectExecutionTermController::class, 'index'])
        ->name('admin.project-execution-terms.index');

    Route::post('/admin/project-execution-terms', [ProjectExecutionTermController::class, 'store'])
        ->name('admin.project-execution-terms.store');

    Route::get('/admin/scope-materials-terms', [ScopeMaterialTermController::class, 'index'])
        ->name('admin.scope-materials-terms.index');

    Route::post('/admin/scope-materials-terms', [ScopeMaterialTermController::class, 'store'])
        ->name('admin.scope-materials-terms.store');

    Route::get('/admin/warranty-legal-terms', [WarrantyLegalTermController::class, 'index'])
        ->name('admin.warranty-legal-terms.index');

    Route::post('/admin/warranty-legal-terms', [WarrantyLegalTermController::class, 'store'])
        ->name('admin.warranty-legal-terms.store');

    Route::get('/admin/force-majeure-terms', [ForceMajeureTermController::class, 'index'])
        ->name('admin.force-majeure-terms.index');

    Route::post('/admin/force-majeure-terms', [ForceMajeureTermController::class, 'store'])
        ->name('admin.force-majeure-terms.store');
    
     Route::get('/admin/important-notice', [ImportantNoticeController::class, 'index'])
        ->name('admin.important-notice.index');

    Route::post('/admin/important-notice', [ImportantNoticeController::class, 'store'])
        ->name('admin.important-notice.store');

    Route::prefix('admin')->name('admin.')->group(function () {
        Route::resource('projecttype', ProjectTypeController::class);
    });
    Route::prefix('admin')->name('admin.')->group(function () {
    Route::resource('items', ItemController::class);
});


});