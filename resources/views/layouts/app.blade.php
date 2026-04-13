<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Aplikasi Parkir')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        :root {
            --pink-50:  #fdf2f8;
            --pink-100: #fce7f3;
            --pink-200: #fbcfe8;
            --pink-300: #f9a8d4;
            --pink-400: #f472b6;
            --pink-500: #ec4899;
            --pink-600: #db2777;
            --white:    #ffffff;
            --gray-50:  #f9fafb;
            --gray-100: #f3f4f6;
            --gray-200: #e5e7eb;
            --gray-400: #9ca3af;
            --gray-500: #6b7280;
            --gray-700: #374151;
            --gray-800: #1f2937;
            --sidebar-w: 240px;
        }
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Poppins', sans-serif; background: var(--pink-50); color: var(--gray-700); min-height: 100vh; }

        /* ── Sidebar ── */
        .sidebar {
            position: fixed; top: 0; left: 0; width: var(--sidebar-w);
            height: 100vh; background: var(--white);
            border-right: 1px solid var(--pink-200);
            display: flex; flex-direction: column;
            box-shadow: 2px 0 12px rgba(236,72,153,.08);
            z-index: 100; overflow-y: auto;
        }
        .sidebar-brand {
            padding: 20px 16px 16px;
            border-bottom: 1px solid var(--pink-100);
            display: flex; align-items: center; gap: 10px;
        }
        .sidebar-brand .brand-icon {
            width: 40px; height: 40px; border-radius: 10px;
            background: linear-gradient(135deg, var(--pink-400), var(--pink-600));
            display: flex; align-items: center; justify-content: center;
            color: white; font-size: 18px; font-weight: 700;
        }
        .sidebar-brand .brand-text { line-height: 1.2; }
        .sidebar-brand .brand-text h2 { font-size: 13px; font-weight: 700; color: var(--pink-600); }
        .sidebar-brand .brand-text p  { font-size: 10px; color: var(--gray-400); }

        .sidebar-section { padding: 12px 12px 4px; font-size: 10px; font-weight: 600; color: var(--gray-400); text-transform: uppercase; letter-spacing: .8px; }

        .sidebar-nav { padding: 8px 10px; flex: 1; }
        .nav-item { display: flex; align-items: center; gap: 10px; padding: 9px 12px; border-radius: 10px; color: var(--gray-500); text-decoration: none; font-size: 13px; font-weight: 500; transition: all .2s; margin-bottom: 2px; }
        .nav-item:hover { background: var(--pink-50); color: var(--pink-500); }
        .nav-item.active { background: var(--pink-100); color: var(--pink-600); font-weight: 600; }
        .nav-item i { width: 18px; text-align: center; font-size: 14px; }

        .sidebar-footer { padding: 12px 10px; border-top: 1px solid var(--pink-100); }
        .user-info { display: flex; align-items: center; gap: 10px; padding: 8px 12px; border-radius: 10px; background: var(--pink-50); margin-bottom: 8px; }
        .user-avatar { width: 34px; height: 34px; border-radius: 50%; background: linear-gradient(135deg, var(--pink-300), var(--pink-500)); display: flex; align-items: center; justify-content: center; color: white; font-size: 13px; font-weight: 700; flex-shrink: 0; }
        .user-detail h4 { font-size: 12px; font-weight: 600; color: var(--gray-700); }
        .user-detail p  { font-size: 10px; color: var(--gray-400); text-transform: capitalize; }
        .btn-logout { display: flex; align-items: center; gap: 8px; width: 100%; padding: 8px 12px; border: none; border-radius: 10px; background: transparent; color: var(--gray-500); font-size: 13px; font-family: 'Poppins', sans-serif; cursor: pointer; transition: all .2s; }
        .btn-logout:hover { background: #fee2e2; color: #ef4444; }

        /* ── Main ── */
        .main-wrapper { margin-left: var(--sidebar-w); min-height: 100vh; display: flex; flex-direction: column; }
        .topbar { background: var(--white); border-bottom: 1px solid var(--pink-100); padding: 12px 24px; display: flex; align-items: center; justify-content: space-between; position: sticky; top: 0; z-index: 50; }
        .topbar-search { display: flex; align-items: center; gap: 8px; background: var(--pink-50); border: 1px solid var(--pink-200); border-radius: 20px; padding: 6px 14px; width: 260px; }
        .topbar-search input { border: none; background: transparent; outline: none; font-size: 13px; color: var(--gray-700); width: 100%; font-family: 'Poppins', sans-serif; }
        .topbar-search i { color: var(--gray-400); font-size: 13px; }
        .topbar-right { display: flex; align-items: center; gap: 12px; }
        .topbar-user { display: flex; align-items: center; gap: 8px; }
        .topbar-user span { font-size: 13px; font-weight: 500; color: var(--gray-700); }
        .topbar-user small { font-size: 11px; color: var(--gray-400); display: block; text-align: right; text-transform: capitalize; }

        .page-content { padding: 24px; flex: 1; }
        .page-header { margin-bottom: 20px; }
        .page-header h1 { font-size: 20px; font-weight: 700; color: var(--gray-800); }
        .page-header p  { font-size: 13px; color: var(--gray-400); margin-top: 2px; }

        /* ── Cards ── */
        .card { background: var(--white); border-radius: 14px; border: 1px solid var(--pink-100); box-shadow: 0 2px 8px rgba(236,72,153,.06); }
        .card-header { padding: 16px 20px; border-bottom: 1px solid var(--pink-100); display: flex; align-items: center; justify-content: space-between; }
        .card-header h3 { font-size: 14px; font-weight: 600; color: var(--gray-800); }
        .card-body { padding: 20px; }

        /* ── Stat Cards ── */
        .stats-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 16px; margin-bottom: 20px; }
        .stat-card { background: var(--white); border-radius: 14px; padding: 18px; border: 1px solid var(--pink-100); box-shadow: 0 2px 8px rgba(236,72,153,.06); display: flex; align-items: center; gap: 14px; }
        .stat-icon { width: 48px; height: 48px; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 20px; flex-shrink: 0; }
        .stat-icon.pink   { background: var(--pink-100); color: var(--pink-500); }
        .stat-icon.green  { background: #dcfce7; color: #16a34a; }
        .stat-icon.orange { background: #ffedd5; color: #ea580c; }
        .stat-icon.blue   { background: #dbeafe; color: #2563eb; }
        .stat-info h3 { font-size: 22px; font-weight: 700; color: var(--gray-800); }
        .stat-info p  { font-size: 12px; color: var(--gray-400); margin-top: 2px; }

        /* ── Table ── */
        .table-responsive { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; font-size: 13px; }
        thead th { background: var(--pink-50); color: var(--gray-500); font-weight: 600; font-size: 11px; text-transform: uppercase; letter-spacing: .5px; padding: 10px 14px; text-align: left; border-bottom: 1px solid var(--pink-100); }
        tbody td { padding: 11px 14px; border-bottom: 1px solid var(--gray-100); color: var(--gray-700); vertical-align: middle; }
        tbody tr:last-child td { border-bottom: none; }
        tbody tr:hover { background: var(--pink-50); }

        /* ── Badges ── */
        .badge { display: inline-flex; align-items: center; padding: 3px 10px; border-radius: 20px; font-size: 11px; font-weight: 600; }
        .badge-masuk   { background: #dcfce7; color: #16a34a; }
        .badge-keluar  { background: #fee2e2; color: #dc2626; }
        .badge-admin   { background: var(--pink-100); color: var(--pink-600); }
        .badge-petugas { background: #dbeafe; color: #2563eb; }
        .badge-owner   { background: #fef9c3; color: #ca8a04; }
        .badge-aktif   { background: #dcfce7; color: #16a34a; }
        .badge-nonaktif{ background: #fee2e2; color: #dc2626; }
        .badge-motor   { background: #dbeafe; color: #2563eb; }
        .badge-mobil   { background: var(--pink-100); color: var(--pink-600); }
        .badge-lainnya { background: #f3e8ff; color: #7c3aed; }

        /* ── Buttons ── */
        .btn { display: inline-flex; align-items: center; gap: 6px; padding: 8px 16px; border-radius: 8px; font-size: 13px; font-weight: 500; font-family: 'Poppins', sans-serif; cursor: pointer; border: none; text-decoration: none; transition: all .2s; }
        .btn-primary { background: linear-gradient(135deg, var(--pink-400), var(--pink-600)); color: white; }
        .btn-primary:hover { opacity: .9; transform: translateY(-1px); box-shadow: 0 4px 12px rgba(236,72,153,.3); }
        .btn-secondary { background: var(--gray-100); color: var(--gray-700); }
        .btn-secondary:hover { background: var(--gray-200); }
        .btn-success { background: #dcfce7; color: #16a34a; }
        .btn-success:hover { background: #bbf7d0; }
        .btn-danger  { background: #fee2e2; color: #dc2626; }
        .btn-danger:hover  { background: #fecaca; }
        .btn-warning { background: #fef9c3; color: #ca8a04; }
        .btn-warning:hover { background: #fef08a; }
        .btn-sm { padding: 5px 10px; font-size: 12px; }
        .btn-icon { width: 32px; height: 32px; padding: 0; justify-content: center; border-radius: 8px; }

        /* ── Forms ── */
        .form-group { margin-bottom: 16px; }
        .form-label { display: block; font-size: 13px; font-weight: 500; color: var(--gray-700); margin-bottom: 6px; }
        .form-control { width: 100%; padding: 9px 12px; border: 1px solid var(--pink-200); border-radius: 8px; font-size: 13px; font-family: 'Poppins', sans-serif; color: var(--gray-700); background: var(--white); outline: none; transition: border-color .2s; }
        .form-control:focus { border-color: var(--pink-400); box-shadow: 0 0 0 3px rgba(244,114,182,.15); }
        .form-control.is-invalid { border-color: #ef4444; }
        .invalid-feedback { font-size: 12px; color: #ef4444; margin-top: 4px; }
        select.form-control { cursor: pointer; }

        /* ── Alerts ── */
        .alert { padding: 12px 16px; border-radius: 10px; font-size: 13px; margin-bottom: 16px; display: flex; align-items: center; gap: 8px; }
        .alert-success { background: #dcfce7; color: #16a34a; border: 1px solid #bbf7d0; }
        .alert-error   { background: #fee2e2; color: #dc2626; border: 1px solid #fecaca; }
        .alert-info    { background: #dbeafe; color: #2563eb; border: 1px solid #bfdbfe; }

        /* ── Pagination ── */
        .pagination-wrapper { padding: 14px 20px; border-top: 1px solid var(--pink-100); display: flex; align-items: center; justify-content: space-between; }
        .pagination-info { font-size: 12px; color: var(--gray-400); }
        nav.pagination { display: flex; gap: 4px; }
        .page-link { display: inline-flex; align-items: center; justify-content: center; width: 32px; height: 32px; border-radius: 8px; font-size: 13px; text-decoration: none; color: var(--gray-500); border: 1px solid var(--pink-200); transition: all .2s; }
        .page-link:hover, .page-link.active { background: var(--pink-500); color: white; border-color: var(--pink-500); }

        /* ── Grid ── */
        .grid-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
        .grid-3 { display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 20px; }

        /* ── Responsive ── */
        @media (max-width: 1024px) { .stats-grid { grid-template-columns: repeat(2, 1fr); } }
        @media (max-width: 768px)  { .sidebar { transform: translateX(-100%); } .main-wrapper { margin-left: 0; } .stats-grid { grid-template-columns: 1fr; } }
    </style>
    @stack('styles')
</head>
<body>
    <!-- Sidebar -->
    <aside class="sidebar">
        <div class="sidebar-brand">
            <div class="brand-icon">P</div>
            <div class="brand-text">
                <h2>APLIKASI PARKIR</h2>
                <p>Sistem Parkir Modern</p>
            </div>
        </div>

        <nav class="sidebar-nav">
            @yield('sidebar-menu')
        </nav>

        <div class="sidebar-footer">
            <div class="user-info">
                <div class="user-avatar">{{ strtoupper(substr(auth()->user()->nama_lengkap, 0, 1)) }}</div>
                <div class="user-detail">
                    <h4>{{ auth()->user()->nama_lengkap }}</h4>
                    <p>{{ auth()->user()->role }}</p>
                </div>
            </div>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn-logout">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </button>
            </form>
        </div>
    </aside>

    <!-- Main -->
    <div class="main-wrapper">
        <header class="topbar">
            <div class="topbar-search">
                <i class="fas fa-search"></i>
                <input type="text" placeholder="Cari sesuatu...">
            </div>
            <div class="topbar-right">
                <div class="topbar-user">
                    <div class="user-avatar" style="width:32px;height:32px;font-size:12px;">
                        {{ strtoupper(substr(auth()->user()->nama_lengkap, 0, 1)) }}
                    </div>
                    <div>
                        <span>{{ auth()->user()->nama_lengkap }}</span>
                        <small>{{ auth()->user()->role }}</small>
                    </div>
                </div>
            </div>
        </header>

        <main class="page-content">
            @if(session('success'))
                <div class="alert alert-success"><i class="fas fa-check-circle"></i> {{ session('success') }}</div>
            @endif
            @if(session('error'))
                <div class="alert alert-error"><i class="fas fa-exclamation-circle"></i> {{ session('error') }}</div>
            @endif

            @yield('content')
        </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
    @stack('scripts')
</body>
</html>
