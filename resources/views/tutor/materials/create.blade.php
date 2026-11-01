@extends('layouts.tutor')

@section('title', 'Unggah Materi Pembelajaran')

@section('content')
<div class="mb-4">
    <a href="{{ route('tutor.materials.index') }}" class="text-decoration-none text-muted small">
        <i class="bi bi-arrow-left me-1"></i> Kembali ke Daftar Materi
    </a>
    <h3 class="fw-bold mt-2 mb-1">Unggah Materi Pembelajaran</h3>
    <p class="text-muted mb-0">Bagikan modul pembelajaran, lembar kerja mewarnai/menulis, atau video edukasi untuk siswa.</p>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body p-4">
                <form action="{{ route('tutor.materials.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="mb-3">
                        <label for="title" class="form-label fw-semibold">Judul Materi Pembelajaran <span class="text-danger">*</span></label>
                        <input type="text" name="title" id="title" class="form-control @error('title') is-invalid @enderror" 
                               placeholder="Contoh: Lembar Latihan Menulis Huruf Abjad A-Z & Mewarnai" value="{{ old('title') }}" required>
                        @error('title')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label for="program_id" class="form-label fw-semibold">Program Sasaran <span class="text-danger">*</span></label>
                            <select name="program_id" id="program_id" class="form-select @error('program_id') is-invalid @enderror" required>
                                <option value="">-- Pilih Program --</option>
                                @foreach($programs as $prog)
                                    <option value="{{ $prog->id }}" {{ old('program_id') == $prog->id ? 'selected' : '' }}>{{ $prog->name }}</option>
                                @endforeach
                            </select>
                            @error('program_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="class_id" class="form-label fw-semibold">Spesifik Kelas (Opsional)</label>
                            <select name="class_id" id="class_id" class="form-select @error('class_id') is-invalid @enderror">
                                <option value="">-- Semua Kelas di Program Ini --</option>
                                @foreach($classes as $c)
                                    <option value="{{ $c->id }}" {{ old('class_id') == $c->id ? 'selected' : '' }}>{{ $c->name }}</option>
                                @endforeach
                            </select>
                            @error('class_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label for="subject" class="form-label fw-semibold">Mata Pelajaran <span class="text-danger">*</span></label>
                            <input type="text" name="subject" id="subject" class="form-control @error('subject') is-invalid @enderror" 
                                   placeholder="Contoh: Membaca & Menulis" value="{{ old('subject') }}" required>
                            @error('subject')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="category" class="form-label fw-semibold">Format / Kategori Materi <span class="text-danger">*</span></label>
                            <select name="category" id="category" class="form-select @error('category') is-invalid @enderror" required>
                                <option value="modul" {{ old('category') === 'modul' ? 'selected' : '' }}>Buku Modul Pelajaran</option>
                                <option value="lembar_kerja" {{ old('category') === 'lembar_kerja' ? 'selected' : '' }}>Lembar Kerja Siswa (Worksheet)</option>
                                <option value="video" {{ old('category') === 'video' ? 'selected' : '' }}>Video Edukatif</option>
                                <option value="panduan" {{ old('category') === 'panduan' ? 'selected' : '' }}>Panduan Belajar untuk Orang Tua</option>
                            </select>
                            @error('category')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label fw-semibold">Deskripsi / Petunjuk Pengerjaan</label>
                        <textarea name="description" id="description" rows="3" class="form-control @error('description') is-invalid @enderror" 
                                  placeholder="Tuliskan petunjuk untuk ananda dan saran pendampingan untuk orang tua di rumah...">{{ old('description') }}</textarea>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="file_upload" class="form-label fw-semibold">Upload Berkas Dokumen (PDF, Word, PPT, ZIP)</label>
                        <input type="file" name="file_upload" id="file_upload" class="form-control @error('file_upload') is-invalid @enderror">
                        <small class="text-muted">Maksimal: 10MB. Format: pdf, doc, docx, ppt, pptx, zip, jpg, png.</small>
                        @error('file_upload')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="external_link" class="form-label fw-semibold">Atau Tautan Luar / Video (YouTube / Google Drive)</label>
                        <input type="url" name="external_link" id="external_link" class="form-control @error('external_link') is-invalid @enderror" 
                               placeholder="https://..." value="{{ old('external_link') }}">
                        @error('external_link')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex justify-content-end gap-2 pt-3 border-top">
                        <a href="{{ route('tutor.materials.index') }}" class="btn btn-light rounded-pill px-4">Batal</a>
                        <button type="submit" class="btn btn-primary rounded-pill px-4">
                            <i class="bi bi-cloud-arrow-up me-1"></i> Unggah Materi Sekarang
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
