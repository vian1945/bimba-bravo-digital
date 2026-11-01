@extends('layouts.public')

@section('title', $program->name . ' - BIMBA BRAVO Digital')

@section('content')
<!-- Header Banner (Figma Match) -->
<div class="py-5 border-bottom" style="background: linear-gradient(180deg, var(--bb-bg-main) 0%, var(--bb-light-blue) 100%);">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb small mb-2">
                <li class="breadcrumb-item"><a href="{{ route('home') }}" style="color: var(--bb-blue);">Beranda</a></li>
                <li class="breadcrumb-item"><a href="{{ route('public.programs') }}" style="color: var(--bb-blue);">Program</a></li>
                <li class="breadcrumb-item active text-muted" aria-current="page">{{ $program->name }}</li>
            </ol>
        </nav>
        <span class="{{ $program->category === 'calistung' ? 'badge-bimba-orange' : 'badge-bimba-blue' }} mb-2 d-inline-block">
            {{ strtoupper($program->category) }}
        </span>
        <h1 class="fw-extrabold mb-2" style="color: var(--bb-text-primary);">{{ $program->name }}</h1>
        <p class="text-secondary max-w-lg mb-0"><i class="bi bi-tag-fill me-1" style="color: var(--bb-blue);"></i> Sasaran Peserta: <strong>{{ $program->level_name }}</strong></p>
    </div>
</div>

<div class="container py-5">
    <div class="row g-5">
        <div class="col-lg-8">
            <div class="bimba-card p-4 p-md-5 mb-4">
                <h4 class="fw-bold mb-3" style="color: var(--bb-text-primary);">Deskripsi Lengkap & Silabus Program</h4>
                <div class="lh-lg mb-4" style="color: var(--bb-text-secondary); white-space: pre-line;">
                    {{ $program->full_description }}
                </div>

                <hr class="my-4" style="border-color: var(--bb-border);">

                <h5 class="fw-bold mb-3" style="color: var(--bb-text-primary);"><i class="bi bi-star-fill me-2" style="color: var(--bb-yellow);"></i> Fasilitas & Layanan Siswa</h5>
                <ul class="list-group list-group-flush mb-4">
                    @foreach($program->facilities_list as $f)
                        <li class="list-group-item px-0 d-flex align-items-center gap-2 border-0" style="color: var(--bb-text-secondary);">
                            <i class="bi bi-check-circle-fill text-success fs-5"></i>
                            <span>{{ $f }}</span>
                        </li>
                    @endforeach
                </ul>

                <hr class="my-4" style="border-color: var(--bb-border);">

                <h5 class="fw-bold mb-3" style="color: var(--bb-text-primary);"><i class="bi bi-calendar-week-fill me-2" style="color: var(--bb-blue);"></i> Jadwal Bimbingan Tersedia</h5>
                @if($schedules->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover align-middle small border rounded-3 overflow-hidden">
                            <thead style="background-color: var(--bb-extra-light);">
                                <tr>
                                    <th>Hari</th>
                                    <th>Waktu Belajar</th>
                                    <th>Materi / Fokus</th>
                                    <th>Tutor Pembimbing</th>
                                    <th>Mode</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($schedules as $sched)
                                    <tr>
                                        <td class="fw-bold" style="color: var(--bb-blue);">{{ $sched->day_of_week }}</td>
                                        <td>{{ $sched->time_range }}</td>
                                        <td>{{ $sched->subject }}</td>
                                        <td>{{ $sched->tutor->user->name ?? '-' }}</td>
                                        <td><span class="badge-bimba-blue">{{ strtoupper($sched->learning_mode) }}</span></td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p class="text-muted small">Jadwal bimbingan untuk kelompok baru akan disesuaikan saat pendaftaran.</p>
                @endif
            </div>
        </div>

        <div class="col-lg-4">
            <!-- Sticky Enrollment Card -->
            <div class="bimba-card p-4 sticky-top" style="top: 100px;">
                <h5 class="fw-bold mb-3" style="color: var(--bb-text-primary);">Rincian Biaya Program</h5>
                <div class="p-3 rounded-4 mb-4" style="background-color: var(--bb-extra-light); border: 1.5px solid var(--bb-border);">
                    <div class="d-flex justify-content-between mb-2 small text-secondary">
                        <span>Biaya Pendaftaran:</span>
                        <strong style="color: var(--bb-text-primary);">{{ $program->registration_fee > 0 ? 'Rp ' . number_format($program->registration_fee, 0, ',', '.') : 'Gratis' }}</strong>
                    </div>
                    <div class="d-flex justify-content-between mb-2 small text-secondary">
                        <span>SPP Bulanan:</span>
                        <strong class="fs-5" style="color: var(--bb-blue);">Rp {{ number_format($program->monthly_fee, 0, ',', '.') }}</strong>
                    </div>
                    <div class="d-flex justify-content-between small text-secondary">
                        <span>Frekuensi:</span>
                        <span>{{ $program->sessions_per_week }}x / Minggu ({{ $program->session_duration_minutes }} menit)</span>
                    </div>
                </div>

                <div class="p-3 rounded-3 mb-4 small" style="background-color: var(--bb-light-blue); border: 1px solid rgba(0, 150, 199, 0.3); color: var(--bb-text-primary);">
                    <i class="bi bi-info-circle-fill me-1" style="color: var(--bb-blue);"></i> Biaya di atas sudah termasuk seluruh modul cetak, evaluasi berkala, dan akses E-Rapor digital.
                </div>

                <div class="d-grid gap-2">
                    <a href="{{ route('public.registration', ['program' => $program->id]) }}" class="btn btn-bimba-primary py-2 fw-bold">
                        <i class="bi bi-pencil-square"></i> Daftar Program Ini
                    </a>
                    <a href="https://wa.me/6281234567890?text=Halo%20BIMBA%20BRAVO,%20saya%20tertarik%20dengan%20{{ urlencode($program->name) }}" target="_blank" class="btn btn-bimba-outline-blue py-2">
                        <i class="bi bi-whatsapp"></i> Tanya via WhatsApp
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
