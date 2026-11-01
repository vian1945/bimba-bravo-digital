@extends('layouts.parent')

@section('title', 'E-Rapor Hasil Belajar Anak')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
    <div>
        <h3 class="fw-bold mb-1"><i class="bi bi-file-earmark-medical text-primary me-2"></i>E-Rapor Hasil Belajar Siswa</h3>
        @if($student)
            <p class="text-muted mb-0">Laporan capaian perkembangan bimbingan ananda <strong>{{ $student->full_name }}</strong>.</p>
        @else
            <p class="text-muted mb-0">Laporan capaian belajar siswa.</p>
        @endif
    </div>
</div>

<div class="row g-4">
    @forelse($reportCards as $report)
    <div class="col-md-6 col-lg-4">
        <div class="card border-0 shadow-sm rounded-4 h-100 p-4 d-flex flex-column justify-content-between">
            <div>
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-3 py-1 rounded-pill">
                        {{ $report->academic_period }}
                    </span>
                    <small class="text-muted">{{ $report->published_at ? $report->published_at->format('d M Y') : '-' }}</small>
                </div>

                <h5 class="fw-bold text-dark mb-2">{{ $report->title }}</h5>
                <p class="small text-muted mb-3 text-truncate" style="max-height: 48px;">
                    {{ Str::limit($report->summary, 100) }}
                </p>
            </div>

            <div class="border-top pt-3 d-flex justify-content-between align-items-center">
                <span class="badge bg-success-subtle text-success"><i class="bi bi-check-circle-fill me-1"></i> Resmi Terbit</span>
                <a href="{{ route('parent.report-cards.show', $report->id) }}" class="btn btn-primary rounded-pill btn-sm px-3">
                    <i class="bi bi-eye me-1"></i> Buka E-Rapor
                </a>
            </div>
        </div>
    </div>
    @empty
    <div class="col-12">
        <div class="card border-0 shadow-sm rounded-4 p-5 text-center">
            <i class="bi bi-file-earmark-medical text-muted fs-1 mb-2"></i>
            <h6 class="fw-semibold text-dark">Belum ada dokumen E-Rapor</h6>
            <p class="text-muted small mb-0">E-Rapor akan diterbitkan secara berkala oleh manajemen dan tutor BIMBA BRAVO.</p>
        </div>
    </div>
    @endforelse
</div>
@endsection
