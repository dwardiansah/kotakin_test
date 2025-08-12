<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Traits\UsesUuid;

class Status extends Model
{
    use SoftDeletes, UsesUuid;

    protected $fillable = ['name', 'details'];

    protected $casts = [
        'details' => 'array',
    ];

    public function getRouteKeyName()
    {
        return 'id'; // UUID
    }

    public function projects()
    {
        return $this->hasMany(Project::class);
    }
    
    public function tasks()
    {
        return $this->hasMany(Task::class);
    }
}
