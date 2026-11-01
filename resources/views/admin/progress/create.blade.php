@extends('layouts.admin')

@section('title', 'Tambah Progres Belajar')
@section('page_title', 'Tambah Milestone Progres Belajar')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="admin-card">
            <div class="admin-card-header">
                <span class="fw-bold"><i class="bi bi-graph-up text-primary me-2"></i> Formulir Milestone Capaian Belajar</span>
                <a href="{{ route('admin.progress.index') }}" class="btn btn-sm btn-outline-secondary">Kembali</a>
            </div>
            <div class="admin-card-body">
                <form action="{{ route('admin.progress.store') }}" method="POST">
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
                            <label class="form-label small fw-semibold">Tutor Pembimbing <span class="text-danger">*</span></label>
                            <select name="tutor_id" class="form-select" required>
                                <option value="">-- Pilih Tutor --</option>
                                @foreach($tutors as $t)
                                    <option value="{{ $t->id }}" {{ old('tutor_id') == $t->id ? 'selected' : '' }}>{{ $t->user->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Kategori Kompetensi <span class="text-danger">*</span></label>
                            <input type="text" name="category" class="form-control" value="{{ old('category', 'Membaca') }}" required placeholder="Contoh: Membaca / Menulis / Berhitung / Matematika">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Persentase Ketercapaian (0-100) <span class="text-danger">*</span></label>
                            <input type="number" name="percentage" class="form-control" value="{{ old('percentage', 50) }}" min="0" max="100" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-semibold">Nama Milestone / Target Kompetensi <span class="text-danger">*</span></label>
                            <input type="text" name="milestone_name" class="form-control" value="{{ old('milestone_name') }}" required placeholder="Contoh: Mengenal Huruf Alfabet A-Z / Membaca 2 Suku Kata">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Status Capaian <span class="text-danger">*</span></label>
                            <select name="status" class="form-select" required>
                                <option value="proses" {{ old('status') === 'proses' ? 'selected' : '' }}>Dalam Proses</option>
                                <option value="tercapai" {{ old('status') === 'tercapai' ? 'selected' : '' }}>Tercapai (Mastered)</option>
                                <option value="belum" {{ old('status') === 'belum' ? 'selected' : '' }}>Belum Dimulai</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-semibold">Catatan Pengamatan Guru</label>
                            <textarea name="notes" class="form-control" rows="3" placeholder="Catatan perkembangan khusus...">{{ old('notes') }}</textarea>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('admin.progress.index') }}" class="btn btn-outline-secondary">Batal</a>
                        <button type="submit" class="btn btn-primary px-4 fw-bold">Simpan Milestone</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
