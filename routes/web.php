<?php

use App\Http\Controllers\Admin\BeritaController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\GaleriController;
use App\Http\Controllers\Admin\JadwalController;
use App\Http\Controllers\Admin\MajelisController;
use App\Http\Controllers\Admin\PesanController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('login', [AuthController::class, 'showLogin'])->name('login');
Route::post('login', [AuthController::class, 'login']);
Route::post('logout', [AuthController::class, 'logout'])->name('logout');

Route::prefix('admin')->name('admin.')->middleware('is_admin')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    // Keep parameter names explicit to avoid incorrect singularization (e.g. "beritum")
    Route::resource('berita', BeritaController::class)->parameters(['berita' => 'berita'])->except(['show']);
    Route::resource('jadwal', JadwalController::class)->parameters(['jadwal' => 'jadwal'])->except(['show']);
    Route::resource('galeri', GaleriController::class)->parameters(['galeri' => 'galeri'])->except(['show']);
    Route::resource('majelis', MajelisController::class)->parameters(['majelis' => 'majelis'])->except(['show']);
        Route::resource('pesan', PesanController::class)->parameters(['pesan' => 'pesan'])->except(['create', 'store']);

        // API: simple JSON list for gallery picker in admin UI
        Route::get('api/galeri', [GaleriController::class, 'apiList'])->name('api.galeri');
});
