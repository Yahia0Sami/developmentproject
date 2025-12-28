@extends('layouts.workout')

@section('content')
<div class="max-w-6xl mx-auto">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold">Workouts</h1>
        <a href="{{ route('workouts.create') }}"
           class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
            + Add Workout
        </a>
    </div>

    @if(session('success'))
        <div class="bg-green-100 text-green-700 p-3 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    <table class="w-full bg-white shadow rounded">
        <thead class="bg-gray-100">
            <tr>
                <th class="p-3 text-left">Name</th>
                <th class="p-3 text-left">Muscle Group</th>
                <th class="p-3 text-left">Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($workouts as $workout)
                <tr class="border-t">
                    <td class="p-3">{{ $workout->name }}</td>
                    <td class="p-3">{{ $workout->muscle_group }}</td>
                    <td class="p-3 space-x-2">
                        <a href="{{ route('workouts.show', $workout->id) }}"
                           class="text-blue-600 hover:underline">View</a>

                        <a href="{{ route('workouts.edit', $workout->id) }}"
                           class="text-yellow-600 hover:underline">Edit</a>

                        <form action="{{ route('workouts.destroy', $workout->id) }}"
                              method="POST"
                              class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                    class="text-red-600 hover:underline"
                                    onclick="return confirm('Delete this workout?')">
                                Delete
                            </button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
