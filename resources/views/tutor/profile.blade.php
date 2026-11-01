@extends('layouts.tutor')

@section('title', 'Profil Saya')

@section('content')
<div class="mb-4">
    <h3 class="fw-bold mb-1"><i class="bi bi-person-circle text-primary me-2"></i>Pengaturan Profil & Akun</h3>
    <p class="text-muted mb-0">Kelola informasi data pengajar Anda dan ganti kata sandi login jika diperlukan.</p>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm rounded-4 mb-4">
            <div class="card-header bg-white border-0 pt-4 px-4 pb-0">
                <h5 class="fw-bold text-dark mb-0">Informasi Pribadi & Kontak</h5>
            </div>
            <div class="card-body p-4">
                <form action="{{ route('tutor.profile.update') }}" method="POST">
                    @csrf

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Nama Lengkap</label>
                            <input type="text" class="form-control bg-light" value="{{ $user->name }}" readonly>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Alamat Email (Akun)</label>
                            <input type="email" class="form-control bg-light" value="{{ $user->email }}" readonly>
                        </div>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label for="phone" class="form-label fw-semibold">Nomor WhatsApp / HP</label>
                            <input type="text" name="phone" id="phone" class="form-control @error('phone') is-invalid @enderror" 
                                   value="{{ old('phone', $user->phone) }}" placeholder="08123456789">
                            @error('phone')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="education" class="form-label fw-semibold">Pendidikan Terakhir</label>
                            <input type="text" name="education" id="education" class="form-control @error('education') is-invalid @enderror" 
                                   value="{{ old('education', $tutor->education ?? '') }}" placeholder="Contoh: S1 Pendidikan Guru PAUD / UNJ">
                            @error('education')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="specializations" class="form-label fw-semibold">Bidang Pengajaran & Keahlian</label>
                        <input type="text" name="specializations" id="specializations" class="form-control @error('specializations') is-invalid @enderror" 
                               value="{{ old('specializations', $tutor->specializations ?? '') }}" placeholder="Contoh: Metode Fonik Calistung, Matematika Ceria, Sains Eksplorasi">
                        @error('specializations')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="bio" class="form-label fw-semibold">Biodata Singkat & Motivasi Mengajar</label>
                        <textarea name="bio" id="bio" rows="4" class="form-control @error('bio') is-invalid @enderror" 
                                  placeholder="Ceritakan pengalaman mengajar, pendekatan dengan anak-anak, dan visi edukasi Anda...">{{ old('bio', $tutor->bio ?? '') }}</textarea>
                        @error('bio')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <hr class="text-muted opacity-25 my-4">

                    <h5 class="fw-bold text-dark mb-3"><i class="bi bi-shield-lock text-warning me-2"></i>Ganti Kata Sandi (Opsional)</h5>
                    <p class="text-muted small mb-3">Kosongkan bagian ini jika Anda tidak ingin mengubah kata sandi akun login.</p>

                    <div class="row g-3 mb-4">
                        <div class="col-md-4">
                            <label for="current_password" class="form-label fw-semibold">Kata Sandi Saat Ini</label>
                            <input type="password" name="current_password" id="current_password" class="form-control @error('current_password') is-invalid @enderror">
                            @error('current_password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-4">
                            <label for="new_password" class="form-label fw-semibold">Kata Sandi Baru</label>
                            <input type="password" name="new_password" id="new_password" class="form-control @error('new_password') is-invalid @enderror">
                            @error('new_password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-4">
                            <label for="new_password_confirmation" class="form-label fw-semibold">Konfirmasi Sandi Baru</label>
                            <input type="password" name="new_password_confirmation" id="new_password_confirmation" class="form-control">
                        </div>
                    </div>

                    <div class="text-end pt-3 border-top">
                        <button type="submit" class="btn btn-primary rounded-pill px-5 shadow-sm">
                            <i class="bi bi-check2-circle me-1"></i> Simpan Profil & Sandi
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card border-0 shadow-sm rounded-4 p-4 text-center bg-white mb-4">
            <div class="avatar-circle bg-primary text-white mx-auto mb-3" style="width: 80px; height: 80px; font-size: 2.2rem; font-weight: 800;">
                {{ substr($user->name, 0, 1) }}
            </div>
            <h5 class="fw-bold text-dark mb-1">{{ $user->name }}</h5>
            <span class="badge bg-info-subtle text-info border border-info-subtle px-3 py-1 rounded-pill mb-2">Tutor Bimbingan</span>
            <p class="text-muted small mb-3">{{ $tutor->specializations ?? 'Tenaga Pendidik BIMBA BRAVO' }}</p>

            <div class="text-start border-top pt-3 small text-muted">
                <div class="mb-2"><i class="bi bi-envelope me-2 text-primary"></i> {{ $user->email }}</div>
                <div class="mb-2"><i class="bi bi-telephone me-2 text-success"></i> {{ $user->phone ?? 'Belum ada nomor telepon' }}</div>
                <div><i class="bi bi-mortarboard me-2 text-warning"></i> {{ $tutor->education ?? 'Pendidikan S1' }}</div>
            </div>
        </div>
    </div>
</div>
@endsection
