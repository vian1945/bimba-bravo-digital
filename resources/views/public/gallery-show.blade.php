@extends('layouts.public')

@section('title', $gallery->title . ' - Galeri BIMBA BRAVO')

@section('content')
<div class="container py-4 py-md-5">
    <a href="{{ route('public.gallery') }}" class="text-decoration-none d-inline-block mb-4"><i class="bi bi-arrow-left me-2"></i>Kembali ke galeri</a>
    <div class="row g-4 align-items-start">
        <div class="col-lg-8">
            <div class="bimba-card p-2 p-md-3" style="background:#eaf2f6;">
                <a href="{{ $gallery->image_url }}" target="_blank" rel="noopener" aria-label="Buka foto ukuran penuh">
                    <img src="{{ $gallery->image_url }}" alt="{{ $gallery->title }}" style="display:block;width:100%;max-height:80vh;object-fit:contain;">
                </a>
            </div>
            <p class="small text-secondary mt-2">Ketuk foto untuk membuka ukuran penuh. Di HP, gunakan dua jari untuk memperbesar foto.</p>
        </div>
        <div class="col-lg-4">
            <article class="bimba-card p-4">
                <span class="badge-bimba-blue d-inline-block mb-3">{{ $gallery->category }}</span>
                <h1 class="h3 fw-bold" style="color:#243746;overflow-wrap:anywhere;">{{ $gallery->title }}</h1>
                @if($gallery->event_date)
                    <p class="small text-secondary my-3"><i class="bi bi-calendar3 me-2"></i>{{ $gallery->event_date->translatedFormat('d F Y') }}</p>
                @endif
                <hr>
                <h2 class="h6 fw-bold mt-4">Tentang dokumentasi ini</h2>
                @if(filled($gallery->description))
                    <div style="white-space:pre-line;overflow-wrap:anywhere;line-height:1.8;color:#425466;">{{ $gallery->description }}</div>
                @else
                    <p class="text-secondary mb-0">Deskripsi kegiatan belum ditambahkan.</p>
                @endif
                <a href="{{ $gallery->image_url }}" target="_blank" rel="noopener" class="btn btn-bimba-primary w-100 mt-4"><i class="bi bi-arrows-fullscreen me-2"></i>Buka foto penuh</a>
            </article>
        </div>
    </div>
</div>
@endsection
