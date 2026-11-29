@extends('layouts.public')

@section('title', 'Profil Tutor & Pengajar - BIMBA BRAVO Digital')

@section('content')
<!-- Header Banner (Figma Match) -->
<div class="py-5 border-bottom" style="background: linear-gradient(180deg, var(--bb-bg-main) 0%, var(--bb-light-blue) 100%);">
    <div class="container text-center">
        <span class="badge-bimba-orange mb-2 d-inline-block">TIM PENGAJAR</span>
        <h1 class="fw-extrabold mb-2" style="color: var(--bb-text-primary);">Profil Tutor BIMBA BRAVO</h1>
        <p class="text-secondary max-w-lg mx-auto mb-0" style="max-width: 650px;">
            Hanya menampilkan informasi pendidik resmi yang berdedikasi dan telah disetujui untuk dipublikasikan.
        </p>
    </div>
</div>

<div class="container py-5">
    <div class="row g-4">
        @forelse($tutors as $tutor)
            <div class="col-lg-6">
                <div class="bimba-card p-4 p-md-5 h-100">
                    <div class="d-flex align-items-center gap-4 flex-wrap flex-sm-nowrap">
                        <img src="{{ $tutor->photo_url ?: asset('images/logo-bimba-bravo.svg') }}" alt="{{ $tutor->user->name }}" class="rounded-4 shadow-sm border border-3 border-white flex-shrink-0" style="width: 130px; height: 130px; object-fit: cover;">
                        <div>
                            <span class="badge-bimba-blue small mb-1 d-inline-block"><i class="bi bi-patch-check-fill me-1"></i> Tutor Bimba Bravo</span>
                            <h4 class="fw-bold mb-1" style="color: var(--bb-text-primary);">{{ $tutor->user->name }}</h4>
                            <div class="fw-semibold small mb-2" style="color: var(--bb-blue);"><i class="bi bi-star-fill me-1" style="color: var(--bb-yellow);"></i> {{ $tutor->specializations }}</div>
                            <p class="small text-muted mb-0"><i class="bi bi-mortarboard-fill me-1"></i> {{ $tutor->education }}</p>
                        </div>
                    </div>
                    <hr class="my-3" style="border-color: var(--bb-border);">
                    <p class="small lh-lg mb-0" style="color: var(--bb-text-secondary);">
                        {{ $tutor->bio }}
                    </p>
                </div>
            </div>
        @empty
            @if(blank($institution['tutor_names'] ?? ''))
            <div class="col-12 text-center py-5">
                <p class="text-muted">Data profil tutor belum tersedia saat ini.</p>
            </div>
            @endif
        @endforelse
        @include('public.partials.tutor-names')
    </div>
</div>
@endsection
