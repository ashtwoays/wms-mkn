<?php

namespace App\Enums;

enum SalesStatusEnum: string
{
    case DRAFT = 'DRAFT';
    case CONFIRMED = 'CONFIRMED';
    case PARTIAL_RECEIVE = 'PARTIAL RECEIVE';
    case RECEIVE = 'RECEIVE';
    case INVOICED = 'INVOICED';
    case CANCEL = 'CANCEL';
    case PACKED = 'PACKED';

    public function label(): string
    {
        return match ($this) {
            self::DRAFT => 'DRAFT',
            self::CONFIRMED => 'CONFIRMED',
            self::PARTIAL_RECEIVE => 'PARTIAL RECEIVE',
            self::RECEIVE => 'RECEIVE',
            self::INVOICED => 'INVOICED',
            self::CANCEL => 'CANCEL',
            self::PACKED => 'PACKED'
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
