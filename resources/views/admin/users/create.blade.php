@extends('layouts.admin')

@section('title', 'Tambah Akun Pengguna Baru')

@section('content')
<div class="mb-4">
    <a href="{{ route('admin.users.index') }}" class="text-decoration-none text-muted small">
        <i class="bi bi-arrow-left me-1"></i> Kembali ke Daftar Pengguna
    </a>
    <h3 class="fw-bold mt-2 mb-1">Tambah Akun Pengguna Baru</h3>
    <p class="text-muted mb-0">Buat akun login baru dengan hak akses yang terstruktur.</p>
</div>

<div class="row">
    <div class="col-lg-7">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body p-4">
                <form action="{{ route('admin.users.store') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label for="name" class="form-label fw-semibold">Nama Lengkap Pengguna <span class="text-danger">*</span></label>
                        <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror" 
                               placeholder="Contoh: Bu Anita Rahmawati, S.Pd." value="{{ old('name') }}" required>
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label for="email" class="form-label fw-semibold">Alamat Email (Login) <span class="text-danger">*</span></label>
                            <input type="email" name="email" id="email" class="form-control @error('email') is-invalid @enderror" 
                                   placeholder="nama@email.com" value="{{ old('email') }}" required>
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="phone" class="form-label fw-semibold">Nomor WhatsApp / HP</label>
                            <input type="text" name="phone" id="phone" class="form-control @error('phone') is-invalid @enderror" 
                                   placeholder="08123456789" value="{{ old('phone') }}">
                            @error('phone')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label for="role" class="form-label fw-semibold">Hak Akses / Peran <span class="text-danger">*</span></label>
                            <select name="role" id="role" class="form-select @error('role') is-invalid @enderror" required>
                                <option value="">-- Pilih Peran --</option>
                                <option value="admin" {{ old('role') === 'admin' ? 'selected' : '' }}>Administrator (Kelola Penuh)</option>
                                <option value="tutor" {{ old('role') === 'tutor' ? 'selected' : '' }}>Tutor (Akses Kelas & Siswa Terbatas)</option>
                                <option value="parent" {{ old('role') === 'parent' ? 'selected' : '' }}>Orang Tua (Portal Anak)</option>
                            </select>
                            @error('role')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="password" class="form-label fw-semibold">Kata Sandi Awal <span class="text-danger">*</span></label>
                            <input type="password" name="password" id="password" class="form-control @error('password') is-invalid @enderror" 
                                   placeholder="Minimal 6 karakter" required minlength="6">
                            @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="form-check form-switch mb-4">
                        <input class="form-check-input" type="checkbox" name="is_active" id="is_active" value="1" {{ old('is_active', '1') ? 'checked' : '' }}>
                        <label class="form-check-label fw-semibold" for="is_active">
                            Status Akun Aktif (Dapat langsung login)
                        </label>
                    </div>

                    <div class="d-flex justify-content-end gap-2 pt-3 border-top">
                        <a href="{{ route('admin.users.index') }}" class="btn btn-light rounded-pill px-4">Batal</a>
                        <button type="submit" class="btn btn-primary rounded-pill px-4">
                            <i class="bi bi-person-check me-1"></i> Buat Akun Pengguna
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="card border-0 shadow-sm rounded-4 p-4 bg-light">
            <h6 class="fw-bold text-dark mb-3"><i class="bi bi-shield-lock text-primary me-2"></i>Panduan Hak Akses</h6>
            <ul class="list-unstyled small text-muted mb-0">
                <li class="mb-2"><strong class="text-dark">Administrator:</strong> Mengendalikan seluruh operasional, keuangan, dan konten website.</li>
                <li class="mb-2"><strong class="text-dark">Tutor:</strong> Dibatasi hanya pada siswa dan kelas binaannya, pengisian absensi, materi, dan evaluasi.</li>
                <li><strong class="text-dark">Orang Tua:</strong> Hanya dapat memantau data perkembangan belajar dan tagihan anak kandungnya sendiri.</li>
            </ul>
        </div>
    </div>
</div>
@endsection
