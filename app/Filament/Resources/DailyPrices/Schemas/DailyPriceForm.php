<?php

namespace App\Filament\Resources\DailyPrices\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class DailyPriceForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('variant_id')
                    ->relationship('variant', 'nama')
                    ->searchable()
                    ->preload()
                    ->required()
                    ->label('Komoditas (Variant)'),
                Select::make('region_id')
                    ->relationship('region', 'nama')
                    ->searchable()
                    ->preload()
                    ->required()
                    ->default(fn () => \App\Models\Region::where('kode_kab_kota', '3516')->value('id'))
                    ->label('Wilayah (Region)'),
                DatePicker::make('tanggal')
                    ->required()
                    ->default(now())
                    ->label('Tanggal'),
                TextInput::make('harga')
                    ->numeric()
                    ->prefix('Rp')
                    ->label('Harga'),
                TextInput::make('source')
                    ->default('Manual')
                    ->label('Sumber Data'),
            ]);
    }
}
