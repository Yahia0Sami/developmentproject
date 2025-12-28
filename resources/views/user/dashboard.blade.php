@extends('layouts.dashboard')

@section('title', 'User Dashboard')
@section('role', 'User Dashboard')

@section('menu')
<a href="/user/orders" class="block hover:text-blue-400">My Orders</a>
<a href="/user/workout-plans" class="block hover:text-blue-400">Workout Plans</a>
<a href="/user/profile" class="block hover:text-blue-400">Profile</a>
@endsection

@section('content')
<h1 class="text-2xl font-bold mb-4">Welcome, User 👋</h1>

<div class="grid grid-cols-3 gap-6">
    <div class="bg-white p-6 rounded shadow">
        <h3 class="font-semibold">Orders</h3>
        <p class="text-2xl mt-2">{{ $orderCount ?? 0 }}</p>
    </div>

    <div class="bg-white p-6 rounded shadow">
        <h3 class="font-semibold">Workout Plans</h3>
        <p class="text-2xl mt-2">{{ $planCount ?? 0 }}</p>
    </div>

    <div class="bg-white p-6 rounded shadow">
        <h3 class="font-semibold">Calories Tracker</h3>
        <p class="text-gray-600 mt-2">Coming soon</p>
    </div>
</div>
@endsection
