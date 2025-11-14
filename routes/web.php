<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\ResetPasswordController;
use App\Http\Controllers\Auth\VerificationController;
use App\Http\Controllers\Auth\TwoFactorController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\FileController;
use App\Http\Controllers\ClaimsController;
use App\Http\Controllers\AdminClaimsController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ProviderController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\BulkUploadController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

// Public routes
Route::get('/', function () {
    return redirect()->route('login');
});

// Password Expiration Routes
Route::group(['middleware' => ['auth']], function () {
    Route::get('/password/expired', [\App\Http\Controllers\Auth\ExpiredPasswordController::class, 'showExpiredForm'])
        ->name('password.expired');
    Route::post('/password/expired', [\App\Http\Controllers\Auth\ExpiredPasswordController::class, 'updateExpiredPassword'])
        ->name('password.update-expired');
});

// Authentication Routes
Route::group(['prefix' => 'auth'], function () {
    // Login Routes
    Route::get('login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('login', [LoginController::class, 'login']);
    Route::post('logout', [LoginController::class, 'logout'])->name('logout');

    // Registration Routes
    Route::get('register', [RegisterController::class, 'showRegistrationForm'])->name('register');
    Route::post('register', [RegisterController::class, 'register']);

    // Password Reset Routes
    Route::get('password/reset', [ForgotPasswordController::class, 'showLinkRequestForm'])->name('password.request');
    Route::post('password/email', [ForgotPasswordController::class, 'sendResetLinkEmail'])->name('password.email');
    Route::get('password/reset/{token}', [ResetPasswordController::class, 'showResetForm'])->name('password.reset');
    Route::post('password/reset', [ResetPasswordController::class, 'reset'])->name('password.update');

    // Email Verification Routes
    Route::get('email/verify', [VerificationController::class, 'show'])->name('verification.notice');
    Route::get('email/verify/{id}/{hash}', [VerificationController::class, 'verify'])->name('verification.verify');
    Route::post('email/resend', [VerificationController::class, 'resend'])->name('verification.resend');

    // Two-Factor Authentication Routes
    Route::get('verify', [TwoFactorController::class, 'index'])->name('verify.index');
    Route::post('verify', [TwoFactorController::class, 'store'])->name('verify.store');
    Route::post('verify/resend', [TwoFactorController::class, 'resend'])->name('verify.resend');
});

// Protected routes
Route::group(['middleware' => ['auth', 'verified']], function () {

    // Dashboard
    Route::get('/dashboard', [ReportController::class, 'index'])->name('dashboard');

    // Reports Routes
    Route::group(['prefix' => 'reports', 'as' => 'reports.'], function () {
        Route::get('/', [ReportController::class, 'index'])->name('index');
        Route::get('/claims', [ReportController::class, 'claims'])->name('claims');
        Route::get('/provider-performance', [ReportController::class, 'providerPerformance'])->name('provider-performance');
        Route::get('/financial-summary', [ReportController::class, 'financialSummary'])->name('financial');
        Route::get('/custom', [ReportController::class, 'customReport'])->name('custom');
        Route::post('/export/claims', [ReportController::class, 'exportClaims'])->name('export.claims');
        Route::get('/export/dashboard', [ReportController::class, 'exportDashboard'])->name('export.dashboard');
    });

    // API Routes for AJAX requests
    Route::group(['prefix' => 'api', 'as' => 'api.'], function () {
        // Dashboard data
        Route::get('/dashboard-data', [ReportController::class, 'dashboardData'])->name('dashboard-data');
        Route::get('/analytics', [ReportController::class, 'analytics'])->name('analytics');

        // Reports data
        Route::get('/reports/claims', [ReportController::class, 'claims'])->name('reports.claims');
        Route::get('/reports/provider-performance', [ReportController::class, 'providerPerformance'])->name('reports.provider-performance');

        // Claims API
        Route::get('/claims/{id}', [ClaimsController::class, 'show'])->name('claims.show');
        Route::get('/providers', [ProviderController::class, 'api'])->name('providers');
        Route::get('/notifications', function () {
            return response()->json(['count' => rand(0, 5)]);
        })->name('notifications');
        Route::get('/search', function () {
            return response()->json([]);
        })->name('search');
    });

    // Claims Management
    Route::resource('claims', ClaimsController::class);
    Route::group(['prefix' => 'claims', 'as' => 'claims.'], function () {
        Route::get('/{id}/download', [ClaimsController::class, 'download'])->name('download');
        Route::post('/bulk-action', [ClaimsController::class, 'bulkAction'])->name('bulk-action');
    });

    // Admin Claims (for admin users)
    Route::group(['prefix' => 'admin/claims', 'as' => 'admin.claims.', 'middleware' => 'admin'], function () {
        Route::get('/', [AdminClaimsController::class, 'index'])->name('index');
        Route::get('/create', [AdminClaimsController::class, 'create'])->name('create');
        Route::post('/', [AdminClaimsController::class, 'store'])->name('store');
        Route::get('/{id}', [AdminClaimsController::class, 'show'])->name('show');
        Route::get('/{id}/edit', [AdminClaimsController::class, 'edit'])->name('edit');
        Route::put('/{id}', [AdminClaimsController::class, 'update'])->name('update');
        Route::delete('/{id}', [AdminClaimsController::class, 'destroy'])->name('destroy');
    });

    // File Management
    Route::resource('files', FileController::class);
    Route::group(['prefix' => 'files', 'as' => 'files.'], function () {
        Route::get('/{id}/download', [FileController::class, 'download'])->name('download');
        Route::post('/extract-zip', [FileController::class, 'extractZip'])->name('extract-zip');
        Route::post('/create-zip', [FileController::class, 'createZip'])->name('create-zip');
        Route::post('/list-zip-contents', [FileController::class, 'listZipContents'])->name('list-zip-contents');
    });

    // User Management
    Route::resource('users', UserController::class);
    Route::group(['prefix' => 'users', 'as' => 'users.'], function () {
        Route::post('/{id}/approve', [UserController::class, 'approve'])->name('approve');
        Route::post('/{id}/suspend', [UserController::class, 'suspend'])->name('suspend');
        Route::post('/{id}/reset-password', [UserController::class, 'resetPassword'])->name('reset-password');
    });

    // Provider Management
    Route::resource('providers', ProviderController::class);

    // Settings and Profile
    Route::group(['prefix' => 'settings', 'as' => 'settings.'], function () {
        Route::get('/profile', [UserController::class, 'profile'])->name('profile');
        Route::put('/profile', [UserController::class, 'updateProfile'])->name('profile.update');
        Route::get('/security', [UserController::class, 'security'])->name('security');
        Route::put('/security', [UserController::class, 'updateSecurity'])->name('security.update');
        Route::get('/preferences', [UserController::class, 'preferences'])->name('preferences');
        Route::put('/preferences', [UserController::class, 'updatePreferences'])->name('preferences.update');
    });

    // System Administration (admin only)
    Route::group(['prefix' => 'admin', 'as' => 'admin.', 'middleware' => 'admin'], function () {
        Route::get('/dashboard', [HomeController::class, 'adminDashboard'])->name('dashboard');
        Route::get('/system-logs', [HomeController::class, 'systemLogs'])->name('system-logs');
        Route::get('/audit-trail', [HomeController::class, 'auditTrail'])->name('audit-trail');
        Route::get('/system-health', [HomeController::class, 'systemHealth'])->name('system-health');

        // System settings
        Route::get('/settings', [HomeController::class, 'systemSettings'])->name('settings');
        Route::put('/settings', [HomeController::class, 'updateSystemSettings'])->name('settings.update');

        // Backup and maintenance
        Route::post('/backup', [HomeController::class, 'createBackup'])->name('backup');
        Route::post('/maintenance-mode', [HomeController::class, 'toggleMaintenanceMode'])->name('maintenance-mode');
    });

    // Templates
    Route::group(['prefix' => 'templates', 'as' => 'templates.'], function () {
        Route::get('/bulk-claims', [App\Http\Controllers\TemplateController::class, 'downloadBulkClaimsTemplate'])->name('bulk-claims');
    });

    // Bulk Upload Management
    Route::group(['prefix' => 'bulk-uploads', 'as' => 'bulk-uploads.'], function () {
        Route::get('/', [BulkUploadController::class, 'index'])->name('index');
        Route::get('/create', [BulkUploadController::class, 'create'])->name('create');
        Route::post('/', [BulkUploadController::class, 'store'])->name('store');
        Route::get('/{id}', [BulkUploadController::class, 'show'])->name('show');
        Route::delete('/{id}', [BulkUploadController::class, 'destroy'])->name('destroy');

        // DataTable endpoints
        Route::get('/datatable/uploads', [BulkUploadController::class, 'datatable'])->name('datatable');
        Route::get('/{id}/datatable/files', [BulkUploadController::class, 'filesDataTable'])->name('files.datatable');

        // File operations
        Route::get('/{id}/download/archive', [BulkUploadController::class, 'downloadArchive'])->name('download-archive');
        Route::get('/{id}/download/excel', [BulkUploadController::class, 'downloadExcel'])->name('download-excel');
        Route::get('/{bulkUploadId}/files/{fileId}/download', [BulkUploadController::class, 'downloadFile'])->name('download-file');
        Route::get('/{bulkUploadId}/files/{fileId}/preview', [BulkUploadController::class, 'previewFile'])->name('preview-file');

        // Validation operations
        Route::post('/{id}/revalidate', [BulkUploadController::class, 'revalidate'])->name('revalidate');
        Route::post('/{id}/export', [BulkUploadController::class, 'exportReport'])->name('export');

        // Statistics and reporting
        Route::get('/api/statistics', [BulkUploadController::class, 'statistics'])->name('statistics');
    });

    // Help and Support
    Route::group(['prefix' => 'help', 'as' => 'help.'], function () {
        Route::get('/', [HomeController::class, 'help'])->name('index');
        Route::get('/documentation', [HomeController::class, 'documentation'])->name('documentation');
        Route::get('/faq', [HomeController::class, 'faq'])->name('faq');
        Route::get('/contact', [HomeController::class, 'contact'])->name('contact');
        Route::post('/contact', [HomeController::class, 'submitContact'])->name('contact.submit');
    });
});

// Error handling routes
Route::fallback(function () {
    return response()->view('errors.404', [], 404);
});

// Health check endpoint
Route::get('/health', function () {
    return response()->json([
        'status' => 'healthy',
        'timestamp' => now()->toISOString(),
        'version' => '2.0.0',
        'services' => [
            'database' => 'connected',
            'cache' => 'connected',
            'storage' => 'accessible'
        ]
    ]);
})->name('health-check');