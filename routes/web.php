<?php

use App\Http\Controllers\PortalController;
use Illuminate\Support\Facades\Route;

// Beranda
Route::get('/', [PortalController::class, 'home'])->name('home');

// Profil & Organisasi
Route::get('/profil', [PortalController::class, 'profil'])->name('profil');
Route::get('/struktur-organisasi', [PortalController::class, 'struktur'])->name('struktur');
Route::get('/bidang/{id}', [PortalController::class, 'bidang'])->whereNumber('id')->name('bidang');

// Katalog Layanan & Help Desk
Route::get('/katalog-layanan', [PortalController::class, 'katalog'])->name('katalog');
Route::get('/pengajuan', [PortalController::class, 'pengajuan'])->name('pengajuan');
Route::post('/pengajuan', [PortalController::class, 'storePengajuan'])->name('pengajuan.store');
Route::get('/keluhan', [PortalController::class, 'keluhan'])->name('keluhan');
Route::post('/keluhan', [PortalController::class, 'storeKeluhan'])->name('keluhan.store');

// Smart City CCTV
Route::get('/cctv', [PortalController::class, 'cctv'])->name('cctv');

// Publikasi (Berita, Galeri, Unduhan)
Route::get('/berita', [PortalController::class, 'berita'])->name('berita');
Route::get('/berita/{id}', [PortalController::class, 'beritaDetail'])->whereNumber('id')->name('berita.detail');
Route::get('/galeri', [PortalController::class, 'galeri'])->name('galeri');
Route::get('/unduhan', [PortalController::class, 'unduhan'])->name('unduhan');
Route::get('/unduhan/file/{id}', [PortalController::class, 'unduhanFile'])->whereNumber('id')->name('unduhan.file');

// Partisipasi & Kontak
Route::get('/jajak-pendapat', [PortalController::class, 'jajak'])->name('jajak');
Route::post('/jajak-pendapat', [PortalController::class, 'storeJajak'])->name('jajak.store');
Route::get('/hubungi-kami', [PortalController::class, 'hubungi'])->name('hubungi');
Route::post('/hubungi-kami', [PortalController::class, 'storeHubungi'])->name('hubungi.store');
