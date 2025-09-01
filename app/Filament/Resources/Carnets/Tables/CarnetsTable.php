<?php

namespace App\Filament\Resources\Carnets\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class CarnetsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([

                TextColumn::make('membre.name') // Affiche le nom du membre
                    ->label('Membre')
                    ->sortable()
                    ->searchable(),
                TextColumn::make('amount')
                    ->numeric()
                    ->suffix(' CDF')
                    ->extraAttributes(['class' => 'text-xl font-bold text-green-600'])
                    ->size('md')
                    ->sortable(),
                TextColumn::make('totalDepotAmount')
                    ->suffix(' CDF')
                    ->label('Total à deposer')
                    ->size('md')
                    ->extraAttributes(['class' => 'text-xl font-bold text-green-600'])
                    ->numeric(),
                TextColumn::make('depots_sum_amount') // 👈 nouvelle colonne
                    ->label('Total déposé')
                    ->suffix(' CDF')
                    ->size('md')
                    ->extraAttributes(['class' => 'text-lg font-semibold text-blue-600'])
                    ->numeric()
                    ->getStateUsing(function ($record) {
                        // somme de tous les dépôts liés à ce carnet
                        return $record->depots->sum('amount');
                    }),
                TextColumn::make('retraits_sum_amount') // 👈 nouvelle colonne
                    ->label('Total retiré')
                    ->suffix(' CDF')
                    ->size('md')
                    ->extraAttributes(['class' => 'text-lg font-semibold text-blue-600'])
                    ->numeric()
                    ->getStateUsing(function ($record) {
                        // somme de tous les retaits liés à ce carnet
                        return $record->retraits->sum('amount');
                    }),
                TextColumn::make('etat')
                    ->label('État')
                    ->badge() // pour un rendu plus joli
                    ->color(fn(string $state): string => match ($state) {
                        'termine' => 'success', // vert
                        'encours' => 'warning', // amber
                        default => 'secondary', // gris par défaut
                    }),

                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
