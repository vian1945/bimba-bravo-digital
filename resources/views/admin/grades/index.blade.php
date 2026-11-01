@extends('layouts.admin')

@section('title', 'Nilai Siswa')
@section('page_title', 'Kelola Nilai & Evaluasi Siswa')

@section('content')
<div class="admin-card">
    <div class="admin-card-header flex-wrap gap-2">
        <h5 class="fw-bold mb-0">Daftar Nilai Siswa</h5>
        <a href="{{ route('admin.grades.create') }}" class="btn btn-primary btn-sm rounded-pill px-3">
            <i class="bi bi-plus-circle me-1"></i> Input Nilai Baru
        </a>
    </div>

    <!-- Filter Form -->
    <div class="p-3 bg-light border-bottom">
        <form action="{{ route('admin.grades.index') }}" method="GET" class="row g-2 align-items-center">
            <div class="col-md-4">
                <select name="student_id" class="form-select form-select-sm">
                    <option value="">-- Semua Siswa --</option>
                    @foreach($students as $st)
                        <option value="{{ $st->id }}" {{ request('student_id') == $st->id ? 'selected' : '' }}>{{ $st->full_name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <select name="assessment_type" class="form-select form-select-sm">
                    <option value="">-- Semua Jenis Penilaian --</option>
                    <option value="harian" {{ request('assessment_type') === 'harian' ? 'selected' : '' }}>Harian</option>
                    <option value="tugas" {{ request('assessment_type') === 'tugas' ? 'selected' : '' }}>Tugas / PR</option>
                    <option value="kuis" {{ request('assessment_type') === 'kuis' ? 'selected' : '' }}>Kuis</option>
                    <option value="evaluasi_bulanan" {{ request('assessment_type') === 'evaluasi_bulanan' ? 'selected' : '' }}>Evaluasi Bulanan</option>
                    <option value="uts" {{ request('assessment_type') === 'uts' ? 'selected' : '' }}>UTS / PTS</option>
                    <option value="uas" {{ request('assessment_type') === 'uas' ? 'selected' : '' }}>UAS / PAS</option>
                </select>
            </div>
            <div class="col-md-3">
                <input type="text" name="subject" class="form-control form-control-sm" placeholder="Mata pelajaran..." value="{{ request('subject') }}">
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-dark btn-sm w-100">Filter</button>
            </div>
        </form>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0 small">
            <thead class="table-light">
                <tr>
                    <th class="ps-4">Tanggal</th>
                    <th>Nama Siswa</th>
                    <th>Mata Pelajaran</th>
                    <th>Penilaian / Topik</th>
                    <th>Jenis</th>
                    <th>Skor</th>
                    <th>Predikat</th>
                    <th>Tutor</th>
                    <th class="text-end pe-4">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($grades as $gr)
                    <tr>
                        <td class="ps-4 fw-bold">{{ $gr->assessment_date->format('d/m/Y') }}</td>
                        <td>
                            <strong class="text-dark">{{ $gr->student->full_name ?? '-' }}</strong>
                            <div class="text-muted small">{{ $gr->student->program->name ?? '' }}</div>
                        </td>
                        <td>{{ $gr->subject }}</td>
                        <td>{{ $gr->assessment_name }}</td>
                        <td><span class="badge bg-light text-dark border">{{ strtoupper($gr->assessment_type) }}</span></td>
                        <td class="fw-bold text-primary fs-6">{{ $gr->score }} / {{ $gr->max_score }}</td>
                        <td><span class="badge bg-info text-dark">{{ $gr->score_grade }}</span></td>
                        <td>{{ $gr->tutor->user->name ?? '-' }}</td>
                        <td class="text-end pe-4">
                            <div class="btn-group btn-group-sm">
                                <a href="{{ route('admin.grades.edit', $gr->id) }}" class="btn btn-light border" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('admin.grades.destroy', $gr->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus data nilai ini?')">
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
                    <tr><td colspan="9" class="text-center py-4 text-muted">Belum ada data nilai.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="p-3 border-top">
        {{ $grades->links() }}
    </div>
</div>
@endsection
