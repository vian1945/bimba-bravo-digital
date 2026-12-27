@extends('layouts.public')

@section('title', 'Jadwal Bimbingan Belajar - BIMBA BRAVO Digital')

@section('content')
<!-- Header Banner (Figma Match) -->
<div class="py-5 border-bottom" style="background: linear-gradient(180deg, var(--bb-bg-main) 0%, var(--bb-light-blue) 100%);">
    <div class="container text-center">
        <span class="badge-bimba-orange mb-2 d-inline-block">JADWAL KELAS</span>
        <h1 class="fw-extrabold mb-2" style="color: var(--bb-text-primary);">Jadwal Bimbingan Belajar</h1>
        <p class="text-secondary max-w-lg mx-auto mb-0" style="max-width: 650px;">
            Jadwal belajar sesuai kelompok Calistung dan SD. Pembagian mata pelajaran masih sementara dan dapat diperbarui oleh admin.
        </p>

        <!-- Filter Form -->
        <div class="bimba-card p-3 mx-auto mt-4" style="max-width: 760px;">
            <form action="{{ route('public.schedule') }}" method="GET" class="row g-2 align-items-center">
                <div class="col-md-4">
                    <select name="program_id" class="form-select form-select-sm">
                        <option value="">-- Semua Program --</option>
                        @foreach($programs as $p)
                            <option value="{{ $p->id }}" {{ request('program_id') == $p->id ? 'selected' : '' }}>{{ $p->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <select name="day" class="form-select form-select-sm">
                        <option value="">-- Semua Hari --</option>
                        @foreach(\App\Models\Schedule::DAYS as $d)
                            <option value="{{ $d }}" {{ request('day') == $d ? 'selected' : '' }}>{{ $d }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <select name="mode" class="form-select form-select-sm">
                        <option value="">-- Semua Mode --</option>
                        <option value="offline" {{ request('mode') == 'offline' ? 'selected' : '' }}>Tatap Muka (Offline)</option>
                        <option value="online" {{ request('mode') == 'online' ? 'selected' : '' }}>Interaktif (Online)</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-bimba-primary btn-sm w-100">
                        <i class="bi bi-funnel"></i> Filter
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="container py-4">
    <p class="small text-secondary mb-3">Pilih hari untuk melihat jam, kelas, dan materi belajar.</p>
    @forelse($schedules->groupBy('day_of_week') as $day => $daySchedules)
        @php
            $sessions = $daySchedules->groupBy(fn ($item) => json_encode([$item->program_id, $item->start_time, $item->end_time, $item->subject, $item->tutor_id, $item->learning_mode, $item->room_or_link]));
        @endphp
        <details class="bimba-card mb-3 schedule-day">
            <summary class="p-3 fw-bold" style="color:var(--bb-dark-blue);cursor:pointer;">{{ $day }} <span class="small fw-normal text-secondary ms-2">{{ $sessions->count() }} sesi</span></summary>
            <div class="px-3 pb-2">
                @foreach($sessions as $session)
                    @php($sched = $session->first())
                    <div class="py-3 border-top">
                        <div class="d-flex justify-content-between flex-wrap gap-2 mb-1">
                            <strong>{{ $sched->time_range }}</strong>
                            <span class="small text-secondary">{{ $sched->learning_mode === 'offline' ? 'Tatap muka' : 'Online' }}</span>
                        </div>
                        <div class="fw-semibold small">{{ $sched->program->name ?? '-' }} · {{ $session->pluck('bimbaClass.name')->filter()->unique()->join(', ') }}</div>
                        <div class="small text-secondary mt-1">{{ $sched->subject }}</div>
                        @if($sched->tutor || $sched->room_or_link)
                            <div class="small text-secondary mt-1">
                                @if($sched->tutor)Tutor: {{ $sched->tutor->user->name }}@endif
                                @if($sched->room_or_link) · {{ $sched->room_or_link }}@endif
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>
        </details>
    @empty
        <div class="bimba-card text-center p-4 text-secondary">Tidak ditemukan jadwal yang sesuai dengan filter pencarian Anda.</div>
    @endforelse
</div>
@endsection
