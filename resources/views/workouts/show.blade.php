@extends('layouts.workout')

@section('content')
<div class="max-w-xl mx-auto bg-white p-6 rounded shadow">
    <h1 class="text-2xl font-bold mb-4">{{ $workout->name }}</h1>

    <p class="mb-2">
        <strong>Muscle Group:</strong> {{ $workout->muscle_group }}
    </p>

    <p class="mb-4">
        <strong>Description:</strong><br>
        {{ $workout->description ?? 'No description' }}
    </p>

    @if($workout->video_url)
        <a href="{{ $workout->video_url }}"
           target="_blank"
           class="text-blue-600 hover:underline">
            Watch Video
        </a>
    @endif

    <div class="mt-6">
        <a href="{{ route('workouts.index') }}"
           class="text-gray-600 hover:underline">
            ← Back to list
        </a>
    </div>
</div>
@endsection
