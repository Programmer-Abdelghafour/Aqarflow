<?php

namespace App\Enums;

enum SubscriptionStatus: string
{
    case Active = 'active';
    case Expired = 'expired';
    case Canceled = 'canceled';

    public function label(): string
    {
        return match ($this) {
            self::Active => __('Active'),
            self::Expired => __('Expired'),
            self::Canceled => __('Canceled'),
        };
    }

    public function badgeClass(): string
    {
        return match ($this) {
            self::Active => 'badge-green',
            self::Expired => 'badge-slate',
            self::Canceled => 'badge-red',
        };
    }
}
