@extends('layouts.admin')

@section('title', 'Edit Siswa - ' . $student->full_name)
@section('page_title', 'Perbarui Data Siswa')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-9">
        <div class="admin-card">
            <div class="admin-card-header">
                <span class="fw-bold"><i class="bi bi-pencil-square text-primary me-2"></i> Edit Data Siswa: {{ $student->full_name }}</span>
                <a href="{{ route('admin.students.show', $student->id) }}" class="btn btn-sm btn-outline-secondary">Kembali</a>
            </div>
            <div class="admin-card-body">
                <form action="{{ route('admin.students.update', $student->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <h6 class="fw-bold text-primary mb-3">1. Orang Tua & Program Bimbingan</h6>
                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Pilih Akun Orang Tua <span class="text-danger">*</span></label>
                            <select name="parent_id" class="form-select @error('parent_id') is-invalid @enderror" required>
                                @foreach($parents as $p)
                                    <option value="{{ $p->id }}" {{ old('parent_id', $student->parent_id) == $p->id ? 'selected' : '' }}>
                                        {{ $p->name }} ({{ $p->email }} - {{ $p->phone }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Program Bimbel <span class="text-danger">*</span></label>
                            <select name="program_id" class="form-select @error('program_id') is-invalid @enderror" required>
                                @foreach($programs as $prog)
                                    <option value="{{ $prog->id }}" {{ old('program_id', $student->program_id) == $prog->id ? 'selected' : '' }}>
                                        {{ $prog->name }} ({{ $prog->level_name }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Kelompok Belajar / Kelas</label>
                            <select name="class_id" class="form-select">
                                <option value="">-- Belum Ditentukan / Bebas --</option>
                                @foreach($classes as $c)
                                    <option value="{{ $c->id }}" {{ old('class_id', $student->class_id) == $c->id ? 'selected' : '' }}>
                                        {{ $c->name }} ({{ $c->program->name ?? '' }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Nomor Induk Siswa (NIS)</label>
                            <input type="text" name="student_nis" class="form-control" value="{{ old('student_nis', $student->student_nis) }}" placeholder="Contoh: BB-2026-001">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Mode Bimbingan <span class="text-danger">*</span></label>
                            <select name="learning_mode" class="form-select" required>
                                <option value="offline" {{ old('learning_mode', $student->learning_mode) === 'offline' ? 'selected' : '' }}>Tatap Muka di Bimbel (Offline)</option>
                                <option value="online" {{ old('learning_mode', $student->learning_mode) === 'online' ? 'selected' : '' }}>Interaktif Online Zoom</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Status Siswa <span class="text-danger">*</span></label>
                            <select name="status" class="form-select" required>
                                <option value="active" {{ old('status', $student->status) === 'active' ? 'selected' : '' }}>Aktif</option>
                                <option value="pending" {{ old('status', $student->status) === 'pending' ? 'selected' : '' }}>Menunggu (Pending)</option>
                                <option value="inactive" {{ old('status', $student->status) === 'inactive' ? 'selected' : '' }}>Nonaktif</option>
                                <option value="graduated" {{ old('status', $student->status) === 'graduated' ? 'selected' : '' }}>Lulus</option>
                            </select>
                        </div>
                    </div>

                    <h6 class="fw-bold text-primary mb-3">2. Biodata Siswa</h6>
                    <div class="row g-3 mb-4">
                        <div class="col-md-8">
                            <label class="form-label small fw-semibold">Nama Lengkap Siswa <span class="text-danger">*</span></label>
                            <input type="text" name="full_name" class="form-control" value="{{ old('full_name', $student->full_name) }}" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">Nama Panggilan</label>
                            <input type="text" name="nickname" class="form-control" value="{{ old('nickname', $student->nickname) }}">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold d-block">Jenis Kelamin <span class="text-danger">*</span></label>
                            <div class="d-flex gap-3 pt-2">
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="gender" id="eg_l" value="L" {{ old('gender', $student->gender) === 'L' ? 'checked' : '' }} required>
                                    <label class="form-check-label" for="eg_l">Laki-laki</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="gender" id="eg_p" value="P" {{ old('gender', $student->gender) === 'P' ? 'checked' : '' }}>
                                    <label class="form-check-label" for="eg_p">Perempuan</label>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">Tempat Lahir</label>
                            <input type="text" name="birth_place" class="form-control" value="{{ old('birth_place', $student->birth_place) }}">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">Tanggal Lahir <span class="text-danger">*</span></label>
                            <input type="date" name="birth_date" class="form-control" value="{{ old('birth_date', $student->birth_date ? $student->birth_date->format('Y-m-d') : '') }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Asal Sekolah</label>
                            <input type="text" name="school_origin" class="form-control" value="{{ old('school_origin', $student->school_origin) }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Tingkat Kelas</label>
                            <input type="text" name="school_grade" class="form-control" value="{{ old('school_grade', $student->school_grade) }}">
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-semibold">Catatan Khusus</label>
                            <textarea name="notes" class="form-control" rows="2">{{ old('notes', $student->notes) }}</textarea>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between">
                        <button type="button" class="btn btn-outline-danger" onclick="if(confirm('Yakin ingin menghapus siswa ini beserta seluruh data terkait?')) document.getElementById('deleteForm').submit();">
                            <i class="bi bi-trash me-1"></i> Hapus Siswa
                        </button>

                        <div class="d-flex gap-2">
                            <a href="{{ route('admin.students.show', $student->id) }}" class="btn btn-outline-secondary">Batal</a>
                            <button type="submit" class="btn btn-primary px-4 fw-bold">
                                <i class="bi bi-save me-1"></i> Simpan Perubahan
                            </button>
                        </div>
                    </div>
                </form>

                <form action="{{ route('admin.students.destroy', $student->id) }}" method="POST" id="deleteForm" class="d-none">
                    @csrf
                    @method('DELETE')
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
