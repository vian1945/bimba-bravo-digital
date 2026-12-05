@extends('layouts.admin')

@section('title', 'Tambah Program Bimbingan')
@section('page_title', 'Tambah Program Bimbingan Baru')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="admin-card">
            <div class="admin-card-header">
                <span class="fw-bold"><i class="bi bi-plus-circle text-primary me-2"></i> Formulir Program Bimbingan & Tarif</span>
                <a href="{{ route('admin.programs.index') }}" class="btn btn-sm btn-outline-secondary">Kembali</a>
            </div>
            <div class="admin-card-body">
                <form action="{{ route('admin.programs.store') }}" method="POST">
                    @csrf
                    <div class="row g-3 mb-4">
                        <div class="col-md-8">
                            <label class="form-label small fw-semibold">Nama Program <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control" value="{{ old('name') }}" required placeholder="Contoh: Calistung Ceria / Bimbel SD Kelas 1-3">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">Kategori Program <span class="text-danger">*</span></label>
                            <select name="category" class="form-select" required>
                                <option value="calistung" {{ old('category') === 'calistung' ? 'selected' : '' }}>Calistung (Membaca, Menulis, Hitung)</option>
                                <option value="sd" {{ old('category') === 'sd' ? 'selected' : '' }}>Sekolah Dasar (SD Kelas 1-6)</option>
                            <option value="smp" {{ old('category', $program->category ?? '') === 'smp' ? 'selected' : '' }}>SMP</option><option value="privat_sd" {{ old('category', $program->category ?? '') === 'privat_sd' ? 'selected' : '' }}>Privat SD</option></select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Tingkatan / Sasaran Usia <span class="text-danger">*</span></label>
                            <input type="text" name="level_name" class="form-control" value="{{ old('level_name') }}" required placeholder="Contoh: Usia 4 - 6 Tahun / SD Kelas 1-3">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small fw-semibold">Sesi / Minggu <span class="text-danger">*</span></label>
                            <input type="number" name="sessions_per_week" class="form-control" value="{{ old('sessions_per_week', 3) }}" min="1" max="7" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small fw-semibold">Durasi Tiap Sesi (Menit) <span class="text-danger">*</span></label>
                            <input type="number" name="session_duration_minutes" class="form-control" value="{{ old('session_duration_minutes', 60) }}" min="30" max="180" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Biaya Pendaftaran (Rp) <span class="text-danger">*</span></label>
                            <input type="number" name="registration_fee" class="form-control" value="{{ old('registration_fee') }}" min="0">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">SPP Bulanan (Rp) <span class="text-danger">*</span></label>
                            <input type="number" name="monthly_fee" class="form-control" value="{{ old('monthly_fee') }}" min="0">
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-semibold">Deskripsi Singkat (Tampil di Beranda) <span class="text-danger">*</span></label>
                            <input type="text" name="short_description" class="form-control" value="{{ old('short_description') }}" required placeholder="Deskripsi ringkas 1-2 kalimat...">
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-semibold">Deskripsi Lengkap & Silabus <span class="text-danger">*</span></label>
                            <textarea name="full_description" class="form-control" rows="4" required placeholder="Uraian lengkap materi, metode pengajaran, dan capaian siswa...">{{ old('full_description') }}</textarea>
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-semibold">Fasilitas & Benefit (Pisahkan tiap baris)</label>
                            <textarea name="facilities" class="form-control" rows="3" placeholder="Modul Lengkap&#10;Buku Latihan&#10;Ruang Belajar Ber-AC...">{{ old('facilities') }}</textarea>
                        </div>
                        <div class="col-md-6">
                            <div class="form-check form-switch pt-2">
                                <input class="form-check-input" type="checkbox" name="is_active" id="actSw" value="1" checked>
                                <label class="form-check-label small fw-semibold" for="actSw">Program Aktif & Dapat Dipilih Pendaftar</label>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-check form-switch pt-2">
                                <input class="form-check-input" type="checkbox" name="is_featured" id="featSw" value="1" checked>
                                <label class="form-check-label small fw-semibold" for="featSw">Tampilkan sebagai Program Unggulan di Beranda</label>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('admin.programs.index') }}" class="btn btn-outline-secondary">Batal</a>
                        <button type="submit" class="btn btn-primary px-4 fw-bold">
                            <i class="bi bi-save me-1"></i> Simpan Program
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
