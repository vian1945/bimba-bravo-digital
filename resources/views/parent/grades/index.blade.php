@extends('layouts.parent')

@section('title', 'Nilai & Evaluasi Belajar Anak')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
    <div>
        <h3 class="fw-bold mb-1"><i class="bi bi-mortarboard text-warning me-2"></i>Hasil Nilai & Evaluasi Belajar</h3>
        @if($student)
            <p class="text-muted mb-0">Catatan pencapaian nilai tugas dan ujian ananda <strong>{{ $student->full_name }}</strong>.</p>
        @else
            <p class="text-muted mb-0">Catatan nilai hasil belajar siswa.</p>
        @endif
    </div>
    @if($averageScore > 0)
    <div>
        <div class="badge bg-primary fs-6 px-3 py-2 rounded-pill shadow-sm">
            Rata-rata Nilai: {{ round($averageScore, 1) }}
        </div>
    </div>
    @endif
</div>

<div class="card border-0 shadow-sm rounded-4 overflow-hidden">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table mobile-records table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">Tanggal Evaluasi</th>
                        <th>Mata Pelajaran</th>
                        <th>Bentuk Evaluasi</th>
                        <th>Nilai Perolehan</th>
                        <th>Nilai Maksimum</th>
                        <th>Tutor Penilai</th>
                        <th>Catatan Perkembangan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($grades as $grade)
                    <tr>
                        <td class="ps-4 text-muted small">
                            {{ \Carbon\Carbon::parse($grade->assessment_date)->format('d/m/Y') }}
                        </td>
                        <td class="fw-bold text-dark">{{ $grade->subject }}</td>
                        <td>
                            <div class="fw-semibold text-dark">{{ $grade->assessment_name }}</div>
                            <small class="text-muted">{{ ucfirst(str_replace('_', ' ', $grade->assessment_type)) }}</small>
                        </td>
                        <td>
                            <span class="badge {{ $grade->score >= 80 ? 'bg-success' : ($grade->score >= 60 ? 'bg-primary' : 'bg-warning') }} fs-6 px-3 py-2">
                                {{ $grade->score }}
                            </span>
                        </td>
                        <td class="text-secondary">{{ $grade->max_score }}</td>
                        <td>
                            <span class="small fw-medium">{{ $grade->tutor->user->name ?? 'Tutor Pembimbing' }}</span>
                        </td>
                        <td>
                            <small class="text-secondary">{{ $grade->notes ?? '-' }}</small>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-5">
                            <i class="bi bi-journal-x text-muted fs-1 d-block mb-2"></i>
                            <h6 class="fw-semibold text-dark">Belum ada nilai evaluasi yang tercatat</h6>
                            <p class="text-muted small mb-0">Nilai akan tampil setelah tutor mengisi evaluasi berkala.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if(method_exists($grades, 'hasPages') && $grades->hasPages())
    <div class="card-footer bg-white border-0 py-3">
        {{ $grades->links() }}
    </div>
    @endif
</div>
@endsection
