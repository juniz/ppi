<?php

namespace App\Filament\Pages;

use App\Services\RekapTriwulananCautiService;
use Filament\Pages\Page;

class RekapTriwulananCauti extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-chart-bar-square';
    protected static ?string $navigationGroup = 'Laporan Bundle';
    protected static bool $shouldRegisterNavigation = false;
    protected static ?string $navigationLabel = 'Rekap Triwulanan CAUTI';
    protected static ?string $title = 'Rekapitulasi Triwulanan Audit Bundle & Laju ISK (CAUTI)';
    protected static ?string $slug = 'rekap-triwulanan-cauti';
    protected static ?int $navigationSort = 31;

    protected static string $view = 'filament.pages.rekap-triwulanan-cauti';

    public int $tahun;
    public int $triwulan;
    public ?string $kdBangsal = null;
    public ?string $idRuang = null;
    public string $activeTab = 'elemen';

    public function mount(): void
    {
        $this->tahun = (int) date('Y');
        $this->triwulan = (int) ceil((int) date('n') / 3);
    }

    public function resetFilters(): void
    {
        $this->tahun = (int) date('Y');
        $this->triwulan = (int) ceil((int) date('n') / 3);
        $this->kdBangsal = null;
        $this->idRuang = null;
    }

    public function getUnitAuditOptions(): array
    {
        return app(RekapTriwulananCautiService::class)->getUnitAuditOptions();
    }

    public function getTahunOptions(): array
    {
        return app(RekapTriwulananCautiService::class)->getAvailableYears();
    }

    public function getTriwulanOptions(): array
    {
        return [
            1 => 'Triwulan I (Jan - Mar)',
            2 => 'Triwulan II (Apr - Jun)',
            3 => 'Triwulan III (Jul - Sep)',
            4 => 'Triwulan IV (Okt - Des)',
        ];
    }

    public function getBangsalOptions(): array
    {
        return app(RekapTriwulananCautiService::class)->getBangsalOptions();
    }

    public function getReportData(): array
    {
        return app(RekapTriwulananCautiService::class)->getReportData(
            $this->tahun,
            $this->triwulan,
            $this->kdBangsal ?: null,
            $this->idRuang ?: null
        );
    }

    public function getPdfUrl(): string
    {
        return route('export.rekap-triwulanan-cauti.pdf', [
            'tahun' => $this->tahun,
            'triwulan' => $this->triwulan,
            'kd_bangsal' => $this->kdBangsal ?: '',
            'id_ruang' => $this->idRuang ?: '',
        ]);
    }

    public function getExcelUrl(): string
    {
        return route('export.rekap-triwulanan-cauti.excel', [
            'tahun' => $this->tahun,
            'triwulan' => $this->triwulan,
            'kd_bangsal' => $this->kdBangsal ?: '',
            'id_ruang' => $this->idRuang ?: '',
        ]);
    }
}
