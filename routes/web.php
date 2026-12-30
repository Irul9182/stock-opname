<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HistoryController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\PersetujuanController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\StockOpnameController;
use App\Http\Controllers\TugasOpnameController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return Auth::check()
        ? redirect()->route('dashboard')
        : redirect()->route('login');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::middleware('role:admin,petugas_warehouse,supervisor')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        Route::get('/profil', [ProfileController::class, 'edit'])->name('profile.edit');
        Route::put('/profil', [ProfileController::class, 'update'])->name('profile.update');
    });

    Route::middleware('role:admin')->group(function () {
        Route::resource('users', UserController::class)->except(['show']);
        Route::resource('barangs', BarangController::class)->except(['show']);

        Route::get('/stock-opnames', [StockOpnameController::class, 'index'])->name('stock-opnames.index');
        Route::get('/stock-opnames/create', [StockOpnameController::class, 'create'])->name('stock-opnames.create');
        Route::post('/stock-opnames', [StockOpnameController::class, 'store'])->name('stock-opnames.store');
        Route::get('/stock-opnames/{stockOpname}', [StockOpnameController::class, 'show'])->name('stock-opnames.show');
        Route::delete('/stock-opnames/{stockOpname}', [StockOpnameController::class, 'destroy'])->name('stock-opnames.destroy');
        Route::post('/stock-opnames/{stockOpname}/details/{detail}/recount', [StockOpnameController::class, 'requestRecount'])
            ->name('stock-opnames.recount');
        Route::post('/stock-opnames/{stockOpname}/submit-supervisor', [StockOpnameController::class, 'submitToSupervisor'])
            ->name('stock-opnames.submit-supervisor');
    });

    Route::middleware('role:petugas_warehouse')->group(function () {
        Route::get('/tugas-opname', [TugasOpnameController::class, 'index'])->name('tugas-opname.index');
        Route::get('/tugas-opname/{stockOpname}', [TugasOpnameController::class, 'show'])->name('tugas-opname.show');
        Route::put('/tugas-opname/{stockOpname}', [TugasOpnameController::class, 'update'])->name('tugas-opname.update');

        Route::get('/riwayat-tugas', [HistoryController::class, 'index'])->name('riwayat-tugas.index');
        Route::get('/riwayat-tugas/{stockOpname}', [HistoryController::class, 'show'])->name('riwayat-tugas.show');
    });

    Route::middleware('role:supervisor')->group(function () {
        Route::get('/persetujuan', [PersetujuanController::class, 'index'])->name('persetujuan.index');
        Route::get('/persetujuan/{stockOpname}', [PersetujuanController::class, 'show'])->name('persetujuan.show');
        Route::post('/persetujuan/{stockOpname}/approve', [PersetujuanController::class, 'approve'])->name('persetujuan.approve');
    });

    Route::middleware('role:admin,supervisor')->group(function () {
        Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
        Route::get('/laporan/{stockOpname}', [LaporanController::class, 'show'])->name('laporan.show');
        Route::get('/laporan/{stockOpname}/pdf', [LaporanController::class, 'downloadPdf'])->name('laporan.pdf');
    });
});
