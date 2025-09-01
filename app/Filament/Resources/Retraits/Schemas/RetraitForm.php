<?php

namespace App\Filament\Resources\Retraits\Schemas;

use App\Models\Carnet;
use Auth;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class RetraitForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('carnet_id')
                    ->label('Sélectionner le Carnet')
                    ->options(function () {
                        return Carnet::with('membre')
                            ->where('etat', 'encours')
                            ->get()
                            ->mapWithKeys(function ($carnet) {
                                return [
                                    $carnet->id => $carnet->membre->name
                                        . ' - ' . number_format($carnet->amount)
                                        . ' FC (état : ' . $carnet->etat . ')',
                                ];
                            });
                    })
                    ->searchable()
                    ->reactive()
                    ->required()
                    ->afterStateUpdated(function ($state, callable $set) {
                        if (!$state)
                            return;

                        $carnet = \App\Models\Carnet::with('depots')->find($state);
                        if (!$carnet)
                            return;

                        $totalDepots = $carnet->depots->sum('amount');
                        $reste = $totalDepots - $carnet->amount;

                        $set('amount', $reste > 0 ? $reste : 0); // 👈 ici on remplit automatiquement amount
                        $set('total_depose', $totalDepots);
                    }),
                TextInput::make('motif')
                    ->required(),
                TextInput::make('total_depose')
                    ->label('Total Déposé')
                    ->disabled() // non éditable
                    ->numeric()
                    ->reactive() // important pour que ça se mette à jour
                    ->visible(fn(callable $get) => filled($get('carnet_id'))),

                TextInput::make('amount')
                    ->required()
                    ->numeric(),
                Hidden::make('user_id')
                    ->default(fn() => Auth::id()),
            ]);
    }
}
