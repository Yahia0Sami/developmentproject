<?php

namespace App\Http\Controllers;

use App\Models\Workout;
use Illuminate\Http\Request;

class WorkoutRecommendationController extends Controller
{
    private array $muscles = [
        'Chest', 'Back', 'Shoulders', 'Biceps', 'Triceps',
        'Quads',
    'Hamstrings', 'Glutes', 'Abs', 'Forearms', 'Calves',
    ];

    public function index(Request $request)
    {
        $selectedMuscle = $request->query('muscle');
        $q = $request->query('q');

        $workouts = Workout::query()
            ->when($selectedMuscle, fn($query) =>
                $query->where('muscle_group', $selectedMuscle)
            )
            ->when($q, fn($query) =>
                $query->where('name', 'like', "%{$q}%")
            )
            ->latest()
            ->get();

        if ($request->ajax()) {
            return view('workout_recommendations.partials.workouts', compact('workouts'));
        }

        return view('workout_recommendations.index', [
            'muscles' => $this->muscles,
            'workouts' => $workouts,
            'selectedMuscle' => $selectedMuscle,
            'q' => $q,
        ]);
    }
}
