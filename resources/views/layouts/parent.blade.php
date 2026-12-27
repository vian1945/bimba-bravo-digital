<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Portal Orang Tua & Siswa') - BIMBA BRAVO Digital</title>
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
    <!-- BIMBA BRAVO Theme CSS -->
    <link rel="stylesheet" href="{{ asset('css/bimba-theme.css').'?v='.filemtime(public_path('css/bimba-theme.css')) }}">

    <style>
        :root {
            --bb-sidebar-w: 260px;
        }

        body {
            background-color: var(--bb-bg-main);
            color: var(--bb-text-primary);
            margin: 0;
            padding: 0;
            overflow-x: hidden;
            min-height: 100vh;
        }

        /* Parent Sidebar (Deep Blue Gradient #0077A8) */
        .parent-sidebar {
            width: var(--bb-sidebar-w);
            background: linear-gradient(180deg, var(--bb-dark-blue) 0%, #00567A 100%);
            color: #E6F4FB;
            min-height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            z-index: 1040;
            transition: var(--bb-transition);
            overflow-y: auto;
            display: flex;
            flex-direction: column;
            box-shadow: 4px 0 20px rgba(0, 77, 112, 0.12);
        }

        .parent-sidebar .brand-header {
            padding: 18px 20px;
            background: #004D70;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .parent-sidebar .nav-category {
            font-size: 0.72rem;
            text-transform: uppercase;
            font-weight: 700;
            letter-spacing: 0.8px;
            color: rgba(255, 255, 255, 0.55);
            padding: 16px 20px 6px;
        }

        .parent-sidebar .nav-link {
            color: rgba(255, 255, 255, 0.85);
            font-weight: 500;
            font-size: 0.88rem;
            padding: 9px 16px;
            margin: 2px 12px;
            border-radius: var(--bb-radius-md);
            display: flex;
            align-items: center;
            gap: 12px;
            transition: var(--bb-transition);
            text-decoration: none;
        }

        .parent-sidebar .nav-link i {
            font-size: 1.1rem;
            color: rgba(255, 255, 255, 0.7);
            transition: color 0.2s;
        }

        .parent-sidebar .nav-link:hover {
            color: #ffffff;
            background-color: rgba(255, 255, 255, 0.12);
            transform: translateX(3px);
        }

        .parent-sidebar .nav-link:hover i {
            color: var(--bb-yellow);
        }

        .parent-sidebar .nav-link.active {
            color: #ffffff;
            background-color: var(--bb-orange);
            font-weight: 700;
            box-shadow: 0 4px 14px rgba(255, 138, 0, 0.35);
        }

        .parent-sidebar .nav-link.active i {
            color: #ffffff;
        }

        /* Content Wrapper */
        .parent-wrapper {
            margin-left: var(--bb-sidebar-w);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            transition: margin-left 0.3s;
        }

        /* Topbar */
        .parent-topbar {
            height: 68px;
            background: #ffffff;
            border-bottom: 1px solid var(--bb-border);
            padding: 0 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 1020;
            box-shadow: 0 2px 10px rgba(0, 119, 168, 0.03);
        }

        .avatar-circle {
            width: 34px;
            height: 34px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            background-color: var(--bb-light-orange);
            color: var(--bb-orange);
        }

        @media (max-width: 991.98px) {
            .parent-sidebar {
                margin-left: calc(-1 * var(--bb-sidebar-w));
            }
            .parent-sidebar.show {
                margin-left: 0;
            }
            .parent-wrapper {
                margin-left: 0;
            }
        }
    </style>
    @yield('styles')
</head>
<body class="parent-portal">

    <!-- Sidebar Samping Kiri (Parent Portal) -->
    <aside class="parent-sidebar" id="parentSidebar">
        <!-- Brand Header -->
        <div class="brand-header d-flex align-items-center justify-content-between">
            <a href="{{ route('parent.dashboard') }}" class="text-decoration-none d-flex align-items-center gap-2">
                <img src="{{ asset('images/logo-bimba-bravo-white.svg').'?v='.filemtime(public_path('images/logo-bimba-bravo-white.svg')) }}" height="32" alt="BIMBA BRAVO">
            </a>
            <button class="btn btn-sm text-white-50 d-lg-none" id="sidebarCloseBtn">
                <i class="bi bi-x-lg"></i>
            </button>
        </div>

        <nav class="py-2 flex-grow-1">
            <!-- Nav Section: Akademik & Siswa -->
            <div class="nav-category">Akademik & Siswa</div>
            <a href="{{ route('parent.dashboard') }}" class="nav-link {{ request()->routeIs('parent.dashboard') ? 'active' : '' }}">
                <i class="bi bi-grid-fill"></i> Ringkasan Dashboard
            </a>
            <a href="{{ route('parent.schedules.index') }}" class="nav-link {{ request()->routeIs('parent.schedules*') ? 'active' : '' }}">
                <i class="bi bi-calendar3"></i> Jadwal Bimbingan
            </a>
            <a href="{{ route('parent.attendances.index') }}" class="nav-link {{ request()->routeIs('parent.attendances*') ? 'active' : '' }}">
                <i class="bi bi-calendar-check"></i> Absensi & Kehadiran
            </a>
            <a href="{{ route('parent.grades.index') }}" class="nav-link {{ request()->routeIs('parent.grades*') ? 'active' : '' }}">
                <i class="bi bi-award-fill"></i> Hasil Nilai Siswa
            </a>
            <a href="{{ route('parent.progress.index') }}" class="nav-link {{ request()->routeIs('parent.progress*') ? 'active' : '' }}">
                <i class="bi bi-graph-up-arrow"></i> Progres & Milestone
            </a>

            <!-- Nav Section: Laporan & Materi -->
            <div class="nav-category">Laporan & Materi</div>
            <a href="{{ route('parent.report-cards.index') }}" class="nav-link {{ request()->routeIs('parent.report-cards*') ? 'active' : '' }}">
                <i class="bi bi-file-earmark-spreadsheet-fill"></i> E-Rapor Digital
            </a>
            <a href="{{ route('parent.certificates.index') }}" class="nav-link {{ request()->routeIs('parent.certificates*') ? 'active' : '' }}">
                <i class="bi bi-patch-check-fill"></i> Piagam & Sertifikat
            </a>
            <a href="{{ route('parent.materials.index') }}" class="nav-link {{ request()->routeIs('parent.materials*') ? 'active' : '' }}">
                <i class="bi bi-journal-text"></i> Belajar & Modul
            </a>

            <!-- Nav Section: Administrasi & Lainnya -->
            <div class="nav-category">Administrasi</div>
            <a href="{{ route('parent.invoices') }}" class="nav-link {{ request()->routeIs('parent.invoices*') ? 'active' : '' }}">
                <i class="bi bi-qr-code-scan"></i> Tagihan & QRIS
            </a>
            <a href="{{ route('parent.feedback.index') }}" class="nav-link {{ request()->routeIs('parent.feedback*') ? 'active' : '' }}">
                <i class="bi bi-chat-heart-fill"></i> Kritik & Saran
            </a>
            <a href="{{ route('home') }}" class="nav-link">
                <i class="bi bi-house-door-fill"></i> Halaman Publik
            </a>
        </nav>

        <!-- Sidebar Footer User Profile -->
        <div class="p-3 border-top" style="border-color: rgba(255,255,255,0.12) !important; background-color: rgba(0,0,0,0.1);">
            <div class="d-flex align-items-center justify-content-between mb-2">
                <div class="d-flex align-items-center gap-2">
                    <div class="avatar-circle" style="width: 32px; height: 32px; font-size: 0.8rem;">
                        {{ substr(Auth::user()->name, 0, 1) }}
                    </div>
                    <div class="overflow-hidden" style="max-width: 130px;">
                        <div class="fw-bold small text-white text-truncate">{{ Auth::user()->name }}</div>
                        <small class="text-white-50" style="font-size: 0.72rem;">Orang Tua / Wali</small>
                    </div>
                </div>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-sm btn-outline-light rounded-circle p-1" style="width: 30px; height: 30px;" title="Keluar dari akun">
                        <i class="bi bi-box-arrow-right"></i>
                    </button>
                </form>
            </div>
        </div>
    </aside>

    <!-- Main Wrapper Content -->
    <div class="parent-wrapper">
        <!-- Topbar -->
        <header class="parent-topbar">
            <div class="d-flex align-items-center gap-3">
                <button class="btn btn-outline-secondary btn-sm d-lg-none" id="sidebarToggleBtn">
                    <i class="bi bi-list fs-5"></i>
                </button>

                @php
                    $myChildren = Auth::user()->students()->with('program')->get();
                    $selectedId = session('selected_student_id');
                    $activeChild = $selectedId ? $myChildren->firstWhere('id', $selectedId) : $myChildren->first();
                    $unreadNotificationsCount = Auth::user()->notifications()->where('is_read', false)->count();
                @endphp

                <!-- Child Switcher (Compact & Elegant) -->
                @if($myChildren->count() > 0)
                    <div class="dropdown">
                        <button class="btn btn-sm rounded-pill border px-3 py-1 dropdown-toggle shadow-xs text-nowrap d-inline-flex align-items-center" type="button" data-bs-toggle="dropdown" style="background-color: var(--bb-extra-light);">
                            <i class="bi bi-person-heart me-1" style="color: var(--bb-orange);"></i>
                            <span class="fw-bold small" style="color: var(--bb-text-primary);">
                                Siswa: {{ $activeChild ? ($activeChild->nickname ?: Str::limit($activeChild->full_name, 14)) : 'Pilih Siswa' }}
                            </span>
                            @if($activeChild)
                                <span class="badge-bimba-blue ms-1" style="font-size: 0.68rem; padding: 2px 6px;">
                                    {{ $activeChild->program->category === 'calistung' ? 'Calistung' : 'SD' }}
                                </span>
                            @endif
                        </button>
                        <ul class="dropdown-menu shadow-md border-0 rounded-4 mt-2" style="min-width: 240px;">
                            <li class="dropdown-header small text-uppercase fw-bold text-muted">Pilih Profil Anak</li>
                            @foreach($myChildren as $child)
                                <li>
                                    <form action="{{ route('parent.students.switch', $child->id) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="dropdown-item py-2 d-flex justify-content-between align-items-center {{ $activeChild && $activeChild->id === $child->id ? 'active fw-bold' : '' }}">
                                            <div>
                                                <div class="small fw-semibold">{{ $child->full_name }}</div>
                                                <small class="text-muted" style="font-size: 0.72rem;">{{ $child->program->name ?? '-' }}</small>
                                            </div>
                                            <span class="badge {{ $activeChild && $activeChild->id === $child->id ? 'bg-white text-primary' : 'bg-light text-dark' }} ms-2" style="font-size: 0.68rem;">
                                                {{ $child->nickname ?: 'Anak' }}
                                            </span>
                                        </button>
                                    </form>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @else
                    <span class="badge-bimba-orange small"><i class="bi bi-info-circle me-1"></i> Belum ada siswa</span>
                @endif
            </div>

            <!-- Topbar Right Actions (Compact & Single-Line) -->
            <div class="d-flex align-items-center gap-2 flex-nowrap">
                <a href="{{ route('home') }}" class="btn btn-light btn-sm rounded-circle border p-0 d-none d-sm-inline-flex align-items-center justify-content-center" style="width: 36px; height: 36px;" title="Ke Beranda Website" target="_blank">
                    <i class="bi bi-globe text-secondary"></i>
                </a>

                <a href="{{ route('parent.notifications.index') }}" class="btn btn-light btn-sm rounded-circle position-relative border p-0 d-inline-flex align-items-center justify-content-center" style="width: 36px; height: 36px;" title="Notifikasi">
                    <i class="bi bi-bell-fill" style="color: var(--bb-dark-blue);"></i>
                    @if($unreadNotificationsCount > 0)
                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill" style="background-color: var(--bb-orange); font-size: 0.62rem;">
                            {{ $unreadNotificationsCount }}
                        </span>
                    @endif
                </a>

                <!-- User Dropdown (Truncated Name) -->
                <div class="dropdown">
                    <button class="btn btn-light btn-sm rounded-pill border px-2 py-1 d-flex align-items-center gap-2 shadow-xs" type="button" data-bs-toggle="dropdown" style="max-width: 170px;">
                        <div class="avatar-circle" style="width: 26px; height: 26px; font-size: 0.75rem; flex-shrink: 0;">
                            {{ substr(Auth::user()->name, 0, 1) }}
                        </div>
                        <span class="fw-semibold small text-truncate d-none d-md-inline" style="color: var(--bb-text-primary); max-width: 90px;">
                            {{ Auth::user()->name }}
                        </span>
                        <i class="bi bi-chevron-down small text-muted" style="font-size: 0.7rem;"></i>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end shadow-md border-0 rounded-4 mt-2">
                        <li><a class="dropdown-item py-2" href="{{ route('home') }}"><i class="bi bi-house-door me-2"></i> Halaman Publik & Modul</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item py-2" href="{{ route('parent.students.index') }}"><i class="bi bi-people me-2"></i> Profil Anak</a></li>
                        <li><a class="dropdown-item py-2" href="{{ route('parent.invoices') }}"><i class="bi bi-receipt me-2"></i> Riwayat Pembayaran</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="dropdown-item py-2 text-danger">
                                    <i class="bi bi-box-arrow-right me-2"></i> Keluar
                                </button>
                            </form>
                        </li>
                    </ul>
                </div>

                <form action="{{ route('logout') }}" method="POST" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-outline-danger btn-sm rounded-pill px-2 py-1 text-nowrap d-inline-flex align-items-center gap-1" title="Keluar dari Akun">
                        <i class="bi bi-box-arrow-right"></i> <span class="d-none d-lg-inline">Keluar</span>
                    </button>
                </form>
            </div>
        </header>

        <!-- Main Content Area -->
        <main class="p-4 flex-grow-1">
            <!-- Flash Messages -->
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show rounded-4 shadow-sm d-flex align-items-center mb-4 border-0" style="background-color: #d1fae5; color: #065f46;" role="alert">
                    <i class="bi bi-check-circle-fill fs-5 me-2 text-success"></i>
                    <div class="fw-medium">{{ session('success') }}</div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show rounded-4 shadow-sm d-flex align-items-center mb-4 border-0" style="background-color: #fee2e2; color: #991b1b;" role="alert">
                    <i class="bi bi-exclamation-triangle-fill fs-5 me-2 text-danger"></i>
                    <div class="fw-medium">{{ session('error') }}</div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if(session('warning'))
                <div class="alert alert-warning alert-dismissible fade show rounded-4 shadow-sm d-flex align-items-center mb-4 border-0" style="background-color: #fef3c7; color: #92400e;" role="alert">
                    <i class="bi bi-exclamation-circle-fill fs-5 me-2 text-warning"></i>
                    <div class="fw-medium">{{ session('warning') }}</div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @yield('content')
        </main>

        <!-- Footer -->
        <footer class="bg-white border-top py-3 text-secondary small text-center mt-auto">
            <div class="container-fluid">
                &copy; {{ date('Y') }} <strong>BIMBA BRAVO Digital</strong> - Portal Layanan Keluarga. Butuh bantuan? <a href="https://wa.me/6281234567890" target="_blank" class="text-decoration-none fw-bold" style="color: var(--bb-blue);"><i class="bi bi-whatsapp text-success"></i> Chat WhatsApp</a>
            </div>
        </footer>
    </div>

    <!-- Bootstrap 5.3 Bundle JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Sidebar Mobile Toggle Script -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('.mobile-records').forEach(table => {
                const labels = Array.from(table.querySelectorAll('thead th'), th => th.textContent.trim());
                table.querySelectorAll('tbody tr').forEach(row => {
                    Array.from(row.cells).forEach((cell, index) => {
                        if (!cell.hasAttribute('colspan')) cell.dataset.label = labels[index] || '';
                    });
                });
            });
            const sidebar = document.getElementById('parentSidebar');
            const toggleBtn = document.getElementById('sidebarToggleBtn');
            const closeBtn = document.getElementById('sidebarCloseBtn');

            if (toggleBtn && sidebar) {
                toggleBtn.addEventListener('click', function() {
                    sidebar.classList.toggle('show');
                });
            }

            if (closeBtn && sidebar) {
                closeBtn.addEventListener('click', function() {
                    sidebar.classList.remove('show');
                });
            }
        });
    </script>

    @yield('scripts')
</body>
</html>
