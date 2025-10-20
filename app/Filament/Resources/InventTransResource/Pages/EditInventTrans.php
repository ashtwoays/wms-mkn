<?php

namespace App\Filament\Resources\InventTransResource\Pages;

use App\Filament\Resources\InventTransResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditInventTrans extends EditRecord
{
    protected static string $resource = InventTransResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\ViewAction::make(),
            Actions\DeleteAction::make(),
        ];
    }
}
