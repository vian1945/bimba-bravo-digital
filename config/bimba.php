<?php

return [
    // Informasi dari mitra. Kosong berarti belum dikonfirmasi.
    'profile' => [
        'institution_name' => 'Bimba Bravo',
        'institution_tagline' => 'Bimbingan Belajar Calistung dan SD',
        'about_short' => 'Bimba Bravo menyediakan bimbingan membaca, menulis, dan berhitung serta pendampingan belajar untuk siswa kelas 1–6 SD.',
        'institution_email' => 'bimbabravo22@gmail.com',
        'institution_address' => '',
        'institution_phone' => '',
        'institution_whatsapp' => '+6287879119915',
        'operating_hours' => '',
        'social_instagram' => 'https://www.instagram.com/bimba_bravo/',
        'social_tiktok' => 'https://www.tiktok.com/@bimba_bravo',
        'social_facebook' => 'https://www.facebook.com/share/1AdGRrqJo2/',
        // Draf visi dan misi untuk ditinjau oleh pemilik lembaga.
        'vision' => 'Menjadi bimbingan belajar yang mendampingi anak membangun kemampuan dasar yang kuat, percaya diri, dan senang belajar sebagai bekal untuk berkembang di sekolah maupun kehidupan sehari-hari.',
        'mission' => "Membimbing kemampuan membaca, menulis, dan berhitung secara bertahap sesuai kebutuhan belajar anak.\nMendampingi siswa SD memahami materi sekolah dan mempersiapkan diri menghadapi evaluasi belajar.\nMenciptakan suasana belajar yang ramah, menyenangkan, dan mendorong anak berani bertanya serta mencoba.\nMembangun kerja sama dengan orang tua melalui komunikasi dan pemantauan perkembangan belajar anak.\nMenumbuhkan kebiasaan disiplin, mandiri, serta peduli terhadap kebersihan dan lingkungan.",
        'history' => '',
        'owner_name' => 'Sukhriyatun Fitriyah, S.KM., M.Kes.',
        'owner_bio' => 'Dosen tetap yayasan di bidang Kesehatan Masyarakat, Universitas Wiralodra (UNWIR). Bidang kajiannya meliputi promosi kesehatan, sanitasi, pengolahan sampah, dan kesehatan lingkungan.',
        'owner_greeting' => '',
        'tutor_names' => 'Najwa',
        'bank_name' => '',
        'bank_account_number' => '',
        'bank_account_holder' => '',
        'announcement_text' => 'Mohon anak-anak datang sesuai jadwal agar pembelajaran dapat berlangsung kondusif. Terima kasih, Mamah.',
        'announcement_active' => '1',
    ],
    // Pembagian pelajaran sementara; jam belajar tetap mengikuti kelompok di bawah.
    'weekly_subjects' => [
        'Jumat' => 'Bahasa Inggris',
        'Sabtu' => 'Bahasa Indonesia dan IPAS',
        'Minggu' => 'Matematika',
    ],
    'timetable' => [
        'Jumat' => [
            ['13:00', '14:00', ['Calistung', 'Kelas 1', 'Kelas 2', 'Kelas 3', 'Kelas 4']],
            ['15:00', '16:00', ['Kelas 5', 'Kelas 6']],
        ],
        'Sabtu' => [
            ['12:00', '13:00', ['Kelas 5']],
            ['13:00', '14:00', ['Calistung', 'Kelas 1', 'Kelas 3']],
            ['14:00', '15:00', ['Kelas 2', 'Kelas 6']],
            ['15:00', '16:00', ['Kelas 4']],
        ],
        'Minggu' => [
            ['10:00', '11:00', ['Calistung', 'Kelas 2']],
            ['11:00', '12:00', ['Kelas 1', 'Kelas 3', 'Kelas 4']],
            ['12:00', '13:00', ['Kelas 5']],
            ['13:00', '14:00', ['Kelas 6']],
        ],
    ],
];
