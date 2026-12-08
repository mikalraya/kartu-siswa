<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KartuController;
use App\Http\Controllers\NilaiController;
use App\Http\Controllers\ProfilController;
use App\Http\Controllers\ScanController;
use App\Http\Controllers\Siswa;
use App\Http\Controllers\SiswaController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => auth()->check() ? redirect(auth()->user()->homeUrl()) : redirect()->route('login'));

// Halaman publik saat kartu di-tap (tanpa login)
Route::prefix('p/{token}')->where(['token' => '[A-Za-z0-9]+'])->group(function () {
    Route::get('/', [ProfilController::class, 'show'])->name('profil.show');
    Route::get('/kontak.vcf', [ProfilController::class, 'vcard'])->name('profil.vcard');
    Route::get('/dokumen/{document}', [ProfilController::class, 'dokumen'])->name('profil.dokumen');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:login');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Guru & admin: absensi dan nilai
    Route::middleware('role:admin,guru')->group(function () {
        Route::get('/dashboard', DashboardController::class)->name('dashboard');

        Route::get('/scan', [ScanController::class, 'show'])->name('scan');
        Route::post('/scan', [ScanController::class, 'store'])->middleware('throttle:120,1')->name('scan.store');

        Route::get('/nilai', [NilaiController::class, 'index'])->name('nilai.index');
        Route::post('/nilai', [NilaiController::class, 'store'])->name('nilai.store');
        Route::get('/nilai/siswa/{student}', [NilaiController::class, 'show'])->name('nilai.show');
        Route::delete('/nilai/{grade}', [NilaiController::class, 'destroy'])->name('nilai.destroy');
    });

    // Admin: data siswa, akun siswa, dan kartu
    Route::middleware('role:admin')->group(function () {
        Route::get('/kartu', [KartuController::class, 'index'])->name('kartu.index');
        Route::get('/kartu/daftar/{student}', [KartuController::class, 'create'])->name('kartu.create');
        Route::post('/kartu', [KartuController::class, 'store'])->name('kartu.store');
        Route::patch('/kartu/{card}/status', [KartuController::class, 'status'])->name('kartu.status');

        Route::get('/siswa/tambah', [SiswaController::class, 'create'])->name('siswa.create');
        Route::post('/siswa', [SiswaController::class, 'store'])->name('siswa.store');
        Route::get('/siswa/{student}/edit', [SiswaController::class, 'edit'])->name('siswa.edit');
        Route::put('/siswa/{student}', [SiswaController::class, 'update'])->name('siswa.update');
        Route::post('/siswa/{student}/password', [SiswaController::class, 'resetPassword'])->name('siswa.password');
    });

    // Siswa: kelola isi kartu sendiri. Nilai hanya bisa dilihat, tidak bisa diubah.
    Route::middleware('role:siswa')->prefix('saya')->name('saya.')->group(function () {
        Route::get('/', Siswa\BerandaController::class)->name('beranda');

        Route::get('/profil', [Siswa\ProfilController::class, 'edit'])->name('profil.edit');
        Route::put('/profil', [Siswa\ProfilController::class, 'update'])->name('profil.update');

        Route::get('/cv', [Siswa\CvController::class, 'index'])->name('cv.index');
        Route::post('/cv', [Siswa\CvController::class, 'store'])->name('cv.store');
        Route::put('/cv/{cvEntry}', [Siswa\CvController::class, 'update'])->name('cv.update');
        Route::delete('/cv/{cvEntry}', [Siswa\CvController::class, 'destroy'])->name('cv.destroy');

        Route::get('/portofolio', [Siswa\PortofolioController::class, 'index'])->name('portofolio.index');
        Route::post('/portofolio', [Siswa\PortofolioController::class, 'store'])->name('portofolio.store');
        Route::put('/portofolio/{portfolio}', [Siswa\PortofolioController::class, 'update'])->name('portofolio.update');
        Route::delete('/portofolio/{portfolio}', [Siswa\PortofolioController::class, 'destroy'])->name('portofolio.destroy');

        Route::get('/dokumen', [Siswa\DokumenController::class, 'index'])->name('dokumen.index');
        Route::post('/dokumen', [Siswa\DokumenController::class, 'store'])->name('dokumen.store');
        Route::get('/dokumen/{document}', [Siswa\DokumenController::class, 'show'])->name('dokumen.show');
        Route::put('/dokumen/{document}', [Siswa\DokumenController::class, 'update'])->name('dokumen.update');
        Route::delete('/dokumen/{document}', [Siswa\DokumenController::class, 'destroy'])->name('dokumen.destroy');

        Route::get('/nilai', Siswa\NilaiController::class)->name('nilai');

        Route::get('/password', [Siswa\PasswordController::class, 'edit'])->name('password.edit');
        Route::put('/password', [Siswa\PasswordController::class, 'update'])->name('password.update');
    });
});
