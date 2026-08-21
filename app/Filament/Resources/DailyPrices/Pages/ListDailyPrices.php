<?php

namespace App\Filament\Resources\DailyPrices\Pages;

use App\Filament\Resources\DailyPrices\DailyPriceResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListDailyPrices extends ListRecords
{
    protected static string $resource = DailyPriceResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
