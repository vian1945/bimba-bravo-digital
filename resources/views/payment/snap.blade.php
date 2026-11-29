@extends('layouts.public')
@section('title', 'Pembayaran - ' . $invoice->invoice_number)
@section('content')
<div class="container py-5">
    <div class="row justify-content-center"><div class="col-lg-8 col-md-10">
        <div class="bimba-card border-0 shadow-lg overflow-hidden mb-4">
            <div class="p-4 text-white text-center" style="background: linear-gradient(135deg, var(--bb-dark-blue), #005F87);">
                <span class="badge-bimba-yellow">MIDTRANS SANDBOX</span>
                <h4 class="fw-bold mt-3 mb-1">Pembayaran Tagihan</h4>
                <p class="small mb-0">Pengujian pembayaran tanpa uang sungguhan</p>
            </div>
            <div class="card-body p-4 p-md-5">
                <div class="small text-secondary">{{ $invoice->invoice_number }}</div>
                <h5 class="mt-2">{{ $invoice->title }}</h5>
                @if($invoice->student)<p>{{ $invoice->student->full_name }}</p>@endif
                <h3 style="color: var(--bb-blue);">Rp {{ number_format($invoice->amount, 0, ',', '.') }}</h3>
                <p>Status: {!! $invoice->status_badge !!}</p>
                <p class="small text-secondary">Jatuh tempo {{ $invoice->due_date->format('d M Y') }}</p>
                @if($invoice->status === 'paid' && !in_array($invoice->gateway_status, ['refund', 'partial_refund']))
                    <a href="{{ route('payment.receipt', $invoice->invoice_number) }}" target="_blank" rel="noopener" class="btn btn-bimba-primary mb-3">Cetak / Unduh Struk</a>
                @endif
                @if(!$midtransReady)
                    <div class="alert alert-warning">Pembayaran Sandbox belum tersedia. Admin perlu mengisi Server Key dan Client Key Sandbox pada konfigurasi lokal.</div>
                @elseif($invoice->status !== 'paid' && !in_array($invoice->gateway_status, ['refund', 'partial_refund']) && auth()->user()->isParent())
                    <button id="pay-button" type="button" class="btn btn-bimba-primary">Bayar melalui Midtrans Sandbox</button>
                @endif
                <p id="payment-message" role="status" aria-live="polite" class="small mt-3">Status pembayaran diperbarui setelah notifikasi Midtrans diverifikasi server.</p>
                <a href="{{ auth()->user()->isAdmin() ? route('admin.invoices.index') : route('parent.invoices') }}" class="btn btn-bimba-outline-blue mt-2">Kembali ke daftar tagihan</a>
                @if($invoice->payments->isNotEmpty())
                    <h5 class="mt-4">Riwayat Transaksi</h5>
                    <div class="table-responsive"><table class="table table-sm">
                        <thead><tr><th>Order</th><th>Metode</th><th>Status</th><th>Nominal</th></tr></thead>
                        <tbody>@foreach($invoice->payments as $payment)
                            <tr><td>{{ $payment->order_id }}</td><td>{{ $payment->payment_type }}</td><td>{{ $payment->transaction_status }}</td><td>Rp {{ number_format($payment->gross_amount, 0, ',', '.') }}</td></tr>
                        @endforeach</tbody>
                    </table></div>
                @endif
            </div>
        </div>
    </div></div>
</div>
@endsection
@section('scripts')
@if($midtransReady)
<script src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="{{ config('midtrans.client_key') }}"></script>
<script>
(() => {
    const button = document.getElementById('pay-button');
    const message = document.getElementById('payment-message');
    if (!button) return;
    let polling = false;
    const poll = () => {
        message.textContent = 'Menunggu verifikasi server. Anda dapat memeriksa kembali daftar tagihan.';
        if (polling) return;
        polling = true;
        let count = 0;
        const timer = setInterval(async () => {
            if (++count > 30) { clearInterval(timer); polling = false; return; }
            try {
                const response = await fetch(@json(route('payment.status', $invoice->invoice_number)), {headers: {'Accept': 'application/json'}});
                if (!response.ok) { clearInterval(timer); polling = false; return; }
                const result = await response.json();
                if (result.status !== 'pending' && result.status !== 'unpaid') window.location.reload();
            } catch (_) { /* A later poll can recover a temporary connection failure. */ }
        }, 4000);
    };
    button.addEventListener('click', async () => {
        button.disabled = true;
        try {
            const response = await fetch(@json(route('payment.token', $invoice->invoice_number)), {
                method: 'POST', headers: {'Accept': 'application/json', 'X-CSRF-TOKEN': @json(csrf_token())}
            });
            const result = await response.json();
            if (!response.ok) throw new Error(result.message || 'Pembayaran belum tersedia. Coba kembali nanti.');
            if (!window.snap) throw new Error('Snap gagal dimuat. Periksa koneksi internet.');
            window.snap.pay(result.token, {onSuccess: poll, onPending: poll, onError: poll, onClose: poll});
        } catch (error) { message.textContent = error.message; }
        finally { button.disabled = false; }
    });
})();
</script>
@endif
@endsection
