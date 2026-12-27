@extends('layouts.admin')

@section('title', 'Tambah Produk Baru')

@section('content')
<div class="mb-4">
    <a href="{{ route('admin.products.index') }}" class="text-decoration-none text-muted small">
        <i class="bi bi-arrow-left me-1"></i> Kembali ke Daftar Produk
    </a>
    <h3 class="fw-bold mt-2 mb-1">Tambah Produk & Modul</h3>
    <p class="text-muted mb-0">Lengkapi formulir untuk menambahkan modul, buku latihan, atau perlengkapan belajar.</p>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body p-4">
                <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="mb-3">
                        <label for="name" class="form-label fw-semibold">Nama Produk / Modul <span class="text-danger">*</span></label>
                        <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror" 
                               placeholder="Contoh: Paket Modul Calistung Ceria Jilid 1 & 2" value="{{ old('name') }}" required>
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label for="category" class="form-label fw-semibold">Kategori <span class="text-danger">*</span></label>
                            <select name="category" id="category" class="form-select @error('category') is-invalid @enderror" required>
                                <option value="Buku Modul" {{ old('category') === 'Buku Modul' ? 'selected' : '' }}>Buku Modul</option>
                                <option value="Lembar Kerja" {{ old('category') === 'Lembar Kerja' ? 'selected' : '' }}>Lembar Kerja (Worksheet)</option>
                                <option value="Alat Peraga" {{ old('category') === 'Alat Peraga' ? 'selected' : '' }}>Alat Peraga Edukatif</option>
                                <option value="Seragam & Merchandise" {{ old('category') === 'Seragam & Merchandise' ? 'selected' : '' }}>Seragam & Merchandise</option>
                                <option value="Lainnya" {{ old('category') === 'Lainnya' ? 'selected' : '' }}>Lainnya</option>
                            </select>
                            @error('category')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-3">
                            <label for="price" class="form-label fw-semibold">Harga (Rp) <span class="text-danger">*</span></label>
                            <input type="number" name="price" id="price" class="form-control @error('price') is-invalid @enderror" 
                                   placeholder="Belum dikonfirmasi" value="{{ old('price') }}" min="0">
                            @error('price')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-3">
                            <label for="stock" class="form-label fw-semibold">Stok <span class="text-danger">*</span></label>
                            <input type="number" name="stock" id="stock" class="form-control @error('stock') is-invalid @enderror" 
                                   placeholder="Belum dikonfirmasi" value="{{ old('stock') }}" min="0">
                            @error('stock')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label fw-semibold">Deskripsi Lengkap <span class="text-danger">*</span></label>
                        <textarea name="description" id="description" rows="4" class="form-control @error('description') is-invalid @enderror" 
                                  placeholder="Jelaskan isi buku, manfaat untuk anak, jumlah halaman, dan spesifikasi produk..." required>{{ old('description') }}</textarea>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="image_upload" class="form-label fw-semibold">Upload Foto Produk (Opsional)</label>
                        <input type="file" name="image_upload" id="image_upload" class="form-control @error('image_upload') is-invalid @enderror" accept="image/*">
                        <small class="text-muted">Format: JPG, PNG, WEBP. Maks: 2MB.</small>
                        @error('image_upload')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-check form-switch mb-4">
                        <input class="form-check-input" type="checkbox" name="is_active" id="is_active" value="1" {{ old('is_active', '1') ? 'checked' : '' }}>
                        <label class="form-check-label fw-semibold" for="is_active">
                            Tampilkan di Katalog Publik
                        </label>
                    </div>

                    <div class="d-flex justify-content-end gap-2 pt-3 border-top">
                        <a href="{{ route('admin.products.index') }}" class="btn btn-light rounded-pill px-4">Batal</a>
                        <button type="submit" class="btn btn-primary rounded-pill px-4">
                            <i class="bi bi-save me-1"></i> Simpan Produk
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
