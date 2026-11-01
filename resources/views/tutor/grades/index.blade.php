@extends('layouts.tutor')

@section('title', 'Penilaian Siswa')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
    <div>
        <h3 class="fw-bold mb-1"><i class="bi bi-mortarboard text-primary me-2"></i>Penilaian & Evaluasi Belajar</h3>
        <p class="text-muted mb-0">Input dan kelola nilai tugas harian, kuis, evaluasi bulanan, dan ujian siswa binaan Anda.</p>
    </div>
    <div>
        <a href="{{ route('tutor.grades.create') }}" class="btn btn-primary px-3 shadow-sm rounded-pill">
            <i class="bi bi-plus-circle me-1"></i> Input Nilai Baru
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
                        <th>Mata Pelajaran</th>
                        <th>Evaluasi</th>
                        <th>Nilai</th>
                        <th>Catatan</th>
                        <th class="text-end pe-4">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($grades as $grade)
                    <tr>
                        <td class="ps-4 text-muted small">
                            {{ \Carbon\Carbon::parse($grade->assessment_date)->format('d/m/Y') }}
                        </td>
                        <td>
                            <div class="fw-semibold text-dark">{{ $grade->student->full_name ?? '-' }}</div>
                            <small class="text-muted">{{ $grade->student->registration_number ?? '-' }}</small>
                        </td>
                        <td>
                            <span class="badge bg-light text-dark border">{{ $grade->student->program->name ?? '-' }}</span>
                        </td>
                        <td class="fw-medium text-dark">{{ $grade->subject }}</td>
                        <td>
                            <div class="fw-semibold">{{ $grade->assessment_name }}</div>
                            <small class="text-muted">{{ ucfirst(str_replace('_', ' ', $grade->assessment_type)) }}</small>
                        </td>
                        <td>
                            <span class="badge {{ $grade->score >= 80 ? 'bg-success' : ($grade->score >= 60 ? 'bg-primary' : 'bg-warning') }} fs-6">
                                {{ $grade->score }} / {{ $grade->max_score }}
                            </span>
                        </td>
                        <td>
                            <small class="text-secondary">{{ $grade->notes ?? '-' }}</small>
                        </td>
                        <td class="text-end pe-4">
                            <a href="{{ route('tutor.grades.edit', $grade->id) }}" class="btn btn-sm btn-outline-primary" title="Edit Nilai">
                                <i class="bi bi-pencil"></i>
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center py-5">
                            <i class="bi bi-journal-x text-muted fs-1 d-block mb-2"></i>
                            <h6 class="fw-semibold text-dark">Belum ada nilai yang diinput</h6>
                            <p class="text-muted small mb-3">Mulai input nilai tugas atau kuis siswa bimbingan Anda sekarang.</p>
                            <a href="{{ route('tutor.grades.create') }}" class="btn btn-sm btn-primary rounded-pill">
                                <i class="bi bi-plus me-1"></i> Input Nilai Baru
                            </a>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($grades->hasPages())
    <div class="card-footer bg-white border-0 py-3">
        {{ $grades->links() }}
    </div>
    @endif
</div>
@endsection
