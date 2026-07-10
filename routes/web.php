<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Officer;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'loginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
});
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::redirect('/', '/login');

// ── Admin area ──────────────────────────────────────────────────────────
Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {
    Route::get('/', [Admin\DashboardController::class, 'index'])->name('dashboard');

    Route::get('visitors/data', [Admin\VisitorController::class, 'data'])->name('visitors.data');
    Route::post('visitors/bulk-assign', [Admin\VisitorController::class, 'bulkAssign'])->name('visitors.bulk-assign');
    Route::patch('visitors/{visitor}/status', [Admin\VisitorController::class, 'updateStatus'])->name('visitors.status');
    Route::patch('visitors/{visitor}/status/release', [Admin\VisitorController::class, 'releaseStatusLock'])->name('visitors.status.release');
    Route::get('visitors/{visitor}/audit', [Admin\VisitorController::class, 'auditTrail'])->name('visitors.audit');
    Route::get('visitors/bulk-upload', [Admin\VisitorController::class, 'bulkUploadForm'])->name('visitors.bulk-upload.form');
    Route::post('visitors/bulk-upload', [Admin\VisitorController::class, 'bulkUpload'])->name('visitors.bulk-upload');
    Route::get('visitors/bulk-upload/template', [Admin\VisitorController::class, 'bulkUploadTemplate'])->name('visitors.bulk-upload.template');
    Route::resource('visitors', Admin\VisitorController::class);

    Route::resource('officers', Admin\OfficerController::class)->except(['show']);

    Route::post('visitors/{visitor}/outreach', [Admin\OutreachLogController::class, 'store'])->name('outreach.store');

    Route::get('reports', [Admin\ReportController::class, 'index'])->name('reports.index');
    Route::get('reports/data', [Admin\ReportController::class, 'data'])->name('reports.data');
    Route::get('reports/export/{format}', [Admin\ReportController::class, 'export'])->name('reports.export');
    Route::get('reports/exports', [Admin\ExportHistoryController::class, 'index'])->name('reports.exports.index');
    Route::get('reports/exports/{export}/download', [Admin\ExportHistoryController::class, 'download'])->name('reports.exports.download');
});

// ── Officer area ────────────────────────────────────────────────────────
Route::prefix('officer')->name('officer.')->middleware(['auth', 'officer'])->group(function () {
    Route::get('/', [Officer\DashboardController::class, 'index'])->name('dashboard');
    Route::get('visitors/{visitor}', [Officer\VisitorController::class, 'show'])->name('visitors.show');
    Route::patch('visitors/{visitor}/status', [Officer\VisitorController::class, 'updateStatus'])->name('visitors.status');
    Route::post('visitors/{visitor}/outreach', [Officer\OutreachLogController::class, 'store'])->name('outreach.store');
});
