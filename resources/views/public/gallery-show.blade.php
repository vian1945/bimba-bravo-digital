@extends('layouts.public')

@section('title', $gallery->title . ' - Galeri BIMBA BRAVO')

@section('content')
<div class="container py-4 py-md-5">
    <a href="{{ route('public.gallery') }}" class="text-decoration-none d-inline-block mb-4"><i class="bi bi-arrow-left me-2"></i>Kembali ke galeri</a>
    <div class="row g-4 align-items-start">
        <div class="col-12">
            <div class="bimba-card p-2 p-md-3" style="background:#eaf2f6;">
                <a href="{{ $gallery->image_url }}" target="_blank" rel="noopener" aria-label="Buka foto ukuran penuh">
                    <img src="{{ $gallery->image_url }}" alt="{{ $gallery->title }}" style="display:block;width:100%;max-height:80vh;object-fit:contain;">
                </a>
            </div>
            <p class="small text-secondary mt-2">Ketuk foto untuk membuka ukuran penuh. Di HP, gunakan dua jari untuk memperbesar foto.</p>
        </div>
    </div>
</div>
@endsection

