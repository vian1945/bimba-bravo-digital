@extends('layouts.tutor')

@section('title', 'Jadwal Mengajar Saya')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
    <div>
        <h3 class="fw-bold mb-1"><i class="bi bi-calendar-range text-primary me-2"></i>Jadwal Mengajar Bimbingan</h3>
        <p class="text-muted mb-0">Daftar hari, jam mengajar, dan kelas yang menjadi kewenangan Anda di BIMBA BRAVO.</p>
    </div>
</div>

<div class="card border-0 shadow-sm rounded-4 overflow-hidden">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">Hari</th>
                        <th>Waktu Bimbingan</th>
                        <th>Program</th>
                        <th>Kelas / Rombel</th>
                        <th>Jumlah Siswa</th>
                        <th>Mode Belajar</th>
                        <th class="text-end pe-4">Aksi Cepat</th>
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
                            <span class="fw-semibold">{{ $sched->program->name ?? '-' }}</span>
                        </td>
                        <td>
                            <span class="badge bg-light text-dark border">{{ $sched->bimbaClass->name ?? 'Semua Siswa Program' }}</span>
                        </td>
                        <td>
                            <span class="badge bg-info-subtle text-info">{{ $sched->bimbaClass ? $sched->bimbaClass->students->count() : '-' }} Siswa</span>
                        </td>
                        <td>
                            @if($sched->learning_mode === 'offline')
                                <span class="badge bg-success-subtle text-success"><i class="bi bi-building me-1"></i> Tatap Muka</span>
                            @else
                                <span class="badge bg-primary-subtle text-primary"><i class="bi bi-laptop me-1"></i> Online</span>
                            @endif
                        </td>
                        <td class="text-end pe-4">
                            <a href="{{ route('tutor.attendances.create', ['schedule_id' => $sched->id]) }}" class="btn btn-sm btn-outline-primary rounded-pill">
                                <i class="bi bi-check2-square me-1"></i> Buka Absensi
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-5">
                            <i class="bi bi-calendar-x text-muted fs-1 d-block mb-2"></i>
                            <h6 class="fw-semibold text-dark">Belum ada jadwal mengajar yang ditugaskan</h6>
                            <p class="text-muted small mb-0">Hubungi Administrator jika jadwal mengajar belum tercatat di sistem.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
