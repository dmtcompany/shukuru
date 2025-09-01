<?php

namespace App\Filament\Resources\Membres;

use App\Filament\Resources\Membres\Pages\CreateMembre;
use App\Filament\Resources\Membres\Pages\EditMembre;
use App\Filament\Resources\Membres\Pages\ListMembres;
use App\Filament\Resources\Membres\Pages\ViewMembre;
use App\Filament\Resources\Membres\Schemas\MembreForm;
use App\Filament\Resources\Membres\Schemas\MembreInfolist;
use App\Filament\Resources\Membres\Tables\MembresTable;
use App\Models\Membre;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class MembreResource extends Resource
{
    protected static ?string $model = Membre::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'Membre';

    public static function form(Schema $schema): Schema
    {
        return MembreForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return MembreInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return MembresTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListMembres::route('/'),
            'create' => CreateMembre::route('/create'),
            'view' => ViewMembre::route('/{record}'),
            'edit' => EditMembre::route('/{record}/edit'),
        ];
    }
}
