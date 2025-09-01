<?php

namespace App\Filament\Resources\Carnets\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class CarnetInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('amount')
                    ->numeric(),
                TextEntry::make('dateDebut')
                    ->date(),
                TextEntry::make('dateFin')
                    ->date(),
                TextEntry::make('membre_id')
                    ->numeric(),
                TextEntry::make('user_id')
                    ->numeric(),
                TextEntry::make('created_at')
                    ->dateTime(),
                TextEntry::make('updated_at')
                    ->dateTime(),
            ]);
    }
}
