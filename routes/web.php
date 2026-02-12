<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReportController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    
    // Fitur Profil
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Fitur Laporan (Tombol Roket)
    Route::get('/reports/create', [ReportController::class, 'create'])->name('reports.create');
    Route::post('/reports', [ReportController::class, 'store'])->name('reports.store');

    // Fitur Feed Temuan
    Route::get('/feed', [ReportController::class, 'index'])->name('feed');

    // --- TAMBAHAN FITUR INTERAKSI ---
    // Rute untuk menambah Like pada laporan tertentu
    Route::post('/reports/{id}/like', [ReportController::class, 'like'])->name('reports.like');
    Route::get('/reports/{id}', [ReportController::class, 'show'])->name('reports.show');
    // TAMBAHKAN INI: Untuk menyimpan komentar baru
    Route::post('/reports/{id}/comments', [ReportController::class, 'storeComment'])->name('comments.store');
    });

require __DIR__.'/auth.php';