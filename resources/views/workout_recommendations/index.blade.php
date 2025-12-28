@extends('layouts.app')

@section('content')
<div class="container-fluid py-3" style="max-width: 1200px;">


    <div class="border bg-white">
        <div class="px-3 py-2 border-bottom">
            <h6 class="mb-0 fw-bold">Workout Recommendations</h6>
        </div>

        <div class="p-3">
            <div class="row g-3">

                {{-- LEFT SIDEBAR --}}
                <div class="col-12 col-lg-4">
                    <div class="border rounded-3 p-3" style="min-height: 560px;">
                        <div class="fw-semibold mb-2" style="font-size: 13px;">Pick target muscle</div>

                        <div class="d-flex flex-wrap gap-2 mb-3">
                            @foreach($muscles as $muscle)
                                <button type="button"
                                        class="btn btn-sm btn-light border rounded-pill px-3 muscle-btn"
                                        data-muscle="{{ $muscle }}"
                                        onclick="selectMuscle('{{ $muscle }}')">
                                    {{ $muscle }}
                                </button>
                            @endforeach
                        </div>

                        <div class="mb-3">
                            <label class="form-label mb-1" style="font-size: 12px;">Search (optional)</label>
                            <input id="q" type="text" class="form-control form-control-sm"
                                   placeholder="e.g. press, squat...">
                        </div>

                        <button type="button" class="btn btn-sm btn-light border w-100" onclick="loadWorkouts()">
                            search
                        </button>

                        <div class="text-muted mt-2" style="font-size: 12px;">
                            Tip: Select a muscle then click search.
                        </div>
                    </div>
                </div>

                {{-- RIGHT RESULTS --}}
                <div class="col-12 col-lg-8">
                    <div class="border rounded-3 p-3" style="min-height: 560px;">
                        <div class="d-flex align-items-center justify-content-between mb-3">
                            <div class="fw-semibold" id="resultTitle" style="font-size: 13px;">
                                Recommended
                            </div>

                            <div id="loading" class="text-muted d-none" style="font-size: 12px;">
                                <span class="spinner-border spinner-border-sm me-1"></span>
                                Loading...
                            </div>
                        </div>

                        <div id="workout-results">
                            @include('workout_recommendations.partials.workouts', ['workouts' => $workouts])
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>

</div>

<script>
let currentMuscle = "";

function setLoading(on) {
    const el = document.getElementById('loading');
    if (on) el.classList.remove('d-none');
    else el.classList.add('d-none');
}

function highlightSelected(muscle) {
    document.querySelectorAll('.muscle-btn').forEach(btn => {
        const selected = btn.dataset.muscle === muscle;
        btn.classList.toggle('btn-secondary', selected);
        btn.classList.toggle('text-white', selected);
        btn.classList.toggle('btn-light', !selected);
    });
}

function updateTitle() {
    const title = currentMuscle ? `Recommended for ${currentMuscle}` : `Recommended`;
    document.getElementById('resultTitle').innerText = title;
}

function selectMuscle(muscle) {
    currentMuscle = muscle;
    highlightSelected(muscle);
    updateTitle();
}

function loadWorkouts() {
    const q = document.getElementById('q').value || "";

    const url = new URL("{{ route('workout_recommendations.index') }}", window.location.origin);
    if (currentMuscle) url.searchParams.set('muscle', currentMuscle);
    if (q) url.searchParams.set('q', q);

    setLoading(true);

    fetch(url.toString(), {
        headers: { 'X-Requested-With': 'XMLHttpRequest' }
    })
    .then(res => res.text())
    .then(html => {
        document.getElementById('workout-results').innerHTML = html;
        updateTitle();
    })
    .catch(() => {
        document.getElementById('workout-results').innerHTML =
            `<div class="alert alert-danger">Failed to load workouts.</div>`;
    })
    .finally(() => setLoading(false));
}

// Enter للبحث
document.addEventListener('DOMContentLoaded', () => {
    updateTitle();
    document.getElementById('q').addEventListener('keydown', (e) => {
        if (e.key === 'Enter') {
            e.preventDefault();
            loadWorkouts();
        }
    });
});
</script>
@endsection
