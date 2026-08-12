<?php

namespace App\Filament\Resources\IphIndexResource\Pages;

use App\Filament\Resources\IphIndexResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateIphIndex extends CreateRecord
{
    protected static string $resource = IphIndexResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['created_by'] = auth()->id();
        return $data;
    }
}
