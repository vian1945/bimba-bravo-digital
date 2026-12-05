@extends('layouts.public')

@section('title', $program->name . ' - BIMBA BRAVO Digital')

@section('content')
<!-- Header Banner (Figma Match) -->
<div class="py-5 border-bottom" style="background: linear-gradient(180deg, var(--bb-bg-main) 0%, var(--bb-light-blue) 100%);">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb small mb-2">
                <li class="breadcrumb-item"><a href="{{ route('home') }}" style="color: var(--bb-blue);">Beranda</a></li>
                <li class="breadcrumb-item"><a href="{{ route('public.programs') }}" style="color: var(--bb-blue);">Program</a></li>
                <li class="breadcrumb-item active text-muted" aria-current="page">{{ $program->name }}</li>
            </ol>
        </nav>
        <span class="{{ $program->category === 'calistung' ? 'badge-bimba-orange' : 'badge-bimba-blue' }} mb-2 d-inline-block">
            {{ strtoupper($program->category) }}
        </span>
        <h1 class="fw-extrabold mb-2" style="color: var(--bb-text-primary);">{{ $program->name }}</h1>
        <p class="text-secondary max-w-lg mb-0"><i class="bi bi-tag-fill me-1" style="color: var(--bb-blue);"></i> Sasaran Peserta: <strong>{{ $program->level_name }}</strong></p>
    </div>
</div>

<div class="container py-5">
    <div class="row g-5">
        <div class="col-lg-8">
            <div class="bimba-card p-4 p-md-5 mb-4">
                <h4 class="fw-bold mb-3" style="color: var(--bb-text-primary);">Deskripsi Lengkap & Silabus Program</h4>
                <div class="lh-lg mb-4" style="color: var(--bb-text-secondary); white-space: pre-line;">
                    {{ $program->full_description }}
                </div>

                <hr class="my-4" style="border-color: var(--bb-border);">

                <h5 class="fw-bold mb-3" style="color: var(--bb-text-primary);"><i class="bi bi-calendar-week-fill me-2" style="color: var(--bb-blue);"></i> Jadwal Bimbingan Tersedia</h5>
                @if($schedules->count() > 0)
                    @foreach($schedules->groupBy('day_of_week') as $day => $daySchedules)
                        @php
                            $sessions = $daySchedules->groupBy(fn ($item) => json_encode([$item->start_time, $item->end_time, $item->subject, $item->tutor_id, $item->learning_mode]));
                        @endphp
                        <details class="program-day mb-2">
                            <summary class="fw-semibold p-3">{{ $day }} <span class="small fw-normal text-secondary ms-2">{{ $sessions->count() }} sesi · lihat jadwal</span></summary>
                            <div class="px-3 pb-2">
                                @foreach($sessions as $session)
                                    @php($sched = $session->first())
                                    <div class="py-2 border-top">
                                        <div class="d-flex flex-wrap justify-content-between gap-2">
                                            <strong>{{ $sched->time_range }}</strong>
                                            <span class="small text-secondary">{{ $sched->learning_mode === 'offline' ? 'Tatap muka' : 'Online' }}</span>
                                        </div>
                                        <div class="small mt-1">{{ $session->pluck('bimbaClass.name')->filter()->unique()->join(', ') }}</div>
                                        <div class="small text-secondary mt-1">{{ $sched->subject }}@if($sched->tutor) · {{ $sched->tutor->user->name }}@endif</div>
                                    </div>
                                @endforeach
                            </div>
                        </details>
                    @endforeach
                    <style>.program-day { border:1px solid var(--bb-border); border-radius:12px; background:#fff; } .program-day summary { cursor:pointer; color:var(--bb-dark-blue); } .program-day[open] summary { background:var(--bb-extra-light); border-radius:12px 12px 0 0; }</style>
                @else
                    <p class="text-muted small">Jadwal bimbingan untuk kelompok baru akan disesuaikan saat pendaftaran.</p>
                @endif
            </div>
        </div>

        <div class="col-lg-4">
            <!-- Sticky Enrollment Card -->
            <div class="bimba-card p-4 sticky-top" style="top: 100px;">
                <h5 class="fw-bold mb-3" style="color: var(--bb-text-primary);">Rincian Biaya Program</h5>
                <div class="p-3 rounded-4 mb-4" style="background-color: var(--bb-extra-light); border: 1.5px solid var(--bb-border);">
                    <div class="d-flex justify-content-between mb-2 small text-secondary">
                        <span>Biaya Pendaftaran:</span>
                        <strong style="color: var(--bb-text-primary);">{{ $program->registration_fee_label }}</strong>
                    </div>
                    <div class="d-flex justify-content-between mb-2 small text-secondary">
                        <span>SPP Bulanan:</span>
                        <strong class="fs-5" style="color: var(--bb-blue);">{{ $program->monthly_fee_label }}</strong>
                    </div>
                    <div class="d-flex justify-content-between small text-secondary">
                        <span>Frekuensi:</span>
                        <span>{{ $program->sessions_per_week ? $program->sessions_per_week.'x / Minggu' : 'Konfirmasi admin' }}@if($program->session_duration_minutes) ({{ $program->session_duration_minutes }} menit)@endif</span>
                    </div>
                </div>

                <div class="p-3 rounded-3 mb-4 small" style="background-color: var(--bb-light-blue); border: 1px solid rgba(0, 150, 199, 0.3); color: var(--bb-text-primary);">
                    <i class="bi bi-info-circle-fill me-1" style="color: var(--bb-blue);"></i> Konfirmasikan rincian biaya dan fasilitas program kepada Bimba Bravo.
                </div>

                <div class="d-grid gap-2">
                    @if($program->registration_fee !== null)
                    <a href="{{ route('public.registration', ['program' => $program->id]) }}" class="btn btn-bimba-primary py-2 fw-bold">
                        <i class="bi bi-pencil-square"></i> Daftar Program Ini
                    </a>
                    @endif
                    <a href="{{ $contactUrl }}" target="_blank" class="btn btn-bimba-outline-blue py-2">
                        <i class="bi bi-whatsapp"></i> Hubungi Bimba Bravo
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
