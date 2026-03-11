<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Attendance>
 */
class AttendanceFactory extends Factory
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
            'date' => fake()->date(),
            'status' => fake()->randomElement(['Present', 'Absent']),
            'overtime_hours' => fake()->randomElement([0, 0, 0, 1, 2, 4]),
            'remarks' => fake()->optional()->sentence(),
        ];
    }
}
