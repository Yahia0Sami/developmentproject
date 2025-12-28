<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Workout extends Model
{
    protected $fillable = [
        'name',
        'muscle_group',
        'description',
        'video_url',
        'experience',
        'equipment',
    ];

    public function workoutPlans()
    {
        return $this->belongsToMany(WorkoutPlan::class);
    }
}
