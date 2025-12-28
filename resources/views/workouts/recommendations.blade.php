@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Workout Recommendations</h1>
    <form action="{{ route('workouts.recommendations') }}" method="GET">
        <div class="form-group">
            <label for="muscle">Target Muscle</label>
            <select name="muscle" id="muscle" class="form-control">
                <option value="">-- Select Muscle --</option>
                <option value="Chest">Chest</option>
                <option value="Back">Back</option>
                <option value="Shoulders">Shoulders</option>
                <option value="Biceps">Biceps</option>
                <option value="Triceps">Triceps</option>
                <option value="Legs">Legs</option>
                <option value="Glutes">Glutes</option>
                <option value="Abs">Abs</option>
                <option value="Forearms">Forearms</option>
                <option value="Calves">Calves</option>
            </select>
        </div>
        <div class="form-group">
            <label for="experience">Experience</label>
            <select name="experience" id="experience" class="form-control">
                <option value="">-- Select Experience --</option>
                <option value="Beginner">Beginner</option>
                <option value="Intermediate">Intermediate</option>
                <option value="Advanced">Advanced</option>
            </select>
        </div>
        <div class="form-group">
            <label for="equipment">Equipment</label>
            <select name="equipment" id="equipment" class="form-control">
                <option value="">-- Select Equipment --</option>
                <option value="Bodyweight">Bodyweight</option>
                <option value="Dumbbells">Dumbbells</option>
                <option value="Barbell">Barbell</option>
                <option value="Kettlebells">Kettlebells</option>
                <option value="Cables">Cables</option>
                <option value="Machine">Machine</option>
            </select>
        </div>
        <button type="submit" class="btn btn-primary">Search</button>
    </form>

    <hr>

    @if (isset($workouts))
        @if ($workouts->isEmpty())
            <p>No workouts found for the selected criteria.</p>
        @else
            <h2>Recommended Workouts</h2>
            <div class="row">
                @foreach ($workouts as $workout)
                    <div class="col-md-4">
                        <div class="card mb-4">
                            <div class="card-body">
                                <h5 class="card-title">{{ $workout->name }}</h5>
                                <p class="card-text">{{ $workout->description }}</p>
                                <a href="{{ $workout->video_url }}" class="btn btn-primary" target="_blank">View Video</a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    @endif
</div>
@endsection
