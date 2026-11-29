@extends('layouts.public')

@section('title', 'Tentang BIMBA BRAVO Digital - Profil, Visi, Misi & Metode')

@section('content')
<!-- Header Banner (Figma Match) -->
<div class="py-5 border-bottom" style="background: linear-gradient(180deg, var(--bb-bg-main) 0%, var(--bb-light-blue) 100%);">
    <div class="container text-center">
        <span class="badge-bimba-orange mb-2 d-inline-block">PROFIL LEMBAGA</span>
        <h1 class="fw-extrabold mb-2" style="color: var(--bb-text-primary);">Tentang BIMBA BRAVO Digital</h1>
        <p class="text-secondary max-w-lg mx-auto mb-0" style="max-width: 650px;">
            Mengenal lebih dekat visi, misi, nilai filosofi, dan komitmen kami dalam membimbing generasi cerdas, berkarakter, dan percaya diri.
        </p>
    </div>
</div>

<div class="container py-5">
    <div class="row align-items-center g-5 mb-5">
        <div class="col-lg-6">
            <span class="badge-bimba-blue mb-2 d-inline-block">FILOSOFI PENDIDIKAN</span>
            <h2 class="fw-extrabold mb-3" style="color: var(--bb-text-primary);">Menciptakan Pengalaman Belajar yang Melekat Sepanjang Hayat</h2>
            <p class="lh-lg mb-3" style="color: var(--bb-text-secondary);">
                {{ $institution['history'] ?: $institution['about_short'] }}
            </p>
            <p class="lh-lg mb-4" style="color: var(--bb-text-secondary);">
                Program SD mengikuti materi sekolah per semester: Bahasa Inggris, Matematika, Bahasa Indonesia, dan IPAS. Kelas 1 dan 2 tidak mendapatkan IPAS.
            </p>
            <div class="row g-3">
                <div class="col-6">
                    <div class="p-3 rounded-4 border" style="background-color: var(--bb-extra-light); border-color: var(--bb-border) !important;">
                        <div class="fw-extrabold fs-4 mb-0" style="color: var(--bb-blue);">3x</div>
                        <small class="text-muted">Pertemuan per Minggu</small>
                    </div>
                </div>
                <div class="col-6">
                    <div class="p-3 rounded-4 border" style="background-color: var(--bb-extra-light); border-color: var(--bb-border) !important;">
                        <div class="fw-extrabold fs-4 mb-0" style="color: var(--bb-orange);">60</div>
                        <small class="text-muted">Menit per Sesi</small>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-6">
            <img src="https://images.unsplash.com/photo-1577896851231-70ef18881754?auto=format&fit=crop&w=700&q=80" alt="Ilustrasi ruang belajar" class="img-fluid rounded-4 shadow-md border border-4 border-white">
        </div>
    </div>

    <!-- Visi & Misi Cards -->
    <div class="row g-4 mb-5">
        <div class="col-md-6">
            <div class="bimba-card p-4 p-md-5 h-100" style="border-left: 4px solid var(--bb-blue) !important;">
                <div class="d-flex align-items-center gap-3 mb-3">
                    <div class="stat-icon blue">
                        <i class="bi bi-eye-fill"></i>
                    </div>
                    <h3 class="fw-bold mb-0" style="color: var(--bb-text-primary);">Visi Kami</h3>
                </div>
                <p class="lh-lg mb-0" style="color: var(--bb-text-secondary);">
                    {{ $institution['vision'] ?: 'Visi lembaga belum dipublikasikan.' }}
                </p>
            </div>
        </div>
        <div class="col-md-6">
            <div class="bimba-card p-4 p-md-5 h-100" style="border-left: 4px solid var(--bb-orange) !important;">
                <div class="d-flex align-items-center gap-3 mb-3">
                    <div class="stat-icon orange">
                        <i class="bi bi-bullseye"></i>
                    </div>
                    <h3 class="fw-bold mb-0" style="color: var(--bb-text-primary);">Misi Kami</h3>
                </div>
                <ul class="lh-lg mb-0 ps-3" style="color: var(--bb-text-secondary);">
                    @foreach(preg_split('/\r\n|\r|\n/', $institution['mission'] ?: 'Misi lembaga belum dipublikasikan.', -1, PREG_SPLIT_NO_EMPTY) as $mission)
                        <li>{{ $mission }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>

    <!-- Tim Tutor Berpengalaman -->
    <div class="text-center mb-4">
        <span class="badge-bimba-blue mb-2 d-inline-block">TENAGA PENDIDIK</span>
        <h2 class="fw-extrabold" style="color: var(--bb-text-primary);">Tutor Profesional Kami</h2>
        <p class="text-secondary">Pendidik yang sabar, hangat, dan berdedikasi mendampingi setiap langkah buah hati Anda</p>
    </div>

    <div class="row g-4 justify-content-center">
        @foreach($tutors as $tutor)
            <div class="col-md-6 col-lg-4">
                <div class="bimba-card text-center p-4 h-100">
                    <img src="{{ $tutor->photo_url ?: 'https://images.unsplash.com/photo-1544717305-2782549b5136?auto=format&fit=crop&w=300&q=80' }}" alt="{{ $tutor->user->name }}" class="rounded-circle shadow-sm mb-3 border border-3 border-white mx-auto" style="width: 110px; height: 110px; object-fit: cover;">
                    <h5 class="fw-bold mb-1" style="color: var(--bb-text-primary);">{{ $tutor->user->name }}</h5>
                    <div class="badge-bimba-blue mb-2 small d-inline-block">{{ $tutor->specializations }}</div>
                    <p class="small text-muted mb-3">{{ $tutor->education }}</p>
                    <p class="small mb-0" style="color: var(--bb-text-secondary);"><em>"{{ Str::limit($tutor->bio, 130) }}"</em></p>
                </div>
            </div>
        @endforeach
        @include('public.partials.tutor-names')
    </div>
</div>
@endsection
