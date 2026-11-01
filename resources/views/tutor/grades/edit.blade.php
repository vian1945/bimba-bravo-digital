@extends('layouts.tutor')

@section('title', 'Edit Nilai Siswa')

@section('content')
<div class="mb-4">
    <a href="{{ route('tutor.grades.index') }}" class="text-decoration-none text-muted small">
        <i class="bi bi-arrow-left me-1"></i> Kembali ke Daftar Nilai
    </a>
    <h3 class="fw-bold mt-2 mb-1">Edit Catatan Nilai Evaluasi</h3>
    <p class="text-muted mb-0">Perbarui nilai, bobot, atau catatan guru untuk siswa <strong>{{ $grade->student->full_name ?? '-' }}</strong>.</p>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body p-4">
                <form action="{{ route('tutor.grades.update', $grade->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nama Siswa</label>
                        <input type="text" class="form-control bg-light" value="{{ $grade->student->full_name ?? '-' }} ({{ $grade->student->registration_number ?? '-' }})" readonly>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label for="subject" class="form-label fw-semibold">Mata Pelajaran <span class="text-danger">*</span></label>
                            <input type="text" name="subject" id="subject" class="form-control @error('subject') is-invalid @enderror" 
                                   value="{{ old('subject', $grade->subject) }}" required>
                            @error('subject')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="assessment_type" class="form-label fw-semibold">Jenis Evaluasi <span class="text-danger">*</span></label>
                            <select name="assessment_type" id="assessment_type" class="form-select @error('assessment_type') is-invalid @enderror" required>
                                @foreach(['harian' => 'Harian / Latihan di Kelas', 'tugas' => 'Tugas Modul / PR', 'kuis' => 'Kuis Mingguan', 'evaluasi_bulanan' => 'Evaluasi Bulanan', 'uts' => 'Penilaian Tengah Semester (UTS)', 'uas' => 'Penilaian Akhir Semester (UAS)'] as $val => $lbl)
                                    <option value="{{ $val }}" {{ old('assessment_type', $grade->assessment_type) === $val ? 'selected' : '' }}>{{ $lbl }}</option>
                                @endforeach
                            </select>
                            @error('assessment_type')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="assessment_name" class="form-label fw-semibold">Nama Evaluasi / Topik <span class="text-danger">*</span></label>
                        <input type="text" name="assessment_name" id="assessment_name" class="form-control @error('assessment_name') is-invalid @enderror" 
                               value="{{ old('assessment_name', $grade->assessment_name) }}" required>
                        @error('assessment_name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-4">
                            <label for="score" class="form-label fw-semibold">Nilai Perolehan <span class="text-danger">*</span></label>
                            <input type="number" step="0.1" name="score" id="score" class="form-control @error('score') is-invalid @enderror" 
                                   value="{{ old('score', $grade->score) }}" min="0" max="100" required>
                            @error('score')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-4">
                            <label for="max_score" class="form-label fw-semibold">Nilai Maksimum <span class="text-danger">*</span></label>
                            <input type="number" name="max_score" id="max_score" class="form-control @error('max_score') is-invalid @enderror" 
                                   value="{{ old('max_score', $grade->max_score) }}" min="1" max="100" required>
                            @error('max_score')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-4">
                            <label for="assessment_date" class="form-label fw-semibold">Tanggal Evaluasi <span class="text-danger">*</span></label>
                            <input type="date" name="assessment_date" id="assessment_date" class="form-control @error('assessment_date') is-invalid @enderror" 
                                   value="{{ old('assessment_date', $grade->assessment_date) }}" required>
                            @error('assessment_date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-4">
                        <label for="notes" class="form-label fw-semibold">Catatan Evaluasi</label>
                        <textarea name="notes" id="notes" rows="3" class="form-control @error('notes') is-invalid @enderror">{{ old('notes', $grade->notes) }}</textarea>
                        @error('notes')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex justify-content-end gap-2 pt-3 border-top">
                        <a href="{{ route('tutor.grades.index') }}" class="btn btn-light rounded-pill px-4">Batal</a>
                        <button type="submit" class="btn btn-primary rounded-pill px-4">
                            <i class="bi bi-save me-1"></i> Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
