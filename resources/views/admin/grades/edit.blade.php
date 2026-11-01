@extends('layouts.admin')

@section('title', 'Edit Nilai Siswa')
@section('page_title', 'Perbarui Nilai Siswa')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="admin-card">
            <div class="admin-card-header">
                <span class="fw-bold"><i class="bi bi-pencil text-primary me-2"></i> Edit Penilaian Siswa: {{ $grade->student->full_name }}</span>
                <a href="{{ route('admin.grades.index') }}" class="btn btn-sm btn-outline-secondary">Kembali</a>
            </div>
            <div class="admin-card-body">
                <form action="{{ route('admin.grades.update', $grade->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Pilih Siswa <span class="text-danger">*</span></label>
                            <select name="student_id" class="form-select" required>
                                @foreach($students as $st)
                                    <option value="{{ $st->id }}" {{ old('student_id', $grade->student_id) == $st->id ? 'selected' : '' }}>
                                        {{ $st->full_name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Tutor Penilai <span class="text-danger">*</span></label>
                            <select name="tutor_id" class="form-select" required>
                                @foreach($tutors as $t)
                                    <option value="{{ $t->id }}" {{ old('tutor_id', $grade->tutor_id) == $t->id ? 'selected' : '' }}>{{ $t->user->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Jenis Penilaian <span class="text-danger">*</span></label>
                            <select name="assessment_type" class="form-select" required>
                                @foreach(['harian', 'tugas', 'kuis', 'evaluasi_bulanan', 'uts', 'uas'] as $tp)
                                    <option value="{{ $tp }}" {{ old('assessment_type', $grade->assessment_type) === $tp ? 'selected' : '' }}>{{ strtoupper($tp) }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Tanggal Penilaian <span class="text-danger">*</span></label>
                            <input type="date" name="assessment_date" class="form-control" value="{{ old('assessment_date', $grade->assessment_date->format('Y-m-d')) }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Mata Pelajaran <span class="text-danger">*</span></label>
                            <input type="text" name="subject" class="form-control" value="{{ old('subject', $grade->subject) }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Nama / Topik Penilaian <span class="text-danger">*</span></label>
                            <input type="text" name="assessment_name" class="form-control" value="{{ old('assessment_name', $grade->assessment_name) }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Skor Nilai Siswa <span class="text-danger">*</span></label>
                            <input type="number" step="0.1" name="score" class="form-control" value="{{ old('score', $grade->score) }}" min="0" max="100" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Skor Maksimal <span class="text-danger">*</span></label>
                            <input type="number" step="0.1" name="max_score" class="form-control" value="{{ old('max_score', $grade->max_score) }}" min="1" max="100" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-semibold">Catatan Evaluasi</label>
                            <textarea name="notes" class="form-control" rows="3">{{ old('notes', $grade->notes) }}</textarea>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('admin.grades.index') }}" class="btn btn-outline-secondary">Batal</a>
                        <button type="submit" class="btn btn-primary px-4 fw-bold">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
