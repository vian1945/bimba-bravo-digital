<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'BIMBA BRAVO Digital - Platform Bimbingan Belajar Calistung & SD Modern')</title>
    <!-- Favicon -->
    <link rel="icon" type="image/svg+xml" href="{{ asset('images/logo-bimba-bravo.svg') }}">
    <!-- Google Fonts: Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <!-- Bootstrap 5.3 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <!-- BIMBA BRAVO Official Theme & Design System -->
    <link rel="stylesheet" href="{{ asset('css/bimba-theme.css') }}">
    
    @yield('styles')
</head>
<body>

    <!-- Top Info Bar (Dark Blue) -->
    <div class="top-info-bar py-1">
        <div class="container d-flex justify-content-between align-items-center flex-wrap gap-2">
            <div class="d-flex align-items-center gap-3 small">
                <span><i class="bi bi-clock me-1" style="color: var(--bb-yellow);"></i> Senin - Sabtu: 08.00 - 17.30 WIB</span>
                <span class="d-none d-md-inline"><i class="bi bi-geo-alt me-1" style="color: var(--bb-yellow);"></i> Rawamangun, Jakarta Timur</span>
            </div>
            <div class="d-flex align-items-center gap-3 small">
                <a href="https://wa.me/6281234567890?text=Halo%20Admin%20BIMBA%20BRAVO,%20saya%20ingin%20konsultasi%20bimbingan%20belajar" target="_blank" class="text-white text-decoration-none">
                    <i class="bi bi-whatsapp text-success me-1"></i> WhatsApp: 0812-3456-7890
                </a>
                @if(Auth::check())
                    <span class="text-white-50">|</span>
                    <a href="{{ Auth::user()->role === 'admin' ? route('admin.dashboard') : (Auth::user()->role === 'tutor' ? route('tutor.dashboard') : route('parent.dashboard')) }}" class="fw-bold text-decoration-none" style="color: var(--bb-yellow);">
                        <i class="bi bi-speedometer2 me-1"></i> Dashboard ({{ Auth::user()->name }})
                    </a>
                @endif
            </div>
        </div>
    </div>

    <!-- Main Navbar (Clean & Spacious) -->
    <nav class="navbar navbar-expand-lg navbar-bimba sticky-top py-2">
        <div class="container d-flex align-items-center justify-content-between">
            <!-- Brand Logo -->
            <a class="navbar-brand d-flex align-items-center gap-2 py-1 m-0" href="{{ route('home') }}">
                <img src="{{ asset('images/logo-bimba-bravo.svg') }}" alt="BIMBA BRAVO Digital" height="42" class="d-inline-block">
            </a>

            <!-- Core Essential Links (Center) -->
            <ul class="navbar-nav mx-auto mb-0 d-none d-lg-flex flex-row gap-4">
                <li class="nav-item">
                    <a class="nav-link px-2 fw-semibold {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Beranda</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link px-2 fw-semibold {{ request()->routeIs('public.programs*') ? 'active' : '' }}" href="{{ route('public.programs') }}">Program Bimbel</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link px-2 fw-semibold {{ request()->routeIs('public.products*') ? 'active' : '' }}" href="{{ route('public.products') }}">Modul Belajar</a>
                </li>
            </ul>

            <!-- Right Actions & Sidebar Drawer Trigger -->
            <div class="d-flex align-items-center gap-2">
                @guest
                    <a href="{{ route('login') }}" class="btn btn-bimba-outline-blue btn-sm px-3">
                        <i class="bi bi-box-arrow-in-right me-1"></i> Masuk
                    </a>
                    <a href="{{ route('public.registration') }}" class="btn btn-bimba-primary btn-sm px-3 shadow-sm">
                        <i class="bi bi-pencil-square me-1"></i> Daftar Bimbel
                    </a>
                @else
                    <a href="{{ Auth::user()->role === 'admin' ? route('admin.dashboard') : (Auth::user()->role === 'tutor' ? route('tutor.dashboard') : route('parent.dashboard')) }}" class="btn btn-bimba-secondary btn-sm px-3 shadow-sm">
                        <i class="bi bi-speedometer2 me-1"></i> Dashboard
                    </a>
                    <a href="{{ route('public.registration') }}" class="btn btn-bimba-primary btn-sm px-3 d-none d-sm-inline-flex">
                        <i class="bi bi-pencil-square me-1"></i> Daftar Siswa
                    </a>
                    <form action="{{ route('logout') }}" method="POST" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-outline-danger btn-sm px-2" title="Keluar / Logout">
                            <i class="bi bi-box-arrow-right"></i>
                        </button>
                    </form>
                @endguest

                <!-- Tombol Menu Samping (Offcanvas Drawer) -->
                <button class="btn btn-light rounded-pill px-3 py-1 border d-inline-flex align-items-center gap-2 shadow-xs ms-1" type="button" data-bs-toggle="offcanvas" data-bs-target="#sidebarPublicMenu" aria-controls="sidebarPublicMenu">
                    <i class="bi bi-grid-fill" style="color: var(--bb-blue);"></i>
                    <span class="fw-bold small d-none d-sm-inline" style="color: var(--bb-text-primary);">Menu</span>
                </button>
            </div>
        </div>
    </nav>

    <!-- Offcanvas Sidebar Menu (Navigasi Lengkap Samping) -->
    <div class="offcanvas offcanvas-end shadow-lg" tabindex="-1" id="sidebarPublicMenu" aria-labelledby="sidebarPublicMenuLabel" style="width: 380px; max-width: 90vw;">
        <div class="offcanvas-header p-3 border-bottom" style="background: linear-gradient(135deg, var(--bb-dark-blue) 0%, #005F87 100%);">
            <div class="d-flex align-items-center gap-2">
                <img src="{{ asset('images/logo-bimba-bravo-white.svg') }}" alt="BIMBA BRAVO" height="34">
            </div>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" aria-label="Close"></button>
        </div>

        <div class="offcanvas-body p-4 d-flex flex-column justify-content-between">
            <div>
                <!-- Brand Info Greeting -->
                <div class="p-3 rounded-4 mb-4" style="background-color: var(--bb-light-blue); border: 1px solid rgba(0,150,199,0.2);">
                    <div class="d-flex align-items-center gap-2 mb-1">
                        <i class="bi bi-stars" style="color: var(--bb-orange);"></i>
                        <span class="fw-bold small" style="color: var(--bb-dark-blue);">BIMBA BRAVO Digital</span>
                    </div>
                    <p class="small text-secondary mb-0" style="line-height: 1.5;">Layanan bimbingan belajar Calistung & SD modern berfokus pada fondasi akademik anak.</p>
                </div>

                <!-- Group 1: Program & Belajar -->
                <div class="mb-4">
                    <div class="small fw-bold text-uppercase text-muted mb-2 px-1" style="font-size: 0.75rem; letter-spacing: 0.5px;">Program & Pembelajaran</div>
                    <div class="d-flex flex-column gap-1">
                        <a href="{{ route('home') }}" class="nav-link-side py-2 px-3 rounded-3 d-flex align-items-center justify-content-between {{ request()->routeIs('home') ? 'active' : '' }}">
                            <span><i class="bi bi-house-door me-2" style="color: var(--bb-blue);"></i> Beranda</span>
                            <i class="bi bi-chevron-right small text-muted"></i>
                        </a>
                        <a href="{{ route('public.programs') }}" class="nav-link-side py-2 px-3 rounded-3 d-flex align-items-center justify-content-between {{ request()->routeIs('public.programs*') ? 'active' : '' }}">
                            <span><i class="bi bi-mortarboard me-2" style="color: var(--bb-orange);"></i> Program Bimbel</span>
                            <span class="badge-bimba-orange" style="font-size: 0.68rem;">Calistung & SD</span>
                        </a>
                        <a href="{{ route('public.products') }}" class="nav-link-side py-2 px-3 rounded-3 d-flex align-items-center justify-content-between {{ request()->routeIs('public.products*') ? 'active' : '' }}">
                            <span><i class="bi bi-book me-2" style="color: var(--bb-blue);"></i> Modul & Buku Belajar</span>
                            <i class="bi bi-chevron-right small text-muted"></i>
                        </a>
                        <a href="{{ route('public.schedule') }}" class="nav-link-side py-2 px-3 rounded-3 d-flex align-items-center justify-content-between {{ request()->routeIs('public.schedule') ? 'active' : '' }}">
                            <span><i class="bi bi-calendar3 me-2" style="color: var(--bb-blue);"></i> Jadwal Bimbingan</span>
                            <i class="bi bi-chevron-right small text-muted"></i>
                        </a>
                    </div>
                </div>

                <!-- Group 2: Tentang & Guru -->
                <div class="mb-4">
                    <div class="small fw-bold text-uppercase text-muted mb-2 px-1" style="font-size: 0.75rem; letter-spacing: 0.5px;">Lembaga & Guru</div>
                    <div class="d-flex flex-column gap-1">
                        <a href="{{ route('public.about') }}" class="nav-link-side py-2 px-3 rounded-3 d-flex align-items-center justify-content-between {{ request()->routeIs('public.about') ? 'active' : '' }}">
                            <span><i class="bi bi-info-circle me-2" style="color: var(--bb-dark-blue);"></i> Tentang Kami</span>
                            <i class="bi bi-chevron-right small text-muted"></i>
                        </a>
                        <a href="{{ route('public.tutors') }}" class="nav-link-side py-2 px-3 rounded-3 d-flex align-items-center justify-content-between {{ request()->routeIs('public.tutors') ? 'active' : '' }}">
                            <span><i class="bi bi-person-badge me-2" style="color: var(--bb-dark-blue);"></i> Profil Tutor Pembimbing</span>
                            <i class="bi bi-chevron-right small text-muted"></i>
                        </a>
                        <a href="{{ route('public.gallery') }}" class="nav-link-side py-2 px-3 rounded-3 d-flex align-items-center justify-content-between {{ request()->routeIs('public.gallery') ? 'active' : '' }}">
                            <span><i class="bi bi-images me-2" style="color: var(--bb-dark-blue);"></i> Galeri Kegiatan & Prestasi</span>
                            <i class="bi bi-chevron-right small text-muted"></i>
                        </a>
                        <a href="{{ route('public.contact') }}" class="nav-link-side py-2 px-3 rounded-3 d-flex align-items-center justify-content-between {{ request()->routeIs('public.contact') ? 'active' : '' }}">
                            <span><i class="bi bi-chat-dots me-2" style="color: var(--bb-dark-blue);"></i> Kontak & Kritik Saran</span>
                            <i class="bi bi-chevron-right small text-muted"></i>
                        </a>
                        <a href="{{ route('home') }}#faq" class="nav-link-side py-2 px-3 rounded-3 d-flex align-items-center justify-content-between">
                            <span><i class="bi bi-question-circle me-2" style="color: var(--bb-orange);"></i> Tanya Jawab (FAQ)</span>
                            <i class="bi bi-chevron-right small text-muted"></i>
                        </a>
                    </div>
                </div>

                <!-- Group 3: Layanan & WhatsApp Langsung -->
                <div class="mb-4 p-3 rounded-4" style="background-color: var(--bb-extra-light); border: 1px solid var(--bb-border);">
                    <div class="fw-bold small mb-2" style="color: var(--bb-text-primary);"><i class="bi bi-headset me-1" style="color: var(--bb-orange);"></i> Butuh Bantuan / Konsultasi?</div>
                    <p class="small text-muted mb-3" style="font-size: 0.8rem;">Konsultasikan kebutuhan belajar ananda atau jadwal kelas bersama tim konselor BIMBA BRAVO.</p>
                    <a href="https://wa.me/6281234567890?text=Halo%20Admin%20BIMBA%20BRAVO,%20saya%20ingin%20konsultasi%20bimbingan%20belajar" target="_blank" class="btn btn-success btn-sm w-100 py-2 fw-bold d-flex align-items-center justify-content-center gap-2">
                        <i class="bi bi-whatsapp"></i> Chat WhatsApp Resmi
                    </a>
                </div>
            </div>

            <!-- Footer of Sidebar Drawer -->
            <div class="pt-3 border-top">
                @guest
                    <div class="d-grid gap-2">
                        <a href="{{ route('login') }}" class="btn btn-bimba-outline-blue w-100 py-2">
                            <i class="bi bi-box-arrow-in-right me-1"></i> Masuk ke Akun
                        </a>
                        <a href="{{ route('register') }}" class="btn btn-light w-100 py-2 border small" style="color: var(--bb-text-primary);">
                            <i class="bi bi-person-plus me-1"></i> Buat Akun Baru
                        </a>
                    </div>
                @else
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <div class="fw-bold small" style="color: var(--bb-text-primary);">{{ Auth::user()->name }}</div>
                            <small class="text-muted text-capitalize">{{ Auth::user()->role }}</small>
                        </div>
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-sm btn-outline-danger px-3 rounded-pill">
                                <i class="bi bi-box-arrow-right me-1"></i> Keluar
                            </button>
                        </form>
                    </div>
                @endguest
            </div>
        </div>
    </div>

    <!-- Flash Alerts -->
    <div class="container mt-3">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show rounded-4 shadow-sm d-flex align-items-center border-0" style="background-color: #d1fae5; color: #065f46;" role="alert">
                <i class="bi bi-check-circle-fill fs-5 me-2 text-success"></i>
                <div class="fw-medium">{{ session('success') }}</div>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show rounded-4 shadow-sm d-flex align-items-center border-0" style="background-color: #fee2e2; color: #991b1b;" role="alert">
                <i class="bi bi-exclamation-triangle-fill fs-5 me-2 text-danger"></i>
                <div class="fw-medium">{{ session('error') }}</div>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if(session('warning'))
            <div class="alert alert-warning alert-dismissible fade show rounded-4 shadow-sm d-flex align-items-center border-0" style="background-color: #fef3c7; color: #92400e;" role="alert">
                <i class="bi bi-exclamation-circle-fill fs-5 me-2 text-warning"></i>
                <div class="fw-medium">{{ session('warning') }}</div>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
    </div>

    <!-- Main Content -->
    <main class="flex-grow-1">
        @yield('content')
    </main>

    <!-- Floating WhatsApp Button -->
    <a href="https://wa.me/6281234567890?text=Halo%20Admin%20BIMBA%20BRAVO,%20saya%20ingin%20konsultasi%20program%20bimbingan%20belajar" target="_blank" class="btn-whatsapp-float" title="Konsultasi via WhatsApp">
        <i class="bi bi-whatsapp"></i>
    </a>

    <!-- Footer (Deep Blue matching Figma) -->
    <footer class="footer-bimba pt-5">
        <div class="container">
            <div class="row g-4 pb-4">
                <div class="col-lg-4 col-md-6">
                    <div class="mb-3">
                        <img src="{{ asset('images/logo-bimba-bravo-white.svg') }}" alt="BIMBA BRAVO Digital" height="46">
                    </div>
                    <p class="small text-white-50 mb-2">
                        <em>Learn Today For A Brighter Tomorrow.</em>
                    </p>
                    <p class="small text-white-50 mb-3" style="line-height: 1.6;">
                        Lembaga bimbingan belajar anak ramah dan terpercaya. Mengembangkan fondasi Calistung dan SD dengan metode menyenangkan serta pemantauan akademik terintegrasi secara digital.
                    </p>
                    <div class="d-flex gap-2">
                        <a href="#" class="btn btn-sm btn-outline-light rounded-circle" style="width: 36px; height: 36px; display: inline-flex; align-items: center; justify-content: center;"><i class="bi bi-instagram"></i></a>
                        <a href="#" class="btn btn-sm btn-outline-light rounded-circle" style="width: 36px; height: 36px; display: inline-flex; align-items: center; justify-content: center;"><i class="bi bi-facebook"></i></a>
                        <a href="#" class="btn btn-sm btn-outline-light rounded-circle" style="width: 36px; height: 36px; display: inline-flex; align-items: center; justify-content: center;"><i class="bi bi-youtube"></i></a>
                        <a href="https://wa.me/6281234567890" target="_blank" class="btn btn-sm btn-outline-success rounded-circle bg-success text-white" style="width: 36px; height: 36px; display: inline-flex; align-items: center; justify-content: center;"><i class="bi bi-whatsapp"></i></a>
                    </div>
                </div>

                <div class="col-lg-2 col-md-6">
                    <h6 class="text-uppercase fw-bold mb-3" style="color: var(--bb-yellow); letter-spacing: 0.5px;">Program Bimbel</h6>
                    <ul class="list-unstyled small d-flex flex-column gap-2">
                        <li><a href="{{ route('public.programs', ['category' => 'calistung']) }}"><i class="bi bi-chevron-right text-warning me-1"></i> Calistung Ceria</a></li>
                        <li><a href="{{ route('public.programs', ['category' => 'sd']) }}"><i class="bi bi-chevron-right text-warning me-1"></i> Tematik SD 1-3</a></li>
                        <li><a href="{{ route('public.programs', ['category' => 'sd']) }}"><i class="bi bi-chevron-right text-warning me-1"></i> Sukses SD 4-6</a></li>
                        <li><a href="{{ route('public.programs') }}"><i class="bi bi-chevron-right text-warning me-1"></i> Semua Program</a></li>
                    </ul>
                </div>

                <div class="col-lg-2 col-md-6">
                    <h6 class="text-uppercase fw-bold mb-3" style="color: var(--bb-yellow); letter-spacing: 0.5px;">Navigasi</h6>
                    <ul class="list-unstyled small d-flex flex-column gap-2">
                        <li><a href="{{ route('public.about') }}">Tentang Kami</a></li>
                        <li><a href="{{ route('public.tutors') }}">Profil Tutor</a></li>
                        <li><a href="{{ route('public.schedule') }}">Jadwal Bimbingan</a></li>
                        <li><a href="{{ route('public.products') }}">Modul Belajar</a></li>
                        <li><a href="{{ route('public.gallery') }}">Galeri & Prestasi</a></li>
                        <li><a href="{{ route('public.contact') }}">Hubungi Kami</a></li>
                        <li><a href="{{ route('home') }}#faq">Tanya Jawab (FAQ)</a></li>
                    </ul>
                </div>

                <div class="col-lg-4 col-md-6">
                    <h6 class="text-uppercase fw-bold mb-3" style="color: var(--bb-yellow); letter-spacing: 0.5px;">Kantor & Layanan</h6>
                    <ul class="list-unstyled small d-flex flex-column gap-2 text-white-50">
                        <li><i class="bi bi-geo-alt-fill text-warning me-2"></i> Jl. Anggrek Ceria Raya No. 12, Rawamangun, Jakarta Timur</li>
                        <li><i class="bi bi-telephone-fill text-warning me-2"></i> (021) 4786-234</li>
                        <li><i class="bi bi-whatsapp text-success me-2"></i> 0812-3456-7890 (Layanan WhatsApp)</li>
                        <li><i class="bi bi-envelope-fill text-warning me-2"></i> halo@bimbabravo.id</li>
                        <li class="pt-2">
                            <span class="badge rounded-pill px-3 py-2" style="background-color: rgba(255,255,255,0.12); color: #FFFFFF;">
                                <i class="bi bi-qr-code-scan me-1 text-warning"></i> Mendukung Pembayaran QRIS Dinamis Midtrans
                            </span>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="footer-bottom py-3 small text-white-50">
                <div class="row align-items-center">
                    <div class="col-md-6 text-center text-md-start mb-2 mb-md-0">
                        &copy; {{ date('Y') }} <strong>BIMBA BRAVO Digital</strong>. Hak cipta dilindungi undang-undang.
                    </div>
                    <div class="col-md-6 text-center text-md-end">
                        <a href="{{ route('login') }}" class="text-white-50 text-decoration-none me-3"><i class="bi bi-box-arrow-in-right me-1"></i> Masuk ke Akun</a>
                        <a href="{{ route('home') }}#faq" class="text-white-50 text-decoration-none">Bantuan & FAQ</a>
                    </div>
                </div>
            </div>
        </div>
    </footer>

    <!-- Bootstrap 5.3 Bundle JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @yield('scripts')
</body>
</html>
