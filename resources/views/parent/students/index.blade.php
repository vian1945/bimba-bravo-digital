@extends('layouts.parent')

@section('title', 'Profil Anak Saya')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
    <div>
        <h3 class="fw-bold mb-1"><i class="bi bi-people text-primary me-2"></i>Daftar Anak Saya</h3>
        <p class="text-muted mb-0">Informasi data anak yang terdaftar di bimbingan belajar BIMBA BRAVO Digital.</p>
    </div>
    <a href="{{ route('public.registration') }}" class="btn btn-bimba-primary">
        <i class="bi bi-person-plus me-1"></i> {{ $students->isEmpty() ? 'Daftarkan Anak' : 'Daftarkan Anak Lain' }}
    </a>
</div>

<div class="row g-4">
    @forelse($students as $st)
    <div class="col-md-6 col-lg-4">
        <div class="card border-0 shadow-sm rounded-4 h-100 overflow-hidden {{ session('selected_student_id') == $st->id ? 'border border-2 border-primary' : '' }}">
            <div class="card-body p-4 text-center">
                @if(session('selected_student_id') == $st->id)
                    <div class="badge bg-primary text-white mb-3 px-3 py-1 rounded-pill">
                        <i class="bi bi-check2-circle me-1"></i> Sedang Dipilih
                    </div>
                @endif
                <div class="avatar-circle bg-primary text-white mx-auto mb-3" style="width: 72px; height: 72px; font-size: 2rem; font-weight: 800;">
                    {{ substr($st->full_name, 0, 1) }}
                </div>
                <h5 class="fw-bold text-dark mb-1">{{ $st->full_name }}</h5>
                <p class="text-muted small mb-2">{{ $st->nickname ? 'Panggilan: ' . $st->nickname : '' }}</p>
                <div class="badge bg-primary-subtle text-primary border border-primary-subtle mb-3">
                    {{ $st->program->name ?? '-' }}
                </div>

                <div class="border-top pt-3 text-start small text-muted mb-4">
                    <div class="d-flex justify-content-between py-1">
                        <span>Nomor Induk (NISB):</span>
                        <strong class="text-dark">{{ $st->registration_number }}</strong>
                    </div>
                    <div class="d-flex justify-content-between py-1">
                        <span>Rombel Kelas:</span>
                        <strong class="text-dark">{{ $st->bimbaClass->name ?? 'Reguler' }}</strong>
                    </div>
                    <div class="d-flex justify-content-between py-1">
                        <span>Tutor Pembimbing:</span>
                        <strong class="text-dark">{{ $st->bimbaClass->tutor->user->name ?? '-' }}</strong>
                    </div>
                </div>

                <div class="d-grid gap-2">
                    <a href="{{ route('parent.students.show', $st->id) }}" class="btn btn-outline-primary rounded-pill btn-sm">
                        <i class="bi bi-person-badge me-1"></i> Rincian Profil Anak
                    </a>
                    @if(session('selected_student_id') != $st->id)
                        <a href="{{ route('parent.students.switch', $st->id) }}" class="btn btn-primary rounded-pill btn-sm">
                            <i class="bi bi-arrow-repeat me-1"></i> Pilih & Pantau Anak Ini
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </div>
    @empty
    <div class="col-12">
        <div class="card border-0 shadow-sm rounded-4 p-5 text-center">
            <i class="bi bi-person-x text-muted fs-1 mb-2"></i>
            <h5 class="fw-bold text-dark">Belum ada anak yang terhubung</h5>
            <p class="text-muted small mb-0">Silakan hubungi admin BIMBA BRAVO jika anak Anda telah terdaftar.</p>
        </div>
    </div>
    @endforelse
</div>
@endsection
