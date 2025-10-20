<?php

namespace App\Filament\Resources\InventOnHandResource\Pages;

use App\Filament\Resources\InventOnHandResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListInventOnHands extends ListRecords
{
    protected static string $resource = InventOnHandResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
