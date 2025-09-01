<?php

namespace App\Filament\Resources\Carnets\Pages;

use App\Filament\Resources\Carnets\CarnetResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListCarnets extends ListRecords
{
    protected static string $resource = CarnetResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
