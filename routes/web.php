<?php

use App\Http\Controllers\SocialiteController;
use App\Http\Controllers\ChartController;
use App\Http\Controllers\ExportController;
use Illuminate\Support\Facades\Route;

Route::get('/auth/{provider}/redirect', [SocialiteController::class, 'redirect'])
    ->name('socialite.redirect');
Route::get('/auth/{provider}/callback', [SocialiteController::class, 'callback'])
    ->name('socialite.callback');
Route::get('/auth/google/complete-profile', [SocialiteController::class, 'showCompleteProfile'])
    ->name('socialite.complete-profile.show');
Route::post('/auth/google/complete-profile', [SocialiteController::class, 'storeCompleteProfile'])
    ->name('socialite.complete-profile.store');

Route::get('/', function () {
    return redirect('/admin/dashboard');
});

// Chart routes
Route::get('/chart/infeksi', [ChartController::class, 'infeksiChart'])->name('chart.infeksi');
Route::get('/chart/pemasangan', [ChartController::class, 'pemasanganChart'])->name('chart.pemasangan');
Route::post('/chart/save-image', [ChartController::class, 'saveChartImage'])->name('chart.save-image');

// Export routes
Route::get('/export/analisa-rekomendasi/{id}/pdf', [ExportController::class, 'exportPdfAnalisaRekomendasi'])->name('export.analisa-rekomendasi.pdf');
Route::get('/export/hais-harian/pdf', [ExportController::class, 'exportPdfHaisHarian'])->name('export.hais-harian.pdf');
Route::get('/export/hais-bulanan/pdf', [ExportController::class, 'exportPdfHaisBulanan'])->name('export.hais-bulanan.pdf');
Route::get('/export/rekap-triwulanan-cauti/pdf', [ExportController::class, 'exportPdfRekapTriwulananCauti'])->name('export.rekap-triwulanan-cauti.pdf');
Route::get('/export/rekap-triwulanan-cauti/excel', [ExportController::class, 'exportExcelRekapTriwulananCauti'])->name('export.rekap-triwulanan-cauti.excel');
Route::get('/export/rekap-triwulanan-bundle/{type}/pdf', [ExportController::class, 'exportPdfRekapTriwulananBundle'])->name('export.rekap-triwulanan-bundle.pdf');
Route::get('/export/rekap-triwulanan-bundle/{type}/excel', [ExportController::class, 'exportExcelRekapTriwulananBundle'])->name('export.rekap-triwulanan-bundle.excel');
