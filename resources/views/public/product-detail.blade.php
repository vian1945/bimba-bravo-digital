@extends('layouts.public')

@section('title', $product->name . ' - BIMBA BRAVO Digital')

@section('content')
<!-- Header Banner -->
<div class="py-5 border-bottom" style="background: linear-gradient(180deg, var(--bb-bg-main) 0%, var(--bb-light-blue) 100%);">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb small mb-2">
                <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-decoration-none">Beranda</a></li>
                <li class="breadcrumb-item"><a href="{{ route('public.products') }}" class="text-decoration-none">Modul & Buku</a></li>
                <li class="breadcrumb-item active" aria-current="page">{{ $product->name }}</li>
            </ol>
        </nav>
        <div class="d-flex align-items-center gap-2 mb-1">
            <span class="badge-bimba-orange">{{ strtoupper($product->category) }}</span>
            @if($product->stock === null)
                <span class="badge-bimba-blue">Hubungi admin untuk ketersediaan</span>
            @elseif($product->stock > 0)
                <span class="badge-bimba-blue"><i class="bi bi-check-circle me-1"></i> Stok Tersedia ({{ $product->stock }})</span>
            @else
                <span class="badge bg-secondary">Stok Habis</span>
            @endif
        </div>
        <h1 class="fw-extrabold mb-0" style="color: var(--bb-text-primary);">{{ $product->name }}</h1>
    </div>
</div>

<div class="container py-5">
    <div class="row g-5">
        <!-- Foto & Preview Modul -->
        <div class="col-lg-5">
            <div class="bimba-card overflow-hidden p-3 text-center sticky-top" style="top: 100px;">
                <img src="{{ $product->image ?: asset('images/logo-bimba-bravo.svg') }}" alt="{{ $product->name }}" class="img-fluid rounded-4 w-100 bg-white p-3" style="max-height: 420px; object-fit: contain;">
                
                <div class="mt-3 p-3 rounded-3 text-start small" style="background-color: var(--bb-extra-light); border: 1px solid var(--bb-border);">
                    <div class="d-flex align-items-center gap-2 mb-2">
                        <i class="bi bi-shield-check text-success fs-5"></i>
                        <span class="fw-semibold" style="color: var(--bb-text-primary);">Modul Resmi BIMBA BRAVO</span>
                    </div>
                    <p class="text-secondary mb-0">Disusun oleh tim kurikulum berpengalaman dengan latihan soal bergambar interaktif dan panduan belajar terstruktur.</p>
                </div>
            </div>
        </div>

        <!-- Detail & Form / Login Prompt -->
        <div class="col-lg-7">
            <div class="bimba-card p-4 p-md-5">
                <div class="d-flex justify-content-between align-items-start mb-3 flex-wrap gap-2">
                    <div>
                        <span class="text-muted small">Harga Satuan Modul:</span>
                        <h2 class="fw-extrabold mb-0" style="color: var(--bb-orange);">{{ $product->price_label }}</h2>
                    </div>
                    <span class="badge rounded-pill px-3 py-2" style="background-color: var(--bb-light-orange); color: var(--bb-orange); font-weight: 600;">
                        <i class="bi bi-qr-code me-1"></i> Informasi Produk
                    </span>
                </div>

                <div class="mb-4">
                    <h6 class="fw-bold mb-2" style="color: var(--bb-text-primary);">Deskripsi Materi Modul:</h6>
                    <p class="text-secondary lh-lg mb-0">
                        {{ $product->description }}
                    </p>
                </div>

                <hr class="my-4" style="border-color: var(--bb-border);">

                @if($product->price === null)
                    <div class="alert alert-info">Harga belum dikonfirmasi. Silakan hubungi Bimba Bravo sebelum memesan.</div>
                    <a href="{{ $contactUrl }}" class="btn btn-bimba-primary">Tanyakan Produk</a>
                @elseif(Auth::check())
                    <!-- Formulir Pemesanan untuk Pengguna yang Sudah Login -->
                    <div class="d-flex align-items-center gap-2 p-3 rounded-4 mb-4" style="background-color: var(--bb-light-blue); border: 1px solid rgba(0, 150, 199, 0.2);">
                        <i class="bi bi-person-check-fill fs-4" style="color: var(--bb-blue);"></i>
                        <div>
                            <div class="fw-bold small" style="color: var(--bb-dark-blue);">Memesan sebagai: {{ Auth::user()->name }}</div>
                            <small class="text-muted">{{ Auth::user()->email }} &bull; {{ Auth::user()->phone ?: 'Nomor WhatsApp belum terdaftar' }}</small>
                        </div>
                    </div>

                    <h5 class="fw-bold mb-3" style="color: var(--bb-text-primary);">
                        <i class="bi bi-bag-check-fill text-warning me-2"></i> Formulir Pengiriman & Pembayaran
                    </h5>

                    <form action="{{ route('public.products.order', $product->slug) }}" method="POST">
                        @csrf
                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold text-secondary">Nama Lengkap Penerima <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="buyer_name" value="{{ old('buyer_name', Auth::user()->name) }}" required placeholder="Nama penerima">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold text-secondary">Nomor WhatsApp Penerima <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('buyer_phone') is-invalid @enderror" name="buyer_phone" value="{{ old('buyer_phone', Auth::user()->phone) }}" required placeholder="081234567890">
                                @error('buyer_phone')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-12">
                                <label class="form-label small fw-semibold text-secondary">Alamat Lengkap Pengiriman <span class="text-danger">*</span></label>
                                <textarea class="form-control @error('buyer_address') is-invalid @enderror" name="buyer_address" rows="3" required placeholder="Tuliskan alamat lengkap pengiriman modul (jalan, nomor rumah, RT/RW, kelurahan, kecamatan, kota)...">{{ old('buyer_address', Auth::user()->parentProfile->address ?? '') }}</textarea>
                                @error('buyer_address')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <button type="submit" class="btn btn-bimba-primary w-100 py-3 fw-bold shadow-sm">
                            <i class="bi bi-qr-code-scan me-2"></i> Buat Pesanan & Bayar QRIS Dinamis
                        </button>
                    </form>
                @else
                    <!-- Ajakan Login / Buat Akun jika Belum Login -->
                    <div class="p-4 rounded-4 text-center" style="background-color: var(--bb-light-blue); border: 2px dashed var(--bb-blue);">
                        <div class="d-inline-flex align-items-center justify-content-center bg-white rounded-circle mb-3 shadow-sm" style="width: 56px; height: 56px; color: var(--bb-blue);">
                            <i class="bi bi-person-lock fs-3"></i>
                        </div>
                        <h5 class="fw-bold mb-2" style="color: var(--bb-dark-blue);">Masuk untuk Memesan Modul</h5>
                        <p class="small text-secondary mb-4 mx-auto" style="max-width: 480px;">
                            Untuk memesan modul dan menerbitkan kode tagihan QRIS resmi, silakan masuk ke akun Anda atau daftar akun baru gratis terlebih dahulu.
                        </p>
                        <div class="d-flex flex-column flex-sm-row justify-content-center gap-2">
                            <a href="{{ route('login') }}" class="btn btn-bimba-primary px-4 py-2">
                                <i class="bi bi-box-arrow-in-right me-1"></i> Masuk Sekarang
                            </a>
                            <a href="{{ route('register') }}" class="btn btn-outline-secondary px-4 py-2 bg-white" style="border-color: var(--bb-border);">
                                <i class="bi bi-person-plus me-1"></i> Buat Akun Baru
                            </a>
                        </div>
                    </div>
                @endif
            </div>

            <!-- Modul Belajar Lainnya -->
            @if(isset($otherProducts) && $otherProducts->count() > 0)
                <div class="mt-5">
                    <h5 class="fw-bold mb-3" style="color: var(--bb-text-primary);">Modul Belajar Lainnya</h5>
                    <div class="row g-3">
                        @foreach($otherProducts as $oth)
                            <div class="col-md-4">
                                <div class="bimba-card p-3 h-100 d-flex flex-column justify-content-between">
                                    <div>
                                        <span class="badge-bimba-orange mb-2">{{ strtoupper($oth->category) }}</span>
                                        <h6 class="fw-bold mb-1" style="color: var(--bb-text-primary); font-size: 0.95rem;">{{ $oth->name }}</h6>
                                        <div class="fw-bold small mb-2" style="color: var(--bb-orange);">{{ $oth->price_label }}</div>
                                    </div>
                                    <a href="{{ route('public.products.show', $oth->slug) }}" class="btn btn-sm btn-bimba-outline-blue w-100 mt-2">
                                        Lihat Modul
                                    </a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
