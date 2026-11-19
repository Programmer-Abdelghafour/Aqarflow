<?php

namespace Database\Factories;

use App\Models\Property;
use App\Models\PropertyView;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<PropertyView>
 */
class PropertyViewFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'property_id' => Property::factory(),
            'user_id' => null,
            'ip' => fake()->ipv4(),
            'viewed_at' => fake()->dateTimeBetween('-6 months'),
        ];
    }
}
