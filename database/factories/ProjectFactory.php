<?php
// database/factories/ProjectFactory.php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;
use App\Models\Project;
use App\Models\Status;

class ProjectFactory extends Factory
{
    protected $model = Project::class;
    public function definition(): array
    {
        return [
            'id' => Str::uuid(),
            'name' => $this->faker->company,
            'is_active' => $this->faker->boolean(80),
            'status_id' => Status::inRandomOrder()->first()?->id,
            'meta' => [
                'client' => $this->faker->company,
                'budget' => $this->faker->numberBetween(1000000, 999999999),
                'notes' => $this->faker->sentence
            ],
            'created_at' => now(),
            'updated_at' => now(),
        ];
    }
}
