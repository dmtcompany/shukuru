<?php

namespace App\Filament\Resources\Carnets\Pages;

use App\Filament\Resources\Carnets\CarnetResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditCarnet extends EditRecord
{
    protected static string $resource = CarnetResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }
}
