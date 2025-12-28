<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Workout;

class WorkoutRecommendationController extends Controller
{
    public function recommend(Request $request)
    {
        $query = Workout::query();

        if ($request->has('muscle')) {
            $query->where('muscle_group', $request->muscle);
        }

        if ($request->has('experience')) {
            $query->where('experience', $request->experience);
        }

        if ($request->has('equipment')) {
            $query->where('equipment', $request->equipment);
        }

        $workouts = $query->get();

        return view('workouts.recommendations', compact('workouts'));
    }
}
