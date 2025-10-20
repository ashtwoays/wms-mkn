<?php

namespace App\Filament\Resources\SalesTableResource\Pages;

use App\Filament\Resources\SalesTableResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;

class ViewSalesTable extends ViewRecord
{
    protected static string $resource = SalesTableResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\EditAction::make(),
        ];
    }
}
