<?php

namespace App\Models;

use App\Enums\ListingType;
use App\Enums\PropertyStatus;
use App\Enums\PropertyType;
use App\Jobs\NotifySavedSearchMatches;
use Database\Factories\PropertyFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Str;

#[Fillable([
    'user_id', 'agency_id', 'city_id', 'neighborhood_id', 'title', 'slug', 'reference',
    'description', 'listing_type', 'property_type', 'status', 'price', 'currency',
    'surface_area', 'rooms', 'bedrooms', 'bathrooms', 'floor', 'year_built', 'address',
    'latitude', 'longitude', 'amenities', 'is_featured', 'views_count',
    'video_path', 'video_url',
])]
class Property extends Model
{
    /** @use HasFactory<PropertyFactory> */
    use HasFactory;

    protected function casts(): array
    {
        return [
            'listing_type' => ListingType::class,
            'property_type' => PropertyType::class,
            'status' => PropertyStatus::class,
            'price' => 'decimal:2',
            'amenities' => 'array',
            'is_featured' => 'boolean',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (Property $property) {
            $property->slug = static::uniqueSlug($property->title);
            $property->reference = static::uniqueReference();
        });

        static::saved(function (Property $property) {
            $published = $property->status === PropertyStatus::Available
                && ($property->wasRecentlyCreated || $property->wasChanged('status'));

            if ($published && SavedSearch::query()->exists()) {
                NotifySavedSearchMatches::dispatch($property->id)->afterCommit();
            }
        });
    }

    protected static function uniqueSlug(string $title): string
    {
        $base = Str::slug($title) ?: 'property';
        $slug = $base;
        $counter = 1;

        while (static::where('slug', $slug)->exists()) {
            $slug = $base.'-'.(++$counter);
        }

        return $slug;
    }

    protected static function uniqueReference(): string
    {
        do {
            $reference = 'AQ-'.strtoupper(Str::random(6));
        } while (static::where('reference', $reference)->exists());

        return $reference;
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function agency(): BelongsTo
    {
        return $this->belongsTo(Agency::class);
    }

    public function city(): BelongsTo
    {
        return $this->belongsTo(City::class);
    }

    public function neighborhood(): BelongsTo
    {
        return $this->belongsTo(Neighborhood::class);
    }

    public function images(): HasMany
    {
        return $this->hasMany(PropertyImage::class)->orderBy('sort_order');
    }

    public function primaryImage(): HasOne
    {
        return $this->hasOne(PropertyImage::class)->where('is_primary', true);
    }

    public function inquiries(): HasMany
    {
        return $this->hasMany(Inquiry::class);
    }

    public function views(): HasMany
    {
        return $this->hasMany(PropertyView::class);
    }

    public function conversations(): HasMany
    {
        return $this->hasMany(Conversation::class);
    }

    public function favoritedBy(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'favorites')->withTimestamps();
    }

    public function scopeVisible(Builder $query): Builder
    {
        return $query->where('status', '!=', PropertyStatus::Draft->value);
    }

    public function scopeAvailable(Builder $query): Builder
    {
        return $query->where('status', PropertyStatus::Available->value);
    }

    /**
     * @param  array<string, mixed>  $filters
     */
    public function scopeFilter(Builder $query, array $filters): Builder
    {
        $filters = array_filter($filters, fn ($value) => is_scalar($value));

        return $query
            ->when($filters['q'] ?? null, function (Builder $query, string $term) {
                $query->where(function (Builder $query) use ($term) {
                    $query->where('title', 'like', "%{$term}%")
                        ->orWhere('description', 'like', "%{$term}%")
                        ->orWhere('address', 'like', "%{$term}%")
                        ->orWhereHas('city', fn (Builder $q) => $q->where('name', 'like', "%{$term}%"))
                        ->orWhereHas('neighborhood', fn (Builder $q) => $q->where('name', 'like', "%{$term}%"));
                });
            })
            ->when($filters['city'] ?? null, fn (Builder $query, string $city) => $query->whereHas(
                'city', fn (Builder $q) => $q->where('slug', $city)
            ))
            ->when($filters['type'] ?? null, fn (Builder $query, string $type) => $query->where('property_type', $type))
            ->when($filters['listing'] ?? null, fn (Builder $query, string $listing) => $query->where('listing_type', $listing))
            ->when($filters['min_price'] ?? null, fn (Builder $query, $min) => $query->where('price', '>=', $min))
            ->when($filters['max_price'] ?? null, fn (Builder $query, $max) => $query->where('price', '<=', $max))
            ->when($filters['rooms'] ?? null, fn (Builder $query, $rooms) => $query->where('rooms', '>=', $rooms))
            ->when($filters['min_area'] ?? null, fn (Builder $query, $area) => $query->where('surface_area', '>=', $area));
    }

    public function scopeSort(Builder $query, ?string $sort): Builder
    {
        return match ($sort) {
            'price_asc' => $query->orderBy('price'),
            'price_desc' => $query->orderByDesc('price'),
            'area_desc' => $query->orderByDesc('surface_area'),
            'popular' => $query->orderByDesc('views_count'),
            default => $query->latest(),
        };
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function coverUrl(): string
    {
        $image = $this->relationLoaded('images')
            ? ($this->images->firstWhere('is_primary', true) ?? $this->images->first())
            : ($this->primaryImage ?? $this->images()->first());

        return $image?->url() ?? asset('images/properties/hero-villa.jpg');
    }

    /**
     * Gallery images without duplicates (same file uploaded/seeded twice),
     * cover first, then by sort order.
     *
     * @return \Illuminate\Support\Collection<int, PropertyImage>
     */
    public function galleryImages(): \Illuminate\Support\Collection
    {
        $images = $this->relationLoaded('images') ? $this->images : $this->images()->get();

        return $images
            ->unique(fn (PropertyImage $image) => $image->url())
            ->sortByDesc('is_primary')
            ->values();
    }

    public function hasVideo(): bool
    {
        return filled($this->video_path) || filled($this->video_url);
    }

    public function videoFileUrl(): ?string
    {
        if (blank($this->video_path)) {
            return null;
        }

        return str_starts_with($this->video_path, 'http')
            ? $this->video_path
            : asset($this->video_path);
    }

    /**
     * Safe embed URL for a YouTube/Vimeo link, null for anything else.
     */
    public function videoEmbedUrl(): ?string
    {
        return static::embedUrlFor($this->video_url);
    }

    public static function embedUrlFor(?string $url): ?string
    {
        if (blank($url)) {
            return null;
        }

        $parts = parse_url(trim($url));
        $host = strtolower($parts['host'] ?? '');
        $path = $parts['path'] ?? '';

        if (in_array($host, ['youtube.com', 'www.youtube.com', 'm.youtube.com'], true)) {
            parse_str($parts['query'] ?? '', $query);
            $id = $query['v'] ?? (preg_match('#^/(?:shorts|embed|live)/([\w-]{6,})#', $path, $m) ? $m[1] : null);

            return $id && preg_match('/^[\w-]{6,}$/', $id)
                ? 'https://www.youtube-nocookie.com/embed/'.$id
                : null;
        }

        if ($host === 'youtu.be' && preg_match('#^/([\w-]{6,})#', $path, $m)) {
            return 'https://www.youtube-nocookie.com/embed/'.$m[1];
        }

        if (in_array($host, ['vimeo.com', 'www.vimeo.com', 'player.vimeo.com'], true)
            && preg_match('#(\d{6,})#', $path, $m)) {
            return 'https://player.vimeo.com/video/'.$m[1];
        }

        return null;
    }

    public function locationLabel(): string
    {
        $parts = array_filter([$this->neighborhood?->name, $this->city?->name]);

        return implode(', ', $parts) ?: $this->address;
    }

    /**
     * @return array{0: float, 1: float}|null
     */
    public function mapCoordinates(): ?array
    {
        if ($this->latitude !== null && $this->longitude !== null) {
            return [(float) $this->latitude, (float) $this->longitude];
        }

        $city = $this->city;

        if ($city?->latitude === null || $city?->longitude === null) {
            return null;
        }

        $latOffset = ((($this->id * 73) % 101) / 101 - 0.5) * 0.04;
        $lngOffset = ((($this->id * 151) % 97) / 97 - 0.5) * 0.06;

        return [
            round((float) $city->latitude + $latOffset, 6),
            round((float) $city->longitude + $lngOffset, 6),
        ];
    }

    public function isFavoritedBy(?User $user): bool
    {
        if (! $user) {
            return false;
        }

        return $this->favoritedBy()->where('users.id', $user->id)->exists();
    }

    public function isMine(User $user): bool
    {
        if ($this->user_id === $user->id) {
            return true;
        }

        $agency = $user->currentAgency();

        return $agency !== null && $this->agency_id === $agency->id;
    }
}
