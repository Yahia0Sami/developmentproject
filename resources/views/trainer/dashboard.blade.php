@extends('layouts.dashboard')

@section('title', 'Trainer Dashboard')
@section('role', 'Trainer Dashboard')

@section('menu')
<a href="/trainer/plans" class="block hover:text-blue-400">Workout Plans</a>
<a href="/trainer/workouts" class="block hover:text-blue-400">Exercises</a>
<a href="/trainer/profile" class="block hover:text-blue-400">Profile</a>
@endsection

@section('content')
<h1 class="text-2xl font-bold mb-4">Welcome, Trainer 🏋️</h1>

<div class="grid grid-cols-2 gap-6">
    <div class="bg-white p-6 rounded shadow">
        <h3 class="font-semibold">Created Plans</h3>
        <p class="text-2xl mt-2">{{ $plans ?? 0 }}</p>
    </div>

    <div class="bg-white p-6 rounded shadow">
        <h3 class="font-semibold">Total Workouts</h3>
        <p class="text-2xl mt-2">{{ $workouts ?? 0 }}</p>
    </div>
</div>
@endsection
