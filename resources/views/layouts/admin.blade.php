<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Panel Admin — @yield('title', 'Dashboard')</title>

    <!-- Font Awesome -->
    <link rel="stylesheet" href="{{ asset('assets/fontaswesome/css/all.min.css') }}" />
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet" />

    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --bg:        #0f1117;
            --surface:   #1a1d27;
            --surface2:  #232634;
            --border:    #2e3147;
            --accent:    #6c63ff;
            --accent2:   #a78bfa;
            --success:   #22c55e;
            --danger:    #ef4444;
            --warning:   #f59e0b;
            --text:      #e2e8f0;
            --muted:     #94a3b8;
            --radius:    12px;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: var(--bg);
            color: var(--text);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* ── TOPBAR ── */
        .topbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 28px;
            height: 64px;
            background: var(--surface);
            border-bottom: 1px solid var(--border);
            position: sticky;
            top: 0;
            z-index: 100;
        }
        .topbar-brand {
            display: flex;
            align-items: center;
            gap: 10px;
            font-weight: 700;
            font-size: 18px;
            color: var(--accent2);
            text-decoration: none;
        }
        .topbar-brand i { font-size: 20px; }
        .topbar-right { display: flex; align-items: center; gap: 16px; }
        .topbar-user { font-size: 14px; color: var(--muted); }
        .btn-logout {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 7px 16px;
            background: var(--surface2);
            border: 1px solid var(--border);
            color: var(--muted);
            border-radius: 8px;
            font-size: 13px;
            cursor: pointer;
            transition: all .2s;
            text-decoration: none;
        }
        .btn-logout:hover { border-color: var(--danger); color: var(--danger); }

        /* ── LAYOUT ── */
        .admin-wrapper { display: flex; flex: 1; }

        /* ── SIDEBAR ── */
        .sidebar {
            width: 240px;
            min-height: calc(100vh - 64px);
            background: var(--surface);
            border-right: 1px solid var(--border);
            padding: 24px 0;
            display: flex;
            flex-direction: column;
            gap: 4px;
            position: sticky;
            top: 64px;
            height: calc(100vh - 64px);
            overflow-y: auto;
        }
        .sidebar-label {
            font-size: 10px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1.2px;
            color: var(--muted);
            padding: 12px 20px 4px;
        }
        .sidebar a {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px 20px;
            color: var(--muted);
            text-decoration: none;
            font-size: 14px;
            border-radius: 0;
            transition: all .15s;
            border-left: 3px solid transparent;
        }
        .sidebar a:hover { color: var(--text); background: var(--surface2); }
        .sidebar a.active { color: var(--accent2); border-left-color: var(--accent); background: var(--surface2); }
        .sidebar a i { width: 18px; text-align: center; }

        /* ── MAIN ── */
        .main-content {
            flex: 1;
            padding: 32px;
            max-width: 1100px;
        }

        /* ── PAGE HEADER ── */
        .page-header { margin-bottom: 28px; }
        .page-header h1 { font-size: 26px; font-weight: 700; color: var(--text); }
        .page-header p { color: var(--muted); margin-top: 4px; font-size: 14px; }

        /* ── CARD ── */
        .card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            padding: 28px;
            margin-bottom: 24px;
        }
        .card-title {
            font-size: 16px;
            font-weight: 600;
            color: var(--text);
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .card-title i { color: var(--accent2); }

        /* ── FORM ── */
        .form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
        .form-grid.cols-1 { grid-template-columns: 1fr; }
        .form-group { display: flex; flex-direction: column; gap: 6px; }
        .form-group.full { grid-column: 1 / -1; }
        label { font-size: 13px; font-weight: 500; color: var(--muted); }
        input[type="text"], input[type="email"], input[type="tel"],
        input[type="date"], input[type="number"], input[type="url"],
        input[type="file"], select, textarea {
            background: var(--surface2);
            border: 1px solid var(--border);
            color: var(--text);
            border-radius: 8px;
            padding: 10px 14px;
            font-size: 14px;
            font-family: inherit;
            transition: border-color .2s;
            width: 100%;
        }
        input:focus, select:focus, textarea:focus {
            outline: none;
            border-color: var(--accent);
        }
        textarea { resize: vertical; min-height: 100px; }
        .form-hint { font-size: 11px; color: var(--muted); }

        /* Toggle switch */
        .toggle-wrap { display: flex; align-items: center; gap: 10px; }
        .toggle { position: relative; width: 44px; height: 24px; }
        .toggle input { opacity: 0; width: 0; height: 0; }
        .toggle-slider {
            position: absolute; inset: 0;
            background: var(--border); border-radius: 999px; cursor: pointer;
            transition: .3s;
        }
        .toggle-slider::before {
            content: '';
            position: absolute;
            left: 4px; bottom: 4px;
            width: 16px; height: 16px;
            background: white; border-radius: 50%;
            transition: .3s;
        }
        .toggle input:checked + .toggle-slider { background: var(--accent); }
        .toggle input:checked + .toggle-slider::before { transform: translateX(20px); }
        .toggle-label { font-size: 14px; color: var(--text); }

        /* ── BUTTONS ── */
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 10px 20px;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 500;
            cursor: pointer;
            border: none;
            text-decoration: none;
            transition: all .2s;
        }
        .btn-primary { background: var(--accent); color: white; }
        .btn-primary:hover { background: #5a52d5; }
        .btn-secondary { background: var(--surface2); color: var(--text); border: 1px solid var(--border); }
        .btn-secondary:hover { border-color: var(--accent2); color: var(--accent2); }
        .btn-danger { background: transparent; color: var(--danger); border: 1px solid var(--danger); }
        .btn-danger:hover { background: var(--danger); color: white; }
        .btn-success { background: var(--success); color: white; }
        .btn-sm { padding: 6px 12px; font-size: 13px; }

        .btn-actions { display: flex; align-items: center; gap: 12px; flex-wrap: wrap; margin-top: 8px; }

        /* ── ALERTS ── */
        .alert {
            padding: 14px 18px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 14px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .alert-success { background: rgba(34,197,94,.12); border: 1px solid rgba(34,197,94,.3); color: #86efac; }
        .alert-danger  { background: rgba(239,68,68,.12);  border: 1px solid rgba(239,68,68,.3);  color: #fca5a5; }

        /* ── TABLE ── */
        .table-wrap { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; font-size: 14px; }
        th { text-align: left; padding: 10px 14px; font-size: 12px; font-weight: 600;
             text-transform: uppercase; letter-spacing: .8px; color: var(--muted);
             border-bottom: 1px solid var(--border); }
        td { padding: 14px; border-bottom: 1px solid var(--border); vertical-align: middle; }
        tr:last-child td { border-bottom: none; }
        tr:hover td { background: var(--surface2); }

        /* ── BADGE ── */
        .badge {
            display: inline-flex; align-items: center; gap: 4px;
            padding: 3px 10px; border-radius: 999px;
            font-size: 12px; font-weight: 500;
        }
        .badge-green { background: rgba(34,197,94,.15); color: #86efac; }
        .badge-red   { background: rgba(239,68,68,.15);  color: #fca5a5; }

        /* ── STAT CARDS ── */
        .stat-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 16px; margin-bottom: 28px; }
        .stat-card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            padding: 22px;
        }
        .stat-label { font-size: 12px; color: var(--muted); text-transform: uppercase; letter-spacing: .8px; }
        .stat-value { font-size: 32px; font-weight: 700; color: var(--text); margin-top: 6px; }
        .stat-icon { font-size: 22px; color: var(--accent2); margin-bottom: 8px; }

        /* ── QUICK ACTIONS ── */
        .quick-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 16px; }
        .quick-card {
            background: var(--surface2);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            padding: 24px 20px;
            text-align: center;
            text-decoration: none;
            color: var(--text);
            transition: all .2s;
            display: flex; flex-direction: column; align-items: center; gap: 12px;
        }
        .quick-card:hover { border-color: var(--accent); transform: translateY(-2px); }
        .quick-card i { font-size: 28px; color: var(--accent2); }
        .quick-card span { font-size: 15px; font-weight: 600; }
        .quick-card small { font-size: 12px; color: var(--muted); }

        /* ── PREVIEW THUMB ── */
        .thumb { width: 48px; height: 48px; border-radius: 8px; object-fit: cover; }

        /* ── RESPONSIVE ── */
        @media (max-width: 768px) {
            .sidebar { display: none; }
            .main-content { padding: 20px 16px; }
            .form-grid { grid-template-columns: 1fr; }
            .form-group.full { grid-column: 1; }
        }
    </style>
</head>
<body>

<!-- TOPBAR -->
<header class="topbar">
    <a href="{{ route('admin.dashboard') }}" class="topbar-brand">
        <i class="fa-solid fa-layer-group"></i>
        Admin Panel
    </a>
    <div class="topbar-right">
        <span class="topbar-user">
            <i class="fa-regular fa-circle-user"></i>
            {{ auth()->user()->name }}
        </span>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="btn-logout">
                <i class="fa-solid fa-right-from-bracket"></i> Cerrar sesión
            </button>
        </form>
    </div>
</header>

<div class="admin-wrapper">
    <!-- SIDEBAR -->
    <nav class="sidebar">
        <span class="sidebar-label">Principal</span>
        <a href="{{ route('admin.dashboard') }}"
           class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            <i class="fa-solid fa-gauge-high"></i> Dashboard
        </a>

        <span class="sidebar-label">Sobre Mi</span>
        <a href="{{ route('admin.profile.edit') }}"
           class="{{ request()->routeIs('admin.profile.*') ? 'active' : '' }}">
            <i class="fa-regular fa-id-card"></i> Editar Perfil
        </a>
        <a href="{{ route('admin.services.index') }}"
           class="{{ request()->routeIs('admin.services.*') ? 'active' : '' }}">
            <i class="fa-solid fa-list-check"></i> Servicios
        </a>

        <span class="sidebar-label">Sitio</span>
        <a href="{{ route('home') }}" target="_blank">
            <i class="fa-solid fa-arrow-up-right-from-square"></i> Ver sitio
        </a>
    </nav>

    <!-- CONTENT -->
    <main class="main-content">

        @if(session('success'))
            <div class="alert alert-success">
                <i class="fa-solid fa-circle-check"></i>
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger">
                <i class="fa-solid fa-triangle-exclamation"></i>
                {{ session('error') }}
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger">
                <i class="fa-solid fa-triangle-exclamation"></i>
                <ul style="list-style:none; margin:0; padding:0;">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>
</div>

</body>
</html>
