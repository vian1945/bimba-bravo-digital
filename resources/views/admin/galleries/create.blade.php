@extends('layouts.admin')

@section('title', 'Tambah Foto Galeri')

@section('content')
<div class="mb-4">
    <a href="{{ route('admin.galleries.index') }}" class="text-decoration-none text-muted small">
        <i class="bi bi-arrow-left me-1"></i> Kembali ke Galeri
    </a>
    <h3 class="fw-bold mt-2 mb-1">Tambah Foto / Momen Kegiatan</h3>
    <p class="text-muted mb-0">Publikasikan dokumentasi bimbingan belajar, outing class, atau piagam penghargaan.</p>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body p-4">
                <form action="{{ route('admin.galleries.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="mb-3">
                        <label for="title" class="form-label fw-semibold">Judul Kegiatan / Foto <span class="text-danger">*</span></label>
                        <input type="text" name="title" id="title" class="form-control @error('title') is-invalid @enderror" 
                               placeholder="Contoh: Belajar Calistung Ceria dengan Kartu Kata Bergambar" value="{{ old('title') }}" required>
                        @error('title')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label for="category" class="form-label fw-semibold">Kategori Kegiatan <span class="text-danger">*</span></label>
                            <select name="category" id="category" class="form-select @error('category') is-invalid @enderror" required>
                                <option value="Kegiatan Belajar" {{ old('category') === 'Kegiatan Belajar' ? 'selected' : '' }}>Kegiatan Belajar di Kelas</option>
                                <option value="Prestasi & Milestone" {{ old('category') === 'Prestasi & Milestone' ? 'selected' : '' }}>Prestasi & Milestone Siswa</option>
                                <option value="Outing Class" {{ old('category') === 'Outing Class' ? 'selected' : '' }}>Outing Class & Kunjungan Edukatif</option>
                                <option value="Lomba & Event" {{ old('category') === 'Lomba & Event' ? 'selected' : '' }}>Lomba & Perayaan Hari Besar</option>
                                <option value="Fasilitas" {{ old('category') === 'Fasilitas' ? 'selected' : '' }}>Fasilitas & Ruang Belajar</option>
                            </select>
                            @error('category')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="event_date" class="form-label fw-semibold">Tanggal Kegiatan</label>
                            <input type="date" name="event_date" id="event_date" class="form-control @error('event_date') is-invalid @enderror" 
                                   value="{{ old('event_date', date('Y-m-d')) }}">
                            @error('event_date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label fw-semibold">Deskripsi / Keterangan Momen</label>
                        <textarea name="description" id="description" rows="3" class="form-control @error('description') is-invalid @enderror" 
                                  placeholder="Ceritakan momen seru dan perkembangan anak pada kegiatan ini...">{{ old('description') }}</textarea>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="image_upload" class="form-label fw-semibold">Unggah File Gambar</label>
                        <input type="file" name="image_upload" id="image_upload" class="form-control @error('image_upload') is-invalid @enderror" accept="image/*">
                        <small class="text-muted">Maksimal: 3MB. Format: JPG, PNG, WEBP.</small>
                        @error('image_upload')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="image_url" class="form-label fw-semibold">Atau Masukkan URL Gambar (Opsional)</label>
                        <input type="url" name="image_url" id="image_url" class="form-control @error('image_url') is-invalid @enderror" 
                               placeholder="https://..." value="{{ old('image_url') }}">
                        @error('image_url')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-check form-switch mb-4">
                        <input class="form-check-input" type="checkbox" name="is_published" id="is_published" value="1" {{ old('is_published', '1') ? 'checked' : '' }}>
                        <label class="form-check-label fw-semibold" for="is_published">
                            Tampilkan di Halaman Galeri Publik
                        </label>
                    </div>

                    <div class="d-flex justify-content-end gap-2 pt-3 border-top">
                        <a href="{{ route('admin.galleries.index') }}" class="btn btn-light rounded-pill px-4">Batal</a>
                        <button type="submit" class="btn btn-primary rounded-pill px-4">
                            <i class="bi bi-cloud-arrow-up me-1"></i> Simpan ke Galeri
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
