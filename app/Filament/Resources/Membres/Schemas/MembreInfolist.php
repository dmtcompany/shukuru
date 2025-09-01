<?php

namespace App\Filament\Resources\Membres\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Infolists\Components\RepeatableEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class MembreInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Infos Membre')
                    ->schema([
                        TextEntry::make('name')->label('Nom'),
                        TextEntry::make('phone')->label('Phone'),
                        TextEntry::make('telephone')->label('Téléphone'),
                    ])
                    ->columns(3)
                    ->columnSpanFull(),
                Section::make('Carnets du membre')
                    ->schema([
                        RepeatableEntry::make('carnets')
                            ->schema([
                                TextEntry::make('amount')
                                    ->label('Montant')
                                    ->formatStateUsing(fn($state) => number_format($state, 0, ',', ' ') . ' CDF'),
                                TextEntry::make('created_at')->label('Date création')->dateTime('d/m/Y'),
                                TextEntry::make('total_depots')
                                    ->label('Total Dépôts')
                                    ->getStateUsing(fn($record) => number_format($record->depots()->sum('amount'), 0, ',', ' ') . ' CDF'),

                                TextEntry::make('total_retraits')
                                    ->label('Total Retraits')
                                    ->getStateUsing(fn($record) => number_format($record->retraits()->sum('amount'), 0, ',', ' ') . ' CDF'),

                                TextEntry::make('etat')
                                    ->label('État')
                                    ->badge()
                                    ->formatStateUsing(fn($state) => match ($state) {
                                        'encours' => 'En cours',
                                        'termine' => 'Terminé',
                                        default => ucfirst($state),
                                    })
                                    ->color(fn(string $state): string => match ($state) {
                                        'termine' => 'success', // vert
                                        'encours' => 'warning', // amber
                                        default => 'secondary', // gris par défaut
                                    }),

                            ])
                            ->columns(5)
                            ->columnSpanFull(),
                    ])
                    ->columnSpanFull()
                    ->collapsible(),
            ]);
    }
}
