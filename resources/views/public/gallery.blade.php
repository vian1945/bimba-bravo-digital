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
                    <a href="{{ route('public.gallery.show', $gal) }}" class="gallery-preview" aria-label="Lihat foto dan detail {{ $gal->title }}">
                        <img src="{{ $gal->image_url }}" alt="{{ $gal->title }}" loading="lazy" decoding="async">
                        <span><i class="bi bi-arrows-fullscreen me-1"></i> Lihat foto</span>
                    </a>
                    <div class="p-4 d-flex flex-column flex-grow-1">
                        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
                            <span class="badge-bimba-blue small">{{ $gal->category }}</span>
                            @if($gal->event_date)
                                <small class="text-muted"><i class="bi bi-calendar3 me-1"></i> {{ $gal->event_date->format('d M Y') }}</small>
                            @endif
                        </div>
                        <h5 class="fw-bold mb-2 fs-6" style="color: var(--bb-text-primary);">{{ $gal->title }}</h5>
                        <p class="small mb-3 flex-grow-1" style="color: var(--bb-text-secondary); line-height: 1.7;">{{ \Illuminate\Support\Str::limit($gal->description, 150) }}</p>
                        <a href="{{ route('public.gallery.show', $gal) }}" class="fw-semibold text-decoration-none">Lihat detail <i class="bi bi-arrow-right ms-1"></i></a>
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
<style>
.gallery-preview { position:relative; display:flex; align-items:center; justify-content:center; aspect-ratio:4/3; background:#eaf2f6; padding:12px; overflow:hidden; }
.gallery-preview img { width:100%; height:100%; object-fit:contain; transition:transform .2s; }
.gallery-preview span { position:absolute; bottom:16px; right:16px; padding:6px 10px; border-radius:20px; background:#fff; color:#005979; font-size:12px; box-shadow:0 2px 8px #0002; }
.gallery-preview:hover img { transform:scale(1.025); }
.gallery-preview:focus-visible { outline:3px solid #ff8a00; outline-offset:-3px; }
@media(max-width:575px) { .gallery-preview { aspect-ratio: 4/3; } }
</style>
@endsection
