<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\Admin\Bmn;
use App\Http\Controllers\Admin\Kepegawaian;
use App\Http\Controllers\Admin\Koperasi;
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
Route::get('/struktur-organisasi', [PageController::class, 'structure'])->name('structure');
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
| Peran: admin (semua menu), editor (Humas), layanan (Pelayanan),
|        keuangan (Koperasi), bmn (Barang Milik Negara), kepegawaian.
| Setiap peran hanya bisa membuka menunya sendiri.
*/
$staff = 'role:editor,layanan,keuangan,bmn,kepegawaian';

// Hasil scan QR Code BMN: hanya untuk staf yang sudah login (peran apa saja).
Route::middleware(['auth', $staff])->group(function () {
    Route::get('/aset/file/{file}', [Bmn\AssetScanController::class, 'file'])->name('assets.file');
    Route::get('/aset/{token}', [Bmn\AssetScanController::class, 'show'])->name('assets.scan');
});

Route::prefix('admin')->name('admin.')->middleware(['auth', $staff])->group(function () {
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
        Route::resource('officials', Admin\OfficialController::class)->except('show')->names('officials');
        Route::post('upload/image', [Admin\UploadController::class, 'image'])->name('upload.image');
    });

    Route::middleware('role:layanan')->group(function () {
        Route::resource('complaints', Admin\ComplaintController::class)->only(['index', 'show', 'update', 'destroy']);
        Route::get('visits/{visit}/pdf', [Admin\VisitController::class, 'pdf'])->name('visits.pdf');
        Route::resource('visits', Admin\VisitController::class)->only(['index', 'show', 'update', 'destroy']);
    });

    // ---------------- Keuangan: Koperasi (kas, anggota, simpanan, pinjaman, warung)
    Route::prefix('koperasi')->name('koperasi.')->middleware('role:keuangan')->group(function () {
        Route::get('kas/laporan', [Koperasi\CashController::class, 'report'])->name('cash.report');
        Route::get('kas/export', [Koperasi\CashController::class, 'export'])->name('cash.export');
        Route::get('kas/{cash}/bukti', [Koperasi\CashController::class, 'attachment'])->name('cash.attachment');
        Route::resource('kas', Koperasi\CashController::class)->only(['index', 'store', 'update', 'destroy'])->names('cash')->parameters(['kas' => 'cash']);

        Route::resource('anggota', Koperasi\MemberController::class)->names('members')->parameters(['anggota' => 'member']);
        Route::post('anggota/{member}/simpanan', [Koperasi\SavingController::class, 'store'])->name('savings.store');
        Route::delete('simpanan/{saving}', [Koperasi\SavingController::class, 'destroy'])->name('savings.destroy');

        Route::resource('pinjaman', Koperasi\LoanController::class)->only(['index', 'create', 'store', 'show', 'destroy'])->names('loans')->parameters(['pinjaman' => 'loan']);
        Route::post('pinjaman/{loan}/angsuran', [Koperasi\LoanController::class, 'pay'])->name('loans.pay');
        Route::delete('angsuran/{payment}', [Koperasi\LoanController::class, 'destroyPayment'])->name('loans.payments.destroy');

        Route::post('warung/barang/stok', [Koperasi\ProductController::class, 'restock'])->name('products.restock');
        Route::delete('warung/belanja/{purchase}', [Koperasi\ProductController::class, 'destroyPurchase'])->name('purchases.destroy');
        Route::resource('warung/barang', Koperasi\ProductController::class)->only(['index', 'store', 'update', 'destroy'])->names('products')->parameters(['barang' => 'product']);
        Route::resource('warung/penjualan', Koperasi\SaleController::class)->only(['index', 'create', 'store', 'show', 'destroy'])->names('sales')->parameters(['penjualan' => 'sale']);
    });

    // ---------------- BMN: aset, gambar, PDF, QR Code
    Route::prefix('bmn')->name('bmn.')->middleware('role:bmn')->group(function () {
        Route::get('aset/label', [Bmn\AssetController::class, 'labels'])->name('assets.labels');
        Route::get('aset/export', [Bmn\AssetController::class, 'export'])->name('assets.export');
        Route::post('aset/{asset}/file', [Bmn\AssetController::class, 'upload'])->name('assets.upload');
        Route::delete('aset/file/{file}', [Bmn\AssetController::class, 'destroyFile'])->name('assets.files.destroy');
        Route::resource('aset', Bmn\AssetController::class)->names('assets')->parameters(['aset' => 'asset']);
    });

    // ---------------- Kepegawaian: data pegawai & dokumen
    Route::prefix('kepegawaian')->name('kepegawaian.')->middleware('role:kepegawaian')->group(function () {
        Route::get('pegawai/export', [Kepegawaian\EmployeeController::class, 'export'])->name('employees.export');
        Route::get('pegawai/{employee}/foto', [Kepegawaian\EmployeeController::class, 'photo'])->name('employees.photo');
        Route::post('pegawai/{employee}/dokumen', [Kepegawaian\EmployeeController::class, 'storeDocument'])->name('documents.store');
        Route::get('dokumen/{document}', [Kepegawaian\EmployeeController::class, 'document'])->name('documents.show');
        Route::delete('dokumen/{document}', [Kepegawaian\EmployeeController::class, 'destroyDocument'])->name('documents.destroy');
        Route::resource('pegawai', Kepegawaian\EmployeeController::class)->names('employees')->parameters(['pegawai' => 'employee']);
    });

    Route::middleware('role:admin')->group(function () {
        Route::resource('users', Admin\UserController::class)->except('show');
        Route::get('pengaturan', [Admin\SettingController::class, 'edit'])->name('settings');
        Route::put('pengaturan', [Admin\SettingController::class, 'update'])->name('settings.update');
        Route::get('migrasi-berita', [Admin\ImportController::class, 'index'])->name('import');
        Route::post('migrasi-berita', [Admin\ImportController::class, 'run'])->name('import.run');
    });
});
