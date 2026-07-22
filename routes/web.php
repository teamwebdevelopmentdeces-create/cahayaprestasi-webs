<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AcademicController;
use App\Http\Controllers\FacilityController;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\PostController as AdminPostController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\GalleryController as AdminGalleryController;
use App\Http\Controllers\Admin\GalleryCategoryController;
use App\Http\Controllers\Admin\TeacherController;
use App\Http\Controllers\Admin\FacilityController as AdminFacilityController;
use App\Http\Controllers\Admin\ExtracurricularController;
use App\Http\Controllers\Admin\AchievementController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\ContactController as AdminContactController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\SchoolInfoController;

/*
|--------------------------------------------------------------------------
| Frontend Routes
|--------------------------------------------------------------------------
*/

// Home
Route::get('/', [HomeController::class, 'index'])->name('home');

// Profil
Route::prefix('profil')->name('profil.')->group(function () {
    Route::get('/', [ProfileController::class, 'index'])->name('index');
    Route::get('/sejarah', [ProfileController::class, 'sejarah'])->name('sejarah');
    Route::get('/visi-misi', [ProfileController::class, 'visiMisi'])->name('visi-misi');
    Route::get('/struktur-organisasi', [ProfileController::class, 'strukturOrganisasi'])->name('struktur-organisasi');
});

// Program
Route::prefix('program')->name('program.')->group(function () {
    Route::get('/', [AcademicController::class, 'index'])->name('index');
    Route::get('/event-nasional', [AcademicController::class, 'kurikulum'])->name('event-nasional');
    Route::get('/event-internasional', [AcademicController::class, 'ekstrakurikuler'])->name('event-internasional');
});

// Fasilitas & Galeri
Route::get('/fasilitas', [FacilityController::class, 'index'])->name('fasilitas');
Route::get('/galeri', [GalleryController::class, 'index'])->name('galeri');

// Berita
Route::prefix('berita')->name('berita.')->group(function () {
    Route::get('/', [PostController::class, 'index'])->name('index');
    Route::get('/kategori/{slug}', [PostController::class, 'category'])->name('category');
    Route::get('/{slug}', [PostController::class, 'show'])->name('show');
});

// Kontak
Route::get('/kontak', [ContactController::class, 'index'])->name('kontak');
Route::post('/kontak', [ContactController::class, 'store'])->name('kontak.store');

/*
|--------------------------------------------------------------------------
| Auth Routes
|--------------------------------------------------------------------------
*/

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.process');
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
*/

Route::prefix('admin')->name('admin.')->middleware('auth')->group(function () {
    // Dashboard
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // Resource Routes
    Route::resource('posts', AdminPostController::class);
    Route::resource('categories', CategoryController::class);
    Route::resource('galleries', AdminGalleryController::class);
    Route::resource('gallery-categories', GalleryCategoryController::class);
    Route::resource('teachers', TeacherController::class);
    Route::resource('facilities', AdminFacilityController::class);
    Route::resource('extracurriculars', ExtracurricularController::class);
    Route::resource('achievements', AchievementController::class);
    Route::resource('users', UserController::class);

    // Contact Management
    Route::get('contacts', [AdminContactController::class, 'index'])->name('contacts.index');
    Route::get('contacts/{contact}', [AdminContactController::class, 'show'])->name('contacts.show');
    Route::delete('contacts/{contact}', [AdminContactController::class, 'destroy'])->name('contacts.destroy');
    Route::patch('contacts/{contact}/read', [AdminContactController::class, 'markAsRead'])->name('contacts.read');

    // Settings
    Route::get('settings', [SettingController::class, 'index'])->name('settings.index');
    Route::put('settings', [SettingController::class, 'update'])->name('settings.update');

    // School Info
    Route::get('school-info', [SchoolInfoController::class, 'edit'])->name('school-info.edit');
    Route::put('school-info', [SchoolInfoController::class, 'update'])->name('school-info.update');
});