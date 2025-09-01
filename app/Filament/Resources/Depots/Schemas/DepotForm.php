<?php

namespace App\Filament\Resources\Depots\Schemas;

use App\Models\Carnet;
use Auth;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class DepotForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('carnet_id')
                    ->label('Sélectionner le Carnet')
                    ->options(function () {
                        return Carnet::with('membre')
                            ->where('etat', 'encours') // 👈 filtre ici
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
                    ->afterStateUpdated(
                        fn($state, callable $set) =>
                        $set('montant_restant', function () use ($state) {
                            if (!$state)
                                return null;

                            $carnet = \App\Models\Carnet::with('depots')->find($state);

                            if (!$carnet)
                                return null;

                            $totalDepots = $carnet->depots->sum('amount'); // somme de tous les dépôts
                            $reste = $carnet->totalDepotAmount - $totalDepots;

                            return $reste > 0 ? $reste : 0;
                        })
                    ),
                TextInput::make('montant_restant')
                    ->label('Montant restant')
                    ->disabled() // juste lecture seule
                    ->numeric()
                    ->dehydrated(false),
                TextInput::make('amount')
                    ->required()
                    ->numeric()
                    ->rule(function (callable $get) {
                        return function (string $attribute, $value, \Closure $fail) use ($get) {
                            $carnetId = $get('carnet_id');
                            if (!$carnetId) {
                                return;
                            }

                            $carnet = \App\Models\Carnet::find($carnetId);
                            if (!$carnet) {
                                return;
                            }

                            $baseAmount = $carnet->amount; // valeur de base du carnet, ex: 5000
            
                            // Vérifie si le montant est un multiple de la valeur de base
                            if ($value % $baseAmount !== 0) {
                                $fail("Le montant saisi doit être un multiple de {$baseAmount} CDF (ex: {$baseAmount}, " . ($baseAmount * 2) . ", " . ($baseAmount * 3) . ", ...).");
                            }

                            // Vérifie aussi si le montant dépasse le montant restant
                            $totalDepots = $carnet->depots->sum('amount');
                            $montantRestant = $carnet->totalDepotAmount - $totalDepots;

                            if ($value > $montantRestant) {
                                $fail("Le montant saisi dépasse le montant restant ({$montantRestant} CDF).");
                            }
                        };
                    }),


                Hidden::make('user_id')
                    ->default(fn() => Auth::id()),
            ]);
    }
}
