<?php

namespace App\Filament\Resources\Carnets\Schemas;

use App\Models\Membre;
use Auth;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class CarnetForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([

                Select::make('membre_id')
                    ->label('Membre')
                    ->options(fn() => Membre::all()->pluck('name', 'id')) // Affiche les noms, stocke les IDs
                    ->searchable()
                    ->required(),
                TextInput::make('amount')
                    ->required()
                    ->reactive()
                    ->label('Montant CDF')
                    ->numeric()
                    ->afterStateUpdated(
                        fn($state, callable $set) =>
                        $set('totalDepotAmount', $state ? $state * 31 : 0)
                    ),
                Hidden::make('totalDepotAmount')
                    ->dehydrated(),
                Hidden::make('user_id')
                    ->default(fn() => Auth::id()),
            ]);
    }
}
