<?php

use App\Services\MidtransGateway;
use App\Services\MidtransService;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('midtrans:sync {order : Order ID dari payment_attempts}', function (MidtransService $service) {
    try {
        $result = $service->syncOrder($this->argument('order'));
        $this->info(json_encode($result));
    } catch (Throwable $e) {
        $this->error('Rekonsiliasi gagal. Periksa key Sandbox, koneksi, dan order pada dashboard Midtrans. Data tidak dilunasi secara manual.');

        return 1;
    }
})->purpose('Rekonsiliasi satu order menggunakan status resmi Midtrans Sandbox');

Artisan::command('midtrans:check', function (MidtransGateway $gateway) {
    $this->line('Environment pembayaran: Sandbox only');
    $this->line('Konfigurasi key: '.($gateway->ready() ? 'terisi dengan format Sandbox' : 'belum siap'));
    $this->line('Webhook: '.url('/api/midtrans/callback'));
    $this->line('Catatan: pemeriksaan ini tidak menguji autentikasi ke Midtrans.');
})->purpose('Periksa konfigurasi tanpa menampilkan credential');
