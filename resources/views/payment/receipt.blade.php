<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Struk {{ $invoice->invoice_number }}</title>
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; background: #edf2f7; color: #111; font: 14px Arial, sans-serif; }
        .toolbar { max-width: 700px; margin: 24px auto; padding: 20px; background: white; border-radius: 12px; }
        .toolbar h1 { font-size: 20px; margin: 0 0 12px; }
        .toolbar p { line-height: 1.5; }
        .actions { display: flex; flex-wrap: wrap; gap: 8px; align-items: center; }
        button, .actions a, select { padding: 10px 12px; border: 1px solid #ccd5df; border-radius: 6px; background: white; color: #111; font: inherit; text-decoration: none; cursor: pointer; }
        button.primary { background: #006887; color: white; border-color: #006887; }
        .receipt { width: {{ $paper === 'a4' ? '80' : $paper }}mm; margin: 24px auto; padding: 4mm; background: white; font: {{ $paper === '58' ? '10' : '11' }}px/1.45 'Courier New', monospace; overflow-wrap: anywhere; }
        .center { text-align: center; }
        .receipt-logo { width: 46mm; max-width: 100%; aspect-ratio: 2.8; overflow: hidden; margin: 0 auto 2mm; }
        .receipt-logo img { display: block; width: 100%; height: auto; transform: translateY(-29%); }
        .muted { font-size: 10px; }
        .divider { border: 0; border-top: 1px dashed #111; margin: 10px 0; }
        .sandbox { border: 2px solid #111; padding: 6px; margin: 10px 0; font-weight: bold; text-align: center; }
        dl { margin: 0; }
        dt { font-size: 10px; margin-top: 6px; }
        dd { margin: 0; font-weight: bold; }
        .amount { display: flex; justify-content: space-between; gap: 8px; font-weight: bold; font-size: 14px; margin: 10px 0; }
        .status { font-size: 16px; font-weight: bold; }
        .item { margin: 10px 0; }
        .footer { margin-top: 12px; }
        @page { size: {{ $paper === 'a4' ? 'A4 portrait' : $paper.'mm 220mm' }}; margin: {{ $paper === 'a4' ? '12mm' : '0' }}; }
        @media print {
            html, body { background: white; margin: 0; padding: 0; }
            .toolbar { display: none !important; }
            .receipt-logo img { filter: grayscale(1) contrast(1.6); }
            .receipt { margin: {{ $paper === 'a4' ? '0 auto' : '0' }}; max-width: 100%; break-inside: avoid; }
        }
    </style>
</head>
<body>
    <aside class="toolbar">
        <h1>Struk Pembayaran BIMBA BRAVO</h1>
        <p>Pilih ukuran sesuai kertas printer. Pada dialog cetak, gunakan skala 100%, margin tanpa batas, dan matikan header/footer browser. Untuk printer kampus biasa, pilih A4. Bisa juga pilih Simpan sebagai PDF.</p>
        <div class="actions">
            <label for="paper-size">Kertas</label>
            <select id="paper-size" aria-label="Ukuran kertas">
                <option value="58" @selected($paper === '58')>Struk 58 mm</option>
                <option value="80" @selected($paper === '80')>Struk 80 mm</option>
                <option value="a4" @selected($paper === 'a4')>A4</option>
            </select>
            <button class="primary" type="button" onclick="window.print()">Cetak Struk</button>
            <a href="{{ route('payment.receipt', ['invoiceNumber' => $invoice->invoice_number, 'paper' => $paper, 'download' => 1]) }}">Unduh HTML untuk besok</a>
        </div>
        <p class="muted">File HTML dapat dibuka dan dicetak tanpa internet. Isinya memuat data pembayaran; simpan untuk keperluan Anda sendiri. Pilih ukuran sebelum mengunduh.</p>
    </aside>
    <main class="receipt" aria-label="Struk pembayaran">
        <header class="center">
            <div class="receipt-logo"><img src="data:image/jpeg;base64,{{ base64_encode(file_get_contents(public_path('images/logo-bimba-bravo-receipt.jpg'))) }}" alt="Logo BIMBA BRAVO"></div>
            <div>Bimbingan Belajar Calistung dan SD</div>
            <hr class="divider">
            <strong>STRUK PEMBAYARAN</strong>
        </header>
        @if($isSandbox)
            <div class="sandbox">UJI SANDBOX<br><span class="muted">SIMULASI TANPA UANG SUNGGUHAN<br>UNTUK DEMONSTRASI CETAK</span></div>
        @endif
        <dl>
            <dt>No. struk / tagihan</dt><dd>{{ $invoice->invoice_number }}</dd>
            <dt>Waktu pembayaran</dt><dd>{{ $invoice->paid_at->timezone('Asia/Jakarta')->format('d/m/Y H:i:s') }} WIB</dd>
            <dt>Pembayar</dt><dd>{{ $invoice->user->name }}</dd>
            @if($invoice->student)<dt>Siswa</dt><dd>{{ $invoice->student->full_name }}</dd>@endif
            @if($invoice->period_month)<dt>Periode</dt><dd>{{ $invoice->period_month }}</dd>@endif
        </dl>
        <hr class="divider">
        <div class="item">{{ $invoice->title }}</div>
        <div class="amount"><span>TOTAL BAYAR</span><span>Rp {{ number_format($payment->gross_amount, 0, ',', '.') }}</span></div>
        <hr class="divider">
        <dl>
            <dt>Metode pembayaran</dt><dd>{{ str_replace('_', ' ', strtoupper($payment->payment_type)) }}</dd>
            <dt>ID transaksi</dt><dd>{{ $payment->transaction_id }}</dd>
            <dt>Order ID</dt><dd>{{ $payment->order_id }}</dd>
        </dl>
        <hr class="divider">
        <div class="center status">{{ $isSandbox ? 'LUNAS SIMULASI' : 'LUNAS' }}</div>
        <div class="center footer">Terima kasih.<br>Simpan struk ini sebagai bukti pembayaran{{ $isSandbox ? ' uji' : '' }}.</div>
        <div class="center muted footer">Dicetak {{ now('Asia/Jakarta')->format('d/m/Y H:i') }} WIB<br>Salinan struk dari catatan sistem</div>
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
