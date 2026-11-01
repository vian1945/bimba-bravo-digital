@extends('layouts.public')

@section('title', 'Katalog Modul & Produk Belajar - BIMBA BRAVO Digital')

@section('content')
<!-- Header Banner (Figma Match) -->
<div class="py-5 border-bottom" style="background: linear-gradient(180deg, var(--bb-bg-main) 0%, var(--bb-light-blue) 100%);">
    <div class="container text-center">
        <span class="badge-bimba-orange mb-2 d-inline-block">KATALOG BELAJAR</span>
        <h1 class="fw-extrabold mb-2" style="color: var(--bb-text-primary);">Materi & Produk Pembelajaran</h1>
        <p class="text-secondary max-w-lg mx-auto mb-0" style="max-width: 650px;">
            Tersedia buku latihan calistung, modul tematik SD, flashcard interaktif, dan perlengkapan belajar resmi BIMBA BRAVO.
        </p>
    </div>
</div>

<div class="container py-5">
    <div class="row g-4">
        @forelse($products as $prod)
            <div class="col-lg-3 col-md-6">
                <div class="bimba-card h-100 d-flex flex-column overflow-hidden">
                    <img src="{{ $prod->image ?: 'https://images.unsplash.com/photo-1544716278-ca5e3f4abd8c?auto=format&fit=crop&w=400&q=80' }}" alt="{{ $prod->name }}" class="img-fluid w-100" style="height: 200px; object-fit: cover;">
                    <div class="p-4 d-flex flex-column flex-grow-1">
                        <span class="badge-bimba-blue mb-2 align-self-start small">{{ $prod->category }}</span>
                        <h5 class="fw-bold mb-2 fs-6" style="color: var(--bb-text-primary);">{{ $prod->name }}</h5>
                        <p class="small mb-3 flex-grow-1" style="color: var(--bb-text-secondary); line-height: 1.6;">{{ Str::limit($prod->description, 80) }}</p>

                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <span class="fw-extrabold fs-5" style="color: var(--bb-blue);">Rp {{ number_format($prod->price, 0, ',', '.') }}</span>
                            <span class="small text-muted">Stok: {{ $prod->stock }}</span>
                        </div>

                        <a href="{{ route('public.products.show', $prod->slug) }}" class="btn btn-bimba-primary btn-sm w-100">
                            <i class="bi bi-cart-plus"></i> Pesan Modul
                        </a>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12 text-center py-5">
                <i class="bi bi-box-seam fs-1 text-muted d-block mb-2"></i>
                <p class="text-muted">Katalog modul belum tersedia saat ini.</p>
            </div>
        @endforelse
    </div>
</div>
@endsection
