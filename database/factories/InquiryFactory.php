<?php

namespace Database\Factories;

use App\Enums\InquiryStatus;
use App\Models\Inquiry;
use App\Models\Property;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Inquiry>
 */
class InquiryFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'property_id' => Property::factory(),
            'sender_id' => null,
            'name' => fake()->name(),
            'email' => fake()->safeEmail(),
            'phone' => '+212 6'.fake()->numerify('########'),
            'message' => fake()->paragraph(),
            'status' => InquiryStatus::New,
        ];
    }
}
