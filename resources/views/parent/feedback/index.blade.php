@extends('layouts.parent')

@section('title', 'Kritik & Saran')

@section('content')
<div class="mb-4">
    <h3 class="fw-bold mb-1"><i class="bi bi-chat-heart text-danger me-2"></i>Kritik, Saran & Masukan Orang Tua</h3>
    <p class="text-muted mb-0">Sampaikan masukan, apresiasi, atau saran perbaikan layanan kepada manajemen BIMBA BRAVO Digital.</p>
</div>

<div class="row g-4">
    <div class="col-lg-5">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-header bg-white border-0 pt-4 px-4 pb-0">
                <h5 class="fw-bold text-dark mb-0">Kirim Masukan Baru</h5>
            </div>
            <div class="card-body p-4">
                <form action="{{ route('parent.feedback.store') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label for="category" class="form-label fw-semibold">Kategori Masukan <span class="text-danger">*</span></label>
                        <select name="category" id="category" class="form-select @error('category') is-invalid @enderror" required>
                            <option value="Kualitas Bimbingan" {{ old('category') === 'Kualitas Bimbingan' ? 'selected' : '' }}>Kualitas Pembelajaran & Tutor</option>
                            <option value="Fasilitas & Ruangan" {{ old('category') === 'Fasilitas & Ruangan' ? 'selected' : '' }}>Fasilitas Ruang Belajar & Alat Peraga</option>
                            <option value="Pelayanan Administrasi" {{ old('category') === 'Pelayanan Administrasi' ? 'selected' : '' }}>Pelayanan Administrasi & Pembayaran</option>
                            <option value="Apresiasi & Testimoni" {{ old('category') === 'Apresiasi & Testimoni' ? 'selected' : '' }}>Apresiasi / Ucapan Terima Kasih</option>
                            <option value="Lainnya" {{ old('category') === 'Lainnya' ? 'selected' : '' }}>Lainnya</option>
                        </select>
                        @error('category')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="subject" class="form-label fw-semibold">Subjek / Judul Pesan <span class="text-danger">*</span></label>
                        <input type="text" name="subject" id="subject" class="form-control @error('subject') is-invalid @enderror" 
                               placeholder="Contoh: Sangat puas dengan metode membaca Bu Anita" value="{{ old('subject') }}" required>
                        @error('subject')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="message" class="form-label fw-semibold">Isi Kritik / Saran / Pertanyaan <span class="text-danger">*</span></label>
                        <textarea name="message" id="message" rows="5" class="form-control @error('message') is-invalid @enderror" 
                                  placeholder="Tuliskan pengalaman atau saran Anda dengan jelas dan santun..." required>{{ old('message') }}</textarea>
                        @error('message')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <button type="submit" class="btn btn-primary w-100 rounded-pill py-2 shadow-sm">
                        <i class="bi bi-send-fill me-1"></i> Kirim Masukan Sekarang
                    </button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-7">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-header bg-white border-0 pt-4 px-4 pb-2">
                <h5 class="fw-bold text-dark mb-0"><i class="bi bi-clock-history text-primary me-2"></i>Riwayat Masukan & Respon Manajemen</h5>
            </div>
            <div class="card-body p-4 pt-2">
                @forelse($feedbacks as $fb)
                <div class="p-3 mb-3 border rounded-3 bg-light">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <span class="badge bg-primary-subtle text-primary">{{ $fb->category }}</span>
                        <small class="text-muted">{{ $fb->created_at->format('d M Y, H:i') }}</small>
                    </div>
                    <h6 class="fw-bold text-dark mb-2">{{ $fb->subject }}</h6>
                    <p class="small text-secondary mb-2">{{ $fb->message }}</p>

                    @if($fb->admin_reply)
                        <div class="p-3 bg-white border-start border-4 border-success rounded-end mt-2">
                            <div class="d-flex align-items-center gap-1 small fw-bold text-success mb-1">
                                <i class="bi bi-reply-fill"></i> Respon Manajemen BIMBA BRAVO:
                            </div>
                            <small class="text-dark">{{ $fb->admin_reply }}</small>
                            <div class="small text-muted mt-1 fst-italic">
                                Ditindaklanjuti pada {{ $fb->replied_at ? $fb->replied_at->format('d M Y') : '' }}
                            </div>
                        </div>
                    @else
                        <span class="badge bg-warning-subtle text-dark border border-warning-subtle small mt-1">
                            <i class="bi bi-hourglass-split me-1"></i> Sedang Ditinjau Admin
                        </span>
                    @endif
                </div>
                @empty
                <div class="text-center py-5">
                    <i class="bi bi-chat-left-dots text-muted fs-1 d-block mb-2"></i>
                    <h6 class="fw-semibold text-dark">Belum ada riwayat masukan</h6>
                    <p class="text-muted small mb-0">Masukan Anda sangat berarti bagi kemajuan mutu pendidikan anak di BIMBA BRAVO.</p>
                </div>
                @endforelse
            </div>
            @if($feedbacks->hasPages())
            <div class="card-footer bg-white border-0 py-3">
                {{ $feedbacks->links() }}
            </div>
            @endif
        </div>
    </div>
</div>
@endsection
