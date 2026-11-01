@extends('layouts.admin')

@section('title', 'Edit Kelompok Belajar')
@section('page_title', 'Perbarui Kelompok Belajar (Rombel)')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="admin-card">
            <div class="admin-card-header">
                <span class="fw-bold"><i class="bi bi-pencil text-primary me-2"></i> Edit Kelompok: {{ $class->name }}</span>
                <a href="{{ route('admin.classes.index') }}" class="btn btn-sm btn-outline-secondary">Kembali</a>
            </div>
            <div class="admin-card-body">
                <form action="{{ route('admin.classes.update', $class->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="row g-3 mb-4">
                        <div class="col-12">
                            <label class="form-label small fw-semibold">Nama Kelompok / Rombel <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control" value="{{ old('name', $class->name) }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Program Bimbel <span class="text-danger">*</span></label>
                            <select name="program_id" class="form-select" required>
                                @foreach($programs as $p)
                                    <option value="{{ $p->id }}" {{ old('program_id', $class->program_id) == $p->id ? 'selected' : '' }}>{{ $p->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Tutor Penanggung Jawab</label>
                            <select name="tutor_id" class="form-select">
                                <option value="">-- Belum Ditunjuk --</option>
                                @foreach($tutors as $t)
                                    <option value="{{ $t->id }}" {{ old('tutor_id', $class->tutor_id) == $t->id ? 'selected' : '' }}>{{ $t->user->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Nama Ruangan</label>
                            <input type="text" name="room_name" class="form-control" value="{{ old('room_name', $class->room_name) }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Tahun Ajaran <span class="text-danger">*</span></label>
                            <input type="text" name="academic_year" class="form-control" value="{{ old('academic_year', $class->academic_year) }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Kapasitas Maksimal Siswa <span class="text-danger">*</span></label>
                            <input type="number" name="max_students" class="form-control" value="{{ old('max_students', $class->max_students) }}" min="1" max="25" required>
                        </div>
                        <div class="col-md-6">
                            <div class="form-check form-switch pt-4">
                                <input class="form-check-input" type="checkbox" name="is_active" id="actSw" value="1" {{ $class->is_active ? 'checked' : '' }}>
                                <label class="form-check-label small fw-semibold" for="actSw">Kelompok Belajar Aktif</label>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('admin.classes.index') }}" class="btn btn-outline-secondary">Batal</a>
                        <button type="submit" class="btn btn-primary px-4 fw-bold">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
