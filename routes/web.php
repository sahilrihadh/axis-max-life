<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BranchUploadController;
use App\Http\Controllers\Admin\BranchController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\SettingsController;
use App\Http\Controllers\Admin\AdminAuthController;


// Public upload routes
Route::get('/', [BranchUploadController::class, 'index'])->name('upload.index');
Route::post('/verify-branch', [BranchUploadController::class, 'verifyBranch'])->name('upload.verify');
Route::get('/upload/{branchCode}', [BranchUploadController::class, 'showUploadForm'])->name('upload.form');
Route::post('/upload/{branchCode}', [BranchUploadController::class, 'uploadImages'])->name('upload.images');
Route::get('/upload/success/{branchCode}', [BranchUploadController::class, 'success'])->name('upload.success');

// Admin routes (protected)
Route::prefix('admin')->name('admin.')->group(function () {

    // Admin Login (Public)
    Route::get('/login', [AdminAuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AdminAuthController::class, 'login'])->name('login.submit');
    Route::post('/logout', [AdminAuthController::class, 'logout'])->name('logout');

    // Protected Admin Routes
    Route::middleware(['auth'])->group(function () {

        // Dashboard
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
        Route::get('/dashboard/chart-data', [DashboardController::class, 'getChartData'])->name('dashboard.chart');
        Route::get('/dashboard/search', [DashboardController::class, 'search'])->name('dashboard.search');

        // Branch CRUD
        Route::resource('branches', BranchController::class);

        Route::delete('/branches/image/{id}', [BranchController::class, 'deleteImage'])->name('branches.image.delete');
        Route::post('/branches/images/bulk-delete', [BranchController::class, 'bulkDeleteImages'])->name('branches.images.bulk-delete');
        Route::get('/branches/statistics/overview', [BranchController::class, 'statistics'])->name('branches.statistics');
        Route::get('/branches/export/data', [BranchController::class, 'export'])->name('branches.export');

        // Settings
        Route::get('/settings', [SettingsController::class, 'index'])->name('settings');
        Route::post('/settings', [SettingsController::class, 'update'])->name('settings.update');
        Route::post('/settings/clear-uploads', [SettingsController::class, 'clearAllUploads'])->name('settings.clear-uploads');
    });
});
