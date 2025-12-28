@if($workouts->isEmpty())
    <div class="alert alert-warning text-center mb-0">
        No workouts found.
    </div>
@else
    <div class="d-flex flex-column gap-3">
        @foreach($workouts as $workout)
            <div class="border rounded-3 p-3 d-flex align-items-center justify-content-between"
                 style="background:#fbfbfb;">
                <div class="d-flex align-items-center gap-3">
                    <div class="border rounded-3" style="width:110px;height:70px;background:#eee;"></div>

                    <div>
                        <div class="fw-semibold" style="font-size: 13px;">
                            {{ $workout->name }}
                        </div>
                        <div class="text-muted" style="font-size: 12px;">
                            {{ $workout->muscle_group }}
                        </div>
                    </div>
                </div>

                @if($workout->video_url)
                    <a href="{{ $workout->video_url }}" target="_blank"
                       class="btn btn-sm btn-light border rounded-pill px-3">
                        view video
                    </a>
                @else
                    <button type="button" class="btn btn-sm btn-light border rounded-pill px-3" disabled>
                        no video
                    </button>
                @endif
            </div>
        @endforeach
    </div>
@endif
