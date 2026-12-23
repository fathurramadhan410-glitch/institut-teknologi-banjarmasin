<?php

use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\FacilityController as AdminFacilityController;
use App\Http\Controllers\Admin\FacultyController as AdminFacultyController;
use App\Http\Controllers\Admin\HeroSlideController as AdminHeroSlideController;
use App\Http\Controllers\Admin\PageController as AdminPageController;
use App\Http\Controllers\Admin\PostController as AdminPostController;
use App\Http\Controllers\Admin\PublicationController as AdminPublicationController;
use App\Http\Controllers\Admin\ResearcherController as AdminResearcherController;
use App\Http\Controllers\Admin\SiteLinkController as AdminSiteLinkController;
use App\Http\Controllers\Admin\StudyProgramController as AdminStudyProgramController;
use App\Http\Controllers\Admin\TestimonialController as AdminTestimonialController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\NewPasswordController;
use App\Http\Controllers\Auth\PasswordResetLinkController;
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

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store'])->middleware('throttle:5,1')->name('login.store');

    Route::get('/lupa-password', [PasswordResetLinkController::class, 'create'])->name('password.request');
    Route::post('/lupa-password', [PasswordResetLinkController::class, 'store'])->middleware('throttle:5,1')->name('password.email');
    Route::get('/reset-password/{token}', [NewPasswordController::class, 'create'])->name('password.reset');
    Route::post('/reset-password', [NewPasswordController::class, 'store'])->middleware('throttle:5,1')->name('password.update');
});

Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->middleware('auth')->name('logout');

Route::prefix('admin')->name('admin.')->middleware(['auth', 'role:admin,editor'])->group(function () {
    Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');
    Route::resource('riset', AdminPublicationController::class)->parameters(['riset' => 'publication'])->names('publications')->except(['show']);
    Route::resource('peneliti', AdminResearcherController::class)->parameters(['peneliti' => 'researcher'])->names('researchers')->except(['show']);
    Route::resource('berita', AdminPostController::class)->parameters(['berita' => 'post'])->names('posts')->except(['show']);

    Route::middleware('role:admin')->group(function () {
        Route::resource('fasilitas', AdminFacilityController::class)->parameters(['fasilitas' => 'facility'])->names('facilities')->except(['show']);
        Route::resource('hero-slides', AdminHeroSlideController::class)->parameters(['hero-slides' => 'hero_slide'])->names('hero-slides')->except(['show']);
        Route::resource('testimoni', AdminTestimonialController::class)->parameters(['testimoni' => 'testimonial'])->names('testimonials')->except(['show']);
        Route::resource('users', AdminUserController::class)->except(['show']);
        Route::resource('site-links', AdminSiteLinkController::class)->parameters(['site-links' => 'site_link'])->names('site-links')->except(['show']);
        Route::resource('pages', AdminPageController::class)->except(['show']);
        Route::resource('fakultas', AdminFacultyController::class)->parameters(['fakultas' => 'faculty'])->names('faculties')->except(['show']);
        Route::resource('prodi', AdminStudyProgramController::class)->parameters(['prodi' => 'study_program'])->names('study-programs')->except(['show']);
    });
});
