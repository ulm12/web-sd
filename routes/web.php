<?php

use App\Http\Controllers\Dashboard\AchievementController;
use App\Http\Controllers\Dashboard\ContactMessageController;
use App\Http\Controllers\Dashboard\DashboardController;
use App\Http\Controllers\Dashboard\FacilityController;
use App\Http\Controllers\Dashboard\NewsController;
use App\Http\Controllers\Dashboard\SchoolSettingController;
use App\Http\Controllers\LandingController;
use Illuminate\Support\Facades\Route;

// Public School Landing Pages (SDN 138/1 Jangga Baru)
Route::get('/', [LandingController::class, 'beranda'])->name('home');
Route::get('/profil', [LandingController::class, 'profil'])->name('landing.profil');
Route::get('/prestasi', [LandingController::class, 'prestasi'])->name('landing.prestasi');
Route::get('/fasilitas', [LandingController::class, 'fasilitas'])->name('landing.fasilitas');
Route::get('/berita', [LandingController::class, 'berita'])->name('landing.berita');
Route::get('/berita/{news:slug}', [LandingController::class, 'beritaDetail'])->name('landing.berita.show');
Route::get('/kontak', [LandingController::class, 'kontak'])->name('landing.kontak');
Route::post('/kontak', [LandingController::class, 'kirimPesan'])->name('landing.kontak.send');

// Admin Dashboard CMS
Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('dashboard/landing-settings', [SchoolSettingController::class, 'edit'])->name('dashboard.settings.edit');
    Route::post('dashboard/landing-settings', [SchoolSettingController::class, 'update'])->name('dashboard.settings.update');

    Route::get('dashboard/prestasi', [AchievementController::class, 'index'])->name('dashboard.achievements.index');
    Route::post('dashboard/prestasi', [AchievementController::class, 'store'])->name('dashboard.achievements.store');
    Route::post('dashboard/prestasi/{achievement}', [AchievementController::class, 'update'])->name('dashboard.achievements.update');
    Route::delete('dashboard/prestasi/{achievement}', [AchievementController::class, 'destroy'])->name('dashboard.achievements.destroy');

    Route::get('dashboard/fasilitas', [FacilityController::class, 'index'])->name('dashboard.facilities.index');
    Route::post('dashboard/fasilitas', [FacilityController::class, 'store'])->name('dashboard.facilities.store');
    Route::post('dashboard/fasilitas/{facility}', [FacilityController::class, 'update'])->name('dashboard.facilities.update');
    Route::delete('dashboard/fasilitas/{facility}', [FacilityController::class, 'destroy'])->name('dashboard.facilities.destroy');

    Route::get('dashboard/berita', [NewsController::class, 'index'])->name('dashboard.news.index');
    Route::post('dashboard/berita', [NewsController::class, 'store'])->name('dashboard.news.store');
    Route::post('dashboard/berita/{news}', [NewsController::class, 'update'])->name('dashboard.news.update');
    Route::delete('dashboard/berita/{news}', [NewsController::class, 'destroy'])->name('dashboard.news.destroy');

    Route::get('dashboard/pesan', [ContactMessageController::class, 'index'])->name('dashboard.messages.index');
    Route::patch('dashboard/pesan/{message}/read', [ContactMessageController::class, 'markRead'])->name('dashboard.messages.read');
    Route::delete('dashboard/pesan/{message}', [ContactMessageController::class, 'destroy'])->name('dashboard.messages.destroy');
});

require __DIR__.'/settings.php';
