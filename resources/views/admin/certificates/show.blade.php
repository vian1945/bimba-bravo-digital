@extends('layouts.admin')

@section('title', 'Sertifikat: ' . $certificate->title)

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3 d-print-none">
    <div>
        <a href="{{ route('admin.certificates.index') }}" class="text-decoration-none text-muted small">
            <i class="bi bi-arrow-left me-1"></i> Kembali ke Daftar Penghargaan
        </a>
        <h3 class="fw-bold mt-2 mb-1">Pratinjau Sertifikat Resmi</h3>
        <p class="text-muted mb-0">Dokumen tanda bukti kelulusan & apresiasi prestasi anak.</p>
    </div>
    <div class="d-flex gap-2">
        <button onclick="window.print()" class="btn btn-primary rounded-pill px-4 shadow-sm">
            <i class="bi bi-printer me-1"></i> Cetak Dokumen
        </button>
        <form action="{{ route('admin.certificates.destroy', $certificate->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus sertifikat ini?')">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-outline-danger rounded-pill px-3 shadow-sm">
                <i class="bi bi-trash"></i>
            </button>
        </form>
    </div>
</div>

<!-- Certificate Frame -->
<div class="card border-0 shadow-sm rounded-4 overflow-hidden p-3 p-md-5 bg-white print-area">
    <div style="border: 8px double #1e40af; padding: 40px; border-radius: 16px; background: radial-gradient(circle at center, #ffffff 0%, #f8fafc 100%); position: relative;">
        
        <!-- Watermark / Background Accent -->
        <div style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); opacity: 0.04; font-size: 20rem; pointer-events: none; font-weight: 900; color: #1e40af;">
            B
        </div>

        <div class="text-center position-relative" style="z-index: 2;">
            <!-- Header Logo -->
            <div class="d-inline-flex align-items-center justify-content-center bg-primary text-white rounded-circle shadow-sm mb-3" style="width: 72px; height: 72px; font-size: 2rem; font-weight: 800;">
                B
            </div>

            <h5 class="fw-bold text-primary tracking-widest text-uppercase mb-1" style="letter-spacing: 4px;">BIMBA BRAVO DIGITAL</h5>
            <p class="text-muted small mb-4">Lembaga Layanan Bimbingan Belajar Anak Terpadu</p>

            <h1 class="display-5 fw-extrabold text-dark text-uppercase mb-1" style="font-family: serif; letter-spacing: 2px;">
                {{ $certificate->type === 'sertifikat' ? 'SERTIFIKAT KELULUSAN' : 'PIAGAM PENGHARGAAN' }}
            </h1>
            <p class="text-muted small fw-mono mb-4">Nomor: {{ $certificate->certificate_number }}</p>

            <p class="text-secondary mb-2" style="font-size: 1.1rem;">Diberikan dengan bangga kepada:</p>
            <h2 class="display-6 fw-bold text-primary border-bottom border-2 border-primary d-inline-block px-5 pb-2 mb-4" style="font-family: serif;">
                {{ $certificate->student->full_name ?? '-' }}
            </h2>

            <p class="lead text-dark mx-auto mb-4" style="max-width: 750px; line-height: 1.8; font-size: 1.05rem;">
                {{ $certificate->description }}
            </p>

            <div class="badge bg-warning-subtle text-dark border border-warning px-3 py-2 fs-6 rounded-pill mb-5">
                <i class="bi bi-star-fill text-warning me-1"></i> {{ $certificate->title }}
            </div>

            <!-- Signatures -->
            <div class="row pt-4 text-center justify-content-around">
                <div class="col-4">
                    <p class="small text-muted mb-5">Tutor Pembimbing,</p>
                    <div class="fw-bold text-dark pt-2 border-top d-inline-block px-4">
                        {{ $certificate->student->bimbaClass->tutor->user->name ?? 'Tutor BIMBA BRAVO' }}
                    </div>
                </div>
                <div class="col-4">
                    <div class="d-inline-block text-center mb-2">
                        <i class="bi bi-patch-check-fill text-primary" style="font-size: 3rem;"></i>
                    </div>
                    <div class="small text-muted fw-semibold">TERVERIFIKASI DIGITAL</div>
                </div>
                <div class="col-4">
                    <p class="small text-muted mb-5">Jakarta, {{ \Carbon\Carbon::parse($certificate->issue_date)->format('d F Y') }}<br>Direktur BIMBA BRAVO,</p>
                    <div class="fw-bold text-dark pt-2 border-top d-inline-block px-4">
                        Manajemen BIMBA BRAVO
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection
