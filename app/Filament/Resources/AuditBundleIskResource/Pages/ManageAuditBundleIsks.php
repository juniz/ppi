<?php

namespace App\Filament\Resources\AuditBundleIskResource\Pages;

use App\Filament\Resources\AuditBundleIskResource;
use App\Filament\Resources\AuditBundleIskResource\Widgets\AuditBundleIskStats;
use App\Filament\Resources\AuditBundleIskResource\Widgets\IskChart;
use Filament\Actions;
use Filament\Resources\Pages\ManageRecords;
use Filament\Support\Enums\MaxWidth;

class ManageAuditBundleIsks extends ManageRecords
{
    protected static string $resource = AuditBundleIskResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\Action::make('rekap_triwulanan')
                ->label('Rekap Triwulanan')
                ->icon('heroicon-m-chart-bar-square')
                ->color('info')
                ->url(fn (): string => \App\Filament\Pages\RekapTriwulananBundle::getUrl(['type' => 'cauti'])),
            Actions\CreateAction::make()
                ->label('Catat Audit Baru')
                ->icon('heroicon-m-plus')
                ->modalHeading('Audit Bundle CAUTI')
                ->modalWidth(MaxWidth::ExtraLarge),
        ];
    }

    protected function getHeaderWidgets(): array
    {
        return [
            AuditBundleIskStats::class,
            IskChart::class,
        ];
    }

    public function getHeaderWidgetsColumns(): int|string|array
    {
        return 1;
    }
}
