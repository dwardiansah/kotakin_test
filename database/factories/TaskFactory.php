<?php
// database/factories/TaskFactory.php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;
use App\Models\Project;
use App\Models\Status;
use App\Models\Task;

class TaskFactory extends Factory
{
    protected $model = Task::class;
    public function definition(): array
    {
        return [
            'id' => Str::uuid(),
            'title' => $this->faker->sentence(4),
            'done' => $this->faker->boolean(50),
            'project_id' => Project::factory(),
            'status_id' => $this->faker->randomElement([1, 2, 3, 4, 5]),
            'payload' => [
                'assigned_to' => $this->faker->name,
                'due_date' => $this->faker->dateTimeBetween('+1 days', '+1 month')->format('Y-m-d'),
                'priority' => $this->faker->randomElement(['low', 'medium', 'high']),
            ],
            'attachment' => null, // You can set this manually in seeder
            'created_at' => now(),
            'updated_at' => now(),
        ];
    }
}
