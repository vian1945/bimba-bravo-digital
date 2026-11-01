@extends('layouts.admin')

@section('title', 'Terbitkan E-Rapor Siswa')

@section('content')
<div class="mb-4">
    <a href="{{ route('admin.report-cards.index') }}" class="text-decoration-none text-muted small">
        <i class="bi bi-arrow-left me-1"></i> Kembali ke Daftar E-Rapor
    </a>
    <h3 class="fw-bold mt-2 mb-1">Terbitkan Dokumen E-Rapor</h3>
    <p class="text-muted mb-0">Buat laporan kemajuan belajar siswa untuk periode tertentu.</p>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body p-4">
                <form action="{{ route('admin.report-cards.store') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label for="student_id" class="form-label fw-semibold">Pilih Siswa <span class="text-danger">*</span></label>
                        <select name="student_id" id="student_id" class="form-select @error('student_id') is-invalid @enderror" required>
                            <option value="">-- Pilih Siswa Aktif --</option>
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
                            <label for="academic_period" class="form-label fw-semibold">Periode Akademik / Bulan <span class="text-danger">*</span></label>
                            <input type="text" name="academic_period" id="academic_period" class="form-control @error('academic_period') is-invalid @enderror" 
                                   placeholder="Contoh: Semester Ganjil 2025/2026 atau Oktober 2025" value="{{ old('academic_period') }}" required>
                            @error('academic_period')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="title" class="form-label fw-semibold">Judul E-Rapor <span class="text-danger">*</span></label>
                            <input type="text" name="title" id="title" class="form-control @error('title') is-invalid @enderror" 
                                   placeholder="Contoh: Laporan Capaian Belajar Calistung Tahap 1" value="{{ old('title') }}" required>
                            @error('title')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="summary" class="form-label fw-semibold">Ringkasan Perkembangan / Evaluasi Umum <span class="text-danger">*</span></label>
                        <textarea name="summary" id="summary" rows="4" class="form-control @error('summary') is-invalid @enderror" 
                                  placeholder="Tuliskan rangkuman kemampuan membaca, menulis, berhitung, atau penguasaan materi pelajaran siswa selama periode ini..." required>{{ old('summary') }}</textarea>
                        @error('summary')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="achievements" class="form-label fw-semibold">Capaian Khusus / Prestasi Belajar (Opsional)</label>
                        <textarea name="achievements" id="achievements" rows="3" class="form-control @error('achievements') is-invalid @enderror" 
                                  placeholder="Contoh: Sudah lancar membaca 3 suku kata, mengenal angka 1-100 tanpa bantuan, sangat aktif dalam diskusi kelas...">{{ old('achievements') }}</textarea>
                        @error('achievements')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="tutor_notes" class="form-label fw-semibold">Catatan & Motivasi untuk Anak & Orang Tua</label>
                        <textarea name="tutor_notes" id="tutor_notes" rows="3" class="form-control @error('tutor_notes') is-invalid @enderror" 
                                  placeholder="Pesan penyemangat untuk ananda dan saran pendampingan di rumah bagi bunda dan ayah...">{{ old('tutor_notes') }}</textarea>
                        @error('tutor_notes')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="status" class="form-label fw-semibold">Status Publikasi <span class="text-danger">*</span></label>
                        <select name="status" id="status" class="form-select @error('status') is-invalid @enderror" required>
                            <option value="published" {{ old('status', 'published') === 'published' ? 'selected' : '' }}>Langsung Terbitkan (Dapat dilihat Orang Tua)</option>
                            <option value="draft" {{ old('status') === 'draft' ? 'selected' : '' }}>Simpan sebagai Draft Internal</option>
                        </select>
                        @error('status')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex justify-content-end gap-2 pt-3 border-top">
                        <a href="{{ route('admin.report-cards.index') }}" class="btn btn-light rounded-pill px-4">Batal</a>
                        <button type="submit" class="btn btn-primary rounded-pill px-4">
                            <i class="bi bi-save me-1"></i> Simpan & Terbitkan E-Rapor
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card border-0 shadow-sm rounded-4 bg-primary-subtle text-primary p-3 mb-3">
            <h6 class="fw-bold mb-2"><i class="bi bi-info-circle-fill me-1"></i> Perhitungan Otomatis</h6>
            <p class="small mb-0">Sistem akan secara otomatis menghitung rekapitulasi kehadiran siswa (Hadir, Izin, Sakit, Alpa) dan menyertakan daftar nilai evaluasi terkini yang terhubung dengan akun siswa.</p>
        </div>
        <div class="card border-0 shadow-sm rounded-4 p-3">
            <h6 class="fw-bold text-dark mb-2"><i class="bi bi-shield-check text-success me-1"></i> Hak Akses</h6>
            <p class="small text-muted mb-0">Setelah berstatus <strong>Diterbitkan</strong>, E-Rapor ini dapat diakses dan dicetak oleh orang tua siswa melalui Portal Orang Tua masing-masing.</p>
        </div>
    </div>
</div>
@endsection
