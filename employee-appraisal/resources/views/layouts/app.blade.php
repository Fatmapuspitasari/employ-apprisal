<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Employee Appraisal')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root {
            color-scheme: light;
            --bg: #f6f7f9;
            --panel: #ffffff;
            --text: #172033;
            --muted: #647084;
            --line: #dfe3ea;
            --primary: #2563eb;
            --primary-dark: #1d4ed8;
            --danger: #dc2626;
            --danger-soft: #fee2e2;
            --success: #047857;
            --success-soft: #d1fae5;
            --warning: #b45309;
            --warning-soft: #fef3c7;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: var(--bg);
            color: var(--text);
            font-family: Arial, Helvetica, sans-serif;
            line-height: 1.5;
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        .shell {
            max-width: 1120px;
            margin: 0 auto;
            padding: 28px 18px 48px;
        }

        .topbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            margin-bottom: 24px;
        }

        .brand {
            display: flex;
            flex-direction: column;
            gap: 2px;
        }

        .brand strong {
            font-size: 22px;
        }

        .brand span,
        .muted {
            color: var(--muted);
            font-size: 14px;
        }

        .nav {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .panel {
            background: var(--panel);
            border: 1px solid var(--line);
            border-radius: 8px;
            box-shadow: 0 10px 24px rgba(23, 32, 51, 0.06);
        }

        .panel-header,
        .panel-body {
            padding: 20px;
        }

        .panel-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            border-bottom: 1px solid var(--line);
        }

        h1,
        h2 {
            margin: 0;
            line-height: 1.2;
        }

        h1 {
            font-size: 26px;
        }

        h2 {
            font-size: 20px;
        }

        .button,
        button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            min-height: 40px;
            border: 0;
            border-radius: 6px;
            padding: 9px 14px;
            background: var(--primary);
            color: #ffffff;
            cursor: pointer;
            font-size: 14px;
            font-weight: 700;
        }

        .button:hover,
        button:hover {
            background: var(--primary-dark);
        }

        .button.secondary {
            background: #eef2f7;
            color: var(--text);
        }

        .button.secondary:hover {
            background: #e2e8f0;
        }

        .button.disabled {
            cursor: not-allowed;
            opacity: 0.55;
        }

        .button.danger,
        button.danger {
            background: var(--danger-soft);
            color: var(--danger);
        }

        .button.danger:hover,
        button.danger:hover {
            background: #fecaca;
        }

        .alert {
            margin-bottom: 16px;
            border-radius: 6px;
            padding: 12px 14px;
            font-weight: 700;
        }

        .alert.success {
            background: var(--success-soft);
            color: var(--success);
        }

        .alert.error {
            background: var(--danger-soft);
            color: var(--danger);
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 12px;
            margin-bottom: 18px;
        }

        .stats-grid.dashboard-stats {
            grid-template-columns: repeat(4, minmax(0, 1fr));
        }

        .stat {
            border: 1px solid var(--line);
            border-radius: 8px;
            padding: 14px;
            background: #fbfcfe;
        }

        .stat span {
            display: block;
            color: var(--muted);
            font-size: 13px;
            font-weight: 700;
            margin-bottom: 6px;
        }

        .stat strong {
            display: block;
            font-size: 28px;
            line-height: 1;
        }

        .filters {
            display: grid;
            grid-template-columns: minmax(220px, 1fr) minmax(160px, 220px) auto;
            align-items: end;
            gap: 12px;
            margin-bottom: 18px;
        }

        .filter-actions {
            display: flex;
            gap: 8px;
        }

        .dashboard-grid {
            display: grid;
            grid-template-columns: minmax(0, 1.4fr) minmax(280px, 0.8fr);
            gap: 16px;
        }

        .section-block {
            border: 1px solid var(--line);
            border-radius: 8px;
            background: #ffffff;
        }

        .section-title {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            border-bottom: 1px solid var(--line);
            padding: 16px;
        }

        .section-title a {
            color: var(--primary);
            font-size: 14px;
            font-weight: 700;
        }

        .list {
            display: grid;
        }

        .list-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 14px 16px;
            border-bottom: 1px solid var(--line);
        }

        .list-item:last-child {
            border-bottom: 0;
        }

        .list-item span {
            display: block;
            color: var(--muted);
            font-size: 13px;
        }

        .table-wrap {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 760px;
        }

        th,
        td {
            border-bottom: 1px solid var(--line);
            padding: 14px 12px;
            text-align: left;
            vertical-align: middle;
        }

        th {
            color: var(--muted);
            font-size: 12px;
            text-transform: uppercase;
        }

        tr:last-child td {
            border-bottom: 0;
        }

        .actions {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
        }

        .badge {
            display: inline-flex;
            align-items: center;
            border-radius: 999px;
            padding: 4px 10px;
            background: #eef2f7;
            color: var(--muted);
            font-size: 12px;
            font-weight: 700;
            text-transform: capitalize;
        }

        .badge.active {
            background: var(--success-soft);
            color: var(--success);
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 16px;
        }

        .field {
            display: flex;
            flex-direction: column;
            gap: 7px;
        }

        .field.full {
            grid-column: 1 / -1;
        }

        label {
            color: #334155;
            font-size: 14px;
            font-weight: 700;
        }

        input,
        select {
            width: 100%;
            min-height: 42px;
            border: 1px solid var(--line);
            border-radius: 6px;
            padding: 9px 11px;
            background: #ffffff;
            color: var(--text);
            font: inherit;
        }

        input:focus,
        select:focus {
            border-color: var(--primary);
            outline: 3px solid rgba(37, 99, 235, 0.14);
        }

        .error-text {
            color: var(--danger);
            font-size: 13px;
        }

        .form-actions {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            margin-top: 20px;
        }

        .empty {
            padding: 36px 20px;
            text-align: center;
            color: var(--muted);
        }

        .empty.compact {
            padding: 24px 16px;
        }

        .pagination {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 18px;
        }

        .page-info {
            color: var(--muted);
            font-size: 14px;
        }

        @media (max-width: 720px) {
            .topbar,
            .panel-header,
            .nav,
            .form-actions,
            .pagination,
            .filter-actions {
                align-items: stretch;
                flex-direction: column;
            }

            .stats-grid,
            .stats-grid.dashboard-stats,
            .dashboard-grid,
            .filters {
                grid-template-columns: 1fr;
            }

            .form-grid {
                grid-template-columns: 1fr;
            }
        }

        .app-shell {
            display: grid;
            grid-template-columns: 280px minmax(0, 1fr);
            min-height: 100vh;
        }

        .app-sidebar {
            position: sticky;
            top: 0;
            height: 100vh;
            padding: 22px 18px;
            background: linear-gradient(180deg, #0f2f78 0%, #1d4ed8 55%, #0b2568 100%);
            color: #ffffff;
            overflow-y: auto;
        }

        .brand-mark {
            width: 44px;
            height: 44px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 14px;
            background: rgba(255, 255, 255, 0.16);
            box-shadow: inset 0 0 0 1px rgba(255, 255, 255, 0.2);
        }

        .sidebar-link {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 7px;
            padding: 11px 13px;
            border-radius: 12px;
            color: rgba(255, 255, 255, 0.78);
            font-weight: 700;
            transition: 0.18s ease;
        }

        .sidebar-link:hover,
        .sidebar-link.active {
            color: #ffffff;
            background: rgba(255, 255, 255, 0.14);
            transform: translateX(4px);
        }

        .app-main {
            min-width: 0;
        }

        .app-navbar {
            position: sticky;
            top: 0;
            z-index: 20;
            background: rgba(255, 255, 255, 0.92);
            border-bottom: 1px solid var(--line);
            backdrop-filter: blur(14px);
        }

        .shell {
            max-width: 1180px;
        }

        .metric-card {
            border: 0;
            border-radius: 18px;
            color: #ffffff;
            box-shadow: 0 16px 32px rgba(15, 23, 42, 0.13);
            transition: 0.18s ease;
            overflow: hidden;
        }

        .metric-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 20px 38px rgba(15, 23, 42, 0.16);
        }

        .metric-icon {
            width: 48px;
            height: 48px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 16px;
            background: rgba(255, 255, 255, 0.2);
            font-size: 22px;
        }

        .bg-metric-blue { background: linear-gradient(135deg, #2563eb, #1d4ed8); }
        .bg-metric-green { background: linear-gradient(135deg, #059669, #047857); }
        .bg-metric-amber { background: linear-gradient(135deg, #f59e0b, #b45309); }
        .bg-metric-purple { background: linear-gradient(135deg, #7c3aed, #5b21b6); }
        .bg-metric-slate { background: linear-gradient(135deg, #475569, #1e293b); }

        .table-modern {
            --bs-table-striped-bg: #f8fbff;
        }

        .table-modern thead th {
            position: sticky;
            top: 0;
            z-index: 1;
            background: #eef4ff;
            color: #334155;
            font-size: 12px;
            letter-spacing: 0.04em;
            text-transform: uppercase;
            white-space: nowrap;
        }

        .table-modern tbody tr {
            transition: 0.16s ease;
        }

        .table-modern tbody tr:hover {
            background: #eef6ff;
        }

        .soft-badge {
            border-radius: 999px;
            padding: 6px 10px;
            font-size: 12px;
            font-weight: 700;
            text-transform: capitalize;
        }

        .soft-badge.success {
            background: #dcfce7;
            color: #047857;
        }

        .soft-badge.muted {
            background: #e2e8f0;
            color: #475569;
        }

        @media (max-width: 991.98px) {
            .app-shell {
                grid-template-columns: 1fr;
            }

            .app-sidebar {
                position: relative;
                height: auto;
                border-radius: 0 0 22px 22px;
            }
        }

        @media print {
            .app-sidebar,
            .app-navbar,
            .no-print {
                display: none !important;
            }

            .app-shell {
                display: block;
            }
        }
    </style>
    @stack('styles')
</head>
<body>
    <div class="app-shell">
        <aside class="app-sidebar">
            <a class="d-flex align-items-center gap-3 text-white mb-4" href="{{ Route::has('dashboard') ? route('dashboard') : route('employees.index') }}">
                <span class="brand-mark"><i class="fa-solid fa-chart-line"></i></span>
                <span>
                    <span class="d-block fw-bold fs-5">Employee Appraisal</span>
                    <small class="text-white-50">HR Performance Suite</small>
                </span>
            </a>

            <nav aria-label="Sidebar">
                <a class="sidebar-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ Route::has('dashboard') ? route('dashboard') : route('employees.index') }}">
                    <i class="fa-solid fa-gauge-high"></i><span>Dashboard</span>
                </a>
                <a class="sidebar-link {{ request()->routeIs('employees.*') ? 'active' : '' }}" href="{{ route('employees.index') }}">
                    <i class="fa-solid fa-users"></i><span>Data Pegawai</span>
                </a>
                <a class="sidebar-link {{ request()->routeIs('appraisals.*') ? 'active' : '' }}" href="{{ route('appraisals.index') }}"><i class="fa-solid fa-clipboard-check"></i><span>Penilaian</span></a>
                <a class="sidebar-link {{ request()->routeIs('departments.*') ? 'active' : '' }}" href="{{ route('departments.index') }}"><i class="fa-solid fa-building"></i><span>Departemen</span></a>
                <a class="sidebar-link {{ request()->routeIs('reports.*') ? 'active' : '' }}" href="{{ route('reports.index') }}"><i class="fa-solid fa-file-lines"></i><span>Laporan</span></a>
                <a class="sidebar-link {{ request()->routeIs('users.*') ? 'active' : '' }}" href="{{ route('users.index') }}"><i class="fa-solid fa-user-gear"></i><span>User Management</span></a>
                <a class="sidebar-link {{ request()->routeIs('profile.*') ? 'active' : '' }}" href="{{ route('profile.edit') }}"><i class="fa-solid fa-id-card"></i><span>Profile</span></a>
                <a class="sidebar-link {{ request()->routeIs('settings.*') ? 'active' : '' }}" href="{{ route('settings.index') }}"><i class="fa-solid fa-gear"></i><span>Pengaturan</span></a>
                <a class="sidebar-link js-logout" href="#"><i class="fa-solid fa-right-from-bracket"></i><span>Logout</span></a>
            </nav>
        </aside>

        <div class="app-main">
            <header class="app-navbar">
                <div class="container-fluid py-3 px-4">
                    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
                        <div>
                            <div class="text-uppercase fw-bold small text-primary">Employee Appraisal</div>
                            <h1 class="h4 mb-0 fw-bold">@yield('title', 'Dashboard')</h1>
                        </div>
                        <div class="d-flex align-items-center gap-2 flex-wrap">
                            <div class="input-group d-none d-md-flex" style="width: 280px;">
                                <span class="input-group-text bg-white border-end-0"><i class="fa-solid fa-magnifying-glass text-secondary"></i></span>
                                <input class="form-control border-start-0" type="search" placeholder="Cari cepat...">
                            </div>
                            <button class="btn btn-light position-relative" type="button" aria-label="Notification">
                                <i class="fa-regular fa-bell"></i>
                                <span class="position-absolute top-0 start-100 translate-middle p-1 bg-danger border border-light rounded-circle"></span>
                            </button>
                            <div class="dropdown">
                                <button class="btn btn-white border d-flex align-items-center gap-2" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                    <span class="rounded-circle bg-primary text-white d-inline-flex align-items-center justify-content-center" style="width: 34px; height: 34px;">
                                        {{ strtoupper(substr(auth()->user()->name ?? 'EA', 0, 1)) }}
                                    </span>
                                    <span class="d-none d-sm-inline fw-semibold">{{ auth()->user()->name ?? 'Admin' }}</span>
                                    <i class="fa-solid fa-chevron-down small text-secondary"></i>
                                </button>
                                <ul class="dropdown-menu dropdown-menu-end shadow border-0">
                                    <li><a class="dropdown-item" href="{{ route('profile.edit') }}"><i class="fa-regular fa-user me-2"></i>Profile</a></li>
                                    <li><a class="dropdown-item" href="{{ route('settings.index') }}"><i class="fa-solid fa-gear me-2"></i>Setting</a></li>
                                    <li><hr class="dropdown-divider"></li>
                                    <li><a class="dropdown-item text-danger js-logout" href="#"><i class="fa-solid fa-right-from-bracket me-2"></i>Logout</a></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </header>

            <main class="shell">
                @yield('content')
            </main>
        </div>
    </div>
    @auth
        <form id="logoutForm" method="POST" action="{{ route('logout') }}" class="d-none">
            @csrf
        </form>
    @endauth
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        document.querySelectorAll('.js-coming-soon').forEach((item) => {
            item.addEventListener('click', (event) => {
                event.preventDefault();
                Swal.fire({
                    icon: 'info',
                    title: 'Fitur disiapkan',
                    text: 'UI sudah tersedia tanpa mengubah backend yang sedang berjalan.',
                    confirmButtonColor: '#1d4ed8'
                });
            });
        });

        document.querySelectorAll('.js-logout').forEach((item) => {
            item.addEventListener('click', (event) => {
                event.preventDefault();
                Swal.fire({
                    icon: 'question',
                    title: 'Logout dari aplikasi?',
                    showCancelButton: true,
                    confirmButtonText: 'Logout',
                    cancelButtonText: 'Batal',
                    confirmButtonColor: '#dc2626'
                }).then((result) => {
                    if (result.isConfirmed) {
                        document.getElementById('logoutForm')?.submit();
                    }
                });
            });
        });
    </script>
    @stack('scripts')
</body>
</html>
