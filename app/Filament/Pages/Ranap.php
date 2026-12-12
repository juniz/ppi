<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;
use App\Models\Penjab;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Tables;
use App\Models\KamarInap;
use App\Models\RegPeriksa;
use App\Models\Dokter;
use App\Models\Poliklinik;
use Filament\Forms\Components\Select;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Illuminate\Database\Eloquent\Builder;
use Filament\Support\Enums\MaxWidth;
use Filament\Forms\Components\Split;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\DatePicker;
use Filament\Notifications\Notification;
use Filament\Tables\Enums\ActionsPosition;
use Filament\Actions;
use Filament\Tables\Actions\ActionGroup;
use Filament\Forms;
use Filament\Forms\Form;
use Malzariey\FilamentDaterangepickerFilter\Filters\DateRangeFilter;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use App\Models\AuditBundleIadp;
use Filament\Tables\Actions\Action;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Placeholder;
use Illuminate\Support\HtmlString;
use Filament\Forms\Components\Grid;
use Filament\Forms\Components\Radio;

class Ranap extends Page implements HasTable
{
    use InteractsWithTable;
    protected static ?string $navigationIcon = 'heroicon-o-home-modern';
    protected static ?string $navigationGroup = 'Data Pasien';
    protected static ?int $navigationSort = -1;
    protected static ?string $navigationLabel = 'Rawat Inap';

    protected static string $view = 'filament.pages.ranap';

    public function table(Table $table): Table
    {
        return $table
            ->query(
                KamarInap::query()
                    ->join('reg_periksa', 'kamar_inap.no_rawat', '=', 'reg_periksa.no_rawat')
                    ->join('pasien', 'reg_periksa.no_rkm_medis', '=', 'pasien.no_rkm_medis')
                    ->join('kamar', 'kamar_inap.kd_kamar', '=', 'kamar.kd_kamar')
                    ->join('bangsal', 'kamar.kd_bangsal', '=', 'bangsal.kd_bangsal')
                    ->select([
                        'reg_periksa.no_rkm_medis',
                        'pasien.nm_pasien',
                        'reg_periksa.no_rawat',
                        'kamar_inap.kd_kamar',
                        'kamar_inap.tgl_masuk',
                        'kamar_inap.jam_masuk',
                        'kamar_inap.tgl_keluar',
                        'kamar_inap.jam_keluar',
                        'kamar_inap.stts_pulang',
                        'bangsal.nm_bangsal',
                    ])
                    // Optimasi N+1: Hitung status HAIs hari ini via subquery, bukan query per baris
                    ->selectSub(function ($query) {
                        $query->selectRaw('COUNT(*)')
                            ->from('data_HAIs')
                            ->whereColumn('data_HAIs.no_rawat', 'reg_periksa.no_rawat')
                            ->where('data_HAIs.tanggal', '=', now()->toDateString());
                    }, 'hais_today_count')
                    ->orderBy('kamar_inap.tgl_masuk', 'desc')
            )
            ->filters([
                SelectFilter::make('kamar_inap.kd_kamar')
                    ->label('Kamar')
                    ->options(\App\Models\Kamar::join('bangsal', 'kamar.kd_bangsal', '=', 'bangsal.kd_bangsal')->pluck('nm_bangsal', 'kamar.kd_kamar'))
                    ->placeholder('Pilih Kamar'),
                SelectFilter::make('stts_pulang')
                    ->label('Status Pulang')
                    ->options([
                        '-' => '-',
                        'Pindah Kamar' => 'Pindah Kamar',
                        'Sehat' => 'Sehat',
                        'Rujuk' => 'Rujuk',
                        'APS' => 'APS',
                        '+' => '+',
                        'Meninggal' => 'Meninggal',
                        'Membaik' => 'Membaik',
                        'Pulang Paksa' => 'Pulang Paksa',
                        'Status Belum Lengkap' => 'Status Belum Lengkap',
                        'Atas Persetujuan Dokter' => 'Atas Persetujuan Dokter',
                        'Atas Permintaan Sendiri' => 'Atas Permintaan Sendiri',
                        'Isoman' => 'Isoman',
                        'Lain-lain' => 'Lain-lain'
                    ])
                    ->multiple()
                    ->default(['-'])
                    ->placeholder('Pilih Status Pulang'),
            ])
            ->filtersFormColumns(1)
            ->columns([
                TextColumn::make('no_rkm_medis')
                    ->label('No. RM')
                    ->searchable(query: function (Builder $query, string $search): Builder {
                        return $query->where('reg_periksa.no_rkm_medis', 'like', "%{$search}%");
                    })
                    ->sortable(),
                TextColumn::make('nm_pasien')
                    ->label('Nama Pasien')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('no_rawat')
                    ->label('No. Rawat')
                    ->searchable(query: function (Builder $query, string $search): Builder {
                        return $query->where('reg_periksa.no_rawat', 'like', "%{$search}%");
                    })
                    ->sortable(),
                TextColumn::make('nm_bangsal')
                    ->label('Kamar')
                    ->sortable(),
                TextColumn::make('tgl_masuk')
                    ->label('Tgl Masuk')
                    ->date('d-m-Y')
                    ->sortable(),
                TextColumn::make('tgl_keluar')
                    ->label('Tgl Keluar')
                    ->formatStateUsing(function ($state) {
                        return ($state && $state != '0000-00-00')
                            ? date('d-m-Y', strtotime($state))
                            : '';
                    })
                    ->sortable(),
                TextColumn::make('stts_pulang')
                    ->label('Status Pulang')
                    ->sortable(),
                IconColumn::make('has_hais_today')
                    ->label('HAIs')
                    ->alignCenter()
                    ->tooltip('Status pengisian HAIs hari ini')
                    ->boolean()
                    ->getStateUsing(fn($record): bool => (int) ($record->hais_today_count ?? 0) > 0)
                    ->trueIcon('heroicon-o-check-circle')
                    ->falseIcon('heroicon-o-x-circle')
                    ->trueColor('success')
                    ->falseColor('danger'),
            ])
            ->actions([
                ActionGroup::make([

                    Action::make('input_hais')
                        ->label('Input HAIs')
                        ->icon('heroicon-o-clipboard-document-list')
                        ->modalHeading(fn(KamarInap $record) => new HtmlString("
                            <div>
                                <h2 class='text-xl font-bold tracking-tight'>Input HAIs</h2>
                                <p class='mt-1 text-gray-600'>
                                    {$record->nm_pasien} (RM: {$record->no_rkm_medis})
                                </p>
                            </div>
                        "))
                        ->form([
                            Grid::make([
                                'default' => 1,
                                'sm' => 2,
                                'lg' => 4          // Ubah menjadi 4 kolom
                            ])
                                ->schema([
                                    // Kolom 1: Data Umum
                                    Section::make('Data Umum')
                                        ->schema([
                                            DatePicker::make('tanggal')
                                                ->label('Tanggal')
                                                ->default(now())
                                                ->required(),
                                            TextInput::make('ANTIBIOTIK')
                                                ->label('Antibiotik')
                                                ->default('-')
                                                ->required(),
                                            Select::make('DEKU')
                                                ->label('Dekubitus')
                                                ->options([
                                                    'TIDAK' => 'TIDAK',
                                                    'IYA' => 'IYA'
                                                ])
                                                ->default('TIDAK')
                                                ->required(),
                                            Grid::make(2)
                                                ->schema([
                                                    Select::make('ETT')
                                                        ->label('ETT')
                                                        ->options([
                                                            0 => 'TIDAK',
                                                            1 => 'YA'
                                                        ])
                                                        ->default(0),
                                                    Select::make('CVL')
                                                        ->label('CVL')
                                                        ->options([
                                                            0 => 'TIDAK',
                                                            1 => 'YA'
                                                        ])
                                                        ->default(0),
                                                    Select::make('IVL')
                                                        ->label('IVL')
                                                        ->options([
                                                            0 => 'TIDAK',
                                                            1 => 'YA'
                                                        ])
                                                        ->default(0),
                                                    Select::make('UC')
                                                        ->label('UC')
                                                        ->options([
                                                            0 => 'TIDAK',
                                                            1 => 'YA'
                                                        ])
                                                        ->default(0),
                                                ]),
                                        ])
                                        ->columnSpan(['lg' => 1]),

                                    // Kolom 2: Infeksi RS
                                    Section::make('Infeksi RS')
                                        ->schema([
                                            Grid::make(2)
                                                ->schema([
                                                    Select::make('VAP')
                                                        ->label('VAP')
                                                        ->options([
                                                            0 => 'TIDAK',
                                                            1 => 'YA'
                                                        ])
                                                        ->default(0),
                                                    Select::make('IAD')
                                                        ->label('IAD')
                                                        ->options([
                                                            0 => 'TIDAK',
                                                            1 => 'YA'
                                                        ])
                                                        ->default(0),
                                                    Select::make('PLEB')
                                                        ->label('PLEB')
                                                        ->options([
                                                            0 => 'TIDAK',
                                                            1 => 'YA'
                                                        ])
                                                        ->default(0),
                                                    Select::make('ISK')
                                                        ->label('CAUTI')
                                                        ->options([
                                                            0 => 'TIDAK',
                                                            1 => 'YA'
                                                        ])
                                                        ->default(0),
                                                    Select::make('ILO')
                                                        ->label('ILO')
                                                        ->options([
                                                            0 => 'TIDAK',
                                                            1 => 'YA'
                                                        ])
                                                        ->default(0),
                                                    Select::make('HAP')
                                                        ->label('HAP')
                                                        ->options([
                                                            0 => 'TIDAK',
                                                            1 => 'YA'
                                                        ])
                                                        ->default(0),
                                                    Select::make('Tinea')
                                                        ->label('Tinea')
                                                        ->options([
                                                            0 => 'TIDAK',
                                                            1 => 'YA'
                                                        ])
                                                        ->default(0),
                                                    Select::make('Scabies')
                                                        ->label('Scabies')
                                                        ->options([
                                                            0 => 'TIDAK',
                                                            1 => 'YA'
                                                        ])
                                                        ->default(0),
                                                ]),
                                        ])
                                        ->columnSpan(['lg' => 1]),

                                    // Kolom 3: Kultur
                                    Section::make('Kultur')
                                        ->schema([
                                            TextInput::make('SPUTUM')
                                                ->label('Sputum'),
                                            TextInput::make('DARAH')
                                                ->label('Darah'),
                                            TextInput::make('URINE')
                                                ->label('Urine'),
                                        ])
                                        ->columnSpan(['lg' => 1]),

                                    // Kolom 4: Status Pengisian HAIs
                                    Section::make('Status Pengisian HAIs')
                                        ->schema([
                                            Placeholder::make('status_hais')
                                                ->content(function (KamarInap $record): HtmlString {
                                                    $tglMasuk = Carbon::parse($record->tgl_masuk);
                                                    $tglKeluar = $record->tgl_keluar && $record->tgl_keluar != '0000-00-00'
                                                        ? Carbon::parse($record->tgl_keluar)
                                                        : Carbon::today();

                                                    // Satu batch query — tidak loop query per hari
                                                    $existingDates = \App\Models\DataHais::query()
                                                        ->where('no_rawat', $record->no_rawat)
                                                        ->whereBetween('tanggal', [
                                                            $tglMasuk->format('Y-m-d'),
                                                            $tglKeluar->format('Y-m-d'),
                                                        ])
                                                        ->pluck('tanggal')
                                                        ->map(fn($t) => Carbon::parse($t)->format('Y-m-d'))
                                                        ->flip()
                                                        ->all();

                                                    $iconCheck = '<svg class="w-5 h-5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20" style="color:#10b981"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>';
                                                    $iconX = '<svg class="w-5 h-5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20" style="color:#ef4444"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/></svg>';

                                                    $html = '<div class="space-y-2">';
                                                    for ($date = clone $tglMasuk; $date->lte($tglKeluar); $date->addDay()) {
                                                        $key = $date->format('Y-m-d');
                                                        $exists = array_key_exists($key, $existingDates);
                                                        $html .= '<div class="flex items-center gap-2">'
                                                            . ($exists ? $iconCheck : $iconX)
                                                            . '<span class="' . ($exists ? 'text-success-600' : 'text-danger-600') . '">'
                                                            . $date->format('d/m/Y') . '</span></div>';
                                                    }
                                                    $html .= '</div>';

                                                    return new HtmlString($html);
                                                }),
                                        ])
                                        ->columnSpan(['lg' => 1]),
                                ])
                        ])
                        ->action(function (array $data, KamarInap $record): void {
                            try {
                                // Siapkan data untuk insert/update
                                $updateData = [
                                    'ETT' => $data['ETT'] ?? 0,
                                    'CVL' => $data['CVL'] ?? 0,
                                    'IVL' => $data['IVL'] ?? 0,
                                    'UC' => $data['UC'] ?? 0,
                                    'VAP' => $data['VAP'] ?? 0,
                                    'IAD' => $data['IAD'] ?? 0,
                                    'PLEB' => $data['PLEB'] ?? 0,
                                    'ISK' => $data['ISK'] ?? 0,
                                    'ILO' => $data['ILO'] ?? 0,
                                    'HAP' => $data['HAP'] ?? 0,
                                    'Tinea' => $data['Tinea'] ?? 0,
                                    'Scabies' => $data['Scabies'] ?? 0,
                                    'DEKU' => $data['DEKU'] ?? 'TIDAK',
                                    'SPUTUM' => $data['SPUTUM'] ?? null,
                                    'DARAH' => $data['DARAH'] ?? null,
                                    'URINE' => $data['URINE'] ?? null,
                                    'ANTIBIOTIK' => $data['ANTIBIOTIK'] ?? '-',
                                    'kd_kamar' => $record->kd_kamar,
                                ];

                                // Gunakan updateOrInsert untuk menangani duplicate entry
                                DB::table('data_HAIs')->updateOrInsert(
                                    [
                                        'no_rawat' => $record->no_rawat,
                                        'tanggal' => $data['tanggal']
                                    ],
                                    $updateData
                                );

                                Notification::make()
                                    ->title('Data HAIs berhasil disimpan')
                                    ->success()
                                    ->send();

                            } catch (\Exception $e) {
                                Notification::make()
                                    ->title('Error')
                                    ->body('Gagal menyimpan data HAIs: ' . $e->getMessage())
                                    ->danger()
                                    ->send();
                            }
                        })
                        ->modalWidth(MaxWidth::SevenExtraLarge)
                        ->modalSubmitActionLabel('Simpan')
                        ->modalCancelActionLabel('Batal'),
                    Action::make('input_bundle_iadp')
                        ->label('Bundle IADP')
                        ->icon('heroicon-o-clipboard-document-check')
                        ->form([
                            Forms\Components\Placeholder::make('info_pasien_bangsal')
                                ->label('')
                                ->content(fn(KamarInap $record): HtmlString => self::bundlePatientInfoHtml($record))
                                ->columnSpanFull(),
                            Forms\Components\Select::make('nik')
                                ->label('Petugas / Pegawai')
                                ->options(\App\Models\Pegawai::pluck('nama', 'nik')->toArray())
                                ->getOptionLabelFromRecordUsing(fn($record) => $record->nama)
                                ->searchable(['nama', 'nik'])
                                ->required(),
                            Forms\Components\Select::make('handhygiene')
                                ->label('Handhygiene')
                                ->options([
                                    'Ya' => 'Ya',
                                    'Tidak' => 'Tidak'
                                ])
                                ->default('Ya')
                                ->required(),
                            Forms\Components\Select::make('apd')
                                ->label('APD (Alat Pelindung Diri)')
                                ->options([
                                    'Ya' => 'Ya',
                                    'Tidak' => 'Tidak'
                                ])
                                ->default('Ya')
                                ->required(),
                            Forms\Components\Select::make('skin_antiseptik')
                                ->label('Skin Antiseptik')
                                ->options([
                                    'Ya' => 'Ya',
                                    'Tidak' => 'Tidak'
                                ])
                                ->default('Ya')
                                ->required(),
                            Forms\Components\Select::make('lokasi_iv')
                                ->label('Lokasi IV')
                                ->options([
                                    'Ya' => 'Ya',
                                    'Tidak' => 'Tidak'
                                ])
                                ->default('Ya')
                                ->required(),
                            Forms\Components\Select::make('perawatan_rutin')
                                ->label('Perawatan Rutin')
                                ->options([
                                    'Ya' => 'Ya',
                                    'Tidak' => 'Tidak'
                                ])
                                ->default('Ya')
                                ->required(),
                        ]),
                    Action::make('input_bundle_ido')
                        ->label('Bundle IDO')
                        ->icon('heroicon-o-clipboard-document-check')
                        ->form([
                            Forms\Components\Placeholder::make('info_pasien_bangsal')
                                ->label('')
                                ->content(fn(KamarInap $record): HtmlString => self::bundlePatientInfoHtml($record))
                                ->columnSpanFull(),
                            Forms\Components\Select::make('id_ruang')
                                ->label('Unit Audit / Pemasangan')
                                ->helperText('Pilih unit tempat tindakan/pemasangan alat dilakukan. Bangsal rawat inap pasien tercatat otomatis.')
                                ->options(DB::table('ruang_audit_kepatuhan')->pluck('nama_ruang', 'id_ruang'))
                                ->required(),
                            Forms\Components\Select::make('pencukuran_rambut')
                                ->label('Pencukuran Rambut Yang Mengganggu Jalanya Operasi')
                                ->options([
                                    'Ya' => 'Ya',
                                    'Tidak' => 'Tidak',
                                ])
                                ->default('Ya')
                                ->required(),
                            Forms\Components\Select::make('antibiotik')
                                ->label('Antibiotik')
                                ->options([
                                    'Ya' => 'Ya',
                                    'Tidak' => 'Tidak',
                                ])
                                ->default('Ya')
                                ->required(),
                            Forms\Components\Select::make('temperature')
                                ->label('Temperature (Suhu Pasien)')
                                ->options([
                                    'Ya' => 'Ya',
                                    'Tidak' => 'Tidak',
                                ])
                                ->default('Ya')
                                ->required(),
                            Forms\Components\Select::make('sugar')
                                ->label('Sugar (Gula Darah Pasien)')
                                ->options([
                                    'Ya' => 'Ya',
                                    'Tidak' => 'Tidak',
                                ])
                                ->default('Ya')
                                ->required(),
                        ])
                        ->action(function (array $data, KamarInap $record): void {
                            try {
                                // Set data untuk disimpan
                                $data['tanggal'] = date('Y-m-d H:i:s');
                                $data['no_rawat'] = $record->no_rawat;

                                \App\Models\AuditBundleIdo::create($data);

                                Notification::make()
                                    ->title('Bundle IDO berhasil disimpan')
                                    ->success()
                                    ->send();
                            } catch (\Exception $e) {
                                Notification::make()
                                    ->title('Error')
                                    ->body('Gagal menyimpan bundle IDO: ' . $e->getMessage())
                                    ->danger()
                                    ->send();
                            }
                        }),
                    Action::make('input_bundle_isk')
                        ->label('Bundle CAUTI')
                        ->icon('heroicon-o-clipboard-document-check')
                        ->form([
                            Forms\Components\Placeholder::make('info_pasien_bangsal')
                                ->label('')
                                ->content(fn(KamarInap $record): HtmlString => self::bundlePatientInfoHtml($record))
                                ->columnSpanFull(),
                            Forms\Components\Select::make('id_ruang')
                                ->label('Unit Audit / Pemasangan')
                                ->helperText('Pilih unit tempat tindakan/pemasangan alat dilakukan. Bangsal rawat inap pasien tercatat otomatis.')
                                ->options(DB::table('ruang_audit_kepatuhan')->pluck('nama_ruang', 'id_ruang'))
                                ->required()
                                ->columnSpanFull(),

                            Forms\Components\Section::make('Pemasangan')
                                ->schema([
                                    Forms\Components\Select::make('pemasangan_1_indikasi')
                                        ->label('1. Indikasi pemasangan kateter urin menetap sesuai kebutuhan')
                                        ->options(['Ya' => 'Ya', 'Tidak' => 'Tidak', 'NA' => 'NA'])
                                        ->default('Ya')->required(),
                                    Forms\Components\Select::make('pemasangan_2_hand_hygiene')
                                        ->label('2. Hand hygiene dilakukan sebelum dan sesudah tindakan')
                                        ->options(['Ya' => 'Ya', 'Tidak' => 'Tidak', 'NA' => 'NA'])
                                        ->default('Ya')->required(),
                                    Forms\Components\Select::make('pemasangan_3_teknik_aseptik')
                                        ->label('3. Menggunakan teknik aseptik')
                                        ->options(['Ya' => 'Ya', 'Tidak' => 'Tidak', 'NA' => 'NA'])
                                        ->default('Ya')->required(),
                                    Forms\Components\Select::make('pemasangan_4_alat_steril')
                                        ->label('4. Menggunakan alat steril, pelumas steril, dan area kerja bersih')
                                        ->options(['Ya' => 'Ya', 'Tidak' => 'Tidak', 'NA' => 'NA'])
                                        ->default('Ya')->required(),
                                ])->columns(2),

                            Forms\Components\Section::make('Perawatan')
                                ->schema([
                                    Forms\Components\Select::make('perawatan_1_hand_hygiene')
                                        ->label('1. Hand hygiene sebelum dan sesudah memanipulasi kateter/perangkat')
                                        ->options(['Ya' => 'Ya', 'Tidak' => 'Tidak', 'NA' => 'NA'])
                                        ->default('Ya')->required(),
                                    Forms\Components\Select::make('perawatan_2_genitalia_dibersihkan')
                                        ->label('2. Daerah genitalia dibersihkan')
                                        ->options(['Ya' => 'Ya', 'Tidak' => 'Tidak', 'NA' => 'NA'])
                                        ->default('Ya')->required(),
                                    Forms\Components\Select::make('perawatan_3_fiksasi_kateter')
                                        ->label('3. Kateter diberikan fiksasi dengan baik')
                                        ->options(['Ya' => 'Ya', 'Tidak' => 'Tidak', 'NA' => 'NA'])
                                        ->default('Ya')->required(),
                                    Forms\Components\Select::make('perawatan_4_tidak_diganti_rutin')
                                        ->label('4. Tidak dilakukan penggantian kateter secara rutin kecuali terjadi infeksi')
                                        ->options(['Ya' => 'Ya', 'Tidak' => 'Tidak', 'NA' => 'NA'])
                                        ->default('Ya')->required(),
                                    Forms\Components\Select::make('perawatan_5_aliran_steril_tertutup')
                                        ->label('5. Sistem aliran urin dipertahankan steril dan tertutup')
                                        ->options(['Ya' => 'Ya', 'Tidak' => 'Tidak', 'NA' => 'NA'])
                                        ->default('Ya')->required(),
                                    Forms\Components\Select::make('perawatan_6_hubungan_kateter_tertutup')
                                        ->label('6. Hubungan kateter dengan pipa drainase tidak dibuka kecuali atas indikasi')
                                        ->options(['Ya' => 'Ya', 'Tidak' => 'Tidak', 'NA' => 'NA'])
                                        ->default('Ya')->required(),
                                    Forms\Components\Select::make('perawatan_7_urine_bag_tidak_di_lantai')
                                        ->label('7. Urine bag tidak diletakkan di lantai')
                                        ->options(['Ya' => 'Ya', 'Tidak' => 'Tidak', 'NA' => 'NA'])
                                        ->default('Ya')->required(),
                                    Forms\Components\Select::make('perawatan_8_selang_tidak_terlipat')
                                        ->label('8. Selang tidak terlipat/tertekuk')
                                        ->options(['Ya' => 'Ya', 'Tidak' => 'Tidak', 'NA' => 'NA'])
                                        ->default('Ya')->required(),
                                    Forms\Components\Select::make('perawatan_10_segera_dilepas')
                                        ->label('9. Kateter segera dilepas jika sudah tidak dibutuhkan')
                                        ->options(['Ya' => 'Ya', 'Tidak' => 'Tidak', 'NA' => 'NA'])
                                        ->default('Ya')->required(),
                                ])->columns(2),
                        ])
                        ->action(function (array $data, KamarInap $record): void {
                            try {
                                // Set data untuk disimpan
                                $data['tanggal'] = date('Y-m-d H:i:s');
                                $data['no_rawat'] = $record->no_rawat;

                                \App\Models\AuditBundleIsk::create($data);

                                Notification::make()
                                    ->title('Bundle CAUTI berhasil disimpan')
                                    ->success()
                                    ->send();
                            } catch (\Exception $e) {
                                Notification::make()
                                    ->title('Error')
                                    ->body('Gagal menyimpan bundle CAUTI: ' . $e->getMessage())
                                    ->danger()
                                    ->send();
                            }
                        }),
                    Action::make('input_bundle_vap')
                        ->label('Bundle VAP')
                        ->icon('heroicon-o-clipboard-document-check')
                        ->form([
                            Forms\Components\Placeholder::make('info_pasien_bangsal')
                                ->label('')
                                ->content(fn(KamarInap $record): HtmlString => self::bundlePatientInfoHtml($record))
                                ->columnSpanFull(),
                            Forms\Components\Select::make('id_ruang')
                                ->label('Unit Audit / Pemasangan')
                                ->helperText('Pilih unit tempat tindakan/pemasangan alat dilakukan. Bangsal rawat inap pasien tercatat otomatis.')
                                ->options(DB::table('ruang_audit_kepatuhan')->pluck('nama_ruang', 'id_ruang'))
                                ->required(),
                            Forms\Components\Select::make('posisi_kepala')
                                ->label('1. Posisi Kepala 30 derajat s/d 45 derajat')
                                ->options(['Ya' => 'Ya', 'Tidak' => 'Tidak'])
                                ->default('Ya')
                                ->required(),
                            Forms\Components\Select::make('pengkajian_setiap_hari')
                                ->label('2. Pengkajian Setiap Hari terhadap sedasi dan extubasi')
                                ->options(['Ya' => 'Ya', 'Tidak' => 'Tidak'])
                                ->default('Ya')
                                ->required(),
                            Forms\Components\Select::make('hand_hygiene')
                                ->label('3. Hand Hygiene')
                                ->options(['Ya' => 'Ya', 'Tidak' => 'Tidak'])
                                ->default('Ya')
                                ->required(),
                            Forms\Components\Select::make('oral_hygiene')
                                ->label('4. Oral Hygiene secara rutin')
                                ->options(['Ya' => 'Ya', 'Tidak' => 'Tidak'])
                                ->default('Ya')
                                ->required(),
                            Forms\Components\Select::make('suction_manajemen_sekresi')
                                ->label('5. Suction / Manajemen Sekresi')
                                ->options(['Ya' => 'Ya', 'Tidak' => 'Tidak'])
                                ->default('Ya')
                                ->required(),
                            Forms\Components\Select::make('profilaksis_peptic_ulcer')
                                ->label('6. Profilaksis Peptic Ulcer')
                                ->options(['Ya' => 'Ya', 'Tidak' => 'Tidak'])
                                ->default('Ya')
                                ->required(),
                            Forms\Components\Select::make('dvt_profiklasisi')
                                ->label('7. DVT Profilaksis jika ada indikasi')
                                ->options(['Ya' => 'Ya', 'Tidak' => 'Tidak'])
                                ->default('Ya')
                                ->required(),
                            Forms\Components\Select::make('penggunaan_apd_sesuai')
                                ->label('8. Penggunaan APD Sesuai')
                                ->options(['Ya' => 'Ya', 'Tidak' => 'Tidak'])
                                ->default('Ya')
                                ->required(),
                        ])
                        ->action(function (array $data, KamarInap $record): void {
                            try {
                                $data['tanggal'] = date('Y-m-d H:i:s');
                                $data['no_rawat'] = $record->no_rawat;

                                \App\Models\AuditBundleVap::create($data);

                                Notification::make()
                                    ->title('Bundle VAP berhasil disimpan')
                                    ->success()
                                    ->send();
                            } catch (\Exception $e) {
                                Notification::make()
                                    ->title('Error')
                                    ->body('Gagal menyimpan bundle VAP: ' . $e->getMessage())
                                    ->danger()
                                    ->send();
                            }
                        }),
                    Action::make('input_bundle_plabsi')
                        ->label('Bundle PLABSI')
                        ->icon('heroicon-o-clipboard-document-check')
                        ->form([
                            Forms\Components\Placeholder::make('info_pasien_bangsal')
                                ->label('')
                                ->content(fn(KamarInap $record): HtmlString => self::bundlePatientInfoHtml($record))
                                ->columnSpanFull(),
                            Forms\Components\Select::make('id_ruang')
                                ->label('Unit Audit / Pemasangan')
                                ->helperText('Pilih unit tempat tindakan/pemasangan alat dilakukan. Bangsal rawat inap pasien tercatat otomatis.')
                                ->options(DB::table('ruang_audit_kepatuhan')->pluck('nama_ruang', 'id_ruang'))
                                ->required(),

                            Forms\Components\Section::make('Saat Pemasangan')
                                ->description('Tahap 1-5 dilakukan saat pemasangan')
                                ->schema([
                                    Forms\Components\Select::make('sebelum_melakukan_hand_hygiene')
                                        ->label('1. Melakukan Hand Hygiene dan 5 Moment')
                                        ->options(['Ya' => 'Ya', 'Tidak' => 'Tidak'])
                                        ->default('Ya')
                                        ->required(),
                                    Forms\Components\Select::make('menggunakan_apd_lengkap')
                                        ->label('2. Menggunakan APD Lengkap dan Sarung tangan steril')
                                        ->options(['Ya' => 'Ya', 'Tidak' => 'Tidak'])
                                        ->default('Ya')
                                        ->required(),
                                    Forms\Components\Select::make('lokasi_pemasangan_sesuai')
                                        ->label('3. Lokasi Pemasangan Sesuai')
                                        ->options(['Ya' => 'Ya', 'Tidak' => 'Tidak'])
                                        ->default('Ya')
                                        ->required(),
                                    Forms\Components\Select::make('alat_yang_digunakan_steril')
                                        ->label('4. Alat Yang Digunakan Steril')
                                        ->options(['Ya' => 'Ya', 'Tidak' => 'Tidak'])
                                        ->default('Ya')
                                        ->required(),
                                    Forms\Components\Select::make('pembersihan_kulit')
                                        ->label('5. Pembersihan Kulit area pemasangan dengan chlorhexidine 2% atau alcohol 70%')
                                        ->options(['Ya' => 'Ya', 'Tidak' => 'Tidak'])
                                        ->default('Ya')
                                        ->required(),
                                ]),

                            Forms\Components\Section::make('Penggantian/Perawatan Peralatan')
                                ->description('Tahap 6-10 dilakukan saat perawatan')
                                ->schema([
                                    Forms\Components\Select::make('setelah_melakukan_hand_hygiene')
                                        ->label('6. Melakukan Hand Hygiene dan 5 Moment')
                                        ->options(['Ya' => 'Ya', 'Tidak' => 'Tidak'])
                                        ->default('Ya')
                                        ->required(),
                                    Forms\Components\Select::make('perawatan_dressing_infus')
                                        ->label('7. Perawatan Dressing Infus jika kotor atau basah')
                                        ->options(['Ya' => 'Ya', 'Tidak' => 'Tidak'])
                                        ->default('Ya')
                                        ->required(),
                                    Forms\Components\Select::make('spoit_yang_digunakan_disposible')
                                        ->label('8. Spoit Yang Digunakan Disposible')
                                        ->options(['Ya' => 'Ya', 'Tidak' => 'Tidak'])
                                        ->default('Ya')
                                        ->required(),
                                    Forms\Components\Select::make('memberi_tanggal_dan_jam_pemasangan_infus')
                                        ->label('9. Memberi Tanggal dan Jam Pemasangan Infus')
                                        ->options(['Ya' => 'Ya', 'Tidak' => 'Tidak'])
                                        ->default('Ya')
                                        ->required(),
                                    Forms\Components\Select::make('set_infus_setiap_72jam')
                                        ->label('10. Set Infus Setiap 72 Jam')
                                        ->options(['Ya' => 'Ya', 'Tidak' => 'Tidak'])
                                        ->default('Ya')
                                        ->required(),
                                ]),
                        ])
                        ->action(function (array $data, KamarInap $record): void {
                            try {
                                $data['tanggal'] = date('Y-m-d H:i:s');
                                $data['no_rawat'] = $record->no_rawat;

                                \App\Models\AuditBundlePlabsi::create($data);

                                Notification::make()
                                    ->title('Bundle PLABSI berhasil disimpan')
                                    ->success()
                                    ->send();
                            } catch (\Exception $e) {
                                Notification::make()
                                    ->title('Error')
                                    ->body('Gagal menyimpan bundle PLABSI: ' . $e->getMessage())
                                    ->danger()
                                    ->send();
                            }
                        }),
                    Action::make('pindah_kamar')
                        ->label('Pindah Kamar')
                        ->icon('heroicon-o-arrows-right-left')
                        ->form([
                            Section::make('Informasi Pasien')
                                ->schema([
                                    TextInput::make('no_rm')
                                        ->label('No. RM')
                                        ->default(fn($record) => $record->no_rkm_medis)
                                        ->disabled(),
                                    TextInput::make('nama_pasien')
                                        ->label('Nama Pasien')
                                        ->default(fn($record) => $record->nm_pasien)
                                        ->disabled(),
                                ]),
                            Section::make('Pindah Kamar')
                                ->schema([
                                    DateTimePicker::make('waktu_pindah')
                                        ->label('Tanggal & Jam Pindah')
                                        ->default(now())
                                        ->required(),
                                    Select::make('kd_kamar')
                                        ->label('Pilih Kamar')
                                        ->options(function () {
                                            return \App\Models\Kamar::query()
                                                ->join('bangsal', 'kamar.kd_bangsal', '=', 'bangsal.kd_bangsal')
                                                ->pluck('bangsal.nm_bangsal', 'kamar.kd_kamar');
                                        })
                                        ->required()
                                ])
                        ])
                        ->action(function (array $data, KamarInap $record): void {
                            try {
                                DB::beginTransaction();

                                // Cek apakah pasien dengan No. RM yang sama masih dalam rawat inap
                                $existingInap = KamarInap::query()
                                    ->join('reg_periksa', 'kamar_inap.no_rawat', '=', 'reg_periksa.no_rawat')
                                    ->join('pasien', 'reg_periksa.no_rkm_medis', '=', 'pasien.no_rkm_medis')
                                    ->join('kamar', 'kamar_inap.kd_kamar', '=', 'kamar.kd_kamar')
                                    ->join('bangsal', 'kamar.kd_bangsal', '=', 'bangsal.kd_bangsal')
                                    ->where('reg_periksa.no_rkm_medis', $record->no_rkm_medis)
                                    ->where('kamar_inap.stts_pulang', '-')
                                    ->where('kamar_inap.no_rawat', '!=', $record->no_rawat)
                                    ->first();

                                if ($existingInap) {
                                    throw new \Exception("Pasien dengan No. RM {$record->no_rkm_medis} masih dalam perawatan di ruang {$existingInap->nm_bangsal}");
                                }

                                // Update record lama
                                KamarInap::withCompositeKey($record->no_rawat, $record->tgl_masuk, $record->jam_masuk)
                                    ->update([
                                        'stts_pulang' => 'Pindah Kamar',
                                        'tgl_keluar' => date('Y-m-d', strtotime($data['waktu_pindah'])),
                                        'jam_keluar' => date('H:i:s', strtotime($data['waktu_pindah']))
                                    ]);

                                // Insert record baru
                                KamarInap::create([
                                    'no_rawat' => $record->no_rawat,
                                    'kd_kamar' => $data['kd_kamar'],
                                    'trf_kamar' => \App\Models\Kamar::where('kd_kamar', $data['kd_kamar'])->value('trf_kamar'),
                                    'diagnosa_awal' => $record->diagnosa_awal,
                                    'diagnosa_akhir' => $record->diagnosa_akhir,
                                    'tgl_masuk' => date('Y-m-d', strtotime($data['waktu_pindah'])),
                                    'jam_masuk' => date('H:i:s', strtotime($data['waktu_pindah'])),
                                    'stts_pulang' => '-',
                                    'lama' => '1',
                                    'ttl_biaya' => \App\Models\Kamar::where('kd_kamar', $data['kd_kamar'])->value('trf_kamar'),
                                ]);

                                // Update status kamar
                                \App\Models\Kamar::where('kd_kamar', $record->kd_kamar)->update(['status' => 'KOSONG']);
                                \App\Models\Kamar::where('kd_kamar', $data['kd_kamar'])->update(['status' => 'ISI']);

                                DB::commit();

                                Notification::make()
                                    ->title('Berhasil pindah kamar')
                                    ->success()
                                    ->send();

                            } catch (\Exception $e) {
                                DB::rollBack();

                                Notification::make()
                                    ->title('Gagal pindah kamar')
                                    ->body($e->getMessage())
                                    ->danger()
                                    ->send();
                            }
                        })
                        ->modalWidth('xl'),
                    Action::make('pemulangan_pasien')
                        ->label('Pemulangan Pasien')
                        ->icon('heroicon-o-arrow-right-circle')
                        ->modalWidth(MaxWidth::SevenExtraLarge)
                        ->modalHeading(fn(KamarInap $record): string => "Pemulangan Pasien: {$record->nm_pasien} ({$record->no_rawat})")
                        ->form([
                            Split::make([
                                // Kolom Kiri
                                Grid::make()
                                    ->schema([
                                        Section::make('Informasi Pasien')
                                            ->schema([
                                                TextInput::make('no_rawat')
                                                    ->label('No Rawat')
                                                    ->default(fn($record) => $record->no_rawat)
                                                    ->disabled(),
                                                TextInput::make('nm_pasien')
                                                    ->label('Nama Pasien')
                                                    ->default(fn($record) => $record->nm_pasien)
                                                    ->disabled(),
                                            ])
                                            ->columns(2),

                                        Section::make('Data Pemulangan')
                                            ->schema([
                                                DateTimePicker::make('tgl_keluar')
                                                    ->label('Tanggal & Jam Keluar')
                                                    ->default(now())
                                                    ->required(),
                                                Select::make('stts_pulang')
                                                    ->label('Status Pulang')
                                                    ->options([
                                                        'Sehat' => 'Sehat',
                                                        'Rujuk' => 'Rujuk',
                                                        'APS' => 'APS',
                                                        '+' => '+',
                                                        'Meninggal' => 'Meninggal',
                                                        'Sembuh' => 'Sembuh',
                                                        'Membaik' => 'Membaik',
                                                        'Pulang Paksa' => 'Pulang Paksa',
                                                        '-' => '-',
                                                        'Pindah Kamar' => 'Pindah Kamar',
                                                        'Status Belum Lengkap' => 'Status Belum Lengkap',
                                                        'Atas Persetujuan Dokter' => 'Atas Persetujuan Dokter',
                                                        'Atas Permintaan Sendiri' => 'Atas Permintaan Sendiri',
                                                        'Isoman' => 'Isoman',
                                                        'Lain-lain' => 'Lain-lain'
                                                    ])
                                                    ->required(),
                                            ])
                                            ->columns(2),
                                    ])
                                    ->columnSpan(['lg' => 1]),

                                // Kolom Kanan
                                Section::make('Status Pengisian HAIs')
                                    ->schema([
                                        Placeholder::make('status_hais')
                                            ->content(function (KamarInap $record): HtmlString {
                                                $tglMasuk = Carbon::parse($record->tgl_masuk);
                                                $tglKeluar = $record->tgl_keluar && $record->tgl_keluar != '0000-00-00'
                                                    ? Carbon::parse($record->tgl_keluar)
                                                    : Carbon::today();

                                                // Satu batch query — tidak loop query per hari
                                                $existingDates = \App\Models\DataHais::query()
                                                    ->where('no_rawat', $record->no_rawat)
                                                    ->whereBetween('tanggal', [
                                                        $tglMasuk->format('Y-m-d'),
                                                        $tglKeluar->format('Y-m-d'),
                                                    ])
                                                    ->pluck('tanggal')
                                                    ->map(fn($t) => Carbon::parse($t)->format('Y-m-d'))
                                                    ->flip()
                                                    ->all();

                                                $iconCheck = '<svg class="w-5 h-5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20" style="color:#10b981"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>';
                                                $iconX = '<svg class="w-5 h-5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20" style="color:#ef4444"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/></svg>';

                                                $html = '<div class="space-y-2">';
                                                for ($date = clone $tglMasuk; $date->lte($tglKeluar); $date->addDay()) {
                                                    $key = $date->format('Y-m-d');
                                                    $exists = array_key_exists($key, $existingDates);
                                                    $html .= '<div class="flex items-center gap-2">'
                                                        . ($exists ? $iconCheck : $iconX)
                                                        . '<span class="' . ($exists ? 'text-success-600' : 'text-danger-600') . '">'
                                                        . $date->format('d/m/Y') . '</span></div>';
                                                }
                                                $html .= '</div>';

                                                return new HtmlString($html);
                                            }),
                                    ])
                                    ->columnSpan(['lg' => 1]),
                            ])->columns(['lg' => 2]),
                        ])
                        ->action(function (array $data, KamarInap $record): void {
                            try {
                                DB::table('kamar_inap')
                                    ->where('no_rawat', $record->no_rawat)
                                    ->update([
                                        'tgl_keluar' => Carbon::parse($data['tgl_keluar'])->format('Y-m-d'),
                                        'jam_keluar' => Carbon::parse($data['tgl_keluar'])->format('H:i:s'),
                                        'stts_pulang' => $data['stts_pulang']
                                    ]);

                                Notification::make()
                                    ->title('Berhasil memulangkan pasien')
                                    ->success()
                                    ->send();
                            } catch (\Exception $e) {
                                Notification::make()
                                    ->title('Gagal memulangkan pasien')
                                    ->body($e->getMessage())
                                    ->danger()
                                    ->send();
                            }
                        }),
                    Action::make('ubah_status')
                        ->label('Ubah Status')
                        ->icon('heroicon-o-pencil-square')
                        ->modalHeading(fn(KamarInap $record) => new HtmlString("
                                <div>
                                    <h2 class='text-xl font-bold tracking-tight'>Ubah Status Pulang</h2>
                                    <p class='mt-1 text-gray-600'>
                                        {$record->nm_pasien} (RM: {$record->no_rkm_medis})<br>
                                        No. Rawat: {$record->no_rawat}
                                    </p>
                                </div>
                            "))
                        ->form([
                            Select::make('stts_pulang')
                                ->label('Status Pulang')
                                ->options([
                                    '-' => '-',
                                    'Pindah Kamar' => 'Pindah Kamar',
                                    'Sehat' => 'Sehat',
                                    'Rujuk' => 'Rujuk',
                                    'APS' => 'APS',
                                    '+' => '+',
                                    'Meninggal' => 'Meninggal',
                                    'Membaik' => 'Membaik',
                                    'Pulang Paksa' => 'Pulang Paksa',
                                    'Status Belum Lengkap' => 'Status Belum Lengkap',
                                    'Atas Persetujuan Dokter' => 'Atas Persetujuan Dokter',
                                    'Atas Permintaan Sendiri' => 'Atas Permintaan Sendiri',
                                    'Isoman' => 'Isoman',
                                    'Lain-lain' => 'Lain-lain'
                                ])
                                ->required()
                        ])
                        ->action(function (array $data, KamarInap $record): void {
                            DB::table('kamar_inap')
                                ->where('no_rawat', $record->no_rawat)
                                ->where('kd_kamar', $record->kd_kamar)
                                ->update(['stts_pulang' => $data['stts_pulang']]);

                            Notification::make()
                                ->title('Status pulang berhasil diubah')
                                ->success()
                                ->send();
                        }),
                ])
            ], position: ActionsPosition::BeforeColumns);
    }

    private static function bundlePatientInfoHtml(KamarInap $record): HtmlString
    {
        $namaPasien = e($record->regPeriksa?->pasien?->nm_pasien ?? '-');
        $noRawat = e($record->no_rawat ?? '-');
        $bangsal = e($record->kamar?->bangsal?->nm_bangsal ?? '-');
        $kdKamar = e($record->kd_kamar ?? '-');

        return new HtmlString("
            <div style=\"display:grid;grid-template-columns:repeat(auto-fit,minmax(160px,1fr));gap:0.65rem;padding:0.75rem 1rem;border-radius:0.75rem;background:#f0f9ff;border:1px solid #bae6fd;color:#0c4a6e;font-size:0.8125rem;line-height:1.35;\">
                <div>
                    <div style=\"font-size:0.68rem;font-weight:700;text-transform:uppercase;letter-spacing:0.04em;color:#0369a1;\">Pasien / No. Rawat</div>
                    <div style=\"font-weight:700;color:#0f172a;margin-top:0.1rem;\">{$namaPasien}</div>
                    <div style=\"font-size:0.75rem;color:#475569;\">{$noRawat}</div>
                </div>
                <div>
                    <div style=\"font-size:0.68rem;font-weight:700;text-transform:uppercase;letter-spacing:0.04em;color:#0369a1;\">Bangsal Rawat Inap (Otomatis)</div>
                    <div style=\"font-weight:700;color:#0f172a;margin-top:0.1rem;\">{$bangsal}</div>
                    <div style=\"font-size:0.75rem;color:#475569;\">Kamar: {$kdKamar}</div>
                </div>
            </div>
        ");
    }
}
