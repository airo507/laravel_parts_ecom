<?php

namespace App\Filament\Resources\CarModels\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class CarModelForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('car_brand_id')
                    ->relationship('carBrand', 'name')
                    ->required(),
                TextInput::make('name')
                    ->required(),
            ]);
    }
}
