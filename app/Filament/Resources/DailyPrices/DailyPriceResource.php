<?php

namespace App\Filament\Resources\DailyPrices;

use App\Filament\Resources\DailyPrices\Pages\CreateDailyPrice;
use App\Filament\Resources\DailyPrices\Pages\EditDailyPrice;
use App\Filament\Resources\DailyPrices\Pages\ListDailyPrices;
use App\Filament\Resources\DailyPrices\Schemas\DailyPriceForm;
use App\Filament\Resources\DailyPrices\Tables\DailyPricesTable;
use App\Models\DailyPrice;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class DailyPriceResource extends Resource
{
    protected static ?string $model = DailyPrice::class;

    protected static ?string $navigationLabel = 'Input Harga Harian';
    protected static ?string $pluralModelLabel = 'Data Harga Harian';
    protected static ?string $modelLabel = 'Harga Harian';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    public static function form(Schema $schema): Schema
    {
        return DailyPriceForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return DailyPricesTable::configure($table);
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
            'index' => ListDailyPrices::route('/'),
            'create' => CreateDailyPrice::route('/create'),
            'edit' => EditDailyPrice::route('/{record}/edit'),
        ];
    }
}
