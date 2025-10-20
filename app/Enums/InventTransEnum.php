<?php

namespace App\Enums;

enum InventTransEnum: string
{
    case RESERVE    = 'RESERVE';
    case RELEASE    = 'RELEASE';
    case ISSUE      = 'ISSUE';
    case RECEIPT    = 'RECEIPT';
    case CANCEL     = 'CANCEL';

    public function label(): string
    {
        return match ($this) {
            self::RESERVE   => 'RESERVE',
            self::RELEASE   => 'RELEASE',
            self::ISSUE     => 'ISSUE',
            self::RECEIPT   => 'RECEIPT',
            self::CANCEL    => 'CANCEL',
        };
    }

    // Optional: Get all options for the select field
    public static function options(): array
    {
        return array_column(
            array_map(fn ($item) => [
                'key' => $item->value,
                'label' => $item->label(),
            ], self::cases()),
            'label',
            'key'
        );
    }
}
