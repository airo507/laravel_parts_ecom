<?php

namespace App\Filament\Resources\SpareParts\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class SparePartForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                             TextInput::make('name')->label('Название')->required(),
                             TextInput::make('part_number')->label('Артикул')->required(),
                             Textarea::make('description')->label('Описание'),

                             TextInput::make('weight')
                                 ->label('Вес (в граммах)')
                                 ->nullable(),

                             TextInput::make('size')
                                 ->label('Размер')
                                 ->nullable(),


                             Select::make('group_id')
                                 ->label('Категория')
                                 ->relationship('product_group', 'name')
                                 ->required(),

                             // Производитель (связь)
                             Select::make('manufacturer_id')
                                 ->label('Производитель')
                                 ->relationship('manufacturer', 'name')
                                 ->searchable()
                                 ->nullable(),

                             // Модели техники (many-to-many)
                             Select::make('equipmentModels')
                                 ->label('Модели техники')
                                 ->multiple()
                                 ->relationship('equipmentModels', 'name')
                                 ->searchable(),

                             // Картинки (hasMany — repeater)
                             Repeater::make('images')
                                 ->label('Фотогалерея')
                                 ->relationship()
                                 ->schema([
                                              FileUpload::make('file_path')
                                                  ->label('Изображение')
                                                  ->directory('spare-parts')
                                                  ->image()
                                                  ->nullable()
                                                  ->imagePreviewHeight('100')
                                                  ->imageResizeMode('cover')
                                                  ->imageResizeTargetWidth('800')
                                                  ->imageResizeTargetHeight('600')
                                                  ->maxSize(5120) // 5MB
                                                  ->acceptedFileTypes(['image/*'])
                                                  ->helperText('Не обязательно, можно добавить позже')
                                                  ->placeholder('Загрузите изображение')
                                                  ->default(null)
                                                  ->dehydrated()
                                                  // Правило: обязательно, если это первый элемент и товар новый
                                                  ->rules([
                                                              'nullable',
                                                              'image',
                                                              'max:5120',
                                                  ]),
                                              TextInput::make('alt')->label('Описание изображения')->nullable(),
                                          ])
                                 ->reorderable()
                                 ->collapsible(),

                             // Другие поля
                             TextInput::make('price')
                                 ->label('Цена (в рублях)')
                                 ->numeric()
                                 ->minValue(0)
                                 ->step(0.01)
                                 ->dehydrateStateUsing(fn ($state) => $state !== null ? (int) round($state * 100) : null)
                                 ->formatStateUsing(fn ($state) => $state !== null ? $state / 100 : null),

                             TextInput::make('quantity')->label('Количество')->numeric()->default(0),

                             Select::make('car_brand_id')
                                 ->label('Марка автомобиля')
                                 ->relationship('carBrand', 'name')
                                 ->nullable(),


                             TextInput::make('location')
                                 ->label('Местоположение')
                                 ->nullable(),

                             Select::make('condition')
                                 ->label('Состояние')
                                 ->options([
                                               'new' => 'Новый',
                                               'used' => 'Б/у',
                                           ])
                                 ->required()


                         ]);
    }
}
