<?php

namespace App\Filament\Resources\Retraits\Pages;

use App\Filament\Resources\Retraits\RetraitResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewRetrait extends ViewRecord
{
    protected static string $resource = RetraitResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
