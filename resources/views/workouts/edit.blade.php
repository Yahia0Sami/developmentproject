@extends('layouts.workout')

@section('content')
<div class="max-w-xl mx-auto bg-white p-6 rounded shadow">
    <h1 class="text-2xl font-bold mb-4">Edit Workout</h1>

    <form action="{{ route('workouts.update', $workout->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-4">
            <label class="block font-medium">Name</label>
            <input type="text" name="name"
                   value="{{ $workout->name }}"
                   class="w-full border rounded p-2" required>
        </div>

        <div class="mb-4">
            <label class="block font-medium">Muscle Group</label>
            <input type="text" name="muscle_group"
                   value="{{ $workout->muscle_group }}"
                   class="w-full border rounded p-2" required>
        </div>

        <div class="mb-4">
            <label class="block font-medium">Description</label>
            <textarea name="description"
                      class="w-full border rounded p-2">{{ $workout->description }}</textarea>
        </div>

        <div class="mb-4">
            <label class="block font-medium">Video URL</label>
            <input type="url" name="video_url"
                   value="{{ $workout->video_url }}"
                   class="w-full border rounded p-2">
        </div>

        <button class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
            Update Workout
        </button>
    </form>
</div>
@endsection
