@extends('layouts.tutor')

@section('title', 'Riwayat Absensi Siswa')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
    <div>
        <h3 class="fw-bold mb-1"><i class="bi bi-calendar-check text-success me-2"></i>Riwayat Absensi Siswa</h3>
        <p class="text-muted mb-0">Catatan kehadiran siswa yang telah Anda input untuk sesi bimbingan.</p>
    </div>
    <div>
        <a href="{{ route('tutor.attendances.create') }}" class="btn btn-primary px-3 shadow-sm rounded-pill">
            <i class="bi bi-plus-circle me-1"></i> Isi Absensi Sesi Ini
        </a>
    </div>
</div>

<div class="card border-0 shadow-sm rounded-4 overflow-hidden">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">Tanggal</th>
                        <th>Siswa</th>
                        <th>Program</th>
                        <th>Jadwal / Waktu</th>
                        <th>Status Kehadiran</th>
                        <th>Catatan Keaktifan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($attendances as $att)
                    <tr>
                        <td class="ps-4 fw-medium text-dark">
                            {{ \Carbon\Carbon::parse($att->date)->format('d M Y') }}
                        </td>
                        <td>
                            <div class="fw-semibold text-dark">{{ $att->student->full_name ?? '-' }}</div>
                            <small class="text-muted">{{ $att->student->registration_number ?? '-' }}</small>
                        </td>
                        <td>
                            <span class="badge bg-light text-dark border">{{ $att->student->program->name ?? '-' }}</span>
                        </td>
                        <td>
                            <small class="text-muted">
                                {{ $att->schedule ? $att->schedule->day_of_week . ' (' . substr($att->schedule->start_time, 0, 5) . ')' : 'Sesi Reguler' }}
                            </small>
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
                        <td colspan="6" class="text-center py-5">
                            <i class="bi bi-calendar2-check text-muted fs-1 d-block mb-2"></i>
                            <h6 class="fw-semibold text-dark">Belum ada riwayat absensi</h6>
                            <p class="text-muted small mb-3">Klik tombol di atas untuk mengisi presensi kehadiran siswa kelas Anda.</p>
                            <a href="{{ route('tutor.attendances.create') }}" class="btn btn-sm btn-primary rounded-pill">
                                <i class="bi bi-plus me-1"></i> Input Absensi Baru
                            </a>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($attendances->hasPages())
    <div class="card-footer bg-white border-0 py-3">
        {{ $attendances->links() }}
    </div>
    @endif
</div>
@endsection
