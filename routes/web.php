<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\AdminRegister;
use App\Http\Controllers\HomeController; 
use App\Http\Controllers\LibraryController;
use App\Http\Controllers\PerizinanController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RegulasiController;
use App\Http\Controllers\SertifikasiController;
use App\Http\Controllers\TentangKamiController;
use App\Http\Controllers\UserControllers;
use App\Http\Middleware\AdminMiddleware;

// --- RUTE UTAMA ---
Route::get('/', [HomeController::class, 'index'])->name('home');

// --- RUTE PUBLIK (Tidak memerlukan autentikasi) ---
Route::get('/tentangkami', [TentangKamiController::class, 'index'])->name('tentangkami');
Route::get('/library', [LibraryController::class, 'pindex'])->name('library');
Route::get('/sertifikasi', [SertifikasiController::class, 'publicIndex'])->name('sertifikasi');
Route::get('/regulasi', [RegulasiController::class, 'publicIndex'])->name('regulasi.public');


// Grup Rute Perizinan Publik
Route::prefix('perizinan')->name('public.')->group(function () {
    Route::get('/', [PerizinanController::class, 'publicIndex'])->name('index');
    Route::get('/sk-pbph', [PerizinanController::class, 'showSkPbph'])->name('sk_pbph');
    Route::get('/dokumen-lingkungan', [PerizinanController::class, 'showDokumenLingkungan'])->name('dokumen_lingkungan');
    Route::get('/dokumen/{perizinan}', [PerizinanController::class, 'publicShow'])->name('show');
});

Route::get('/dokumen/{perizinan}', [PerizinanController::class, 'publicShow2'])->name('showdk');

// --- RUTE PENGGUNA TERAUTENTIKASI (Memerlukan login) ---
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [UserControllers::class, 'home'])->name('dashboard');

    // Grup rute untuk kelola "Tentang Kami"
    Route::prefix('tentang-kami')->name('tentangkami.')->group(function () {
        Route::get('/', [TentangKamiController::class, 'edit'])->name('edit');
        Route::put('/visi-misi', [TentangKamiController::class, 'updateVisiMisi'])->name('visimisi.update');
        Route::post('/sejarah', [TentangKamiController::class, 'storeSejarah'])->name('sejarah.store');
        Route::put('/sejarah/{sejarah}', [TentangKamiController::class, 'updateSejarah'])->name('sejarah.update');
        Route::delete('/sejarah/{sejarah}', [TentangKamiController::class, 'destroySejarah'])->name('sejarah.destroy');
    });

    // Rute untuk Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Rute Resource untuk manajemen
    Route::get('/regulasi/{regulation}/download', [RegulasiController::class, 'download'])->name('regulasi.download');
    Route::resource('regulasi-manage', RegulasiController::class)->except(['show']);
    Route::resource('sertifikasi-manage', SertifikasiController::class);
    Route::resource('perizinan', PerizinanController::class);
    
    // Rute Resource untuk Library Management (memastikan libraries.store, libraries.create, dsb. diproteksi)
    Route::resource('libraries', LibraryController::class)->except(['show', 'pindex']);
});


// --- RUTE ADMIN (Memerlukan login dan AdminMiddleware) ---
Route::middleware(['auth', AdminMiddleware::class])->group(function () {
    Route::get('/admin/dashboard', [AdminController::class, 'index'])->name('admin.dashboard');
    Route::get('/admin/register', [AdminRegister::class, 'create'])->name('admin.register.create');
    Route::post('/admin/register', [AdminRegister::class, 'store'])->name('admin.register.store');
});

Route::get('/libraries/{library}', [LibraryController::class, 'show'])->name('libraries.show');
// Memuat rute autentikasi (login, register, dll.)
require __DIR__.'/auth.php';