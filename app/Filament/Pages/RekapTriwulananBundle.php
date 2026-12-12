<?php

namespace App\Filament\Pages;

use App\Services\RekapTriwulananBundleService;
use App\Services\RekapTriwulananCautiService;
use Filament\Pages\Page;
use Livewire\Attributes\Url;

class RekapTriwulananBundle extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-chart-bar-square';
    protected static ?string $navigationGroup = 'Laporan Bundle';
    protected static ?string $navigationLabel = 'Rekap Triwulanan Bundle';
    protected static ?string $title = 'Rekapitulasi Triwulanan Audit Bundle & Laju HAIs';
    protected static ?string $slug = 'rekap-triwulanan-bundle';
    protected static ?int $navigationSort = 60;

    protected static string $view = 'filament.pages.rekap-triwulanan-bundle';

    #[Url]
    public string $type = 'cauti';

    public int $tahun;
    public int $triwulan;
    public ?string $kdBangsal = null;
    public ?string $idRuang = null;
    public string $activeTab = 'elemen';

    public function mount(): void
    {
        if (! in_array($this->type, ['cauti', 'iadp', 'ido', 'plabsi', 'vap'], true)) {
            $this->type = 'cauti';
        }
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

    public function updatedType(): void
    {
        if ($this->type === 'iadp') {
            $this->idRuang = null;
        }
    }

    public function getUnitAuditOptions(): array
    {
        return app(RekapTriwulananBundleService::class)->getUnitAuditOptions();
    }

    public function getBundleTypes(): array
    {
        return [
            'cauti' => 'Bundle CAUTI (ISK)',
            'iadp' => 'Bundle IADP',
            'ido' => 'Bundle IDO (ILO)',
            'plabsi' => 'Bundle PLABSI',
            'vap' => 'Bundle VAP',
        ];
    }

    public function getTahunOptions(): array
    {
        if ($this->type === 'cauti') {
            return app(RekapTriwulananCautiService::class)->getAvailableYears();
        }

        return app(RekapTriwulananBundleService::class)->getAvailableYears($this->type);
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
        return app(RekapTriwulananBundleService::class)->getBangsalOptions();
    }

    public function getReportData(): array
    {
        if ($this->type === 'cauti') {
            $raw = app(RekapTriwulananCautiService::class)->getReportData(
                $this->tahun,
                $this->triwulan,
                $this->kdBangsal ?: null,
                $this->idRuang ?: null
            );

            // Normalize to unified shape while keeping grouped pemasangan/perawatan
            $raw['config'] = [
                'code' => 'CAUTI',
                'title' => 'Audit Bundle & Laju ISK (CAUTI)',
                'short_label' => 'ISK',
                'has_id_ruang' => true,
                'indicators' => array_merge(
                    RekapTriwulananCautiService::PEMASANGAN_INDICATORS,
                    RekapTriwulananCautiService::PERAWATAN_INDICATORS
                ),
                'outcome_label' => 'ISK',
                'denom_label' => 'Hari Kateter',
                'rate_unit' => '‰',
                'rate_multiplier' => 1000,
                'rate_threshold' => 4.7,
                'rate_threshold_label' => '< 4,7 ‰',
            ];
            $raw['summary']['kasus_count'] = $raw['summary']['kasus_isk'];
            $raw['summary']['denom_count'] = $raw['summary']['hari_kateter'];

            foreach ($raw['komparasiRuangan']['rows'] as &$r) {
                $r['kasus_count'] = $r['kasus_isk'];
                $r['denom_count'] = $r['hari_kateter'];
            }
            unset($r);
            $raw['komparasiRuangan']['totals']['kasus_count'] = $raw['komparasiRuangan']['totals']['kasus_isk'];
            $raw['komparasiRuangan']['totals']['denom_count'] = $raw['komparasiRuangan']['totals']['hari_kateter'];

            return $raw;
        }

        return app(RekapTriwulananBundleService::class)->getReportData(
            $this->type,
            $this->tahun,
            $this->triwulan,
            $this->kdBangsal ?: null,
            $this->idRuang ?: null
        );
    }

    public function getPdfUrl(): string
    {
        if ($this->type === 'cauti') {
            return route('export.rekap-triwulanan-cauti.pdf', [
                'tahun' => $this->tahun,
                'triwulan' => $this->triwulan,
                'kd_bangsal' => $this->kdBangsal ?: '',
                'id_ruang' => $this->idRuang ?: '',
            ]);
        }

        return route('export.rekap-triwulanan-bundle.pdf', [
            'type' => $this->type,
            'tahun' => $this->tahun,
            'triwulan' => $this->triwulan,
            'kd_bangsal' => $this->kdBangsal ?: '',
            'id_ruang' => $this->idRuang ?: '',
        ]);
    }

    public function getExcelUrl(): string
    {
        if ($this->type === 'cauti') {
            return route('export.rekap-triwulanan-cauti.excel', [
                'tahun' => $this->tahun,
                'triwulan' => $this->triwulan,
                'kd_bangsal' => $this->kdBangsal ?: '',
                'id_ruang' => $this->idRuang ?: '',
            ]);
        }

        return route('export.rekap-triwulanan-bundle.excel', [
            'type' => $this->type,
            'tahun' => $this->tahun,
            'triwulan' => $this->triwulan,
            'kd_bangsal' => $this->kdBangsal ?: '',
            'id_ruang' => $this->idRuang ?: '',
        ]);
    }
}
