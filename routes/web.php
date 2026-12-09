<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Artisan;
use App\Http\Controllers\Web\HomeController;
use App\Http\Controllers\Admin\AdminAuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\QuotationController;
use App\Http\Controllers\Admin\CompanySettingController;

Route::get('/', [HomeController::class, 'index'])->name('/');
Route::get('/home', [HomeController::class, 'index'])->name('home');

Route::name('admin.')->prefix('admin')->group(function () {
    Route::get('/', [AdminAuthController::class, 'index']);

    Route::get('login', [AdminAuthController::class, 'login'])->name('login');
    Route::post('login', [AdminAuthController::class, 'postLogin'])->name('login.post')->middleware('throttle:5,1');
    Route::get('forget-password', [AdminAuthController::class, 'showForgetPasswordForm'])->name('forget.password.get');
    Route::post('forget-password', [AdminAuthController::class, 'submitForgetPasswordForm'])->name('forget.password.post');
    Route::get('reset-password/{token}', [AdminAuthController::class, 'showResetPasswordForm'])->name('reset.password.get');
    Route::post('reset-password', [AdminAuthController::class, 'submitResetPasswordForm'])->name('reset.password.post');

    Route::middleware(['admin'])->group(function () {
        Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');

        Route::get('change-password', [AdminAuthController::class, 'changePassword'])->name('change.password');
        Route::post('update-password', [AdminAuthController::class, 'updatePassword'])->name('update.password');
        Route::get('logout', [AdminAuthController::class, 'logout'])->name('logout');
        Route::get('profile', [AdminAuthController::class, 'adminProfile'])->name('profile');
        Route::post('profile', [AdminAuthController::class, 'updateAdminProfile'])->name('update.profile');

        // Quotations
        Route::prefix('quotations')->name('quotations.')->group(function () {
            Route::get('/', [QuotationController::class, 'index'])->name('index');
            Route::get('/create', [QuotationController::class, 'create'])->name('create');
            Route::post('/', [QuotationController::class, 'store'])->name('store');
            Route::get('/{id}', [QuotationController::class, 'show'])->name('show');
            Route::get('/{id}/edit', [QuotationController::class, 'edit'])->name('edit');
            Route::put('/{id}', [QuotationController::class, 'update'])->name('update');
            Route::delete('/{id}', [QuotationController::class, 'destroy'])->name('destroy');
            Route::post('/{id}/duplicate', [QuotationController::class, 'duplicate'])->name('duplicate');
            Route::post('/{id}/status', [QuotationController::class, 'updateStatus'])->name('status');
            Route::get('/{id}/pdf', [QuotationController::class, 'pdf'])->name('pdf');
        });

        // Company Settings
        Route::prefix('settings')->name('settings.')->group(function () {
            Route::get('/', [CompanySettingController::class, 'index'])->name('index');
            Route::post('/', [CompanySettingController::class, 'update'])->name('update');
        });
    });
});

Route::match(['get', 'post'], '/run-migrations', function () {
    try {
        Artisan::call('migrate', ['--force' => true]);
        $migrateOutput = Artisan::output();
        Artisan::call('optimize:clear');
        return response("Migration & cache clear completed successfully!\n\n" . $migrateOutput, 200)->header('Content-Type', 'text/plain');
    } catch (\Exception $e) {
        return response("Migration failed: " . $e->getMessage(), 500)->header('Content-Type', 'text/plain');
    }
})->name('db.migrate');

Route::get('/db-update', function () {
    return redirect()->route('db.migrate');
})->name('db.update');

