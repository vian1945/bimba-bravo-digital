<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Dashboard') - BIMBA BRAVO Digital</title>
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
    <!-- Chart.js for DB Charts -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        :root {
            --bb-sidebar-w: 265px;
        }

        body {
            background-color: var(--bb-bg-main);
            color: var(--bb-text-primary);
            margin: 0;
            padding: 0;
            overflow-x: hidden;
        }

        /* Sidebar (Figma Match: Deep Blue #0077A8) */
        .admin-sidebar {
            width: var(--bb-sidebar-w);
            background: linear-gradient(180deg, var(--bb-dark-blue) 0%, #00567A 100%);
            color: #E6F4FB;
            height: 100vh;
            height: 100dvh;
            min-height: 0;
            position: fixed;
            top: 0;
            left: 0;
            z-index: 1040;
            transition: var(--bb-transition);
            overflow: hidden;
            display: flex;
            flex-direction: column;
            box-shadow: 4px 0 20px rgba(0, 77, 112, 0.12);
        }

        .admin-sidebar .brand-header {
            flex-shrink: 0;
            padding: 18px 20px;
            background: #004D70;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .admin-sidebar .nav-category {
            font-size: 0.72rem;
            text-transform: uppercase;
            font-weight: 700;
            letter-spacing: 0.8px;
            color: rgba(255, 255, 255, 0.55);
            padding: 16px 20px 6px;
        }

        .admin-sidebar > nav {
            flex: 1 1 0;
            min-height: 0;
            overflow-y: auto;
            overflow-x: hidden;
            overscroll-behavior-y: contain;
            scrollbar-width: thin;
            -webkit-overflow-scrolling: touch;
        }

        .admin-sidebar > .mt-auto { flex-shrink: 0; }

        .admin-sidebar .nav-link {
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

        .admin-sidebar .nav-link i {
            font-size: 1.1rem;
            color: rgba(255, 255, 255, 0.7);
            transition: color 0.2s;
        }

        .admin-sidebar .nav-link:hover {
            color: #ffffff;
            background-color: rgba(255, 255, 255, 0.12);
            transform: translateX(3px);
        }

        .admin-sidebar .nav-link:hover i {
            color: var(--bb-yellow);
        }

        .admin-sidebar .nav-link.active {
            color: #ffffff;
            background-color: var(--bb-orange);
            font-weight: 700;
            box-shadow: 0 4px 14px rgba(255, 138, 0, 0.35);
        }

        .admin-sidebar .nav-link.active i {
            color: #ffffff;
        }

        /* Main Content Wrapper */
        .admin-wrapper {
            margin-left: var(--bb-sidebar-w);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            transition: margin-left 0.3s;
        }

        /* Topbar */
        .admin-topbar {
            height: 68px;
            background: #ffffff;
            border-bottom: 1px solid var(--bb-border);
            padding: 0 28px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 1020;
            box-shadow: 0 2px 10px rgba(0, 119, 168, 0.03);
        }

        /* Card Admin Styling */
        .admin-card {
            background: #ffffff;
            border: 1px solid var(--bb-border);
            border-radius: var(--bb-radius-lg);
            box-shadow: var(--bb-shadow-sm);
            margin-bottom: 24px;
            overflow: hidden;
        }

        .admin-card-header {
            padding: 16px 22px;
            border-bottom: 1px solid var(--bb-border);
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: #ffffff;
        }

        .admin-card-body {
            padding: 22px;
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
            .admin-sidebar {
                margin-left: calc(-1 * var(--bb-sidebar-w));
            }
            .admin-sidebar.show {
                margin-left: 0;
            }
            .admin-wrapper {
                margin-left: 0;
            }
        }
    </style>
    @yield('styles')
</head>
<body>

    <!-- Sidebar (Figma Deep Blue) -->
    <aside class="admin-sidebar" id="adminSidebar">
        <div class="brand-header d-flex align-items-center justify-content-between">
            <a href="{{ route('admin.dashboard') }}" class="text-decoration-none d-flex align-items-center gap-2">
                <img src="{{ asset('images/logo-bimba-bravo-white.svg').'?v='.filemtime(public_path('images/logo-bimba-bravo-white.svg')) }}" height="32" alt="BIMBA BRAVO">
            </a>
            <button class="btn btn-sm text-white-50 d-lg-none" id="sidebarCloseBtn">
                <i class="bi bi-x-lg"></i>
            </button>
        </div>

        <nav class="py-2">
            <div class="nav-category">Utama</div>
            <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <i class="bi bi-grid-fill"></i> Ringkasan Dashboard
            </a>

            <div class="nav-category">Akademik & Siswa</div>
            <a href="{{ route('admin.students.index') }}" class="nav-link {{ request()->routeIs('admin.students*') ? 'active' : '' }}">
                <i class="bi bi-people-fill"></i> Data Siswa
            </a>
            <a href="{{ route('admin.tutors.index') }}" class="nav-link {{ request()->routeIs('admin.tutors*') ? 'active' : '' }}">
                <i class="bi bi-person-badge-fill"></i> Data Tutor
            </a>
            <a href="{{ route('admin.programs.index') }}" class="nav-link {{ request()->routeIs('admin.programs*') ? 'active' : '' }}">
                <i class="bi bi-mortarboard-fill"></i> Program Bimbel
            </a>
            <a href="{{ route('admin.classes.index') }}" class="nav-link {{ request()->routeIs('admin.classes*') ? 'active' : '' }}">
                <i class="bi bi-diagram-3-fill"></i> Kelompok Belajar
            </a>
            <a href="{{ route('admin.schedules.index') }}" class="nav-link {{ request()->routeIs('admin.schedules*') ? 'active' : '' }}">
                <i class="bi bi-calendar3"></i> Jadwal Bimbingan
            </a>
            <a href="{{ route('admin.attendances.index') }}" class="nav-link {{ request()->routeIs('admin.attendances*') ? 'active' : '' }}">
                <i class="bi bi-check2-square"></i> Kelola Absensi
            </a>
            <a href="{{ route('admin.grades.index') }}" class="nav-link {{ request()->routeIs('admin.grades*') ? 'active' : '' }}">
                <i class="bi bi-award-fill"></i> Nilai Siswa
            </a>
            <a href="{{ route('admin.progress.index') }}" class="nav-link {{ request()->routeIs('admin.progress*') ? 'active' : '' }}">
                <i class="bi bi-graph-up-arrow"></i> Progres Belajar
            </a>
            <a href="{{ route('admin.materials.index') }}" class="nav-link {{ request()->routeIs('admin.materials*') ? 'active' : '' }}">
                <i class="bi bi-journal-bookmark-fill"></i> Materi & Modul
            </a>
            <a href="{{ route('admin.report-cards.index') }}" class="nav-link {{ request()->routeIs('admin.report-cards*') ? 'active' : '' }}">
                <i class="bi bi-file-earmark-spreadsheet-fill"></i> E-Rapor Siswa
            </a>
            <a href="{{ route('admin.certificates.index') }}" class="nav-link {{ request()->routeIs('admin.certificates*') ? 'active' : '' }}">
                <i class="bi bi-patch-check-fill"></i> Sertifikat & Piagam
            </a>

            <div class="nav-category">Keuangan & Pembayaran</div>
            <a href="{{ route('admin.invoices.index') }}" class="nav-link {{ request()->routeIs('admin.invoices*') ? 'active' : '' }}">
                <i class="bi bi-receipt-cutoff"></i> Tagihan & QRIS
            </a>
            <a href="{{ route('admin.products.index') }}" class="nav-link {{ request()->routeIs('admin.products*') ? 'active' : '' }}">
                <i class="bi bi-box-seam-fill"></i> Produk & Merchandise
            </a>

            <div class="nav-category">Konten & Pengaturan</div>
            <a href="{{ route('admin.galleries.index') }}" class="nav-link {{ request()->routeIs('admin.galleries*') ? 'active' : '' }}">
                <i class="bi bi-images"></i> Galeri Kegiatan
            </a>
            <a href="{{ route('admin.feedback.index') }}" class="nav-link {{ request()->routeIs('admin.feedback*') ? 'active' : '' }}">
                <i class="bi bi-chat-left-dots-fill"></i> Kritik & Saran
            </a>
            <a href="{{ route('admin.users.index') }}" class="nav-link {{ request()->routeIs('admin.users*') ? 'active' : '' }}">
                <i class="bi bi-shield-lock-fill"></i> Akun & Role
            </a>
            <a href="{{ route('admin.settings.index') }}" class="nav-link {{ request()->routeIs('admin.settings*') ? 'active' : '' }}">
                <i class="bi bi-gear-fill"></i> Pengaturan Sistem
            </a>
        </nav>
    </aside>

    <!-- Main Wrapper -->
    <div class="admin-wrapper">
        <!-- Topbar -->
        <header class="admin-topbar">
            <div class="d-flex align-items-center gap-3">
                <button class="btn btn-outline-secondary btn-sm d-lg-none" id="sidebarToggleBtn">
                    <i class="bi bi-list fs-5"></i>
                </button>
                <div class="d-none d-sm-block">
                    <span class="text-secondary small">Panel Administrator</span>
                    <h6 class="mb-0 fw-bold" style="color: var(--bb-text-primary);">@yield('page_title', 'Dashboard')</h6>
                </div>
            </div>

            <div class="d-flex align-items-center gap-3">
                <a href="{{ route('home') }}" target="_blank" class="btn btn-bimba-soft-blue btn-sm d-none d-md-inline-flex align-items-center gap-1">
                    <i class="bi bi-globe"></i> Lihat Website
                </a>

                <div class="dropdown">
                    <button class="btn btn-light d-flex align-items-center gap-2 rounded-pill px-3 py-1 border" type="button" data-bs-toggle="dropdown">
                        <div class="avatar-circle">
                            {{ substr(Auth::user()->name, 0, 1) }}
                        </div>
                        <div class="text-start d-none d-md-block">
                            <div class="fw-bold small lh-1" style="color: var(--bb-text-primary);">{{ Auth::user()->name }}</div>
                            <small class="text-muted" style="font-size: 0.72rem;">Administrator</small>
                        </div>
                        <i class="bi bi-chevron-down small text-muted"></i>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0 rounded-4 mt-2">
                        <li><a class="dropdown-item py-2" href="{{ route('admin.settings.index') }}"><i class="bi bi-gear me-2"></i> Pengaturan</a></li>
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
            </div>
        </header>

        <!-- Main Body -->
        <main class="p-4 flex-grow-1">
            <!-- Flash Messages -->
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show rounded-4 shadow-sm d-flex align-items-center mb-4 border-0" style="background-color: #d1fae5; color: #065f46;" role="alert">
                    <i class="bi bi-check-circle-fill fs-5 me-2 text-success"></i>
                    <div>{{ session('success') }}</div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show rounded-4 shadow-sm d-flex align-items-center mb-4 border-0" style="background-color: #fee2e2; color: #991b1b;" role="alert">
                    <i class="bi bi-exclamation-triangle-fill fs-5 me-2 text-danger"></i>
                    <div>{{ session('error') }}</div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if(session('warning'))
                <div class="alert alert-warning alert-dismissible fade show rounded-4 shadow-sm d-flex align-items-center mb-4 border-0" style="background-color: #fef3c7; color: #92400e;" role="alert">
                    <i class="bi bi-exclamation-circle-fill fs-5 me-2 text-warning"></i>
                    <div>{{ session('warning') }}</div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger alert-dismissible fade show rounded-4 shadow-sm mb-4 border-0" style="background-color: #fee2e2; color: #991b1b;" role="alert">
                    <div class="fw-bold mb-1"><i class="bi bi-exclamation-octagon me-1"></i> Terdapat kesalahan pengisian data:</div>
                    <ul class="mb-0 ps-3">
                        @foreach($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @yield('content')
        </main>

        <!-- Footer -->
        <footer class="bg-white border-top py-3 px-4 text-secondary small d-flex justify-content-between align-items-center">
            <div>&copy; {{ date('Y') }} <strong>BIMBA BRAVO Digital Platform</strong>.</div>
            <div class="d-none d-sm-block">Sistem Manajemen Operasional & Pembelajaran Terpadu</div>
        </footer>
    </div>

    <!-- Bootstrap 5.3 Bundle JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.getElementById('sidebarToggleBtn')?.addEventListener('click', function() {
            document.getElementById('adminSidebar').classList.toggle('show');
        });
        document.getElementById('sidebarCloseBtn')?.addEventListener('click', function() {
            document.getElementById('adminSidebar').classList.remove('show');
        });
    </script>
    @yield('scripts')
</body>
</html>
