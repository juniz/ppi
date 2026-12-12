<?php

namespace App\Services;

use App\Models\AuditBundleIsk;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class RekapTriwulananCautiService
{
    public const PEMASANGAN_INDICATORS = [
        'pemasangan_1_indikasi' => ['no' => 1, 'label' => 'Indikasi pemasangan kateter urin menetap sesuai kebutuhan'],
        'pemasangan_2_hand_hygiene' => ['no' => 2, 'label' => 'Hand hygiene dilakukan sebelum dan sesudah tindakan'],
        'pemasangan_3_teknik_aseptik' => ['no' => 3, 'label' => 'Menggunakan teknik aseptik'],
        'pemasangan_4_alat_steril' => ['no' => 4, 'label' => 'Menggunakan alat steril, pelumas steril, dan area kerja bersih'],
    ];

    public const PERAWATAN_INDICATORS = [
        'perawatan_1_hand_hygiene' => ['no' => 1, 'label' => 'Hand hygiene sebelum dan sesudah memanipulasi kateter/perangkat'],
        'perawatan_2_genitalia_dibersihkan' => ['no' => 2, 'label' => 'Daerah genitalia dibersihkan'],
        'perawatan_3_fiksasi_kateter' => ['no' => 3, 'label' => 'Kateter diberikan fiksasi dengan baik'],
        'perawatan_4_tidak_diganti_rutin' => ['no' => 4, 'label' => 'Tidak dilakukan penggantian kateter secara rutin kecuali terjadi infeksi'],
        'perawatan_5_aliran_steril_tertutup' => ['no' => 5, 'label' => 'Sistem aliran urin dipertahankan steril dan tertutup'],
        'perawatan_6_hubungan_kateter_tertutup' => ['no' => 6, 'label' => 'Hubungan kateter dengan pipa drainase tidak dibuka kecuali atas indikasi'],
        'perawatan_7_urine_bag_tidak_di_lantai' => ['no' => 7, 'label' => 'Urine bag tidak diletakkan di lantai'],
        'perawatan_8_selang_tidak_terlipat' => ['no' => 8, 'label' => 'Selang tidak terlipat/tertekuk'],
        'perawatan_10_segera_dilepas' => ['no' => 9, 'label' => 'Kateter segera dilepas jika sudah tidak dibutuhkan'],
    ];

    public function getAvailableYears(): array
    {
        $auditYears = AuditBundleIsk::query()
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

    public function getReportData(int $tahun, int $triwulan, ?string $kdBangsal = null, ?string $idRuang = null): array
    {
        $meta = $this->getQuarterMeta($triwulan);
        $months = $meta['months'];
        $startDate = Carbon::create($tahun, $months[0], 1)->startOfMonth()->format('Y-m-d 00:00:00');
        $endDate = Carbon::create($tahun, $months[2], 1)->endOfMonth()->format('Y-m-d 23:59:59');

        $auditQuery = DB::table('audit_bundle_isk as a')
            ->leftJoin('ruang_audit_kepatuhan as rak', 'a.id_ruang', '=', 'rak.id_ruang')
            ->whereBetween('a.tanggal', [$startDate, $endDate]);

        if ($idRuang) {
            $auditQuery->where('a.id_ruang', $idRuang);
        }

        $auditRows = $auditQuery
            ->select('a.*', 'rak.nama_ruang as fallback_ruang')
            ->get();

        $noRawats = $auditRows->pluck('no_rawat')->filter()->unique()->values()->all();
        $kamarMap = $this->buildKamarInapMap($noRawats);

        $allIndicators = array_merge(
            array_keys(self::PEMASANGAN_INDICATORS),
            array_keys(self::PERAWATAN_INDICATORS)
        );

        // Attach resolved bangsal to each audit row
        $resolvedAuditRows = $auditRows->map(function ($row) use ($kamarMap) {
            $resolved = $this->resolveBangsal($row, $kamarMap);
            $row->resolved_kd_bangsal = $resolved['kd_bangsal'];
            $row->resolved_nm_bangsal = $resolved['nm_bangsal'];
            $row->audit_month = (int) Carbon::parse($row->tanggal)->month;

            return $row;
        });

        // Sheet 1: Elemen Bundle (optionally filtered by kd_bangsal)
        $filteredForElemen = $kdBangsal
            ? $resolvedAuditRows->filter(fn ($r) => $r->resolved_kd_bangsal === $kdBangsal)
            : $resolvedAuditRows;

        $elemenBundle = $this->buildElemenBundle($filteredForElemen, $months);

        // Sheet 2: Komparasi Ruangan (always shows all rooms for the quarter)
        $komparasiRuangan = $this->buildKomparasiRuangan($resolvedAuditRows, $allIndicators, $startDate, $endDate);

        $totalObs = $komparasiRuangan['totals']['jml_observasi'];
        $kepatuhanPct = $komparasiRuangan['totals']['kepatuhan'];
        $kasusIsk = $komparasiRuangan['totals']['kasus_isk'];
        $hariKateter = $komparasiRuangan['totals']['hari_kateter'];
        $incidenceRate = $komparasiRuangan['totals']['incidence_rate'];

        return [
            'tahun' => $tahun,
            'triwulan' => $triwulan,
            'meta' => $meta,
            'kd_bangsal' => $kdBangsal,
            'nm_bangsal' => $kdBangsal ? (DB::table('bangsal')->where('kd_bangsal', $kdBangsal)->value('nm_bangsal') ?? $kdBangsal) : 'Semua Bangsal',
            'id_ruang' => $idRuang,
            'nm_unit_audit' => $idRuang ? (DB::table('ruang_audit_kepatuhan')->where('id_ruang', $idRuang)->value('nama_ruang') ?? $idRuang) : 'Semua Unit',
            'elemenBundle' => $elemenBundle,
            'komparasiRuangan' => $komparasiRuangan,
            'summary' => [
                'kepatuhan_triwulan' => $kepatuhanPct,
                'incidence_rate' => $incidenceRate,
                'total_observasi' => $totalObs,
                'kasus_isk' => $kasusIsk,
                'hari_kateter' => $hariKateter,
                'status_nasional' => $komparasiRuangan['totals']['status'],
                'status_color' => $komparasiRuangan['totals']['status_color'],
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
        $fallbackName = $auditRow->fallback_ruang ?: 'Ruang Lainnya';

        return [
            'kd_bangsal' => $fallbackKey,
            'nm_bangsal' => $fallbackName,
        ];
    }

    private function buildElemenBundle($rows, array $months): array
    {
        $computeGroup = function (array $indicators) use ($rows, $months): array {
            $result = [];
            foreach ($indicators as $col => $meta) {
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

                $result[] = [
                    'no' => $meta['no'],
                    'column' => $col,
                    'label' => $meta['label'],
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
            }

            return $result;
        };

        $pemasangan = $computeGroup(self::PEMASANGAN_INDICATORS);
        $perawatan = $computeGroup(self::PERAWATAN_INDICATORS);
        $all = array_merge($pemasangan, $perawatan);

        $totals = [
            'm1_ya' => array_sum(array_column($all, 'm1_ya')),
            'm1_total' => array_sum(array_column($all, 'm1_total')),
            'm2_ya' => array_sum(array_column($all, 'm2_ya')),
            'm2_total' => array_sum(array_column($all, 'm2_total')),
            'm3_ya' => array_sum(array_column($all, 'm3_ya')),
            'm3_total' => array_sum(array_column($all, 'm3_total')),
            'total_ya' => array_sum(array_column($all, 'total_ya')),
            'total_dinilai' => array_sum(array_column($all, 'total_dinilai')),
        ];
        $totals['capaian'] = $totals['total_dinilai'] > 0
            ? round(($totals['total_ya'] / $totals['total_dinilai']) * 100, 1)
            : 0.0;

        return [
            'pemasangan' => $pemasangan,
            'perawatan' => $perawatan,
            'totals' => $totals,
        ];
    }

    private function buildKomparasiRuangan($resolvedAuditRows, array $allIndicators, string $startDate, string $endDate): array
    {
        // Aggregate audit bundle per resolved bangsal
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
            foreach ($allIndicators as $col) {
                if ($row->{$col} === 'Ya') {
                    $auditByBangsal[$kd]['total_ya']++;
                    $auditByBangsal[$kd]['total_dinilai']++;
                } elseif ($row->{$col} === 'Tidak') {
                    $auditByBangsal[$kd]['total_dinilai']++;
                }
            }
        }

        // Aggregate data_HAIs (Outcome) per bangsal
        $haisRows = DB::table('data_HAIs')
            ->join('kamar', 'data_HAIs.kd_kamar', '=', 'kamar.kd_kamar')
            ->join('bangsal', 'kamar.kd_bangsal', '=', 'bangsal.kd_bangsal')
            ->whereBetween('data_HAIs.tanggal', [substr($startDate, 0, 10), substr($endDate, 0, 10)])
            ->select(
                'bangsal.kd_bangsal',
                'bangsal.nm_bangsal',
                DB::raw('SUM(data_HAIs.ISK) as kasus_isk'),
                DB::raw('SUM(data_HAIs.UC) as hari_kateter')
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
        foreach ($allRoomKeys as $kd => $room) {
            $audit = $auditByBangsal[$kd] ?? ['jml_observasi' => 0, 'total_ya' => 0, 'total_dinilai' => 0];
            $hais = $haisRows->get($kd);

            $jmlObs = (int) $audit['jml_observasi'];
            $totalYa = (int) $audit['total_ya'];
            $totalDinilai = (int) $audit['total_dinilai'];
            $kepatuhan = $totalDinilai > 0 ? round(($totalYa / $totalDinilai) * 100, 1) : 0.0;

            $kasusIsk = (int) ($hais->kasus_isk ?? 0);
            $hariKateter = (int) ($hais->hari_kateter ?? 0);
            $incidenceRate = $hariKateter > 0 ? round(($kasusIsk / $hariKateter) * 1000, 2) : 0.0;

            // Skip rooms with completely zero activity in both audit & HAIs if they are fallback RAK_ rooms
            if (str_starts_with($kd, 'RAK_') && $jmlObs === 0 && $hariKateter === 0) {
                continue;
            }

            [$status, $statusColor] = $this->evaluateRoomStatus($totalDinilai, $kepatuhan, $hariKateter, $incidenceRate);

            $rows[] = [
                'no' => $no++,
                'kd_bangsal' => $kd,
                'nm_bangsal' => $room->nm_bangsal,
                'jml_observasi' => $jmlObs,
                'total_ya' => $totalYa,
                'total_dinilai' => $totalDinilai,
                'kepatuhan' => $kepatuhan,
                'kasus_isk' => $kasusIsk,
                'hari_kateter' => $hariKateter,
                'incidence_rate' => $incidenceRate,
                'status' => $status,
                'status_color' => $statusColor,
            ];
        }

        $sumObs = array_sum(array_column($rows, 'jml_observasi'));
        $sumYa = array_sum(array_column($rows, 'total_ya'));
        $sumDinilai = array_sum(array_column($rows, 'total_dinilai'));
        $sumKepatuhan = $sumDinilai > 0 ? round(($sumYa / $sumDinilai) * 100, 1) : 0.0;

        $sumIsk = array_sum(array_column($rows, 'kasus_isk'));
        $sumHari = array_sum(array_column($rows, 'hari_kateter'));
        $sumRate = $sumHari > 0 ? round(($sumIsk / $sumHari) * 1000, 2) : 0.0;

        if ($sumDinilai === 0 && $sumHari === 0) {
            $totalStatus = 'Belum Ada Data';
            $totalColor = 'gray';
        } elseif ($sumKepatuhan >= 85 && $sumRate < 4.7) {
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
                'kasus_isk' => $sumIsk,
                'hari_kateter' => $sumHari,
                'incidence_rate' => $sumRate,
                'status' => $totalStatus,
                'status_color' => $totalColor,
            ],
        ];
    }

    private function evaluateRoomStatus(int $totalDinilai, float $kepatuhan, int $hariKateter, float $incidenceRate): array
    {
        if ($totalDinilai === 0 && $hariKateter === 0) {
            return ['Belum Ada Data', 'gray'];
        }
        if ($kepatuhan >= 85 && $incidenceRate < 4.7) {
            return ['Memenuhi Standar (Optimal)', 'success'];
        }
        if ($kepatuhan >= 85 && $incidenceRate >= 4.7) {
            return ['Perlu Validasi Audit (Kepatuhan Tinggi, ISK Tinggi)', 'warning'];
        }
        if ($kepatuhan < 85 && $incidenceRate >= 4.7) {
            return ['Prioritas Intervensi PDCA (Kepatuhan Rendah & ISK Tinggi)', 'danger'];
        }

        return ['Perlu Peningkatan Kepatuhan Bundle (<85%)', 'warning'];
    }
}
