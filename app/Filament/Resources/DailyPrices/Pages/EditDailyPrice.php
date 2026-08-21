<?php

namespace App\Filament\Resources\DailyPrices\Pages;

use App\Filament\Resources\DailyPrices\DailyPriceResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditDailyPrice extends EditRecord
{
    protected static string $resource = DailyPriceResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
