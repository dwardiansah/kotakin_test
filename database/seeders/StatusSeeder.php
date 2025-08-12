<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use App\Models\Status;

class StatusSeeder extends Seeder
{
    public function run(): void
    {
        $statuses = ['Done', 'Progress', 'Cancelled', 'Pending'];

        foreach ($statuses as $status) {
            Status::firstOrCreate([
                'id' => Str::uuid(),
                'name' => $status,
            ]);
        }
    }
}
