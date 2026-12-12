<?php

namespace App\Filament\Resources\AuditBundleVapResource\Pages;

use App\Filament\Resources\AuditBundleVapResource;
use App\Filament\Resources\AuditBundleVapResource\Widgets\AuditBundleVapStats;
use App\Filament\Resources\AuditBundleVapResource\Widgets\VapChart;
use Filament\Actions;
use Filament\Resources\Pages\ManageRecords;
use Filament\Support\Enums\MaxWidth;

class ManageAuditBundleVaps extends ManageRecords
{
    protected static string $resource = AuditBundleVapResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\Action::make('rekap_triwulanan')
                ->label('Rekap Triwulanan')
                ->icon('heroicon-m-chart-bar-square')
                ->color('info')
                ->url(fn (): string => \App\Filament\Pages\RekapTriwulananBundle::getUrl(['type' => 'vap'])),
            Actions\CreateAction::make()
                ->label('Catat Audit Baru')
                ->icon('heroicon-m-plus')
                ->modalHeading('Audit Bundle VAP')
                ->modalWidth(MaxWidth::ExtraLarge),
        ];
    }

    protected function getHeaderWidgets(): array
    {
        return [
            AuditBundleVapStats::class,
            VapChart::class,
        ];
    }

    public function getHeaderWidgetsColumns(): int|string|array
    {
        return 1;
    }
}
