<?php

namespace App\Models;

use App\Enums\BillingCycle;
use Database\Factories\PlanFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'name', 'slug', 'description', 'price_monthly', 'price_yearly',
    'max_properties', 'features', 'is_featured', 'sort_order',
])]
class Plan extends Model
{
    /** @use HasFactory<PlanFactory> */
    use HasFactory;

    protected function casts(): array
    {
        return [
            'price_monthly' => 'decimal:2',
            'price_yearly' => 'decimal:2',
            'features' => 'array',
            'is_featured' => 'boolean',
        ];
    }

    public function subscriptions(): HasMany
    {
        return $this->hasMany(Subscription::class);
    }

    public function priceFor(BillingCycle $cycle): float
    {
        return (float) ($cycle === BillingCycle::Yearly ? $this->price_yearly : $this->price_monthly);
    }

    public function isFree(): bool
    {
        return (float) $this->price_monthly === 0.0 && (float) $this->price_yearly === 0.0;
    }

    public static function free(): ?Plan
    {
        return static::where('slug', 'free')->first();
    }

    public function limitLabel(): string
    {
        return $this->max_properties === null
            ? __('Unlimited listings')
            : __(':count active listings', ['count' => $this->max_properties]);
    }
}
