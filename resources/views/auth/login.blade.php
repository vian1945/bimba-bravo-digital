@extends('layouts.public')

@section('title', 'Masuk - BIMBA BRAVO Digital')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-5 col-md-7">
            <div class="bimba-card border-0 shadow-lg overflow-hidden">
                <div class="p-4 text-center text-white" style="background: linear-gradient(135deg, var(--bb-dark-blue) 0%, #005F87 100%);">
                    <div class="d-inline-flex align-items-center justify-content-center bg-white rounded-circle mb-3 shadow" style="width: 60px; height: 60px; color: var(--bb-orange);">
                        <i class="bi bi-person-fill fs-2"></i>
                    </div>
                    <h4 class="fw-bold mb-1">Masuk ke Akun Anda</h4>
                    <p class="small text-white-50 mb-0">Gunakan email (Gmail) dan kata sandi Anda untuk melanjutkan</p>
                </div>

                <div class="card-body p-4 p-md-5">
                    @if(session('success'))
                        <div class="alert alert-success small rounded-4 mb-4 border-0" style="background-color: #d1fae5; color: #065f46;">
                            <i class="bi bi-check-circle-fill me-1"></i> {{ session('success') }}
                        </div>
                    @endif

                    @if(session('info'))
                        <div class="alert alert-info small rounded-4 mb-4 border-0" style="background-color: var(--bb-light-blue); color: var(--bb-dark-blue);">
                            <i class="bi bi-info-circle-fill me-1"></i> {{ session('info') }}
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="alert alert-danger small rounded-4 mb-4 border-0" style="background-color: #fee2e2; color: #991b1b;">
                            <i class="bi bi-exclamation-triangle-fill me-1"></i> {{ session('error') }}
                        </div>
                    @endif

                    <form action="{{ route('login.attempt') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label for="email" class="form-label fw-semibold" style="color: var(--bb-text-primary);">Alamat Email</label>
                            <div class="input-group">
                                <span class="input-group-text bg-white" style="border-color: var(--bb-border);"><i class="bi bi-envelope text-muted"></i></span>
                                <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email') }}" required placeholder="nama@email.com" autofocus>
                            </div>
                            @error('email')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <label for="password" class="form-label fw-semibold mb-0" style="color: var(--bb-text-primary);">Kata Sandi</label>
                            </div>
                            <div class="input-group">
                                <span class="input-group-text bg-white" style="border-color: var(--bb-border);"><i class="bi bi-lock text-muted"></i></span>
                                <input type="password" class="form-control @error('password') is-invalid @enderror" id="password" name="password" required placeholder="Masukkan kata sandi">
                            </div>
                            @error('password')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-check mb-4">
                            <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                            <label class="form-check-label small text-secondary" for="remember">
                                Ingat saya di perangkat ini
                            </label>
                        </div>

                        <button type="submit" class="btn btn-bimba-primary w-100 py-2 fs-6 shadow-sm mb-3">
                            <i class="bi bi-box-arrow-in-right me-1"></i> Masuk Sekarang
                        </button>
                    </form>

                    <div class="text-center mt-3 mb-4">
                        <span class="text-secondary small">Belum memiliki akun?</span>
                        <a href="{{ route('register') }}" class="fw-bold text-decoration-none ms-1" style="color: var(--bb-orange);">
                            Daftar Akun Baru
                        </a>
                    </div>

                    <!-- Testing / Demo Helper -->
                    <div class="mt-4 pt-3 border-top">
                        <div class="text-center small text-muted mb-2 fw-semibold">
                            <i class="bi bi-key-fill text-warning me-1"></i> Akun Pengujian Cepat:
                        </div>
                        <div class="d-grid gap-2">
                            <button type="button" class="btn btn-sm text-start d-flex justify-content-between align-items-center py-2" style="background-color: var(--bb-extra-light); border: 1px solid var(--bb-border);" onclick="fillDemo('admin@bimbabravo.test', 'password')">
                                <span style="color: var(--bb-text-primary);"><i class="bi bi-shield-check me-2" style="color: var(--bb-dark-blue);"></i> <strong>Admin</strong> (admin@bimbabravo.test)</span>
                                <span class="badge-bimba-blue">Isi Cepat</span>
                            </button>
                            <button type="button" class="btn btn-sm text-start d-flex justify-content-between align-items-center py-2" style="background-color: var(--bb-extra-light); border: 1px solid var(--bb-border);" onclick="fillDemo('tutor1@bimbabravo.test', 'password')">
                                <span style="color: var(--bb-text-primary);"><i class="bi bi-person-video3 me-2" style="color: var(--bb-blue);"></i> <strong>Tutor</strong> (tutor1@bimbabravo.test)</span>
                                <span class="badge-bimba-blue">Isi Cepat</span>
                            </button>
                            <button type="button" class="btn btn-sm text-start d-flex justify-content-between align-items-center py-2" style="background-color: var(--bb-extra-light); border: 1px solid var(--bb-border);" onclick="fillDemo('ortu@bimbabravo.test', 'password')">
                                <span style="color: var(--bb-text-primary);"><i class="bi bi-people-fill me-2" style="color: var(--bb-orange);"></i> <strong>Orang Tua</strong> (ortu@bimbabravo.test)</span>
                                <span class="badge-bimba-orange">Isi Cepat</span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    function fillDemo(email, pass) {
        document.getElementById('email').value = email;
        document.getElementById('password').value = pass;
    }
</script>
@endsection
