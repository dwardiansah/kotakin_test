<?php

namespace App\Exports;

use App\Models\Project;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class ProjectsExport implements FromCollection, WithHeadings, WithMapping
{
    protected $fields;

    public function __construct(array $fields)
    {
        $this->fields = $fields;
    }

    public function collection()
    {
        return Project::select($this->fields)->get();
    }

    public function headings(): array
    {
        return $this->fields;
    }

    public function map($project): array
    {
        return collect($this->fields)->map(fn($field) => $project->{$field})->toArray();
    }
}
