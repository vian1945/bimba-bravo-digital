<?php

namespace App\Console\Commands;

use App\Models\{Student, User};
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ConvertAccountToTutor extends Command
{
    protected $signature = 'akun:tutor {email?} {--id= : ID akun dari daftar pengguna}';
    protected $description = 'Ubah akun orang tua tanpa siswa menjadi tutor dan buat profil pengajar';

    public function handle(): int
    {
        try {
            DB::transaction(function () {
                if ($this->option('id')) {
                    $user = User::whereKey($this->option('id'))->lockForUpdate()->first();
                } else {
                    $user = User::whereRaw('LOWER(email) = ?', [strtolower(trim((string) $this->argument('email')))])->lockForUpdate()->first();
                }
                if (! $user || ! in_array($user->role, ['parent', 'tutor'], true)) {
                    throw new \RuntimeException('Akun tidak ditemukan atau bukan akun orang tua/tutor.');
                }
                if (Student::where('parent_id', $user->id)->exists()) {
                    throw new \RuntimeException('Akun masih terhubung dengan siswa. Data tidak diubah; tentukan akun wali pengganti terlebih dahulu.');
                }
                $user->tutorProfile()->firstOrCreate(['user_id' => $user->id], [
                    'nip' => 'TTR-'.strtoupper(Str::random(12)),
                    'is_active' => $user->is_active, 'is_published' => false,
                ]);
                $user->update(['role' => 'tutor']);
            });
        } catch (\RuntimeException $exception) {
            $this->error($exception->getMessage());
            return 1;
        }
        $this->info('Akun menjadi tutor. Email, password, dan status aktif tetap. Lengkapi profil melalui Data Tutor.');
        return 0;
    }
}
