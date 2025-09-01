<?php

namespace App\Filament\Resources\Retraits;

use App\Filament\Resources\Retraits\Pages\CreateRetrait;
use App\Filament\Resources\Retraits\Pages\EditRetrait;
use App\Filament\Resources\Retraits\Pages\ListRetraits;
use App\Filament\Resources\Retraits\Pages\ViewRetrait;
use App\Filament\Resources\Retraits\Schemas\RetraitForm;
use App\Filament\Resources\Retraits\Schemas\RetraitInfolist;
use App\Filament\Resources\Retraits\Tables\RetraitsTable;
use App\Models\Retrait;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class RetraitResource extends Resource
{
    protected static ?string $model = Retrait::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'Retrait';

    public static function form(Schema $schema): Schema
    {
        return RetraitForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return RetraitInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return RetraitsTable::configure($table);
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
            'index' => ListRetraits::route('/'),
            'create' => CreateRetrait::route('/create'),
            'view' => ViewRetrait::route('/{record}'),
            'edit' => EditRetrait::route('/{record}/edit'),
        ];
    }
}
