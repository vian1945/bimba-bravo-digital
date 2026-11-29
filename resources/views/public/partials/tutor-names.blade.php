@foreach(preg_split('/\r\n|\r|\n/', $institution['tutor_names'] ?? '', -1, PREG_SPLIT_NO_EMPTY) as $tutorName)
    @unless($tutors->contains(fn ($tutor) => mb_strtolower(trim($tutor->user->name)) === mb_strtolower(trim($tutorName))))
        <div class="col-md-6 col-lg-4">
            <div class="bimba-card text-center p-4 h-100">
                <div class="stat-icon blue mx-auto mb-3" aria-hidden="true"><i class="bi bi-person"></i></div>
                <h3 class="h5 fw-bold mb-2" style="color: var(--bb-text-primary);">{{ trim($tutorName) }}</h3>
                <span class="badge-bimba-blue">Tutor Bimba Bravo</span>
            </div>
        </div>
    @endunless
@endforeach
