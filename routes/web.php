<?php

declare(strict_types=1);

use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\AdminEventTrackController;
use App\Http\Controllers\AdminMerchandiseController;
use App\Http\Controllers\CatalogController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes - UAS Rekayasa Web (CUBE-IT 2026)
|--------------------------------------------------------------------------
| Mahasiswa : Vigar Rivai Putra
| NIM       : 251011700088 (Digit Terakhir: 8 — Data Merchandise Event)
| Kelas     : 03SIFE003
| Project   : CUBE-IT 2026 — Tech Expo & Merch Catalog
*/

// Halaman Publik (Tanpa Login)
Route::get('/', [CatalogController::class, 'index'])->name('catalog.index');

// Autentikasi Admin Manual (Session + Username & Password)
Route::get('/admin/login', [AdminAuthController::class, 'showLoginForm'])->name('admin.login');
Route::post('/admin/login', [AdminAuthController::class, 'login'])->name('admin.login.process');
Route::get('/login', fn () => redirect()->route('admin.login'))->name('login');

// Panel Admin (Wajib Login)
Route::prefix('admin')->name('admin.')->middleware('auth')->group(function (): void {
    Route::post('/logout', [AdminAuthController::class, 'logout'])->name('logout');
    Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');

    Route::get('merchandises/pdf', [AdminMerchandiseController::class, 'exportPdf'])->name('merchandises.pdf');
    Route::resource('merchandises', AdminMerchandiseController::class)->except(['show', 'edit']);
    Route::resource('tracks', AdminEventTrackController::class)->except(['create', 'show', 'edit']);
});
