<?php

use App\Services\MidtransGateway;
use App\Services\MidtransService;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('akun:cari {nama}', function () {
    $search = (string) $this->argument('nama');
    $users = \App\Models\User::where(function ($query) use ($search) {
        $query->where('name', 'like', '%'.$search.'%')->orWhere('email', 'like', '%'.$search.'%');
    })->limit(20)->get(['id', 'name', 'email', 'role']);
    $this->table(['ID', 'Nama', 'Email', 'Role'], $users->toArray());
    $this->line('Database: '.config('database.default'));
})->purpose('Cari ID dan peran akun tanpa menampilkan password');

Artisan::command('tarif:sync', function () {
    \Illuminate\Support\Facades\DB::transaction(function () {
        foreach (config('fees.monthly') as $slug => $amount) {
            \App\Models\Program::where('slug', $slug)->update([
                'registration_fee' => config('fees.registration'), 'monthly_fee' => $amount,
            ]);
        }
    });
    $this->info('Tarif SD dan Calistung: pendaftaran Rp100.000; SPP Rp135.000/bulan. Tagihan lama tidak diubah.');
})->purpose('Terapkan tarif program yang dikonfirmasi mitra tanpa mengubah riwayat transaksi');

Artisan::command('modul:import', function () {
    $packages = json_decode(file_get_contents(resource_path('data/module-packages.json')), true, 512, JSON_THROW_ON_ERROR);
    foreach ($packages as $package) {
        $path = storage_path('app/private/'.$package['file']);
        if (! is_file($path) || filesize($path) !== $package['bytes'] || hash_file('sha256', $path) !== $package['sha256']) {
            $this->error('Upload belum lengkap atau berkas berbeda: '.$package['file'].'. Tidak ada data diimpor.');
            return 1;
        }
        if (! \App\Models\Program::where('slug', $package['program'])->exists()) {
            $this->error('Program belum tersedia. Jalankan DatabaseSeeder dahulu.');
            return 1;
        }
    }
    \Illuminate\Support\Facades\DB::transaction(function () use ($packages) {
        foreach ($packages as $package) {
            \App\Models\LearningMaterial::firstOrCreate([
                'slug' => 'paket-'.pathinfo($package['file'], PATHINFO_FILENAME),
            ], [
                'program_id' => \App\Models\Program::where('slug', $package['program'])->value('id'),
                'tutor_id' => null, 'class_id' => null,
                'title' => $package['title'],
                'subject' => $package['program'] === 'program-sd' ? 'Pembelajaran SD' : 'Calistung',
                'category' => 'modul',
                'description' => 'Paket gambar pembelajaran BIMBA BRAVO dalam format ZIP.',
                'file_path' => $package['file'], 'file_type' => 'zip', 'is_published' => true,
            ]);
        }
    });
    $this->info('11 paket diverifikasi dan didaftarkan. Data materi yang sudah ada tidak ditimpa.');
})->purpose('Verifikasi dan impor paket modul privat yang telah diunggah');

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
