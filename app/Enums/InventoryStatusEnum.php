<?php

namespace App\Enums;

enum InventoryStatusEnum: string
{
    case DRAFT          = 'DRAFT';
    case POSTED         = 'POSTED';

    public function label(): string
    {
        return match ($this) {
            self::DRAFT => 'DRAFT',
            self::POSTED => 'POSTED',
        };
    }
    
    // Optional: Get all options for the select field
    public static function options(): array
    {
        return array_column(
            array_map(fn($item) => [
                'key' => $item->value,
                'label' => $item->label(),
            ], self::cases()),
            'label',
            'key'
        );
    }
}
