@extends('layouts.public')

@section('title', 'Program Bimbingan Belajar - BIMBA BRAVO Digital')

@section('content')
<!-- Header Banner (Figma Match: Clean & Informative) -->
<div class="py-5 border-bottom" style="background: linear-gradient(180deg, var(--bb-bg-main) 0%, var(--bb-light-blue) 100%);">
    <div class="container text-center">
        <span class="badge-bimba-orange mb-2 d-inline-block">KURIKULUM TERPADU</span>
        <h1 class="fw-extrabold mb-2" style="color: var(--bb-text-primary);">Program Bimbingan Belajar</h1>
        <p class="text-secondary max-w-lg mx-auto mb-0" style="max-width: 650px;">
            Pilihan program bimbingan SD (kelas 1 - 6) dan Calistung dengan metode ramah anak serta biaya transparan yang terhubung langsung dengan sistem akademik lembaga.
        </p>

        <!-- Category Filter Pills -->
        <div class="d-flex justify-content-center gap-2 mt-4 flex-wrap">
            <a href="{{ route('public.programs') }}" class="btn btn-sm rounded-pill px-4 {{ empty($category) ? 'btn-bimba-primary' : 'btn-outline-secondary' }}" style="{{ empty($category) ? '' : 'background-color: #fff;' }}">
                Semua Program
            </a>
            <a href="{{ route('public.programs', ['category' => 'calistung']) }}" class="btn btn-sm rounded-pill px-4 {{ $category === 'calistung' ? 'btn-bimba-primary' : 'btn-outline-secondary' }}" style="{{ $category === 'calistung' ? '' : 'background-color: #fff;' }}">
                <i class="bi bi-star-fill me-1" style="color: {{ $category === 'calistung' ? '#fff' : 'var(--bb-orange)' }};"></i> Program Calistung (Membaca, Menulis, Berhitung)
            </a>
            <a href="{{ route('public.programs', ['category' => 'sd']) }}" class="btn btn-sm rounded-pill px-4 {{ $category === 'sd' ? 'btn-bimba-secondary' : 'btn-outline-secondary' }}" style="{{ $category === 'sd' ? '' : 'background-color: #fff;' }}">
                <i class="bi bi-mortarboard-fill me-1" style="color: {{ $category === 'sd' ? '#fff' : 'var(--bb-blue)' }};"></i> Program SD Kelas 1-6
            </a>
        </div>
    </div>
</div>

<div class="container py-5">
    <div class="row g-4">
        @forelse($programs as $prog)
            <div class="col-lg-6">
                <div class="bimba-card p-4 p-md-5 h-100 d-flex flex-column">
                    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
                        <span class="{{ $prog->category === 'calistung' ? 'badge-bimba-orange' : 'badge-bimba-blue' }}">
                            {{ $prog->category === 'calistung' ? 'PROGRAM CALISTUNG' : 'PROGRAM SEKOLAH DASAR (SD)' }}
                        </span>
                        <span class="badge rounded-pill px-3 py-2" style="background-color: var(--bb-extra-light); color: var(--bb-text-secondary); border: 1px solid var(--bb-border);">
                            <i class="bi bi-clock-history me-1" style="color: var(--bb-blue);"></i> {{ $prog->sessions_per_week }}x Pertemuan / Minggu
                        </span>
                    </div>

                    <h3 class="fw-bold mb-2" style="color: var(--bb-text-primary);">{{ $prog->name }}</h3>
                    <div class="fw-semibold small mb-3" style="color: var(--bb-blue);">
                        <i class="bi bi-people-fill me-1"></i> Sasaran Peserta: {{ $prog->level_name }}
                    </div>

                    <p class="small lh-base mb-4" style="color: var(--bb-text-secondary); font-size: 0.95rem;">
                        {{ $prog->short_description }}
                    </p>

                    <!-- Fasilitas & Benefit Program -->
                    <div class="mb-4">
                        <h6 class="fw-bold small mb-2" style="color: var(--bb-text-primary);"><i class="bi bi-check2-all text-success me-1"></i> Fasilitas & Benefit Program:</h6>
                        <div class="row g-2">
                            @foreach($prog->facilities_list as $faci)
                                <div class="col-sm-6 small" style="color: var(--bb-text-secondary);">
                                    <i class="bi bi-check-circle-fill text-success me-1" style="font-size: 0.85rem;"></i> {{ $faci }}
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <!-- Kotak Biaya Terhubung Database Admin -->
                    <div class="p-3 rounded-4 mb-4 mt-auto" style="background-color: var(--bb-extra-light); border: 1.5px solid var(--bb-border);">
                        <div class="row align-items-center text-center text-sm-start">
                            <div class="col-sm-6 mb-2 mb-sm-0 border-end">
                                <span class="small text-muted d-block">Biaya Pendaftaran:</span>
                                <span class="fw-bold fs-6" style="color: var(--bb-text-primary);">
                                    {{ $prog->registration_fee > 0 ? 'Rp ' . number_format($prog->registration_fee, 0, ',', '.') : 'Gratis' }}
                                </span>
                            </div>
                            <div class="col-sm-6 ps-sm-4">
                                <span class="small text-muted d-block">Iuran / SPP Bulanan:</span>
                                <span class="fw-extrabold fs-5" style="color: var(--bb-blue);">
                                    Rp {{ number_format($prog->monthly_fee, 0, ',', '.') }}
                                </span>
                            </div>
                        </div>
                    </div>

                    <!-- Tombol Aksi -->
                    <div class="d-flex flex-wrap gap-2">
                        <a href="{{ route('public.registration', ['program' => $prog->id]) }}" class="btn btn-bimba-primary flex-grow-1">
                            <i class="bi bi-pencil-square"></i> Daftar Program Ini
                        </a>
                        <a href="{{ route('public.programs.show', $prog->slug) }}" class="btn btn-bimba-outline-blue px-3">
                            Rincian Kurikulum <i class="bi bi-chevron-right ms-1"></i>
                        </a>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12 text-center py-5">
                <i class="bi bi-search fs-1 text-muted d-block mb-3"></i>
                <h5 class="text-secondary">Tidak ada program yang sesuai dengan kategori ini.</h5>
                <a href="{{ route('public.programs') }}" class="btn btn-bimba-outline-blue btn-sm mt-2">Lihat Semua Program</a>
            </div>
        @endforelse
    </div>
</div>
@endsection
