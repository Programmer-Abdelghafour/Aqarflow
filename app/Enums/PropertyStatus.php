<?php

namespace App\Enums;

enum PropertyStatus: string
{
    case Available = 'available';
    case Rented = 'rented';
    case Sold = 'sold';
    case Draft = 'draft';

    public function label(): string
    {
        return match ($this) {
            self::Available => __('Available'),
            self::Rented => __('Rented'),
            self::Sold => __('Sold'),
            self::Draft => __('Draft'),
        };
    }

    public function badgeClass(): string
    {
        return match ($this) {
            self::Available => 'badge-green',
            self::Rented => 'badge-gold',
            self::Sold => 'badge-navy',
            self::Draft => 'badge-slate',
        };
    }

    public function isPubliclyVisible(): bool
    {
        return $this !== self::Draft;
    }

    /**
     * @return array<string, string>
     */
    public static function options(): array
    {
        return collect(self::cases())
            ->mapWithKeys(fn (self $status) => [$status->value => $status->label()])
            ->all();
    }
}
