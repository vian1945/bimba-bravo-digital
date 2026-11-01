@extends('layouts.tutor')

@section('title', 'Dashboard Tutor')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
    <div>
        <h3 class="fw-bold mb-1" style="color: var(--bb-text-primary);">Halo, {{ auth()->user()->name }}! 👋</h3>
        <p class="text-secondary mb-0">Selamat datang di Portal Pengajaran BIMBA BRAVO Digital. Hari ini adalah hari <strong>{{ $todayIndoDay }}</strong>.</p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('tutor.attendances.create') }}" class="btn btn-bimba-primary shadow-sm">
            <i class="bi bi-calendar-check"></i> Isi Absensi Siswa
        </a>
        <a href="{{ route('tutor.grades.create') }}" class="btn btn-bimba-outline-blue shadow-sm">
            <i class="bi bi-plus-circle"></i> Input Nilai
        </a>
    </div>
</div>

<!-- Stat Cards -->
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="bimba-card p-3">
            <div class="d-flex align-items-center gap-3">
                <div class="stat-icon blue">
                    <i class="bi bi-people-fill"></i>
                </div>
                <div>
                    <span class="text-muted small">Total Siswa Dibina</span>
                    <h3 class="fw-extrabold mb-0" style="color: var(--bb-blue);">{{ $assignedStudentsCount }}</h3>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="bimba-card p-3">
            <div class="d-flex align-items-center gap-3">
                <div class="stat-icon orange">
                    <i class="bi bi-door-open-fill"></i>
                </div>
                <div>
                    <span class="text-muted small">Kelas / Rombel</span>
                    <h3 class="fw-extrabold mb-0" style="color: var(--bb-orange);">{{ $assignedClasses->count() }}</h3>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="bimba-card p-3">
            <div class="d-flex align-items-center gap-3">
                <div class="stat-icon yellow">
                    <i class="bi bi-calendar-week-fill"></i>
                </div>
                <div>
                    <span class="text-muted small">Jadwal Hari Ini</span>
                    <h3 class="fw-extrabold mb-0" style="color: #b45309;">{{ $todaySchedules->count() }}</h3>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="bimba-card p-3">
            <div class="d-flex align-items-center gap-3">
                <div class="stat-icon blue">
                    <i class="bi bi-journal-bookmark-fill"></i>
                </div>
                <div>
                    <span class="text-muted small">Materi Diunggah</span>
                    <h3 class="fw-extrabold mb-0" style="color: var(--bb-dark-blue);">{{ $totalMaterials }}</h3>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <!-- Jadwal Mengajar Hari Ini -->
    <div class="col-lg-7">
        <div class="bimba-card h-100 p-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="fw-bold mb-0" style="color: var(--bb-text-primary);"><i class="bi bi-clock-history me-2" style="color: var(--bb-blue);"></i> Jadwal Mengajar Hari Ini ({{ $todayIndoDay }})</h5>
                <a href="{{ route('tutor.schedules.index') }}" class="btn btn-sm btn-bimba-soft-blue">Semua Jadwal</a>
            </div>
            
            @forelse($todaySchedules as $sched)
                <div class="p-3 mb-3 rounded-4 d-flex flex-wrap justify-content-between align-items-center gap-3" style="background-color: var(--bb-extra-light); border: 1px solid var(--bb-border);">
                    <div>
                        <div class="d-flex align-items-center gap-2 mb-1">
                            <span class="badge-bimba-blue small">
                                <i class="bi bi-clock me-1"></i> {{ substr($sched->start_time, 0, 5) }} - {{ substr($sched->end_time, 0, 5) }} WIB
                            </span>
                            <span class="badge-bimba-orange small">{{ strtoupper($sched->learning_mode) }}</span>
                        </div>
                        <h6 class="fw-bold mb-1" style="color: var(--bb-text-primary);">{{ $sched->program->name ?? 'Program Bimbingan' }}</h6>
                        <small class="text-muted">
                            Kelompok: <strong>{{ $sched->bimbaClass->name ?? 'Semua Siswa' }}</strong> 
                            ({{ $sched->bimbaClass ? $sched->bimbaClass->students->count() : '0' }} Siswa)
                        </small>
                    </div>
                    <div>
                        @if(!empty($scheduleAttendanceStatus[$sched->id]))
                            <span class="badge-bimba-blue px-3 py-2">
                                <i class="bi bi-check-circle-fill me-1 text-success"></i> Absensi Terisi
                            </span>
                        @else
                            <a href="{{ route('tutor.attendances.create', ['schedule_id' => $sched->id]) }}" class="btn btn-sm btn-bimba-primary shadow-sm">
                                <i class="bi bi-check2-square"></i> Isi Absensi Sekarang
                            </a>
                        @endif
                    </div>
                </div>
            @empty
                <div class="text-center py-5">
                    <i class="bi bi-cup-hot text-muted fs-1 d-block mb-2"></i>
                    <h6 class="fw-semibold" style="color: var(--bb-text-primary);">Tidak ada jadwal mengajar hari ini</h6>
                    <p class="text-muted small mb-0">Waktu luang dapat dimanfaatkan untuk mempersiapkan modul dan materi ajar.</p>
                </div>
            @endforelse
        </div>
    </div>

    <!-- Nilai Terbaru yang Diinput & Kelas Binaan -->
    <div class="col-lg-5">
        <div class="bimba-card p-4 mb-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="fw-bold mb-0" style="color: var(--bb-text-primary);"><i class="bi bi-mortarboard me-2" style="color: var(--bb-orange);"></i> Input Nilai Terkini</h5>
                <a href="{{ route('tutor.grades.index') }}" class="btn btn-sm btn-bimba-soft-orange">Semua Nilai</a>
            </div>
            
            <div class="list-group list-group-flush">
                @forelse($recentGrades as $grade)
                    <div class="list-group-item px-0 py-2 d-flex justify-content-between align-items-center border-0 border-bottom">
                        <div>
                            <div class="fw-semibold" style="color: var(--bb-text-primary);">{{ $grade->student->full_name ?? '-' }}</div>
                            <small class="text-muted">{{ $grade->subject }} &bull; {{ $grade->assessment_name }}</small>
                        </div>
                        <div class="text-end">
                            <span class="badge-bimba-blue fs-6">{{ $grade->score }}</span>
                            <div class="small text-muted" style="font-size: 0.72rem;">{{ $grade->assessment_date ? \Carbon\Carbon::parse($grade->assessment_date)->format('d M') : '' }}</div>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-4 text-muted small">
                        Belum ada evaluasi nilai yang Anda masukkan.
                    </div>
                @endforelse
            </div>
        </div>

        <div class="bimba-card p-4">
            <h5 class="fw-bold mb-3" style="color: var(--bb-text-primary);"><i class="bi bi-collection me-2" style="color: var(--bb-blue);"></i> Rombongan Belajar Anda</h5>
            
            @forelse($assignedClasses as $cls)
                <div class="p-3 rounded-3 mb-2 d-flex justify-content-between align-items-center" style="background-color: var(--bb-extra-light); border: 1px solid var(--bb-border);">
                    <div>
                        <div class="fw-semibold" style="color: var(--bb-text-primary);">{{ $cls->name }}</div>
                        <small class="text-muted">{{ $cls->program->name ?? '-' }} &bull; {{ $cls->room ?? 'Ruang Belajar' }}</small>
                    </div>
                    <span class="badge-bimba-blue">{{ $cls->students_count }} Siswa</span>
                </div>
            @empty
                <div class="text-center py-3 text-muted small">Belum ada kelas yang ditetapkan untuk Anda.</div>
            @endforelse
        </div>
    </div>
</div>
@endsection
