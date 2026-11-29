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

<div class="container py-5">
    <div class="alert alert-info mb-4">Assalamualaikum, Mamah. Mohon anak-anak datang sesuai jadwal agar pembelajaran berlangsung kondusif. Terima kasih.</div>
    <div class="bimba-card overflow-hidden">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead style="background-color: var(--bb-extra-light);">
                    <tr>
                        <th class="ps-4">Hari & Jam</th>
                        <th>Program</th>
                        <th>Kelompok / Kelas</th>
                        <th>Materi / Fokus Belajar</th>
                        <th>Tutor Pembimbing</th>
                        <th>Ruangan / Tautan</th>
                        <th class="text-center">Mode</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($schedules as $sched)
                        <tr>
                            <td class="ps-4">
                                <span class="badge-bimba-blue mb-1 d-inline-block">{{ $sched->day_of_week }}</span>
                                <div class="fw-bold small" style="color: var(--bb-text-primary);">{{ $sched->time_range }}</div>
                            </td>
                            <td>
                                <strong style="color: var(--bb-text-primary);">{{ $sched->program->name ?? '-' }}</strong>
                            </td>
                            <td>
                                <span class="badge bg-light text-secondary border">{{ $sched->bimbaClass->name ?? $sched->subject }}</span>
                            </td>
                            <td>
                                <div class="fw-semibold" style="color: var(--bb-text-primary);">{{ $sched->subject }}</div>
                            </td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <i class="bi bi-person-circle" style="color: var(--bb-blue);"></i>
                                    <span class="small fw-semibold" style="color: var(--bb-text-primary);">{{ $sched->tutor->user->name ?? '-' }}</span>
                                </div>
                            </td>
                            <td>
                                <span class="small text-muted">{{ $sched->room_or_link ?: 'Hubungi admin' }}</span>
                            </td>
                            <td class="text-center">
                                @if($sched->learning_mode === 'offline')
                                    <span class="badge-bimba-blue">Tatap Muka</span>
                                @else
                                    <span class="badge-bimba-orange">Online</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-5 text-muted">
                                <i class="bi bi-calendar-x fs-2 d-block mb-2"></i>
                                Tidak ditemukan jadwal yang sesuai dengan filter pencarian Anda.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
