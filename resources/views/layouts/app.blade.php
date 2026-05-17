<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dasbor') - Tutor Cerdas</title>

    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Fira+Code:wght@400;500;600&family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        *, *::before, *::after { box-sizing: border-box; }

        :root {
            --primary: #f97316;
            --primary-light: #fdba74;
            --secondary: #f59e0b;
            --bg-base: #0f172a;
            --bg-sidebar: #0b1120;
            --bg-card: #1e293b;
            --border-color: rgba(255,255,255,0.06);
            --text-main: #ffffff;
            --text-muted: #cbd5e1; /* Lebih terang dari sebelumnya #94a3b8 */
            --text-dim: #94a3b8;   /* Lebih terang dari sebelumnya #64748b */
            --sidebar-width: 260px;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--bg-base);
            color: var(--text-main);
            overflow-x: hidden;
            min-height: 100vh;
        }

        /* ── SIDEBAR ── */
        #sidebar {
            width: var(--sidebar-width);
            position: fixed;
            top: 0; left: 0;
            height: 100vh;
            background: var(--bg-sidebar);
            border-right: 1px solid var(--border-color);
            transition: all 0.3s cubic-bezier(0.4,0,0.2,1);
            z-index: 1000; display: flex; flex-direction: column;
            box-shadow: 4px 0 24px rgba(0,0,0,0.2);
        }

        .sidebar-header {
            padding: 24px 20px 20px;
            border-bottom: 1px solid var(--border-color);
            flex-shrink: 0;
        }
        .sidebar-brand { display: flex; align-items: center; gap: 12px; text-decoration: none; }
        .sidebar-logo {
            width: 40px; height: 40px;
            background: linear-gradient(135deg, var(--bg-card), var(--bg-base));
            border: 1px solid rgba(249, 115, 22, 0.2); border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            font-size: 18px; color: var(--primary); flex-shrink: 0;
            box-shadow: 0 4px 12px rgba(249, 115, 22, 0.1);
        }
        .sidebar-brand-text .label {
            font-size: 9px; font-weight: 700; letter-spacing: 2px;
            text-transform: uppercase; color: var(--secondary); display: block;
        }
        .sidebar-brand-text .name {
            font-size: 14px; font-weight: 700; color: white; line-height: 1.3;
            font-family: 'Fira Code', monospace;
        }

        .sidebar-nav { flex: 1; overflow-y: auto; padding: 16px 0; }
        .sidebar-nav::-webkit-scrollbar { width: 4px; }
        .sidebar-nav::-webkit-scrollbar-track { background: transparent; }
        .sidebar-nav::-webkit-scrollbar-thumb { background: rgba(255,255,255,0.1); border-radius: 2px; }

        .nav-section-label {
            font-size: 10px; font-weight: 700; letter-spacing: 2px;
            text-transform: uppercase; color: var(--text-dim);
            padding: 8px 24px 12px; font-family: 'Fira Code', monospace;
        }

        #sidebar ul { list-style: none; padding: 0; margin: 0; }
        #sidebar ul li a {
            display: flex; align-items: center; gap: 12px;
            padding: 12px 24px; font-size: 13.5px; font-weight: 500;
            color: var(--text-muted); text-decoration: none;
            transition: all 0.2s; border-left: 3px solid transparent;
        }
        #sidebar ul li a:hover { color: white; background: rgba(255,255,255,0.03); }
        #sidebar ul li.active > a {
            color: var(--primary); background: rgba(249, 115, 22, 0.05);
            border-left-color: var(--primary);
        }
        #sidebar ul li a .nav-icon {
            width: 24px; display: flex; align-items: center; justify-content: center;
            font-size: 15px; color: var(--text-dim); transition: all 0.2s;
        }
        #sidebar ul li.active > a .nav-icon { color: var(--primary); }

        .sidebar-footer {
            flex-shrink: 0; border-top: 1px solid var(--border-color); padding: 20px;
        }
        .sidebar-user { display: flex; align-items: center; gap: 12px; }
        .sidebar-avatar {
            width: 36px; height: 36px;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            border-radius: 10px; flex-shrink: 0;
            display: flex; align-items: center; justify-content: center;
            font-size: 15px; font-weight: 700; color: white; font-family: 'Fira Code', monospace;
        }
        .sidebar-user-info .name { font-size: 13px; font-weight: 600; color: white; }
        .sidebar-user-info .role { font-size: 11px; color: var(--text-dim); }

        /* ── PAGE CONTENT ── */
        #content {
            margin-left: var(--sidebar-width); min-height: 100vh;
            transition: all 0.3s cubic-bezier(0.4,0,0.2,1);
            display: flex; flex-direction: column;
        }

        /* ── TOP NAVBAR ── */
        .topnav {
            background: rgba(15,23,42,0.85); backdrop-filter: blur(16px);
            border-bottom: 1px solid var(--border-color);
            padding: 16px 32px; display: flex; align-items: center; justify-content: space-between;
            position: sticky; top: 0; z-index: 500;
        }
        .topnav-left { display: flex; align-items: center; gap: 16px; }

        .btn-toggle {
            width: 36px; height: 36px; background: rgba(255,255,255,0.04);
            border: 1px solid var(--border-color); border-radius: 8px; color: var(--text-muted);
            display: flex; align-items: center; justify-content: center;
            cursor: pointer; font-size: 14px; transition: all 0.2s;
        }
        .btn-toggle:hover { border-color: rgba(249,115,22,0.3); color: var(--primary); }
        .topnav-title { font-size: 16px; font-weight: 600; color: white; font-family: 'Fira Code', monospace; }

        .topnav-right { display: flex; align-items: center; gap: 16px; }

        .user-pill {
            display: flex; align-items: center; gap: 10px;
            background: rgba(255,255,255,0.03); border: 1px solid var(--border-color);
            border-radius: 100px; padding: 6px 14px 6px 8px;
            cursor: pointer; transition: all 0.2s; text-decoration: none;
        }
        .user-pill:hover { border-color: rgba(249,115,22,0.3); background: rgba(249,115,22,0.05); }
        .user-pill-avatar {
            width: 26px; height: 26px;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            border-radius: 50%; display: flex; align-items: center; justify-content: center;
            font-size: 11px; font-weight: 700; color: white;
        }
        .user-pill-name { font-size: 13px; font-weight: 500; color: var(--text-main); }

        .dropdown-menu-dark-custom {
            background: var(--bg-card) !important; border: 1px solid var(--border-color) !important;
            border-radius: 12px !important; box-shadow: 0 20px 40px rgba(0,0,0,0.5) !important;
            padding: 8px !important; margin-top: 8px !important;
        }
        .dropdown-item-custom {
            display: flex; align-items: center; gap: 10px; padding: 10px 14px; border-radius: 8px;
            font-size: 13px; font-weight: 500; color: #ef4444 !important;
            background: transparent; border: none; width: 100%; cursor: pointer; transition: all 0.15s;
        }
        .dropdown-item-custom:hover { background: rgba(239,68,68,0.1) !important; }

        /* ── MAIN AREA ── */
        .main-content { padding: 32px; flex: 1; }

        /* ── GLOBAL UI COMPONENTS ── */
        .card {
            background: var(--bg-card) !important; border: 1px solid var(--border-color) !important;
            border-radius: 16px !important; box-shadow: 0 10px 30px rgba(0,0,0,0.2) !important;
            margin-bottom: 24px; transition: border-color 0.3s;
        }
        .card:hover { border-color: rgba(255,255,255,0.1) !important; }
        .card-header {
            background: transparent !important; border-bottom: 1px solid var(--border-color) !important;
            padding: 20px 24px !important;
        }
        .card-body { padding: 24px !important; }

        /* Buttons */
        .btn-primary {
            background: linear-gradient(135deg, var(--primary), var(--secondary)) !important;
            border: none !important; border-radius: 8px !important;
            font-weight: 600 !important; font-size: 13.5px !important; color: white !important;
            box-shadow: 0 4px 12px rgba(249, 115, 22, 0.2) !important;
        }
        .btn-primary:hover { transform: translateY(-1px); box-shadow: 0 6px 16px rgba(249, 115, 22, 0.3) !important; }
        .btn-outline-primary {
            border-color: var(--primary) !important; color: var(--primary) !important;
            border-radius: 8px !important; font-size: 13.5px !important; background: transparent !important;
        }
        .btn-outline-primary:hover { background: rgba(249,115,22,0.1) !important; }
        
        /* Tables */
        .table { color: var(--text-main) !important; margin-bottom: 0 !important; --bs-table-bg: transparent; }
        .table thead th {
            background: rgba(15,23,42,0.5) !important; border-color: var(--border-color) !important;
            color: var(--text-dim) !important; font-size: 11px !important; font-weight: 600 !important;
            text-transform: uppercase !important; letter-spacing: 1px !important; padding: 14px 16px !important;
            font-family: 'Fira Code', monospace;
        }
        .table tbody tr { background: transparent !important; }
        .table tbody td {
            background: transparent !important;
            border-color: var(--border-color) !important; color: var(--text-muted) !important;
            padding: 16px !important; vertical-align: middle !important;
        }
        .table tbody tr:hover td { background: rgba(255,255,255,0.03) !important; color: white !important; }

        /* Badges */
        .badge { padding: 6px 10px !important; font-weight: 600 !important; border-radius: 6px !important; font-family: 'Fira Code', monospace; font-size: 10px !important; }
        .bg-success { background: rgba(16,185,129,0.15) !important; color: #34d399 !important; border: 1px solid rgba(16,185,129,0.2) !important; }
        .bg-warning { background: rgba(245,158,11,0.15) !important; color: #fbbf24 !important; border: 1px solid rgba(245,158,11,0.2) !important; }
        .bg-danger { background: rgba(239,68,68,0.15) !important; color: #f87171 !important; border: 1px solid rgba(239,68,68,0.2) !important; }
        .bg-primary { background: rgba(249,115,22,0.15) !important; color: var(--primary) !important; border: 1px solid rgba(249,115,22,0.2) !important; }

        /* Form Controls */
        .form-control, .form-select {
            background: rgba(15,23,42,0.5) !important; border: 1px solid rgba(255,255,255,0.1) !important;
            color: white !important; border-radius: 8px !important; padding: 12px 16px !important;
        }
        .form-control:focus, .form-select:focus {
            border-color: var(--primary) !important; box-shadow: 0 0 0 3px rgba(249,115,22,0.15) !important;
            background: rgba(249,115,22,0.03) !important;
        }
        .form-label { color: var(--text-muted) !important; font-size: 12px !important; font-weight: 600 !important; margin-bottom: 8px !important; font-family: 'Fira Code', monospace; }

        /* List Groups */
        .list-group-item {
            background: transparent !important; border-color: var(--border-color) !important; color: var(--text-muted) !important;
        }

        /* Typography resets */
        h1,h2,h3,h4,h5,h6 { color: white; font-weight: 700; margin-bottom: 0.5rem; }
        .text-muted { color: var(--text-muted) !important; }
        .text-primary-custom { color: var(--primary) !important; }

        /* Responsive */
        @media (max-width: 768px) {
            #sidebar { transform: translateX(-100%); }
            #sidebar.active { transform: translateX(0); }
            #content { margin-left: 0; }
            .topnav { padding: 14px 20px; }
            .main-content { padding: 20px; }
        }
    </style>
    @stack('styles')
</head>
<body>
    <!-- SIDEBAR -->
    <nav id="sidebar">
        <div class="sidebar-header">
            <a href="/" class="sidebar-brand">
                <div class="sidebar-logo"><i class="fas fa-laptop-code"></i></div>
                <div class="sidebar-brand-text">
                    <span class="label">Sistem Pembelajaran</span>
                    <span class="name">Tutor Cerdas</span>
                </div>
            </a>
        </div>

        <div class="sidebar-nav">
            <ul class="list-unstyled">
                @if(auth()->user()->isAdmin())
                    <li><div class="nav-section-label">Menu Admin</div></li>
                    <li class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                        <a href="{{ route('admin.dashboard') }}">
                            <span class="nav-icon"><i class="fas fa-terminal"></i></span> Dasbor Admin
                        </a>
                    </li>
                    <li class="{{ request()->routeIs('admin.materials.*') ? 'active' : '' }}">
                        <a href="{{ route('admin.materials.index') }}">
                            <span class="nav-icon"><i class="fas fa-book"></i></span> Kelola Materi
                        </a>
                    </li>
                    <li class="{{ request()->routeIs('admin.quizzes.*') || request()->routeIs('admin.questions.*') ? 'active' : '' }}">
                        <a href="{{ route('admin.quizzes.index') }}">
                            <span class="nav-icon"><i class="fas fa-tasks"></i></span> Kelola Kuis
                        </a>
                    </li>
                    <li class="{{ request()->routeIs('admin.knn-trainings.*') ? 'active' : '' }}">
                        <a href="{{ route('admin.knn-trainings.index') }}">
                            <span class="nav-icon"><i class="fas fa-database"></i></span> Data Training KNN
                        </a>
                    </li>
                    <li class="{{ request()->routeIs('admin.results.*') ? 'active' : '' }}">
                        <a href="{{ route('admin.results.index') }}">
                            <span class="nav-icon"><i class="fas fa-chart-bar"></i></span> Hasil Siswa
                        </a>
                    </li>
                    <li class="{{ request()->routeIs('admin.recommendations.*') ? 'active' : '' }}">
                        <a href="{{ route('admin.recommendations.index') }}">
                            <span class="nav-icon"><i class="fas fa-brain"></i></span> Rekomendasi Adaptif
                        </a>
                    </li>
                @else
                    <li><div class="nav-section-label">Menu Siswa</div></li>
                    <li class="{{ request()->routeIs('student.dashboard') ? 'active' : '' }}">
                        <a href="{{ route('student.dashboard') }}">
                            <span class="nav-icon"><i class="fas fa-terminal"></i></span> Dasbor Belajar
                        </a>
                    </li>
                    <li class="{{ request()->routeIs('student.materials.*') ? 'active' : '' }}">
                        <a href="{{ route('student.materials.index') }}">
                            <span class="nav-icon"><i class="fas fa-book-reader"></i></span> Modul Materi
                        </a>
                    </li>
                @endif
            </ul>
        </div>

        <div class="sidebar-footer">
            <div class="sidebar-user">
                <div class="sidebar-avatar">{{ substr(auth()->user()->name, 0, 1) }}</div>
                <div class="sidebar-user-info">
                    <div class="name">{{ auth()->user()->name }}</div>
                    <div class="role">{{ auth()->user()->isAdmin() ? 'Administrator' : 'Siswa' }}</div>
                </div>
            </div>
        </div>
    </nav>

    <!-- PAGE CONTENT -->
    <div id="content">
        <!-- TOP NAVBAR -->
        <div class="topnav">
            <div class="topnav-left">
                <button class="btn-toggle" id="sidebarCollapse">
                    <i class="fas fa-bars"></i>
                </button>
                <span class="topnav-title">@yield('title', 'Dasbor')</span>
            </div>

            <div class="topnav-right">
                <div class="dropdown">
                    <a href="#" class="user-pill dropdown-toggle" id="userDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                        <div class="user-pill-avatar">{{ substr(auth()->user()->name, 0, 1) }}</div>
                        <span class="user-pill-name">{{ auth()->user()->name }}</span>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end dropdown-menu-dark-custom" aria-labelledby="userDropdown">
                        <li>
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="dropdown-item-custom">
                                    <i class="fas fa-sign-out-alt"></i> Keluar Aplikasi
                                </button>
                            </form>
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- MAIN CONTENT -->
        <div class="main-content">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert" style="background: rgba(16,185,129,0.1); border: 1px solid rgba(16,185,129,0.3); color: #34d399; border-radius: 12px;">
                    <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close" style="filter: invert(1) opacity(0.5);"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert" style="background: rgba(239,68,68,0.1); border: 1px solid rgba(239,68,68,0.3); color: #f87171; border-radius: 12px;">
                    <i class="fas fa-exclamation-circle me-2"></i> {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close" style="filter: invert(1) opacity(0.5);"></button>
                </div>
            @endif

            @yield('content')
        </div>
    </div>

    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        document.getElementById('sidebarCollapse').addEventListener('click', function() {
            const sidebar = document.getElementById('sidebar');
            const content = document.getElementById('content');
            if (window.innerWidth <= 768) {
                sidebar.classList.toggle('active');
            } else {
                if (sidebar.style.width === '0px' || sidebar.style.width === '') {
                    sidebar.style.width = 'var(--sidebar-width)';
                    content.style.marginLeft = 'var(--sidebar-width)';
                } else {
                    sidebar.style.width = '0px';
                    content.style.marginLeft = '0px';
                }
            }
        });
    </script>

    @stack('scripts')
</body>
</html>
