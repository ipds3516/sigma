<?php

namespace App\Filament\Resources\IphIndexResource\Pages;

use App\Filament\Resources\IphIndexResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditIphIndex extends EditRecord
{
    protected static string $resource = IphIndexResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
