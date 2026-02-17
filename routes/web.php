<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\SuggestionController; 
use App\Http\Controllers\CommentController;
use App\Http\Controllers\Admin\UserImportController;
use App\Http\Controllers\Admin\ReportManagementController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Route Dashboard
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {
    
    // --- FITUR PROFIL ---
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::patch('/profile/avatar', [ProfileController::class, 'updateAvatar'])->name('profile.avatar.update');

    // --- FITUR LAPORAN (Tombol Roket) ---
    Route::get('/reports/create', [ReportController::class, 'create'])->name('reports.create');
    Route::post('/reports', [ReportController::class, 'store'])->name('reports.store');

    // --- FITUR FEED TEMUAN ---
    Route::get('/feed', [ReportController::class, 'index'])->name('feed');

    // --- FITUR INTERAKSI (LIKE & DISKUSI) ---
    Route::patch('/reports/{id}/like', [ReportController::class, 'like'])->name('reports.like');
    Route::get('/reports/{id}', [ReportController::class, 'show'])->name('reports.show');
    
    // ROUTE KOMENTAR (Store & Report System)
    Route::post('/reports/{report}/comments', [CommentController::class, 'store'])->name('comments.store');
    
    /**
     * FITUR LAPOR KOMENTAR (Auto-Hide 3x Reports)
     * Menangani laporan user terhadap komentar toxic
     */
    Route::post('/comments/{comment}/report', [CommentController::class, 'report'])->name('comments.report');

    // --- FITUR KOTAK SARAN (Savoria Suggestions) ---
    Route::get('/suggestions', [SuggestionController::class, 'index'])->name('suggestions.index');
    Route::post('/suggestions', [SuggestionController::class, 'store'])->name('suggestions.store');

    // Jalur untuk HRGS (Rekap, Export, & Status)
    Route::get('/hrgs/suggestions-list', [SuggestionController::class, 'adminIndex'])->name('suggestions.admin');
    Route::get('/hrgs/suggestions/export', [SuggestionController::class, 'exportExcel'])->name('suggestions.export');
    Route::patch('/hrgs/suggestions/{id}/status/{status}', [SuggestionController::class, 'updateStatus'])->name('suggestions.updateStatus');

    // --- FITUR ADMIN: IMPORT KARYAWAN ---
    Route::get('/admin/import-users', [UserImportController::class, 'index'])->name('admin.users.import.index');
    Route::post('/admin/import-users', [UserImportController::class, 'store'])->name('admin.users.import.store');

    // --- FITUR MANAJEMEN LAPORAN (Admin & Dept) ---
    Route::get('/admin/management', [ReportManagementController::class, 'index'])->name('admin.reports.index');
    Route::get('/admin/management/export', [ReportManagementController::class, 'export'])->name('admin.reports.export');
    Route::patch('/admin/management/{id}/assign', [ReportManagementController::class, 'assignPic'])->name('admin.reports.assignPic');
    Route::post('/admin/management/{id}/upload-closing', [ReportManagementController::class, 'uploadClosing'])->name('admin.reports.uploadClosing');
    Route::patch('/admin/management/{id}/verify', [ReportManagementController::class, 'verifyClosing'])->name('admin.reports.verify');
});

require __DIR__.'/auth.php';