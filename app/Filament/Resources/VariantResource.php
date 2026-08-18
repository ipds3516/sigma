<?php

namespace App\Filament\Resources;

use App\Filament\Resources\VariantResource\Pages;
use App\Models\Variant;
use Filament\Forms;
use Filament\Schemas\Schema;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class VariantResource extends Resource
{
    protected static ?string $model = Variant::class;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-rectangle-stack';
    
    protected static ?string $navigationLabel = 'Variants';
    
    protected static ?string $modelLabel = 'Variant';

    public static function form(Schema $form): Schema
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('sp2kp_variant_id')
                    ->disabled()
                    ->label('SP2KP Variant ID'),
                Forms\Components\TextInput::make('nama')
                    ->disabled()
                    ->label('Nama'),
                Forms\Components\TextInput::make('kode')
                    ->disabled()
                    ->label('Kode'),
                Forms\Components\TextInput::make('komoditas')
                    ->disabled()
                    ->label('Komoditas'),
                Forms\Components\TextInput::make('satuan')
                    ->disabled()
                    ->label('Satuan'),
                Forms\Components\Toggle::make('is_public')
                    ->label('Is Public'),
                Forms\Components\Toggle::make('is_active')
                    ->label('Is Active'),
                Forms\Components\FileUpload::make('icon_path')
                    ->label('Icon Komoditas')
                    ->disk('public')
                    ->directory('commodity-icons')
                    ->acceptedFileTypes(['image/svg+xml', 'image/png', 'image/webp', 'image/jpeg', 'image/jpg'])
                    ->maxSize(2048),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('icon_path')
                    ->label('Icon')
                    ->disk('public')
                    ->circular()
                    ->defaultImageUrl(url('/sigma.svg')),
                Tables\Columns\TextColumn::make('sp2kp_variant_id')
                    ->label('SP2KP ID')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('nama')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('kode')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('komoditas')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('satuan')
                    ->searchable(),
                Tables\Columns\IconColumn::make('is_public')
                    ->boolean()
                    ->sortable(),
                Tables\Columns\IconColumn::make('is_active')
                    ->boolean()
                    ->sortable(),
                Tables\Columns\TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\TernaryFilter::make('is_public'),
                Tables\Filters\TernaryFilter::make('is_active'),
            ])
            ->actions([
                \Filament\Actions\EditAction::make(),
            ])
            ->bulkActions([
                // Read-oriented, no bulk delete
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
            'index' => Pages\ListVariants::route('/'),
            'edit' => Pages\EditVariant::route('/{record}/edit'),
        ];
    }

    public static function canCreate(): bool
    {
        return false;
    }
}
