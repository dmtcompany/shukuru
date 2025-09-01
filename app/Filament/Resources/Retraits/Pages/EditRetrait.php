<?php

namespace App\Filament\Resources\Retraits\Pages;

use App\Filament\Resources\Retraits\RetraitResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditRetrait extends EditRecord
{
    protected static string $resource = RetraitResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }
}
