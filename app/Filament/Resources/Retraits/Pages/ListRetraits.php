<?php

namespace App\Filament\Resources\Retraits\Pages;

use App\Filament\Resources\Retraits\RetraitResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListRetraits extends ListRecords
{
    protected static string $resource = RetraitResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
