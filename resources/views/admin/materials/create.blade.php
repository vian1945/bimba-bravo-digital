@extends('layouts.admin')

@section('title', 'Unggah Materi Baru')
@section('page_title', 'Unggah Materi Pembelajaran Baru')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="admin-card">
            <div class="admin-card-header">
                <span class="fw-bold"><i class="bi bi-cloud-arrow-up text-primary me-2"></i> Formulir Unggah Materi Belajar</span>
                <a href="{{ route('admin.materials.index') }}" class="btn btn-sm btn-outline-secondary">Kembali</a>
            </div>
            <div class="admin-card-body">
                <form action="{{ route('admin.materials.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Program Bimbel <span class="text-danger">*</span></label>
                            <select name="program_id" class="form-select" required>
                                <option value="">-- Pilih Program --</option>
                                @foreach($programs as $p)
                                    <option value="{{ $p->id }}" {{ old('program_id') == $p->id ? 'selected' : '' }}>{{ $p->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Kelompok Belajar</label>
                            <select name="class_id" class="form-select">
                                <option value="">-- Semua Kelas (Umum) --</option>
                                @foreach($classes as $c)
                                    <option value="{{ $c->id }}" {{ old('class_id') == $c->id ? 'selected' : '' }}>{{ $c->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Tutor Pengunggah <span class="text-danger">*</span></label>
                            <select name="tutor_id" class="form-select" required>
                                <option value="">-- Pilih Tutor --</option>
                                @foreach($tutors as $t)
                                    <option value="{{ $t->id }}" {{ old('tutor_id') == $t->id ? 'selected' : '' }}>{{ $t->user->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Kategori Materi <span class="text-danger">*</span></label>
                            <select name="category" class="form-select" required>
                                <option value="modul">Modul Belajar</option>
                                <option value="lembar_kerja">Lembar Kerja (Worksheet)</option>
                                <option value="video">Video Pembelajaran</option>
                                <option value="panduan">Panduan Orang Tua</option>
                            </select>
                        </div>
                        <div class="col-md-8">
                            <label class="form-label small fw-semibold">Judul Materi <span class="text-danger">*</span></label>
                            <input type="text" name="title" class="form-control" value="{{ old('title') }}" required placeholder="Contoh: Modul Fonik Huruf A-Z">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">Mata Pelajaran <span class="text-danger">*</span></label>
                            <input type="text" name="subject" class="form-control" value="{{ old('subject') }}" required placeholder="Contoh: Calistung Membaca">
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-semibold">Deskripsi Materi</label>
                            <textarea name="description" class="form-control" rows="2" placeholder="Penjelasan singkat modul...">{{ old('description') }}</textarea>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Unggah File (PDF, DOC, ZIP, Gambar)</label>
                            <input type="file" name="file_upload" class="form-control">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Atau Tautan Eksternal (Google Drive / YouTube)</label>
                            <input type="url" name="external_link" class="form-control" value="{{ old('external_link') }}" placeholder="https://...">
                        </div>
                        <div class="col-12">
                            <div class="form-check form-switch pt-2">
                                <input class="form-check-input" type="checkbox" name="is_published" id="pubSw" value="1" checked>
                                <label class="form-check-label small fw-semibold" for="pubSw">Materi langsung tayang dan dapat diakses siswa</label>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('admin.materials.index') }}" class="btn btn-outline-secondary">Batal</a>
                        <button type="submit" class="btn btn-primary px-4 fw-bold">Unggah Materi</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
