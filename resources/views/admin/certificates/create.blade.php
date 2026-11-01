@extends('layouts.admin')

@section('title', 'Terbitkan Sertifikat / Piagam')

@section('content')
<div class="mb-4">
    <a href="{{ route('admin.certificates.index') }}" class="text-decoration-none text-muted small">
        <i class="bi bi-arrow-left me-1"></i> Kembali ke Daftar Sertifikat
    </a>
    <h3 class="fw-bold mt-2 mb-1">Terbitkan Sertifikat / Piagam Penghargaan</h3>
    <p class="text-muted mb-0">Berikan apresiasi resmi atas kelulusan materi atau prestasi anak di BIMBA BRAVO.</p>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body p-4">
                <form action="{{ route('admin.certificates.store') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label for="student_id" class="form-label fw-semibold">Pilih Siswa Penerima <span class="text-danger">*</span></label>
                        <select name="student_id" id="student_id" class="form-select @error('student_id') is-invalid @enderror" required>
                            <option value="">-- Pilih Siswa --</option>
                            @foreach($students as $st)
                                <option value="{{ $st->id }}" {{ old('student_id') == $st->id ? 'selected' : '' }}>
                                    {{ $st->full_name }} ({{ $st->registration_number }}) - {{ $st->program->name ?? 'Program Umum' }}
                                </option>
                            @endforeach
                        </select>
                        @error('student_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label for="type" class="form-label fw-semibold">Jenis Dokumen <span class="text-danger">*</span></label>
                            <select name="type" id="type" class="form-select @error('type') is-invalid @enderror" required>
                                <option value="sertifikat" {{ old('type') === 'sertifikat' ? 'selected' : '' }}>Sertifikat Kelulusan Program/Modul</option>
                                <option value="piagam" {{ old('type') === 'piagam' ? 'selected' : '' }}>Piagam Prestasi / Apresiasi Khusus</option>
                            </select>
                            @error('type')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="issue_date" class="form-label fw-semibold">Tanggal Terbit <span class="text-danger">*</span></label>
                            <input type="date" name="issue_date" id="issue_date" class="form-control @error('issue_date') is-invalid @enderror" 
                                   value="{{ old('issue_date', date('Y-m-d')) }}" required>
                            @error('issue_date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="title" class="form-label fw-semibold">Judul / Capaian Penghargaan <span class="text-danger">*</span></label>
                        <input type="text" name="title" id="title" class="form-control @error('title') is-invalid @enderror" 
                               placeholder="Contoh: Kelulusan Program Calistung Level 1 (Membaca Lancar)" value="{{ old('title') }}" required>
                        @error('title')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label fw-semibold">Deskripsi / Kalimat Penghargaan <span class="text-danger">*</span></label>
                        <textarea name="description" id="description" rows="4" class="form-control @error('description') is-invalid @enderror" 
                                  placeholder="Diberikan kepada ananda atas ketekunan dan keberhasilannya dalam menyelesaikan seluruh tahapan belajar membaca, menulis, dan berhitung dengan hasil Sangat Baik..." required>{{ old('description') }}</textarea>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-check form-switch mb-4">
                        <input class="form-check-input" type="checkbox" name="is_published" id="is_published" value="1" {{ old('is_published', '1') ? 'checked' : '' }}>
                        <label class="form-check-label fw-semibold" for="is_published">
                            Publikasikan langsung ke Portal Orang Tua
                        </label>
                    </div>

                    <div class="d-flex justify-content-end gap-2 pt-3 border-top">
                        <a href="{{ route('admin.certificates.index') }}" class="btn btn-light rounded-pill px-4">Batal</a>
                        <button type="submit" class="btn btn-primary rounded-pill px-4">
                            <i class="bi bi-award me-1"></i> Terbitkan Sertifikat Sekarang
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card border-0 shadow-sm rounded-4 p-4 text-center bg-light">
            <i class="bi bi-patch-check-fill text-warning fs-1 mb-2"></i>
            <h6 class="fw-bold text-dark">Nomor Dokumen Otomatis</h6>
            <p class="small text-muted mb-0">Nomor sertifikat/piagam (format: <code>SRT/BB/YYYY/MM/XXXX</code>) akan di-generate otomatis oleh sistem secara berurutan dan unik.</p>
        </div>
    </div>
</div>
@endsection
