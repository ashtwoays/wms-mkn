<?php

namespace App\Filament\Resources\SalesTableResource\Pages;

use App\Enums\SalesStatusEnum;
use App\Filament\Resources\SalesTableResource;
use Filament\Actions;
use Filament\Facades\Filament;
use Filament\Resources\Pages\CreateRecord;

class CreateSalesTable extends CreateRecord
{
    protected static string $resource = SalesTableResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }

    // Override data before save
    protected function mutateFormDataBeforeCreate(array $data): array
    {
        // SET : Post Status
        $data['sales_status'] = SalesStatusEnum::DRAFT->value;

        // Get : Created BY
        $userId = Filament::auth()->id();
        $data['created_by'] = $userId; 

        return $data;
    }
}
