<?php

namespace App\Filament\Resources\BulogCommodities\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class BulogCommodityForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('alias_name')
                    ->label('Nama Komoditas')
                    ->required()
                    ->disabled(),
                TextInput::make('het')
                    ->label('Harga Eceran Tertinggi (HET)')
                    ->numeric()
                    ->prefix('Rp')
                    ->required(),
            ]);
    }
}
