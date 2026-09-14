<?php

namespace App\Filament\Resources\BulogCommodities\Pages;

use App\Filament\Resources\BulogCommodities\BulogCommodityResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditBulogCommodity extends EditRecord
{
    protected static string $resource = BulogCommodityResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
