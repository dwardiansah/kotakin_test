<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Traits\UsesUuid;

class Task extends Model
{
    use HasFactory, SoftDeletes, UsesUuid;

    protected $fillable = [
        'title',
        'project_id',
        'status_id',
        'done',
        'payload',
        'attachment'
    ];

    protected $casts = [
        'done' => 'boolean',
        'payload' => 'array',
    ];

    public function getRouteKeyName()
    {
        return 'id'; // UUID
    }

    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    public function status()
    {
        return $this->belongsTo(Status::class);
    }
}
