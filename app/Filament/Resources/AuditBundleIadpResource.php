<?php

namespace App\Filament\Resources;

use App\Filament\Resources\AuditBundleIadpResource\Pages;
use App\Filament\Resources\AuditBundleIadpResource\Widgets;
use App\Models\AuditBundleIadp;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Support\Enums\FontWeight;
use Filament\Support\Enums\MaxWidth;
use Filament\Tables;
use Filament\Tables\Columns\ColumnGroup;
use Filament\Tables\Columns\IconColumn\IconColumnSize;
use Filament\Tables\Columns\Summarizers\Count;
use Filament\Tables\Columns\Summarizers\Summarizer;
use Filament\Tables\Enums\FiltersLayout;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder as EloquentBuilder;
use Illuminate\Database\Query\Builder as QueryBuilder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\HtmlString;

class AuditBundleIadpResource extends Resource
{
    protected static ?string $model = AuditBundleIadp::class;

    protected static ?string $navigationIcon = 'heroicon-o-document-text';
    protected static ?string $navigationGroup = 'Laporan Bundle';
    protected static ?string $navigationLabel = 'Bundle IADP';
    protected static ?string $modelLabel = 'Audit Bundle IADP';
    protected static ?string $pluralModelLabel = 'Audit Bundle IADP';
    protected static ?int $navigationSort = 10;

    private const INDICATORS = [
        'handhygiene' => ['1', 'HH', 'Hand Hygiene'],
        'apd' => ['2', 'APD', 'Alat Pelindung Diri'],
        'skin_antiseptik' => ['3', 'Skin', 'Skin Antiseptik'],
        'lokasi_iv' => ['4', 'IV', 'Pemilihan Lokasi IV'],
        'perawatan_rutin' => ['5', 'Rawat', 'Perawatan Rutin'],
    ];

    private static function makeIndicatorField(string $name, string $number, string $label, string $badgeClass): Forms\Components\ToggleButtons
    {
        return Forms\Components\ToggleButtons::make($name)
            ->label(new HtmlString("
                <div class=\"flex items-center gap-3 text-left\">
                    <span class=\"flex h-7 w-7 shrink-0 items-center justify-center rounded-lg text-xs font-black ring-1 {$badgeClass}\">{$number}</span>
                    <span class=\"text-sm font-bold text-gray-950 dark:text-white leading-tight\">{$label}</span>
                </div>
            "))
            ->extraAttributes(['class' => 'audit-momen-card audit-bundle-card'])
            ->options([
                'Ya' => 'Ya',
                'Tidak' => 'Tidak',
            ])
            ->colors([
                'Ya' => 'success',
                'Tidak' => 'danger',
            ])
            ->icons([
                'Ya' => 'heroicon-m-check',
                'Tidak' => 'heroicon-m-x-mark',
            ])
            ->inline()
            ->inlineLabel()
            ->default('Ya')
            ->required();
    }

    private static function makeIndicatorColumn(string $name, string $shortLabel, string $tooltip): Tables\Columns\IconColumn
    {
        return Tables\Columns\IconColumn::make($name)
            ->label($shortLabel)
            ->tooltip($tooltip)
            ->color(fn (?string $state): string => match ($state) {
                'Ya' => 'success',
                default => 'danger',
            })
            ->icon(fn (?string $state): string => match ($state) {
                'Ya' => 'heroicon-s-check-circle',
                default => 'heroicon-s-x-circle',
            })
            ->size(IconColumnSize::Large)
            ->alignCenter()
            ->summarize([
                Count::make()->label('Ya')->query(fn (QueryBuilder $query) => $query->where($name, 'Ya')),
                Count::make()->label('Tidak')->query(fn (QueryBuilder $query) => $query->where($name, 'Tidak')),
                Summarizer::make()->label('Rata-rata')->using(function (QueryBuilder $query) use ($name) {
                    $total = (clone $query)->count();
                    $ya = (clone $query)->where($name, 'Ya')->count();

                    return round($total === 0 ? 0 : ($ya / $total) * 100, 1);
                })->suffix('%'),
            ]);
    }

    public static function form(Form $form): Form
    {
        $badge = 'bg-sky-100 text-sky-800 ring-sky-700/20 dark:bg-sky-950/60 dark:text-sky-300 dark:ring-sky-500/30';

        return $form
            ->schema([
                Forms\Components\Grid::make(['default' => 1, 'sm' => 2, 'lg' => 3])
                    ->schema([
                        Forms\Components\DateTimePicker::make('tanggal')
                            ->label('Waktu Observasi')
                            ->default(now())
                            ->native(false)
                            ->displayFormat('d/m/Y H:i')
                            ->disabled(fn (string $context): bool => $context === 'edit')
                            ->dehydrated()
                            ->required(),

                        Forms\Components\Select::make('nik')
                            ->label('Petugas Medis')
                            ->relationship('pegawai', 'nama')
                            ->getOptionLabelFromRecordUsing(fn ($record) => $record->nama)
                            ->searchable(['nama', 'nik'])
                            ->preload()
                            ->required(),

                        Forms\Components\TextInput::make('no_rawat')
                            ->label('No. Rawat (Opsional)')
                            ->placeholder('Contoh: 2026/07/29/000001')
                            ->maxLength(17),
                    ]),

                Forms\Components\Section::make('Indikator Bundle Pencegahan IADP')
                    ->description('Evaluasi kepatuhan pencegahan Infeksi Aliran Darah Primer sesuai standar PPI.')
                    ->icon('heroicon-m-clipboard-document-check')
                    ->compact()
                    ->schema(
                        collect(self::INDICATORS)
                            ->map(fn (array $meta, string $col) => self::makeIndicatorField($col, $meta[0], $meta[2], $badge))
                            ->values()
                            ->all()
                    ),
            ]);
    }

    public static function table(Table $table): Table
    {
        $columns = array_keys(self::INDICATORS);
        $totalIndicators = count($columns);
        $yaExpr = implode(' + ', array_map(fn (string $c) => "({$c} = \"Ya\")", $columns));
        $yaCaseExpr = implode(' + ', array_map(fn (string $c) => "(CASE WHEN {$c} = 'Ya' THEN 1 ELSE 0 END)", $columns));
        $tidakCaseExpr = implode(' + ', array_map(fn (string $c) => "(CASE WHEN {$c} = 'Tidak' THEN 1 ELSE 0 END)", $columns));

        return $table
            ->query(
                AuditBundleIadp::query()
                    ->with(['pegawai', 'regPeriksa.pasien', 'regPeriksa.latestKamarInap.kamar.bangsal'])
                    ->orderBy('tanggal', 'desc')
                    ->select(
                        'audit_bundle_iadp.*',
                        DB::raw("ROUND(({$yaExpr}) / {$totalIndicators} * 100, 1) as ttl")
                    )
            )
            ->columns([
                Tables\Columns\TextColumn::make('tanggal')
                    ->label('Waktu Observasi')
                    ->dateTime('d M Y, H:i')
                    ->description(fn ($record): string => Carbon::parse($record->tanggal)->diffForHumans())
                    ->sortable(),

                Tables\Columns\TextColumn::make('pegawai.nama')
                    ->label('Petugas / Pasien')
                    ->icon('heroicon-m-user-circle')
                    ->weight(FontWeight::SemiBold)
                    ->description(function ($record): ?HtmlString {
                        $namaPasien = $record->regPeriksa?->pasien?->nm_pasien;
                        $bangsal = $record->regPeriksa?->latestKamarInap?->kamar?->bangsal?->nm_bangsal;
                        $noRawat = $record->no_rawat;

                        if (! $namaPasien && ! $noRawat && ! $bangsal) {
                            return null;
                        }

                        $parts = [];
                        if ($namaPasien) {
                            $parts[] = '<span class="font-medium text-gray-700 dark:text-gray-300">' . e($namaPasien) . '</span>';
                        }
                        if ($bangsal) {
                            $parts[] = '<span class="text-xs font-medium text-primary-600 dark:text-primary-400">Bangsal: ' . e($bangsal) . '</span>';
                        }
                        if ($noRawat) {
                            $parts[] = 'No. Rawat: ' . e($noRawat);
                        }

                        return new HtmlString(implode('<br>', $parts));
                    })
                    ->searchable(query: function (EloquentBuilder $query, string $search): EloquentBuilder {
                        return $query->where(function (EloquentBuilder $q) use ($search) {
                            $q->where('no_rawat', 'like', "%{$search}%")
                                ->orWhere('nik', 'like', "%{$search}%")
                                ->orWhereHas('pegawai', fn (EloquentBuilder $pq) => $pq->where('nama', 'like', "%{$search}%"))
                                ->orWhereHas('regPeriksa.pasien', fn (EloquentBuilder $pq) => $pq->where('nm_pasien', 'like', "%{$search}%"));
                        });
                    })
                    ->sortable(),

                ColumnGroup::make('Indikator Bundle IADP',
                    collect(self::INDICATORS)
                        ->map(fn (array $meta, string $col) => self::makeIndicatorColumn($col, $meta[1], "{$meta[0]}. {$meta[2]}"))
                        ->values()
                        ->all()
                ),

                Tables\Columns\TextColumn::make('ttl')
                    ->label('Kepatuhan')
                    ->badge()
                    ->formatStateUsing(function ($state, $record) use ($columns, $totalIndicators): string {
                        if ($state === null) {
                            return '-';
                        }
                        $ya = 0;
                        foreach ($columns as $col) {
                            if ($record->{$col} === 'Ya') {
                                $ya++;
                            }
                        }

                        return "{$ya}/{$totalIndicators} ({$state}%)";
                    })
                    ->color(fn ($state): string => match (true) {
                        (float) $state >= 85 => 'success',
                        (float) $state >= 75 => 'warning',
                        default => 'danger',
                    })
                    ->alignCenter()
                    ->sortable()
                    ->summarize([
                        Summarizer::make()->label('Ya')->using(fn (QueryBuilder $query) => (int) ((clone $query)->selectRaw("SUM({$yaCaseExpr}) as agg")->value('agg') ?? 0)),
                        Summarizer::make()->label('Tidak')->using(fn (QueryBuilder $query) => (int) ((clone $query)->selectRaw("SUM({$tidakCaseExpr}) as agg")->value('agg') ?? 0)),
                        Summarizer::make()->label('Rata-rata')->using(function (QueryBuilder $query) use ($yaCaseExpr, $totalIndicators) {
                            $totalRows = (clone $query)->count();
                            $totalWajib = $totalRows * $totalIndicators;
                            $totalYa = (int) ((clone $query)->selectRaw("SUM({$yaCaseExpr}) as agg")->value('agg') ?? 0);

                            return round($totalWajib === 0 ? 0 : ($totalYa / $totalWajib) * 100, 1);
                        })->suffix('%'),
                    ]),
            ])
            ->filters([
                Tables\Filters\Filter::make('tanggal')
                    ->columns(2)
                    ->columnSpan(['default' => 1, 'sm' => 2])
                    ->form([
                        Forms\Components\DatePicker::make('dari_tanggal')
                            ->label('Dari Tanggal')
                            ->placeholder('Pilih tanggal')
                            ->native(false),
                        Forms\Components\DatePicker::make('sampai_tanggal')
                            ->label('Sampai Tanggal')
                            ->placeholder('Pilih tanggal')
                            ->native(false),
                    ])
                    ->query(function (EloquentBuilder $query, array $data): EloquentBuilder {
                        return $query
                            ->when(
                                $data['dari_tanggal'],
                                fn (EloquentBuilder $query, $date): EloquentBuilder => $query->whereDate('tanggal', '>=', $date),
                            )
                            ->when(
                                $data['sampai_tanggal'],
                                fn (EloquentBuilder $query, $date): EloquentBuilder => $query->whereDate('tanggal', '<=', $date),
                            );
                    }),

                Tables\Filters\SelectFilter::make('kd_bangsal')
                    ->label('Bangsal Rawat Inap')
                    ->options(fn () => DB::table('bangsal')->where('kd_bangsal', '!=', '-')->orderBy('nm_bangsal')->pluck('nm_bangsal', 'kd_bangsal')->all())
                    ->searchable()
                    ->query(function (EloquentBuilder $query, array $data): EloquentBuilder {
                        if (empty($data['value'])) {
                            return $query;
                        }

                        return $query->whereHas('regPeriksa.kamarInaps.kamar', fn (EloquentBuilder $q) => $q->where('kd_bangsal', $data['value']));
                    }),

                Tables\Filters\SelectFilter::make('nik')
                    ->label('Petugas Medis')
                    ->placeholder('Semua Petugas')
                    ->relationship('pegawai', 'nama')
                    ->searchable()
                    ->preload(),
            ], layout: FiltersLayout::AboveContent)
            ->filtersFormColumns(['default' => 1, 'sm' => 2, 'lg' => 4])
            ->actions([
                Tables\Actions\EditAction::make()
                    ->icon('heroicon-m-pencil-square')
                    ->modalHeading('Ubah Audit Bundle IADP')
                    ->modalWidth(MaxWidth::ExtraLarge),
                Tables\Actions\DeleteAction::make()
                    ->icon('heroicon-m-trash'),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->paginationPageOptions([10, 25, 50, 100])
            ->defaultPaginationPageOption(25);
    }

    public static function getWidgets(): array
    {
        return [
            Widgets\AuditBundleIadpStats::class,
            Widgets\IadpChart::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ManageAuditBundleIadps::route('/'),
        ];
    }
}
