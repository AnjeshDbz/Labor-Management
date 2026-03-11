<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Labour>
 */
class LabourFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'gender' => fake()->randomElement(['Male', 'Female', 'Other']),
            'per_day_salary' => fake()->randomFloat(2, 400, 1200),
            'labour_category_id' => \App\Models\LabourCategory::factory(),
            'phone' => fake()->phoneNumber(),
            'aadhaar_number' => fake()->unique()->numerify('############'),
            'address' => fake()->address(),
            'project_id' => \App\Models\Project::factory(),
        ];
    }
}
