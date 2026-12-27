@extends('layouts.admin')

@section('title', 'Detail Tagihan - ' . $invoice->invoice_number)
@section('page_title', 'Rincian Tagihan & Transaksi')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="admin-card">
            <div class="admin-card-header">
                <div>
                    <h5 class="fw-bold mb-0">Invoice: {{ $invoice->invoice_number }}</h5>
                    <small class="text-secondary">Dibuat pada: {{ $invoice->created_at->format('d M Y H:i') }} WIB</small>
                </div>
                <div>
                    {!! $invoice->status_badge !!}
                </div>
            </div>

            <div class="admin-card-body">
                <div class="row g-4 mb-4">
                    <div class="col-md-6">
                        <span class="text-muted small">Pembayar (Orang Tua):</span>
                        <h6 class="fw-bold text-dark mt-1 mb-0">{{ $invoice->user->name ?? '-' }}</h6>
                        <small class="text-secondary">{{ $invoice->user->email }} | {{ $invoice->user->phone ?? '-' }}</small>
                    </div>
                    <div class="col-md-6">
                        <span class="text-muted small">Siswa Terkait:</span>
                        <h6 class="fw-bold text-primary mt-1 mb-0">{{ $invoice->student->full_name ?? ($invoice->product->name ?? '-') }}</h6>
                        <small class="text-secondary">{{ $invoice->program->name ?? '' }}</small>
                    </div>
                    <div class="col-md-6">
                        <span class="text-muted small">Jenis Tagihan:</span>
                        <div class="fw-semibold text-dark mt-1">{{ strtoupper($invoice->type) }} ({{ $invoice->title }})</div>
                    </div>
                    <div class="col-md-6">
                        <span class="text-muted small">Total Nominal:</span>
                        <h3 class="fw-black text-primary mt-1">Rp {{ number_format($invoice->amount, 0, ',', '.') }}</h3>
                    </div>
                    <div class="col-md-6">
                        <span class="text-muted small">Batas Jatuh Tempo:</span>
                        <div class="fw-semibold text-dark">{{ $invoice->due_date->format('d M Y') }}</div>
                    </div>
                    <div class="col-md-6">
                        <span class="text-muted small">Status Pelunasan:</span>
                        <div class="fw-bold {{ $invoice->status === 'paid' ? 'text-success' : 'text-warning' }}">
                            {!! $invoice->status_badge !!}
                        </div>
                    </div>
                </div>

                <!-- Midtrans QRIS Info Section -->
                <div class="p-4 bg-light rounded-4 border mb-4">
                    <h6 class="fw-bold text-dark mb-3"><i class="bi bi-qr-code-scan text-primary me-2"></i> Integrasi Midtrans Snap Sandbox</h6>
                    <div class="row align-items-center">
                        <div class="col-sm-4 text-center">
                            <div class="p-3 bg-white border rounded text-muted small">Snap Sandbox<br>QRIS dan metode lain ditampilkan oleh Midtrans</div>
                        </div>
                        <div class="col-sm-8">
                            <ul class="list-unstyled small d-flex flex-column gap-2 mb-0">
                                <li><strong>Transaction ID:</strong> <span class="font-monospace text-muted">{{ $invoice->midtrans_transaction_id ?: '-' }}</span></li>
                                <li><strong>Metode:</strong> {{ $invoice->payment_method ?: 'Midtrans Snap' }}</li>
                                <li><strong>Mode Sandbox:</strong> <span class="badge bg-warning text-dark">Sandbox API</span></li>
                            </ul>
                            <div class="mt-3">
                                <a href="{{ route('payment.show', $invoice->invoice_number) }}" target="_blank" class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-box-arrow-up-right me-1"></i> Buka Halaman Pembayaran
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Riwayat Transaksi Payment -->
                <h6 class="fw-bold text-dark mb-2">Log Riwayat Pembayaran (Payment Events)</h6>
                <div class="table-responsive mb-4">
                    <table class="table table-bordered table-sm small">
                        <thead class="table-light">
                            <tr>
                                <th>Transaction ID</th>
                                <th>Gross Amount</th>
                                <th>Status</th>
                                <th>Waktu Settlement</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($invoice->payments as $pm)
                                <tr>
                                    <td class="font-monospace">{{ $pm->transaction_id }}</td>
                                    <td>Rp {{ number_format($pm->gross_amount, 0, ',', '.') }}</td>
                                    <td><span class="badge {{ in_array($pm->transaction_status, ['settlement', 'capture']) ? 'bg-success' : 'bg-secondary' }}">{{ $pm->transaction_status }}</span></td>
                                    <td>{{ $pm->settlement_time ? $pm->settlement_time->format('d M Y H:i:s') : '-' }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="4" class="text-center py-2 text-muted">Belum ada catatan konfirmasi pembayaran masuk.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Action Buttons -->
                @if($invoice->status === 'paid' && !in_array($invoice->gateway_status, ['refund', 'partial_refund']))
                    <a href="{{ route('payment.receipt', $invoice->invoice_number) }}" target="_blank" rel="noopener" class="btn btn-outline-primary mb-3">Cetak Struk Pembayaran</a>
                @endif
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <a href="{{ route('admin.invoices.index') }}" class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-left me-1"></i> Kembali ke Daftar Tagihan
                    </a>

                    <div class="d-flex gap-2">
                        @if($invoice->status !== 'paid' && !$invoice->paymentAttempts()->exists() && $invoice->gateway_status !== 'refund')
                            <button type="button" class="btn btn-success fw-bold px-3" data-bs-toggle="modal" data-bs-target="#manualPaidModal">
                                <i class="bi bi-cash-stack me-1"></i> Konfirmasi Pembayaran Kasir (Manual)
                            </button>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Konfirmasi Manual -->
<div class="modal fade" id="manualPaidModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 border-0 shadow">
            <form action="{{ route('admin.invoices.mark-paid', $invoice->id) }}" method="POST">
                @csrf
                <div class="modal-header bg-success text-white rounded-top-4">
                    <h5 class="modal-title fw-bold"><i class="bi bi-cash-coin me-2"></i> Konfirmasi Pembayaran Kasir</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">
                    <p class="small text-secondary mb-3">
                        Gunakan fitur ini jika orang tua siswa membayar secara tunai atau transfer langsung di kantor bimbel.
                    </p>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Metode Pembayaran <span class="text-danger">*</span></label>
                        <select name="payment_method" class="form-select" required>
                            <option value="Tunai di Kantor Bimbel">Tunai di Kasir Kantor Bimbel</option>
                            <option value="Transfer Bank BCA Manual">Transfer Bank BCA Manual</option>
                            <option value="Transfer Bank Mandiri Manual">Transfer Bank Mandiri Manual</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Catatan Transaksi</label>
                        <input type="text" name="admin_notes" class="form-control" placeholder="Diterima oleh petugas kasir...">
                    </div>
                </div>
                <div class="modal-footer bg-light rounded-bottom-4">
                    <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success btn-sm fw-bold px-4">Tandai Lunas</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
