<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CalorieCalculatorController extends Controller
{
    /**
     * Show the calorie calculator form.
     */
    public function create()
    {
        return view('calories.create');
    }

    /**
     * Calculate calories and show result.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'gender'   => ['required', 'in:male,female'],
            'age'      => ['required', 'integer', 'min:10', 'max:100'],
            'height'   => ['required', 'numeric', 'min:100', 'max:250'], // cm
            'weight'   => ['required', 'numeric', 'min:30', 'max:300'],  // kg
            'activity' => ['required', 'in:sedentary,light,moderate,active,very_active'],
        ]);

        // BMR (Mifflin-St Jeor)
        $bmr = ($data['gender'] === 'male')
            ? (10 * $data['weight']) + (6.25 * $data['height']) - (5 * $data['age']) + 5
            : (10 * $data['weight']) + (6.25 * $data['height']) - (5 * $data['age']) - 161;

        // Activity multipliers
        $multiplier = match ($data['activity']) {
            'sedentary'   => 1.2,
            'light'       => 1.375,
            'moderate'    => 1.55,
            'active'      => 1.725,
            'very_active' => 1.9,
        };

        // TDEE: calories/day to maintain weight
        $tdee = $bmr * $multiplier;

        // Optional goals
        $maintain = (int) round($tdee);
        $cut      = (int) round($tdee - 500);
        $bulk     = (int) round($tdee + 300);

        return view('calories.result', [
            'maintain' => $maintain,
            'cut'      => $cut,
            'bulk'     => $bulk,
            'input'    => $data,
        ]);
    }
}
