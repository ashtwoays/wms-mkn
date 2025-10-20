<?php

namespace App\Filament\Resources\InventJournalTableResource\Pages;

use App\Filament\Resources\InventJournalTableResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListInventJournalTables extends ListRecords
{
    protected static string $resource = InventJournalTableResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
