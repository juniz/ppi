<x-filament-panels::page>
    @php
        $report = $this->getReportData();
        $cfg = $report['config'];
        $meta = $report['meta'];
        $mNames = $meta['month_names'];
        $elemen = $report['elemenBundle'];
        $komparasi = $report['komparasiRuangan'];
        $summary = $report['summary'];
        $threshold = $cfg['rate_threshold'];
    @endphp

    <style>
        .cauti-kpi-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 1rem;
        }
        @media (max-width: 1024px) {
            .cauti-kpi-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        }
        @media (max-width: 640px) {
            .cauti-kpi-grid { grid-template-columns: 1fr; }
        }
        .cauti-kpi-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 0.75rem;
            padding: 1rem 1.15rem;
            box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04);
            display: flex;
            flex-direction: column;
            gap: 0.35rem;
        }
        .dark .cauti-kpi-card {
            background: #18181b;
            border-color: rgba(255, 255, 255, 0.1);
        }
        .cauti-kpi-label {
            font-size: 0.75rem;
            font-weight: 600;
            color: #64748b;
            text-transform: uppercase;
            letter-spacing: 0.03em;
        }
        .dark .cauti-kpi-label { color: #a1a1aa; }
        .cauti-kpi-value-row {
            display: flex;
            align-items: baseline;
            justify-content: space-between;
            gap: 0.5rem;
            flex-wrap: wrap;
        }
        .cauti-kpi-value {
            font-size: 1.6rem;
            font-weight: 800;
            line-height: 1.15;
            color: #0f172a;
        }
        .dark .cauti-kpi-value { color: #f8fafc; }
        .cauti-kpi-value.is-good { color: #059669; }
        .dark .cauti-kpi-value.is-good { color: #34d399; }
        .cauti-kpi-value.is-bad { color: #dc2626; }
        .dark .cauti-kpi-value.is-bad { color: #f87171; }
        .cauti-kpi-sub {
            font-size: 0.72rem;
            color: #64748b;
            font-weight: 500;
        }
        .dark .cauti-kpi-sub { color: #a1a1aa; }

        .cauti-filter-grid {
            display: grid;
            grid-template-columns: repeat(12, minmax(0, 1fr));
            gap: 1rem;
            align-items: end;
        }
        @media (max-width: 1024px) {
            .cauti-filter-grid { grid-template-columns: 1fr; }
        }
        .cauti-filter-col-2 { grid-column: span 2 / span 2; }
        .cauti-filter-col-3 { grid-column: span 3 / span 3; }
        .cauti-filter-col-4 { grid-column: span 4 / span 4; }
        @media (max-width: 1024px) {
            .cauti-filter-col-2, .cauti-filter-col-3, .cauti-filter-col-4 { grid-column: span 1 / span 1; }
        }

        .cauti-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 0.75rem;
            overflow: hidden;
            box-shadow: 0 1px 3px rgba(15, 23, 42, 0.05);
        }
        .dark .cauti-card {
            background: #18181b;
            border-color: rgba(255, 255, 255, 0.1);
        }
        .cauti-card-header {
            padding: 0.9rem 1.25rem;
            border-bottom: 1px solid #e2e8f0;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 0.5rem;
            background: #f8fafc;
        }
        .dark .cauti-card-header {
            background: #27272a;
            border-bottom-color: rgba(255, 255, 255, 0.08);
        }
        .cauti-card-title {
            font-size: 0.95rem;
            font-weight: 700;
            color: #0f172a;
            margin: 0;
        }
        .dark .cauti-card-title { color: #f8fafc; }
        .cauti-card-subtitle {
            font-size: 0.75rem;
            color: #64748b;
            margin: 0.15rem 0 0 0;
        }
        .dark .cauti-card-subtitle { color: #a1a1aa; }

        .cauti-table-wrap { overflow-x: auto; }
        .cauti-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 0.8125rem;
            color: #1e293b;
        }
        .dark .cauti-table { color: #e4e4e7; }
        .cauti-table thead th {
            background: #1e3a8a;
            color: #ffffff;
            font-weight: 700;
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 0.025em;
            border: 1px solid #1d4ed8;
            padding: 0.55rem 0.6rem;
            text-align: center;
            vertical-align: middle;
        }
        .cauti-table thead th.text-left { text-align: left; }
        .cauti-table tbody td {
            border-bottom: 1px solid #e2e8f0;
            border-right: 1px solid #f1f5f9;
            padding: 0.55rem 0.6rem;
            vertical-align: middle;
        }
        .dark .cauti-table tbody td {
            border-bottom-color: rgba(255, 255, 255, 0.08);
            border-right-color: rgba(255, 255, 255, 0.04);
        }
        .cauti-table tbody tr:hover td {
            background: #f8fafc;
        }
        .dark .cauti-table tbody tr:hover td {
            background: rgba(255, 255, 255, 0.03);
        }
        .cauti-group-row td {
            background: #eff6ff !important;
            color: #1e3a8a !important;
            font-weight: 700;
            font-size: 0.78rem;
            letter-spacing: 0.02em;
            padding: 0.5rem 0.75rem !important;
        }
        .dark .cauti-group-row td {
            background: rgba(30, 58, 138, 0.35) !important;
            color: #93c5fd !important;
        }
        .cauti-total-row td {
            background: #f1f5f9 !important;
            color: #0f172a !important;
            font-weight: 700;
            border-top: 2px solid #94a3b8;
            padding: 0.65rem 0.6rem !important;
        }
        .dark .cauti-total-row td {
            background: #27272a !important;
            color: #ffffff !important;
            border-top-color: #52525b;
        }

        .cauti-pill {
            display: inline-flex;
            align-items: center;
            padding: 0.18rem 0.6rem;
            border-radius: 9999px;
            font-size: 0.72rem;
            font-weight: 700;
            line-height: 1.25;
            white-space: nowrap;
        }
        .cauti-pill-ok { background: #dcfce7; color: #166534; }
        .dark .cauti-pill-ok { background: rgba(22, 101, 52, 0.4); color: #86efac; }
        .cauti-pill-bad { background: #fee2e2; color: #991b1b; }
        .dark .cauti-pill-bad { background: rgba(153, 27, 27, 0.4); color: #fca5a5; }
        .cauti-pill-warn { background: #fef3c7; color: #92400e; }
        .dark .cauti-pill-warn { background: rgba(146, 64, 14, 0.4); color: #fcd34d; }
        .cauti-pill-gray { background: #f1f5f9; color: #475569; }
        .dark .cauti-pill-gray { background: #27272a; color: #a1a1aa; }

        .cauti-footer-note {
            padding: 0.75rem 1.25rem;
            background: #f8fafc;
            border-top: 1px solid #e2e8f0;
            font-size: 0.75rem;
            color: #475569;
            line-height: 1.5;
        }
        .dark .cauti-footer-note {
            background: #1f1f23;
            border-top-color: rgba(255, 255, 255, 0.08);
            color: #a1a1aa;
        }
    </style>

    <div class="space-y-6">
        @if(method_exists($this, 'getBundleTypes'))
            <x-filament::tabs label="Pilih Jenis Bundle">
                @foreach($this->getBundleTypes() as $bKey => $bLabel)
                    <x-filament::tabs.item
                        :active="$type === $bKey"
                        wire:click="$set('type', '{{ $bKey }}')"
                        icon="heroicon-m-clipboard-document-list"
                    >
                        {{ $bLabel }}
                    </x-filament::tabs.item>
                @endforeach
            </x-filament::tabs>
        @endif

        {{-- Professional Filter & Export Toolbar --}}
        <x-filament::section>
            <div style="display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:0.75rem;margin-bottom:0.85rem;padding-bottom:0.75rem;border-bottom:1px solid #e2e8f0;">
                <div style="display:flex;align-items:center;gap:0.5rem;">
                    <x-heroicon-m-funnel class="h-4 w-4 text-primary-600 dark:text-primary-400" />
                    <span class="text-sm font-bold text-gray-900 dark:text-white">Filter Laporan {{ $cfg['code'] }}</span>
                    @if(!empty($kdBangsal) || !empty($idRuang))
                        <span class="cauti-pill cauti-pill-warn">Filter Aktif</span>
                    @endif
                </div>
                <div style="display:flex;flex-wrap:wrap;align-items:center;gap:0.5rem;">
                    @if((!empty($kdBangsal) || !empty($idRuang)) && method_exists($this, 'resetFilters'))
                        <x-filament::button
                            wire:click="resetFilters"
                            color="gray"
                            icon="heroicon-m-arrow-path"
                            size="sm"
                            outlined
                        >
                            Reset Filter
                        </x-filament::button>
                    @endif

                    <x-filament::button
                        tag="a"
                        href="{{ $this->getExcelUrl() }}"
                        target="_blank"
                        color="success"
                        icon="heroicon-m-table-cells"
                        size="sm"
                    >
                        Export Excel (.xlsx)
                    </x-filament::button>

                    <x-filament::button
                        tag="a"
                        href="{{ $this->getPdfUrl() }}"
                        target="_blank"
                        color="danger"
                        icon="heroicon-m-document-arrow-down"
                        size="sm"
                    >
                        Export PDF
                    </x-filament::button>
                </div>
            </div>

            <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(190px,1fr));gap:0.85rem;align-items:end;">
                <div>
                    <label class="mb-1.5 block text-xs font-semibold text-gray-700 dark:text-gray-300">Tahun</label>
                    <x-filament::input.wrapper>
                        <x-filament::input.select wire:model.live="tahun">
                            @foreach($this->getTahunOptions() as $yr => $label)
                                <option value="{{ $yr }}">{{ $label }}</option>
                            @endforeach
                        </x-filament::input.select>
                    </x-filament::input.wrapper>
                </div>

                <div>
                    <label class="mb-1.5 block text-xs font-semibold text-gray-700 dark:text-gray-300">Triwulan</label>
                    <x-filament::input.wrapper>
                        <x-filament::input.select wire:model.live="triwulan">
                            @foreach($this->getTriwulanOptions() as $tw => $label)
                                <option value="{{ $tw }}">{{ $label }}</option>
                            @endforeach
                        </x-filament::input.select>
                    </x-filament::input.wrapper>
                </div>

                <div>
                    <label class="mb-1.5 block text-xs font-semibold text-gray-700 dark:text-gray-300">Bangsal Rawat Inap</label>
                    <x-filament::input.wrapper>
                        <x-filament::input.select wire:model.live="kdBangsal">
                            <option value="">Semua Bangsal</option>
                            @foreach($this->getBangsalOptions() as $kd => $nm)
                                <option value="{{ $kd }}">{{ $nm }}</option>
                            @endforeach
                        </x-filament::input.select>
                    </x-filament::input.wrapper>
                </div>

                @if(!empty($cfg['has_id_ruang']) && method_exists($this, 'getUnitAuditOptions'))
                    <div>
                        <label class="mb-1.5 block text-xs font-semibold text-gray-700 dark:text-gray-300">Unit Audit / Pemasangan</label>
                        <x-filament::input.wrapper>
                            <x-filament::input.select wire:model.live="idRuang">
                                <option value="">Semua Unit (IGD/OK/VK/Ralan)</option>
                                @foreach($this->getUnitAuditOptions() as $idR => $nmR)
                                    <option value="{{ $idR }}">{{ $nmR }}</option>
                                @endforeach
                            </x-filament::input.select>
                        </x-filament::input.wrapper>
                    </div>
                @endif
            </div>

            <div style="display:flex;flex-wrap:wrap;gap:0.45rem;margin-top:0.75rem;font-size:0.72rem;color:#64748b;">
                <span class="cauti-pill cauti-pill-gray">Periode: {{ $meta['label'] }} {{ $tahun }}</span>
                <span class="cauti-pill {{ !empty($kdBangsal) ? 'cauti-pill-ok' : 'cauti-pill-gray' }}">Bangsal: {{ $report['nm_bangsal'] }}</span>
                @if(!empty($cfg['has_id_ruang']))
                    <span class="cauti-pill {{ !empty($idRuang) ? 'cauti-pill-ok' : 'cauti-pill-gray' }}">Unit Audit: {{ $report['nm_unit_audit'] ?? 'Semua Unit' }}</span>
                @endif
            </div>
        </x-filament::section>

        {{-- Executive KPI Summary Cards --}}
        <div class="cauti-kpi-grid">
            <div class="cauti-kpi-card">
                <span class="cauti-kpi-label">Kepatuhan Bundle {{ $cfg['code'] }}</span>
                <div class="cauti-kpi-value-row">
                    <span class="cauti-kpi-value {{ $summary['kepatuhan_triwulan'] >= 85 ? 'is-good' : 'is-bad' }}">
                        {{ number_format($summary['kepatuhan_triwulan'], 1) }}%
                    </span>
                    <span class="cauti-pill {{ $summary['kepatuhan_triwulan'] >= 85 ? 'cauti-pill-ok' : 'cauti-pill-bad' }}">
                        Target &ge; 85%
                    </span>
                </div>
                <span class="cauti-kpi-sub">{{ $meta['label'] }} Tahun {{ $tahun }}</span>
            </div>

            <div class="cauti-kpi-card">
                <span class="cauti-kpi-label">Incidence Rate {{ $cfg['outcome_label'] }}</span>
                <div class="cauti-kpi-value-row">
                    <span class="cauti-kpi-value {{ $summary['incidence_rate'] < $threshold ? 'is-good' : 'is-bad' }}">
                        {{ number_format($summary['incidence_rate'], 2) }} {{ $cfg['rate_unit'] }}
                    </span>
                    <span class="cauti-pill {{ $summary['incidence_rate'] < $threshold ? 'cauti-pill-ok' : 'cauti-pill-bad' }}">
                        Target {{ $cfg['rate_threshold_label'] }}
                    </span>
                </div>
                <span class="cauti-kpi-sub">Per {{ number_format($cfg['rate_multiplier'], 0, ',', '.') }} {{ strtolower($cfg['denom_label']) }}</span>
            </div>

            <div class="cauti-kpi-card">
                <span class="cauti-kpi-label">Total Observasi Bundle</span>
                <div class="cauti-kpi-value-row">
                    <span class="cauti-kpi-value">{{ number_format($summary['total_observasi']) }}</span>
                    <span class="cauti-pill cauti-pill-gray">Sesi Audit</span>
                </div>
                <span class="cauti-kpi-sub">Seluruh ruangan perawatan</span>
            </div>

            <div class="cauti-kpi-card">
                <span class="cauti-kpi-label">Kasus {{ $cfg['outcome_label'] }} / {{ $cfg['denom_label'] }}</span>
                <div class="cauti-kpi-value-row">
                    <span class="cauti-kpi-value">{{ number_format($summary['kasus_count']) }}</span>
                    <span class="cauti-pill {{ $summary['status_color'] === 'success' ? 'cauti-pill-ok' : ($summary['status_color'] === 'warning' ? 'cauti-pill-warn' : 'cauti-pill-gray') }}">
                        {{ $summary['status_nasional'] }}
                    </span>
                </div>
                <span class="cauti-kpi-sub">Dari {{ number_format($summary['denom_count']) }} {{ strtolower($cfg['denom_label']) }}</span>
            </div>
        </div>

        {{-- Native Filament Tabs --}}
        <x-filament::tabs label="Laporan Triwulanan {{ $cfg['code'] }}">
            <x-filament::tabs.item
                :active="$activeTab === 'elemen'"
                wire:click="$set('activeTab', 'elemen')"
                icon="heroicon-m-clipboard-document-check"
            >
                1. Rekap Elemen Bundle {{ $cfg['code'] }} ({{ count($cfg['indicators']) }} Item)
            </x-filament::tabs.item>

            <x-filament::tabs.item
                :active="$activeTab === 'komparasi'"
                wire:click="$set('activeTab', 'komparasi')"
                icon="heroicon-m-building-office-2"
            >
                2. Komparasi Kepatuhan &amp; Laju {{ $cfg['outcome_label'] }} per Ruangan
            </x-filament::tabs.item>
        </x-filament::tabs>

        {{-- TAB 1: ELEMEN BUNDLE --}}
        @if($activeTab === 'elemen')
            <div class="cauti-card">
                <div class="cauti-card-header">
                    <div>
                        <h3 class="cauti-card-title">
                            Rekapitulasi Elemen Bundle Pencegahan {{ $cfg['code'] }}
                        </h3>
                        <p class="cauti-card-subtitle">
                            Periode: <strong>{{ $meta['label'] }} {{ $tahun }}</strong> &bull;
                            Ruangan: <strong>{{ $report['nm_bangsal'] }}</strong>
                        </p>
                    </div>
                    <span class="cauti-pill {{ $elemen['totals']['capaian'] >= 85 ? 'cauti-pill-ok' : 'cauti-pill-bad' }}">
                        Capaian Total: {{ number_format($elemen['totals']['capaian'], 1) }}%
                    </span>
                </div>

                <div class="cauti-table-wrap">
                    <table class="cauti-table">
                        <thead>
                            <tr>
                                <th rowspan="2" style="width: 44px;">No</th>
                                <th rowspan="2" class="text-left" style="min-width: 260px;">Elemen Bundle Pencegahan {{ $cfg['code'] }}</th>
                                <th colspan="2">{{ $mNames[0] }}</th>
                                <th colspan="2">{{ $mNames[1] }}</th>
                                <th colspan="2">{{ $mNames[2] }}</th>
                                <th colspan="2">Total Triwulan</th>
                                <th rowspan="2" style="width: 110px;">Capaian (%)</th>
                            </tr>
                            <tr>
                                <th>Ya</th>
                                <th>Dinilai</th>
                                <th>Ya</th>
                                <th>Dinilai</th>
                                <th>Ya</th>
                                <th>Dinilai</th>
                                <th>Total Ya</th>
                                <th>Dinilai</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if(isset($elemen['pemasangan']))
                                <tr class="cauti-group-row">
                                    <td colspan="11">{{ $elemen['group_titles']['pemasangan'] ?? 'I. BUNDLE PEMASANGAN (INSERSI KATETER URIN MENETAP)' }}</td>
                                </tr>
                                @foreach($elemen['pemasangan'] as $item)
                                    <tr>
                                        <td style="text-align: center; font-weight: 600;">{{ $item['no'] }}</td>
                                        <td>{{ $item['label'] }}</td>
                                        <td style="text-align: center;">{{ number_format($item['m1_ya']) }}</td>
                                        <td style="text-align: center; opacity: 0.75;">{{ number_format($item['m1_total']) }}</td>
                                        <td style="text-align: center;">{{ number_format($item['m2_ya']) }}</td>
                                        <td style="text-align: center; opacity: 0.75;">{{ number_format($item['m2_total']) }}</td>
                                        <td style="text-align: center;">{{ number_format($item['m3_ya']) }}</td>
                                        <td style="text-align: center; opacity: 0.75;">{{ number_format($item['m3_total']) }}</td>
                                        <td style="text-align: center; font-weight: 700;">{{ number_format($item['total_ya']) }}</td>
                                        <td style="text-align: center; font-weight: 600;">{{ number_format($item['total_dinilai']) }}</td>
                                        <td style="text-align: center;">
                                            @if($item['total_dinilai'] === 0)
                                                <span class="cauti-pill cauti-pill-gray">0.0%</span>
                                            @elseif($item['capaian'] >= 85)
                                                <span class="cauti-pill cauti-pill-ok">{{ number_format($item['capaian'], 1) }}%</span>
                                            @else
                                                <span class="cauti-pill cauti-pill-bad">{{ number_format($item['capaian'], 1) }}%</span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                                @if(isset($elemen['group_totals']['pemasangan']))
                                    @php $gt = $elemen['group_totals']['pemasangan']; @endphp
                                    <tr class="cauti-total-row">
                                        <td colspan="2">SUBTOTAL BUNDLE PEMASANGAN</td>
                                        <td style="text-align: center;">{{ number_format($gt['m1_ya']) }}</td>
                                        <td style="text-align: center;">{{ number_format($gt['m1_total']) }}</td>
                                        <td style="text-align: center;">{{ number_format($gt['m2_ya']) }}</td>
                                        <td style="text-align: center;">{{ number_format($gt['m2_total']) }}</td>
                                        <td style="text-align: center;">{{ number_format($gt['m3_ya']) }}</td>
                                        <td style="text-align: center;">{{ number_format($gt['m3_total']) }}</td>
                                        <td style="text-align: center;">{{ number_format($gt['total_ya']) }}</td>
                                        <td style="text-align: center;">{{ number_format($gt['total_dinilai']) }}</td>
                                        <td style="text-align: center;">
                                            @if($gt['total_dinilai'] === 0)
                                                <span class="cauti-pill cauti-pill-gray">0.0%</span>
                                            @elseif($gt['capaian'] >= 85)
                                                <span class="cauti-pill cauti-pill-ok">{{ number_format($gt['capaian'], 1) }}%</span>
                                            @else
                                                <span class="cauti-pill cauti-pill-bad">{{ number_format($gt['capaian'], 1) }}%</span>
                                            @endif
                                        </td>
                                    </tr>
                                @endif

                                <tr class="cauti-group-row">
                                    <td colspan="11">{{ $elemen['group_titles']['perawatan'] ?? 'II. BUNDLE PERAWATAN (MAINTENANCE KATETER URIN MENETAP)' }}</td>
                                </tr>
                                @foreach($elemen['perawatan'] as $item)
                                    <tr>
                                        <td style="text-align: center; font-weight: 600;">{{ $item['no'] }}</td>
                                        <td>{{ $item['label'] }}</td>
                                        <td style="text-align: center;">{{ number_format($item['m1_ya']) }}</td>
                                        <td style="text-align: center; opacity: 0.75;">{{ number_format($item['m1_total']) }}</td>
                                        <td style="text-align: center;">{{ number_format($item['m2_ya']) }}</td>
                                        <td style="text-align: center; opacity: 0.75;">{{ number_format($item['m2_total']) }}</td>
                                        <td style="text-align: center;">{{ number_format($item['m3_ya']) }}</td>
                                        <td style="text-align: center; opacity: 0.75;">{{ number_format($item['m3_total']) }}</td>
                                        <td style="text-align: center; font-weight: 700;">{{ number_format($item['total_ya']) }}</td>
                                        <td style="text-align: center; font-weight: 600;">{{ number_format($item['total_dinilai']) }}</td>
                                        <td style="text-align: center;">
                                            @if($item['total_dinilai'] === 0)
                                                <span class="cauti-pill cauti-pill-gray">0.0%</span>
                                            @elseif($item['capaian'] >= 85)
                                                <span class="cauti-pill cauti-pill-ok">{{ number_format($item['capaian'], 1) }}%</span>
                                            @else
                                                <span class="cauti-pill cauti-pill-bad">{{ number_format($item['capaian'], 1) }}%</span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                                @if(isset($elemen['group_totals']['perawatan']))
                                    @php $gt = $elemen['group_totals']['perawatan']; @endphp
                                    <tr class="cauti-total-row">
                                        <td colspan="2">SUBTOTAL BUNDLE PERAWATAN</td>
                                        <td style="text-align: center;">{{ number_format($gt['m1_ya']) }}</td>
                                        <td style="text-align: center;">{{ number_format($gt['m1_total']) }}</td>
                                        <td style="text-align: center;">{{ number_format($gt['m2_ya']) }}</td>
                                        <td style="text-align: center;">{{ number_format($gt['m2_total']) }}</td>
                                        <td style="text-align: center;">{{ number_format($gt['m3_ya']) }}</td>
                                        <td style="text-align: center;">{{ number_format($gt['m3_total']) }}</td>
                                        <td style="text-align: center;">{{ number_format($gt['total_ya']) }}</td>
                                        <td style="text-align: center;">{{ number_format($gt['total_dinilai']) }}</td>
                                        <td style="text-align: center;">
                                            @if($gt['total_dinilai'] === 0)
                                                <span class="cauti-pill cauti-pill-gray">0.0%</span>
                                            @elseif($gt['capaian'] >= 85)
                                                <span class="cauti-pill cauti-pill-ok">{{ number_format($gt['capaian'], 1) }}%</span>
                                            @else
                                                <span class="cauti-pill cauti-pill-bad">{{ number_format($gt['capaian'], 1) }}%</span>
                                            @endif
                                        </td>
                                    </tr>
                                @endif
                            @else
                                @foreach($elemen['items'] as $item)
                                    <tr>
                                        <td style="text-align: center; font-weight: 600;">{{ $item['no'] }}</td>
                                        <td>{{ $item['label'] }}</td>
                                        <td style="text-align: center;">{{ number_format($item['m1_ya']) }}</td>
                                        <td style="text-align: center; opacity: 0.75;">{{ number_format($item['m1_total']) }}</td>
                                        <td style="text-align: center;">{{ number_format($item['m2_ya']) }}</td>
                                        <td style="text-align: center; opacity: 0.75;">{{ number_format($item['m2_total']) }}</td>
                                        <td style="text-align: center;">{{ number_format($item['m3_ya']) }}</td>
                                        <td style="text-align: center; opacity: 0.75;">{{ number_format($item['m3_total']) }}</td>
                                        <td style="text-align: center; font-weight: 700;">{{ number_format($item['total_ya']) }}</td>
                                        <td style="text-align: center; font-weight: 600;">{{ number_format($item['total_dinilai']) }}</td>
                                        <td style="text-align: center;">
                                            @if($item['total_dinilai'] === 0)
                                                <span class="cauti-pill cauti-pill-gray">0.0%</span>
                                            @elseif($item['capaian'] >= 85)
                                                <span class="cauti-pill cauti-pill-ok">{{ number_format($item['capaian'], 1) }}%</span>
                                            @else
                                                <span class="cauti-pill cauti-pill-bad">{{ number_format($item['capaian'], 1) }}%</span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            @endif

                            <tr class="cauti-total-row">
                                <td colspan="2">TOTAL KESELURUHAN ITEM PENILAIAN</td>
                                <td style="text-align: center;">{{ number_format($elemen['totals']['m1_ya']) }}</td>
                                <td style="text-align: center;">{{ number_format($elemen['totals']['m1_total']) }}</td>
                                <td style="text-align: center;">{{ number_format($elemen['totals']['m2_ya']) }}</td>
                                <td style="text-align: center;">{{ number_format($elemen['totals']['m2_total']) }}</td>
                                <td style="text-align: center;">{{ number_format($elemen['totals']['m3_ya']) }}</td>
                                <td style="text-align: center;">{{ number_format($elemen['totals']['m3_total']) }}</td>
                                <td style="text-align: center;">{{ number_format($elemen['totals']['total_ya']) }}</td>
                                <td style="text-align: center;">{{ number_format($elemen['totals']['total_dinilai']) }}</td>
                                <td style="text-align: center;">
                                    <span class="cauti-pill {{ $elemen['totals']['capaian'] >= 85 ? 'cauti-pill-ok' : 'cauti-pill-bad' }}">
                                        {{ number_format($elemen['totals']['capaian'], 1) }}%
                                    </span>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div class="cauti-footer-note">
                    <strong>Keterangan:</strong> Kolom <em>Dinilai</em> adalah jumlah observasi <strong>Ya + Tidak</strong>.
                    Standar Nasional Kemenkes RI / PMK No. 27 Tahun 2017 untuk kepatuhan bundle {{ $cfg['code'] }} adalah <strong>&ge; 85%</strong>.
                </div>
            </div>
        @endif

        {{-- TAB 2: KOMPARASI RUANGAN --}}
        @if($activeTab === 'komparasi')
            <div class="cauti-card">
                <div class="cauti-card-header">
                    <div>
                        <h3 class="cauti-card-title">
                            Komparasi Kepatuhan Bundle {{ $cfg['code'] }} &amp; Incidence Rate {{ $cfg['outcome_label'] }} per Ruangan
                        </h3>
                        <p class="cauti-card-subtitle">
                            Periode: <strong>{{ $meta['label'] }} {{ $tahun }}</strong> &bull;
                            Korelasi Indikator Proses (&ge; 85%) vs Outcome ({{ $cfg['rate_threshold_label'] }})
                        </p>
                    </div>
                    <span class="cauti-pill {{ $komparasi['totals']['status_color'] === 'success' ? 'cauti-pill-ok' : ($komparasi['totals']['status_color'] === 'warning' ? 'cauti-pill-warn' : 'cauti-pill-gray') }}">
                        {{ $komparasi['totals']['status'] }}
                    </span>
                </div>

                <div class="cauti-table-wrap">
                    <table class="cauti-table">
                        <thead>
                            <tr>
                                <th rowspan="2" style="width: 44px;">No</th>
                                <th rowspan="2" class="text-left" style="min-width: 190px;">Nama Ruangan / Unit</th>
                                <th colspan="4">Audit Kepatuhan Bundle {{ $cfg['code'] }} (Proses)</th>
                                <th colspan="3">Surveilans Kejadian {{ $cfg['outcome_label'] }} (Outcome)</th>
                                <th rowspan="2" class="text-left" style="min-width: 240px;">Status Evaluasi &amp; Keterangan</th>
                            </tr>
                            <tr>
                                <th>Observasi</th>
                                <th>Item Ya</th>
                                <th>Dinilai</th>
                                <th>Kepatuhan</th>
                                <th>Kasus {{ $cfg['outcome_label'] }}</th>
                                <th>{{ $cfg['denom_label'] }}</th>
                                <th>Rate ({{ $cfg['rate_unit'] }})</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($komparasi['rows'] as $row)
                                @php
                                    $statusClass = match($row['status_color']) {
                                        'success' => 'cauti-pill-ok',
                                        'danger' => 'cauti-pill-bad',
                                        'warning' => 'cauti-pill-warn',
                                        default => 'cauti-pill-gray',
                                    };
                                @endphp
                                <tr>
                                    <td style="text-align: center; font-weight: 600;">{{ $row['no'] }}</td>
                                    <td style="font-weight: 600;">{{ $row['nm_bangsal'] }}</td>
                                    <td style="text-align: center;">{{ number_format($row['jml_observasi']) }}</td>
                                    <td style="text-align: center;">{{ number_format($row['total_ya']) }}</td>
                                    <td style="text-align: center; opacity: 0.75;">{{ number_format($row['total_dinilai']) }}</td>
                                    <td style="text-align: center;">
                                        @if($row['total_dinilai'] === 0)
                                            <span style="opacity: 0.5;">-</span>
                                        @else
                                            <span class="cauti-pill {{ $row['kepatuhan'] >= 85 ? 'cauti-pill-ok' : 'cauti-pill-bad' }}">
                                                {{ number_format($row['kepatuhan'], 1) }}%
                                            </span>
                                        @endif
                                    </td>
                                    <td style="text-align: center; font-weight: 600;">{{ number_format($row['kasus_count']) }}</td>
                                    <td style="text-align: center;">{{ number_format($row['denom_count']) }}</td>
                                    <td style="text-align: center;">
                                        @if($row['denom_count'] === 0)
                                            <span style="opacity: 0.5;">-</span>
                                        @else
                                            <span class="cauti-pill {{ $row['incidence_rate'] < $threshold ? 'cauti-pill-ok' : 'cauti-pill-bad' }}">
                                                {{ number_format($row['incidence_rate'], 2) }} {{ $cfg['rate_unit'] }}
                                            </span>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="cauti-pill {{ $statusClass }}">{{ $row['status'] }}</span>
                                    </td>
                                </tr>
                            @endforeach

                            <tr class="cauti-total-row">
                                <td colspan="2">TOTAL / RATA-RATA RUMAH SAKIT</td>
                                <td style="text-align: center;">{{ number_format($komparasi['totals']['jml_observasi']) }}</td>
                                <td style="text-align: center;">{{ number_format($komparasi['totals']['total_ya']) }}</td>
                                <td style="text-align: center;">{{ number_format($komparasi['totals']['total_dinilai']) }}</td>
                                <td style="text-align: center;">
                                    <span class="cauti-pill {{ $komparasi['totals']['kepatuhan'] >= 85 ? 'cauti-pill-ok' : 'cauti-pill-bad' }}">
                                        {{ number_format($komparasi['totals']['kepatuhan'], 1) }}%
                                    </span>
                                </td>
                                <td style="text-align: center;">{{ number_format($komparasi['totals']['kasus_count']) }}</td>
                                <td style="text-align: center;">{{ number_format($komparasi['totals']['denom_count']) }}</td>
                                <td style="text-align: center;">
                                    <span class="cauti-pill {{ $komparasi['totals']['incidence_rate'] < $threshold ? 'cauti-pill-ok' : 'cauti-pill-bad' }}">
                                        {{ number_format($komparasi['totals']['incidence_rate'], 2) }} {{ $cfg['rate_unit'] }}
                                    </span>
                                </td>
                                <td>{{ $komparasi['totals']['status'] }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div class="cauti-footer-note">
                    <strong>Rumus &amp; Ambang Batas Nasional:</strong>
                    Kepatuhan Bundle = (Total Item 'Ya' / Total Item Dinilai) &times; 100% (Standar <strong>&ge; 85%</strong>) &bull;
                    Incidence Rate {{ $cfg['outcome_label'] }} = (Kasus {{ $cfg['outcome_label'] }} / {{ $cfg['denom_label'] }}) &times; {{ number_format($cfg['rate_multiplier'], 0, ',', '.') }} (Standar <strong>{{ $cfg['rate_threshold_label'] }}</strong>).
                </div>
            </div>
        @endif
    </div>
</x-filament-panels::page>
