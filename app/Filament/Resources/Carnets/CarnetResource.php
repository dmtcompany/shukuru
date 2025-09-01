<?php

namespace App\Filament\Resources\Carnets;

use App\Filament\Resources\Carnets\Pages\CreateCarnet;
use App\Filament\Resources\Carnets\Pages\EditCarnet;
use App\Filament\Resources\Carnets\Pages\ListCarnets;
use App\Filament\Resources\Carnets\Pages\ViewCarnet;
use App\Filament\Resources\Carnets\Schemas\CarnetForm;
use App\Filament\Resources\Carnets\Schemas\CarnetInfolist;
use App\Filament\Resources\Carnets\Tables\CarnetsTable;
use App\Models\Carnet;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class CarnetResource extends Resource
{
    protected static ?string $model = Carnet::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'Carnet';

    public static function form(Schema $schema): Schema
    {
        return CarnetForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return CarnetInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return CarnetsTable::configure($table);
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
            'index' => ListCarnets::route('/'),
            'create' => CreateCarnet::route('/create'),
            'view' => ViewCarnet::route('/{record}'),
            'edit' => EditCarnet::route('/{record}/edit'),
        ];
    }
}
