<?php

namespace App\Filament\Resources\BulogCommodities\Pages;

use App\Filament\Resources\BulogCommodities\BulogCommodityResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListBulogCommodities extends ListRecords
{
    protected static string $resource = BulogCommodityResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
