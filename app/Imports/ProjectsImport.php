<?php

namespace App\Imports;

use App\Models\Project;
use Illuminate\Contracts\Queue\ShouldQueue;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class ProjectsImport implements ToModel, WithHeadingRow, ShouldQueue
{
    public function model(array $row)
    {
        return new Project([
            'name'       => $row['name'] ?? null,
            'is_active'  => $row['is_active'] ?? true,
            'meta'       => isset($row['meta']) ? json_encode($row['meta']) : null,
            'status_id'  => $row['status_id'] ?? null,
        ]);
    }
}
