<?php

namespace Database\Seeders;

use App\Models\Program;
use App\Models\Schedule;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PartnerProgramSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {
            Program::where('slug', 'calistung')->update([
                'name' => 'Program Calistung',
                'level_name' => 'Membaca, menulis, dan berhitung',
                'short_description' => 'Fokus membaca, menulis, dan berhitung. Dilaksanakan tiga kali seminggu pada Jumat, Sabtu, dan Minggu.',
                'full_description' => "Fokus pada membaca, menulis, dan berhitung.\nDilaksanakan tiga kali dalam seminggu, yaitu Jumat sampai Minggu.\nJam belajar mengikuti jadwal kelompok Calistung.",
                'sessions_per_week' => 3,
                'session_duration_minutes' => 60,
                'monthly_fee' => 135000,
                'is_active' => true,
                'is_featured' => true,
            ]);
            Program::where('slug', 'program-sd')->update([
                'name' => 'Program SD',
                'level_name' => 'Kelas 1–6 SD',
                'short_description' => 'Bimbingan kelas 1–6 SD mengikuti semester dan materi sekolah: Bahasa Inggris, Matematika, Bahasa Indonesia, dan IPAS. Kelas 1 dan 2 tanpa IPAS.',
                'full_description' => "Ditujukan untuk siswa kelas 1–6 SD.\nMateri mengikuti semester dan materi sekolah.\nMata pelajaran: Bahasa Inggris, Matematika, Bahasa Indonesia, dan IPAS.\nKelas 1 dan 2 tidak mendapatkan IPAS.\nKegiatan les dilakukan tiga kali seminggu pada Jumat, Sabtu, dan Minggu.\nBimba Bravo mendampingi siswa belajar saat menghadapi ujian sekolah.",
                'sessions_per_week' => 3,
                'session_duration_minutes' => 60,
                'monthly_fee' => 135000,
                'is_active' => true,
                'is_featured' => true,
            ]);

            // Arsipkan paket contoh lama tanpa menghapus data siswa/transaksinya.
            Program::whereIn('slug', ['calistung-ceria', 'calistung-intensif-siap-sd', 'bimbel-sd-kelas-1-3', 'bimbel-sd-kelas-4-6'])
                ->update(['is_active' => false, 'is_featured' => false]);

            $programIds = Program::whereIn('slug', ['calistung', 'program-sd'])->pluck('id');
            foreach (Schedule::whereIn('program_id', $programIds)->with('bimbaClass')->get() as $schedule) {
                $group = $schedule->bimbaClass?->name;
                if (! $group || ! array_key_exists($schedule->day_of_week, config('bimba.weekly_subjects'))) {
                    continue;
                }
                $subject = $group === 'Calistung' ? 'Membaca, Menulis, dan Berhitung'
                    : ($schedule->day_of_week === 'Sabtu' && in_array($group, ['Kelas 1', 'Kelas 2'], true)
                        ? 'Bahasa Indonesia' : config('bimba.weekly_subjects.'.$schedule->day_of_week));
                $schedule->update(['subject' => $subject]);
            }
        });
    }
}
