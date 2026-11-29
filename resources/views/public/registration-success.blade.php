@extends('layouts.public')

@section('title', 'Pendaftaran Berhasil - ' . $student->registration_number)

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="bimba-card border-0 shadow-lg overflow-hidden">
                <!-- Header Card (Figma Match: Dark Blue + Yellow Accent) -->
                <div class="p-4 p-md-5 text-center text-white" style="background: linear-gradient(135deg, var(--bb-dark-blue) 0%, #005F87 100%);">
                    <div class="d-inline-flex align-items-center justify-content-center rounded-circle mb-3 shadow" style="width: 72px; height: 72px; background-color: #FFFFFF; color: #10B981;">
                        <i class="bi bi-check-lg fs-1 fw-bold"></i>
                    </div>
                    <h3 class="fw-extrabold mb-1">Formulir Pendaftaran Berhasil Dikirim!</h3>
                    <p class="text-white-50 small mb-3">Terima kasih telah mempercayakan pendidikan putra-putri Anda bersama BIMBA BRAVO Digital.</p>

                    <div class="bg-white text-dark p-3 rounded-pill d-inline-block shadow-sm px-4">
                        <span class="small text-muted me-2">NOMOR REGISTRASI:</span>
                        <strong class="fs-5" style="color: var(--bb-blue); letter-spacing: 1px;">{{ $student->registration_number }}</strong>
                    </div>
                </div>

                <div class="card-body p-4 p-md-5">
                    <!-- Status Alert -->
                    <div class="p-3 rounded-4 d-flex align-items-center gap-3 mb-4" style="background-color: var(--bb-light-orange); border: 1.5px solid rgba(255, 138, 0, 0.3);">
                        <i class="bi bi-clock-history fs-3" style="color: var(--bb-orange);"></i>
                        <div>
                            <div class="fw-bold" style="color: var(--bb-text-primary);">Status Pendaftaran: Menunggu Verifikasi & Pembayaran</div>
                            <small style="color: var(--bb-text-secondary);">Tim akademik BIMBA BRAVO sedang memeriksa kesesuaian jadwal bimbingan dan kelompok belajar calon siswa.</small>
                        </div>
                    </div>

                    <!-- Ringkasan Data -->
                    <h5 class="fw-bold mb-3" style="color: var(--bb-text-primary);"><i class="bi bi-person-lines-fill me-2" style="color: var(--bb-blue);"></i> Ringkasan Pendaftaran Calon Siswa</h5>
                    <div class="p-4 rounded-4 mb-4" style="background-color: var(--bb-extra-light); border: 1px solid var(--bb-border);">
                        <div class="row g-3">
                            <div class="col-sm-6">
                                <span class="small text-muted d-block">Nama Lengkap Siswa:</span>
                                <strong style="color: var(--bb-text-primary);">{{ $student->full_name }} ({{ $student->nickname ?: '-' }})</strong>
                            </div>
                            <div class="col-sm-6">
                                <span class="small text-muted d-block">Program Pilihan:</span>
                                <strong style="color: var(--bb-blue);">{{ $student->program->name }}</strong>
                            </div>
                            <div class="col-sm-6">
                                <span class="small text-muted d-block">Orang Tua / Wali:</span>
                                <span style="color: var(--bb-text-primary);">{{ $student->parent->name }} ({{ $student->parent->phone }})</span>
                            </div>
                            <div class="col-sm-6">
                                <span class="small text-muted d-block">Mode Bimbingan:</span>
                                <span class="badge-bimba-blue">{{ $student->learning_mode === 'offline' ? 'Tatap Muka di Bimbel' : 'Online Zoom' }}</span>
                            </div>
                        </div>
                    </div>

                    <!-- Info Tagihan Pendaftaran & QRIS -->
                    @if($invoice)
                        <div class="p-4 rounded-4 mb-4" style="background-color: var(--bb-light-blue); border: 1.5px solid rgba(0, 150, 199, 0.3);">
                            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
                                <div>
                                    <h6 class="fw-bold mb-1" style="color: var(--bb-text-primary);">Tagihan Biaya Pendaftaran</h6>
                                    <small class="text-muted">Nomor Tagihan: {{ $invoice->invoice_number }}</small>
                                </div>
                                <div class="text-end">
                                    <span class="fs-4 fw-extrabold" style="color: var(--bb-blue);">Rp {{ number_format($invoice->amount, 0, ',', '.') }}</span>
                                    <div>{!! $invoice->status_badge !!}</div>
                                </div>
                            </div>

                            @if($invoice->status !== 'paid')
                                <p class="small mb-3" style="color: var(--bb-text-secondary);">
                                    Selesaikan biaya pendaftaran untuk mengaktifkan status siswa dan mengamankan kuota kelompok belajar pilihan Anda.
                                </p>
                                <a href="{{ route('payment.show', $invoice->invoice_number) }}" class="btn btn-bimba-primary py-2 fw-bold d-inline-flex align-items-center justify-content-center gap-2">
                                    <i class="bi bi-qr-code-scan fs-5"></i> Bayar Sekarang Melalui QRIS Dinamis
                                </a>
                            @else
                                <div class="text-success small fw-bold">
                                    <i class="bi bi-check-circle-fill me-1"></i> Biaya pendaftaran telah lunas!
                                </div>
                            @endif
                        </div>
                    @endif

                    <!-- Informasi Akun Login Orang Tua -->
                    <div class="p-3 rounded-4 mb-4" style="background-color: #FFFFFF; border: 1.5px solid var(--bb-border);">
                        <h6 class="fw-bold mb-2" style="color: var(--bb-text-primary);"><i class="bi bi-key-fill me-1" style="color: var(--bb-orange);"></i> Akses Portal Orang Tua Telah Dibuat:</h6>
                        <p class="small mb-2" style="color: var(--bb-text-secondary);">
                            Gunakan akun berikut untuk login ke <strong>Portal Orang Tua</strong> dan memantau jadwal, absensi, serta perkembangan belajar ananda:
                        </p>
                        <ul class="list-unstyled small mb-0 font-monospace">
                            <li><strong>Email:</strong> {{ $student->parent->email }}</li>
                            <li>Gunakan kata sandi yang Anda buat saat mendaftar akun.</li>
                        </ul>
                    </div>

                    @include('partials.registration-whatsapp', ['student' => $student])
                    <div class="d-flex justify-content-center gap-3 flex-wrap">
                        <a href="{{ route('login') }}" class="btn btn-bimba-secondary px-4">
                            <i class="bi bi-box-arrow-in-right"></i> Masuk ke Portal Orang Tua
                        </a>
                        <a href="{{ route('home') }}" class="btn btn-bimba-outline-blue px-4">
                            <i class="bi bi-house"></i> Kembali ke Beranda
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
