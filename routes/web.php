<?php

use App\Http\Controllers\Admin\AgendaController;
use App\Http\Controllers\Admin\GaleriController;
use App\Http\Controllers\Admin\PengaturanWebsiteController;
use App\Http\Controllers\Admin\OpdController;
use App\Http\Controllers\Admin\InformasiPublikController;
use App\Http\Controllers\Admin\BeritaController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AdminController;
use Illuminate\Support\Facades\Route;

// Halaman Utama
Route::get('/', [HomeController::class, 'index']);

// Detail Berita
Route::get('/berita/{slug}', [HomeController::class, 'showBerita'])
    ->name('berita.detail');

// Halaman IPKD
Route::view('/ipkd', 'home.ipkd')->name('ipkd');

// Halaman Seluruh Galeri
Route::get('/galeri', [HomeController::class, 'showGaleri'])
    ->name('galeri');

// Login Admin
Route::get('/admin/login', [AdminController::class, 'showLogin']);
Route::post('/admin/login', [AdminController::class, 'login']);

// Halaman Administrator
Route::middleware('admin')->prefix('admin')->name('admin.')->group(function () {

    // Kelola OPD
    Route::resource('opd', OpdController::class)
        ->parameters(['opd' => 'opd'])
        ->except(['show']);

    // Pengaturan Website
    Route::get('/pengaturan', [PengaturanWebsiteController::class, 'index'])
        ->name('pengaturan.index');

    Route::put('/pengaturan', [PengaturanWebsiteController::class, 'update'])
        ->name('pengaturan.update');

    // Kelola Galeri
    Route::resource('galeri', GaleriController::class)
        ->except(['show']);

    // Kelola Agenda
    Route::resource('agenda', AgendaController::class)
        ->except(['show']);

    // Dashboard
    Route::get('/dashboard', [AdminController::class, 'dashboard'])
        ->name('dashboard');

    // Logout
    Route::post('/logout', [AdminController::class, 'logout'])
        ->name('logout');

    // Kelola Berita
    Route::resource('berita', BeritaController::class)
        ->parameters(['berita' => 'berita'])
        ->except(['show']);

    // Kelola Informasi Publik
    Route::resource('informasi', InformasiPublikController::class)
        ->parameters(['informasi' => 'informasi'])
        ->except(['show']);

});