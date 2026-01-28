<?php

namespace App\Filament\Resources\SpareParts\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ForceDeleteBulkAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Storage;

class SparePartsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                          ImageColumn::make('first_image_url')
                              ->label('Превью')
                              ->getStateUsing(function ($record) {
                                  // Получаем первое изображение с файлом
                                  $firstImage = $record->images()->whereNotNull('file_path')->first();

                                  if ($firstImage && Storage::exists($firstImage->file_path)) {
                                      return Storage::url($firstImage->file_path);
                                  }

                                  // Заглушка, если нет изображений
                                  return asset('images/no-photos.png');
                              })
                              ->circular()
                              ->size(50)
                              ->toggleable(),

                          TextColumn::make('id')->label('Id')->sortable(),
                          TextColumn::make('name')->label('Название')->searchable()->sortable(),

                          TextColumn::make('part_number')->label('Артикул')->searchable(),

                          TextColumn::make('description')->label('Описание')->limit(50)->toggleable(),

                          TextColumn::make('weight')->label('Вес (г)')->sortable(),

                          TextColumn::make('size')->label('Размер')->toggleable(),

                          TextColumn::make('product_group.name')->label('Категория'), // product_group — имя связи

                          TextColumn::make('manufacturer.name')->label('Производитель'), // manufacturer — имя связи

                          // МОДЕЛИ ТЕХНИКИ (Many-to-many, список имён через запятую)
                          TextColumn::make('equipmentModels.name')
                              ->label('Модели техники')
                              ->formatStateUsing(fn($state, $record) => $record->equipmentModels->pluck('name')->join(', '))
                              ->toggleable(),

                          // Кол-во изображений в галерее
                          TextColumn::make('images_count')
                              ->counts('images')
                              ->label('Фото'),

                          TextColumn::make('price')->label('Цена (коп.)')->sortable(),

                          TextColumn::make('quantity')->label('Количество'),

                          TextColumn::make('carBrand.name')->label('Марка авто')->toggleable(), // carBrand — связь

                          TextColumn::make('location')->label('Местоположение')->toggleable(),

                          TextColumn::make('condition')
                              ->label('Состояние')
                              ->formatStateUsing(fn($state) => $state === 'new' ? 'Новый' : 'Б/у')
                              ->sortable(),

                          TextColumn::make('created_at')->label('Создано')->dateTime('d.m.Y')->sortable()->toggleable(isToggledHiddenByDefault: true),
                          TextColumn::make('updated_at')->label('Обновлено')->dateTime('d.m.Y')->sortable()->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                TrashedFilter::make(),
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                    ForceDeleteBulkAction::make(),
                    RestoreBulkAction::make(),
                ]),
            ]);
    }
}
