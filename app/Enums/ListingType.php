<?php

namespace App\Enums;

enum ListingType: string
{
    case Sale = 'sale';
    case Rent = 'rent';

    public function label(): string
    {
        return match ($this) {
            self::Sale => __('For sale'),
            self::Rent => __('For rent'),
        };
    }

    public function shortLabel(): string
    {
        return match ($this) {
            self::Sale => __('Buy'),
            self::Rent => __('Rent'),
        };
    }

    public function badgeClass(): string
    {
        return match ($this) {
            self::Sale => 'badge-navy',
            self::Rent => 'badge-gold',
        };
    }

    /**
     * @return array<string, string>
     */
    public static function options(): array
    {
        return collect(self::cases())
            ->mapWithKeys(fn (self $type) => [$type->value => $type->label()])
            ->all();
    }
}
