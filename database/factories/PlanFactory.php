<?php

namespace Database\Factories;

use App\Models\Plan;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Plan>
 */
class PlanFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = fake()->unique()->word();

        return [
            'name' => ucfirst($name),
            'slug' => Str::slug($name),
            'description' => fake()->sentence(),
            'price_monthly' => fake()->randomElement([0, 199, 499, 999]),
            'price_yearly' => fake()->randomElement([0, 1990, 4990, 9990]),
            'max_properties' => fake()->randomElement([3, 10, 30, null]),
            'features' => ['Property listings', 'Inquiry management', 'Messaging'],
            'is_featured' => false,
            'sort_order' => 0,
        ];
    }
}
