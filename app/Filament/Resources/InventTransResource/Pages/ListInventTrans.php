<?php

namespace App\Filament\Resources\InventTransResource\Pages;

use App\Filament\Resources\InventTransResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListInventTrans extends ListRecords
{
    protected static string $resource = InventTransResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
