<?php

namespace App\Enums;

enum UserRole: string
{
    case Admin = 'admin';
    case Agency = 'agency';
    case Owner = 'owner';
    case User = 'user';

    public function label(): string
    {
        return match ($this) {
            self::Admin => __('Administrator'),
            self::Agency => __('Agency'),
            self::Owner => __('Property owner'),
            self::User => __('Regular user'),
        };
    }

    public function badgeClass(): string
    {
        return match ($this) {
            self::Admin => 'badge-navy',
            self::Agency => 'badge-gold',
            self::Owner => 'badge-green',
            self::User => 'badge-slate',
        };
    }

    public function canPublish(): bool
    {
        return in_array($this, [self::Admin, self::Agency, self::Owner], true);
    }

    /**
     * @return array<string, string>
     */
    public static function options(): array
    {
        return collect(self::cases())
            ->mapWithKeys(fn (self $role) => [$role->value => $role->label()])
            ->all();
    }
}
