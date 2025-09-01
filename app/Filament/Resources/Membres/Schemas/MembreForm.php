<?php

namespace App\Filament\Resources\Membres\Schemas;

use Auth;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class MembreForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make("name")
                    ->required(),
                TextInput::make("phone")->required(),
                TextInput::make("adresse")->required(),
                DatePicker::make("dateNaissance")->required(),
                Hidden::make('user_id')
                    ->default(fn() => Auth::id()),
            ]);
    }
}
