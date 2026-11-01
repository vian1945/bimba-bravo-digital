@extends('layouts.parent')

@section('title', 'Tagihan & Pembayaran SPP / Modul')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
    <div>
        <h3 class="fw-bold mb-1"><i class="bi bi-wallet2 text-primary me-2"></i>Tagihan & Riwayat Pembayaran</h3>
        <p class="text-muted mb-0">Kelola dan bayar tagihan SPP bulanan, modul belajar, atau pendaftaran via QRIS Instan.</p>
    </div>
</div>

<div class="card border-0 shadow-sm rounded-4 overflow-hidden">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">No. Tagihan</th>
                        <th>Keterangan / Item</th>
                        <th>Siswa</th>
                        <th>Nominal</th>
                        <th>Jatuh Tempo</th>
                        <th>Status</th>
                        <th class="text-end pe-4">Pembayaran</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($invoices as $inv)
                    <tr>
                        <td class="ps-4 fw-mono small fw-semibold text-primary">
                            {{ $inv->invoice_number }}
                        </td>
                        <td>
                            <div class="fw-semibold text-dark">{{ $inv->title }}</div>
                            <small class="text-muted">{{ ucfirst($inv->type) }}</small>
                        </td>
                        <td>
                            <span class="text-dark">{{ $inv->student->full_name ?? '-' }}</span>
                        </td>
                        <td class="fw-bold text-dark">
                            Rp {{ number_format($inv->amount, 0, ',', '.') }}
                        </td>
                        <td>
                            <small class="text-muted">{{ $inv->due_date ? \Carbon\Carbon::parse($inv->due_date)->format('d M Y') : '-' }}</small>
                        </td>
                        <td>
                            @if($inv->status === 'paid')
                                <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1"><i class="bi bi-check-circle-fill me-1"></i> Lunas</span>
                            @elseif($inv->status === 'pending')
                                <span class="badge bg-warning-subtle text-dark border border-warning-subtle px-2 py-1"><i class="bi bi-clock-history me-1"></i> Menunggu Bayar</span>
                            @elseif($inv->status === 'expired')
                                <span class="badge bg-secondary-subtle text-secondary px-2 py-1">Kedaluwarsa</span>
                            @else
                                <span class="badge bg-danger-subtle text-danger px-2 py-1">Belum Bayar</span>
                            @endif
                        </td>
                        <td class="text-end pe-4">
                            @if($inv->status !== 'paid')
                                <a href="{{ route('parent.invoices.show', $inv->id) }}" class="btn btn-sm btn-primary rounded-pill px-3 shadow-sm">
                                    <i class="bi bi-qr-code me-1"></i> Bayar QRIS
                                </a>
                            @else
                                <a href="{{ route('payment.show', $inv->invoice_number) }}" class="btn btn-sm btn-outline-success rounded-pill px-3">
                                    <i class="bi bi-receipt me-1"></i> Kuitansi
                                </a>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-5">
                            <i class="bi bi-receipt-cutoff text-muted fs-1 d-block mb-2"></i>
                            <h6 class="fw-semibold text-dark">Belum ada tagihan</h6>
                            <p class="text-muted small mb-0">Seluruh kewajiban pembayaran bimbingan telah lunas atau belum diterbitkan.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($invoices->hasPages())
    <div class="card-footer bg-white border-0 py-3">
        {{ $invoices->links() }}
    </div>
    @endif
</div>
@endsection
