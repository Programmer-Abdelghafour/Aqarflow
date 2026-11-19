<?php

namespace App\Models;

use App\Enums\ListingType;
use App\Enums\PropertyType;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['user_id', 'name', 'filters', 'last_notified_at'])]
class SavedSearch extends Model
{
    protected function casts(): array
    {
        return [
            'filters' => 'array',
            'last_notified_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function matches(): Builder
    {
        return Property::query()
            ->visible()
            ->available()
            ->filter($this->filters ?? []);
    }

    /**
     * @return array<int, string>
     */
    public function filterChips(): array
    {
        $filters = $this->filters ?? [];

        $city = ! empty($filters['city'])
            ? City::query()->where('slug', $filters['city'])->value('name')
            : null;

        return collect([
            ! empty($filters['q']) ? '"'.$filters['q'].'"' : null,
            $city,
            PropertyType::tryFrom($filters['type'] ?? '')?->pluralLabel(),
            ListingType::tryFrom($filters['listing'] ?? '')?->label(),
            ! empty($filters['min_price']) ? __('From :price', ['price' => money((float) $filters['min_price'], true)]) : null,
            ! empty($filters['max_price']) ? __('Up to :price', ['price' => money((float) $filters['max_price'], true)]) : null,
            ! empty($filters['rooms']) ? __(':count+ rooms', ['count' => $filters['rooms']]) : null,
            ! empty($filters['min_area']) ? __(':area m²+', ['area' => number_format((float) $filters['min_area'])]) : null,
        ])->filter()->values()->all();
    }

    /**
     * @param  array<string, string>  $filters
     */
    public static function suggestName(array $filters): string
    {
        $type = PropertyType::tryFrom($filters['type'] ?? '')?->pluralLabel() ?? __('Properties');
        $listing = ListingType::tryFrom($filters['listing'] ?? '')?->label();
        $city = isset($filters['city'])
            ? City::query()->where('slug', $filters['city'])->value('name')
            : null;

        $subject = $listing ? __(':type :listing', ['type' => $type, 'listing' => mb_strtolower($listing)]) : $type;

        if ($city) {
            return __(':subject in :city', ['subject' => $subject, 'city' => $city]);
        }

        if (! empty($filters['q'])) {
            return __(':subject matching ":term"', ['subject' => $subject, 'term' => $filters['q']]);
        }

        return $subject;
    }
}
