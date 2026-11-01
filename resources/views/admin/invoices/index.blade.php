@extends('layouts.admin')

@section('title', 'Tagihan & Pembayaran')
@section('page_title', 'Kelola Tagihan & Transaksi QRIS')

@section('content')
<!-- Financial Summary Cards -->
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-md-3">
        <div class="stat-card">
            <div>
                <span class="small text-secondary fw-semibold">Penerimaan Lunas</span>
                <h4 class="fw-bold text-success mb-0">Rp {{ number_format($stats['total_paid'], 0, ',', '.') }}</h4>
                <small class="text-muted">{{ $stats['count_paid'] }} Transaksi</small>
            </div>
            <div class="stat-icon bg-success-subtle text-success"><i class="bi bi-check-circle-fill"></i></div>
        </div>
    </div>
    <div class="col-sm-6 col-md-3">
        <div class="stat-card">
            <div>
                <span class="small text-secondary fw-semibold">Tagihan Belum Lunas</span>
                <h4 class="fw-bold text-warning mb-0">Rp {{ number_format($stats['total_pending'], 0, ',', '.') }}</h4>
                <small class="text-muted">{{ $stats['count_pending'] }} Tagihan Menunggu</small>
            </div>
            <div class="stat-icon bg-warning-subtle text-warning"><i class="bi bi-hourglass-split"></i></div>
        </div>
    </div>
    <div class="col-sm-6 col-md-3">
        <div class="stat-card">
            <div>
                <span class="small text-secondary fw-semibold">Metode Pembayaran</span>
                <h5 class="fw-bold text-primary mb-0 mt-1">Midtrans QRIS</h5>
                <small class="text-muted">Real-time Webhook</small>
            </div>
            <div class="stat-icon bg-primary-subtle text-primary"><i class="bi bi-qr-code-scan"></i></div>
        </div>
    </div>
    <div class="col-sm-6 col-md-3">
        <div class="stat-card">
            <div>
                <span class="small text-secondary fw-semibold">Mode Integrasi</span>
                <h5 class="fw-bold text-info mb-0 mt-1">{{ config('midtrans.simulation_mode') ? 'Sandbox Simulation' : 'Production API' }}</h5>
                <small class="text-muted">Aman & Terverifikasi</small>
            </div>
            <div class="stat-icon bg-info-subtle text-info"><i class="bi bi-shield-check"></i></div>
        </div>
    </div>
</div>

<div class="admin-card">
    <div class="admin-card-header flex-wrap gap-2">
        <h5 class="fw-bold mb-0">Daftar Tagihan & Transaksi Pembayaran</h5>
        <a href="{{ route('admin.invoices.create') }}" class="btn btn-primary btn-sm rounded-pill px-3">
            <i class="bi bi-plus-circle me-1"></i> Terbitkan Tagihan Baru
        </a>
    </div>

    <!-- Filter Form -->
    <div class="p-3 bg-light border-bottom">
        <form action="{{ route('admin.invoices.index') }}" method="GET" class="row g-2 align-items-center">
            <div class="col-md-4">
                <input type="text" name="search" class="form-control form-control-sm" placeholder="Cari No. Invoice, judul, nama pembayar..." value="{{ request('search') }}">
            </div>
            <div class="col-md-3">
                <select name="status" class="form-select form-select-sm">
                    <option value="">-- Semua Status --</option>
                    <option value="paid" {{ request('status') === 'paid' ? 'selected' : '' }}>Lunas (Paid)</option>
                    <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Menunggu (Pending)</option>
                    <option value="unpaid" {{ request('status') === 'unpaid' ? 'selected' : '' }}>Belum Dibayar (Unpaid)</option>
                    <option value="expired" {{ request('status') === 'expired' ? 'selected' : '' }}>Kedaluwarsa (Expired)</option>
                </select>
            </div>
            <div class="col-md-3">
                <select name="type" class="form-select form-select-sm">
                    <option value="">-- Semua Jenis --</option>
                    <option value="pendaftaran" {{ request('type') === 'pendaftaran' ? 'selected' : '' }}>Biaya Pendaftaran</option>
                    <option value="spp_bulanan" {{ request('type') === 'spp_bulanan' ? 'selected' : '' }}>SPP Bulanan</option>
                    <option value="produk" {{ request('type') === 'produk' ? 'selected' : '' }}>Pembelian Produk / Modul</option>
                </select>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-dark btn-sm w-100">Filter Data</button>
            </div>
        </form>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0 small">
            <thead class="table-light">
                <tr>
                    <th class="ps-4">No. Tagihan</th>
                    <th>Nama Pembayar / Siswa</th>
                    <th>Jenis Tagihan</th>
                    <th>Nominal</th>
                    <th>Jatuh Tempo</th>
                    <th>Metode</th>
                    <th>Status</th>
                    <th class="text-end pe-4">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($invoices as $inv)
                    <tr>
                        <td class="ps-4">
                            <span class="fw-bold font-monospace text-primary">{{ $inv->invoice_number }}</span>
                            <div class="text-muted small">{{ $inv->created_at->format('d M Y H:i') }}</div>
                        </td>
                        <td>
                            <strong class="text-dark">{{ $inv->user->name ?? '-' }}</strong>
                            @if($inv->student)
                                <div class="text-primary small"><i class="bi bi-person me-1"></i>Siswa: {{ $inv->student->full_name }}</div>
                            @endif
                        </td>
                        <td>
                            <div class="fw-semibold text-truncate" style="max-width: 170px;">{{ $inv->title }}</div>
                            <span class="badge bg-light text-secondary border small">{{ strtoupper($inv->type) }}</span>
                        </td>
                        <td class="fw-bold text-dark fs-6">
                            Rp {{ number_format($inv->amount, 0, ',', '.') }}
                        </td>
                        <td>{{ $inv->due_date->format('d M Y') }}</td>
                        <td>
                            <span class="badge bg-light text-dark border">{{ $inv->payment_method ?: 'QRIS' }}</span>
                        </td>
                        <td>
                            {!! $inv->status_badge !!}
                        </td>
                        <td class="text-end pe-4">
                            <div class="btn-group btn-group-sm">
                                <a href="{{ route('admin.invoices.show', $inv->id) }}" class="btn btn-light border" title="Lihat Detail">
                                    <i class="bi bi-eye"></i> Detail
                                </a>
                                @if($inv->status !== 'paid')
                                    <a href="{{ route('payment.show', $inv->invoice_number) }}" target="_blank" class="btn btn-outline-primary" title="Buka Halaman QRIS">
                                        <i class="bi bi-qr-code"></i> QRIS
                                    </a>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="text-center py-4 text-muted">Belum ada data tagihan atau transaksi.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="p-3 border-top">
        {{ $invoices->links() }}
    </div>
</div>
@endsection
