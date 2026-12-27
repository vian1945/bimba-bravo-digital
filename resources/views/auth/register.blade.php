@extends('layouts.public')

@section('title', 'Daftar Akun Baru - BIMBA BRAVO Digital')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-6 col-md-8">
            <div class="bimba-card border-0 shadow-lg overflow-hidden">
                <div class="p-4 text-center text-white" style="background: linear-gradient(135deg, var(--bb-dark-blue) 0%, #005F87 100%);">
                    <div class="d-inline-flex align-items-center justify-content-center bg-white rounded-circle mb-3 shadow" style="width: 60px; height: 60px; color: var(--bb-orange);">
                        <i class="bi bi-person-plus-fill fs-2"></i>
                    </div>
                    <h4 class="fw-bold mb-1">Daftar Akun BIMBA BRAVO</h4>
                    <p class="small text-white-50 mb-0">Buat akun untuk mendaftar bimbingan belajar, membeli modul, dan memantau perkembangan belajar anak</p>
                </div>

                <div class="card-body p-4 p-md-5">
                    @if(session('error'))
                        <div class="alert alert-danger small rounded-4 mb-4 border-0" style="background-color: #fee2e2; color: #991b1b;">
                            <i class="bi bi-exclamation-triangle-fill me-1"></i> {{ session('error') }}
                        </div>
                    @endif

                    @if(session('info'))
                        <div class="alert alert-info small rounded-4 mb-4 border-0" style="background-color: var(--bb-light-blue); color: var(--bb-dark-blue);">
                            <i class="bi bi-info-circle-fill me-1"></i> {{ session('info') }}
                        </div>
                    @endif

                    @include('partials.google-login')
                    <form action="{{ route('register.attempt') }}" method="POST">
                        @csrf

                        <!-- Nama Lengkap -->
                        <div class="mb-3">
                            <label for="name" class="form-label fw-semibold" style="color: var(--bb-text-primary);">Nama Lengkap <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text bg-white" style="border-color: var(--bb-border);"><i class="bi bi-person text-muted"></i></span>
                                <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name') }}" required placeholder="Contoh: Hendra Wijaya">
                            </div>
                            @error('name')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Email / Gmail -->
                        <div class="mb-3">
                            <label for="email" class="form-label fw-semibold" style="color: var(--bb-text-primary);">Alamat Email (Gmail / Email Aktif) <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text bg-white" style="border-color: var(--bb-border);"><i class="bi bi-envelope text-muted"></i></span>
                                <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email') }}" required placeholder="nama@gmail.com">
                            </div>
                            <small class="text-muted" style="font-size: 0.78rem;">Email ini akan digunakan untuk login ke akun BIMBA BRAVO Anda.</small>
                            @error('email')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- WhatsApp / Telepon -->
                        <div class="mb-3">
                            <label for="phone" class="form-label fw-semibold" style="color: var(--bb-text-primary);">Nomor WhatsApp Aktif <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text bg-white" style="border-color: var(--bb-border);"><i class="bi bi-whatsapp text-success"></i></span>
                                @if(config('whatsapp.required'))
                                    <input type="text" class="form-control" id="phone" name="phone" value="{{ session('wa_verified.phone') }}" readonly required>
                                @else
                                    <input type="tel" class="form-control" id="phone" name="phone" value="{{ old('phone') }}" placeholder="081234567890" required>
                                @endif
                            </div>
                            @if(config('whatsapp.required'))
                                <small class="text-success">Nomor WhatsApp sudah terverifikasi.</small>
                            @endif
                            @error('phone')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Password -->
                        <div class="row g-2 mb-4">
                            <div class="col-md-6">
                                <label for="password" class="form-label fw-semibold" style="color: var(--bb-text-primary);">Kata Sandi <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text bg-white" style="border-color: var(--bb-border);"><i class="bi bi-lock text-muted"></i></span>
                                    <input type="password" class="form-control @error('password') is-invalid @enderror" id="password" name="password" required placeholder="Minimal 6 karakter">
                                </div>
                                @error('password')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="password_confirmation" class="form-label fw-semibold" style="color: var(--bb-text-primary);">Ulangi Kata Sandi <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text bg-white" style="border-color: var(--bb-border);"><i class="bi bi-lock-fill text-muted"></i></span>
                                    <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" required placeholder="Ketik ulang sandi">
                                </div>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-bimba-primary w-100 py-2 fs-6 shadow-sm mb-3">
                            <i class="bi bi-check-circle-fill me-1"></i> Buat Akun Sekarang
                        </button>
                    </form>

                    <div class="text-center mt-4 pt-3 border-top">
                        <p class="small text-secondary mb-1">Sudah memiliki akun terdaftar?</p>
                        <a href="{{ route('login') }}" class="fw-bold text-decoration-none" style="color: var(--bb-blue);">
                            <i class="bi bi-box-arrow-in-right me-1"></i> Masuk ke Akun Anda
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
