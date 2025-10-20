<?php

namespace App\Filament\Resources\InventTransResource\Pages;

use App\Filament\Resources\InventTransResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;

class ViewInventTrans extends ViewRecord
{
    protected static string $resource = InventTransResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\EditAction::make(),
        ];
    }
}
