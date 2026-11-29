@extends('layouts.parent')

@section('title', 'Belajar & Modul Anak')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
    <div>
        <h3 class="fw-bold mb-1"><i class="bi bi-file-earmark-text text-primary me-2"></i>Belajar & Modul Anak</h3>
        @if($student)
            <p class="text-muted mb-0">Unduh lembar kerja, modul baca, dan video pembelajaran untuk ananda <strong>{{ $student->full_name }}</strong>.</p>
        @else
            <p class="text-muted mb-0">Materi bimbingan belajar siswa.</p>
        @endif
    </div>
</div>

<div class="row g-4">
    @forelse($materials as $mat)
    <div class="col-md-6 col-lg-4">
        <div class="card border-0 shadow-sm rounded-4 h-100 p-4 d-flex flex-column justify-content-between">
            <div>
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-3 py-1 rounded-pill">
                        {{ ucfirst(str_replace('_', ' ', $mat->category)) }}
                    </span>
                    <small class="text-muted">{{ $mat->created_at->format('d M Y') }}</small>
                </div>

                <h5 class="fw-bold text-dark mb-2">{{ $mat->title }}</h5>
                <div class="small fw-semibold text-secondary mb-2"><i class="bi bi-journal-text me-1"></i> {{ $mat->subject }}</div>
                <p class="small text-muted mb-3" style="min-height: 40px;">
                    {{ $mat->description ?? 'Bahan ajar bimbingan belajar.' }}
                </p>
                <div class="small text-muted mb-3">
                    <i class="bi bi-person-circle me-1"></i> Oleh: {{ $mat->tutor->user->name ?? 'Tutor BIMBA' }}
                </div>
            </div>

            <div class="border-top pt-3">
                @if($mat->file_path)
                    @if(str_starts_with($mat->file_path, 'modul-'))
                        <a href="{{ route('materials.read', $mat) }}" class="btn btn-primary rounded-pill w-100 mb-2">Baca / Mulai Belajar</a>
                    @endif
                    <a href="{{ str_starts_with($mat->file_path, 'modul-') ? route('materials.download', $mat) : asset($mat->file_path) }}" target="_blank" class="btn btn-primary rounded-pill w-100 btn-sm">
                        <i class="bi bi-download me-1"></i> Unduh Berkas Materi
                    </a>
                @elseif($mat->external_link)
                    <a href="{{ $mat->external_link }}" target="_blank" class="btn btn-outline-info rounded-pill w-100 btn-sm">
                        <i class="bi bi-box-arrow-up-right me-1"></i> Buka Tautan / Video Belajar
                    </a>
                @else
                    <button class="btn btn-light rounded-pill w-100 btn-sm" disabled>Materi Tersedia di Kelas</button>
                @endif
            </div>
        </div>
    </div>
    @empty
    <div class="col-12">
        <div class="card border-0 shadow-sm rounded-4 p-5 text-center">
            <i class="bi bi-file-earmark-check text-muted fs-1 mb-2"></i>
            <h6 class="fw-semibold text-dark">Belum ada materi pembelajaran yang dibagikan</h6>
            <p class="text-muted small mb-0">Tutor akan membagikan lembar kerja dan materi pendukung di sini.</p>
        </div>
    </div>
    @endforelse
</div>

@if(method_exists($materials, 'hasPages') && $materials->hasPages())
<div class="mt-4">
    {{ $materials->links() }}
</div>
@endif
@endsection
