@extends('layouts.admin')

@section('title', 'Edit Foto Galeri: ' . $gallery->title)

@section('content')
<div class="mb-4">
    <a href="{{ route('admin.galleries.index') }}" class="text-decoration-none text-muted small">
        <i class="bi bi-arrow-left me-1"></i> Kembali ke Galeri
    </a>
    <h3 class="fw-bold mt-2 mb-1">Edit Foto Kegiatan</h3>
    <p class="text-muted mb-0">Perbarui detail keterangan, kategori, atau foto galeri.</p>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body p-4">
                <form action="{{ route('admin.galleries.update', $gallery->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="title" class="form-label fw-semibold">Judul Kegiatan / Foto <span class="text-danger">*</span></label>
                        <input type="text" name="title" id="title" class="form-control @error('title') is-invalid @enderror" 
                               value="{{ old('title', $gallery->title) }}" required>
                        @error('title')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label for="category" class="form-label fw-semibold">Kategori Kegiatan <span class="text-danger">*</span></label>
                            <select name="category" id="category" class="form-select @error('category') is-invalid @enderror" required>
                                @foreach(['Kegiatan Belajar', 'Prestasi & Milestone', 'Outing Class', 'Lomba & Event', 'Fasilitas'] as $cat)
                                    <option value="{{ $cat }}" {{ old('category', $gallery->category) === $cat ? 'selected' : '' }}>{{ $cat }}</option>
                                @endforeach
                            </select>
                            @error('category')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="event_date" class="form-label fw-semibold">Tanggal Kegiatan</label>
                            <input type="date" name="event_date" id="event_date" class="form-control @error('event_date') is-invalid @enderror" 
                                   value="{{ old('event_date', $gallery->event_date) }}">
                            @error('event_date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label fw-semibold">Deskripsi / Keterangan</label>
                        <textarea name="description" id="description" rows="3" class="form-control @error('description') is-invalid @enderror">{{ old('description', $gallery->description) }}</textarea>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Foto Saat Ini</label>
                        <div class="mb-2">
                            <img src="{{ Str::startsWith($gallery->image_path, 'http') ? $gallery->image_path : asset($gallery->image_path) }}" 
                                 alt="Current" class="rounded-3 shadow-sm" style="max-height: 140px; object-fit: cover;">
                        </div>
                        <label for="image_upload" class="form-label fw-semibold">Ganti File Gambar</label>
                        <input type="file" name="image_upload" id="image_upload" class="form-control @error('image_upload') is-invalid @enderror" accept="image/*">
                        <small class="text-muted">Biarkan kosong jika tidak ingin mengubah file gambar.</small>
                        @error('image_upload')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="image_url" class="form-label fw-semibold">Atau Update URL Gambar</label>
                        <input type="url" name="image_url" id="image_url" class="form-control @error('image_url') is-invalid @enderror" 
                               value="{{ old('image_url', Str::startsWith($gallery->image_path, 'http') ? $gallery->image_path : '') }}">
                        @error('image_url')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-check form-switch mb-4">
                        <input class="form-check-input" type="checkbox" name="is_published" id="is_published" value="1" {{ old('is_published', $gallery->is_published) ? 'checked' : '' }}>
                        <label class="form-check-label fw-semibold" for="is_published">
                            Tampilkan di Halaman Galeri Publik
                        </label>
                    </div>

                    <div class="d-flex justify-content-end gap-2 pt-3 border-top">
                        <a href="{{ route('admin.galleries.index') }}" class="btn btn-light rounded-pill px-4">Batal</a>
                        <button type="submit" class="btn btn-primary rounded-pill px-4">
                            <i class="bi bi-save me-1"></i> Perbarui Foto
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
