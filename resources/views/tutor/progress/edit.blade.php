@extends('layouts.tutor')

@section('title', 'Edit Milestone Progres Siswa')

@section('content')
<div class="mb-4">
    <a href="{{ route('tutor.progress.index') }}" class="text-decoration-none text-muted small">
        <i class="bi bi-arrow-left me-1"></i> Kembali ke Milestone Siswa
    </a>
    <h3 class="fw-bold mt-2 mb-1">Perbarui Progres Belajar Siswa</h3>
    <p class="text-muted mb-0">Perbarui persentase penguasaan kompetensi anak <strong>{{ $progress->student->full_name ?? '-' }}</strong>.</p>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body p-4">
                <form action="{{ route('tutor.progress.update', $progress->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nama Siswa</label>
                        <input type="text" class="form-control bg-light" value="{{ $progress->student->full_name ?? '-' }} ({{ $progress->student->registration_number ?? '-' }})" readonly>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label for="category" class="form-label fw-semibold">Kategori Kemampuan <span class="text-danger">*</span></label>
                            <select name="category" id="category" class="form-select @error('category') is-invalid @enderror" required>
                                @foreach(['Membaca', 'Menulis', 'Berhitung', 'Kemandirian & Karakter', 'Bahasa Inggris'] as $cat)
                                    <option value="{{ $cat }}" {{ old('category', $progress->category) === $cat ? 'selected' : '' }}>{{ $cat }}</option>
                                @endforeach
                            </select>
                            @error('category')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="status" class="form-label fw-semibold">Status Capaian <span class="text-danger">*</span></label>
                            <select name="status" id="status" class="form-select @error('status') is-invalid @enderror" required>
                                <option value="belum" {{ old('status', $progress->status) === 'belum' ? 'selected' : '' }}>Belum Dimulai</option>
                                <option value="proses" {{ old('status', $progress->status) === 'proses' ? 'selected' : '' }}>Dalam Proses Berlatih</option>
                                <option value="tercapai" {{ old('status', $progress->status) === 'tercapai' ? 'selected' : '' }}>Tercapai / Dikuasai Mandiri</option>
                            </select>
                            @error('status')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="milestone_name" class="form-label fw-semibold">Nama Milestone / Kompetensi <span class="text-danger">*</span></label>
                        <input type="text" name="milestone_name" id="milestone_name" class="form-control @error('milestone_name') is-invalid @enderror" 
                               value="{{ old('milestone_name', $progress->milestone_name) }}" required>
                        @error('milestone_name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="percentage" class="form-label fw-semibold">Persentase Penguasaan (0 - 100%) <span class="text-danger">*</span></label>
                        <input type="number" name="percentage" id="percentage" class="form-control @error('percentage') is-invalid @enderror" 
                               value="{{ old('percentage', $progress->percentage) }}" min="0" max="100" required>
                        @error('percentage')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="notes" class="form-label fw-semibold">Catatan Evaluasi / Observasi</label>
                        <textarea name="notes" id="notes" rows="3" class="form-control @error('notes') is-invalid @enderror">{{ old('notes', $progress->notes) }}</textarea>
                        @error('notes')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex justify-content-end gap-2 pt-3 border-top">
                        <a href="{{ route('tutor.progress.index') }}" class="btn btn-light rounded-pill px-4">Batal</a>
                        <button type="submit" class="btn btn-primary rounded-pill px-4">
                            <i class="bi bi-save me-1"></i> Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
