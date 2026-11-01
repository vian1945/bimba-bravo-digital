@extends('layouts.public')

@section('title', 'Pembayaran QRIS Dinamis - ' . $invoice->invoice_number)

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8 col-md-10">

            @if($invoice->status === 'paid')
                <!-- PAID STATUS CARD -->
                <div class="bimba-card border-0 shadow-lg overflow-hidden mb-4">
                    <div class="p-4 text-center text-white" style="background: linear-gradient(135deg, #10B981 0%, #059669 100%);">
                        <div class="d-inline-flex align-items-center justify-content-center bg-white text-success rounded-circle mb-3 shadow" style="width: 64px; height: 64px;">
                            <i class="bi bi-check-lg fs-1 fw-bold"></i>
                        </div>
                        <h4 class="fw-bold mb-1">Pembayaran Berhasil!</h4>
                        <p class="mb-0 text-white-50">Transaksi Anda telah diverifikasi secara resmi.</p>
                    </div>

                    <div class="card-body p-4 p-md-5">
                        <div class="row g-3 mb-4">
                            <div class="col-sm-6">
                                <span class="text-secondary small">Nomor Tagihan:</span>
                                <div class="fw-bold fs-6" style="color: var(--bb-text-primary);">{{ $invoice->invoice_number }}</div>
                            </div>
                            <div class="col-sm-6">
                                <span class="text-secondary small">Waktu Pelunasan:</span>
                                <div class="fw-bold fs-6" style="color: var(--bb-text-primary);">{{ $invoice->paid_at ? $invoice->paid_at->format('d M Y H:i:s') : '-' }} WIB</div>
                            </div>
                            <div class="col-sm-6">
                                <span class="text-secondary small">Peruntukan:</span>
                                <div class="fw-bold" style="color: var(--bb-text-primary);">{{ $invoice->title }}</div>
                            </div>
                            <div class="col-sm-6">
                                <span class="text-secondary small">Total Dibayar:</span>
                                <div class="fw-extrabold text-success fs-5">Rp {{ number_format($invoice->amount, 0, ',', '.') }}</div>
                            </div>
                            @if($invoice->student)
                                <div class="col-12">
                                    <div class="p-3 rounded-4 mb-0 small" style="background-color: var(--bb-light-blue); border: 1px solid rgba(0, 150, 199, 0.3);">
                                        <i class="bi bi-person-check-fill me-1" style="color: var(--bb-blue);"></i> Data akademik siswa <strong>{{ $invoice->student->full_name }}</strong> kini berstatus <span class="badge-bimba-blue">{{ strtoupper($invoice->student->status) }}</span> di sistem BIMBA BRAVO.
                                    </div>
                                </div>
                            @endif
                        </div>

                        <div class="d-flex flex-wrap gap-2 justify-content-center">
                            @if(Auth::check() && Auth::user()->isParent())
                                <a href="{{ route('parent.dashboard') }}" class="btn btn-bimba-secondary px-4">
                                    <i class="bi bi-speedometer2"></i> Buka Portal Siswa
                                </a>
                                <a href="{{ route('parent.invoices') }}" class="btn btn-bimba-outline-blue px-4">
                                    <i class="bi bi-receipt"></i> Daftar Tagihan
                                </a>
                            @else
                                <a href="{{ route('login') }}" class="btn btn-bimba-secondary px-4">
                                    <i class="bi bi-box-arrow-in-right"></i> Masuk ke Portal Siswa
                                </a>
                                <a href="{{ route('home') }}" class="btn btn-bimba-outline-blue px-4">
                                    <i class="bi bi-house"></i> Kembali ke Beranda
                                </a>
                            @endif
                        </div>
                    </div>
                </div>

            @else
                <!-- UNPAID / PENDING QRIS CARD -->
                <div class="bimba-card border-0 shadow-lg overflow-hidden mb-4">
                    <div class="p-4 text-white text-center" style="background: linear-gradient(135deg, var(--bb-dark-blue) 0%, #005F87 100%);">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="badge-bimba-yellow">QRIS DINAMIS</span>
                            <span class="small text-white-50"><i class="bi bi-shield-check me-1"></i> Pembayaran Aman</span>
                        </div>
                        <h4 class="fw-bold mb-1">Selesaikan Pembayaran</h4>
                        <p class="small text-white-50 mb-0">Scan kode QRIS di bawah ini menggunakan aplikasi mobile banking atau e-wallet apa saja</p>
                    </div>

                    <div class="card-body p-4 p-md-5">
                        <div class="row align-items-center g-4">
                            <!-- QR Code Column -->
                            <div class="col-md-6 text-center">
                                <div class="p-3 bg-white border rounded-4 d-inline-block shadow-sm">
                                    <!-- QRIS Logo Header -->
                                    <div class="d-flex align-items-center justify-content-between px-2 mb-2" style="border-bottom: 2px solid #dc2626;">
                                        <span class="fw-black text-danger fs-5" style="letter-spacing: 1px;">QRIS</span>
                                        <span class="small text-muted" style="font-size: 0.68rem;">GPN INDONESIA</span>
                                    </div>

                                    <!-- QR Image -->
                                    @if($invoice->qr_image_url)
                                        <img src="{{ $invoice->qr_image_url }}" alt="QRIS Dinamis Midtrans" class="img-fluid rounded" style="width: 250px; height: 250px; object-fit: contain;">
                                    @else
                                        <div class="d-flex align-items-center justify-content-center bg-light rounded" style="width: 250px; height: 250px;">
                                            <div class="spinner-border text-primary" role="status"></div>
                                        </div>
                                    @endif

                                    <!-- QR Footer Info -->
                                    <div class="mt-2 text-center">
                                        <div class="fw-bold small" style="color: var(--bb-text-primary);">BIMBA BRAVO INDONESIA</div>
                                        <div class="text-muted" style="font-size: 0.68rem;">NMID: ID1020261199880</div>
                                    </div>
                                </div>

                                <div class="mt-3">
                                    <div class="small text-muted mb-1"><i class="bi bi-clock-history me-1" style="color: var(--bb-orange);"></i> Batas Waktu Pembayaran:</div>
                                    <div id="countdownTimer" class="fw-bold text-danger fs-5">29:59</div>
                                </div>
                            </div>

                            <!-- Invoice Details Column -->
                            <div class="col-md-6">
                                <div class="p-4 rounded-4" style="background-color: var(--bb-extra-light); border: 1px solid var(--bb-border);">
                                    <div class="text-secondary small">Total Tagihan:</div>
                                    <h3 class="fw-extrabold mb-3" style="color: var(--bb-blue);">
                                        Rp {{ number_format($invoice->amount, 0, ',', '.') }}
                                    </h3>

                                    <ul class="list-unstyled small mb-3 d-flex flex-column gap-2">
                                        <li class="d-flex justify-content-between border-bottom pb-2">
                                            <span class="text-muted">Nomor Tagihan:</span>
                                            <span class="fw-bold" style="color: var(--bb-text-primary);">{{ $invoice->invoice_number }}</span>
                                        </li>
                                        <li class="d-flex justify-content-between border-bottom pb-2">
                                            <span class="text-muted">Jenis:</span>
                                            <span class="badge-bimba-blue">{{ strtoupper($invoice->type) }}</span>
                                        </li>
                                        <li class="d-flex justify-content-between border-bottom pb-2">
                                            <span class="text-muted">Uraian:</span>
                                            <span class="fw-semibold text-end text-truncate" style="max-width: 170px; color: var(--bb-text-primary);">{{ $invoice->title }}</span>
                                        </li>
                                        @if($invoice->student)
                                            <li class="d-flex justify-content-between border-bottom pb-2">
                                                <span class="text-muted">Nama Siswa:</span>
                                                <span class="fw-bold" style="color: var(--bb-blue);">{{ $invoice->student->full_name }}</span>
                                            </li>
                                        @endif
                                        <li class="d-flex justify-content-between">
                                            <span class="text-muted">Status:</span>
                                            <span>{!! $invoice->status_badge !!}</span>
                                        </li>
                                    </ul>

                                    <div class="small text-muted">
                                        <i class="bi bi-info-circle me-1" style="color: var(--bb-blue);"></i> Sistem secara otomatis mendeteksi ketika pembayaran telah diterima tanpa perlu konfirmasi manual.
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Sandbox Simulator Helper -->
                        @if($isSimulation || config('midtrans.simulation_mode', true))
                            <div class="p-3 rounded-4 mt-4 d-flex align-items-center justify-content-between flex-wrap gap-3" style="background-color: var(--bb-light-orange); border: 1.5px solid rgba(255, 138, 0, 0.3);">
                                <div>
                                    <div class="fw-bold" style="color: var(--bb-text-primary);"><i class="bi bi-sliders2 me-1" style="color: var(--bb-orange);"></i> Mode Simulasi Pembayaran</div>
                                    <small style="color: var(--bb-text-secondary);">Anda dapat menguji alur webhook dan pembayaran sukses secara instan tanpa biaya:</small>
                                </div>
                                <form action="{{ route('payment.simulate', $invoice->invoice_number) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="btn btn-bimba-primary btn-sm">
                                        <i class="bi bi-lightning-charge-fill"></i> Simulasi Bayar QRIS Sekarang
                                    </button>
                                </form>
                            </div>
                        @endif

                        <!-- Cara Pembayaran Accordion -->
                        <div class="mt-4 pt-3 border-top">
                            <h6 class="fw-bold mb-3" style="color: var(--bb-text-primary);"><i class="bi bi-question-circle me-1" style="color: var(--bb-blue);"></i> Panduan Cara Pembayaran QRIS:</h6>
                            <div class="accordion" id="qrisGuide">
                                <div class="accordion-item border rounded-3 mb-2 overflow-hidden">
                                    <h2 class="accordion-header">
                                        <button class="accordion-button collapsed py-2 small fw-semibold" type="button" data-bs-toggle="collapse" data-bs-target="#guideEwallet">
                                            Melalui GoPay, OVO, DANA, atau ShopeePay
                                        </button>
                                    </h2>
                                    <div id="guideEwallet" class="accordion-collapse collapse" data-bs-parent="#qrisGuide">
                                        <div class="accordion-body small text-secondary">
                                            1. Buka aplikasi e-wallet pilihan Anda.<br>
                                            2. Pilih menu <strong>Scan / Bayar</strong>.<br>
                                            3. Arahkan kamera ke kode QRIS di atas.<br>
                                            4. Pastikan nama merchant adalah <strong>BIMBA BRAVO INDONESIA</strong> dan nominal tepat Rp {{ number_format($invoice->amount, 0, ',', '.') }}.<br>
                                            5. Konfirmasi pembayaran dan masukkan PIN Anda.
                                        </div>
                                    </div>
                                </div>

                                <div class="accordion-item border rounded-3 overflow-hidden">
                                    <h2 class="accordion-header">
                                        <button class="accordion-button collapsed py-2 small fw-semibold" type="button" data-bs-toggle="collapse" data-bs-target="#guideMbanking">
                                            Melalui Mobile Banking (BCA, Mandiri, BRI, BNI, BSI)
                                        </button>
                                    </h2>
                                    <div id="guideMbanking" class="accordion-collapse collapse" data-bs-parent="#qrisGuide">
                                        <div class="accordion-body small text-secondary">
                                            1. Buka aplikasi mobile banking Anda (misal BCA mobile, Livin by Mandiri, BRImo).<br>
                                            2. Pilih menu <strong>QRIS</strong>.<br>
                                            3. Scan kode QRIS di atas.<br>
                                            4. Periksa nominal pembayaran dan selesaikan transaksi.
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            @endif

        </div>
    </div>
</div>
@endsection

@section('scripts')
@if($invoice->status !== 'paid')
<script>
    // 1. Real-time Status Polling (Checks every 4 seconds)
    const checkUrl = "{{ route('payment.status', $invoice->invoice_number) }}";
    const poller = setInterval(function() {
        fetch(checkUrl)
            .then(res => res.json())
            .then(data => {
                if (data.is_paid) {
                    clearInterval(poller);
                    window.location.reload();
                }
            })
            .catch(err => console.log('Polling status...', err));
    }, 4000);

    // 2. Expiry Countdown (30 minutes)
    let totalSeconds = 30 * 60;
    const timerElem = document.getElementById('countdownTimer');
    const countdown = setInterval(function() {
        totalSeconds--;
        if (totalSeconds <= 0) {
            clearInterval(countdown);
            if (timerElem) timerElem.innerText = "KEDALUWARSA";
            return;
        }
        let mins = Math.floor(totalSeconds / 60);
        let secs = totalSeconds % 60;
        if (timerElem) {
            timerElem.innerText = `${mins.toString().padStart(2, '0')}:${secs.toString().padStart(2, '0')}`;
        }
    }, 1000);
</script>
@endif
@endsection
