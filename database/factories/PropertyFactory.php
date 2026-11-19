<?php

namespace Database\Factories;

use App\Enums\ListingType;
use App\Enums\PropertyStatus;
use App\Enums\PropertyType;
use App\Models\City;
use App\Models\Property;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Property>
 */
class PropertyFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $type = fake()->randomElement(PropertyType::cases());
        $listing = fake()->randomElement(ListingType::cases());
        $surface = fake()->numberBetween(45, 420);

        return [
            'user_id' => User::factory()->owner(),
            'agency_id' => null,
            'city_id' => City::factory(),
            'neighborhood_id' => null,
            'title' => fake()->sentence(4),
            'description' => fake()->paragraphs(3, true),
            'listing_type' => $listing,
            'property_type' => $type,
            'status' => PropertyStatus::Available,
            'price' => $listing === ListingType::Sale
                ? fake()->numberBetween(350_000, 6_500_000)
                : fake()->numberBetween(2_500, 45_000),
            'currency' => 'MAD',
            'surface_area' => $surface,
            'rooms' => fake()->numberBetween(1, 7),
            'bedrooms' => fake()->numberBetween(0, 5),
            'bathrooms' => fake()->numberBetween(1, 4),
            'floor' => fake()->numberBetween(0, 9),
            'year_built' => fake()->numberBetween(1995, 2026),
            'address' => fake()->streetAddress(),
            'latitude' => fake()->latitude(27, 36),
            'longitude' => fake()->longitude(-13, -2),
            'amenities' => fake()->randomElements(
                ['Parking', 'Swimming pool', 'Garden', 'Elevator', 'Security', 'Furnished', 'Air conditioning', 'Balcony', 'Terrace'],
                fake()->numberBetween(2, 5)
            ),
            'is_featured' => fake()->boolean(20),
            'views_count' => fake()->numberBetween(10, 900),
        ];
    }

    public function rent(): static
    {
        return $this->state(fn (array $attributes) => [
            'listing_type' => ListingType::Rent,
            'price' => fake()->numberBetween(2_500, 45_000),
        ]);
    }

    public function sale(): static
    {
        return $this->state(fn (array $attributes) => [
            'listing_type' => ListingType::Sale,
            'price' => fake()->numberBetween(350_000, 6_500_000),
        ]);
    }

    public function featured(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_featured' => true,
        ]);
    }

    public function draft(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => PropertyStatus::Draft,
        ]);
    }

    public function sold(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => PropertyStatus::Sold,
        ]);
    }
}
