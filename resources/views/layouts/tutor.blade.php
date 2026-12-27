<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Portal Tutor') - BIMBA BRAVO Digital</title>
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
            overflow-x: hidden;
        }

        .tutor-sidebar {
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
            box-shadow: 4px 0 20px rgba(0, 77, 112, 0.12);
        }

        .tutor-sidebar .brand-header {
            padding: 18px 20px;
            background: #004D70;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .tutor-sidebar .nav-link {
            color: rgba(255, 255, 255, 0.85);
            font-weight: 500;
            font-size: 0.88rem;
            padding: 10px 18px;
            margin: 2px 12px;
            border-radius: var(--bb-radius-md);
            display: flex;
            align-items: center;
            gap: 12px;
            transition: var(--bb-transition);
            text-decoration: none;
        }

        .tutor-sidebar .nav-link:hover {
            color: #ffffff;
            background: rgba(255, 255, 255, 0.12);
            transform: translateX(3px);
        }

        .tutor-sidebar .nav-link.active {
            color: #ffffff;
            background: var(--bb-orange);
            font-weight: 700;
            box-shadow: 0 4px 14px rgba(255, 138, 0, 0.35);
        }

        .tutor-wrapper {
            margin-left: var(--bb-sidebar-w);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            transition: margin-left 0.3s;
        }

        .tutor-topbar {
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

        .tutor-card {
            background: #ffffff;
            border: 1px solid var(--bb-border);
            border-radius: var(--bb-radius-lg);
            box-shadow: var(--bb-shadow-sm);
            margin-bottom: 24px;
            overflow: hidden;
        }

        @media (max-width: 991.98px) {
            .tutor-sidebar {
                margin-left: calc(-1 * var(--bb-sidebar-w));
            }
            .tutor-sidebar.show {
                margin-left: 0;
            }
            .tutor-wrapper {
                margin-left: 0;
            }
        }
    </style>
    @yield('styles')
</head>
<body>

    <!-- Sidebar -->
    <aside class="tutor-sidebar" id="tutorSidebar">
        <div class="brand-header d-flex align-items-center justify-content-between">
            <a href="{{ route('tutor.dashboard') }}" class="text-decoration-none d-flex align-items-center gap-2">
                <img src="{{ asset('images/logo-bimba-bravo-white.svg').'?v='.filemtime(public_path('images/logo-bimba-bravo-white.svg')) }}" height="32" alt="BIMBA BRAVO">
            </a>
            <button class="btn btn-sm text-white-50 d-lg-none" id="sidebarCloseBtn">
                <i class="bi bi-x-lg"></i>
            </button>
        </div>

        <nav class="py-3">
            <a href="{{ route('tutor.dashboard') }}" class="nav-link {{ request()->routeIs('tutor.dashboard') ? 'active' : '' }}">
                <i class="bi bi-grid-fill"></i> Dashboard
            </a>
            <a href="{{ route('tutor.schedules.index') }}" class="nav-link {{ request()->routeIs('tutor.schedules*') ? 'active' : '' }}">
                <i class="bi bi-calendar-week"></i> Jadwal Mengajar
            </a>
            <a href="{{ route('tutor.students.index') }}" class="nav-link {{ request()->routeIs('tutor.students*') ? 'active' : '' }}">
                <i class="bi bi-people-fill"></i> Siswa Binaan
            </a>
            <a href="{{ route('tutor.attendances.index') }}" class="nav-link {{ request()->routeIs('tutor.attendances*') ? 'active' : '' }}">
                <i class="bi bi-check2-square"></i> Absensi Kelas
            </a>
            <a href="{{ route('tutor.grades.index') }}" class="nav-link {{ request()->routeIs('tutor.grades*') ? 'active' : '' }}">
                <i class="bi bi-award-fill"></i> Input Nilai Siswa
            </a>
            <a href="{{ route('tutor.progress.index') }}" class="nav-link {{ request()->routeIs('tutor.progress*') ? 'active' : '' }}">
                <i class="bi bi-graph-up-arrow"></i> Progres Belajar
            </a>
            <a href="{{ route('tutor.materials.index') }}" class="nav-link {{ request()->routeIs('tutor.materials*') ? 'active' : '' }}">
                <i class="bi bi-journal-arrow-up"></i> Materi Pembelajaran
            </a>
            <a href="{{ route('tutor.profile') }}" class="nav-link {{ request()->routeIs('tutor.profile*') ? 'active' : '' }}">
                <i class="bi bi-person-gear"></i> Profil & Sandi
            </a>
        </nav>
    </aside>

    <!-- Main Wrapper -->
    <div class="tutor-wrapper">
        <header class="tutor-topbar">
            <div class="d-flex align-items-center gap-3">
                <button class="btn btn-outline-secondary btn-sm d-lg-none" id="sidebarToggleBtn">
                    <i class="bi bi-list fs-5"></i>
                </button>
                <div>
                    <h6 class="mb-0 fw-bold" style="color: var(--bb-text-primary);">@yield('page_title', 'Dashboard Tutor')</h6>
                    <small class="text-secondary d-none d-sm-inline">Tutor: {{ Auth::user()->name }} ({{ Auth::user()->tutorProfile->nip ?? 'TUTOR' }})</small>
                </div>
            </div>

            <div class="d-flex align-items-center gap-2">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-outline-danger btn-sm rounded-pill px-3">
                        <i class="bi bi-box-arrow-right me-1"></i> Keluar
                    </button>
                </form>
            </div>
        </header>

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

            @yield('content')
        </main>

        <footer class="bg-white border-top py-3 px-4 text-secondary small d-flex justify-content-between align-items-center">
            <div>&copy; {{ date('Y') }} <strong>BIMBA BRAVO Digital</strong> - Portal Pengajaran Guru.</div>
        </footer>
    </div>

    <!-- Bootstrap 5.3 Bundle JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.getElementById('sidebarToggleBtn')?.addEventListener('click', function() {
            document.getElementById('tutorSidebar').classList.toggle('show');
        });
        document.getElementById('sidebarCloseBtn')?.addEventListener('click', function() {
            document.getElementById('tutorSidebar').classList.remove('show');
        });
    </script>
    @yield('scripts')
</body>
</html>
