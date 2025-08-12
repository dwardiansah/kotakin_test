<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Traits\UsesUuid;

class Project extends Model
{
    use HasFactory, SoftDeletes, UsesUuid;

    protected $fillable = ['name', 'is_active', 'meta', 'status_id', 'attachment'];

    protected $casts = [
        'meta' => 'array',
        'is_active' => 'boolean',
    ];

    public function getRouteKeyName()
    {
        return 'id'; // UUID
    }

    public function tasks()
    {
        return $this->hasMany(Task::class);
    }

    public function status()
    {
        return $this->belongsTo(Status::class, 'status_id');
    }

    public function logs()
    {
        return $this->hasMany(ProjectLog::class);
    }
}
