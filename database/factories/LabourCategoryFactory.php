<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\LabourCategory>
 */
class LabourCategoryFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->unique()->randomElement(['Mason', 'Helper', 'Electrician', 'Carpenter', 'Plumber', 'Painter', 'Supervisor', 'Security']),
        ];
    }
}
