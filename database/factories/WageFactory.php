<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Wage>
 */
class WageFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'labour_id' => \App\Models\Labour::factory(),
            'amount' => fake()->randomFloat(2, 2000, 10000),
            'payment_date' => fake()->date(),
            'payment_status' => fake()->randomElement(['Paid', 'Pending']),
            'remarks' => fake()->optional()->sentence(),
        ];
    }
}
