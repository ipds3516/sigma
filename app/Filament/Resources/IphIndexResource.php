<?php

namespace App\Filament\Resources;

use App\Filament\Resources\IphIndexResource\Pages;
use App\Models\IphIndex;
use Filament\Forms;
use Filament\Schemas\Schema;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Validation\Rule;

class IphIndexResource extends Resource
{
    protected static ?string $model = IphIndex::class;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-chart-bar';
    
    protected static ?string $navigationLabel = 'IPH';
    
    protected static ?string $modelLabel = 'IPH';
    
    protected static ?string $pluralModelLabel = 'IPH';

    public static function form(Schema $form): Schema
    {
        return $form
            ->schema([
                Forms\Components\Select::make('region_id')
                    ->relationship(
                        'region', 
                        'nama',
                        fn (Builder $query) => $query->whereIn('kode_kab_kota', ['35', '3515', '3516', '3517', '3576'])
                    )
                    ->required()
                    ->label('Region'),
                    
                Forms\Components\TextInput::make('tahun')
                    ->required()
                    ->numeric()
                    ->default(2026)
                    ->minValue(2025)
                    ->label('Tahun'),
                    
                Forms\Components\Select::make('bulan')
                    ->required()
                    ->options([
                        1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
                        5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
                        9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
                    ])
                    ->label('Bulan'),
                    
                Forms\Components\Select::make('minggu')
                    ->required()
                    ->options([
                        1 => 'I',
                        2 => 'II',
                        3 => 'III',
                        4 => 'IV',
                        5 => 'V',
                    ])
                    ->rule(
                        fn ($get, ?IphIndex $record) => Rule::unique('iph_indices', 'minggu')
                            ->where('region_id', $get('region_id'))
                            ->where('tahun', $get('tahun'))
                            ->where('bulan', $get('bulan'))
                            ->ignore($record)
                    )
                    ->validationMessages([
                        'unique' => 'Data IPH untuk region dan periode ini sudah ada.',
                    ])
                    ->label('Minggu'),
                    
                Forms\Components\TextInput::make('perubahan_iph')
                    ->required()
                    ->numeric()
                    ->step('0.0001')
                    ->label('Perubahan IPH'),
                    
                Forms\Components\Select::make('status')
                    ->options([
                        'Naik' => 'Naik',
                        'Turun' => 'Turun',
                        'Tetap' => 'Tetap',
                    ])
                    ->nullable()
                    ->label('Status'),

                Forms\Components\TextInput::make('ranking_nasional')
                    ->numeric()
                    ->nullable()
                    ->label('Ranking Nasional'),
                    
                Forms\Components\TextInput::make('ranking_se_jawa')
                    ->numeric()
                    ->nullable()
                    ->label('Ranking Se-Jawa'),
                    
                Forms\Components\TextInput::make('ranking_jawa_timur')
                    ->numeric()
                    ->nullable()
                    ->label('Ranking Jawa Timur'),
                    
                Forms\Components\Repeater::make('commodities')
                    ->relationship('commodities')
                    ->schema([
                        Forms\Components\Select::make('nama_komoditas')
                            ->options(\App\Models\Variant::pluck('nama', 'nama'))
                            ->searchable()
                            ->required()
                            ->label('Nama Komoditas'),
                        Forms\Components\TextInput::make('andil')
                            ->required()
                            ->numeric()
                            ->step('0.0001')
                            ->label('Andil'),
                        Forms\Components\TextInput::make('harga')
                            ->numeric()
                            ->nullable()
                            ->label('Harga Aktual (Rp)'),
                        Forms\Components\TextInput::make('urutan')
                            ->required()
                            ->numeric()
                            ->default(0)
                            ->label('Urutan'),
                        Forms\Components\Select::make('variant_id')
                            ->relationship('variant', 'nama')
                            ->nullable()
                            ->searchable()
                            ->label('Variant SP2KP (Opsional)'),
                    ])
                    ->columns(4)
                    ->columnSpanFull()
                    ->label('Komoditas Penyumbang'),
                    
                Forms\Components\Textarea::make('keterangan')
                    ->nullable()
                    ->columnSpanFull()
                    ->label('Keterangan'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('region.nama')
                    ->label('Region')
                    ->searchable()
                    ->sortable(),
                    
                Tables\Columns\TextColumn::make('tahun')
                    ->label('Tahun')
                    ->sortable(),
                    
                Tables\Columns\TextColumn::make('bulan')
                    ->label('Bulan')
                    ->formatStateUsing(fn ($state) => [
                        1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
                        5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
                        9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
                    ][$state] ?? $state)
                    ->sortable(),
                    
                Tables\Columns\TextColumn::make('minggu')
                    ->label('Minggu')
                    ->sortable(),
                    
                Tables\Columns\TextColumn::make('perubahan_iph')
                    ->label('Perubahan IPH')
                    ->numeric(
                        decimalPlaces: 4,
                        decimalSeparator: ',',
                        thousandsSeparator: '.',
                    )
                    ->sortable(),
                    
                Tables\Columns\TextColumn::make('ranking_nasional')
                    ->label('R. Nasional')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                    
                Tables\Columns\TextColumn::make('ranking_se_jawa')
                    ->label('R. Jawa')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                    
                Tables\Columns\TextColumn::make('ranking_jawa_timur')
                    ->label('R. Jatim')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                    
                Tables\Columns\TextColumn::make('status')
                    ->label('Status')
                    ->searchable()
                    ->sortable(),
                    
                Tables\Columns\TextColumn::make('creator.name')
                    ->label('Created By')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                    
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Created At')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                Tables\Filters\SelectFilter::make('region_id')
                    ->relationship('region', 'nama')
                    ->label('Region'),
                Tables\Filters\SelectFilter::make('tahun')
                    ->options(fn () => IphIndex::query()->distinct()->pluck('tahun', 'tahun')->toArray())
                    ->label('Tahun'),
                Tables\Filters\SelectFilter::make('bulan')
                    ->options([
                        1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
                        5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
                        9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
                    ])
                    ->label('Bulan'),
                Tables\Filters\SelectFilter::make('status')
                    ->options([
                        'Naik' => 'Naik',
                        'Turun' => 'Turun',
                        'Tetap' => 'Tetap',
                    ])
                    ->label('Status'),
            ])
            ->actions([
                \Filament\Actions\EditAction::make(),
                \Filament\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                \Filament\Actions\BulkActionGroup::make([
                    \Filament\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListIphIndices::route('/'),
            'create' => Pages\CreateIphIndex::route('/create'),
            'edit' => Pages\EditIphIndex::route('/{record}/edit'),
        ];
    }
}
