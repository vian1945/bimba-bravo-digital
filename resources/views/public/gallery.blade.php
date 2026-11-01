@extends('layouts.public')

@section('title', 'Galeri Kegiatan & Prestasi - BIMBA BRAVO Digital')

@section('content')
<!-- Header Banner (Figma Match) -->
<div class="py-5 border-bottom" style="background: linear-gradient(180deg, var(--bb-bg-main) 0%, var(--bb-light-blue) 100%);">
    <div class="container text-center">
        <span class="badge-bimba-orange mb-2 d-inline-block">DOKUMENTASI RESMI</span>
        <h1 class="fw-extrabold mb-2" style="color: var(--bb-text-primary);">Galeri & Dokumentasi Kegiatan</h1>
        <p class="text-secondary max-w-lg mx-auto mb-0" style="max-width: 650px;">
            Dokumentasi keceriaan belajar harian, outing class edukatif, dan pencapaian prestasi siswa BIMBA BRAVO.
        </p>

        <!-- Category Filters -->
        <div class="d-flex justify-content-center gap-2 mt-4 flex-wrap">
            <a href="{{ route('public.gallery') }}" class="btn btn-sm rounded-pill px-3 {{ empty($category) ? 'btn-bimba-primary' : 'btn-outline-secondary' }}" style="{{ empty($category) ? '' : 'background-color: #fff;' }}">
                Semua Kategori
            </a>
            @foreach($categories as $cat)
                <a href="{{ route('public.gallery', ['category' => $cat]) }}" class="btn btn-sm rounded-pill px-3 {{ $category === $cat ? 'btn-bimba-primary' : 'btn-outline-secondary' }}" style="{{ $category === $cat ? '' : 'background-color: #fff;' }}">
                    {{ $cat }}
                </a>
            @endforeach
        </div>
    </div>
</div>

<div class="container py-5">
    <div class="row g-4">
        @forelse($galleries as $gal)
            <div class="col-lg-4 col-md-6">
                <div class="bimba-card overflow-hidden h-100 d-flex flex-column">
                    <img src="{{ $gal->image_path }}" alt="{{ $gal->title }}" class="img-fluid w-100" style="height: 240px; object-fit: cover;">
                    <div class="p-4 d-flex flex-column flex-grow-1">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="badge-bimba-blue small">{{ $gal->category }}</span>
                            @if($gal->event_date)
                                <small class="text-muted"><i class="bi bi-calendar3 me-1"></i> {{ $gal->event_date->format('d M Y') }}</small>
                            @endif
                        </div>
                        <h5 class="fw-bold mb-2 fs-6" style="color: var(--bb-text-primary);">{{ $gal->title }}</h5>
                        <p class="small mb-0 flex-grow-1" style="color: var(--bb-text-secondary); line-height: 1.6;">{{ $gal->description }}</p>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12 text-center py-5">
                <i class="bi bi-images fs-1 text-muted d-block mb-2"></i>
                <p class="text-muted">Belum ada foto kegiatan di kategori ini.</p>
            </div>
        @endforelse
    </div>

    <div class="mt-4 d-flex justify-content-center">
        {{ $galleries->links() }}
    </div>
</div>
@endsection
