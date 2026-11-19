<?php

namespace App\Enums;

enum PropertyType: string
{
    case Apartment = 'apartment';
    case House = 'house';
    case Villa = 'villa';
    case Land = 'land';
    case Commercial = 'commercial';
    case Office = 'office';
    case Other = 'other';

    public function label(): string
    {
        return match ($this) {
            self::Apartment => __('Apartment'),
            self::House => __('House'),
            self::Villa => __('Villa'),
            self::Land => __('Land'),
            self::Commercial => __('Commercial space'),
            self::Office => __('Office'),
            self::Other => __('Other'),
        };
    }

    public function pluralLabel(): string
    {
        return match ($this) {
            self::Apartment => __('Apartments'),
            self::House => __('Houses'),
            self::Villa => __('Villas'),
            self::Land => __('Land'),
            self::Commercial => __('Commercial'),
            self::Office => __('Offices'),
            self::Other => __('Other'),
        };
    }

    public function icon(): string
    {
        return match ($this) {
            self::Apartment => 'building',
            self::House => 'home',
            self::Villa => 'villa',
            self::Land => 'map',
            self::Commercial => 'store',
            self::Office => 'briefcase',
            self::Other => 'grid',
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
