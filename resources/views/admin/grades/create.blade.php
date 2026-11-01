@extends('layouts.admin')

@section('title', 'Input Nilai Siswa')
@section('page_title', 'Input Nilai & Evaluasi Baru')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="admin-card">
            <div class="admin-card-header">
                <span class="fw-bold"><i class="bi bi-award text-primary me-2"></i> Formulir Penilaian Siswa</span>
                <a href="{{ route('admin.grades.index') }}" class="btn btn-sm btn-outline-secondary">Kembali</a>
            </div>
            <div class="admin-card-body">
                <form action="{{ route('admin.grades.store') }}" method="POST">
                    @csrf
                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Pilih Siswa <span class="text-danger">*</span></label>
                            <select name="student_id" class="form-select" required>
                                <option value="">-- Pilih Siswa --</option>
                                @foreach($students as $st)
                                    <option value="{{ $st->id }}" {{ old('student_id') == $st->id ? 'selected' : '' }}>
                                        {{ $st->full_name }} ({{ $st->program->name ?? '' }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Tutor Penilai <span class="text-danger">*</span></label>
                            <select name="tutor_id" class="form-select" required>
                                <option value="">-- Pilih Tutor --</option>
                                @foreach($tutors as $t)
                                    <option value="{{ $t->id }}" {{ old('tutor_id') == $t->id ? 'selected' : '' }}>{{ $t->user->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Jenis Penilaian <span class="text-danger">*</span></label>
                            <select name="assessment_type" class="form-select" required>
                                <option value="harian">Harian</option>
                                <option value="tugas">Tugas / PR</option>
                                <option value="kuis">Kuis</option>
                                <option value="evaluasi_bulanan">Evaluasi Bulanan</option>
                                <option value="uts">UTS / PTS</option>
                                <option value="uas">UAS / PAS</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Tanggal Penilaian <span class="text-danger">*</span></label>
                            <input type="date" name="assessment_date" class="form-control" value="{{ old('assessment_date', date('Y-m-d')) }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Mata Pelajaran <span class="text-danger">*</span></label>
                            <input type="text" name="subject" class="form-control" value="{{ old('subject') }}" required placeholder="Contoh: Membaca / Matematika">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Nama / Topik Penilaian <span class="text-danger">*</span></label>
                            <input type="text" name="assessment_name" class="form-control" value="{{ old('assessment_name') }}" required placeholder="Contoh: Latihan Huruf Vokal / Penjumlahan Bersusun">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Skor Nilai Siswa <span class="text-danger">*</span></label>
                            <input type="number" step="0.1" name="score" class="form-control" value="{{ old('score', 85) }}" min="0" max="100" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Skor Maksimal <span class="text-danger">*</span></label>
                            <input type="number" step="0.1" name="max_score" class="form-control" value="{{ old('max_score', 100) }}" min="1" max="100" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-semibold">Catatan Evaluasi Tutor</label>
                            <textarea name="notes" class="form-control" rows="3" placeholder="Uraikan catatan perkembangan atau apresiasi bagi anak...">{{ old('notes') }}</textarea>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('admin.grades.index') }}" class="btn btn-outline-secondary">Batal</a>
                        <button type="submit" class="btn btn-primary px-4 fw-bold">Simpan Nilai</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
