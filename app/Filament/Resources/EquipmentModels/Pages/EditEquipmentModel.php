<?php

namespace App\Filament\Resources\EquipmentModels\Pages;

use App\Filament\Resources\EquipmentModels\EquipmentModelResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\RestoreAction;
use Filament\Resources\Pages\EditRecord;

class EditEquipmentModel extends EditRecord
{
    protected static string $resource = EquipmentModelResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
            ForceDeleteAction::make(),
            RestoreAction::make(),
        ];
    }
}
