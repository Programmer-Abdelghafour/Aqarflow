<?php

namespace App\Models;

use Database\Factories\CityFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['name', 'slug', 'region', 'image', 'latitude', 'longitude'])]
class City extends Model
{
    /** @use HasFactory<CityFactory> */
    use HasFactory;

    public function neighborhoods(): HasMany
    {
        return $this->hasMany(Neighborhood::class);
    }

    public function properties(): HasMany
    {
        return $this->hasMany(Property::class);
    }

    public function agencies(): HasMany
    {
        return $this->hasMany(Agency::class);
    }

    public function imageUrl(): string
    {
        return $this->image ? asset($this->image) : asset('images/properties/hero-villa.jpg');
    }
}
