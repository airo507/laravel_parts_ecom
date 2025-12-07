<?php

namespace App\Filament\Resources\EquipmentModels\Pages;

use App\Filament\Resources\EquipmentModels\EquipmentModelResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListEquipmentModels extends ListRecords
{
    protected static string $resource = EquipmentModelResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
