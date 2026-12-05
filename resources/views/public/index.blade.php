@extends('layouts.public')

@section('title', 'BIMBA BRAVO Digital - Platform Bimbingan Belajar Calistung & SD Modern')

@section('content')
<!-- Hero Section (Figma Match: Warm, Bright & Friendly) -->
<section class="home-hero py-5" style="background: linear-gradient(180deg, var(--bb-bg-main) 0%, var(--bb-light-blue) 100%);">
    <div class="container py-lg-4">
        <div class="row align-items-center g-5">
            <div class="col-lg-10">
                
                <h1 class="display-4 fw-extrabold lh-sm mb-3" style="font-weight: 800; color: var(--bb-text-primary);">
                    Belajar Lebih Seru, <br>
                    <span style="color: var(--bb-blue);">Tumbuh Lebih</span> <span style="color: var(--bb-orange);">Percaya Diri.</span>
                </h1>
                
                <p class="lead mb-4" style="color: var(--bb-text-secondary); font-size: 1.15rem; line-height: 1.7;">
                    Bimbingan belajar anak ramah dan terpercaya untuk fondasi <strong>Calistung</strong> dan <strong>Sekolah Dasar</strong>. Memadukan tutor berdedikasi, metode <em>fun learning</em> yang ceria, serta portal pemantauan akademik digital yang mudah diakses orang tua kapan saja.
                </p>

                <div class="home-hero-actions d-flex flex-wrap gap-3 mb-4">
                    <a href="{{ route('public.registration') }}" class="btn btn-bimba-primary btn-lg shadow-sm">
                        <i class="bi bi-pencil-square"></i> Daftar Sekarang
                    </a>
                    <a href="{{ route('public.programs') }}" class="btn btn-bimba-outline-blue btn-lg">
                        <i class="bi bi-compass"></i> Lihat Program Belajar
                    </a>
                </div>

            </div>
        </div>
    </div>
</section>

<!-- Program Belajar Kami (Figma Match) -->
<section class="py-5" style="background-color: var(--bb-bg-main);">
    <div class="container py-3">
        <div class="d-flex justify-content-between align-items-end flex-wrap gap-2 mb-4">
            <div>
                <span class="badge-bimba-orange mb-2 d-inline-block">PROGRAM UNGGULAN</span>
                <h2 class="fw-extrabold mb-1" style="color: var(--bb-text-primary);">Program Belajar BIMBA BRAVO</h2>
                <p class="text-secondary mb-0">Dirancang khusus sesuai tahapan usia emas dan kurikulum sekolah terkini</p>
            </div>
            <a href="{{ route('public.programs') }}" class="btn btn-bimba-outline-blue">
                Lihat Semua Program <i class="bi bi-arrow-right ms-1"></i>
            </a>
        </div>

        <div class="row g-4">
            @foreach($programs as $prog)
                <div class="col-lg-6 col-md-6">
                    <div class="bimba-card h-100 d-flex flex-column p-4">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <span class="{{ $prog->category === 'calistung' ? 'badge-bimba-orange' : 'badge-bimba-blue' }}">
                                {{ strtoupper($prog->category) }}
                            </span>
                            <span class="small text-muted fw-semibold">
                                <i class="bi bi-clock me-1 text-primary"></i> {{ $prog->sessions_per_week ? $prog->sessions_per_week.'x / Minggu' : 'Jadwal: hubungi admin' }}
                            </span>
                        </div>
                        
                        <h4 class="fw-bold mb-2" style="color: var(--bb-text-primary);">{{ $prog->name }}</h4>
                        <div class="small text-muted mb-3"><i class="bi bi-tag-fill me-1" style="color: var(--bb-blue);"></i> {{ $prog->level_name }}</div>
                        
                        <p class="small flex-grow-1 mb-4" style="color: var(--bb-text-secondary); line-height: 1.6;">
                            {{ $prog->short_description }}
                        </p>

                        <div class="p-3 rounded-4 mb-4" style="background-color: var(--bb-extra-light); border: 1px solid var(--bb-border);">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <span class="small text-muted">Biaya Pendaftaran:</span>
                                <span class="fw-bold small" style="color: var(--bb-text-primary);">{{ $prog->registration_fee_label }}</span>
                            </div>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="small text-muted">SPP Bulanan:</span>
                                <span class="fw-extrabold fs-5" style="color: var(--bb-blue);">{{ $prog->monthly_fee_label }}</span>
                            </div>
                        </div>

                        <div class="d-grid gap-2">
                            <a href="{{ route('public.registration', ['program' => $prog->id]) }}" class="btn btn-bimba-primary btn-sm">
                                <i class="bi bi-pencil-square"></i> Daftar Program Ini
                            </a>
                            <a href="{{ route('public.programs.show', $prog->slug) }}" class="btn btn-bimba-soft-blue btn-sm text-center">
                                Detail Program
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Keunggulan BIMBA BRAVO (Kenapa Kami Berbeda) -->
<section class="py-5" style="background-color: #FFFFFF;">
    <div class="container py-3">
        <div class="text-center max-w-xl mx-auto mb-5" style="max-width: 650px;">
            <span class="badge-bimba-blue mb-2 d-inline-block">KENAPA BIMBA BRAVO</span>
            <h2 class="fw-extrabold" style="color: var(--bb-text-primary);">Lingkungan Belajar yang Ceria & Nyaman</h2>
            <p class="text-secondary">Kami memastikan setiap anak mendapatkan perhatian terbaik agar tumbuh menjadi pribadi yang cerdas dan percaya diri.</p>
        </div>

        <div class="row g-4">
            <div class="col-md-4">
                <div class="bimba-card p-4 h-100">
                    <div class="stat-icon orange mb-3">
                        <i class="bi bi-emoji-smile"></i>
                    </div>
                    <h5 class="fw-bold mb-2" style="color: var(--bb-text-primary);">Metode Fun Learning</h5>
                    <p class="small mb-0" style="color: var(--bb-text-secondary);">
                        Program Calistung berfokus pada membaca, menulis, dan berhitung dengan tiga pertemuan setiap minggu.
                    </p>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="bimba-card p-4 h-100">
                    <div class="stat-icon blue mb-3">
                        <i class="bi bi-people"></i>
                    </div>
                    <h5 class="fw-bold mb-2" style="color: var(--bb-text-primary);">Kelompok Belajar</h5>
                    <p class="small mb-0" style="color: var(--bb-text-secondary);">
                        Kelompok Calistung dan kelas 1–6 SD memiliki jadwal masing-masing setiap Jumat, Sabtu, dan Minggu.
                    </p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="bimba-card p-4 h-100">
                    <div class="stat-icon yellow mb-3">
                        <i class="bi bi-phone"></i>
                    </div>
                    <h5 class="fw-bold mb-2" style="color: var(--bb-text-primary);">Portal Pantau Orang Tua</h5>
                    <p class="small mb-0" style="color: var(--bb-text-secondary);">
                        Cek absensi, nilai latihan, E-Rapor, materi belajar, dan perkembangan anak secara transparan dari genggaman ponsel.
                    </p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="bimba-card p-4 h-100">
                    <div class="stat-icon blue mb-3">
                        <i class="bi bi-qr-code-scan"></i>
                    </div>
                    <h5 class="fw-bold mb-2" style="color: var(--bb-text-primary);">Pembayaran Online</h5>
                    <p class="small mb-0" style="color: var(--bb-text-secondary);">
                        Bayar tagihan melalui portal orang tua dengan metode pembayaran yang tersedia. Status pembayaran dan kuitansi dapat dilihat di menu Tagihan &amp; QRIS.
                    </p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="bimba-card p-4 h-100">
                    <div class="stat-icon orange mb-3">
                        <i class="bi bi-award"></i>
                    </div>
                    <h5 class="fw-bold mb-2" style="color: var(--bb-text-primary);">E-Rapor & Piagam Berkala</h5>
                    <p class="small mb-0" style="color: var(--bb-text-secondary);">
                        Laporan capaian belajar terstruktur dan sertifikat penghargaan yang memotivasi anak untuk terus berprestasi dengan gembira.
                    </p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="bimba-card p-4 h-100">
                    <div class="stat-icon blue mb-3">
                        <i class="bi bi-shield-check"></i>
                    </div>
                    <h5 class="fw-bold mb-2" style="color: var(--bb-text-primary);">Informasi Tempat Belajar</h5>
                    <p class="small mb-0" style="color: var(--bb-text-secondary);">
                        Hubungi Bimba Bravo untuk informasi lokasi dan fasilitas belajar yang tersedia.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Profil Pemilik -->
<section class="py-5" style="background: linear-gradient(180deg, #FFFFFF 0%, var(--bb-bg-alt) 100%);">
    <div class="container py-3">
        <div class="row align-items-center g-5">
            <div class="col-lg-4 text-center">
                <div class="position-relative d-inline-block">
                    <img src="{{ asset('images/pemilik-bimba-bravo.png') }}" alt="{{ $institution['owner_name'] }} — Pemilik Bimba Bravo" class="img-fluid rounded-4 shadow-sm border border-4 border-white" style="max-height: 420px; width: auto; object-fit: contain;" loading="lazy">
                    <div class="position-absolute bottom-0 start-50 translate-middle-x bg-white px-3 py-1 rounded-pill shadow-xs border text-nowrap mb-n2">
                        <span class="small fw-bold" style="color: var(--bb-dark-blue);">Pemilik Bimba Bravo</span>
                    </div>
                </div>
                <p class="small text-muted mt-3 mb-0">Bimbingan Belajar Calistung & SD</p>
            </div>
            
            <div class="col-lg-8">
                <span class="badge-bimba-yellow mb-2 d-inline-block">PROFIL PEMILIK</span>
                <h2 class="fw-extrabold mb-3" style="color: var(--bb-text-primary);">{{ $institution['owner_name'] }}</h2>
                <p class="lh-lg mb-3" style="color: var(--bb-text-secondary);">
                    {{ $institution['owner_bio'] }}
                </p>
                @if($institution['owner_greeting'])
                    <p class="lh-lg mb-3" style="color: var(--bb-text-secondary); white-space: pre-line;">{{ $institution['owner_greeting'] }}</p>
                @endif
                <p class="lh-lg mb-4" style="color: var(--bb-text-secondary);">
                    Dengan platform digital yang terintegrasi, para orang tua kini dapat senantiasa mendampingi dan memantau langkah demi langkah kemajuan belajar putra-putrinya secara transparan.
                </p>
                <div class="d-flex align-items-center gap-3">
                    <a href="{{ route('public.about') }}" class="btn btn-bimba-outline-blue">
                        Pelajari Profil Lembaga <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Cuplikan Galeri & Momen Seru Siswa -->
<section class="py-5" style="background-color: var(--bb-bg-main);">
    <div class="container py-3">
        <div class="d-flex justify-content-between align-items-end flex-wrap gap-2 mb-4">
            <div>
                <span class="badge-bimba-blue mb-2 d-inline-block">DOKUMENTASI BELAJAR</span>
                <h2 class="fw-extrabold mb-1" style="color: var(--bb-text-primary);">Keceriaan Belajar Siswa Kami</h2>
                <p class="text-secondary mb-0">Potret aktivitas harian, kegiatan kreatif, dan pencapaian siswa di kelas</p>
            </div>
            <a href="{{ route('public.gallery') }}" class="btn btn-bimba-outline-blue">
                Lihat Galeri Lengkap <i class="bi bi-arrow-right ms-1"></i>
            </a>
        </div>

        <div class="row g-4">
            @foreach($galleries as $gal)
                <div class="col-lg-4 col-md-6">
                    <div class="bimba-card h-100 overflow-hidden">
                        <img src="{{ $gal->image_url }}" alt="{{ $gal->title }}" class="img-fluid w-100" style="height: 220px; object-fit: cover;">
                        <div class="p-4">
                            <span class="badge-bimba-blue mb-2 small d-inline-block">{{ $gal->category }}</span>
                            <h5 class="fw-bold mb-2" style="color: var(--bb-text-primary);">{{ $gal->title }}</h5>
                            <p class="small mb-0" style="color: var(--bb-text-secondary);">{{ Str::limit($gal->description, 90) }}</p>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Section FAQ (Pertanyaan yang Sering Diajukan) -->
<section class="py-5" id="faq" style="background: linear-gradient(180deg, var(--bb-bg-main) 0%, #FFFFFF 100%);">
    <div class="container py-3">
        <div class="text-center max-w-lg mx-auto mb-5" style="max-width: 680px;">
            <span class="badge-bimba-orange mb-2 d-inline-block">TANYA JAWAB UMUM</span>
            <h2 class="fw-extrabold mb-2" style="color: var(--bb-text-primary);">Pertanyaan yang Sering Diajukan Orang Tua</h2>
            <p class="text-secondary mb-0">
                Temukan jawaban lengkap seputar sistem kelas kecil, metode belajar Calistung, jadwal, hingga pembayaran di BIMBA BRAVO.
            </p>
        </div>

        <div class="row g-4 justify-content-center">
            <div class="col-lg-8">
                <div class="accordion accordion-bimba" id="faqAccordion">
                    <!-- FAQ 1 -->
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="headingOne">
                            <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                                <i class="bi bi-people-fill me-3" style="color: var(--bb-orange);"></i>
                                Apa yang dimaksud dengan sistem "Kelas Kecil" di BIMBA BRAVO?
                            </button>
                        </h2>
                        <div id="collapseOne" class="accordion-collapse collapse show" aria-labelledby="headingOne" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                Belajar dilakukan dalam kelompok agar anak dapat berlatih bersama dan memperoleh pendampingan dari tutor. Di BIMBA BRAVO tersedia kelompok Calistung dan kelas 1–6 SD. Jumlah peserta serta penempatan kelompok dapat ditanyakan kepada admin; jadwalnya bisa dilihat pada menu Jadwal Bimbingan.
                            </div>
                        </div>
                    </div>

                    <!-- FAQ 2 -->
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="headingTwo">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                                <i class="bi bi-mortarboard-fill me-3" style="color: var(--bb-blue);"></i>
                                Berapa usia ideal anak untuk mulai mengikuti bimbingan Calistung?
                            </button>
                        </h2>
                        <div id="collapseTwo" class="accordion-collapse collapse" aria-labelledby="headingTwo" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                Program Calistung ditujukan untuk membangun kemampuan dasar membaca, menulis, dan berhitung. Kesiapan belajar setiap anak berbeda, sehingga pemilihan program sebaiknya mempertimbangkan kemampuan awal dan kenyamanan anak, bukan usia saja. Sampaikan usia serta kemampuan anak kepada admin untuk konsultasi program dan persyaratan penerimaan.
                            </div>
                        </div>
                    </div>

                    <!-- FAQ 3 -->
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="headingThree">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
                                <i class="bi bi-puzzle-fill me-3" style="color: var(--bb-dark-blue);"></i>
                                Apakah anak yang belum mengenal huruf sama sekali bisa langsung mendaftar?
                            </button>
                        </h2>
                        <div id="collapseThree" class="accordion-collapse collapse" aria-labelledby="headingThree" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                Orang tua dapat mengajukan pendaftaran dan menuliskan bahwa anak belum mengenal huruf pada kolom catatan perkembangan. Informasi tersebut membantu admin dan tutor memahami kebutuhan belajar awal anak. Penempatan kelompok dan penerimaan siswa akan dikonfirmasi setelah pendaftaran diperiksa.
                            </div>
                        </div>
                    </div>

                    <!-- FAQ 4 -->
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="headingFour">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFour" aria-expanded="false" aria-controls="collapseFour">
                                <i class="bi bi-calendar-x-fill me-3" style="color: var(--bb-orange);"></i>
                                Bagaimana jika anak berhalangan hadir karena sakit atau izin keluarga?
                            </button>
                        </h2>
                        <div id="collapseFour" class="accordion-collapse collapse" aria-labelledby="headingFour" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                Kabari admin atau tutor melalui WhatsApp dengan menyebutkan nama anak, kelompok belajar, tanggal, dan alasan tidak hadir. Kehadiran dapat dicatat sebagai sakit atau izin. Untuk kemungkinan sesi pengganti, tanyakan kepada admin karena penjadwalannya perlu disesuaikan dengan ketentuan dan ketersediaan kelas.
                            </div>
                        </div>
                    </div>

                    <!-- FAQ 5 -->
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="headingFive">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFive" aria-expanded="false" aria-controls="collapseFive">
                                <i class="bi bi-phone-fill me-3" style="color: var(--bb-blue);"></i>
                                Bagaimana cara orang tua memantau nilai dan absensi anak secara online?
                            </button>
                        </h2>
                        <div id="collapseFive" class="accordion-collapse collapse" aria-labelledby="headingFive" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                Masuk menggunakan akun orang tua, lalu buka menu Absensi & Kehadiran, Hasil Nilai Siswa, atau Progres & Milestone. Jika memiliki beberapa anak, pilih profil anak yang ingin dilihat terlebih dahulu. Informasi akan muncul setelah dicatat oleh pengelola; jika belum ada data, hubungi admin untuk konfirmasi.
                            </div>
                        </div>
                    </div>

                    <!-- FAQ 6 -->
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="headingSix">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseSix" aria-expanded="false" aria-controls="collapseSix">
                                <i class="bi bi-qr-code-scan me-3" style="color: var(--bb-orange);"></i>
                                Metode pembayaran apa saja yang didukung untuk SPP dan modul?
                            </button>
                        </h2>
                        <div id="collapseSix" class="accordion-collapse collapse" aria-labelledby="headingSix" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                Buka menu Tagihan & Pembayaran pada akun orang tua, pilih tagihan, lalu tekan Bayar. Pilihan pembayaran yang tersedia akan ditampilkan melalui Midtrans, misalnya transfer Virtual Account dan QRIS jika diaktifkan. Setelah pembayaran diverifikasi, status tagihan menjadi Lunas dan struk dapat dibuka. Saat ini transaksi masih dalam mode Sandbox untuk pengujian, sehingga tidak perlu mentransfer uang sungguhan.
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Callout Box Bantuan Tambahan -->
                <div class="p-4 rounded-4 mt-4 text-center d-flex flex-column flex-sm-row align-items-center justify-content-between gap-3 shadow-xs" style="background-color: var(--bb-light-orange); border: 1.5px solid rgba(255, 138, 0, 0.25);">
                    <div class="text-sm-start">
                        <h6 class="fw-bold mb-1" style="color: var(--bb-text-primary);">Masih memiliki pertanyaan lain yang belum terjawab?</h6>
                        <small class="text-secondary">Tim konselor ramah kami siap berdiskusi dan membantu konsultasi jadwal belajar ananda.</small>
                    </div>
                    <a href="{{ $contactUrl }}" target="_blank" class="btn btn-sm btn-success text-nowrap px-3 py-2 fw-bold d-inline-flex align-items-center gap-2">
                        <i class="bi bi-whatsapp"></i> Hubungi Bimba Bravo
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Call to Action Banner (Figma Match: Deep Blue with Orange CTA) -->
<section class="py-5 bg-white">
    <div class="container">
        <div class="p-5 rounded-4 text-center shadow-lg position-relative overflow-hidden" style="background: linear-gradient(135deg, var(--bb-dark-blue) 0%, #00567A 100%);">
            <div class="position-relative z-1 mx-auto" style="max-width: 680px;">
                <span class="badge-bimba-yellow mb-3 fs-6 d-inline-block">KONSULTASI GRATIS</span>
                <h2 class="display-6 fw-extrabold text-white mb-3">Siap Mengoptimalkan Potensi Emas Buah Hati Anda?</h2>
                <p class="lead text-white-50 mb-4" style="font-size: 1.1rem; line-height: 1.7;">
                    Daftarkan putra-putri Anda sekarang atau konsultasikan kebutuhan belajarnya bersama konselor pendidikan BIMBA BRAVO secara gratis.
                </p>
                <div class="d-flex justify-content-center flex-wrap gap-3">
                    <a href="{{ route('public.registration') }}" class="btn btn-bimba-primary btn-lg">
                        <i class="bi bi-pencil-square"></i> Daftar Online Sekarang
                    </a>
                    <a href="{{ $contactUrl }}" target="_blank" class="btn btn-bimba-secondary btn-lg" style="background-color: #25D366; border-color: #25D366;">
                        <i class="bi bi-whatsapp"></i> Hubungi Bimba Bravo
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
