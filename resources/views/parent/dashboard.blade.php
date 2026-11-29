@extends('layouts.parent')

@section('title', 'Dashboard Orang Tua & Siswa')

@section('content')
@foreach($allChildren as $registeredChild)
    @include('partials.registration-whatsapp', ['student' => $registeredChild])
@endforeach
<!-- Welcome Banner (Figma Match: Deep Blue with Warm Highlights) -->
<div class="student-hero-banner position-relative overflow-hidden">
    <div class="row align-items-center position-relative z-1">
        <div class="col-lg-8">
            <span class="badge-bimba-yellow mb-2 d-inline-block">Portal Keluarga BIMBA BRAVO</span>
            <h3 class="fw-extrabold text-white mb-2">Selamat Datang, Ayah/Bunda {{ auth()->user()->name }}! 👋</h3>
            @if($activeStudent)
                <p class="mb-0 text-white-50 fs-6">
                    Sedang memantau perkembangan belajar ananda: <strong class="text-white" style="text-decoration: underline decoration-warning;">{{ $activeStudent->full_name }}</strong> 
                    ({{ $activeStudent->program->name ?? 'Program BIMBA' }}).
                </p>
            @else
                <p class="mb-0 text-white-50">Belum ada data siswa aktif yang terhubung dengan akun Anda.</p>
            @endif
        </div>
        <div class="col-lg-4 text-lg-end mt-3 mt-lg-0">
            @if($allChildren->count() > 1)
                <div class="dropdown d-inline-block">
                    <button class="btn btn-light rounded-pill px-4 py-2 dropdown-toggle shadow-sm fw-bold" type="button" data-bs-toggle="dropdown" style="color: var(--bb-dark-blue);">
                        <i class="bi bi-people me-1" style="color: var(--bb-orange);"></i> Ganti Profil Anak ({{ $allChildren->count() }})
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end shadow-md border-0 rounded-4 mt-2">
                        @foreach($allChildren as $child)
                            <li>
                                <a class="dropdown-item py-2 {{ $activeStudent && $activeStudent->id == $child->id ? 'active fw-bold' : '' }}" 
                                   href="{{ route('parent.students.switch', $child->id) }}">
                                    {{ $child->full_name }}
                                    <small class="d-block text-muted">{{ $child->program->name ?? '-' }}</small>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </div>
    </div>
</div>

@if($activeStudent && $activeStudent->status === 'pending')
<div class="p-3 mb-4 rounded-4 d-flex align-items-center gap-3 shadow-sm border-0" style="background-color: var(--bb-light-orange); color: #8A4B00;">
    <div class="rounded-circle d-flex align-items-center justify-content-center bg-white" style="width: 44px; height: 44px; color: var(--bb-orange); flex-shrink: 0;">
        <i class="bi bi-hourglass-split fs-4"></i>
    </div>
    <div>
        <h6 class="fw-bold mb-1">Status Pendaftaran: Menunggu Verifikasi Admin</h6>
        <p class="mb-0 small">
            Formulir pendaftaran ananda <strong>{{ $activeStudent->full_name }}</strong> (No. Registrasi: <code>{{ $activeStudent->registration_number }}</code>) telah masuk ke sistem. Tim admin BIMBA BRAVO sedang memverifikasi data dan alokasi rombel kelas.
        </p>
    </div>
</div>
@endif

@if($unpaidInvoices->isNotEmpty())
<!-- Tagihan Menunggu Pembayaran (Figma Highlight Alert) -->
<div class="p-4 mb-4 rounded-4 d-flex flex-wrap align-items-center justify-content-between gap-3 shadow-sm" style="background-color: var(--bb-light-orange); border: 1.5px solid rgba(255, 138, 0, 0.35);">
    <div class="d-flex align-items-center gap-3">
        <div class="rounded-circle d-flex align-items-center justify-content-center" style="width: 50px; height: 50px; background-color: #FFFFFF; color: var(--bb-orange); font-size: 1.4rem;">
            <i class="bi bi-wallet2"></i>
        </div>
        <div>
            <h6 class="fw-bold mb-1" style="color: var(--bb-text-primary);">Terdapat {{ $unpaidInvoices->count() }} Tagihan Menunggu Pembayaran</h6>
            <p class="mb-0 small" style="color: var(--bb-text-secondary);">Selesaikan iuran SPP atau modul belajar ananda secara praktis melalui QRIS Dinamis.</p>
        </div>
    </div>
    <div>
        <a href="{{ route('parent.invoices') }}" class="btn btn-bimba-primary shadow-sm">
            <i class="bi bi-qr-code-scan"></i> Bayar Sekarang via QRIS
        </a>
    </div>
</div>
@endif

@if($activeStudent)
<!-- Stat Cards -->
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="bimba-card p-3">
            <div class="d-flex align-items-center gap-3">
                <div class="stat-icon blue">
                    <i class="bi bi-calendar2-check-fill"></i>
                </div>
                <div>
                    <span class="text-muted small">Tingkat Kehadiran</span>
                    <h3 class="fw-extrabold mb-0" style="color: var(--bb-blue);">{{ $stats['attendance_rate'] }}%</h3>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="bimba-card p-3">
            <div class="d-flex align-items-center gap-3">
                <div class="stat-icon orange">
                    <i class="bi bi-star-fill"></i>
                </div>
                <div>
                    <span class="text-muted small">Rata-rata Nilai</span>
                    <h3 class="fw-extrabold mb-0" style="color: var(--bb-orange);">{{ $stats['avg_score'] > 0 ? $stats['avg_score'] : '-' }}</h3>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="bimba-card p-3">
            <div class="d-flex align-items-center gap-3">
                <div class="stat-icon yellow">
                    <i class="bi bi-award-fill"></i>
                </div>
                <div>
                    <span class="text-muted small">Milestone Tercapai</span>
                    <h3 class="fw-extrabold mb-0" style="color: #b45309;">{{ $stats['completed_milestones'] }} / {{ $stats['total_milestones'] }}</h3>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="bimba-card p-3">
            <div class="d-flex align-items-center gap-3">
                <div class="stat-icon blue">
                    <i class="bi bi-book-half"></i>
                </div>
                <div>
                    <span class="text-muted small">Program Belajar</span>
                    <h6 class="fw-bold mb-0 text-truncate" style="max-width: 140px; color: var(--bb-dark-blue);">{{ $activeStudent->program->name ?? '-' }}</h6>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <!-- Jadwal Bimbingan Hari Ini -->
    <div class="col-lg-6">
        <div class="bimba-card h-100 p-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="fw-bold mb-0" style="color: var(--bb-text-primary);"><i class="bi bi-clock-history me-2" style="color: var(--bb-blue);"></i> Jadwal Belajar Hari Ini</h5>
                <a href="{{ route('parent.schedules.index') }}" class="btn btn-sm btn-bimba-soft-blue">Lihat Semua</a>
            </div>
            
            @forelse($todaySchedules as $sched)
                <div class="p-3 mb-3 rounded-4 d-flex justify-content-between align-items-center" style="background-color: var(--bb-extra-light); border: 1px solid var(--bb-border);">
                    <div>
                        <span class="badge-bimba-blue small mb-1 d-inline-block">
                            {{ substr($sched->start_time, 0, 5) }} - {{ substr($sched->end_time, 0, 5) }} WIB
                        </span>
                        <h6 class="fw-bold mb-1" style="color: var(--bb-text-primary);">{{ $sched->program->name ?? '-' }}</h6>
                        <small class="text-muted">
                            Tutor: <strong>{{ $sched->tutor->user->name ?? 'Tutor Pembimbing' }}</strong>
                        </small>
                    </div>
                    <span class="{{ $sched->learning_mode === 'offline' ? 'badge-bimba-blue' : 'badge-bimba-orange' }}">
                        {{ $sched->learning_mode === 'offline' ? 'Tatap Muka' : 'Online' }}
                    </span>
                </div>
            @empty
                <div class="text-center py-4">
                    <i class="bi bi-calendar-event text-muted fs-2 d-block mb-2"></i>
                    <p class="text-muted small mb-0">Tidak ada jadwal bimbingan belajar untuk hari ini.</p>
                </div>
            @endforelse
        </div>
    </div>

    <!-- Catatan Nilai Terbaru -->
    <div class="col-lg-6">
        <div class="bimba-card h-100 p-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="fw-bold mb-0" style="color: var(--bb-text-primary);"><i class="bi bi-mortarboard me-2" style="color: var(--bb-orange);"></i> Hasil Nilai Terakhir</h5>
                <a href="{{ route('parent.grades.index') }}" class="btn btn-sm btn-bimba-soft-orange">Semua Nilai</a>
            </div>
            
            <div class="list-group list-group-flush">
                @forelse($recentGrades as $grade)
                    <div class="list-group-item px-0 py-3 d-flex justify-content-between align-items-center border-0 border-bottom">
                        <div>
                            <div class="fw-semibold" style="color: var(--bb-text-primary);">{{ $grade->subject }}</div>
                            <small class="text-muted">{{ $grade->assessment_name }} &bull; {{ \Carbon\Carbon::parse($grade->assessment_date)->format('d M Y') }}</small>
                        </div>
                        <div class="text-end">
                            <span class="badge {{ $grade->score >= 80 ? 'badge-bimba-orange' : 'badge-bimba-blue' }} fs-6">{{ $grade->score }}</span>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-4 text-muted small">
                        Belum ada evaluasi nilai yang tersimpan.
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@else
<div class="bimba-card p-5 text-center my-4 border-0 shadow-sm" style="background: linear-gradient(180deg, #FFFFFF 0%, var(--bb-extra-light) 100%);">
    <div class="d-inline-flex align-items-center justify-content-center rounded-circle mb-3 shadow-sm" style="width: 76px; height: 76px; background-color: var(--bb-light-orange); color: var(--bb-orange);">
        <i class="bi bi-mortarboard-fill fs-1"></i>
    </div>
    <h3 class="fw-bold mb-2" style="color: var(--bb-text-primary);">Daftarkan Putra-Putri Anda Sekarang</h3>
    <p class="text-secondary mx-auto mb-4" style="max-width: 580px; font-size: 1rem; line-height: 1.6;">
        Selamat datang di Portal Keluarga BIMBA BRAVO! Akun Anda telah siap. Silakan klik tombol di bawah ini untuk mengisi formulir pendaftaran calon siswa (program Calistung atau SD). Data kontak Anda akan otomatis terhubung.
    </p>
    <div class="d-flex flex-wrap justify-content-center gap-3">
        <a href="{{ route('public.registration') }}" class="btn btn-bimba-primary btn-lg px-4 shadow-sm">
            <i class="bi bi-pencil-square me-2"></i> Formulir Pendaftaran Siswa Baru
        </a>
        <a href="{{ route('public.programs') }}" class="btn btn-bimba-outline-blue btn-lg px-4">
            <i class="bi bi-journal-bookmark me-2"></i> Lihat Program & Biaya
        </a>
        <a href="https://wa.me/6281234567890?text=Halo%20Admin%20BIMBA%20BRAVO,%20saya%20sudah%20membuat%20akun%20dan%20ingin%20konsultasi%20pendaftaran" target="_blank" class="btn btn-outline-success btn-lg px-4">
            <i class="bi bi-whatsapp me-2"></i> Tanya Admin via WA
        </a>
    </div>
</div>
@endif
@endsection
