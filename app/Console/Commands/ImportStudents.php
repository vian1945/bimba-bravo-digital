<?php

namespace App\Console\Commands;

use App\Models\{Student, User, Program, BimbaClass};
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use ZipArchive;

class ImportStudents extends Command
{
    protected $signature = 'siswa:import';
    protected $description = 'Impor paket siswa privat tanpa menimpa siswa yang ada';

    public function handle(): int
    {
        $zip = new ZipArchive;
        if ($zip->open(storage_path('app/private/siswa-import.zip')) !== true) {
            $this->error('Upload siswa-import.zip ke folder private terlebih dahulu.');
            return 1;
        }
        try {
            $rows = json_decode($zip->getFromName('manifest.json') ?: '', true, 512, JSON_THROW_ON_ERROR);
            $photos = [];
            foreach ($rows as $row) {
                $class = BimbaClass::where('name', $row['class'])->whereHas('program', fn ($q) => $q->where('slug', $row['program']))->first();
                if (! $class || ! filter_var($row['email'], FILTER_VALIDATE_EMAIL)) {
                    throw new \RuntimeException('Kelas atau data paket belum valid.');
                }
                $bytes = $zip->getFromName($row['photo']);
                if (! is_string($bytes) || hash('sha256', $bytes) !== $row['hash'] || ! str_starts_with($bytes, "\xFF\xD8\xFF")) {
                    throw new \RuntimeException('Foto paket belum lengkap atau tidak valid.');
                }
                $photos[$row['hash']] = $bytes;
            }
            $directory = storage_path('app/private/students');
            if (! is_dir($directory) && ! mkdir($directory, 0755, true)) {
                throw new \RuntimeException('Folder foto tidak dapat dibuat.');
            }
            // Console may run as root while HTTP runs as www-data.
            // Files remain outside public/ and are served through admin authorization.
            if (! chmod($directory, 0755)) {
                throw new \RuntimeException('Izin folder foto tidak dapat diperbarui.');
            }
            // Foto diverifikasi sebelum database diubah. Paket tidak diekstrak bebas.
            foreach ($photos as $hash => $bytes) {
                $path = $directory.'/photo-'.$hash.'.jpg';
                if (! is_file($path) && file_put_contents($path, $bytes) === false) {
                    throw new \RuntimeException('Foto tidak dapat disimpan. Periksa izin volume.');
                }
                if (! chmod($path, 0644)) {
                    throw new \RuntimeException('Izin baca foto tidak dapat diperbarui.');
                }
            }
            $created = 0;
            DB::transaction(function () use ($rows, &$created) {
                foreach ($rows as $row) {
                    if (Student::where('import_reference', $row['reference'])->exists()) {
                        continue;
                    }
                    if (Student::whereRaw('LOWER(full_name) = ?', [mb_strtolower($row['name'])])->exists()) {
                        $this->warn('Nama sudah ada; dilewati untuk menghindari duplikat.');
                        continue;
                    }
                    if (User::where('email', $row['email'])->exists()) {
                        throw new \RuntimeException('Email paket sudah dipakai; impor dibatalkan.');
                    }
                    $class = BimbaClass::where('name', $row['class'])->whereHas('program', fn ($q) => $q->where('slug', $row['program']))->firstOrFail();
                    $guardian = User::create(['name' => $row['guardian'], 'email' => $row['email'], 'password' => Str::random(64), 'role' => 'parent', 'is_active' => false]);
                    Student::create([
                        'parent_id' => $guardian->id, 'program_id' => $class->program_id, 'class_id' => $class->id,
                        'registration_number' => 'IMP-'.strtoupper(substr(hash('sha256', $row['reference']), 0, 16)),
                        'import_reference' => $row['reference'], 'full_name' => $row['name'],
                        'school_grade' => $row['class'], 'gender' => null, 'birth_date' => null,
                        'status' => 'pending', 'learning_mode' => 'offline',
                        'guardian_is_fictional' => true,
                        'notes' => 'Nama orang tua fiksi untuk pengisian awal. Identitas wali dan data siswa perlu dilengkapi sebelum aktivasi.',
                        'private_photo' => 'students/photo-'.$row['hash'].'.jpg',
                    ]);
                    $created++;
                }
            });
            $this->info($created.' siswa ditambahkan. Siswa menunggu verifikasi; akun wali fiksi nonaktif.');
            return 0;
        } catch (\Throwable $e) {
            $this->error('Impor gagal: '.$e->getMessage());
            return 1;
        } finally {
            $zip->close();
        }
    }
}
