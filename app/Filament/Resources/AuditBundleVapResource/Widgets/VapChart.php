<?php

namespace App\Filament\Resources\AuditBundleVapResource\Widgets;

use App\Models\AuditBundleVap;
use Leandrocfe\FilamentApexCharts\Widgets\ApexChartWidget;

class VapChart extends ApexChartWidget
{
    protected static ?string $chartId = 'vapChart';

    protected static ?string $heading = 'Grafik Kepatuhan Bundle VAP';

    protected function getOptions(): array
    {
        $tahun = (int) ($this->filter ?? date('Y'));

        return [
            'chart' => [
                'type' => 'bar',
                'height' => 280,
                'toolbar' => [
                    'show' => true,
                ],
            ],
            'series' => [
                [
                    'name' => (string) ($tahun - 1),
                    'data' => $this->getData((string) ($tahun - 1)),
                    'color' => '#94a3b8',
                ],
                [
                    'name' => (string) $tahun,
                    'data' => $this->getData((string) $tahun),
                    'color' => '#0d9488',
                ],
            ],
            'xaxis' => [
                'categories' => ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'],
                'labels' => [
                    'style' => [
                        'fontFamily' => 'inherit',
                    ],
                ],
            ],
            'yaxis' => [
                'min' => 0,
                'max' => 100,
                'title' => [
                    'text' => 'Rata-rata Kepatuhan (%)',
                    'style' => [
                        'fontFamily' => 'inherit',
                    ],
                ],
                'labels' => [
                    'style' => [
                        'fontFamily' => 'inherit',
                    ],
                ],
            ],
            'plotOptions' => [
                'bar' => [
                    'borderRadius' => 5,
                    'columnWidth' => '55%',
                    'horizontal' => false,
                ],
            ],
            'dataLabels' => [
                'enabled' => false,
            ],
            'legend' => [
                'position' => 'top',
            ],
        ];
    }

    protected function getFilters(): ?array
    {
        $current = (int) date('Y');

        return [
            $current => (string) $current,
            $current - 1 => (string) ($current - 1),
            $current - 2 => (string) ($current - 2),
            $current - 3 => (string) ($current - 3),
            $current - 4 => (string) ($current - 4),
        ];
    }

    protected function getData(string $year): array
    {
        $data = [];
        foreach (range(1, 12) as $month) {
            $data[] = AuditBundleVap::rataTtlNilai((string) $month, $year);
        }

        return $data;
    }
}
