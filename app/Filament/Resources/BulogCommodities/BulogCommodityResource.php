<?php

namespace App\Filament\Resources\BulogCommodities;

use App\Filament\Resources\BulogCommodities\Pages\CreateBulogCommodity;
use App\Filament\Resources\BulogCommodities\Pages\EditBulogCommodity;
use App\Filament\Resources\BulogCommodities\Pages\ListBulogCommodities;
use App\Filament\Resources\BulogCommodities\Schemas\BulogCommodityForm;
use App\Filament\Resources\BulogCommodities\Tables\BulogCommoditiesTable;
use App\Models\BulogCommodity;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class BulogCommodityResource extends Resource
{
    protected static ?string $model = BulogCommodity::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-currency-dollar';
    protected static ?string $navigationLabel = 'Konfigurasi HET Bulog';
    protected static ?string $modelLabel = 'HET Bulog';

    protected static ?string $recordTitleAttribute = 'alias_name';

    public static function form(Schema $schema): Schema
    {
        return BulogCommodityForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return BulogCommoditiesTable::configure($table);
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
            'index' => ListBulogCommodities::route('/'),
            'edit' => EditBulogCommodity::route('/{record}/edit'),
        ];
    }
    
    public static function canCreate(): bool
    {
        return false;
    }
}
