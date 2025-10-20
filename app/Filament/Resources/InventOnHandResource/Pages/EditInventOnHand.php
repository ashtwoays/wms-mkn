<?php

namespace App\Filament\Resources\InventOnHandResource\Pages;

use App\Filament\Resources\InventOnHandResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditInventOnHand extends EditRecord
{
    protected static string $resource = InventOnHandResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\ViewAction::make(),
            Actions\DeleteAction::make(),
        ];
    }
}
