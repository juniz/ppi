<?php

namespace App\Services;

use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class RekapTriwulananBundleService
{
    public const BUNDLES = [
        'iadp' => [
            'code' => 'IADP',
            'title' => 'Audit Bundle & Laju IADP',
            'short_label' => 'IADP',
            'table' => 'audit_bundle_iadp',
            'has_id_ruang' => false,
            'indicators' => [
                'handhygiene' => 'Hand Hygiene',
                'apd' => 'Penggunaan APD',
                'skin_antiseptik' => 'Skin Antiseptik',
                'lokasi_iv' => 'Pemilihan Lokasi IV',
                'perawatan_rutin' => 'Perawatan Rutin',
            ],
            'outcome_label' => 'IAD',
            'outcome_col' => 'IAD',
            'denom_label' => 'Hari CVL',
            'denom_col' => 'CVL',
            'denom_mode' => 'sum',
            'rate_unit' => '‰',
            'rate_multiplier' => 1000,
            'rate_threshold' => 3.5,
            'rate_threshold_label' => '< 3,5 ‰',
        ],
        'ido' => [
            'code' => 'IDO',
            'title' => 'Audit Bundle & Laju IDO (ILO)',
            'short_label' => 'IDO',
            'table' => 'audit_bundle_ido',
            'has_id_ruang' => true,
            'indicators' => [
                'pencukuran_rambut' => 'Pencukuran Rambut',
                'antibiotik' => 'Antibiotik Profilaksis',
                'temperature' => 'Temperatur Tubuh',
                'sugar' => 'Gula Darah',
            ],
            'outcome_label' => 'ILO / IDO',
            'outcome_col' => 'ILO',
            'denom_label' => 'Pasien Surveilans',
            'denom_col' => 'no_rawat',
            'denom_mode' => 'distinct_patients',
            'rate_unit' => '%',
            'rate_multiplier' => 100,
            'rate_threshold' => 2.0,
            'rate_threshold_label' => '< 2,0 %',
        ],
        'plabsi' => [
            'code' => 'PLABSI',
            'title' => 'Audit Bundle & Laju PLABSI (Plebitis)',
            'short_label' => 'PLABSI',
            'table' => 'audit_bundle_plabsi',
            'has_id_ruang' => true,
            'indicators' => [
                'sebelum_melakukan_hand_hygiene' => 'Hand Hygiene Sebelum Tindakan',
                'menggunakan_apd_lengkap' => 'Menggunakan APD Lengkap',
                'lokasi_pemasangan_sesuai' => 'Lokasi Pemasangan Sesuai',
                'alat_yang_digunakan_steril' => 'Alat yang Digunakan Steril',
                'pembersihan_kulit' => 'Pembersihan Kulit (Antiseptik)',
                'setelah_melakukan_hand_hygiene' => 'Hand Hygiene Setelah Tindakan',
                'perawatan_dressing_infus' => 'Perawatan Dressing Infus',
                'spoit_yang_digunakan_disposible' => 'Spoit yang Digunakan Disposible',
                'memberi_tanggal_dan_jam_pemasangan_infus' => 'Memberi Tanggal & Jam Pemasangan Infus',
                'set_infus_setiap_72jam' => 'Ganti Set Infus Setiap 72 Jam',
            ],
            'groups' => [
                'pemasangan' => [
                    'title' => 'I. BUNDLE PEMASANGAN (SAAT PEMASANGAN INFUS / IVL)',
                    'keys' => [
                        'sebelum_melakukan_hand_hygiene',
                        'menggunakan_apd_lengkap',
                        'lokasi_pemasangan_sesuai',
                        'alat_yang_digunakan_steril',
                        'pembersihan_kulit',
                    ],
                ],
                'perawatan' => [
                    'title' => 'II. BUNDLE PERAWATAN (PENGGANTIAN / PERAWATAN PERALATAN)',
                    'keys' => [
                        'setelah_melakukan_hand_hygiene',
                        'perawatan_dressing_infus',
                        'spoit_yang_digunakan_disposible',
                        'memberi_tanggal_dan_jam_pemasangan_infus',
                        'set_infus_setiap_72jam',
                    ],
                ],
            ],
            'outcome_label' => 'Plebitis',
            'outcome_col' => 'PLEB',
            'denom_label' => 'Hari IVL',
            'denom_col' => 'IVL',
            'denom_mode' => 'sum',
            'rate_unit' => '‰',
            'rate_multiplier' => 1000,
            'rate_threshold' => 1.0,
            'rate_threshold_label' => '< 1,0 ‰',
        ],
        'vap' => [
            'code' => 'VAP',
            'title' => 'Audit Bundle & Laju VAP',
            'short_label' => 'VAP',
            'table' => 'audit_bundle_vap',
            'has_id_ruang' => true,
            'indicators' => [
                'posisi_kepala' => 'Posisi Kepala 30° - 45°',
                'pengkajian_setiap_hari' => 'Pengkajian Setiap Hari (Sedasi & Ekstubasi)',
                'hand_hygiene' => 'Hand Hygiene',
                'oral_hygiene' => 'Oral Hygiene',
                'suction_manajemen_sekresi' => 'Suction / Manajemen Sekresi',
                'profilaksis_peptic_ulcer' => 'Profilaksis Peptic Ulcer',
                'dvt_profiklasisi' => 'DVT Profilaksis',
                'penggunaan_apd_sesuai' => 'Penggunaan APD Sesuai',
            ],
            'outcome_label' => 'VAP',
            'outcome_col' => 'VAP',
            'denom_label' => 'Hari ETT',
            'denom_col' => 'ETT',
            'denom_mode' => 'sum',
            'rate_unit' => '‰',
            'rate_multiplier' => 1000,
            'rate_threshold' => 5.8,
            'rate_threshold_label' => '< 5,8 ‰',
        ],
    ];

    public function getConfig(string $type): array
    {
        if (! isset(self::BUNDLES[$type])) {
            abort(404, "Bundle '{$type}' tidak ditemukan.");
        }

        return self::BUNDLES[$type];
    }

    public function getAvailableYears(string $type): array
    {
        $cfg = $this->getConfig($type);

        $auditYears = DB::table($cfg['table'])
            ->selectRaw('DISTINCT YEAR(tanggal) as yr')
            ->pluck('yr')
            ->filter()
            ->map(fn ($y) => (int) $y)
            ->all();

        $haisYears = DB::table('data_HAIs')
            ->selectRaw('DISTINCT YEAR(tanggal) as yr')
            ->pluck('yr')
            ->filter()
            ->map(fn ($y) => (int) $y)
            ->all();

        $years = array_unique(array_merge($auditYears, $haisYears, [(int) date('Y')]));
        rsort($years);

        return array_combine($years, $years);
    }

    public function getQuarterMeta(int $triwulan): array
    {
        $map = [
            1 => ['roman' => 'I', 'label' => 'Triwulan I (Jan - Mar)', 'months' => [1, 2, 3], 'month_names' => ['Januari', 'Februari', 'Maret']],
            2 => ['roman' => 'II', 'label' => 'Triwulan II (Apr - Jun)', 'months' => [4, 5, 6], 'month_names' => ['April', 'Mei', 'Juni']],
            3 => ['roman' => 'III', 'label' => 'Triwulan III (Jul - Sep)', 'months' => [7, 8, 9], 'month_names' => ['Juli', 'Agustus', 'September']],
            4 => ['roman' => 'IV', 'label' => 'Triwulan IV (Okt - Des)', 'months' => [10, 11, 12], 'month_names' => ['Oktober', 'November', 'Desember']],
        ];

        return $map[$triwulan] ?? $map[1];
    }

    public function getBangsalOptions(): array
    {
        return DB::table('bangsal')
            ->where('kd_bangsal', '!=', '-')
            ->orderBy('nm_bangsal')
            ->pluck('nm_bangsal', 'kd_bangsal')
            ->all();
    }

    public function getUnitAuditOptions(): array
    {
        return DB::table('ruang_audit_kepatuhan')
            ->orderBy('nama_ruang')
            ->pluck('nama_ruang', 'id_ruang')
            ->all();
    }

    public function getReportData(string $type, int $tahun, int $triwulan, ?string $kdBangsal = null, ?string $idRuang = null): array
    {
        $cfg = $this->getConfig($type);
        $meta = $this->getQuarterMeta($triwulan);
        $months = $meta['months'];
        $startDate = Carbon::create($tahun, $months[0], 1)->startOfMonth()->format('Y-m-d 00:00:00');
        $endDate = Carbon::create($tahun, $months[2], 1)->endOfMonth()->format('Y-m-d 23:59:59');

        $query = DB::table($cfg['table'] . ' as a')
            ->whereBetween('a.tanggal', [$startDate, $endDate]);

        if ($cfg['has_id_ruang']) {
            if ($idRuang) {
                $query->where('a.id_ruang', $idRuang);
            }
            $query->leftJoin('ruang_audit_kepatuhan as rak', 'a.id_ruang', '=', 'rak.id_ruang')
                ->select('a.*', 'rak.nama_ruang as fallback_ruang');
        } else {
            $query->select('a.*', DB::raw('NULL as id_ruang'), DB::raw('NULL as fallback_ruang'));
        }

        $auditRows = $query->get();
        $noRawats = $auditRows->pluck('no_rawat')->filter()->unique()->values()->all();
        $kamarMap = $this->buildKamarInapMap($noRawats);

        $resolvedAuditRows = $auditRows->map(function ($row) use ($kamarMap) {
            $resolved = $this->resolveBangsal($row, $kamarMap);
            $row->resolved_kd_bangsal = $resolved['kd_bangsal'];
            $row->resolved_nm_bangsal = $resolved['nm_bangsal'];
            $row->audit_month = (int) Carbon::parse($row->tanggal)->month;

            return $row;
        });

        $filteredForElemen = $kdBangsal
            ? $resolvedAuditRows->filter(fn ($r) => $r->resolved_kd_bangsal === $kdBangsal)
            : $resolvedAuditRows;

        $elemenBundle = $this->buildElemenBundle($filteredForElemen, $months, $cfg['indicators'], $cfg['groups'] ?? null);
        $komparasiRuangan = $this->buildKomparasiRuangan($resolvedAuditRows, $cfg, $startDate, $endDate);

        $totals = $komparasiRuangan['totals'];

        return [
            'type' => $type,
            'config' => $cfg,
            'tahun' => $tahun,
            'triwulan' => $triwulan,
            'meta' => $meta,
            'kd_bangsal' => $kdBangsal,
            'nm_bangsal' => $kdBangsal ? (DB::table('bangsal')->where('kd_bangsal', $kdBangsal)->value('nm_bangsal') ?? $kdBangsal) : 'Semua Bangsal',
            'id_ruang' => $cfg['has_id_ruang'] ? $idRuang : null,
            'nm_unit_audit' => ($cfg['has_id_ruang'] && $idRuang) ? (DB::table('ruang_audit_kepatuhan')->where('id_ruang', $idRuang)->value('nama_ruang') ?? $idRuang) : 'Semua Unit',
            'elemenBundle' => $elemenBundle,
            'komparasiRuangan' => $komparasiRuangan,
            'summary' => [
                'kepatuhan_triwulan' => $totals['kepatuhan'],
                'incidence_rate' => $totals['incidence_rate'],
                'total_observasi' => $totals['jml_observasi'],
                'kasus_count' => $totals['kasus_count'],
                'denom_count' => $totals['denom_count'],
                'status_nasional' => $totals['status'],
                'status_color' => $totals['status_color'],
            ],
        ];
    }

    private function buildKamarInapMap(array $noRawats)
    {
        if (empty($noRawats)) {
            return collect();
        }

        return DB::table('kamar_inap as ki')
            ->join('kamar as k', 'ki.kd_kamar', '=', 'k.kd_kamar')
            ->join('bangsal as b', 'k.kd_bangsal', '=', 'b.kd_bangsal')
            ->whereIn('ki.no_rawat', $noRawats)
            ->orderBy('ki.tgl_masuk', 'desc')
            ->orderBy('ki.jam_masuk', 'desc')
            ->get(['ki.no_rawat', 'b.kd_bangsal', 'b.nm_bangsal', 'ki.tgl_masuk'])
            ->groupBy('no_rawat');
    }

    private function resolveBangsal(object $auditRow, $kamarMap): array
    {
        if (! empty($auditRow->no_rawat) && isset($kamarMap[$auditRow->no_rawat])) {
            $auditDate = Carbon::parse($auditRow->tanggal)->toDateString();
            $stays = $kamarMap[$auditRow->no_rawat];
            $match = $stays->first(fn ($s) => $s->tgl_masuk <= $auditDate) ?? $stays->first();

            if ($match) {
                return [
                    'kd_bangsal' => $match->kd_bangsal,
                    'nm_bangsal' => $match->nm_bangsal,
                ];
            }
        }

        $fallbackKey = $auditRow->id_ruang ? 'RAK_' . $auditRow->id_ruang : 'RAK_UNKNOWN';
        $fallbackName = $auditRow->fallback_ruang ?: 'Unit Lainnya';

        return [
            'kd_bangsal' => $fallbackKey,
            'nm_bangsal' => $fallbackName,
        ];
    }

    private function buildElemenBundle($rows, array $months, array $indicators, ?array $groups = null): array
    {
        $items = [];
        $itemsByCol = [];
        $no = 1;
        foreach ($indicators as $col => $label) {
            $mStats = [];
            foreach ($months as $idx => $m) {
                $mRows = $rows->where('audit_month', $m);
                $ya = $mRows->where($col, 'Ya')->count();
                $tidak = $mRows->where($col, 'Tidak')->count();
                $mStats[$idx] = ['ya' => $ya, 'total' => $ya + $tidak];
            }

            $totalYa = $mStats[0]['ya'] + $mStats[1]['ya'] + $mStats[2]['ya'];
            $totalDinilai = $mStats[0]['total'] + $mStats[1]['total'] + $mStats[2]['total'];
            $capaian = $totalDinilai > 0 ? round(($totalYa / $totalDinilai) * 100, 1) : 0.0;

            $item = [
                'no' => $no++,
                'column' => $col,
                'label' => $label,
                'm1_ya' => $mStats[0]['ya'],
                'm1_total' => $mStats[0]['total'],
                'm2_ya' => $mStats[1]['ya'],
                'm2_total' => $mStats[1]['total'],
                'm3_ya' => $mStats[2]['ya'],
                'm3_total' => $mStats[2]['total'],
                'total_ya' => $totalYa,
                'total_dinilai' => $totalDinilai,
                'capaian' => $capaian,
            ];
            $items[] = $item;
            $itemsByCol[$col] = $item;
        }

        $totals = [
            'm1_ya' => array_sum(array_column($items, 'm1_ya')),
            'm1_total' => array_sum(array_column($items, 'm1_total')),
            'm2_ya' => array_sum(array_column($items, 'm2_ya')),
            'm2_total' => array_sum(array_column($items, 'm2_total')),
            'm3_ya' => array_sum(array_column($items, 'm3_ya')),
            'm3_total' => array_sum(array_column($items, 'm3_total')),
            'total_ya' => array_sum(array_column($items, 'total_ya')),
            'total_dinilai' => array_sum(array_column($items, 'total_dinilai')),
        ];
        $totals['capaian'] = $totals['total_dinilai'] > 0
            ? round(($totals['total_ya'] / $totals['total_dinilai']) * 100, 1)
            : 0.0;

        $result = [
            'items' => $items,
            'totals' => $totals,
        ];

        if ($groups && isset($groups['pemasangan'], $groups['perawatan'])) {
            $groupItems = [];
            $groupTitles = [];
            $groupTotals = [];
            foreach (['pemasangan', 'perawatan'] as $gKey) {
                $groupTitles[$gKey] = $groups[$gKey]['title'];
                $gList = [];
                foreach ($groups[$gKey]['keys'] as $col) {
                    if (isset($itemsByCol[$col])) {
                        $gList[] = $itemsByCol[$col];
                    }
                }
                $groupItems[$gKey] = $gList;
                $gTotal = [
                    'm1_ya' => array_sum(array_column($gList, 'm1_ya')),
                    'm1_total' => array_sum(array_column($gList, 'm1_total')),
                    'm2_ya' => array_sum(array_column($gList, 'm2_ya')),
                    'm2_total' => array_sum(array_column($gList, 'm2_total')),
                    'm3_ya' => array_sum(array_column($gList, 'm3_ya')),
                    'm3_total' => array_sum(array_column($gList, 'm3_total')),
                    'total_ya' => array_sum(array_column($gList, 'total_ya')),
                    'total_dinilai' => array_sum(array_column($gList, 'total_dinilai')),
                ];
                $gTotal['capaian'] = $gTotal['total_dinilai'] > 0
                    ? round(($gTotal['total_ya'] / $gTotal['total_dinilai']) * 100, 1)
                    : 0.0;
                $groupTotals[$gKey] = $gTotal;
            }
            $result['pemasangan'] = $groupItems['pemasangan'];
            $result['perawatan'] = $groupItems['perawatan'];
            $result['group_titles'] = $groupTitles;
            $result['group_totals'] = $groupTotals;
        }

        return $result;
    }

    private function buildKomparasiRuangan($resolvedAuditRows, array $cfg, string $startDate, string $endDate): array
    {
        $indicatorCols = array_keys($cfg['indicators']);
        $auditByBangsal = [];

        foreach ($resolvedAuditRows as $row) {
            $kd = $row->resolved_kd_bangsal;
            if (! isset($auditByBangsal[$kd])) {
                $auditByBangsal[$kd] = [
                    'nm_bangsal' => $row->resolved_nm_bangsal,
                    'jml_observasi' => 0,
                    'total_ya' => 0,
                    'total_dinilai' => 0,
                ];
            }
            $auditByBangsal[$kd]['jml_observasi']++;
            foreach ($indicatorCols as $col) {
                if ($row->{$col} === 'Ya') {
                    $auditByBangsal[$kd]['total_ya']++;
                    $auditByBangsal[$kd]['total_dinilai']++;
                } elseif ($row->{$col} === 'Tidak') {
                    $auditByBangsal[$kd]['total_dinilai']++;
                }
            }
        }

        $outcomeCol = $cfg['outcome_col'];
        $denomCol = $cfg['denom_col'];
        $denomExpr = $cfg['denom_mode'] === 'distinct_patients'
            ? 'COUNT(DISTINCT data_HAIs.no_rawat)'
            : "SUM(data_HAIs.{$denomCol})";

        $haisRows = DB::table('data_HAIs')
            ->join('kamar', 'data_HAIs.kd_kamar', '=', 'kamar.kd_kamar')
            ->join('bangsal', 'kamar.kd_bangsal', '=', 'bangsal.kd_bangsal')
            ->whereBetween('data_HAIs.tanggal', [substr($startDate, 0, 10), substr($endDate, 0, 10)])
            ->select(
                'bangsal.kd_bangsal',
                'bangsal.nm_bangsal',
                DB::raw("SUM(data_HAIs.{$outcomeCol}) as kasus_count"),
                DB::raw("{$denomExpr} as denom_count")
            )
            ->groupBy('bangsal.kd_bangsal', 'bangsal.nm_bangsal')
            ->get()
            ->keyBy('kd_bangsal');

        $bangsals = DB::table('bangsal')
            ->where('kd_bangsal', '!=', '-')
            ->orderBy('nm_bangsal')
            ->get(['kd_bangsal', 'nm_bangsal']);

        $allRoomKeys = collect($bangsals)->keyBy('kd_bangsal');
        foreach ($auditByBangsal as $kd => $info) {
            if (! $allRoomKeys->has($kd)) {
                $allRoomKeys->put($kd, (object) ['kd_bangsal' => $kd, 'nm_bangsal' => $info['nm_bangsal']]);
            }
        }

        $rows = [];
        $no = 1;
        $threshold = $cfg['rate_threshold'];
        $multiplier = $cfg['rate_multiplier'];

        foreach ($allRoomKeys as $kd => $room) {
            $audit = $auditByBangsal[$kd] ?? ['jml_observasi' => 0, 'total_ya' => 0, 'total_dinilai' => 0];
            $hais = $haisRows->get($kd);

            $jmlObs = (int) $audit['jml_observasi'];
            $totalYa = (int) $audit['total_ya'];
            $totalDinilai = (int) $audit['total_dinilai'];
            $kepatuhan = $totalDinilai > 0 ? round(($totalYa / $totalDinilai) * 100, 1) : 0.0;

            $kasusCount = (int) ($hais->kasus_count ?? 0);
            $denomCount = (int) ($hais->denom_count ?? 0);
            $incidenceRate = $denomCount > 0 ? round(($kasusCount / $denomCount) * $multiplier, 2) : 0.0;

            if (str_starts_with($kd, 'RAK_') && $jmlObs === 0 && $denomCount === 0) {
                continue;
            }

            [$status, $statusColor] = $this->evaluateRoomStatus($totalDinilai, $kepatuhan, $denomCount, $incidenceRate, $threshold, $cfg['short_label']);

            $rows[] = [
                'no' => $no++,
                'kd_bangsal' => $kd,
                'nm_bangsal' => $room->nm_bangsal,
                'jml_observasi' => $jmlObs,
                'total_ya' => $totalYa,
                'total_dinilai' => $totalDinilai,
                'kepatuhan' => $kepatuhan,
                'kasus_count' => $kasusCount,
                'denom_count' => $denomCount,
                'incidence_rate' => $incidenceRate,
                'status' => $status,
                'status_color' => $statusColor,
            ];
        }

        $sumObs = array_sum(array_column($rows, 'jml_observasi'));
        $sumYa = array_sum(array_column($rows, 'total_ya'));
        $sumDinilai = array_sum(array_column($rows, 'total_dinilai'));
        $sumKepatuhan = $sumDinilai > 0 ? round(($sumYa / $sumDinilai) * 100, 1) : 0.0;

        $sumKasus = array_sum(array_column($rows, 'kasus_count'));
        $sumDenom = array_sum(array_column($rows, 'denom_count'));
        $sumRate = $sumDenom > 0 ? round(($sumKasus / $sumDenom) * $multiplier, 2) : 0.0;

        if ($sumDinilai === 0 && $sumDenom === 0) {
            $totalStatus = 'Belum Ada Data';
            $totalColor = 'gray';
        } elseif ($sumKepatuhan >= 85 && $sumRate < $threshold) {
            $totalStatus = 'Target Nasional Tercapai';
            $totalColor = 'success';
        } else {
            $totalStatus = 'Perlu Evaluasi Lanjutan';
            $totalColor = 'warning';
        }

        return [
            'rows' => $rows,
            'totals' => [
                'jml_observasi' => $sumObs,
                'total_ya' => $sumYa,
                'total_dinilai' => $sumDinilai,
                'kepatuhan' => $sumKepatuhan,
                'kasus_count' => $sumKasus,
                'denom_count' => $sumDenom,
                'incidence_rate' => $sumRate,
                'status' => $totalStatus,
                'status_color' => $totalColor,
            ],
        ];
    }

    private function evaluateRoomStatus(int $totalDinilai, float $kepatuhan, int $denomCount, float $incidenceRate, float $threshold, string $shortLabel): array
    {
        if ($totalDinilai === 0 && $denomCount === 0) {
            return ['Belum Ada Data', 'gray'];
        }
        if ($kepatuhan >= 85 && $incidenceRate < $threshold) {
            return ['Memenuhi Standar (Optimal)', 'success'];
        }
        if ($kepatuhan >= 85 && $incidenceRate >= $threshold) {
            return ["Perlu Validasi Audit (Kepatuhan Tinggi, {$shortLabel} Tinggi)", 'warning'];
        }
        if ($kepatuhan < 85 && $incidenceRate >= $threshold) {
            return ["Prioritas Intervensi PDCA (Kepatuhan Rendah & {$shortLabel} Tinggi)", 'danger'];
        }

        return ['Perlu Peningkatan Kepatuhan Bundle (<85%)', 'warning'];
    }
}
