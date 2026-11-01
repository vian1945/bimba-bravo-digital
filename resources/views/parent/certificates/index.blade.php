@extends('layouts.parent')

@section('title', 'Sertifikat & Piagam Penghargaan Anak')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
    <div>
        <h3 class="fw-bold mb-1"><i class="bi bi-award text-warning me-2"></i>Sertifikat & Piagam Penghargaan</h3>
        @if($student)
            <p class="text-muted mb-0">Dokumen apresiasi resmi atas capaian modul dan prestasi ananda <strong>{{ $student->full_name }}</strong>.</p>
        @else
            <p class="text-muted mb-0">Dokumen sertifikat dan piagam penghargaan siswa.</p>
        @endif
    </div>
</div>

<div class="row g-4">
    @forelse($certificates as $cert)
    <div class="col-md-6 col-lg-4">
        <div class="card border-0 shadow-sm rounded-4 h-100 p-4 d-flex flex-column justify-content-between">
            <div>
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <span class="badge {{ $cert->type === 'sertifikat' ? 'bg-primary-subtle text-primary border border-primary-subtle' : 'bg-warning-subtle text-dark border border-warning-subtle' }} px-3 py-1 rounded-pill">
                        {{ $cert->type === 'sertifikat' ? 'Sertifikat Kelulusan' : 'Piagam Apresiasi' }}
                    </span>
                    <small class="text-muted">{{ \Carbon\Carbon::parse($cert->issue_date)->format('d M Y') }}</small>
                </div>

                <h5 class="fw-bold text-dark mb-2">{{ $cert->title }}</h5>
                <p class="small text-muted mb-3 text-truncate" style="max-height: 48px;">
                    {{ Str::limit($cert->description, 100) }}
                </p>
                <div class="small fw-mono text-secondary mb-3">{{ $cert->certificate_number }}</div>
            </div>

            <div class="border-top pt-3 d-flex justify-content-between align-items-center">
                <span class="badge bg-success-subtle text-success"><i class="bi bi-patch-check-fill me-1"></i> Terverifikasi</span>
                <a href="{{ route('parent.certificates.show', $cert->id) }}" class="btn btn-primary rounded-pill btn-sm px-3">
                    <i class="bi bi-eye me-1"></i> Lihat Dokumen
                </a>
            </div>
        </div>
    </div>
    @empty
    <div class="col-12">
        <div class="card border-0 shadow-sm rounded-4 p-5 text-center">
            <i class="bi bi-award text-muted fs-1 mb-2"></i>
            <h6 class="fw-semibold text-dark">Belum ada sertifikat atau piagam diterbitkan</h6>
            <p class="text-muted small mb-0">Sertifikat akan diberikan setelah siswa menuntaskan tahap modul bimbingan.</p>
        </div>
    </div>
    @endforelse
</div>
@endsection
