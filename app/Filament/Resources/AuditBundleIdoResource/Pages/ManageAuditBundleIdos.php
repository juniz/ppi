<?php

namespace App\Filament\Resources\AuditBundleIdoResource\Pages;

use App\Filament\Resources\AuditBundleIdoResource;
use App\Filament\Resources\AuditBundleIdoResource\Widgets\IdoChart;
use Filament\Actions;
use Filament\Resources\Pages\ManageRecords;

class ManageAuditBundleIdos extends ManageRecords
{
    protected static string $resource = AuditBundleIdoResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\Action::make('rekap_triwulanan')
                ->label('Rekap Triwulanan')
                ->icon('heroicon-m-chart-bar-square')
                ->color('info')
                ->url(fn (): string => \App\Filament\Pages\RekapTriwulananBundle::getUrl(['type' => 'ido'])),
        ];
    }

    protected function getHeaderWidgets(): array
    {
        return [
            IdoChart::class,
        ];
    }

    public function getHeaderWidgetsColumns(): int|string|array
    {
        return 1;
    }
}
