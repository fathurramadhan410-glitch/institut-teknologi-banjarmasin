<?php

use App\Http\Controllers\PublicPortalController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PublicPortalController::class, 'home'])->name('home');
Route::get('/profil', [PublicPortalController::class, 'profil'])->name('profil');

Route::get('/fakultas', [PublicPortalController::class, 'fakultasIndex'])->name('fakultas.index');
Route::get('/fakultas/{slug}', [PublicPortalController::class, 'fakultasShow'])->name('fakultas.show');

Route::get('/prodi', [PublicPortalController::class, 'prodiIndex'])->name('prodi.index');
Route::get('/program-studi', [PublicPortalController::class, 'prodiIndex'])->name('program-studi.index');
Route::get('/prodi/{slug}', [PublicPortalController::class, 'prodiShow'])->name('prodi.show');

Route::get('/pascasarjana', [PublicPortalController::class, 'pascasarjanaIndex'])->name('pascasarjana.index');
Route::get('/pascasarjana/{slug}', [PublicPortalController::class, 'pascasarjanaShow'])->name('pascasarjana.show');

Route::get('/riset', [PublicPortalController::class, 'risetIndex'])->name('riset.index');
Route::get('/riset/{slug}', [PublicPortalController::class, 'risetShow'])->name('riset.show');
Route::get('/dosen', [PublicPortalController::class, 'dosenIndex'])->name('dosen.index');

Route::get('/fasilitas', [PublicPortalController::class, 'fasilitasIndex'])->name('fasilitas.index');

Route::get('/berita', [PublicPortalController::class, 'beritaIndex'])->name('berita.index');
Route::get('/berita/{slug}', [PublicPortalController::class, 'beritaShow'])->name('berita.show');

Route::view('/login', 'pages.login-placeholder')->name('login');
