<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Struk {{ $invoice->invoice_number }}</title>
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; padding: 0 12px 32px; background: #f1f3f5; color: #000; font: 14px Arial, sans-serif; }
        .toolbar { max-width: 700px; margin: 24px auto; padding: 20px; background: white; border: 1px solid #ddd; border-radius: 14px; }
        .toolbar h1 { font-size: 20px; margin: 0 0 12px; }
        .toolbar p { line-height: 1.5; }
        .actions { display: flex; flex-wrap: wrap; gap: 8px; align-items: center; }
        button, .actions a, select { padding: 10px 12px; border: 1px solid #888; border-radius: 4px; background: white; color: #000; font: inherit; text-decoration: none; cursor: pointer; }
        button.primary { background: #111; color: white; border-color: #111; }
        .receipt { width: {{ $paper === 'a4' ? '148' : $paper }}mm; max-width: 100%; margin: 28px auto; padding: {{ $paper === 'a4' ? '10mm' : '4mm' }}; background: white; border: 1px solid #ccc; box-shadow: 0 8px 30px #0000000d; font: {{ $paper === 'a4' ? '13' : ($paper === '58' ? '11' : '12') }}px/1.5 Arial, sans-serif; overflow-wrap: anywhere; }
        .center { text-align: center; }
        .receipt-logo { width: {{ $paper === 'a4' ? '52' : '43' }}mm; max-width: 100%; aspect-ratio: 2.8; overflow: hidden; margin: 0 auto 2mm; }
        .receipt-logo img { display: block; width: 100%; height: auto; transform: translateY(-29%); filter: grayscale(1) brightness(.6) contrast(6); }
        .tagline { font-size: 10px; }
        .receipt-title { display: block; font-size: {{ $paper === '58' ? '13' : '17' }}px; letter-spacing: 1.5px; margin-top: 3mm; }
        .receipt-subtitle { font-size: 9px; letter-spacing: 1px; text-transform: uppercase; margin: 4px 0 10px; }
        .muted { font-size: 10px; font-weight: normal; }
        .divider { border: 0; border-top: 1px dashed #000; margin: 12px 0; }
        dl { margin: 0; }
        dt { font-size: 9px; letter-spacing: .6px; text-transform: uppercase; margin-top: 10px; }
        dd { margin: 2px 0 0; font-weight: 600; }
        .reference { font: {{ $paper === '58' ? '9' : '10' }}px/1.5 'Courier New', monospace; word-break: break-all; }
        .amount { border-top: 2px solid #000; border-bottom: 2px solid #000; padding: 14px 0; margin: 16px 0; text-align: center; }
        .amount-label { display: block; font-size: 10px; letter-spacing: 1.6px; margin-bottom: 2px; }
        .amount-value { display: block; font-size: {{ $paper === 'a4' ? '30' : ($paper === '58' ? '22' : '26') }}px; line-height: 1.2; font-weight: 800; }
        .status { display: inline-block; border: 1px solid #000; padding: 4px 10px; font-size: {{ $paper === '58' ? '11' : '12' }}px; letter-spacing: 1px; font-weight: bold; }
        .item-label { font-size: 9px; letter-spacing: .7px; text-transform: uppercase; margin-bottom: 4px; }
        .item { margin: 12px 0 0; padding-bottom: 4px; font-weight: 600; }
        .item-price { display: flex; justify-content: space-between; gap: 8px; margin-top: 8px; font-size: 11px; font-weight: normal; }
        .transaction-details { padding: 0 0 4px; }
        .footer { margin-top: 10px; font-size: 10px; }
        .thanks { font-size: 13px; font-weight: bold; letter-spacing: .4px; }
        .print-time { font-size: 9px; line-height: 1.6; margin-top: 12px; }
        @page { size: {{ $paper === 'a4' ? 'A4 portrait' : $paper.'mm 240mm' }}; margin: {{ $paper === 'a4' ? '12mm' : '0' }}; }
        @media print {
            html, body { background: white; margin: 0; padding: 0; }
            .toolbar { display: none !important; }
            .receipt { margin: {{ $paper === 'a4' ? '0 auto' : '0' }}; border: {{ $paper === 'a4' ? '1px solid #000' : '0' }}; box-shadow: none; max-width: 100%; break-inside: avoid; }
        }
    </style>
</head>
<body>
    <aside class="toolbar">
        <h1>Struk Pembayaran BIMBA BRAVO</h1>
        <p>Pilih ukuran kertas, lalu cetak atau pilih Simpan sebagai PDF. Gunakan skala 100% dan matikan header/footer browser. Untuk printer biasa pilih A4; untuk printer thermal pilih 58 atau 80 mm.</p>
        <div class="actions">
            <label for="paper-size">Kertas</label>
            <select id="paper-size" aria-label="Ukuran kertas">
                <option value="58" @selected($paper === '58')>Struk 58 mm</option>
                <option value="80" @selected($paper === '80')>Struk 80 mm</option>
                <option value="a4" @selected($paper === 'a4')>A4</option>
            </select>
            <button class="primary" type="button" onclick="window.print()">Cetak Struk</button>
            <a href="{{ route('payment.receipt', ['invoiceNumber' => $invoice->invoice_number, 'paper' => $paper, 'download' => 1]) }}">Simpan Struk Offline</a>
        </div>
        <p class="muted">File HTML dapat dibuka dan dicetak tanpa internet. Isinya memuat data pembayaran; simpan untuk keperluan Anda sendiri. Pilih ukuran sebelum mengunduh.</p>
    </aside>
    <main class="receipt" aria-label="Struk pembayaran">
        <header class="center">
            <div class="receipt-logo"><img src="data:image/jpeg;base64,{{ base64_encode(file_get_contents(public_path('images/logo-bimba-bravo-receipt.jpg'))) }}" alt="Logo BIMBA BRAVO"></div>
            <div class="tagline">Bimbingan Belajar Calistung dan SD</div>
            <strong class="receipt-title">STRUK PEMBAYARAN</strong>
            <div class="receipt-subtitle">Bukti penerimaan pembayaran</div>
            <span class="status">LUNAS</span>
        </header>
        <hr class="divider">
        <dl>
            <dt>No. struk / tagihan</dt><dd class="reference">{{ $invoice->invoice_number }}</dd>
            <dt>Waktu pembayaran</dt><dd>{{ $invoice->paid_at->timezone('Asia/Jakarta')->format('d/m/Y H:i:s') }} WIB</dd>
            <dt>Pembayar</dt><dd>{{ $invoice->user->name }}</dd>
            @if($invoice->student)<dt>Siswa</dt><dd>{{ $invoice->student->full_name }}</dd>@endif
            @if($invoice->period_month)<dt>Periode</dt><dd>{{ $invoice->period_month }}</dd>@endif
        </dl>
        <hr class="divider">
        <div class="item"><div class="item-label">Rincian pembayaran</div>{{ $invoice->title }}
            <div class="item-price"><span>Jumlah dibayarkan</span><strong>Rp {{ number_format($payment->gross_amount, 0, ',', '.') }}</strong></div>
        </div>
        <div class="amount"><span class="amount-label">TOTAL BAYAR</span><span class="amount-value">Rp {{ number_format($payment->gross_amount, 0, ',', '.') }}</span></div>
        <dl class="transaction-details">
            <dt>Metode pembayaran</dt><dd>{{ str_replace('_', ' ', strtoupper($payment->payment_type)) }}</dd>
            <dt>ID transaksi</dt><dd class="reference">{{ $payment->transaction_id }}</dd>
            <dt>Order ID</dt><dd class="reference">{{ $payment->order_id }}</dd>
        </dl>
        <hr class="divider">
        <div class="center footer"><span class="thanks">Terima kasih atas kepercayaan Anda</span><br>Simpan struk ini sebagai bukti pembayaran.<br>BIMBA BRAVO · Tumbuh dan belajar bersama</div>
        <div class="center print-time">
            Dicetak {{ now('Asia/Jakarta')->format('d/m/Y H:i') }} WIB<br>Salinan struk dari catatan sistem
            @if($isSandbox)
                <br>Lingkungan: Sandbox
            @endif
        </div>
    </main>
    <script>
        document.getElementById('paper-size').addEventListener('change', function () {
            if (window.location.protocol === 'file:') {
                alert('Untuk file offline, cetak dengan ukuran yang dipilih saat mengunduh. Unduh ukuran lain dari aplikasi jika diperlukan.');
                this.value = @json($paper);
                return;
            }
            const url = new URL(window.location.href);
            url.searchParams.set('paper', this.value);
            url.searchParams.delete('download');
            window.location.href = url.toString();
        });
    </script>
</body>
</html>
