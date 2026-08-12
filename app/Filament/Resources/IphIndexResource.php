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
                        fn (Builder $query) => $query->whereIn('kode_kab_kota', ['3515', '3516', '3517', '3576'])
                    )
                    ->required()
                    ->label('Region'),
                    
                Forms\Components\DatePicker::make('periode_mulai')
                    ->required()
                    ->label('Periode Mulai'),
                    
                Forms\Components\DatePicker::make('periode_akhir')
                    ->required()
                    ->afterOrEqual('periode_mulai')
                    ->rule(
                        fn (Forms\Get $get, ?IphIndex $record) => Rule::unique('iph_indices', 'periode_akhir')
                            ->where('region_id', $get('region_id'))
                            ->where('periode_mulai', $get('periode_mulai'))
                            ->ignore($record)
                    )
                    ->validationMessages([
                        'unique' => 'Data IPH untuk region dan periode ini sudah ada.',
                    ])
                    ->label('Periode Akhir'),
                    
                Forms\Components\TextInput::make('minggu')
                    ->numeric()
                    ->nullable()
                    ->label('Minggu'),
                    
                Forms\Components\TextInput::make('nilai_iph')
                    ->required()
                    ->numeric()
                    ->step('0.0001')
                    ->label('Nilai IPH'),
                    
                Forms\Components\Select::make('status')
                    ->options([
                        'Naik' => 'Naik',
                        'Turun' => 'Turun',
                        'Tetap' => 'Tetap',
                    ])
                    ->nullable()
                    ->label('Status'),
                    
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
                    
                Tables\Columns\TextColumn::make('periode_mulai')
                    ->label('Periode Mulai')
                    ->date('d M Y')
                    ->sortable(),
                    
                Tables\Columns\TextColumn::make('periode_akhir')
                    ->label('Periode Akhir')
                    ->date('d M Y')
                    ->sortable(),
                    
                Tables\Columns\TextColumn::make('minggu')
                    ->label('Minggu')
                    ->sortable(),
                    
                Tables\Columns\TextColumn::make('nilai_iph')
                    ->label('Nilai IPH')
                    ->numeric(
                        decimalPlaces: 4,
                        decimalSeparator: ',',
                        thousandsSeparator: '.',
                    )
                    ->sortable(),
                    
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
            ->defaultSort('periode_mulai', 'desc')
            ->filters([
                Tables\Filters\SelectFilter::make('region_id')
                    ->relationship('region', 'nama')
                    ->label('Region'),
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
