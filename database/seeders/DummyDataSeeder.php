<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DummyDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Create Projects
        $projects = \App\Models\Project::factory()->count(3)->create();

        // 2. Create Labour Categories
        $categories = \App\Models\LabourCategory::factory()->count(5)->create();

        // 3. Create Labours
        foreach ($projects as $project) {
            foreach ($categories as $category) {
                // Create 1-2 labours per category per project
                $labours = \App\Models\Labour::factory()->count(rand(1, 2))->create([
                    'project_id' => $project->id,
                    'labour_category_id' => $category->id,
                ]);

                // 4. Create Attendance for each labour (last 30 days)
                foreach ($labours as $labour) {
                    for ($i = 0; $i < 30; $i++) {
                        \App\Models\Attendance::factory()->create([
                            'labour_id' => $labour->id,
                            'date' => now()->subDays($i)->format('Y-m-d'),
                        ]);
                    }

                    // 5. Create some Wage records
                    \App\Models\Wage::factory()->count(rand(1, 3))->create([
                        'labour_id' => $labour->id,
                    ]);
                }
            }
        }
    }
}
