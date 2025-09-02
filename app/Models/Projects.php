<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Tasks;

class Projects extends Model
{
    protected $fillable = ['name', 'details'];

    public function tasks()
    {
        return $this->hasMany(Tasks::class)->orderBy('priority');
    }
}
