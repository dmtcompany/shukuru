<?php

namespace App\Filament\Resources\Retraits\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class RetraitInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('motif'),
                TextEntry::make('amount')
                    ->numeric(),
                TextEntry::make('carnet_id')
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
