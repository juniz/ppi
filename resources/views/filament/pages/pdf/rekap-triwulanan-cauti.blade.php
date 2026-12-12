<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Rekapitulasi Triwulanan Audit Bundle & Laju ISK (CAUTI)</title>
    <style>
        @page { margin: 14mm 12mm 16mm 12mm; }
        body {
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
            margin: 0;
            padding: 0;
            color: #1e293b;
            font-size: 9.5px;
            line-height: 1.35;
        }
        .header {
            text-align: center;
            padding-bottom: 8px;
            margin-bottom: 12px;
            border-bottom: 2px solid #1e3a8a;
        }
        .header h1 {
            margin: 0;
            font-size: 16px;
            color: #0f172a;
            text-transform: uppercase;
        }
        .header p {
            margin: 2px 0 6px 0;
            font-size: 9px;
            color: #475569;
        }
        .header h2 {
            margin: 0;
            font-size: 12.5px;
            color: #1e3a8a;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .meta {
            margin-bottom: 10px;
            background: #f8fafc;
            border-left: 3px solid #2563eb;
            padding: 6px 10px;
            font-size: 9px;
        }
        .section-title {
            font-size: 11px;
            font-weight: bold;
            color: #0f172a;
            margin: 12px 0 6px 0;
            border-bottom: 1px solid #cbd5e1;
            padding-bottom: 3px;
            text-transform: uppercase;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 10px;
            font-size: 8.5px;
        }
        th, td {
            border: 1px solid #cbd5e1;
            padding: 4px 5px;
            text-align: center;
        }
        th {
            background-color: #1e3a8a;
            color: #ffffff;
            font-weight: bold;
            font-size: 8px;
        }
        .text-left { text-align: left; }
        .group-row td {
            background-color: #dbeafe;
            color: #1e3a8a;
            font-weight: bold;
            text-align: left;
        }
        .total-row td {
            background-color: #eff6ff;
            font-weight: bold;
            color: #0f172a;
        }
        .badge-ok {
            background-color: #dcfce7;
            color: #166534;
            font-weight: bold;
        }
        .badge-bad {
            background-color: #fee2e2;
            color: #991b1b;
            font-weight: bold;
        }
        .badge-warn {
            background-color: #fef9c3;
            color: #854d0e;
            font-weight: bold;
        }
        .badge-gray {
            background-color: #f1f5f9;
            color: #64748b;
        }
        .page-break { page-break-before: always; }
        .notes {
            font-size: 8px;
            color: #475569;
            margin-top: 6px;
        }
        .signature-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            page-break-inside: avoid;
        }
        .signature-table td {
            border: none;
            padding: 0;
            text-align: center;
            vertical-align: top;
            font-size: 9.5px;
        }
    </style>
</head>
<body>
    @php
        $mNames = $report['meta']['month_names'];
        $elemen = $report['elemenBundle'];
        $komparasi = $report['komparasiRuangan'];
    @endphp

    <div class="header">
        @if($setting && $setting->nama_instansi)
            <h1>{{ strtoupper($setting->nama_instansi) }}</h1>
            <p>
                {{ $setting->alamat_instansi ?? '' }}
                @if($setting->kabupaten) - {{ $setting->kabupaten }} @endif
                @if($setting->propinsi) - {{ $setting->propinsi }} @endif
                @if($setting->kontak) | Telp: {{ $setting->kontak }} @endif
            </p>
        @endif
        <h2>Rekapitulasi Triwulanan Audit Bundle Pencegahan &amp; Maintenance ISK (CAUTI)</h2>
    </div>

    <div class="meta">
        <strong>Periode:</strong> {{ $report['meta']['label'] }} Tahun {{ $report['tahun'] }} &nbsp;|&nbsp;
        <strong>Bangsal Rawat Inap:</strong> {{ $report['nm_bangsal'] }} &nbsp;|&nbsp;
        <strong>Unit Audit:</strong> {{ $report['nm_unit_audit'] ?? 'Semua Unit' }} &nbsp;|&nbsp;
        <strong>Standar Nasional:</strong> Kepatuhan &ge; 85% &bull; Laju ISK &lt; 4,7 &permil;
    </div>

    <div class="section-title">1. Rekapitulasi Elemen Bundle Pencegahan &amp; Maintenance ISK (CAUTI)</div>
    <table>
        <thead>
            <tr>
                <th rowspan="2" style="width: 3%;">No</th>
                <th rowspan="2" style="width: 39%;">Elemen Bundle Pencegahan &amp; Maintenance ISK (Standar SiHAI's)</th>
                <th colspan="2">{{ $mNames[0] }}</th>
                <th colspan="2">{{ $mNames[1] }}</th>
                <th colspan="2">{{ $mNames[2] }}</th>
                <th colspan="2">Total Triwulan</th>
                <th rowspan="2" style="width: 9%;">Capaian (%)</th>
            </tr>
            <tr>
                <th>Ya</th>
                <th>Total Dinilai</th>
                <th>Ya</th>
                <th>Total Dinilai</th>
                <th>Ya</th>
                <th>Total Dinilai</th>
                <th>Total Ya</th>
                <th>Total Dinilai</th>
            </tr>
        </thead>
        <tbody>
            <tr class="group-row"><td colspan="11">I. BUNDLE PEMASANGAN (INSERSI KATETER URIN MENETAP)</td></tr>
            @foreach($elemen['pemasangan'] as $item)
                <tr>
                    <td>{{ $item['no'] }}</td>
                    <td class="text-left">{{ $item['label'] }}</td>
                    <td>{{ number_format($item['m1_ya']) }}</td>
                    <td>{{ number_format($item['m1_total']) }}</td>
                    <td>{{ number_format($item['m2_ya']) }}</td>
                    <td>{{ number_format($item['m2_total']) }}</td>
                    <td>{{ number_format($item['m3_ya']) }}</td>
                    <td>{{ number_format($item['m3_total']) }}</td>
                    <td>{{ number_format($item['total_ya']) }}</td>
                    <td>{{ number_format($item['total_dinilai']) }}</td>
                    <td class="{{ $item['total_dinilai'] === 0 ? 'badge-gray' : ($item['capaian'] >= 85 ? 'badge-ok' : 'badge-bad') }}">
                        {{ $item['total_dinilai'] > 0 ? number_format($item['capaian'], 1) . '%' : '0.0%' }}
                    </td>
                </tr>
            @endforeach

            <tr class="group-row"><td colspan="11">II. BUNDLE PERAWATAN (MAINTENANCE KATETER URIN MENETAP)</td></tr>
            @foreach($elemen['perawatan'] as $item)
                <tr>
                    <td>{{ $item['no'] }}</td>
                    <td class="text-left">{{ $item['label'] }}</td>
                    <td>{{ number_format($item['m1_ya']) }}</td>
                    <td>{{ number_format($item['m1_total']) }}</td>
                    <td>{{ number_format($item['m2_ya']) }}</td>
                    <td>{{ number_format($item['m2_total']) }}</td>
                    <td>{{ number_format($item['m3_ya']) }}</td>
                    <td>{{ number_format($item['m3_total']) }}</td>
                    <td>{{ number_format($item['total_ya']) }}</td>
                    <td>{{ number_format($item['total_dinilai']) }}</td>
                    <td class="{{ $item['total_dinilai'] === 0 ? 'badge-gray' : ($item['capaian'] >= 85 ? 'badge-ok' : 'badge-bad') }}">
                        {{ $item['total_dinilai'] > 0 ? number_format($item['capaian'], 1) . '%' : '0.0%' }}
                    </td>
                </tr>
            @endforeach

            <tr class="total-row">
                <td colspan="2" class="text-left">TOTAL KESELURUHAN ITEM PENILAIAN</td>
                <td>{{ number_format($elemen['totals']['m1_ya']) }}</td>
                <td>{{ number_format($elemen['totals']['m1_total']) }}</td>
                <td>{{ number_format($elemen['totals']['m2_ya']) }}</td>
                <td>{{ number_format($elemen['totals']['m2_total']) }}</td>
                <td>{{ number_format($elemen['totals']['m3_ya']) }}</td>
                <td>{{ number_format($elemen['totals']['m3_total']) }}</td>
                <td>{{ number_format($elemen['totals']['total_ya']) }}</td>
                <td>{{ number_format($elemen['totals']['total_dinilai']) }}</td>
                <td class="{{ $elemen['totals']['total_dinilai'] === 0 ? 'badge-gray' : ($elemen['totals']['capaian'] >= 85 ? 'badge-ok' : 'badge-bad') }}">
                    {{ number_format($elemen['totals']['capaian'], 1) }}%
                </td>
            </tr>
        </tbody>
    </table>

    <div class="page-break"></div>

    <div class="section-title">2. Komparasi Kepatuhan Bundle &amp; Incidence Rate ISK (CAUTI) per Ruangan</div>
    <table>
        <thead>
            <tr>
                <th rowspan="2" style="width: 4%;">No</th>
                <th rowspan="2" style="width: 22%;">Nama Ruangan / Unit Perawatan</th>
                <th colspan="4">Audit Kepatuhan Bundle ISK (Indikator Proses)</th>
                <th colspan="3">Surveilans Kejadian ISK (Indikator Outcome)</th>
                <th rowspan="2" style="width: 24%;">Status Evaluasi &amp; Keterangan</th>
            </tr>
            <tr>
                <th>Jml Observasi</th>
                <th>Total Item 'Ya'</th>
                <th>Total Item Dinilai</th>
                <th>Kepatuhan (%)</th>
                <th>Kasus ISK</th>
                <th>Hari Kateter</th>
                <th>Incidence Rate (&permil;)</th>
            </tr>
        </thead>
        <tbody>
            @foreach($komparasi['rows'] as $row)
                @php
                    $statusClass = match($row['status_color']) {
                        'success' => 'badge-ok',
                        'danger' => 'badge-bad',
                        'warning' => 'badge-warn',
                        default => 'badge-gray',
                    };
                @endphp
                <tr>
                    <td>{{ $row['no'] }}</td>
                    <td class="text-left">{{ $row['nm_bangsal'] }}</td>
                    <td>{{ number_format($row['jml_observasi']) }}</td>
                    <td>{{ number_format($row['total_ya']) }}</td>
                    <td>{{ number_format($row['total_dinilai']) }}</td>
                    <td class="{{ $row['total_dinilai'] === 0 ? 'badge-gray' : ($row['kepatuhan'] >= 85 ? 'badge-ok' : 'badge-bad') }}">
                        {{ number_format($row['kepatuhan'], 1) }}%
                    </td>
                    <td>{{ number_format($row['kasus_isk']) }}</td>
                    <td>{{ number_format($row['hari_kateter']) }}</td>
                    <td class="{{ $row['hari_kateter'] === 0 ? 'badge-gray' : ($row['incidence_rate'] < 4.7 ? 'badge-ok' : 'badge-bad') }}">
                        {{ number_format($row['incidence_rate'], 2) }}
                    </td>
                    <td class="text-left {{ $statusClass }}">{{ $row['status'] }}</td>
                </tr>
            @endforeach
            <tr class="total-row">
                <td colspan="2" class="text-left">TOTAL / RATA-RATA RUMAH SAKIT</td>
                <td>{{ number_format($komparasi['totals']['jml_observasi']) }}</td>
                <td>{{ number_format($komparasi['totals']['total_ya']) }}</td>
                <td>{{ number_format($komparasi['totals']['total_dinilai']) }}</td>
                <td class="{{ $komparasi['totals']['kepatuhan'] >= 85 ? 'badge-ok' : 'badge-bad' }}">
                    {{ number_format($komparasi['totals']['kepatuhan'], 1) }}%
                </td>
                <td>{{ number_format($komparasi['totals']['kasus_isk']) }}</td>
                <td>{{ number_format($komparasi['totals']['hari_kateter']) }}</td>
                <td class="{{ $komparasi['totals']['incidence_rate'] < 4.7 ? 'badge-ok' : 'badge-bad' }}">
                    {{ number_format($komparasi['totals']['incidence_rate'], 2) }}
                </td>
                <td class="text-left">{{ $komparasi['totals']['status'] }}</td>
            </tr>
        </tbody>
    </table>

    <div class="notes">
        <strong>Keterangan Rumus &amp; Ambang Batas Nasional (Kemenkes RI / PMK No. 27 Tahun 2017):</strong><br>
        &bull; Persentase Kepatuhan Bundle = (Total Item 'Ya' / Total Item Dinilai) &times; 100% &rarr; Standar Nasional: &ge; 85%<br>
        &bull; Incidence Rate ISK (&permil;) = (Jumlah Kasus ISK / Jumlah Hari Pemakaian Kateter Urin Menetap) &times; 1.000 &rarr; Standar Nasional: &lt; 4,7 &permil;
    </div>

    <table class="signature-table">
        <tr>
            <td style="width: 45%;">
                <div>Mengetahui,</div>
                <div style="font-weight: bold; margin-top: 2px;">Ketua Komite PPI</div>
                <div style="height: 48px;"></div>
                <div style="font-weight: bold; text-decoration: underline;">drg. Yoanita Dwiaidina, SpKG.</div>
            </td>
            <td style="width: 10%;"></td>
            <td style="width: 45%;">
                <div>{{ $setting->kabupaten ?? 'Madiun' }}, {{ \Carbon\Carbon::now()->translatedFormat('d F Y') }}</div>
                <div style="font-weight: bold; margin-top: 2px;">IPCN</div>
                <div style="height: 48px;"></div>
                <div style="font-weight: bold; text-decoration: underline;">Aine Artalia,S.Kep., Ns., MARS.</div>
            </td>
        </tr>
    </table>
</body>
</html>
