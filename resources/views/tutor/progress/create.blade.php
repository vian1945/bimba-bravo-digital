@extends('layouts.tutor')

@section('title', 'Catat Milestone Progres Siswa')

@section('content')
<div class="mb-4">
    <a href="{{ route('tutor.progress.index') }}" class="text-decoration-none text-muted small">
        <i class="bi bi-arrow-left me-1"></i> Kembali ke Milestone Siswa
    </a>
    <h3 class="fw-bold mt-2 mb-1">Catat Milestone Perkembangan Baru</h3>
    <p class="text-muted mb-0">Dokumentasikan pencapaian kemampuan membaca, menulis, berhitung, atau karakter anak.</p>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body p-4">
                <form action="{{ route('tutor.progress.store') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label for="student_id" class="form-label fw-semibold">Pilih Siswa <span class="text-danger">*</span></label>
                        <select name="student_id" id="student_id" class="form-select @error('student_id') is-invalid @enderror" required>
                            <option value="">-- Pilih Siswa --</option>
                            @foreach($students as $st)
                                <option value="{{ $st->id }}" {{ old('student_id') == $st->id ? 'selected' : '' }}>
                                    {{ $st->full_name }} ({{ $st->registration_number }}) - {{ $st->program->name ?? 'Program' }}
                                </option>
                            @endforeach
                        </select>
                        @error('student_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label for="category" class="form-label fw-semibold">Kategori Kemampuan <span class="text-danger">*</span></label>
                            <select name="category" id="category" class="form-select @error('category') is-invalid @enderror" required>
                                <option value="Membaca" {{ old('category') === 'Membaca' ? 'selected' : '' }}>Membaca (Fonik & Kata)</option>
                                <option value="Menulis" {{ old('category') === 'Menulis' ? 'selected' : '' }}>Menulis (Motorik Halus & Dikte)</option>
                                <option value="Berhitung" {{ old('category') === 'Berhitung' ? 'selected' : '' }}>Berhitung (Angka & Logika Dasar)</option>
                                <option value="Kemandirian & Karakter" {{ old('category') === 'Kemandirian & Karakter' ? 'selected' : '' }}>Kemandirian & Karakter Belajar</option>
                                <option value="Bahasa Inggris" {{ old('category') === 'Bahasa Inggris' ? 'selected' : '' }}>Bahasa Inggris Dasar</option>
                            </select>
                            @error('category')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="status" class="form-label fw-semibold">Status Capaian <span class="text-danger">*</span></label>
                            <select name="status" id="status" class="form-select @error('status') is-invalid @enderror" required>
                                <option value="belum" {{ old('status') === 'belum' ? 'selected' : '' }}>Belum Dimulai</option>
                                <option value="proses" {{ old('status', 'proses') === 'proses' ? 'selected' : '' }}>Dalam Proses Berlatih</option>
                                <option value="tercapai" {{ old('status') === 'tercapai' ? 'selected' : '' }}>Tercapai / Dikuasai Mandiri</option>
                            </select>
                            @error('status')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="milestone_name" class="form-label fw-semibold">Nama Milestone / Kompetensi <span class="text-danger">*</span></label>
                        <input type="text" name="milestone_name" id="milestone_name" class="form-control @error('milestone_name') is-invalid @enderror" 
                               placeholder="Contoh: Mengenal dan membaca suku kata ba, bi, bu, be, bo tanpa mengeja" value="{{ old('milestone_name') }}" required>
                        @error('milestone_name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="percentage" class="form-label fw-semibold">Persentase Penguasaan (0 - 100%) <span class="text-danger">*</span></label>
                        <input type="number" name="percentage" id="percentage" class="form-control @error('percentage') is-invalid @enderror" 
                               placeholder="Contoh: 85" value="{{ old('percentage', 50) }}" min="0" max="100" required>
                        @error('percentage')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="notes" class="form-label fw-semibold">Catatan Evaluasi / Observasi Tutor</label>
                        <textarea name="notes" id="notes" rows="3" class="form-control @error('notes') is-invalid @enderror" 
                                  placeholder="Catat bagaimana respon anak, kesulitan yang dihadapi, atau trik belajar yang efektif...">{{ old('notes') }}</textarea>
                        @error('notes')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex justify-content-end gap-2 pt-3 border-top">
                        <a href="{{ route('tutor.progress.index') }}" class="btn btn-light rounded-pill px-4">Batal</a>
                        <button type="submit" class="btn btn-primary rounded-pill px-4">
                            <i class="bi bi-save me-1"></i> Simpan Milestone
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
