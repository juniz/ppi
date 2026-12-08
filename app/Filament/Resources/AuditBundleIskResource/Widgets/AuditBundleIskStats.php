<?php

namespace App\Filament\Resources\AuditBundleIskResource\Widgets;

use App\Models\AuditBundleIsk;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Throwable;

class AuditBundleIskStats extends BaseWidget
{
    protected function getStats(): array
    {
        try {
            $columns = [
                'pemasangan_1_indikasi',
                'pemasangan_2_hand_hygiene',
                'pemasangan_3_teknik_aseptik',
                'pemasangan_4_alat_steril',
                'perawatan_1_hand_hygiene',
                'perawatan_2_genitalia_dibersihkan',
                'perawatan_3_fiksasi_kateter',
                'perawatan_4_tidak_diganti_rutin',
                'perawatan_5_aliran_steril_tertutup',
                'perawatan_6_hubungan_kateter_tertutup',
                'perawatan_7_urine_bag_tidak_di_lantai',
                'perawatan_8_selang_tidak_terlipat',
                'perawatan_10_segera_dilepas',
            ];

            $yaParts = array_map(fn (string $col) => "(CASE WHEN {$col} = 'Ya' THEN 1 ELSE 0 END)", $columns);
            $naParts = array_map(fn (string $col) => "(CASE WHEN {$col} != 'NA' THEN 1 ELSE 0 END)", $columns);

            $num = '(' . implode(' + ', $yaParts) . ')';
            $den = '(' . implode(' + ', $naParts) . ')';

            $stats = AuditBundleIsk::query()
                ->selectRaw("
                    COUNT(*) as total,
                    ROUND(AVG(CASE WHEN {$den} > 0 THEN ({$num} / {$den}) * 100 ELSE NULL END), 1) as avg_compliance,
                    SUM(CASE WHEN {$den} > 0 AND {$num} = {$den} THEN 1 ELSE 0 END) as total_100,
                    SUM(CASE WHEN {$den} > 0 AND ({$num} / {$den}) * 100 < 85 THEN 1 ELSE 0 END) as need_improvement
                ")
                ->first();

            $total = (int) ($stats->total ?? 0);
            $avg = (float) ($stats->avg_compliance ?? 0);
            $total100 = (int) ($stats->total_100 ?? 0);
            $needImp = (int) ($stats->need_improvement ?? 0);

            $avgColor = $avg >= 85 ? 'success' : ($avg >= 75 ? 'warning' : 'danger');

            return [
                Stat::make('Total Audit CAUTI', number_format($total) . ' Sesi')
                    ->description('Total observasi bundle CAUTI')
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
                Stat::make('Total Audit CAUTI', '0 Sesi')
                    ->description('Data audit bundle CAUTI')
                    ->color('info'),
            ];
        }
    }
}
