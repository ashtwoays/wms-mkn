<?php

namespace App\Filament\Resources\InventOnHandResource\Pages;

use App\Filament\Resources\InventOnHandResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;

class ViewInventOnHand extends ViewRecord
{
    protected static string $resource = InventOnHandResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\EditAction::make(),
        ];
    }
}
