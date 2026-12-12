<?php

namespace App\Filament\Resources\AuditBundlePlabsiResource\Widgets;

use App\Models\AuditBundlePlabsi;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Throwable;

class AuditBundlePlabsiStats extends BaseWidget
{
    protected function getStats(): array
    {
        try {
            $columns = [
                'sebelum_melakukan_hand_hygiene',
                'menggunakan_apd_lengkap',
                'lokasi_pemasangan_sesuai',
                'alat_yang_digunakan_steril',
                'pembersihan_kulit',
                'setelah_melakukan_hand_hygiene',
                'perawatan_dressing_infus',
                'spoit_yang_digunakan_disposible',
                'memberi_tanggal_dan_jam_pemasangan_infus',
                'set_infus_setiap_72jam',
            ];
            $totalInd = count($columns);
            $yaParts = array_map(fn (string $col) => "(CASE WHEN {$col} = 'Ya' THEN 1 ELSE 0 END)", $columns);
            $num = '(' . implode(' + ', $yaParts) . ')';

            $stats = AuditBundlePlabsi::query()
                ->selectRaw("
                    COUNT(*) as total,
                    ROUND(AVG(({$num} / {$totalInd}) * 100), 1) as avg_compliance,
                    SUM(CASE WHEN {$num} = {$totalInd} THEN 1 ELSE 0 END) as total_100,
                    SUM(CASE WHEN ({$num} / {$totalInd}) * 100 < 85 THEN 1 ELSE 0 END) as need_improvement
                ")
                ->first();

            $total = (int) ($stats->total ?? 0);
            $avg = (float) ($stats->avg_compliance ?? 0);
            $total100 = (int) ($stats->total_100 ?? 0);
            $needImp = (int) ($stats->need_improvement ?? 0);
            $avgColor = $avg >= 85 ? 'success' : ($avg >= 75 ? 'warning' : 'danger');

            return [
                Stat::make('Total Audit PLABSI', number_format($total) . ' Sesi')
                    ->description('Total observasi bundle PLABSI')
                    ->descriptionIcon('heroicon-m-clipboard-document-check')
                    ->color('info'),

                Stat::make('Rata-rata Kepatuhan', "{$avg}%")
                    ->description($avg >= 85 ? 'Memenuhi Standar Mutu (>=85%)' : 'Di Bawah Standar Mutu (<85%)')
                    ->descriptionIcon($avg >= 85 ? 'heroicon-m-arrow-trending-up' : 'heroicon-m-arrow-trending-down')
                    ->color($avgColor),

                Stat::make('Patuh Sempurna (100%)', number_format($total100) . ' Sesi')
                    ->description('Patuh seluruh indikator bundle')
                    ->descriptionIcon('heroicon-m-check-badge')
                    ->color('success'),

                Stat::make('Perlu Evaluasi (<85%)', number_format($needImp) . ' Sesi')
                    ->description('Di bawah target akreditasi PPI')
                    ->descriptionIcon('heroicon-m-exclamation-triangle')
                    ->color($needImp > 0 ? 'danger' : 'gray'),
            ];
        } catch (Throwable $e) {
            return [
                Stat::make('Total Audit PLABSI', '0 Sesi')
                    ->description('Data audit bundle PLABSI')
                    ->color('info'),
            ];
        }
    }
}
