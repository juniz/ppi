<?php

namespace App\Filament\Resources\AuditBundleVapResource\Widgets;

use App\Models\AuditBundleVap;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Throwable;

class AuditBundleVapStats extends BaseWidget
{
    protected function getStats(): array
    {
        try {
            $columns = [
                'posisi_kepala',
                'pengkajian_setiap_hari',
                'hand_hygiene',
                'oral_hygiene',
                'suction_manajemen_sekresi',
                'profilaksis_peptic_ulcer',
                'dvt_profiklasisi',
                'penggunaan_apd_sesuai',
            ];
            $totalInd = count($columns);
            $yaParts = array_map(fn (string $col) => "(CASE WHEN {$col} = 'Ya' THEN 1 ELSE 0 END)", $columns);
            $num = '(' . implode(' + ', $yaParts) . ')';

            $stats = AuditBundleVap::query()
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
                Stat::make('Total Audit VAP', number_format($total) . ' Sesi')
                    ->description('Total observasi bundle VAP')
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
                Stat::make('Total Audit VAP', '0 Sesi')
                    ->description('Data audit bundle VAP')
                    ->color('info'),
            ];
        }
    }
}
