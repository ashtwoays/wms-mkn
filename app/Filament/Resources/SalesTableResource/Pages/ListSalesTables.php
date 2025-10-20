<?php

namespace App\Filament\Resources\SalesTableResource\Pages;

use App\Filament\Resources\SalesTableResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListSalesTables extends ListRecords
{
    protected static string $resource = SalesTableResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
