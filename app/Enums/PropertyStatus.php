<?php

namespace App\Enums;

enum PropertyStatus: string
{
    case Available = 'available';
    case UnderOffer = 'under_offer';
    case Sold = 'sold';

    /**
     * @return array<int, string>
     */
    public static function values(): array
    {
        return array_map(
            static fn (self $status): string => $status->value,
            self::cases()
        );
    }
}
