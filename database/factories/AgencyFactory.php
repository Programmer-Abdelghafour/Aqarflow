<?php

namespace Database\Factories;

use App\Models\Agency;
use App\Models\City;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Agency>
 */
class AgencyFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = fake()->unique()->company();

        return [
            'user_id' => User::factory()->agency(),
            'city_id' => City::factory(),
            'name' => $name,
            'slug' => Str::slug($name),
            'description' => fake()->paragraph(),
            'phone' => '+212 5'.fake()->numerify('########'),
            'email' => fake()->unique()->companyEmail(),
            'website' => fake()->url(),
            'address' => fake()->streetAddress(),
            'is_verified' => fake()->boolean(70),
        ];
    }
}
