<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Trainer extends Authenticatable
{
    use HasFactory;

    protected $fillable = [
        'name',
        'email',
        'password',
        'certification',
    ];

    public function workoutPlans()
    {
        return $this->hasMany(WorkoutPlan::class);
    }
}

