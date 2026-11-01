<?php

namespace Database\Seeders;

use App\Models\Attendance;
use App\Models\BimbaClass;
use App\Models\Certificate;
use App\Models\Feedback;
use App\Models\Gallery;
use App\Models\Grade;
use App\Models\Invoice;
use App\Models\LearningMaterial;
use App\Models\LearningProgress;
use App\Models\Notification;
use App\Models\Payment;
use App\Models\Product;
use App\Models\Program;
use App\Models\ReportCard;
use App\Models\Schedule;
use App\Models\Setting;
use App\Models\Student;
use App\Models\Tutor;
use App\Models\User;
use App\Services\MidtransService;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Pengaturan Lembaga (Settings)
        $settings = [
            'institution_name' => 'BIMBA BRAVO Digital',
            'tagline' => 'Platform Layanan Bimbingan Belajar Calistung & SD Modern',
            'about_short' => 'BIMBA BRAVO adalah bimbingan belajar anak dengan metode fun learning yang menggabungkan bimbingan tatap muka hangat dan sistem digital terintegrasi untuk mendampingi masa emas perkembangan anak.',
            'address' => 'Jl. Anggrek Ceria Raya No. 12, Rawamangun, Jakarta Timur, DKI Jakarta 13220',
            'whatsapp_number' => '081234567890',
            'phone' => '021-4786234',
            'email' => 'halo@bimbabravo.id',
            'operating_hours' => 'Senin - Sabtu: 08.00 - 17.30 WIB',
            'facebook_url' => 'https://facebook.com/bimbabravodigital',
            'instagram_url' => 'https://instagram.com/bimbabravodigital',
            'youtube_url' => 'https://youtube.com/@bimbabravodigital',
            'bank_info' => 'BCA 8720-123-456 a.n BIMBA BRAVO INDONESIA',
        ];

        foreach ($settings as $key => $val) {
            Setting::set($key, $val);
        }

        // 2. Akun Demo Pengguna
        // A. Admin
        $admin = User::create([
            'name' => 'Ibu Rahmawati, S.Pd',
            'email' => 'admin@bimbabravo.test',
            'phone' => '081211112222',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'is_active' => true,
        ]);

        // B. Tutor 1 (Calistung)
        $tutorUser1 = User::create([
            'name' => 'Kak Anisa Fitriani, S.Pd',
            'email' => 'tutor1@bimbabravo.test',
            'phone' => '081233334444',
            'password' => Hash::make('password'),
            'role' => 'tutor',
            'is_active' => true,
        ]);

        $tutor1 = Tutor::create([
            'user_id' => $tutorUser1->id,
            'nip' => 'TUT-2024-001',
            'education' => 'S1 Pendidikan Guru PAUD & PGSD - Universitas Negeri Jakarta',
            'specializations' => 'Calistung Ceria, Menulis Kreatif, Fonik & Artikulasi Anak',
            'bio' => 'Berpengalaman lebih dari 6 tahun mendampingi anak-anak usia emas belajar membaca, menulis, dan berhitung dengan teknik bermain sambil belajar yang menyenangkan dan tanpa tekanan.',
            'photo' => 'https://images.unsplash.com/photo-1544717305-2782549b5136?auto=format&fit=crop&w=400&q=80',
            'is_published' => true,
            'is_active' => true,
        ]);

        // C. Tutor 2 (Matematika & SD)
        $tutorUser2 = User::create([
            'name' => 'Kak Budi Santoso, S.Si',
            'email' => 'tutor2@bimbabravo.test',
            'phone' => '081255556666',
            'password' => Hash::make('password'),
            'role' => 'tutor',
            'is_active' => true,
        ]);

        $tutor2 = Tutor::create([
            'user_id' => $tutorUser2->id,
            'nip' => 'TUT-2024-002',
            'education' => 'S1 Matematika & Sains - Universitas Indonesia',
            'specializations' => 'Matematika SD, Sains Cilik, Logika & Penalaran',
            'bio' => 'Tutor Matematika yang berdedikasi membimbing anak SD memahami konsep berhitung secara visual dan aplikatif sehingga siswa tidak lagi takut pada rumus matematika.',
            'photo' => 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=400&q=80',
            'is_published' => true,
            'is_active' => true,
        ]);

        // D. Orang Tua Demo (memiliki 2 anak untuk uji fitur switcher anak)
        $parentUser = User::create([
            'name' => 'Bapak Hendra Wijaya',
            'email' => 'ortu@bimbabravo.test',
            'phone' => '081234567890',
            'password' => Hash::make('password'),
            'role' => 'parent',
            'is_active' => true,
        ]);

        $parentUser->parentProfile()->create([
            'address' => 'Jl. Cempaka Putih Tengah No. 45, Jakarta Pusat',
            'occupation' => 'Karyawan BUMN',
            'whatsapp_number' => '081234567890',
            'emergency_contact' => '081298765432 (Ibu Dewi - Istri)',
        ]);

        // 3. Program Bimbingan Belajar
        $progCalistung = Program::create([
            'name' => 'Calistung Ceria (Membaca, Menulis & Berhitung)',
            'slug' => 'calistung-ceria',
            'category' => 'calistung',
            'level_name' => 'Usia 4 - 6 Tahun (Pra-SD / TK)',
            'short_description' => 'Program pengenalan huruf, kata, angka, serta kemampuan menulis dasar dengan metode multisensori ramah anak.',
            'full_description' => 'Program Calistung Ceria dirancang khusus untuk memupuk kecintaan membaca anak sejak usia dini tanpa paksaan. Menggunakan modul interaktif penuh warna, lagu edukasi, flashcard visual, dan kartu kata bertahap. Siswa dibimbing dari mengenal bunyi huruf, mengeja suku kata, membaca kalimat sederhana, menulis rapi, hingga penjumlahan dan pengurangan dasar benda nyata.',
            'registration_fee' => 150000,
            'monthly_fee' => 350000,
            'facilities' => "Modul Belajar Calistung Eksklusif\nBuku Latihan Menulis Huruf & Angka\nFlashcard Kartu Kata Ceria\nRuang Belajar Full AC & Karpet Edukasi\nLaporan Progres Belajar Realtime & E-Rapor\nSertifikat Kelulusan Tiap Tahap",
            'sessions_per_week' => 3,
            'session_duration_minutes' => 60,
            'is_active' => true,
            'is_featured' => true,
        ]);

        $progSD13 = Program::create([
            'name' => 'Bimbel Tematik & Matematika SD Kelas 1-3',
            'slug' => 'bimbel-sd-kelas-1-3',
            'category' => 'sd',
            'level_name' => 'SD Kelas 1, 2, dan 3',
            'short_description' => 'Pendampingan tuntas materi pelajaran sekolah tematik, penguasaan literasi, numerasi dasar, dan PR harian.',
            'full_description' => 'Mendukung masa transisi anak ke jenjang sekolah dasar. Fokus pada penguatan konsep dasar matematika (tambah, kurang, kali, bagi bersusun), pemahaman bacaan teks cerita tematik, pembentukan kebiasaan belajar mandiri, dan persiapan menghadapi ujian harian maupun Penilaian Akhir Semester (PAS).',
            'registration_fee' => 150000,
            'monthly_fee' => 400000,
            'facilities' => "Modul Tematik & Bank Soal Terupdate\nBimbingan PR & Tugas Sekolah Setiap Sesi\nSimulasi Ujian PAS / SAS Berkala\nKonsultasi Belajar dengan Tutor\nE-Rapor Perkembangan & Piagam Penghargaan",
            'sessions_per_week' => 3,
            'session_duration_minutes' => 75,
            'is_active' => true,
            'is_featured' => true,
        ]);

        $progSD46 = Program::create([
            'name' => 'Bimbel Sukses Prestasi SD Kelas 4-6',
            'slug' => 'bimbel-sd-kelas-4-6',
            'category' => 'sd',
            'level_name' => 'SD Kelas 4, 5, dan 6',
            'short_description' => 'Fokus penguasaan konsep Matematika, IPA, Bahasa Indonesia, persiapan ANBK, dan seleksi masuk SMP unggulan.',
            'full_description' => 'Program akselerasi belajar untuk siswa tingkat atas sekolah dasar. Menekankan penalaran logika, pemecahan soal HOTS (Higher Order Thinking Skills), latihan Asesmen Nasional Berbasis Komputer (ANBK), serta pembekalan ujian masuk sekolah lanjutan.',
            'registration_fee' => 200000,
            'monthly_fee' => 450000,
            'facilities' => "Buku Panduan Sukses Ujian & Soal HOTS\nTryout ANBK & Ujian Sekolah Komputer/Online\nKelas Tambahan Remedial & Pengayaan\nE-Rapor Analisis Kelemahan Materi\nPiagam Siswa Berprestasi",
            'sessions_per_week' => 3,
            'session_duration_minutes' => 90,
            'is_active' => true,
            'is_featured' => true,
        ]);

        $progCalistungIntensif = Program::create([
            'name' => 'Calistung Intensif Siap Masuk SD',
            'slug' => 'calistung-intensif-siap-sd',
            'category' => 'calistung',
            'level_name' => 'Usia 5 - 7 Tahun (Persiapan SD)',
            'short_description' => 'Program cepat dan intensif untuk anak yang akan masuk SD agar lancar membaca buku teks dan berhitung soal cerita.',
            'full_description' => 'Bimbingan intensif 4 kali seminggu untuk mematangkan kesiapan mental dan akademis calon siswa SD. Melatih pemahaman instruksi tulisan, konsentrasi belajar di meja kelas, kemampuan motorik halus menulis, dan hitungan dasar cepat.',
            'registration_fee' => 150000,
            'monthly_fee' => 480000,
            'facilities' => "Kit Lengkap Masuk SD\nLembar Kerja Harian Berfokus\nTes Kesiapan Masuk SD & Sertifikat\nPendampingan Khusus Tutor 1-on-4",
            'sessions_per_week' => 4,
            'session_duration_minutes' => 60,
            'is_active' => true,
            'is_featured' => false,
        ]);

        // 4. Kelompok Belajar (Classes)
        $classA = BimbaClass::create([
            'program_id' => $progCalistung->id,
            'tutor_id' => $tutor1->id,
            'name' => 'Kelas Calistung A - Bintang Pagi',
            'room_name' => 'Ruang Ceria 1',
            'academic_year' => '2026/2027',
            'max_students' => 6,
            'is_active' => true,
        ]);

        $classB = BimbaClass::create([
            'program_id' => $progSD13->id,
            'tutor_id' => $tutor2->id,
            'name' => 'Kelas SD 2 - Garuda Siang',
            'room_name' => 'Ruang Pintar 2',
            'academic_year' => '2026/2027',
            'max_students' => 8,
            'is_active' => true,
        ]);

        $classC = BimbaClass::create([
            'program_id' => $progSD46->id,
            'tutor_id' => $tutor2->id,
            'name' => 'Kelas SD 5 - Juara Prestasi',
            'room_name' => 'Ruang Pintar 3',
            'academic_year' => '2026/2027',
            'max_students' => 8,
            'is_active' => true,
        ]);

        // 5. Data Siswa
        // Anak 1 milik Pak Hendra (Calistung)
        $studentAira = Student::create([
            'parent_id' => $parentUser->id,
            'program_id' => $progCalistung->id,
            'class_id' => $classA->id,
            'registration_number' => 'REG-202610-0001',
            'student_nis' => 'BB-2026-001',
            'full_name' => 'Aira Salsabila Wijaya',
            'nickname' => 'Aira',
            'gender' => 'P',
            'birth_place' => 'Jakarta',
            'birth_date' => '2020-05-14',
            'school_origin' => 'TK Aisyiyah 12 Jakarta',
            'school_grade' => 'TK B',
            'learning_mode' => 'offline',
            'notes' => 'Anak sangat aktif dan menyukai cerita bergambar',
            'status' => 'active',
            'enrolled_at' => Carbon::now()->subMonths(3),
        ]);

        // Anak 2 milik Pak Hendra (SD Kelas 2)
        $studentRizky = Student::create([
            'parent_id' => $parentUser->id,
            'program_id' => $progSD13->id,
            'class_id' => $classB->id,
            'registration_number' => 'REG-202610-0002',
            'student_nis' => 'BB-2026-002',
            'full_name' => 'Rizky Pratama Wijaya',
            'nickname' => 'Rizky',
            'gender' => 'L',
            'birth_place' => 'Jakarta',
            'birth_date' => '2018-09-22',
            'school_origin' => 'SD Negeri 03 Rawamangun',
            'school_grade' => 'Kelas 2 SD',
            'learning_mode' => 'offline',
            'notes' => 'Perlu dorongan untuk berhitung cepat tanpa jari',
            'status' => 'active',
            'enrolled_at' => Carbon::now()->subMonths(2),
        ]);

        // Siswa 3 (Pendaftaran Baru / Status Pending untuk uji approval admin)
        $parentKenzo = User::create([
            'name' => 'Ibu Maya Lestari',
            'email' => 'maya.lestari@gmail.test',
            'phone' => '081399887766',
            'password' => Hash::make('BimbaBravo2026!'),
            'role' => 'parent',
            'is_active' => true,
        ]);

        $studentKenzo = Student::create([
            'parent_id' => $parentKenzo->id,
            'program_id' => $progCalistungIntensif->id,
            'class_id' => null,
            'registration_number' => 'REG-202610-0003',
            'student_nis' => null,
            'full_name' => 'Kenzo Alvaro Pratama',
            'nickname' => 'Kenzo',
            'gender' => 'L',
            'birth_place' => 'Bekasi',
            'birth_date' => '2020-11-05',
            'school_origin' => 'TK Permata Hati',
            'school_grade' => 'TK B',
            'learning_mode' => 'offline',
            'notes' => 'Persiapan masuk SDN Percobaan tahun ajaran baru',
            'status' => 'pending',
        ]);

        // 6. Jadwal Bimbingan
        // Jadwal Calistung Kelas A
        $sched1 = Schedule::create([
            'program_id' => $progCalistung->id,
            'class_id' => $classA->id,
            'tutor_id' => $tutor1->id,
            'day_of_week' => 'Senin',
            'start_time' => '09:00',
            'end_time' => '10:00',
            'subject' => 'Calistung: Fonik Huruf & Membaca Suku Kata',
            'learning_mode' => 'offline',
            'room_or_link' => 'Ruang Ceria 1',
            'is_published' => true,
        ]);

        $sched2 = Schedule::create([
            'program_id' => $progCalistung->id,
            'class_id' => $classA->id,
            'tutor_id' => $tutor1->id,
            'day_of_week' => 'Rabu',
            'start_time' => '09:00',
            'end_time' => '10:00',
            'subject' => 'Calistung: Menulis Kata & Mewarnai Huruf',
            'learning_mode' => 'offline',
            'room_or_link' => 'Ruang Ceria 1',
            'is_published' => true,
        ]);

        $sched3 = Schedule::create([
            'program_id' => $progCalistung->id,
            'class_id' => $classA->id,
            'tutor_id' => $tutor1->id,
            'day_of_week' => 'Jumat',
            'start_time' => '09:00',
            'end_time' => '10:00',
            'subject' => 'Calistung: Berhitung Asyik & Logika Benda',
            'learning_mode' => 'offline',
            'room_or_link' => 'Ruang Ceria 1',
            'is_published' => true,
        ]);

        // Jadwal SD Kelas B (Kak Budi)
        $sched4 = Schedule::create([
            'program_id' => $progSD13->id,
            'class_id' => $classB->id,
            'tutor_id' => $tutor2->id,
            'day_of_week' => 'Senin',
            'start_time' => '14:00',
            'end_time' => '15:15',
            'subject' => 'Matematika SD: Operasi Hitung Penjumlahan Bersusun',
            'learning_mode' => 'offline',
            'room_or_link' => 'Ruang Pintar 2',
            'is_published' => true,
        ]);

        $sched5 = Schedule::create([
            'program_id' => $progSD13->id,
            'class_id' => $classB->id,
            'tutor_id' => $tutor2->id,
            'day_of_week' => 'Rabu',
            'start_time' => '14:00',
            'end_time' => '15:15',
            'subject' => 'Tematik: Sains Lingkungan & Membaca Cerita',
            'learning_mode' => 'offline',
            'room_or_link' => 'Ruang Pintar 2',
            'is_published' => true,
        ]);

        $sched6 = Schedule::create([
            'program_id' => $progSD13->id,
            'class_id' => $classB->id,
            'tutor_id' => $tutor2->id,
            'day_of_week' => 'Jumat',
            'start_time' => '14:00',
            'end_time' => '15:15',
            'subject' => 'Bedah Soal PR & Latihan Ulangan Harian',
            'learning_mode' => 'offline',
            'room_or_link' => 'Ruang Pintar 2',
            'is_published' => true,
        ]);

        // 7. Absensi Realistis untuk Siswa
        $pastDates = [
            Carbon::now()->subDays(14)->toDateString(),
            Carbon::now()->subDays(12)->toDateString(),
            Carbon::now()->subDays(10)->toDateString(),
            Carbon::now()->subDays(7)->toDateString(),
            Carbon::now()->subDays(5)->toDateString(),
            Carbon::now()->subDays(3)->toDateString(),
            Carbon::now()->subDays(1)->toDateString(),
        ];

        foreach ($pastDates as $idx => $d) {
            // Aira attendances
            Attendance::create([
                'schedule_id' => $sched1->id,
                'student_id' => $studentAira->id,
                'tutor_id' => $tutor1->id,
                'date' => $d,
                'status' => $idx === 4 ? 'izin' : 'hadir',
                'notes' => $idx === 4 ? 'Izin acara keluarga' : 'Sangat bersemangat dan aktif bertanya',
            ]);

            // Rizky attendances
            Attendance::create([
                'schedule_id' => $sched4->id,
                'student_id' => $studentRizky->id,
                'tutor_id' => $tutor2->id,
                'date' => $d,
                'status' => $idx === 2 ? 'sakit' : 'hadir',
                'notes' => $idx === 2 ? 'Demam flu, surat dokter terlampir' : 'Mengikuti materi dengan baik',
            ]);
        }

        // 8. Nilai & Evaluasi Siswa
        // Nilai Aira
        Grade::create([
            'student_id' => $studentAira->id,
            'tutor_id' => $tutor1->id,
            'class_id' => $classA->id,
            'assessment_type' => 'harian',
            'subject' => 'Membaca',
            'assessment_name' => 'Mengenal Bunyi Huruf Vokal A-I-U-E-O',
            'score' => 95.00,
            'max_score' => 100.00,
            'assessment_date' => Carbon::now()->subDays(12),
            'notes' => 'Aira sudah hafal seluruh bunyi huruf vokal dengan pelafalan tepat.',
        ]);

        Grade::create([
            'student_id' => $studentAira->id,
            'tutor_id' => $tutor1->id,
            'class_id' => $classA->id,
            'assessment_type' => 'tugas',
            'subject' => 'Membaca',
            'assessment_name' => 'Membaca Suku Kata Terbuka (Ba, Ca, Da)',
            'score' => 92.00,
            'max_score' => 100.00,
            'assessment_date' => Carbon::now()->subDays(8),
            'notes' => 'Mampu menggabungkan huruf konsonan dan vokal tanpa mengeja lama.',
        ]);

        Grade::create([
            'student_id' => $studentAira->id,
            'tutor_id' => $tutor1->id,
            'class_id' => $classA->id,
            'assessment_type' => 'evaluasi_bulanan',
            'subject' => 'Berhitung',
            'assessment_name' => 'Menghitung Benda Kongkret 1-15 & Simbol Angka',
            'score' => 90.00,
            'max_score' => 100.00,
            'assessment_date' => Carbon::now()->subDays(4),
            'notes' => 'Pemahaman kuantitas benda sangat baik.',
        ]);

        // Nilai Rizky
        Grade::create([
            'student_id' => $studentRizky->id,
            'tutor_id' => $tutor2->id,
            'class_id' => $classB->id,
            'assessment_type' => 'harian',
            'subject' => 'Matematika',
            'assessment_name' => 'Penjumlahan Bersusun Puluhan dengan Teknik Menyimpan',
            'score' => 88.00,
            'max_score' => 100.00,
            'assessment_date' => Carbon::now()->subDays(11),
            'notes' => 'Teliti dalam menjumlahkan kolom satuan dan puluhan.',
        ]);

        Grade::create([
            'student_id' => $studentRizky->id,
            'tutor_id' => $tutor2->id,
            'class_id' => $classB->id,
            'assessment_type' => 'tugas',
            'subject' => 'Matematika',
            'assessment_name' => 'Hafalan & Pemahaman Perkalian Bilangan 2 dan 3',
            'score' => 94.00,
            'max_score' => 100.00,
            'assessment_date' => Carbon::now()->subDays(6),
            'notes' => 'Cepat menghafal konsep perkalian sebagai penjumlahan berulang.',
        ]);

        Grade::create([
            'student_id' => $studentRizky->id,
            'tutor_id' => $tutor2->id,
            'class_id' => $classB->id,
            'assessment_type' => 'evaluasi_bulanan',
            'subject' => 'Tematik',
            'assessment_name' => 'Pemahaman Bacaan Teks Lingkungan Bersih & Sehat',
            'score' => 86.00,
            'max_score' => 100.00,
            'assessment_date' => Carbon::now()->subDays(3),
            'notes' => 'Mampu menjawab pertanyaan 5W+1H dari cerita dengan baik.',
        ]);

        // 9. Milestone Progres Belajar
        // Aira
        LearningProgress::create([
            'student_id' => $studentAira->id,
            'tutor_id' => $tutor1->id,
            'milestone_name' => 'Mengenal dan Melafalkan Huruf Alfabet A-Z',
            'category' => 'Membaca',
            'percentage' => 100,
            'status' => 'tercapai',
            'notes' => 'Tuntas! Sudah mengenali huruf kapital maupun huruf kecil secara acak.',
        ]);

        LearningProgress::create([
            'student_id' => $studentAira->id,
            'tutor_id' => $tutor1->id,
            'milestone_name' => 'Membaca Kata Terbuka 2 Suku Kata (Buku, Bola, Mata)',
            'category' => 'Membaca',
            'percentage' => 85,
            'status' => 'proses',
            'notes' => 'Sedang melatih kelancaran membaca tanpa berhenti mengeja huruf satu per satu.',
        ]);

        LearningProgress::create([
            'student_id' => $studentAira->id,
            'tutor_id' => $tutor1->id,
            'milestone_name' => 'Menulis Tegak Bersambung Sederhana & Posisi Pensil',
            'category' => 'Menulis',
            'percentage' => 80,
            'status' => 'proses',
            'notes' => 'Grip pensil sudah ergonomis dan proporsi huruf rapi di garis buku.',
        ]);

        LearningProgress::create([
            'student_id' => $studentAira->id,
            'tutor_id' => $tutor1->id,
            'milestone_name' => 'Operasi Penjumlahan & Pengurangan Benda 1-10',
            'category' => 'Berhitung',
            'percentage' => 95,
            'status' => 'tercapai',
            'notes' => 'Sudah mahir menggunakan visualisasi jari dan alat peraga manik-manik.',
        ]);

        // Rizky
        LearningProgress::create([
            'student_id' => $studentRizky->id,
            'tutor_id' => $tutor2->id,
            'milestone_name' => 'Operasi Hitung Penjumlahan Bersusun Teknik Menyimpan',
            'category' => 'Matematika',
            'percentage' => 100,
            'status' => 'tercapai',
            'notes' => 'Sangat lancar dan mandiri dalam mengerjakan 10 soal bersusun.',
        ]);

        LearningProgress::create([
            'student_id' => $studentRizky->id,
            'tutor_id' => $tutor2->id,
            'milestone_name' => 'Tabel Perkalian Dasar 1 Sampai 5',
            'category' => 'Matematika',
            'percentage' => 90,
            'status' => 'proses',
            'notes' => 'Perkalian 2, 3, dan 5 sudah otomatis, sedang mempercepat perkalian 4.',
        ]);

        LearningProgress::create([
            'student_id' => $studentRizky->id,
            'tutor_id' => $tutor2->id,
            'milestone_name' => 'Menemukan Gagasan Pokok Paragraf Bacaan',
            'category' => 'Bahasa Indonesia',
            'percentage' => 80,
            'status' => 'proses',
            'notes' => 'Kemampuan membaca intonasi baik, sedang dilatih menyimpulkan pesan cerita.',
        ]);

        // 10. Materi Pembelajaran & Modul
        LearningMaterial::create([
            'program_id' => $progCalistung->id,
            'class_id' => $classA->id,
            'tutor_id' => $tutor1->id,
            'title' => 'Modul Ceria Jilid 1: Mengenal Fonik & Bentuk Huruf A-Z',
            'slug' => 'modul-ceria-jilid-1',
            'subject' => 'Calistung Membaca',
            'category' => 'modul',
            'description' => 'Panduan latihan di rumah bersama orang tua untuk mengulang bunyi huruf fonik yang dipelajari di kelas bimbingan.',
            'file_path' => null,
            'file_type' => 'PDF',
            'external_link' => 'https://example.com/modul-calistung-1.pdf',
            'is_published' => true,
        ]);

        LearningMaterial::create([
            'program_id' => $progCalistung->id,
            'class_id' => $classA->id,
            'tutor_id' => $tutor1->id,
            'title' => 'Lembar Kerja Anak: Menghubungkan Huruf dengan Gambar',
            'slug' => 'lembar-kerja-anak-huruf-gambar',
            'subject' => 'Calistung Menulis',
            'category' => 'lembar_kerja',
            'description' => 'Aktivitas motorik halus menghubungkan titik-titik huruf dan mewarnai objek benda sekitar.',
            'file_path' => null,
            'file_type' => 'PDF',
            'external_link' => null,
            'is_published' => true,
        ]);

        LearningMaterial::create([
            'program_id' => $progSD13->id,
            'class_id' => $classB->id,
            'tutor_id' => $tutor2->id,
            'title' => 'Ringkasan Konsep: Trik Cepat Perkalian Dasar 1-5',
            'slug' => 'trik-cepat-perkalian-dasar',
            'subject' => 'Matematika SD',
            'category' => 'modul',
            'description' => 'Metode visual jari jemari dan garis bilangan untuk menghitung perkalian secara cepat dan menyenangkan.',
            'file_path' => null,
            'file_type' => 'PDF',
            'external_link' => 'https://example.com/trik-perkalian.pdf',
            'is_published' => true,
        ]);

        // 11. E-Rapor
        ReportCard::create([
            'student_id' => $studentAira->id,
            'academic_period' => 'Triwulan I Periode September 2026',
            'title' => 'Laporan Perkembangan Belajar Calistung Tahap Fondasi',
            'summary' => 'Ananda Aira Salsabila Wijaya menunjukkan antusiasme belajar yang sangat tinggi. Daya ingat terhadap visual huruf sangat tajam dan artikulasi pelafalan semakin jelas.',
            'attendance_summary' => [
                'hadir' => 11,
                'izin' => 1,
                'sakit' => 0,
                'alpa' => 0,
            ],
            'achievements' => "• Tuntas menghafal dan membunyikan alfabet A-Z secara acak\n• Lancar membaca 20 kata dua suku kata terbuka\n• Berhitung cepat objek 1-15 tanpa ragu",
            'tutor_notes' => 'Dipertahankan kebiasaan membaca dongeng 10 menit sebelum tidur di rumah bersama Ayah dan Bunda.',
            'status' => 'published',
            'published_at' => Carbon::now()->subDays(5),
        ]);

        ReportCard::create([
            'student_id' => $studentRizky->id,
            'academic_period' => 'Tengah Semester Ganjil TA 2026/2027',
            'title' => 'Laporan Kemajuan Belajar Akademik Kelas 2 SD',
            'summary' => 'Rizky berkembang pesat dalam kecepatan menyelesaikan soal matematika dasar. Sikap disiplin di kelas sangat menonjol.',
            'attendance_summary' => [
                'hadir' => 11,
                'izin' => 0,
                'sakit' => 1,
                'alpa' => 0,
            ],
            'achievements' => "• Menguasai penjumlahan bersusun puluhan dengan nilai rata-rata 90+\n• Aktif dan mandiri saat sesi pengerjaan PR harian",
            'tutor_notes' => 'Tingkatkan ketelitian saat membaca soal cerita yang memiliki jebakan kalimat.',
            'status' => 'published',
            'published_at' => Carbon::now()->subDays(5),
        ]);

        // 12. Sertifikat & Piagam Penghargaan
        Certificate::create([
            'student_id' => $studentAira->id,
            'certificate_number' => 'SRT/BB/2026/09/0012',
            'title' => 'Sertifikat Kelulusan Calistung Tahap 1 (Fondasi Alfabet & Fonik)',
            'type' => 'sertifikat',
            'issue_date' => Carbon::now()->subDays(15),
            'description' => 'Diberikan sebagai bukti kompetensi dan apresiasi atas keberhasilan menuntaskan seluruh materi pengenalan huruf, bunyi fonetik, dan membaca suku kata pada Program Calistung Ceria BIMBA BRAVO Digital.',
            'is_published' => true,
        ]);

        Certificate::create([
            'student_id' => $studentRizky->id,
            'certificate_number' => 'PGM/BB/2026/10/0008',
            'title' => 'Piagam Penghargaan Bintang Matematika & Siswa Teladan Bulan Ini',
            'type' => 'piagam',
            'issue_date' => Carbon::now()->subDays(7),
            'description' => 'Diberikan atas prestasi gemilang meraih nilai sempurna berturut-turut pada kuis logika berhitung dan menunjukkan dedikasi belajar yang inspiratif bagi teman sekelas.',
            'is_published' => true,
        ]);

        // 13. Produk & Modul Komersial BIMBA BRAVO
        Product::create([
            'name' => 'Buku Seri Calistung Bravo Ceria (Paket Jilid 1, 2 & 3)',
            'slug' => 'buku-seri-calistung-bravo-ceria',
            'category' => 'Buku Belajar Cetak',
            'description' => 'Paket 3 jilid buku kurikulum resmi BIMBA BRAVO dengan kertas tebal full color, dilengkapi stiker reward bintang prestasi untuk memotivasi anak belajar setiap hari.',
            'price' => 85000,
            'stock' => 50,
            'image' => 'https://images.unsplash.com/photo-1544716278-ca5e3f4abd8c?auto=format&fit=crop&w=400&q=80',
            'is_active' => true,
        ]);

        Product::create([
            'name' => 'Flashcard Interaktif 100 Kata Pertama Anak',
            'slug' => 'flashcard-interaktif-100-kata',
            'category' => 'Alat Peraga Edukasi',
            'description' => 'Kartu flashcard wipe & clean tahan air dengan ilustrasi ceria bilingual (Indonesia - Inggris) untuk melatih daya ingat visual dan kosakata anak.',
            'price' => 45000,
            'stock' => 80,
            'image' => 'https://images.unsplash.com/photo-1503676260728-1c00da094a0b?auto=format&fit=crop&w=400&q=80',
            'is_active' => true,
        ]);

        Product::create([
            'name' => 'Paket Modul Matematika Hebat & Bank Soal Ulangan SD Kelas 1-3',
            'slug' => 'paket-modul-matematika-sd',
            'category' => 'Modul Belajar',
            'description' => 'Kompilasi soal latihan kurikulum merdeka terlengkap disertai pembahasan step-by-step visual yang mudah dipelajari anak secara mandiri.',
            'price' => 65000,
            'stock' => 40,
            'image' => 'https://images.unsplash.com/photo-1497633762265-9d179a990aa6?auto=format&fit=crop&w=400&q=80',
            'is_active' => true,
        ]);

        Product::create([
            'name' => 'Tas Ransel Edukasi & Botol Minum BIMBA BRAVO',
            'slug' => 'merchandise-tas-ransel-bimba-bravo',
            'category' => 'Merchandise Resmi',
            'description' => 'Ransel ergonomis tahan air ramah tulang belakang anak dengan warna biru ceria dan logo bordir BIMBA BRAVO.',
            'price' => 110000,
            'stock' => 25,
            'image' => 'https://images.unsplash.com/photo-1577741314755-048d8525d31e?auto=format&fit=crop&w=400&q=80',
            'is_active' => true,
        ]);

        // 14. Tagihan & Transaksi Pembayaran (Invoices & Payments)
        $midtrans = app(MidtransService::class);

        // Tagihan 1: Pendaftaran Aira (Status: PAID)
        $inv1 = Invoice::create([
            'invoice_number' => 'INV-REG-202607-0001',
            'user_id' => $parentUser->id,
            'student_id' => $studentAira->id,
            'program_id' => $progCalistung->id,
            'type' => 'pendaftaran',
            'title' => 'Biaya Pendaftaran: Calistung Ceria ('.$studentAira->full_name.')',
            'amount' => 150000,
            'due_date' => Carbon::now()->subMonths(3),
            'status' => 'paid',
            'payment_method' => 'qris_midtrans',
            'midtrans_transaction_id' => 'TRX-MID-20260701-001',
            'paid_at' => Carbon::now()->subMonths(3),
        ]);

        Payment::create([
            'invoice_id' => $inv1->id,
            'transaction_id' => 'TRX-MID-20260701-001',
            'order_id' => $inv1->invoice_number,
            'gross_amount' => 150000,
            'payment_type' => 'qris',
            'transaction_status' => 'settlement',
            'transaction_time' => Carbon::now()->subMonths(3),
            'settlement_time' => Carbon::now()->subMonths(3),
            'raw_response' => json_encode(['payment_type' => 'qris', 'status_code' => '200', 'issuer' => 'gopay']),
        ]);

        // Tagihan 2: SPP Bulan Lalu Aira (Status: PAID)
        $inv2 = Invoice::create([
            'invoice_number' => 'INV-SPP-202609-0015',
            'user_id' => $parentUser->id,
            'student_id' => $studentAira->id,
            'program_id' => $progCalistung->id,
            'type' => 'spp_bulanan',
            'title' => 'SPP Calistung Ceria - September 2026 ('.$studentAira->full_name.')',
            'amount' => 350000,
            'period_month' => 'September 2026',
            'due_date' => Carbon::now()->subDays(20),
            'status' => 'paid',
            'payment_method' => 'qris_midtrans',
            'midtrans_transaction_id' => 'TRX-MID-20260905-002',
            'paid_at' => Carbon::now()->subDays(22),
        ]);

        // Tagihan 3: SPP Bulan Berjalan Rizky (Status: UNPAID/PENDING dengan QRIS Dinamis AKTIF)
        // Ini siap diuji bayar langsung oleh reviewer menggunakan tombol "Simulasi Pembayaran QRIS"!
        $inv3 = Invoice::create([
            'invoice_number' => 'INV-SPP-'.date('Ym').'-0042',
            'user_id' => $parentUser->id,
            'student_id' => $studentRizky->id,
            'program_id' => $progSD13->id,
            'type' => 'spp_bulanan',
            'title' => 'SPP Bimbel SD Kelas 1-3 - '.Carbon::now()->translatedFormat('F Y').' ('.$studentRizky->full_name.')',
            'amount' => 400000,
            'period_month' => Carbon::now()->translatedFormat('F Y'),
            'due_date' => Carbon::now()->addDays(7),
            'status' => 'pending',
        ]);
        $midtrans->createQrisTransaction($inv3);

        // Tagihan 4: Pendaftaran Siswa Baru Kenzo (Status: UNPAID)
        $inv4 = Invoice::create([
            'invoice_number' => 'INV-REG-'.date('Ym').'-0099',
            'user_id' => $parentKenzo->id,
            'student_id' => $studentKenzo->id,
            'program_id' => $progCalistungIntensif->id,
            'type' => 'pendaftaran',
            'title' => 'Biaya Pendaftaran: Calistung Intensif ('.$studentKenzo->full_name.')',
            'amount' => 150000,
            'due_date' => Carbon::now()->addDays(5),
            'status' => 'unpaid',
        ]);
        $midtrans->createQrisTransaction($inv4);

        // 15. Galeri Kegiatan Bimbel
        $galleries = [
            [
                'title' => 'Keseruan Belajar Membaca Interaktif Kelas Calistung',
                'category' => 'Kegiatan Belajar',
                'description' => 'Anak-anak antusias bermain kartu kata bergambar bersama Kak Anisa.',
                'image_path' => 'https://images.unsplash.com/photo-1509062522246-3755977927d7?auto=format&fit=crop&w=800&q=80',
                'event_date' => Carbon::now()->subDays(6),
            ],
            [
                'title' => 'Eksperimen Sains Sederhana: Pelangi Dalam Gelas',
                'category' => 'Outing Class',
                'description' => 'Mengenal massa jenis cairan dengan aneka warna air gula dan sirup.',
                'image_path' => 'https://images.unsplash.com/photo-1503676260728-1c00da094a0b?auto=format&fit=crop&w=800&q=80',
                'event_date' => Carbon::now()->subDays(14),
            ],
            [
                'title' => 'Penyerahan Piagam Siswa Bintang Prestasi Bulan Ini',
                'category' => 'Prestasi',
                'description' => 'Apresiasi atas ketekunan dan peningkatan nilai belajar yang membanggakan.',
                'image_path' => 'https://images.unsplash.com/photo-1577896851231-70ef18881754?auto=format&fit=crop&w=800&q=80',
                'event_date' => Carbon::now()->subDays(8),
            ],
            [
                'title' => 'Suasana Ruang Belajar Ceria yang Nyaman & Full AC',
                'category' => 'Fasilitas',
                'description' => 'Fasilitas bimbingan belajar yang didesain aman, bersih, dan ramah anak.',
                'image_path' => 'https://images.unsplash.com/photo-1580582932707-520aed937b7b?auto=format&fit=crop&w=800&q=80',
                'event_date' => Carbon::now()->subDays(20),
            ],
            [
                'title' => 'Latihan Menulis Tegak Bersambung dengan Panduan Kartun',
                'category' => 'Kegiatan Belajar',
                'description' => 'Melatih motorik halus dan koordinasi mata-tangan anak.',
                'image_path' => 'https://images.unsplash.com/photo-1497633762265-9d179a990aa6?auto=format&fit=crop&w=800&q=80',
                'event_date' => Carbon::now()->subDays(10),
            ],
            [
                'title' => 'Kunjungan Edukasi Perpustakaan & Taman Baca Cilik',
                'category' => 'Outing Class',
                'description' => 'Menumbuhkan kecintaan membaca sejak dini di ruang baca publik.',
                'image_path' => 'https://images.unsplash.com/photo-1524995997946-a1c2e315a42f?auto=format&fit=crop&w=800&q=80',
                'event_date' => Carbon::now()->subDays(18),
            ],
        ];

        foreach ($galleries as $gal) {
            Gallery::create(array_merge($gal, ['is_published' => true]));
        }

        // 16. Kritik & Saran (Feedback)
        Feedback::create([
            'user_id' => $parentUser->id,
            'name' => 'Bapak Hendra Wijaya',
            'email' => 'ortu@bimbabravo.test',
            'phone' => '081234567890',
            'category' => 'Saran',
            'subject' => 'Usulan Penambahan Kelas Hari Sabtu Siang',
            'message' => 'Selamat siang admin, apakah ke depannya bisa dibuka opsi kelas Calistung di hari Sabtu siang? Karena kadang di hari kerja orang tua ada dinas luar kota.',
            'status' => 'diproses',
            'admin_reply' => 'Terima kasih banyak atas saran yang berharga dari Bapak Hendra. Kami sedang mendata jumlah peminat untuk pembukaan kelas Sabtu siang pada kuartal mendatang.',
            'replied_at' => Carbon::now()->subDays(2),
        ]);

        Feedback::create([
            'user_id' => null,
            'name' => 'Ibu Ratna Kumala',
            'email' => 'ratna.k@gmail.test',
            'phone' => '081566778899',
            'category' => 'Pertanyaan Layanan',
            'subject' => 'Pertanyaan Jadwal Bimbingan Online Calistung',
            'message' => 'Apakah kelas online menggunakan Zoom interaktif 1-on-1 atau berkelompok? Dan apakah modul dikirimkan langsung ke rumah?',
            'status' => 'selesai',
            'admin_reply' => 'Halo Ibu Ratna, kelas online kami berkelompok kecil maksimal 4 anak via Zoom dengan aktivitas interaktif, dan seluruh modul cetak dikirim via kurir ke alamat rumah.',
            'replied_at' => Carbon::now()->subDays(4),
        ]);

        // 17. Notifikasi
        Notification::create([
            'user_id' => $parentUser->id,
            'title' => 'Tagihan SPP '.Carbon::now()->translatedFormat('F Y').' Diterbitkan',
            'message' => 'Tagihan SPP untuk ananda '.$studentRizky->full_name.' sebesar Rp 400.000 telah tersedia. Anda dapat membayar menggunakan QRIS dinamis.',
            'link_url' => route('payment.show', ['invoiceNumber' => $inv3->invoice_number]),
            'is_read' => false,
            'type' => 'warning',
        ]);

        Notification::create([
            'user_id' => $parentUser->id,
            'title' => 'Piagam Bintang Prestasi Terbit!',
            'message' => 'Selamat! Piagam penghargaan baru untuk ananda '.$studentRizky->full_name.' telah diterbitkan oleh tutor. Silakan cek di menu Piagam.',
            'link_url' => route('parent.certificates.index'),
            'is_read' => false,
            'type' => 'success',
        ]);
    }
}
