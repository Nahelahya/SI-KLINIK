<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DoctorController;
use App\Http\Controllers\ExaminationController;
use App\Http\Controllers\MedicineController;
use App\Http\Controllers\PatientController;
use App\Http\Controllers\RegistrationController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\VisitController;
use App\Models\Role;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('login'));

Route::middleware('guest')->group(function (): void {
    Route::get('/login', [AuthController::class, 'create'])->name('login');
    Route::post('/login', [AuthController::class, 'store'])->middleware('throttle:login');
});

Route::middleware('auth')->group(function (): void {
    Route::post('/logout', [AuthController::class, 'destroy'])->name('logout');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::middleware('role:'.Role::ADMIN)->prefix('master')->name('master.')->group(function (): void {
        Route::resource('obat', MedicineController::class)->parameters(['obat' => 'medicine'])->except(['show']);
        Route::resource('layanan', ServiceController::class)->parameters(['layanan' => 'service'])->except(['show']);
        Route::resource('pasien', PatientController::class)->parameters(['pasien' => 'patient'])->except(['show']);
        Route::resource('dokter', DoctorController::class)->parameters(['dokter' => 'doctor'])->except(['show']);
        Route::resource('akun', AccountController::class)->parameters(['akun' => 'user'])->except(['show']);
    });

    Route::middleware('role:'.Role::PETUGAS.','.Role::ADMIN)->group(function (): void {
        Route::get('/pendaftaran', [RegistrationController::class, 'index'])->name('pendaftaran.index');
        Route::post('/pendaftaran/pasien', [RegistrationController::class, 'storePatient'])->name('pendaftaran.pasien.store');
        Route::get('/pendaftaran/{patient}/kunjungan', [RegistrationController::class, 'createVisit'])->name('pendaftaran.kunjungan');
        Route::post('/pendaftaran/{patient}/kunjungan', [RegistrationController::class, 'storeVisit'])->name('pendaftaran.kunjungan.store');

        Route::get('/kunjungan', [VisitController::class, 'index'])->name('kunjungan.index');
        Route::get('/kunjungan/{visit}', [VisitController::class, 'show'])->name('kunjungan.show');
        Route::get('/kunjungan/{visit}/edit', [VisitController::class, 'edit'])->name('kunjungan.edit');
        Route::put('/kunjungan/{visit}', [VisitController::class, 'update'])->name('kunjungan.update');
        Route::post('/kunjungan/{visit}/batal', [VisitController::class, 'cancel'])->name('kunjungan.batal');

        Route::get('/transaksi', [TransactionController::class, 'index'])->name('transaksi.index');
        Route::get('/transaksi/struk/{transaction}', [TransactionController::class, 'receipt'])->name('transaksi.struk');
        Route::get('/transaksi/{visit}/bayar', [TransactionController::class, 'createPayment'])->name('transaksi.bayar');
        Route::post('/transaksi/{visit}/bayar', [TransactionController::class, 'store'])->name('transaksi.store');
    });

    Route::middleware('role:'.Role::DOKTER.','.Role::ADMIN)->group(function (): void {
        Route::get('/pemeriksaan', [ExaminationController::class, 'index'])->name('pemeriksaan.index');
        Route::get('/pemeriksaan/{visit}', [ExaminationController::class, 'edit'])->name('pemeriksaan.edit');
        Route::put('/pemeriksaan/{visit}', [ExaminationController::class, 'update'])->name('pemeriksaan.update');
    });

    Route::middleware('role:'.Role::PIMPINAN.','.Role::ADMIN)->group(function (): void {
        Route::get('/laporan/pdf', [ReportController::class, 'pdf'])->name('laporan.pdf');
        Route::get('/laporan', [ReportController::class, 'index'])->name('laporan.index');
    });
});
