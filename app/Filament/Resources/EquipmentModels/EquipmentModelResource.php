<?php

namespace App\Filament\Resources\EquipmentModels;

use App\Filament\Resources\EquipmentModels\Pages\CreateEquipmentModel;
use App\Filament\Resources\EquipmentModels\Pages\EditEquipmentModel;
use App\Filament\Resources\EquipmentModels\Pages\ListEquipmentModels;
use App\Filament\Resources\EquipmentModels\Schemas\EquipmentModelForm;
use App\Filament\Resources\EquipmentModels\Tables\EquipmentModelsTable;
use App\Models\EquipmentModel;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class EquipmentModelResource extends Resource
{
    protected static ?string $model = EquipmentModel::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'EquipmentModel';

    public static function form(Schema $schema): Schema
    {
        return EquipmentModelForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return EquipmentModelsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListEquipmentModels::route('/'),
            'create' => CreateEquipmentModel::route('/create'),
            'edit' => EditEquipmentModel::route('/{record}/edit'),
        ];
    }

    public static function getRecordRouteBindingEloquentQuery(): Builder
    {
        return parent::getRecordRouteBindingEloquentQuery()
            ->withoutGlobalScopes([
                SoftDeletingScope::class,
            ]);
    }
}
