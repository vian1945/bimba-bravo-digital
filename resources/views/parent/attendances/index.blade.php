@extends('layouts.parent')

@section('title', 'Rekap Presensi Anak')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
    <div>
        <h3 class="fw-bold mb-1"><i class="bi bi-calendar-check text-success me-2"></i>Rekap Kehadiran Belajar</h3>
        @if($student)
            <p class="text-muted mb-0">Catatan presensi bimbingan ananda <strong>{{ $student->full_name }}</strong>.</p>
        @else
            <p class="text-muted mb-0">Catatan presensi kehadiran siswa.</p>
        @endif
    </div>
</div>

<!-- Attendance Stat Counters -->
<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="card border-0 shadow-sm rounded-4 p-3 text-center bg-white">
            <span class="text-muted small">Tingkat Kehadiran</span>
            <div class="display-6 fw-bold text-success">{{ $stats['percentage'] }}%</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card border-0 shadow-sm rounded-4 p-3 text-center bg-white">
            <span class="text-muted small">Total Hadir</span>
            <div class="display-6 fw-bold text-primary">{{ $stats['hadir'] }}</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card border-0 shadow-sm rounded-4 p-3 text-center bg-white">
            <span class="text-muted small">Izin / Sakit</span>
            <div class="display-6 fw-bold text-warning">{{ $stats['izin'] + $stats['sakit'] }}</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card border-0 shadow-sm rounded-4 p-3 text-center bg-white">
            <span class="text-muted small">Tanpa Keterangan</span>
            <div class="display-6 fw-bold text-danger">{{ $stats['alpa'] }}</div>
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm rounded-4 overflow-hidden">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table mobile-records table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">Tanggal</th>
                        <th>Jadwal / Sesi</th>
                        <th>Tutor Pembimbing</th>
                        <th>Status Kehadiran</th>
                        <th>Catatan Keaktifan Belajar</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($attendances as $att)
                    <tr>
                        <td class="ps-4 fw-medium text-dark">
                            {{ \Carbon\Carbon::parse($att->date)->format('d M Y') }}
                        </td>
                        <td>
                            <small class="text-muted">
                                {{ $att->schedule ? $att->schedule->day_of_week . ' (' . substr($att->schedule->start_time, 0, 5) . ')' : 'Sesi Reguler' }}
                            </small>
                        </td>
                        <td>
                            <span class="fw-semibold text-dark">{{ $att->tutor->user->name ?? 'Tutor BIMBA' }}</span>
                        </td>
                        <td>
                            @if($att->status === 'hadir')
                                <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1"><i class="bi bi-check-circle-fill me-1"></i> Hadir</span>
                            @elseif($att->status === 'izin')
                                <span class="badge bg-info-subtle text-info border border-info-subtle px-2 py-1"><i class="bi bi-info-circle me-1"></i> Izin</span>
                            @elseif($att->status === 'sakit')
                                <span class="badge bg-warning-subtle text-warning border border-warning-subtle px-2 py-1"><i class="bi bi-bandaid me-1"></i> Sakit</span>
                            @else
                                <span class="badge bg-danger-subtle text-danger border border-danger-subtle px-2 py-1"><i class="bi bi-x-circle me-1"></i> Alpa</span>
                            @endif
                        </td>
                        <td>
                            <small class="text-secondary">{{ $att->notes ?? '-' }}</small>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center py-5">
                            <i class="bi bi-calendar-check text-muted fs-1 d-block mb-2"></i>
                            <h6 class="fw-semibold text-dark">Belum ada catatan presensi</h6>
                            <p class="text-muted small mb-0">Presensi akan muncul otomatis setelah tutor mengisi absensi kelas.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if(method_exists($attendances, 'hasPages') && $attendances->hasPages())
    <div class="card-footer bg-white border-0 py-3">
        {{ $attendances->links() }}
    </div>
    @endif
</div>
@endsection
