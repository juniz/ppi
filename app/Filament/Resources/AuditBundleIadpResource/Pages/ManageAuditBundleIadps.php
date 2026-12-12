<?php

namespace App\Filament\Resources\AuditBundleIadpResource\Pages;

use App\Filament\Resources\AuditBundleIadpResource;
use App\Filament\Resources\AuditBundleIadpResource\Widgets\AuditBundleIadpStats;
use App\Filament\Resources\AuditBundleIadpResource\Widgets\IadpChart;
use Filament\Actions;
use Filament\Resources\Pages\ManageRecords;
use Filament\Support\Enums\MaxWidth;

class ManageAuditBundleIadps extends ManageRecords
{
    protected static string $resource = AuditBundleIadpResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\Action::make('rekap_triwulanan')
                ->label('Rekap Triwulanan')
                ->icon('heroicon-m-chart-bar-square')
                ->color('info')
                ->url(fn (): string => \App\Filament\Pages\RekapTriwulananBundle::getUrl(['type' => 'iadp'])),
            Actions\CreateAction::make()
                ->label('Catat Audit Baru')
                ->icon('heroicon-m-plus')
                ->modalHeading('Audit Bundle IADP')
                ->modalWidth(MaxWidth::ExtraLarge),
        ];
    }

    protected function getHeaderWidgets(): array
    {
        return [
            AuditBundleIadpStats::class,
            IadpChart::class,
        ];
    }

    public function getHeaderWidgetsColumns(): int|string|array
    {
        return 1;
    }
}
