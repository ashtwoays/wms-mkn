<?php

namespace App\Filament\Resources\InventJournalTableResource\Pages;

use App\Enums\InventoryStatusEnum;
use App\Filament\Resources\InventJournalTableResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditInventJournalTable extends EditRecord
{
    protected static string $resource = InventJournalTableResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }

    protected function getHeaderActions(): array
    {
        return [
            Actions\ViewAction::make(),
            Actions\DeleteAction::make(),
        ];
    }

    // Override data before save
    protected function mutateFormDataBeforeSave(array $data): array
    {
        // SET : Post Status
        $data['post_status'] = InventoryStatusEnum::DRAFT->value;
        
        return $data;
    }
}
