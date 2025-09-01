<?php

namespace App\Filament\Resources\Carnets\Pages;

use App\Filament\Resources\Carnets\CarnetResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewCarnet extends ViewRecord
{
    protected static string $resource = CarnetResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
