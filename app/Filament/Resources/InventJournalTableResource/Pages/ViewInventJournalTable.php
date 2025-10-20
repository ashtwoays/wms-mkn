<?php

namespace App\Filament\Resources\InventJournalTableResource\Pages;

use App\Filament\Resources\InventJournalTableResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;

class ViewInventJournalTable extends ViewRecord
{
    protected static string $resource = InventJournalTableResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\EditAction::make(),
        ];
    }
}
