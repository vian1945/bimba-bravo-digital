@extends('layouts.admin')

@section('title', 'Jadwal Bimbingan')
@section('page_title', 'Kelola Jadwal Bimbingan Belajar')

@section('content')
<div class="admin-card">
    <div class="admin-card-header flex-wrap gap-2">
        <h5 class="fw-bold mb-0">Daftar Jadwal Bimbingan</h5>
        <a href="{{ route('admin.schedules.create') }}" class="btn btn-primary btn-sm rounded-pill px-3">
            <i class="bi bi-calendar-plus me-1"></i> Tambah Jadwal Baru
        </a>
    </div>

    <!-- Filter Form -->
    <div class="p-3 bg-light border-bottom">
        <form action="{{ route('admin.schedules.index') }}" method="GET" class="row g-2 align-items-center">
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
                    @foreach(['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'] as $d)
                        <option value="{{ $d }}" {{ request('day') === $d ? 'selected' : '' }}>{{ $d }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <select name="tutor_id" class="form-select form-select-sm">
                    <option value="">-- Semua Tutor --</option>
                    @foreach($tutors as $t)
                        <option value="{{ $t->id }}" {{ request('tutor_id') == $t->id ? 'selected' : '' }}>{{ $t->user->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-dark btn-sm w-100">Filter Jadwal</button>
            </div>
        </form>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0 small">
            <thead class="table-light">
                <tr>
                    <th class="ps-4">Hari & Jam</th>
                    <th>Program</th>
                    <th>Kelompok / Kelas</th>
                    <th>Materi / Subjek</th>
                    <th>Tutor Pengampu</th>
                    <th>Ruang / Mode</th>
                    <th>Publikasi</th>
                    <th class="text-end pe-4">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($schedules as $sc)
                    <tr>
                        <td class="ps-4">
                            <span class="badge bg-primary px-2 py-1 mb-1">{{ $sc->day_of_week }}</span>
                            <div class="fw-bold text-dark">{{ $sc->time_range }}</div>
                        </td>
                        <td><strong>{{ $sc->program->name ?? '-' }}</strong></td>
                        <td><span class="badge bg-light text-dark border">{{ $sc->bimbaClass->name ?? 'Semua Siswa' }}</span></td>
                        <td>{{ $sc->subject }}</td>
                        <td>{{ $sc->tutor->user->name ?? '-' }}</td>
                        <td>
                            <div>{{ $sc->room_or_link ?? '-' }}</div>
                            <small class="badge bg-light text-dark border">{{ strtoupper($sc->learning_mode) }}</small>
                        </td>
                        <td>
                            @if($sc->is_published)
                                <span class="badge bg-success">Tayang Publik</span>
                            @else
                                <span class="badge bg-secondary">Draft</span>
                            @endif
                        </td>
                        <td class="text-end pe-4">
                            <div class="btn-group btn-group-sm">
                                <a href="{{ route('admin.schedules.edit', $sc->id) }}" class="btn btn-light border" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('admin.schedules.destroy', $sc->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus jadwal ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="text-center py-4 text-muted">Belum ada jadwal bimbingan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
