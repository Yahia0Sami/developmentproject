<?php

namespace App\Http\Controllers;

use App\Models\Workout;
use Illuminate\Http\Request;

class WorkoutController extends Controller
{
    /**
     * Display a listing of workouts.
     */
    public function index()
    {
        $workouts = Workout::all();
        return view('workouts.index', compact('workouts'));
    }

    /**
     * Show the form for creating a new workout.
     */
    public function create()
    {
        return view('workouts.create');
    }

    /**
     * Store a newly created workout.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name'          => 'required|string|max:255',
            'muscle_group'  => 'required|string|max:255',
            'description'   => 'nullable|string',
            'video_url'     => 'nullable|url',
        ]);

        Workout::create($request->only([
            'name',
            'muscle_group',
            'description',
            'video_url',
        ]));

        return redirect()->route('workouts.index')
            ->with('success', 'Workout created successfully');
    }

    /**
     * Display the specified workout.
     */
    public function show($id)
    {
        $workout = Workout::findOrFail($id);
        return view('workouts.show', compact('workout'));
    }

    /**
     * Show the form for editing the specified workout.
     */
    public function edit($id)
    {
        $workout = Workout::findOrFail($id);
        return view('workouts.edit', compact('workout'));
    }

    /**
     * Update the specified workout.
     */
    public function update(Request $request, $id)
    {
        $workout = Workout::findOrFail($id);

        $request->validate([
            'name'          => 'required|string|max:255',
            'muscle_group'  => 'required|string|max:255',
            'description'   => 'nullable|string',
            'video_url'     => 'nullable|url',
        ]);

        $workout->update($request->only([
            'name',
            'muscle_group',
            'description',
            'video_url',
        ]));

        return redirect()->route('workouts.index')
            ->with('success', 'Workout updated successfully');
    }

    /**
     * Remove the specified workout.
     */
    public function destroy($id)
    {
        $workout = Workout::findOrFail($id);
        $workout->delete();

        return redirect()->route('workouts.index')
            ->with('success', 'Workout deleted successfully');
    }
}
