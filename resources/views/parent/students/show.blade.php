@extends('layouts.parent')

@section('title', 'Rincian Siswa: ' . $student->full_name)

@section('content')
<div class="mb-4">
    <a href="{{ route('parent.students.index') }}" class="text-decoration-none text-muted small">
        <i class="bi bi-arrow-left me-1"></i> Kembali ke Daftar Anak
    </a>
    <h3 class="fw-bold mt-2 mb-1">Rincian Profil Siswa</h3>
    <p class="text-muted mb-0">Informasi biodata lengkap dan data akademik bimbingan ananda.</p>
</div>

<div class="row g-4">
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm rounded-4 text-center p-4">
            <div class="avatar-circle bg-primary text-white mx-auto mb-3" style="width: 80px; height: 80px; font-size: 2.2rem; font-weight: 800;">
                {{ substr($student->full_name, 0, 1) }}
            </div>
            <h5 class="fw-bold text-dark mb-1">{{ $student->full_name }}</h5>
            <p class="text-muted small mb-2">{{ $student->nickname ? 'Nama Panggilan: ' . $student->nickname : '' }}</p>
            <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-3 py-1 rounded-pill mb-3">
                {{ $student->program->name ?? '-' }}
            </span>

            <div class="d-grid gap-2">
                @if(session('selected_student_id') != $student->id)
                    <a href="{{ route('parent.students.switch', $student->id) }}" class="btn btn-primary rounded-pill btn-sm">
                        <i class="bi bi-arrow-repeat me-1"></i> Set Sebagai Anak Aktif
                    </a>
                @else
                    <span class="badge bg-success-subtle text-success py-2 rounded-pill">
                        <i class="bi bi-check-circle-fill me-1"></i> Sedang Dipantau di Dashboard
                    </span>
                @endif
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-header bg-white border-0 pt-4 px-4 pb-0">
                <h5 class="fw-bold text-dark mb-0"><i class="bi bi-info-circle text-primary me-2"></i>Informasi Biodata & Akademik</h5>
            </div>
            <div class="card-body p-4">
                <div class="row g-3">
                    <div class="col-sm-6">
                        <small class="text-muted d-block">Nomor Induk Siswa Bimba (NISB)</small>
                        <strong class="text-dark">{{ $student->registration_number }}</strong>
                    </div>
                    <div class="col-sm-6">
                        <small class="text-muted d-block">Status Keaktifan</small>
                        <span class="badge {{ $student->status === 'active' ? 'bg-success-subtle text-success' : 'bg-warning-subtle text-warning' }}">
                            {{ $student->status === 'active' ? 'Siswa Aktif' : ucfirst($student->status) }}
                        </span>
                    </div>

                    <div class="col-sm-6">
                        <small class="text-muted d-block">Tempat, Tanggal Lahir</small>
                        <span class="text-dark">{{ $student->birth_place ?? 'Jakarta' }}, {{ $student->birth_date ? \Carbon\Carbon::parse($student->birth_date)->format('d F Y') : '-' }}</span>
                    </div>
                    <div class="col-sm-6">
                        <small class="text-muted d-block">Jenis Kelamin</small>
                        <span class="text-dark">{{ $student->gender === 'L' ? 'Laki-laki' : 'Perempuan' }}</span>
                    </div>

                    <div class="col-sm-6">
                        <small class="text-muted d-block">Kelas / Rombel Belajar</small>
                        <strong class="text-dark">{{ $student->bimbaClass->name ?? 'Reguler' }}</strong>
                    </div>
                    <div class="col-sm-6">
                        <small class="text-muted d-block">Tutor Pembimbing Utama</small>
                        <strong class="text-dark">{{ $student->bimbaClass->tutor->user->name ?? 'Tutor BIMBA BRAVO' }}</strong>
                    </div>

                    <div class="col-sm-6">
                        <small class="text-muted d-block">Mode Bimbingan</small>
                        <span class="badge bg-light text-dark border">{{ ucfirst($student->learning_mode ?? 'offline') }}</span>
                    </div>
                    <div class="col-sm-6">
                        <small class="text-muted d-block">Tanggal Mulai Bergabung</small>
                        <span class="text-dark">{{ $student->join_date ? \Carbon\Carbon::parse($student->join_date)->format('d F Y') : '-' }}</span>
                    </div>

                    <div class="col-12">
                        <small class="text-muted d-block">Alamat Tempat Tinggal</small>
                        <span class="text-dark">{{ $student->address ?? '-' }}</span>
                    </div>

                    @if($student->notes)
                    <div class="col-12">
                        <small class="text-muted d-block">Catatan Khusus Kesehatan / Kebutuhan Anak</small>
                        <span class="text-dark">{{ $student->notes }}</span>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
