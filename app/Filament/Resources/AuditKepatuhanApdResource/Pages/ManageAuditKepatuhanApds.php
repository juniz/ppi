<?php

namespace App\Filament\Resources\AuditKepatuhanApdResource\Pages;

use App\Filament\Resources\AuditKepatuhanApdResource;
use App\Filament\Resources\AuditKepatuhanApdResource\Widgets\AuditKepatuhanApdStats;
use Filament\Actions;
use Filament\Resources\Pages\ManageRecords;
use Filament\Support\Enums\MaxWidth;

class ManageAuditKepatuhanApds extends ManageRecords
{
    protected static string $resource = AuditKepatuhanApdResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make()
                ->label('Catat Audit Baru')
                ->icon('heroicon-m-plus')
                ->modalHeading('Audit Kepatuhan APD')
                ->modalWidth(MaxWidth::ExtraLarge),
        ];
    }

    protected function getHeaderWidgets(): array
    {
        return [
            AuditKepatuhanApdStats::class,
        ];
    }
}
