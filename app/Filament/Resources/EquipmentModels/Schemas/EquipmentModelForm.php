<?php

namespace App\Filament\Resources\EquipmentModels\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class EquipmentModelForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required(),
                Select::make('product_group_id')
                    ->relationship('product_group', 'name')
                    ->searchable()
                    ->preload()
                    ->required()
            ]);
    }
}
