<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'SPK Karyawan Terbaik') | Metode SAW</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.11.3/font/bootstrap-icons.min.css">
    <style>
        :root {
            --sidebar-width: 260px;
            --primary: #4f46e5;
            --primary-dark: #3730a3;
            --primary-light: #eef2ff;
        }
        body { background: #f8f9fa; font-family: 'Segoe UI', sans-serif; }

        /* Sidebar */
        #sidebar {
            width: var(--sidebar-width);
            min-height: 100vh;
            background: #1e1b4b;
            position: fixed;
            top: 0; left: 0;
            z-index: 100;
            transition: transform 0.3s;
        }
        .sidebar-brand {
            padding: 1.25rem 1.5rem;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }
        .sidebar-brand h5 { color: #fff; font-weight: 700; margin: 0; font-size: 1rem; }
        .sidebar-brand small { color: #a5b4fc; font-size: 0.75rem; }
        .sidebar-nav { padding: 1rem 0; }
        .nav-section-title {
            color: #6366f1;
            font-size: 0.65rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            padding: 0.75rem 1.5rem 0.25rem;
        }
        .sidebar-link {
            display: flex;
            align-items: center;
            gap: 0.65rem;
            padding: 0.6rem 1.5rem;
            color: #c7d2fe;
            text-decoration: none;
            font-size: 0.875rem;
            border-left: 3px solid transparent;
            transition: all 0.15s;
        }
        .sidebar-link:hover { background: rgba(99,102,241,0.15); color: #fff; }
        .sidebar-link.active { background: rgba(99,102,241,0.2); color: #fff; border-left-color: #6366f1; font-weight: 600; }
        .sidebar-link i { font-size: 1rem; width: 20px; }

        /* Main content */
        #main-content {
            margin-left: var(--sidebar-width);
            min-height: 100vh;
        }
        .top-navbar {
            background: #fff;
            padding: 0.75rem 1.5rem;
            border-bottom: 1px solid #e5e7eb;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .top-navbar .page-title { font-size: 1rem; font-weight: 600; color: #1e1b4b; }
        .content-area { padding: 1.5rem; }

        /* Cards */
        .stat-card {
            background: #fff;
            border-radius: 12px;
            padding: 1.25rem;
            border: 1px solid #e5e7eb;
            box-shadow: 0 1px 3px rgba(0,0,0,0.05);
        }
        .stat-card .icon-box {
            width: 48px; height: 48px;
            border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.4rem;
        }
        .card { border: 1px solid #e5e7eb; border-radius: 12px; box-shadow: 0 1px 3px rgba(0,0,0,0.05); }
        .card-header { background: #fff; border-bottom: 1px solid #e5e7eb; padding: 1rem 1.25rem; font-weight: 600; }

        /* Tables */
        .table th { font-size: 0.75rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.05em; color: #6b7280; background: #f9fafb; }
        .table td { vertical-align: middle; font-size: 0.875rem; }

        /* Badges */
        .badge-benefit { background: #d1fae5; color: #065f46; font-size: 0.7rem; padding: 3px 8px; border-radius: 20px; font-weight: 600; }
        .badge-cost    { background: #fee2e2; color: #991b1b; font-size: 0.7rem; padding: 3px 8px; border-radius: 20px; font-weight: 600; }

        /* Winner card */
        .winner-card {
            background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%);
            border-radius: 16px;
            padding: 1.5rem;
            color: white;
        }
        .winner-avatar {
            width: 60px; height: 60px;
            background: rgba(255,255,255,0.2);
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.5rem; font-weight: 700;
        }

        /* Score bar */
        .score-bar { background: #e5e7eb; border-radius: 99px; height: 6px; overflow: hidden; }
        .score-fill { height: 100%; border-radius: 99px; background: var(--primary); }

        .rank-badge-1 { background: #fef3c7; color: #92400e; font-weight: 700; }
        .rank-badge-2 { background: #f1f5f9; color: #334155; font-weight: 700; }
        .rank-badge-3 { background: #fee2e2; color: #991b1b; font-weight: 700; }

        @media (max-width: 768px) {
            #sidebar { transform: translateX(-100%); }
            #sidebar.show { transform: translateX(0); }
            #main-content { margin-left: 0; }
        }
    </style>
    @stack('styles')
</head>
<body>

{{-- Sidebar --}}
<nav id="sidebar">
    <div class="sidebar-brand">
        <h5><i class="bi bi-award-fill me-2" style="color:#818cf8;"></i>SPK Karyawan</h5>
        <small>Sistem Pendukung Keputusan</small>
    </div>
    <div class="sidebar-nav">
        <div class="nav-section-title">Menu Utama</div>
        <a href="{{ route('dashboard') }}" class="sidebar-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <i class="bi bi-speedometer2"></i> Dashboard
        </a>

        <div class="nav-section-title mt-2">Data Master</div>
        <a href="{{ route('karyawan.index') }}" class="sidebar-link {{ request()->routeIs('karyawan.*') ? 'active' : '' }}">
            <i class="bi bi-people-fill"></i> Data Karyawan
        </a>
        <a href="{{ route('kriteria.index') }}" class="sidebar-link {{ request()->routeIs('kriteria.*') ? 'active' : '' }}">
            <i class="bi bi-list-check"></i> Kriteria & Bobot
        </a>

        <div class="nav-section-title mt-2">Perhitungan SAW</div>
        <a href="{{ route('hasil.proses') }}" class="sidebar-link {{ request()->routeIs('hasil.proses') ? 'active' : '' }}">
            <i class="bi bi-calculator-fill"></i> Proses SAW
        </a>
        <a href="{{ route('hasil.ranking') }}" class="sidebar-link {{ request()->routeIs('hasil.ranking') ? 'active' : '' }}">
            <i class="bi bi-trophy-fill"></i> Hasil Ranking
        </a>
    </div>
</nav>

{{-- Main --}}
<div id="main-content">
    <div class="top-navbar">
        <div class="d-flex align-items-center gap-3">
            <button class="btn btn-sm d-md-none" onclick="document.getElementById('sidebar').classList.toggle('show')">
                <i class="bi bi-list fs-5"></i>
            </button>
            <span class="page-title">@yield('page-title', 'Dashboard')</span>
        </div>
        <div class="d-flex align-items-center gap-2">
            <span class="badge bg-primary">Metode SAW</span>
            <span class="badge bg-secondary">Laravel</span>
        </div>
    </div>

    <div class="content-area">
        {{-- Alert --}}
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @yield('content')
    </div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>
