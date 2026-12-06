<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\ServiceController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Website publik
|--------------------------------------------------------------------------
*/
Route::get('/', [HomeController::class, 'index'])->name('home');

// URL berita sama dengan website lama (/berita/{slug}) agar tautan lama tidak rusak.
Route::get('/berita', [NewsController::class, 'index'])->name('news.index');
Route::get('/berita/{slug}', [NewsController::class, 'show'])->name('news.show');

Route::get('/galeri', [PageController::class, 'gallery'])->name('gallery');
Route::get('/kontak', [PageController::class, 'contact'])->name('contact');
Route::get('/halaman/{slug}', [PageController::class, 'show'])->name('pages.show');

Route::get('/pengaduan', [ServiceController::class, 'complaintForm'])->name('services.complaint');
Route::post('/pengaduan', [ServiceController::class, 'complaintStore'])->middleware('throttle:5,10')->name('services.complaint.store');
Route::get('/pengaduan/status', [ServiceController::class, 'complaintStatus'])->middleware('throttle:20,1')->name('services.complaint.status');
Route::get('/kunjungan', [ServiceController::class, 'visitForm'])->name('services.visit');
Route::post('/kunjungan', [ServiceController::class, 'visitStore'])->middleware('throttle:5,10')->name('services.visit.store');

/*
|--------------------------------------------------------------------------
| Autentikasi
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'show'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->middleware('throttle:10,1');
});
Route::post('/logout', [LoginController::class, 'logout'])->middleware('auth')->name('logout');

/*
|--------------------------------------------------------------------------
| Dashboard admin
|--------------------------------------------------------------------------
| Peran: admin (semua menu), editor (konten/humas), layanan (pengaduan & kunjungan)
*/
Route::prefix('admin')->name('admin.')->middleware(['auth', 'role:editor,layanan'])->group(function () {
    Route::get('/', [Admin\DashboardController::class, 'index'])->name('dashboard');
    Route::get('/profil', [Admin\ProfileController::class, 'edit'])->name('profile');
    Route::put('/profil', [Admin\ProfileController::class, 'update'])->name('profile.update');

    Route::middleware('role:editor')->group(function () {
        Route::resource('news', Admin\NewsController::class)->except('show')->parameters(['news' => 'news']);
        Route::resource('categories', Admin\CategoryController::class)->only(['index', 'store', 'update', 'destroy']);
        Route::post('sliders/from-news', [Admin\SliderController::class, 'fromNews'])->name('sliders.from-news');
        Route::resource('sliders', Admin\SliderController::class)->except('show');
        Route::resource('galleries', Admin\GalleryController::class)->only(['index', 'store', 'update', 'destroy']);
        Route::resource('videos', Admin\VideoController::class)->only(['index', 'store', 'update', 'destroy']);
        Route::resource('pages', Admin\PageController::class)->except('show');
        Route::post('upload/image', [Admin\UploadController::class, 'image'])->name('upload.image');
    });

    Route::middleware('role:layanan')->group(function () {
        Route::resource('complaints', Admin\ComplaintController::class)->only(['index', 'show', 'update', 'destroy']);
        Route::get('visits/{visit}/pdf', [Admin\VisitController::class, 'pdf'])->name('visits.pdf');
        Route::resource('visits', Admin\VisitController::class)->only(['index', 'show', 'update', 'destroy']);
    });

    Route::middleware('role:admin')->group(function () {
        Route::resource('users', Admin\UserController::class)->except('show');
        Route::get('pengaturan', [Admin\SettingController::class, 'edit'])->name('settings');
        Route::put('pengaturan', [Admin\SettingController::class, 'update'])->name('settings.update');
        Route::get('migrasi-berita', [Admin\ImportController::class, 'index'])->name('import');
        Route::post('migrasi-berita', [Admin\ImportController::class, 'run'])->name('import.run');
    });
});
