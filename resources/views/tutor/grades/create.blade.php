@extends('layouts.tutor')

@section('title', 'Input Nilai Siswa')

@section('content')
<div class="mb-4">
    <a href="{{ route('tutor.grades.index') }}" class="text-decoration-none text-muted small">
        <i class="bi bi-arrow-left me-1"></i> Kembali ke Daftar Nilai
    </a>
    <h3 class="fw-bold mt-2 mb-1">Input Nilai Evaluasi Siswa</h3>
    <p class="text-muted mb-0">Catat capaian evaluasi harian, tugas modul, kuis, atau ujian bimbingan.</p>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body p-4">
                <form action="{{ route('tutor.grades.store') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label for="student_id" class="form-label fw-semibold">Pilih Siswa Binaan <span class="text-danger">*</span></label>
                        <select name="student_id" id="student_id" class="form-select @error('student_id') is-invalid @enderror" required>
                            <option value="">-- Pilih Siswa --</option>
                            @foreach($students as $st)
                                <option value="{{ $st->id }}" {{ old('student_id') == $st->id ? 'selected' : '' }}>
                                    {{ $st->full_name }} ({{ $st->registration_number }}) - {{ $st->program->name ?? 'Program' }}
                                </option>
                            @endforeach
                        </select>
                        @error('student_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label for="subject" class="form-label fw-semibold">Mata Pelajaran / Bidang Studi <span class="text-danger">*</span></label>
                            <input type="text" name="subject" id="subject" class="form-control @error('subject') is-invalid @enderror" 
                                   placeholder="Contoh: Membaca Lancar / Matematika / IPA" value="{{ old('subject') }}" required>
                            @error('subject')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="assessment_type" class="form-label fw-semibold">Jenis Evaluasi <span class="text-danger">*</span></label>
                            <select name="assessment_type" id="assessment_type" class="form-select @error('assessment_type') is-invalid @enderror" required>
                                <option value="harian" {{ old('assessment_type') === 'harian' ? 'selected' : '' }}>Harian / Latihan di Kelas</option>
                                <option value="tugas" {{ old('assessment_type') === 'tugas' ? 'selected' : '' }}>Tugas Modul / PR</option>
                                <option value="kuis" {{ old('assessment_type') === 'kuis' ? 'selected' : '' }}>Kuis Mingguan</option>
                                <option value="evaluasi_bulanan" {{ old('assessment_type') === 'evaluasi_bulanan' ? 'selected' : '' }}>Evaluasi Bulanan</option>
                                <option value="uts" {{ old('assessment_type') === 'uts' ? 'selected' : '' }}>Penilaian Tengah Semester (UTS)</option>
                                <option value="uas" {{ old('assessment_type') === 'uas' ? 'selected' : '' }}>Penilaian Akhir Semester (UAS)</option>
                            </select>
                            @error('assessment_type')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="assessment_name" class="form-label fw-semibold">Nama Evaluasi / Topik Materi <span class="text-danger">*</span></label>
                        <input type="text" name="assessment_name" id="assessment_name" class="form-control @error('assessment_name') is-invalid @enderror" 
                               placeholder="Contoh: Tes Membaca Kata Bergambar Bab 3" value="{{ old('assessment_name') }}" required>
                        @error('assessment_name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-4">
                            <label for="score" class="form-label fw-semibold">Nilai Perolehan <span class="text-danger">*</span></label>
                            <input type="number" step="0.1" name="score" id="score" class="form-control @error('score') is-invalid @enderror" 
                                   placeholder="0 - 100" value="{{ old('score') }}" min="0" max="100" required>
                            @error('score')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-4">
                            <label for="max_score" class="form-label fw-semibold">Nilai Maksimum <span class="text-danger">*</span></label>
                            <input type="number" name="max_score" id="max_score" class="form-control @error('max_score') is-invalid @enderror" 
                                   value="{{ old('max_score', 100) }}" min="1" max="100" required>
                            @error('max_score')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-4">
                            <label for="assessment_date" class="form-label fw-semibold">Tanggal Evaluasi <span class="text-danger">*</span></label>
                            <input type="date" name="assessment_date" id="assessment_date" class="form-control @error('assessment_date') is-invalid @enderror" 
                                   value="{{ old('assessment_date', date('Y-m-d')) }}" required>
                            @error('assessment_date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-4">
                        <label for="notes" class="form-label fw-semibold">Catatan Evaluasi Tutor</label>
                        <textarea name="notes" id="notes" rows="3" class="form-control @error('notes') is-invalid @enderror" 
                                  placeholder="Catatan perkembangan khusus, kelebihan anak, atau materi yang perlu diulang...">{{ old('notes') }}</textarea>
                        @error('notes')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex justify-content-end gap-2 pt-3 border-top">
                        <a href="{{ route('tutor.grades.index') }}" class="btn btn-light rounded-pill px-4">Batal</a>
                        <button type="submit" class="btn btn-primary rounded-pill px-4">
                            <i class="bi bi-save me-1"></i> Simpan Nilai
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
