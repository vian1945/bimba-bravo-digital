@extends('layouts.admin')

@section('title', 'Tindak Lanjut Kritik & Saran')

@section('content')
<div class="mb-4">
    <a href="{{ route('admin.feedback.index') }}" class="text-decoration-none text-muted small">
        <i class="bi bi-arrow-left me-1"></i> Kembali ke Daftar Masukan
    </a>
    <h3 class="fw-bold mt-2 mb-1">Tindak Lanjut Kritik & Saran</h3>
    <p class="text-muted mb-0">Baca pesan lengkap dari pengguna dan berikan tanggapan resmi manajemen.</p>
</div>

<div class="row">
    <div class="col-lg-7">
        <div class="card border-0 shadow-sm rounded-4 mb-4">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-3 py-2 rounded-pill">
                        Kategori: {{ $feedback->category }}
                    </span>
                    <span class="text-muted small">
                        <i class="bi bi-clock me-1"></i> {{ $feedback->created_at->format('d M Y, H:i') }} WIB
                    </span>
                </div>

                <h4 class="fw-bold text-dark mb-3">{{ $feedback->subject }}</h4>

                <div class="p-3 bg-light rounded-3 text-secondary lh-lg mb-4">
                    {!! nl2br(e($feedback->message)) !!}
                </div>

                <hr class="text-muted opacity-25">

                <h6 class="fw-bold text-dark mb-3">Data Pengirim</h6>
                <div class="row g-2">
                    <div class="col-sm-4 text-muted small">Nama Pengirim:</div>
                    <div class="col-sm-8 fw-semibold text-dark">{{ $feedback->name }}</div>

                    <div class="col-sm-4 text-muted small">Alamat Email:</div>
                    <div class="col-sm-8"><a href="mailto:{{ $feedback->email }}" class="text-decoration-none">{{ $feedback->email }}</a></div>

                    <div class="col-sm-4 text-muted small">No. WhatsApp / HP:</div>
                    <div class="col-sm-8">
                        @if($feedback->phone)
                            <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $feedback->phone) }}" target="_blank" class="text-decoration-none text-success">
                                <i class="bi bi-whatsapp me-1"></i> {{ $feedback->phone }} (Hubungi WA)
                            </a>
                        @else
                            <span class="text-muted">-</span>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body p-4">
                <h5 class="fw-bold text-dark mb-3"><i class="bi bi-reply-fill text-primary me-2"></i>Tanggapan & Status</h5>

                <form action="{{ route('admin.feedback.reply', $feedback->id) }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label for="status" class="form-label fw-semibold">Status Penanganan</label>
                        <select name="status" id="status" class="form-select @error('status') is-invalid @enderror" required>
                            <option value="baru" {{ old('status', $feedback->status) === 'baru' ? 'selected' : '' }}>Baru Masuk</option>
                            <option value="diproses" {{ old('status', $feedback->status) === 'diproses' ? 'selected' : '' }}>Sedang Ditindaklanjuti</option>
                            <option value="selesai" {{ old('status', $feedback->status) === 'selesai' ? 'selected' : '' }}>Selesai / Dituntaskan</option>
                        </select>
                        @error('status')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="admin_reply" class="form-label fw-semibold">Catatan Tindak Lanjut / Balasan Admin</label>
                        <textarea name="admin_reply" id="admin_reply" rows="5" class="form-control @error('admin_reply') is-invalid @enderror" 
                                  placeholder="Tuliskan catatan tindak lanjut internal atau balasan yang disampaikan ke orang tua..." required>{{ old('admin_reply', $feedback->admin_reply) }}</textarea>
                        @error('admin_reply')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    @if($feedback->replied_at)
                        <div class="small text-muted mb-3">
                            <i class="bi bi-check-all text-success me-1"></i> Terakhir direspons: {{ $feedback->replied_at->format('d M Y H:i') }} WIB
                        </div>
                    @endif

                    <button type="submit" class="btn btn-primary w-100 rounded-pill py-2">
                        <i class="bi bi-send-check me-1"></i> Simpan Catatan Tindak Lanjut
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
