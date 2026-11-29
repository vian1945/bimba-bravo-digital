<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'BIMBA BRAVO Digital - Platform Bimbingan Belajar Calistung & SD Modern')</title>
    <!-- Favicon -->
    <link rel="icon" type="image/svg+xml" href="{{ asset('images/logo-bimba-bravo.svg').'?v='.filemtime(public_path('images/logo-bimba-bravo.svg')) }}">
    <!-- Google Fonts: Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <!-- Bootstrap 5.3 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <!-- BIMBA BRAVO Official Theme & Design System -->
    <link rel="stylesheet" href="{{ asset('css/bimba-theme.css').'?v='.filemtime(public_path('css/bimba-theme.css')) }}">
    
    @yield('styles')
</head>
<body class="public-site">

    <!-- Main Navbar (Clean & Spacious) -->
    <nav class="navbar navbar-expand-lg navbar-bimba sticky-top py-2">
        <div class="container d-flex align-items-center justify-content-between">
            <!-- Brand Logo -->
            <a class="navbar-brand d-flex align-items-center gap-2 py-1 m-0" href="{{ route('home') }}">
                <img src="{{ asset('images/logo-bimba-bravo.svg').'?v='.filemtime(public_path('images/logo-bimba-bravo.svg')) }}" alt="BIMBA BRAVO Digital" height="42" class="d-inline-block">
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
            <div class="public-nav-actions d-flex align-items-center gap-2">
                @guest
                    <a href="{{ route('login') }}" class="btn btn-bimba-outline-blue btn-sm px-3">
                        <i class="bi bi-box-arrow-in-right me-1"></i> Masuk
                    </a>
                    <a href="{{ route('public.registration') }}" class="btn btn-bimba-primary btn-sm px-3 shadow-sm d-none d-sm-inline-flex">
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
                <button class="public-menu-toggle btn btn-light rounded-pill px-3 py-1 border d-inline-flex align-items-center gap-2 shadow-xs ms-1" type="button" data-bs-toggle="offcanvas" data-bs-target="#sidebarPublicMenu" aria-controls="sidebarPublicMenu" aria-label="Buka menu navigasi">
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
                <img src="{{ asset('images/logo-bimba-bravo-white.svg').'?v='.filemtime(public_path('images/logo-bimba-bravo-white.svg')) }}" alt="BIMBA BRAVO" height="34">
            </div>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" aria-label="Close"></button>
        </div>

        <div class="offcanvas-body p-4 d-flex flex-column justify-content-between">
            <div>
                @guest
                <a href="{{ route('public.registration') }}" class="btn btn-bimba-primary w-100 mb-3 d-sm-none">Daftar Bimbel</a>
                @endguest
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
                    <a href="{{ $contactUrl }}" target="_blank" class="btn btn-success btn-sm w-100 py-2 fw-bold d-flex align-items-center justify-content-center gap-2">
                        <i class="bi bi-chat-text"></i> Hubungi Bimba Bravo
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
    @if($institution['institution_whatsapp'])
    <a href="{{ $contactUrl }}" target="_blank" rel="noopener noreferrer" class="btn-whatsapp-float" title="Hubungi Bimba Bravo">
        <i class="bi bi-whatsapp"></i>
    </a>
    @endif

    <!-- Footer (Deep Blue matching Figma) -->
    <footer class="footer-bimba pt-5">
        <div class="container">
            <div class="row g-4 pb-4">
                <div class="col-lg-4 col-md-6">
                    <div class="mb-3">
                        <img src="{{ asset('images/logo-bimba-bravo-white.svg').'?v='.filemtime(public_path('images/logo-bimba-bravo-white.svg')) }}" alt="BIMBA BRAVO Digital" height="46">
                    </div>
                    <p class="small text-white-50 mb-2">
                        {{ $institution['institution_tagline'] }}
                    </p>
                    <p class="small text-white-50 mb-3" style="line-height: 1.6;">
                        {{ $institution['about_short'] }}
                    </p>
                    <div class="d-flex gap-2">
                        @foreach(['instagram' => 'Instagram', 'tiktok' => 'TikTok', 'facebook' => 'Facebook'] as $network => $label)
                            @if($institution['social_'.$network])
                                <a href="{{ $institution['social_'.$network] }}" target="_blank" rel="noopener noreferrer" aria-label="{{ $label }} Bimba Bravo" class="btn btn-sm btn-outline-light"><i class="bi bi-{{ $network }}"></i> {{ $label }}</a>
                            @endif
                        @endforeach
                    </div>
                </div>

                <div class="col-lg-2 col-md-6">
                    <h6 class="text-uppercase fw-bold mb-3" style="color: var(--bb-yellow); letter-spacing: 0.5px;">Program Bimbel</h6>
                    <ul class="list-unstyled small d-flex flex-column gap-2">
                        <li><a href="{{ route('public.programs', ['category' => 'calistung']) }}">Program Calistung</a></li>
                        <li><a href="{{ route('public.programs', ['category' => 'sd']) }}">Program SD Kelas 1–6</a></li>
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
                        @if($institution['institution_address'])<li>{{ $institution['institution_address'] }}</li>@endif
                        @if($institution['institution_phone'])<li>Telepon: {{ $institution['institution_phone'] }}</li>@endif
                        @if($institution['institution_whatsapp'])<li>WhatsApp: {{ $institution['institution_whatsapp'] }}</li>@endif
                        <li><a href="mailto:{{ $institution['institution_email'] }}">{{ $institution['institution_email'] }}</a></li>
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
