<?php

namespace Database\Factories;

use App\Models\Payment;
use App\Models\Subscription;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Payment>
 */
class PaymentFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'subscription_id' => Subscription::factory(),
            'user_id' => User::factory(),
            'amount' => fake()->randomElement([199, 499, 999]),
            'currency' => 'MAD',
            'status' => 'paid',
            'method' => fake()->randomElement(['card', 'transfer', 'cash']),
            'reference' => 'PAY-'.Str::upper(Str::random(10)),
            'paid_at' => now(),
        ];
    }
}
