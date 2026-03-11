<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Project>
 */
class ProjectFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => 'Project ' . fake()->company(),
            'location' => fake()->address(),
            'status' => fake()->randomElement(['Active', 'Completed', 'On Hold']),
            'start_date' => fake()->date(),
            'end_date' => fake()->optional()->date(),
            'description' => fake()->sentence(),
        ];
    }
}
