<?php

namespace App\Enums;

enum YesNoEnum: string
{
    case YES    = 'YES';
    case NO     = 'NO';

    public function label(): string
    {
        return match ($this) {
            self::YES => 'YES',
            self::NO => 'NO',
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