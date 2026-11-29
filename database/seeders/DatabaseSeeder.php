<?php

namespace Database\Seeders;

use App\Models\BimbaClass;
use App\Models\Product;
use App\Models\Program;
use App\Models\Schedule;
use App\Models\Setting;
use App\Models\Subject;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {
            foreach (config('bimba.profile') as $key => $value) {
                Setting::firstOrCreate(['key' => $key], ['value' => $value]);
            }

            $calistung = Program::firstOrCreate(['slug' => 'calistung'], [
                'name' => 'Program Calistung',
                'category' => 'calistung',
                'level_name' => 'Membaca, menulis, dan berhitung',
                'short_description' => 'Bimbingan membaca, menulis, dan berhitung setiap Jumat, Sabtu, dan Minggu.',
                'full_description' => 'Program Calistung berfokus pada membaca, menulis, dan berhitung. Kegiatan belajar dilaksanakan tiga kali seminggu pada Jumat sampai Minggu.',
                'registration_fee' => config('fees.registration'),
                'monthly_fee' => config('fees.monthly.calistung'),
                'sessions_per_week' => 3,
                'session_duration_minutes' => 60,
                'is_active' => true,
                'is_featured' => true,
            ]);
            $sd = Program::firstOrCreate(['slug' => 'program-sd'], [
                'name' => 'Program SD',
                'category' => 'sd',
                'level_name' => 'Kelas 1–6 SD',
                'short_description' => 'Bimbingan kelas 1–6 SD mengikuti semester dan materi sekolah: Bahasa Inggris, Matematika, Bahasa Indonesia, dan IPAS. Kelas 1 dan 2 tanpa IPAS.',
                'full_description' => "Ditujukan untuk siswa kelas 1–6 SD.\nMateri mengikuti semester dan materi sekolah.\nMata pelajaran: Bahasa Inggris, Matematika, Bahasa Indonesia, dan IPAS.\nKelas 1 dan 2 tidak mendapatkan IPAS.\nKegiatan les dilakukan tiga kali seminggu pada Jumat, Sabtu, dan Minggu.\nBimba Bravo mendampingi siswa belajar saat menghadapi ujian sekolah.",
                'registration_fee' => config('fees.registration'),
                'monthly_fee' => config('fees.monthly.program-sd'),
                'sessions_per_week' => 3,
                'session_duration_minutes' => 60,
                'is_active' => true,
                'is_featured' => true,
            ]);

            foreach ([
                [$calistung, 'CAL', ['Membaca', 'Menulis', 'Berhitung']],
                [$sd, 'SD', ['Bahasa Inggris', 'Matematika', 'Bahasa Indonesia', 'IPAS']],
            ] as [$program, $prefix, $subjects]) {
                foreach ($subjects as $index => $subject) {
                    Subject::firstOrCreate([
                        'program_id' => $program->id,
                        'name' => $subject,
                    ], [
                        'code' => $prefix.'-'.($index + 1),
                        'description' => $subject === 'IPAS'
                            ? 'Untuk kelas 3–6 SD. Kelas 1 dan 2 tidak mendapatkan IPAS.'
                            : 'Bagian dari '.$program->name.'. Materi mengikuti tingkat dan kebutuhan belajar siswa.',
                    ]);
                }
            }

            foreach (config('bimba.timetable') as $day => $sessions) {
                foreach ($sessions as [$start, $end, $groups]) {
                    foreach ($groups as $group) {
                        $program = $group === 'Calistung' ? $calistung : $sd;
                        $class = BimbaClass::firstOrCreate([
                            'program_id' => $program->id,
                            'name' => $group,
                        ], ['max_students' => null, 'is_active' => true]);

                        // Seed berulang tidak menimpa perubahan admin.
                        Schedule::firstOrCreate([
                            'class_id' => $class->id,
                            'day_of_week' => $day,
                        ], [
                            'program_id' => $program->id,
                            'tutor_id' => null,
                            'start_time' => $start,
                            'end_time' => $end,
                            'subject' => $group === 'Calistung' ? 'Membaca, Menulis, dan Berhitung' : ($day === 'Sabtu' && in_array($group, ['Kelas 1', 'Kelas 2'], true) ? 'Bahasa Indonesia' : config('bimba.weekly_subjects.'.$day)),
                            'learning_mode' => 'offline',
                            'is_published' => true,
                        ]);
                    }
                }
            }

            foreach ([
                'modul-pembelajaran' => 'Modul Pembelajaran',
                'ular-tangga-pembelajaran' => 'Ular Tangga Pembelajaran',
                'flashcard' => 'Flashcard',
                'worksheet' => 'Worksheet',
            ] as $slug => $name) {
                Product::firstOrCreate(['slug' => $slug], [
                    'name' => $name,
                    'description' => $name.' Bimba Bravo. Hubungi lembaga untuk informasi harga dan ketersediaan.',
                    'category' => match ($slug) {
                        'modul-pembelajaran' => 'Modul Belajar',
                        'flashcard' => 'Flashcard',
                        'worksheet' => 'Worksheet',
                        default => 'Permainan Edukasi',
                    },
                    'price' => null,
                    'stock' => null,
                    'is_active' => true,
                ]);
            }
        });
    }
}
