<?php

namespace App\Filament\Resources\Depots\Pages;

use App\Filament\Resources\Depots\DepotResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewDepot extends ViewRecord
{
    protected static string $resource = DepotResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
