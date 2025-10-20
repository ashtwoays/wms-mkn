<?php

namespace App\Filament\Resources\InventJournalTableResource\Pages;

use App\Enums\InventoryStatusEnum;
use App\Filament\Resources\InventJournalTableResource;
use App\Models\User;
use App\Models\Warehouse;
use Filament\Actions;
use Filament\Facades\Filament;
use Filament\Resources\Pages\CreateRecord;

class CreateInventJournalTable extends CreateRecord
{
    protected static string $resource = InventJournalTableResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }

    // Override data before save
    protected function mutateFormDataBeforeCreate(array $data): array
    {
        // SET : Post Status
        $data['post_status'] = InventoryStatusEnum::DRAFT->value;

        // SET :  Warehouse Code
        $data['warehouse_code'] = Warehouse::where('id', $data['warehouse_id'])->value('wh_code');

        // Get : Created BY
        $userId = Filament::auth()->id();
        $employeeId = User::where('id', $userId)->value('id');
        $data['created_by'] = $employeeId; 

        return $data;
    }
}
