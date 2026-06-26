<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LokasiKebunController;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\TenagaPemanenController;
use App\Http\Controllers\TransportasiController;
use App\Http\Controllers\EstimasiController;
use App\Http\Controllers\PanenController;
use App\Http\Controllers\RewardController;
use App\Http\Controllers\KaryawanController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\ExportController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\PengajuanController;
use App\Http\Controllers\PenugasanLogistikController;
use Illuminate\Support\Facades\Auth;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/profil', [HomeController::class, 'profil'])->name('public.profil');
Route::get('/galeri', [HomeController::class, 'gallery'])->name('public.gallery');

Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Pengajuan Routes
    Route::resource('pengajuan', PengajuanController::class)->except(['edit', 'update', 'destroy']);
    Route::put('/pengajuan/{pengajuan}/update-status', [PengajuanController::class, 'updateStatus'])->name('pengajuan.updateStatus');

    // Reward Routes
    Route::post('/reward/klaim', [RewardController::class, 'klaimKupon'])->name('reward.klaim');

    // Notifications Routes
    Route::post('/notifications/mark-as-read/{id}', function ($id) {
        $notification = Auth::user()->notifications()->findOrFail($id);
        $notification->markAsRead();
        return back()->with('success', 'Notifikasi ditandai sebagai dibaca!');
    })->name('notifications.markAsRead');

    Route::post('/notifications/mark-all-as-read', function () {
        Auth::user()->unreadNotifications->markAsRead();
        return back()->with('success', 'Semua notifikasi ditandai sebagai dibaca!');
    })->name('notifications.markAllAsRead');

    Route::middleware(['role:admin|pimpinan'])->group(function () {
        Route::resource('lokasi_kebun', LokasiKebunController::class);
        Route::resource('transportasi', TransportasiController::class);
        Route::resource('karyawan', KaryawanController::class);
        Route::resource('reward', RewardController::class);

        Route::get('/reports/panen', [ReportController::class, 'panen'])->name('reports.panen');
        Route::get('/reports/pemanen', [ReportController::class, 'pemanen'])->name('reports.pemanen');
        Route::get('/reports/lokasi-kebun', [ReportController::class, 'lokasiKebun'])->name('reports.lokasi_kebun');
        Route::get('/reports/estimasi', [ReportController::class, 'estimasi'])->name('reports.estimasi');
        Route::get('/reports/reward', [ReportController::class, 'reward'])->name('reports.reward');
        Route::get('/reports/transportasi', [ReportController::class, 'transportasi'])->name('reports.transportasi');
        Route::get('/reports/karyawan', [ReportController::class, 'karyawan'])->name('reports.karyawan');
        Route::get('/reports/gallery', [ReportController::class, 'gallery'])->name('reports.gallery');

        Route::get('/settings', [SettingController::class, 'index'])->name('settings.index');
        Route::put('/settings', [SettingController::class, 'update'])->name('settings.update');
        Route::post('/settings/toggle-theme', [SettingController::class, 'toggleTheme'])->name('settings.toggle-theme');

        Route::get('/export/panen/pdf', [ReportController::class, 'exportPdfPanen'])->name('export.panen.pdf');
        Route::get('/export/pemanen/pdf', [ReportController::class, 'exportPdfPemanen'])->name('export.pemanen.pdf');
        Route::get('/export/panen/excel', [ExportController::class, 'exportExcelPanen'])->name('export.panen.excel');
        Route::get('/export/pemanen/excel', [ExportController::class, 'exportExcelPemanen'])->name('export.pemanen.excel');
    });

    Route::middleware(['role:admin|karyawan|pimpinan|driver|staff_gudang'])->group(function () {
        Route::resource('panen', PanenController::class);
        Route::resource('gallery', GalleryController::class);
        Route::resource('tenaga_pemanen', TenagaPemanenController::class);
        Route::resource('penugasan-logistik', PenugasanLogistikController::class);
        Route::post('/penugasan-logistik/{penugasan_logistik}/upload-foto', [PenugasanLogistikController::class, 'uploadFoto'])->name('penugasan-logistik.upload-foto');

        Route::get('/tracking', [TenagaPemanenController::class, 'tracking'])->name('tracking');
    });
});
