<?php

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

// ================= ADMIN =================
use App\Http\Controllers\Admin\AdminPoliController;
use App\Http\Controllers\Admin\DokterController;
use App\Http\Controllers\Admin\PasienController;
use App\Http\Controllers\Admin\ObatController;
use App\Http\Controllers\Admin\ExportController;

// ================= DOKTER =================
use App\Http\Controllers\Dokter\JadwalPeriksaController;
use App\Http\Controllers\Dokter\PeriksaPasienController;
use App\Http\Controllers\Dokter\RiwayatPasienController;

// ================= PASIEN =================
use App\Http\Controllers\Pasien\PoliController;
use App\Http\Controllers\Pasien\RiwayatDaftarController;


use App\Http\Controllers\ProfileController;

Route::get('/', function () {
    return view('welcome');
});

// ================= AUTHENTICATION =================
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);

Route::get('/register', [AuthController::class, 'showRegister']);
Route::post('/register', [AuthController::class, 'register'])->name('register');

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// ================= ADMIN =================
Route::middleware(['auth', 'role:admin'])->prefix('admin')->group(function () {
    Route::get('/dashboard', function () {
        return view('admin.dashboard');
    })->name('admin.dashboard');

    // ===== RESOURCE =====
    Route::resource('polis', AdminPoliController::class);
    Route::resource('dokter', DokterController::class);
    Route::resource('pasien', PasienController::class);
    Route::resource('obat', ObatController::class);

    // ===== EXPORT =====
    Route::get('/export/dokter/excel', [ExportController::class, 'dokterExcel'])->name('admin.export.dokter.excel');
    Route::get('/export/dokter/pdf', [ExportController::class, 'dokterPdf'])->name('admin.export.dokter.pdf');
    Route::get('/export/pasien/excel', [ExportController::class, 'pasienExcel'])->name('admin.export.pasien.excel');
    Route::get('/export/pasien/pdf', [ExportController::class, 'pasienPdf'])->name('admin.export.pasien.pdf');
    Route::get('/export/obat/excel', [ExportController::class, 'obatExcel'])->name('admin.export.obat.excel');
    Route::get('/export/obat/pdf', [ExportController::class, 'obatPdf'])->name('admin.export.obat.pdf');

    // ===== PROFILE =====
    Route::get('/profile', [ProfileController::class, 'edit'])->name('admin.profile');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('admin.profile.password');
});

// ================= DOKTER =================
Route::middleware(['auth', 'role:dokter'])->prefix('dokter')->group(function () {
    Route::get('/dashboard', function () {
        return view('dokter.dashboard');
    })->name('dokter.dashboard');

    // ===== RESOURCE =====
    Route::resource('jadwal-periksa', JadwalPeriksaController::class);

    // ===== PERIKSA PASIEN =====
    Route::get('/periksa-pasien', [PeriksaPasienController::class, 'index'])->name('periksa-pasien.index');
    Route::get('/periksa-pasien/{id}/create', [PeriksaPasienController::class, 'create'])->name('periksa-pasien.create');
    Route::post('/periksa-pasien', [PeriksaPasienController::class, 'store'])->name('periksa-pasien.store');

    // ===== RIWAYAT PASIEN =====
    Route::get('/riwayat-pasien', [RiwayatPasienController::class, 'index'])->name('riwayat-pasien.index');
    Route::get('/riwayat-pasien/{id}', [RiwayatPasienController::class, 'show'])->name('riwayat-pasien.show');

    // ===== PROFILE =====
    Route::get('/profile', [ProfileController::class, 'edit'])->name('dokter.profile');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('dokter.profile.password');
});

// ================= PASIEN =================
Route::middleware(['auth', 'role:pasien'])->prefix('pasien')->group(function () {
    Route::get('/dashboard', function () {
        return view('pasien.dashboard');
    })->name('pasien.dashboard');

    // ===== DAFTAR =====
    Route::get('/daftar', [PoliController::class, 'get'])->name('pasien.daftar');
    Route::post('/daftar', [PoliController::class, 'submit'])->name('pasien.daftar.submit');

    // ===== RIWAYAT DAFTAR =====
    Route::get('/riwayat', [RiwayatDaftarController::class, 'index'])->name('pasien.riwayat.index');
    Route::get('/riwayat/{id}', [RiwayatDaftarController::class, 'show'])->name('pasien.riwayat.show');

    // ===== PROFILE =====
    Route::get('/profile', [ProfileController::class, 'edit'])->name('pasien.profile');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('pasien.profile.password');
});