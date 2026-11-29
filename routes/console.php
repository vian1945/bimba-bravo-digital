<?php

use App\Services\MidtransGateway;
use App\Services\MidtransService;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('admin:create', function () {
    $email = trim((string) $this->ask('Email admin'));
    if (! filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $this->error('Email tidak valid.');
        return 1;
    }
    if (\App\Models\User::where('email', $email)->exists()) {
        $this->error('Email sudah digunakan. Akun yang ada tidak diubah.');
        return 1;
    }
    $name = trim((string) $this->ask('Nama admin'));
    $password = (string) $this->secret('Password baru (minimal 12 karakter)');
    $confirmation = (string) $this->secret('Ulangi password');
    if ($name === '' || strlen($password) < 12 || $password !== $confirmation) {
        $this->error('Nama wajib diisi; password minimal 12 karakter dan harus sama.');
        return 1;
    }
    \App\Models\User::create([
        'name' => $name, 'email' => $email, 'password' => $password,
        'role' => 'admin', 'is_active' => true,
    ]);
    $this->info('Admin berhasil dibuat. Login menggunakan email dan password yang baru diisi.');
})->purpose('Buat admin melalui console dengan password tersembunyi');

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
