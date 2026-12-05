@extends('layouts.parent')

@section('title', 'Jadwal Bimbingan Anak')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
    <div>
        <h3 class="fw-bold mb-1"><i class="bi bi-calendar-week text-primary me-2"></i>Jadwal Bimbingan Belajar</h3>
        @if($student)
            <p class="text-muted mb-0">Jadwal sesi belajar ananda <strong>{{ $student->full_name }}</strong> ({{ $student->program->name ?? '-' }}).</p>
        @else
            <p class="text-muted mb-0">Jadwal bimbingan belajar mingguan.</p>
        @endif
    </div>
</div>

<div class="card border-0 shadow-sm rounded-4 overflow-hidden">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table mobile-records table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">Hari</th>
                        <th>Waktu Bimbingan</th>
                        <th>Program</th>
                        <th>Tutor Pembimbing</th>
                        <th>Mode Belajar</th>
                        <th>Ruangan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($schedules as $sched)
                    <tr>
                        <td class="ps-4">
                            <span class="badge bg-primary px-3 py-2 fs-6 rounded-pill">{{ $sched->day_of_week }}</span>
                        </td>
                        <td>
                            <strong class="text-dark">{{ substr($sched->start_time, 0, 5) }} - {{ substr($sched->end_time, 0, 5) }} WIB</strong>
                        </td>
                        <td>
                            <span class="fw-semibold text-dark">{{ $sched->program->name ?? '-' }}</span>
                        </td>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <i class="bi bi-person-circle text-primary"></i>
                                <span class="fw-medium">{{ $sched->tutor->user->name ?? 'Tutor BIMBA' }}</span>
                            </div>
                        </td>
                        <td>
                            @if($sched->learning_mode === 'offline')
                                <span class="badge bg-success-subtle text-success border border-success-subtle"><i class="bi bi-building me-1"></i> Tatap Muka</span>
                            @else
                                <span class="badge bg-primary-subtle text-primary border border-primary-subtle"><i class="bi bi-laptop me-1"></i> Online</span>
                            @endif
                        </td>
                        <td>
                            <span class="text-secondary small">{{ $sched->bimbaClass->room ?? 'Ruang Belajar' }}</span>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-5">
                            <i class="bi bi-calendar-x text-muted fs-1 d-block mb-2"></i>
                            <h6 class="fw-semibold text-dark">Belum ada jadwal bimbingan yang terdaftar</h6>
                            <p class="text-muted small mb-0">Hubungi manajemen BIMBA BRAVO jika jadwal belum terbit.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
