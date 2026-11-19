<?php

namespace Database\Factories;

use App\Models\Agency;
use App\Models\AgencyMember;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<AgencyMember>
 */
class AgencyMemberFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'agency_id' => Agency::factory(),
            'user_id' => User::factory()->agency(),
            'position' => fake()->randomElement(['Agent', 'Senior agent', 'Manager', 'Director']),
        ];
    }
}
