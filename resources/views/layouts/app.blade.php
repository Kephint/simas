<!DOCTYPE html>
<html lang="id" data-bs-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') - {{ config('app.name') }}</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

    @php
        $themePrimary = \App\Models\Setting::get('theme_primary', '#0F5D4E');
        $themeAccent = \App\Models\Setting::get('theme_accent', '#F6A6D1');
        $navbarLogo = \App\Models\Setting::get('navbar_logo');
    @endphp
    
    <style>
        html, body { height: 100%; overflow: hidden; }
        :root {
            --primary-color: {{ $themePrimary }};
            --secondary-color: #0B4A3E;
            --success-color: #22c55e;
            --info-color: #14b8a6;
            --warning-color: #f59e0b;
            --danger-color: #ef4444;
            --light-color: #f6f7f8;
            --dark-color: #263238;
            --accent-color: #0A3F36;
            --accent-pink: {{ $themeAccent }};
            --accent-pink-soft: #FFE2F0;
            --navbar-h: 56px;
            --footer-h: 44px;
        }

        [data-bs-theme="dark"] {
            --primary-color: {{ $themePrimary }};
            --secondary-color: #0b4a3e;
            --success-color: #2dd4a1;
            --info-color: #22d3ee;
            --warning-color: #f7c948;
            --danger-color: #f87171;
            --light-color: #1f2937;
            --dark-color: #e5e7eb;
            --accent-color: #0A3F36;
            --accent-pink: {{ $themeAccent }};
            --accent-pink-soft: #FFE2F0;
        }

        .layout-root { height: 100vh; overflow: hidden; }

        .sidebar {
            background: var(--primary-color);
            color: #fff;
            width: 260px;
            min-width: 260px;
            height: 100vh;
            position: sticky;
            top: 0;
            overflow-y: auto;
            overflow-x: hidden;
            padding: 0 12px 24px;
            box-sizing: border-box;
            transition: width 200ms ease, min-width 200ms ease, transform 200ms ease, padding 200ms ease;
        }
        .sidebar .position-sticky { padding-bottom: 16px; }
        .sidebar .nav { margin-bottom: 12px; }
        
        @media (min-width: 992px) {
            .sidebar-collapsed .sidebar {
                width: 0;
                min-width: 0;
                padding: 0;
            }
            .sidebar-collapsed .sidebar > * { opacity: 0; pointer-events: none; }
        }
        
        .sidebar .nav-link {
            color: rgba(255,255,255,0.85);
            border-radius: 8px;
            padding: 10px 12px;
            display: flex;
            align-items: center;
            gap: 8px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            transition: background 150ms ease, color 150ms ease;
        }
        .sidebar .nav-link i { width: 18px; text-align: center; flex: 0 0 18px; color: rgba(255,255,255,0.75); transition: color 150ms ease; }
        .sidebar .nav-link span { overflow: hidden; text-overflow: ellipsis; }
        .sidebar .nav .nav { padding-left: 0; }
        .sidebar .collapse { overflow-x: hidden; }

        .main-content { flex: 1 1 auto; min-width: 0; overflow-x: hidden; }
        .main-content nav + * { padding-top: 16px; }

        .burger {
            width: 38px;
            height: 30px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 8px;
            background: rgba(255,255,255,0.12);
            cursor: pointer;
            transition: background 150ms ease;
        }
        .burger:hover { background: rgba(255,255,255,0.2); }
        .burger-lines {
            position: relative;
            width: 18px;
            height: 2px;
            background: #fff;
            transition: transform 200ms ease, background 200ms ease;
        }
        .burger-lines::before,
        .burger-lines::after {
            content: '';
            position: absolute;
            left: 0;
            width: 18px;
            height: 2px;
            background: #fff;
            transition: transform 200ms ease, top 200ms ease, opacity 200ms ease;
        }
        .burger-lines::before { top: -6px; }
        .burger-lines::after { top: 6px; }
        .burger.active .burger-lines { background: transparent; }
        .burger.active .burger-lines::before { top: 0; transform: rotate(45deg); }
        .burger.active .burger-lines::after { top: 0; transform: rotate(-45deg); }

        @media (max-width: 991.98px) {
            .sidebar {
                position: fixed;
                left: 0;
                top: 0;
                transform: translateX(-110%);
                z-index: 1040;
                padding: 12px;
            }
            .sidebar-open .sidebar {
                transform: translateX(0);
            }
            .sidebar-backdrop {
                position: fixed;
                inset: 0;
                background: rgba(0,0,0,0.35);
                z-index: 1030;
                display: none;
            }
            .sidebar-open .sidebar-backdrop { display: block; }
        }

        .navbar {
            background: var(--primary-color);
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
        }

        [data-bs-theme="dark"] .navbar { background: var(--primary-color); }

        .sidebar .nav-link:hover,
        .sidebar .nav-link.active { 
            color: #fff; 
            background-color: rgba(246, 166, 209, 0.22); 
            outline: 1px solid rgba(246, 166, 209, 0.35); 
        }
        .sidebar .nav-link:hover i { color: var(--accent-pink) !important; }
        .sidebar .nav-link.active i { color: var(--accent-pink) !important; }

        .card { border: none; box-shadow: 0 0.15rem 1.25rem 0 rgba(58, 59, 69, 0.12); transition: all 0.2s ease; border-radius: 12px; }
        [data-bs-theme="dark"] .card { background-color: #1f2937; color: #e5e7eb; }
        [data-bs-theme="dark"] .card-header { background-color: #243449; border-bottom-color: #243449; }

        .table { transition: all 0.3s ease; }
        [data-bs-theme="dark"] .table { color: #e2e8f0; }
        [data-bs-theme="dark"] .table thead th { background-color: #243449; border-color: #243449; color: #e2e8f0; }
        [data-bs-theme="dark"] .table tbody td { border-color: #243449; }

        .form-control, .form-select { transition: all 0.2s ease; }
        [data-bs-theme="dark"] .form-control, [data-bs-theme="dark"] .form-select { background-color: #243449; border-color: #243449; color: #e2e8f0; }
        [data-bs-theme="dark"] .form-control:focus, [data-bs-theme="dark"] .form-select:focus { background-color: #243449; border-color: var(--accent-pink); color: #e2e8f0; }

        .btn { transition: all 0.2s ease; }
        .btn:hover { transform: translateY(-1px); box-shadow: 0 4px 8px rgba(0,0,0,0.15); }

        .stat-card { border-radius: 12px; padding: 1rem 1.25rem; }

        .app-footer { border-top: 1px solid rgba(0,0,0,0.08); padding: 0.75rem 1rem; color: var(--secondary-color); font-size: 0.875rem; }
        [data-bs-theme="dark"] .app-footer { border-top-color: #243449; color: #a0aec0; }

        .theme-toggle { position: relative; width: 56px; height: 28px; border-radius: 14px; cursor: pointer; transition: all 0.2s ease; border: 2px solid #6b7280; background: linear-gradient(180deg,#4b5563 0%, #374151 100%); }
        [data-bs-theme="light"] .theme-toggle { border: 2px solid #6b7280; background: linear-gradient(180deg,#4b5563 0%, #374151 100%); }
        [data-bs-theme="dark"] .theme-toggle { border: 2px solid #6b7280; background: linear-gradient(180deg,#4b5563 0%, #374151 100%); }
        .theme-toggle::before { content: ''; position: absolute; top: 2px; left: 2px; width: 20px; height: 20px; background: #fff; border-radius: 50%; transition: all 0.2s ease; box-shadow: 0 2px 4px rgba(0,0,0,0.2); }
        [data-bs-theme="dark"] .theme-toggle::before { transform: translateX(28px); }
        .theme-toggle .icon { position: absolute; top: 50%; transform: translateY(-50%); font-size: 11px; transition: all 0.2s ease; color: #ffffff; }
        .theme-toggle .sun-icon { left: 7px; opacity: 1; }
        .theme-toggle .moon-icon { right: 7px; opacity: 0; }
        [data-bs-theme="dark"] .theme-toggle .sun-icon { opacity: 0; }
        [data-bs-theme="dark"] .theme-toggle .moon-icon { opacity: 1; }

        .theme-transition { transition: all 0.2s ease; }

        .sidebar::-webkit-scrollbar, .page-content::-webkit-scrollbar { width: 8px; height: 8px; }
        .sidebar::-webkit-scrollbar-track { background: rgba(255,255,255,0.08); }
        .sidebar::-webkit-scrollbar-thumb { background: rgba(255,255,255,0.28); border-radius: 4px; }
        .sidebar::-webkit-scrollbar-thumb:hover { background: rgba(255,255,255,0.45); }

        .page-content::-webkit-scrollbar-track { background: #e5e7eb; }
        .page-content::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 4px; }
        .page-content::-webkit-scrollbar-thumb:hover { background: #94a3b8; }

        [data-bs-theme="dark"] .page-content::-webkit-scrollbar-track { background: #2d3748; }
        [data-bs-theme="dark"] .page-content::-webkit-scrollbar-thumb { background: #4a5568; }
        [data-bs-theme="dark"] .page-content::-webkit-scrollbar-thumb:hover { background: #718096; }
    </style>
</head>
<body>
    <div class="layout-root d-flex">
        <!-- Sidebar -->
        <nav class="sidebar d-md-block">
            <div class="position-sticky pt-3">
                <div class="text-center mb-4">
                    <h4 class="text-white fw-bold d-flex align-items-center justify-content-center gap-2">
                        @if($navbarLogo)
                            <img src="{{ $navbarLogo }}" alt="Logo" style="height:26px;">
                        @else
                            <i class="fas fa-school" style="color: var(--accent-pink);"></i>
                        @endif
                        SIMAS
                    </h4>
                </div>
                
                @php
                    $isActive = function(array $patterns) {
                        foreach ($patterns as $p) { 
                            if (request()->routeIs($p)) return true; 
                        }
                        return false;
                    }
                @endphp
                
                <ul class="nav flex-column">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                            <i class="fas fa-tachometer-alt"></i>
                            Dashboard
                        </a>
                    </li>

                    @php($role = Auth::user()->role)

                    @if($role === 'admin')
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('users.*') ? 'active' : '' }}" href="{{ route('users.index') }}">
                            <i class="fas fa-users-cog"></i>
                            Manajemen Pengguna
                        </a>
                    </li>
                    @endif

                    @if($role !== 'siswa')
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('login-histories.*') ? 'active' : '' }}" href="{{ route('login-histories.index') }}">
                            <i class="fas fa-history"></i>
                            Riwayat Login
                        </a>
                    </li>
                    @endif

                    <!-- Kelola Data -->
                    @php($kdActive = $isActive(['schools.*','teachers.*','students.*','academic-years.*','study-groups.*']))
                    <li class="nav-item">
                        <a class="nav-link d-flex justify-content-between align-items-center {{ $kdActive ? 'active' : '' }}" data-bs-toggle="collapse" href="#menuData" aria-expanded="{{ $kdActive ? 'true' : 'false' }}" aria-controls="menuData">
                            <span><i class="fas fa-database me-1"></i> Kelola Data</span>
                            <i class="fas {{ $kdActive ? 'fa-angle-down' : 'fa-angle-right' }} small"></i>
                        </a>
                        <div class="collapse {{ $kdActive ? 'show' : '' }}" id="menuData">
                            <ul class="nav flex-column ms-3">
                                <li class="nav-item"><a class="nav-link {{ request()->routeIs('schools.*') ? 'active' : '' }}" href="{{ route('schools.index') }}"><i class="fas fa-building"></i> Sekolah</a></li>
                                <li class="nav-item"><a class="nav-link {{ request()->routeIs('teachers.*') ? 'active' : '' }}" href="{{ route('teachers.index') }}"><i class="fas fa-graduation-cap"></i> GTK</a></li>
                                <li class="nav-item"><a class="nav-link {{ request()->routeIs('academic-years.*') ? 'active' : '' }}" href="{{ route('academic-years.index') }}"><i class="fas fa-calendar-alt"></i> Tahun Pelajaran</a></li>
                                <li class="nav-item"><a class="nav-link {{ request()->routeIs('study-groups.*') ? 'active' : '' }}" href="{{ route('study-groups.index') }}"><i class="fas fa-users"></i> Rombongan Belajar</a></li>
                                <li class="nav-item"><a class="nav-link {{ request()->routeIs('students.*') ? 'active' : '' }}" href="{{ route('students.index') }}"><i class="fas fa-user-graduate"></i> Peserta Didik</a></li>
                            </ul>
                        </div>
                    </li>

                    <!-- Konten & Publikasi -->
                    @php($kpActive = $isActive(['announcements.*','galleries.*']))
                    <li class="nav-item">
                        <a class="nav-link d-flex justify-content-between align-items-center {{ $kpActive ? 'active' : '' }}" data-bs-toggle="collapse" href="#menuKonten" role="button" aria-expanded="{{ $kpActive ? 'true' : 'false' }}" aria-controls="menuKonten">
                            <span><i class="fas fa-clone me-1"></i> Konten & Publikasi</span>
                            <i class="fas {{ $kpActive ? 'fa-angle-down' : 'fa-angle-right' }} small"></i>
                        </a>
                        <div class="collapse {{ $kpActive ? 'show' : '' }}" id="menuKonten">
                            <ul class="nav flex-column ms-3">
                                <li class="nav-item"><a class="nav-link {{ request()->routeIs('announcements.*') ? 'active' : '' }}" href="{{ route('announcements.index') }}"><i class="fas fa-bullhorn"></i> Pengumuman</a></li>
                                <li class="nav-item"><a class="nav-link {{ request()->routeIs('galleries.*') ? 'active' : '' }}" href="{{ route('galleries.index') }}"><i class="fas fa-images"></i> Galeri</a></li>
                            </ul>
                        </div>
                    </li>

                    <!-- Manajemen Surat -->
                    @php($msActive = $isActive(['incoming-letters.*','outgoing-letters.*','letter-classifications.*','agendas.*']))
                    <li class="nav-item">
                        <a class="nav-link d-flex justify-content-between align-items-center {{ $msActive ? 'active' : '' }}" data-bs-toggle="collapse" href="#menuSurat" role="button" aria-expanded="{{ $msActive ? 'true' : 'false' }}" aria-controls="menuSurat">
                            <span><i class="fas fa-envelope me-1"></i> Manajemen Surat</span>
                            <i class="fas {{ $msActive ? 'fa-angle-down' : 'fa-angle-right' }} small"></i>
                        </a>
                        <div class="collapse {{ $msActive ? 'show' : '' }}" id="menuSurat">
                            <ul class="nav flex-column ms-3">
                                <li class="nav-item"><a class="nav-link {{ request()->routeIs('incoming-letters.*') ? 'active' : '' }}" href="{{ route('incoming-letters.index') }}"><i class="fas fa-envelope-open"></i> Surat Masuk</a></li>
                                <li class="nav-item"><a class="nav-link {{ request()->routeIs('outgoing-letters.*') ? 'active' : '' }}" href="{{ route('outgoing-letters.index') }}"><i class="fas fa-envelope"></i> Surat Keluar</a></li>
                                <li class="nav-item"><a class="nav-link {{ request()->routeIs('letter-classifications.*') ? 'active' : '' }}" href="{{ route('letter-classifications.index') }}"><i class="fas fa-tags"></i> Klasifikasi</a></li>
                                <li class="nav-item"><a class="nav-link {{ request()->routeIs('agendas.*') ? 'active' : '' }}" href="{{ route('agendas.index') }}"><i class="fas fa-book"></i> Buku Agenda</a></li>
                            </ul>
                        </div>
                    </li>

                    <!-- Manajemen Keuangan -->
                    @php($mkActive = $isActive(['payments.*','student-savings.*','school-finances.*']))
                    <li class="nav-item">
                        <a class="nav-link d-flex justify-content-between align-items-center {{ $mkActive ? 'active' : '' }}" data-bs-toggle="collapse" href="#menuKeuangan" aria-expanded="{{ $mkActive ? 'true' : 'false' }}" aria-controls="menuKeuangan">
                            <span><i class="fas fa-coins me-1"></i> Manajemen Keuangan</span>
                            <i class="fas {{ $mkActive ? 'fa-angle-down' : 'fa-angle-right' }} small"></i>
                        </a>
                        <div class="collapse {{ $mkActive ? 'show' : '' }}" id="menuKeuangan">
                            <ul class="nav flex-column ms-3">
                                <li class="nav-item"><a class="nav-link {{ request()->routeIs('payments.*') ? 'active' : '' }}" href="{{ route('payments.index') }}"><i class="fas fa-credit-card"></i> Pembayaran</a></li>
                                <li class="nav-item"><a class="nav-link {{ request()->routeIs('student-savings.*') ? 'active' : '' }}" href="{{ route('student-savings.index') }}"><i class="fas fa-piggy-bank"></i> Tabungan Siswa</a></li>
                                <li class="nav-item"><a class="nav-link {{ request()->routeIs('school-finances.*') ? 'active' : '' }}" href="{{ route('school-finances.index') }}"><i class="fas fa-chart-line"></i> Keuangan Sekolah</a></li>
                            </ul>
                        </div>
                    </li>
                </ul>
            </div>
        </nav>
        <div class="sidebar-backdrop d-md-none"></div>

        <!-- Main content -->
        <div class="main-content d-flex flex-column">
            <!-- Top Navbar -->
            <nav class="navbar navbar-expand px-3" style="height: var(--navbar-h); color: #fff;">
                <div class="container-fluid px-0">
                    <div class="d-flex align-items-center gap-2">
                        <div id="sidebarBurger" class="burger" title="Toggle Sidebar">
                            <div class="burger-lines"></div>
                        </div>
                        <span class="fw-semibold">@yield('title', 'Dashboard')</span>
                    </div>
                    <div class="d-flex align-items-center ms-auto">
                        <ul class="navbar-nav align-items-center flex-row">
                            <!-- Dark/Light Mode Toggle -->
                            <li class="nav-item me-3">
                                <div class="d-flex align-items-center">
                                    <span class="text-white me-2 small">
                                        <i class="fas fa-sun me-1 light-icon"></i>
                                        <i class="fas fa-moon me-1 dark-icon d-none"></i>
                                        <span class="light-text">Light</span>
                                        <span class="dark-text d-none">Dark</span>
                                    </span>
                                    <div class="theme-toggle" id="themeToggle" title="Toggle Dark/Light Mode">
                                        <i class="fas fa-sun icon sun-icon"></i>
                                        <i class="fas fa-moon icon moon-icon"></i>
                                    </div>
                                </div>
                            </li>
                            
                            <!-- User dropdown -->
                            <li class="nav-item dropdown">
                                <a class="nav-link dropdown-toggle text-white" href="#" role="button" data-bs-toggle="dropdown">
                                    @if(Auth::user()->profile_photo)
                                        <img src="{{ asset(Auth::user()->profile_photo) }}" alt="Profile" class="rounded-circle me-1" style="width:24px; height:24px; object-fit:cover;">
                                    @else
                                        <i class="fas fa-user-circle me-1"></i>
                                    @endif
                                    {{ Auth::user()->name }}
                                </a>
                                <ul class="dropdown-menu dropdown-menu-end">
                                    <li><a class="dropdown-item" href="{{ route('profile.show') }}"><i class="fas fa-user me-2"></i>Profile</a></li>
                                    <li><a class="dropdown-item" href="{{ route('settings.index') }}"><i class="fas fa-cog me-2"></i>Settings</a></li>
                                    <li><hr class="dropdown-divider"></li>
                                    <li>
                                        <button type="button" class="dropdown-item" onclick="confirmLogout()">
                                            <i class="fas fa-sign-out-alt me-2"></i>Logout
                                        </button>
                                    </li>
                                </ul>
                            </li>
                        </ul>
                    </div>
                </div>
            </nav>

            <!-- Page content -->
            <div class="container-fluid page-content pb-3">
                @yield('content')
            </div>

            <!-- Footer -->
            <footer class="app-footer mt-auto" style="min-height: var(--footer-h);">
                © {{ date('Y') }} Sistem Manajemen Administrasi Sekolah — Ridho Putra Budika
            </footer>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Sidebar burger toggle
        (function() {
            const burger = document.getElementById('sidebarBurger');
            const root = document.body;
            const backdrop = document.querySelector('.sidebar-backdrop');

            function isMobile() { return window.innerWidth < 992; }

            function setBurgerActive(state) {
                if (burger) { burger.classList.toggle('active', state); }
            }

            function openMobileSidebar() {
                root.classList.add('sidebar-open');
                setBurgerActive(true);
            }
            function closeMobileSidebar() {
                root.classList.remove('sidebar-open');
                setBurgerActive(false);
            }
            function toggleDesktopCollapse() {
                const willCollapse = !root.classList.contains('sidebar-collapsed');
                root.classList.toggle('sidebar-collapsed');
                setBurgerActive(willCollapse);
                localStorage.setItem('sidebar-collapsed', willCollapse ? '1' : '0');
            }

            if (burger) {
                // Initialize state
                if (isMobile()) {
                    closeMobileSidebar();
                } else {
                    const collapsed = localStorage.getItem('sidebar-collapsed') === '1';
                    root.classList.toggle('sidebar-collapsed', collapsed);
                    setBurgerActive(collapsed);
                }

                burger.addEventListener('click', function() {
                    if (isMobile()) {
                        if (root.classList.contains('sidebar-open')) {
                            closeMobileSidebar();
                        } else {
                            openMobileSidebar();
                        }
                    } else {
                        toggleDesktopCollapse();
                    }
                });

                window.addEventListener('resize', function() {
                    if (isMobile()) {
                        closeMobileSidebar();
                    } else {
                        root.classList.remove('sidebar-open');
                        const collapsed = localStorage.getItem('sidebar-collapsed') === '1';
                        root.classList.toggle('sidebar-collapsed', collapsed);
                        setBurgerActive(collapsed);
                    }
                });
            }

            if (backdrop) {
                backdrop.addEventListener('click', function() {
                    closeMobileSidebar();
                });
            }
        })();

        // toggle caret right/down on collapse show/hide
        document.addEventListener('DOMContentLoaded', function(){
            document.querySelectorAll('[data-bs-toggle="collapse"]').forEach(function(t){
                const icon = t.querySelector('.fa-angle-right, .fa-angle-down');
                const targetSel = t.getAttribute('href');
                const target = document.querySelector(targetSel);
                if (!icon || !target) return;
                target.addEventListener('show.bs.collapse', ()=> {
                    icon.classList.remove('fa-angle-right');
                    icon.classList.add('fa-angle-down');
                });
                target.addEventListener('hide.bs.collapse', ()=> {
                    icon.classList.remove('fa-angle-down');
                    icon.classList.add('fa-angle-right');
                });
            });
        });
    </script>
    
    <!-- Theme Toggle Script -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const themeToggle = document.getElementById('themeToggle');
            const html = document.documentElement;
            const lightText = document.querySelector('.light-text');
            const darkText = document.querySelector('.dark-text');
            
            const currentTheme = localStorage.getItem('theme') || 'light';
            html.setAttribute('data-bs-theme', currentTheme);
            updateThemeDisplay(currentTheme);
            
            themeToggle.addEventListener('click', function() {
                const currentTheme = html.getAttribute('data-bs-theme');
                const newTheme = currentTheme === 'light' ? 'dark' : 'light';
                html.classList.add('theme-transition');
                html.setAttribute('data-bs-theme', newTheme);
                localStorage.setItem('theme', newTheme);
                updateThemeDisplay(newTheme);
                setTimeout(() => { html.classList.remove('theme-transition'); }, 250);
            });
            
            function updateThemeDisplay(theme) {
                const lightIcon = document.querySelector('.light-icon');
                const darkIcon = document.querySelector('.dark-icon');
                
                if (theme === 'dark') {
                    lightText.classList.add('d-none');
                    darkText.classList.remove('d-none');
                    lightIcon.classList.add('d-none');
                    darkIcon.classList.remove('d-none');
                } else {
                    lightText.classList.remove('d-none');
                    darkText.classList.add('d-none');
                    lightIcon.classList.remove('d-none');
                    darkIcon.classList.add('d-none');
                }
            }
        });
    </script>

    <!-- Logout Confirmation Modal -->
    <div class="modal fade" id="logoutModal" tabindex="-1" aria-labelledby="logoutModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header" style="background: var(--primary-color); color: white; border-bottom: none;">
                    <h5 class="modal-title" id="logoutModalLabel">
                        <i class="fas fa-sign-out-alt me-2"></i>Konfirmasi Logout
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body text-center py-4">
                    <i class="fas fa-question-circle fa-3x mb-3" style="color: var(--primary-color);"></i>
                    <h5 class="mb-3">Apakah Anda yakin ingin keluar?</h5>
                    <p class="text-muted mb-0">Anda akan keluar dari sistem dan harus login kembali untuk mengakses fitur.</p>
                </div>
                <div class="modal-footer border-0 justify-content-center">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="fas fa-times me-2"></i>Batal
                    </button>
                    <form action="{{ route('logout') }}" method="POST" class="d-inline">
                        @csrf
                        <button type="submit" class="btn" style="background: var(--primary-color); color: white; border: none;">
                            <i class="fas fa-sign-out-alt me-2"></i>Ya, Logout
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Logout Confirmation Script -->
    <script>
        function confirmLogout() {
            const logoutModal = new bootstrap.Modal(document.getElementById('logoutModal'));
            logoutModal.show();
        }
    </script>

    <!-- Auto-hide Alert Notifications Script -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Auto-hide success and error alerts after 5 seconds
            const alerts = document.querySelectorAll('.alert-success, .alert-danger, .alert-warning, .alert-info');
            
            alerts.forEach(function(alert) {
                // Add fade-out animation
                alert.style.transition = 'opacity 0.5s ease-out';
                
                // Auto-hide after 5 seconds
                setTimeout(function() {
                    alert.style.opacity = '0';
                    setTimeout(function() {
                        alert.remove();
                    }, 500);
                }, 5000);
                
                // Add hover pause functionality
                alert.addEventListener('mouseenter', function() {
                    this.style.opacity = '1';
                });
                
                alert.addEventListener('mouseleave', function() {
                    setTimeout(() => {
                        this.style.opacity = '0';
                        setTimeout(() => {
                            this.remove();
                        }, 500);
                    }, 1000);
                });
            });
        });
    </script>
</body>
</html>
