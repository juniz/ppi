<?php

namespace App\Filament\Resources\AuditKepatuhanApdResource\Widgets;

use App\Models\AuditKepatuhanApd;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Throwable;

class AuditKepatuhanApdStats extends BaseWidget
{
    protected function getStats(): array
    {
        try {
            $num = "((CASE WHEN topi = 'Ya' THEN 1 ELSE 0 END) + (CASE WHEN masker = 'Ya' THEN 1 ELSE 0 END) + (CASE WHEN kacamata = 'Ya' THEN 1 ELSE 0 END) + (CASE WHEN sarungtangan = 'Ya' THEN 1 ELSE 0 END) + (CASE WHEN apron = 'Ya' THEN 1 ELSE 0 END) + (CASE WHEN sepatu = 'Ya' THEN 1 ELSE 0 END))";
            $den = "((CASE WHEN topi != 'Na' THEN 1 ELSE 0 END) + (CASE WHEN masker != 'Na' THEN 1 ELSE 0 END) + (CASE WHEN kacamata != 'Na' THEN 1 ELSE 0 END) + (CASE WHEN sarungtangan != 'Na' THEN 1 ELSE 0 END) + (CASE WHEN apron != 'Na' THEN 1 ELSE 0 END) + (CASE WHEN sepatu != 'Na' THEN 1 ELSE 0 END))";

            $stats = AuditKepatuhanApd::query()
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
                Stat::make('Total Audit', number_format($total) . ' Sesi')
                    ->description('Total observasi kepatuhan APD')
                    ->descriptionIcon('heroicon-m-clipboard-document-check')
                    ->color('info')
                    ->chart($total > 0 ? [$total, $total, $total] : []),

                Stat::make('Rata-rata Kepatuhan', "{$avg}%")
                    ->description($avg >= 85 ? 'Memenuhi Standar Mutu (>=85%)' : 'Di Bawah Standar Mutu (<85%)')
                    ->descriptionIcon($avg >= 85 ? 'heroicon-m-arrow-trending-up' : 'heroicon-m-arrow-trending-down')
                    ->color($avgColor)
                    ->chart([70, 75, 80, $avg]),

                Stat::make('Patuh Sempurna (100%)', number_format($total100) . ' Petugas')
                    ->description('Patuh seluruh indikator APD')
                    ->descriptionIcon('heroicon-m-check-badge')
                    ->color('success'),

                Stat::make('Perlu Evaluasi (<85%)', number_format($needImp) . ' Petugas')
                    ->description('Di bawah target akreditasi PPI')
                    ->descriptionIcon('heroicon-m-exclamation-triangle')
                    ->color($needImp > 0 ? 'danger' : 'gray'),
            ];
        } catch (Throwable $e) {
            return [
                Stat::make('Total Audit', '0 Sesi')
                    ->description('Data audit kepatuhan APD')
                    ->color('info'),
            ];
        }
    }
}
