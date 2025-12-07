<?php

namespace App\Filament\Resources\ProductGroups\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class ProductGroupForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required()
                    ->afterStateUpdated(function ($state, callable $set, callable $get) {
                        if (blank($get('slug'))) {
                            $set('slug', Str::slug($state));
                        }
                    }),
                 TextInput::make('slug')
                     ->label('Slug')
                     ->maxLength(100)
                     ->helperText('Можно не заполнять — сгенерируется из названия')
                     ->afterStateHydrated(function (TextInput $component, $state) {
                     })
            ]);
    }
}
