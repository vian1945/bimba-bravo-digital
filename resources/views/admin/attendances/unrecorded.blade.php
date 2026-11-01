@extends('layouts.admin')

@section('title', 'Jadwal Belum Diabsen')
@section('page_title', 'Pemantauan Jadwal Belum Diabsen')

@section('content')
<div class="admin-card">
    <div class="admin-card-header flex-wrap gap-2">
        <div>
            <h5 class="fw-bold mb-0">Daftar Jadwal Bimbingan Aktif</h5>
            <small class="text-secondary">Pantau kedisiplinan tutor dalam menginput kehadiran siswa setiap sesi bimbingan.</small>
        </div>
        <a href="{{ route('admin.attendances.index') }}" class="btn btn-outline-secondary btn-sm">Kembali ke Absensi</a>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0 small">
            <thead class="table-light">
                <tr>
                    <th class="ps-4">Hari & Jam</th>
                    <th>Program</th>
                    <th>Kelompok Belajar</th>
                    <th>Tutor Penanggung Jawab</th>
                    <th>Mata Pelajaran</th>
                    <th>Status Pengisian</th>
                </tr>
            </thead>
            <tbody>
                @foreach($schedules as $sc)
                    <tr>
                        <td class="ps-4">
                            <span class="badge bg-primary px-2 py-1 mb-1">{{ $sc->day_of_week }}</span>
                            <div class="fw-bold">{{ $sc->time_range }}</div>
                        </td>
                        <td>{{ $sc->program->name ?? '-' }}</td>
                        <td>{{ $sc->bimbaClass->name ?? 'Semua Siswa' }}</td>
                        <td>
                            <strong>{{ $sc->tutor->user->name ?? '-' }}</strong>
                            <div class="text-muted small"><i class="bi bi-whatsapp text-success me-1"></i>{{ $sc->tutor->user->phone ?? '-' }}</div>
                        </td>
                        <td>{{ $sc->subject }}</td>
                        <td>
                            <span class="badge bg-warning text-dark"><i class="bi bi-clock me-1"></i> Perlu Dipantau Rutin</span>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
