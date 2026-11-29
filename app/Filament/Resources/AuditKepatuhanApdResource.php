<?php

namespace App\Filament\Resources;

use App\Filament\Resources\AuditKepatuhanApdResource\Pages;
use App\Filament\Resources\AuditKepatuhanApdResource\Widgets;
use App\Models\AuditKepatuhanApd;
use App\Models\Pegawai;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Support\Enums\FontWeight;
use Filament\Support\Enums\MaxWidth;
use Filament\Tables;
use Filament\Tables\Columns\ColumnGroup;
use Filament\Tables\Columns\IconColumn\IconColumnSize;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\HtmlString;

class AuditKepatuhanApdResource extends Resource
{
    protected static ?string $model = AuditKepatuhanApd::class;

    protected static ?string $navigationIcon = 'heroicon-o-shield-check';
    protected static ?string $navigationGroup = 'Audit';
    protected static ?string $navigationLabel = 'Audit Kepatuhan APD';
    protected static ?string $modelLabel = 'Audit Kepatuhan APD';
    protected static ?string $pluralModelLabel = 'Audit Kepatuhan APD';
    protected static ?int $navigationSort = -9;

    public static function form(Form $form): Form
    {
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
                            ->getOptionLabelFromRecordUsing(fn (Model $record) => $record->nama)
                            ->searchable(['nama', 'nik'])
                            ->preload()
                            ->required(),

                        Forms\Components\TextInput::make('tindakan')
                            ->label('Tindakan / Prosedur')
                            ->placeholder('Contoh: Rawat Luka, Pemasangan IVL, Operasi')
                            ->required()
                            ->maxLength(50),
                    ]),

                Forms\Components\Section::make('Indikator Penggunaan Alat Pelindung Diri (APD)')
                    ->description('Evaluasi kepatuhan pemakaian APD petugas medis sesuai standar Akreditasi PPI dan indikasi tindakan.')
                    ->icon('heroicon-m-shield-check')
                    ->compact()
                    ->schema([
                        Forms\Components\ToggleButtons::make('topi')
                            ->label(new HtmlString('
                                <div class="flex items-center gap-3 text-left">
                                    <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-lg bg-sky-100 text-xs font-black text-sky-800 ring-1 ring-sky-700/20 dark:bg-sky-950/60 dark:text-sky-300 dark:ring-sky-500/30">1</span>
                                    <span class="text-sm font-bold text-gray-950 dark:text-white leading-tight">Topi / Penutup Kepala</span>
                                </div>
                            '))
                            ->extraAttributes(['class' => 'audit-momen-card audit-apd-card'])
                            ->options([
                                'Ya' => 'Ya',
                                'Tidak' => 'Tidak',
                                'Na' => 'N/A',
                            ])
                            ->colors([
                                'Ya' => 'success',
                                'Tidak' => 'danger',
                                'Na' => 'gray',
                            ])
                            ->icons([
                                'Ya' => 'heroicon-m-check',
                                'Tidak' => 'heroicon-m-x-mark',
                                'Na' => 'heroicon-m-minus',
                            ])
                            ->inline()
                            ->inlineLabel()
                            ->default('Ya')
                            ->required(),

                        Forms\Components\ToggleButtons::make('masker')
                            ->label(new HtmlString('
                                <div class="flex items-center gap-3 text-left">
                                    <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-lg bg-indigo-100 text-xs font-black text-indigo-800 ring-1 ring-indigo-700/20 dark:bg-indigo-950/60 dark:text-indigo-300 dark:ring-indigo-500/30">2</span>
                                    <span class="text-sm font-bold text-gray-950 dark:text-white leading-tight">Masker</span>
                                </div>
                            '))
                            ->extraAttributes(['class' => 'audit-momen-card audit-apd-card'])
                            ->options([
                                'Ya' => 'Ya',
                                'Tidak' => 'Tidak',
                                'Na' => 'N/A',
                            ])
                            ->colors([
                                'Ya' => 'success',
                                'Tidak' => 'danger',
                                'Na' => 'gray',
                            ])
                            ->icons([
                                'Ya' => 'heroicon-m-check',
                                'Tidak' => 'heroicon-m-x-mark',
                                'Na' => 'heroicon-m-minus',
                            ])
                            ->inline()
                            ->inlineLabel()
                            ->default('Ya')
                            ->required(),

                        Forms\Components\ToggleButtons::make('kacamata')
                            ->label(new HtmlString('
                                <div class="flex items-center gap-3 text-left">
                                    <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-lg bg-amber-100 text-xs font-black text-amber-800 ring-1 ring-amber-700/20 dark:bg-amber-950/60 dark:text-amber-300 dark:ring-amber-500/30">3</span>
                                    <span class="text-sm font-bold text-gray-950 dark:text-white leading-tight">Kacamata / Goggles / Face Shield</span>
                                </div>
                            '))
                            ->extraAttributes(['class' => 'audit-momen-card audit-apd-card'])
                            ->options([
                                'Ya' => 'Ya',
                                'Tidak' => 'Tidak',
                                'Na' => 'N/A',
                            ])
                            ->colors([
                                'Ya' => 'success',
                                'Tidak' => 'danger',
                                'Na' => 'gray',
                            ])
                            ->icons([
                                'Ya' => 'heroicon-m-check',
                                'Tidak' => 'heroicon-m-x-mark',
                                'Na' => 'heroicon-m-minus',
                            ])
                            ->inline()
                            ->inlineLabel()
                            ->default('Ya')
                            ->required(),

                        Forms\Components\ToggleButtons::make('sarungtangan')
                            ->label(new HtmlString('
                                <div class="flex items-center gap-3 text-left">
                                    <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-lg bg-emerald-100 text-xs font-black text-emerald-800 ring-1 ring-emerald-700/20 dark:bg-emerald-950/60 dark:text-emerald-300 dark:ring-emerald-500/30">4</span>
                                    <span class="text-sm font-bold text-gray-950 dark:text-white leading-tight">Sarung Tangan</span>
                                </div>
                            '))
                            ->extraAttributes(['class' => 'audit-momen-card audit-apd-card'])
                            ->options([
                                'Ya' => 'Ya',
                                'Tidak' => 'Tidak',
                                'Na' => 'N/A',
                            ])
                            ->colors([
                                'Ya' => 'success',
                                'Tidak' => 'danger',
                                'Na' => 'gray',
                            ])
                            ->icons([
                                'Ya' => 'heroicon-m-check',
                                'Tidak' => 'heroicon-m-x-mark',
                                'Na' => 'heroicon-m-minus',
                            ])
                            ->inline()
                            ->inlineLabel()
                            ->default('Ya')
                            ->required(),

                        Forms\Components\ToggleButtons::make('apron')
                            ->label(new HtmlString('
                                <div class="flex items-center gap-3 text-left">
                                    <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-lg bg-purple-100 text-xs font-black text-purple-800 ring-1 ring-purple-700/20 dark:bg-purple-950/60 dark:text-purple-300 dark:ring-purple-500/30">5</span>
                                    <span class="text-sm font-bold text-gray-950 dark:text-white leading-tight">Apron / Gaun Pelindung</span>
                                </div>
                            '))
                            ->extraAttributes(['class' => 'audit-momen-card audit-apd-card'])
                            ->options([
                                'Ya' => 'Ya',
                                'Tidak' => 'Tidak',
                                'Na' => 'N/A',
                            ])
                            ->colors([
                                'Ya' => 'success',
                                'Tidak' => 'danger',
                                'Na' => 'gray',
                            ])
                            ->icons([
                                'Ya' => 'heroicon-m-check',
                                'Tidak' => 'heroicon-m-x-mark',
                                'Na' => 'heroicon-m-minus',
                            ])
                            ->inline()
                            ->inlineLabel()
                            ->default('Ya')
                            ->required(),

                        Forms\Components\ToggleButtons::make('sepatu')
                            ->label(new HtmlString('
                                <div class="flex items-center gap-3 text-left">
                                    <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-lg bg-teal-100 text-xs font-black text-teal-800 ring-1 ring-teal-700/20 dark:bg-teal-950/60 dark:text-teal-300 dark:ring-teal-500/30">6</span>
                                    <span class="text-sm font-bold text-gray-950 dark:text-white leading-tight">Sepatu Pelindung / Boots</span>
                                </div>
                            '))
                            ->extraAttributes(['class' => 'audit-momen-card audit-apd-card'])
                            ->options([
                                'Ya' => 'Ya',
                                'Tidak' => 'Tidak',
                                'Na' => 'N/A',
                            ])
                            ->colors([
                                'Ya' => 'success',
                                'Tidak' => 'danger',
                                'Na' => 'gray',
                            ])
                            ->icons([
                                'Ya' => 'heroicon-m-check',
                                'Tidak' => 'heroicon-m-x-mark',
                                'Na' => 'heroicon-m-minus',
                            ])
                            ->inline()
                            ->inlineLabel()
                            ->default('Ya')
                            ->required(),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->query(
                AuditKepatuhanApd::query()
                    ->with('pegawai')
                    ->orderBy('tanggal', 'desc')
                    ->select(
                        'audit_kepatuhan_apd.*',
                        DB::raw('ROUND(((topi = "Ya") + (masker = "Ya") + (kacamata = "Ya") + (sarungtangan = "Ya") + (apron = "Ya") + (sepatu = "Ya")) / NULLIF(6 - ((topi = "Na") + (masker = "Na") + (kacamata = "Na") + (sarungtangan = "Na") + (apron = "Na") + (sepatu = "Na")), 0) * 100, 1) as ttl')
                    )
            )
            ->columns([
                Tables\Columns\TextColumn::make('tanggal')
                    ->label('Waktu Observasi')
                    ->dateTime('d M Y, H:i')
                    ->description(fn ($record): string => Carbon::parse($record->tanggal)->diffForHumans())
                    ->sortable(),

                Tables\Columns\TextColumn::make('pegawai.nama')
                    ->label('Petugas Medis')
                    ->icon('heroicon-m-user-circle')
                    ->weight(FontWeight::SemiBold)
                    ->description(fn ($record): string => 'NIK: ' . ($record->nik ?? '-'))
                    ->searchable(['nama', 'nik'])
                    ->sortable(),

                Tables\Columns\TextColumn::make('tindakan')
                    ->label('Tindakan')
                    ->icon('heroicon-m-clipboard-document-list')
                    ->searchable()
                    ->sortable(),

                ColumnGroup::make('Indikator Penggunaan APD', [
                    Tables\Columns\IconColumn::make('topi')
                        ->label('Topi')
                        ->tooltip('1. Topi / Penutup Kepala')
                        ->color(fn (string $state): string => match ($state) {
                            'Ya' => 'success',
                            'Tidak' => 'danger',
                            default => 'gray',
                        })
                        ->icon(fn (string $state): string => match ($state) {
                            'Ya' => 'heroicon-s-check-circle',
                            'Tidak' => 'heroicon-s-x-circle',
                            default => 'heroicon-s-minus-circle',
                        })
                        ->size(IconColumnSize::Large)
                        ->alignCenter(),

                    Tables\Columns\IconColumn::make('masker')
                        ->label('Masker')
                        ->tooltip('2. Masker')
                        ->color(fn (string $state): string => match ($state) {
                            'Ya' => 'success',
                            'Tidak' => 'danger',
                            default => 'gray',
                        })
                        ->icon(fn (string $state): string => match ($state) {
                            'Ya' => 'heroicon-s-check-circle',
                            'Tidak' => 'heroicon-s-x-circle',
                            default => 'heroicon-s-minus-circle',
                        })
                        ->size(IconColumnSize::Large)
                        ->alignCenter(),

                    Tables\Columns\IconColumn::make('kacamata')
                        ->label('Kacamata')
                        ->tooltip('3. Kacamata / Goggles / Face Shield')
                        ->color(fn (string $state): string => match ($state) {
                            'Ya' => 'success',
                            'Tidak' => 'danger',
                            default => 'gray',
                        })
                        ->icon(fn (string $state): string => match ($state) {
                            'Ya' => 'heroicon-s-check-circle',
                            'Tidak' => 'heroicon-s-x-circle',
                            default => 'heroicon-s-minus-circle',
                        })
                        ->size(IconColumnSize::Large)
                        ->alignCenter(),

                    Tables\Columns\IconColumn::make('sarungtangan')
                        ->label('Sarung Tangan')
                        ->tooltip('4. Sarung Tangan')
                        ->color(fn (string $state): string => match ($state) {
                            'Ya' => 'success',
                            'Tidak' => 'danger',
                            default => 'gray',
                        })
                        ->icon(fn (string $state): string => match ($state) {
                            'Ya' => 'heroicon-s-check-circle',
                            'Tidak' => 'heroicon-s-x-circle',
                            default => 'heroicon-s-minus-circle',
                        })
                        ->size(IconColumnSize::Large)
                        ->alignCenter(),

                    Tables\Columns\IconColumn::make('apron')
                        ->label('Apron')
                        ->tooltip('5. Apron / Gaun Pelindung')
                        ->color(fn (string $state): string => match ($state) {
                            'Ya' => 'success',
                            'Tidak' => 'danger',
                            default => 'gray',
                        })
                        ->icon(fn (string $state): string => match ($state) {
                            'Ya' => 'heroicon-s-check-circle',
                            'Tidak' => 'heroicon-s-x-circle',
                            default => 'heroicon-s-minus-circle',
                        })
                        ->size(IconColumnSize::Large)
                        ->alignCenter(),

                    Tables\Columns\IconColumn::make('sepatu')
                        ->label('Sepatu')
                        ->tooltip('6. Sepatu Pelindung / Boots')
                        ->color(fn (string $state): string => match ($state) {
                            'Ya' => 'success',
                            'Tidak' => 'danger',
                            default => 'gray',
                        })
                        ->icon(fn (string $state): string => match ($state) {
                            'Ya' => 'heroicon-s-check-circle',
                            'Tidak' => 'heroicon-s-x-circle',
                            default => 'heroicon-s-minus-circle',
                        })
                        ->size(IconColumnSize::Large)
                        ->alignCenter(),
                ]),

                Tables\Columns\TextColumn::make('ttl')
                    ->label('Kepatuhan')
                    ->badge()
                    ->formatStateUsing(function ($state, $record): string {
                        if ($state === null) return '-';
                        $ya = ($record->topi === 'Ya' ? 1 : 0)
                            + ($record->masker === 'Ya' ? 1 : 0)
                            + ($record->kacamata === 'Ya' ? 1 : 0)
                            + ($record->sarungtangan === 'Ya' ? 1 : 0)
                            + ($record->apron === 'Ya' ? 1 : 0)
                            + ($record->sepatu === 'Ya' ? 1 : 0);
                        $na = ($record->topi === 'Na' ? 1 : 0)
                            + ($record->masker === 'Na' ? 1 : 0)
                            + ($record->kacamata === 'Na' ? 1 : 0)
                            + ($record->sarungtangan === 'Na' ? 1 : 0)
                            + ($record->apron === 'Na' ? 1 : 0)
                            + ($record->sepatu === 'Na' ? 1 : 0);
                        $totalWajib = 6 - $na;
                        if ($totalWajib <= 0) return 'N/A';
                        return "{$ya}/{$totalWajib} ({$state}%)";
                    })
                    ->color(fn ($state): string => match (true) {
                        $state === null => 'gray',
                        (float) $state >= 85 => 'success',
                        (float) $state >= 75 => 'warning',
                        default => 'danger',
                    })
                    ->alignCenter()
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\Filter::make('tanggal')
                    ->form([
                        Forms\Components\DatePicker::make('dari_tanggal')
                            ->label('Dari Tanggal')
                            ->native(false),
                        Forms\Components\DatePicker::make('sampai_tanggal')
                            ->label('Sampai Tanggal')
                            ->native(false),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when(
                                $data['dari_tanggal'],
                                fn (Builder $query, $date): Builder => $query->whereDate('tanggal', '>=', $date),
                            )
                            ->when(
                                $data['sampai_tanggal'],
                                fn (Builder $query, $date): Builder => $query->whereDate('tanggal', '<=', $date),
                            );
                    }),

                Tables\Filters\SelectFilter::make('nik')
                    ->label('Petugas Medis')
                    ->relationship('pegawai', 'nama')
                    ->searchable()
                    ->preload(),
            ])
            ->actions([
                Tables\Actions\EditAction::make()
                    ->icon('heroicon-m-pencil-square')
                    ->modalHeading('Ubah Evaluasi Kepatuhan APD')
                    ->modalWidth(MaxWidth::ExtraLarge),
                Tables\Actions\DeleteAction::make()
                    ->icon('heroicon-m-trash'),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getWidgets(): array
    {
        return [
            Widgets\AuditKepatuhanApdStats::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ManageAuditKepatuhanApds::route('/'),
        ];
    }
}
