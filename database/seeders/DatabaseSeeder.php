<?php

namespace Database\Seeders;

use App\Models\Project;
use App\Models\Status;
use App\Models\Task;
use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();
        User::factory()->create([
            'name' => 'Administrator',
            'email' => 'admin@test.com',
            'password' => Hash::make('password'),
            'role_id' => 1,
        ]);

        $this->call([
            RoleSeeder::class,
            StatusSeeder::class,
        ]);

        $projects = Project::factory()->count(25)->create();
        $statuses = Status::all();
        foreach ($projects as $project) {
            Task::factory()->count(10)->create([
                'project_id' => $project->id,
                'status_id' => $statuses->random()->id,
            ]);
        }
    }
}
