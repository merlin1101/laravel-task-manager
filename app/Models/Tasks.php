<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Projects;

class Tasks extends Model
{
    protected $fillable = ['name', 'project_id', 'priority', 'details'];

    public function project()
    {
        return $this->belongsTo(Projects::class);
    }
}
