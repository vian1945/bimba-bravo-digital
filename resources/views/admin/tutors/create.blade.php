@extends('layouts.admin')

@section('title', 'Tambah Tutor Baru')
@section('page_title', 'Tambah Data & Akun Tutor Baru')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="admin-card">
            <div class="admin-card-header">
                <span class="fw-bold"><i class="bi bi-person-plus-fill text-primary me-2"></i> Formulir Akun & Profil Tutor</span>
                <a href="{{ route('admin.tutors.index') }}" class="btn btn-sm btn-outline-secondary">Kembali</a>
            </div>
            <div class="admin-card-body">
                <form action="{{ route('admin.tutors.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
<div class="mb-3"><label class="form-label" for="photo_upload">Foto Tutor</label><input id="photo_upload" type="file" name="photo_upload" accept="image/jpeg,image/png,image/webp" class="form-control"><small class="text-muted">JPG, PNG, atau WebP; maksimal 5 MB. Kosongkan untuk mempertahankan foto.</small></div>
                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Nama Lengkap & Gelar <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control" value="{{ old('name') }}" required placeholder="Contoh: Kak Anisa Fitri, S.Pd">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">NIP Tutor <span class="text-danger">*</span></label>
                            <input type="text" name="nip" class="form-control" value="{{ old('nip') }}" required placeholder="Contoh: TUT-2026-003">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Alamat Email Login <span class="text-danger">*</span></label>
                            <input type="email" name="email" class="form-control" value="{{ old('email') }}" required placeholder="tutor@bimbabravo.test">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Nomor WhatsApp</label>
                            <input type="text" name="phone" class="form-control" value="{{ old('phone') }}" placeholder="081234567890">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Kata Sandi Awal <span class="text-danger">*</span></label>
                            <input type="password" name="password" class="form-control" required placeholder="Minimal 6 karakter">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Pendidikan Terakhir</label>
                            <input type="text" name="education" class="form-control" value="{{ old('education') }}" placeholder="S1 PGSD / PAUD...">
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-semibold">Bidang Pengajaran & Spesialisasi</label>
                            <input type="text" name="specializations" class="form-control" value="{{ old('specializations') }}" placeholder="Contoh: Calistung Ceria, Matematika Dasar SD">
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-semibold">Biografi / Profil Singkat</label>
                            <textarea name="bio" class="form-control" rows="3" placeholder="Tuliskan pengalaman mengajar tutor...">{{ old('bio') }}</textarea>
                        </div>
                        <div class="col-md-6">
                            <div class="form-check form-switch pt-2">
                                <input class="form-check-input" type="checkbox" name="is_published" id="pubSwitch" value="1" checked>
                                <label class="form-check-label small fw-semibold" for="pubSwitch">Tampilkan profil di halaman publik</label>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-check form-switch pt-2">
                                <input class="form-check-input" type="checkbox" name="is_active" id="actSwitch" value="1" checked>
                                <label class="form-check-label small fw-semibold" for="actSwitch">Status akun aktif</label>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('admin.tutors.index') }}" class="btn btn-outline-secondary">Batal</a>
                        <button type="submit" class="btn btn-primary px-4 fw-bold">
                            <i class="bi bi-save me-1"></i> Simpan Tutor
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
