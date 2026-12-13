<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Admin') | Kang Idin Smart WiFi</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <style>
        :root {
            color-scheme: light;
            font-family: var(--bs-body-font-family, system-ui, sans-serif);
            color: #212529;
            background: #f3f7f8;
        }

        * {
            box-sizing: border-box;
        }

        body {
            min-width: 320px;
            min-height: 100vh;
            margin: 0;
            background: #f3f7f8;
        }

        body.sidebar-menu-open {
            overflow: hidden;
        }

        a {
            color: #3455a3;
        }

        .app-shell {
            display: grid;
            min-height: 100vh;
            grid-template-columns: 252px minmax(0, 1fr);
            transition: grid-template-columns 180ms ease;
        }

        .sidebar {
            display: flex;
            flex-direction: column;
            gap: 30px;
            min-width: 0;
            padding: 28px 18px;
            background: #3455a3;
            color: #edf2ff;
            transition: opacity 180ms ease, padding 180ms ease;
        }

        .app-shell.sidebar-collapsed {
            grid-template-columns: 0 minmax(0, 1fr);
        }

        .app-shell.sidebar-collapsed .sidebar {
            overflow: hidden;
            padding-inline: 0;
            opacity: 0;
            pointer-events: none;
            visibility: hidden;
        }

        .sidebar-backdrop {
            display: none;
        }

        .brand {
            padding: 0 12px;
            color: #fff;
            font-size: 15px;
            font-weight: 700;
            letter-spacing: 0.04em;
            text-decoration: none;
        }

        .brand span {
            display: block;
            margin-top: 5px;
            color: #c9d6f5;
            font-size: 10px;
            font-weight: 600;
            letter-spacing: 0.15em;
        }

        .nav-label {
            margin: 0 12px 10px;
            color: #c9d6f5;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 0.13em;
            text-transform: uppercase;
        }

        .sidebar-nav {
            display: grid;
            gap: 5px;
        }

        .sidebar-nav a {
            padding: 11px 12px;
            border-radius: 9px;
            color: #e8edfb;
            font-size: 14px;
            text-decoration: none;
        }

        .sidebar-nav a:hover,
        .sidebar-nav a.active {
            background: rgb(255 255 255 / 16%);
            color: #fff;
        }

        .sidebar-note {
            margin-top: auto;
            padding: 14px;
            border: 1px solid rgb(255 255 255 / 27%);
            border-radius: 12px;
            color: #d8e1fa;
            font-size: 12px;
            line-height: 1.55;
        }

        .main-panel {
            min-width: 0;
        }

        .topbar {
            display: flex;
            min-height: 76px;
            align-items: center;
            justify-content: space-between;
            gap: 18px;
            padding: 12px 32px;
            border-bottom: 1px solid #dce9e5;
            background: #fff;
            color: #526a69;
            font-size: 13px;
        }

        .topbar-tools {
            display: flex;
            min-width: 0;
            align-items: center;
            gap: 16px;
        }

        .topbar-user {
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .topbar form {
            margin: 0;
        }

        .topbar button,
        .button {
            display: inline-flex;
            min-height: 40px;
            align-items: center;
            justify-content: center;
            padding: 0 15px;
            border: 0;
            border-radius: 6px;
            background: #3f5eaf;
            color: #fff;
            cursor: pointer;
            font: inherit;
            font-size: 13px;
            font-weight: 700;
            text-decoration: none;
        }

        .topbar .menu-toggle {
            width: 42px;
            min-width: 42px;
            min-height: 42px;
            padding: 0;
            border: 1px solid #d8e1f4;
            border-radius: 9px;
            background: #fff;
            color: #3455a3;
        }

        .topbar .menu-toggle:hover {
            background: #edf2ff;
            color: #304f9d;
        }

        .hamburger-icon {
            display: grid;
            width: 18px;
            gap: 4px;
        }

        .hamburger-icon span {
            display: block;
            height: 2px;
            border-radius: 2px;
            background: currentColor;
        }

        .button.secondary {
            border: 1px solid #6c757d;
            background: #fff;
            color: #6c757d;
        }

        .button:hover,
        .topbar button:hover {
            background: #304f9d;
            color: #fff;
        }

        .button.secondary:hover {
            background: #6c757d;
            color: #fff;
        }

        .main-content,
        .login-main {
            width: min(1120px, calc(100% - 56px));
            margin: 0 auto;
            padding-block: 36px 56px;
        }

        .login-main {
            width: 100%;
            margin: 0;
            padding: 0;
        }

        h1 {
            margin: 0;
            color: #212529;
            font-size: clamp(27px, 3vw, 36px);
            letter-spacing: -0.035em;
        }

        h2 {
            margin: 0;
            font-size: 17px;
        }

        .muted {
            color: #6c757d;
            line-height: 1.6;
        }

        .page-heading {
            display: flex;
            align-items: end;
            justify-content: space-between;
            gap: 18px;
            margin-bottom: 24px;
        }

        .page-heading .muted {
            margin: 0 0 7px;
        }

        .card {
            padding: 1rem;
            border: 1px solid #dee2e6;
            border-radius: 6px;
            background: #fff;
            box-shadow: none;
        }

        .status-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 15px;
            margin-top: 26px;
        }

        .status-value,
        .badge {
            display: inline-flex;
            margin-top: 15px;
            padding: 6px 9px;
            border-radius: 6px;
            background: #fff3cd;
            color: #664d03;
            font-size: 11px;
            font-weight: 700;
        }

        .badge.active {
            background: #d1e7dd;
            color: #0f5132;
        }

        .tile {
            border-left: 8px solid #6c757d;
        }

        .tile.warning {
            border-left-color: #ffc107;
        }

        .tile.info {
            border-left-color: #0dcaf0;
        }

        .tile.success {
            border-left-color: #198754;
        }

        .next-steps {
            margin-top: 20px;
        }

        .next-steps ul {
            display: grid;
            gap: 10px;
            margin: 16px 0 0;
            padding-left: 20px;
            color: #526a69;
            line-height: 1.6;
        }

        .notice {
            margin-bottom: 18px;
            padding: 12px 16px;
            border: 1px solid #b6d4fe;
            border-radius: 6px;
            background: #cfe2ff;
            color: #084298;
            font-size: 13px;
        }

        .notice.error {
            border-color: #f1aeb5;
            background: #f8d7da;
            color: #58151c;
        }

        .table-wrap {
            overflow-x: auto;
            border: 1px solid #dee2e6;
            border-radius: 6px;
            background: #fff;
        }

        .data-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 13px;
            text-align: left;
        }

        .data-table th,
        .data-table td {
            padding: 14px 16px;
            border-bottom: 1px solid #dee2e6;
            vertical-align: middle;
        }

        .data-table th {
            background: #f8f9fa;
            color: #495057;
            font-size: 11px;
            letter-spacing: 0.04em;
            text-transform: uppercase;
        }

        .data-table tr:last-child td {
            border-bottom: 0;
        }

        .row-actions {
            display: flex;
            align-items: center;
            gap: 12px;
            white-space: nowrap;
        }

        .row-actions form {
            margin: 0;
        }

        .row-actions button {
            padding: 0;
            border: 0;
            background: none;
            color: #a32929;
            cursor: pointer;
            font: inherit;
        }

        .row-actions .edit-trigger {
            color: #3455a3;
        }

        .form-card {
            max-width: 760px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 18px;
        }

        .field {
            display: grid;
            gap: 7px;
        }

        .field.full {
            grid-column: 1 / -1;
        }

        .field label,
        .field-label {
            color: #40558e;
            font-size: 13px;
            font-weight: 700;
        }

        .field input,
        .field select,
        .field textarea {
            width: 100%;
            min-height: 42px;
            padding: 9px 11px;
            border: 1px solid #ced4da;
            border-radius: 6px;
            background: #fff;
            color: #212529;
            font: inherit;
            font-size: 14px;
        }

        .field textarea {
            min-height: 92px;
            resize: vertical;
        }

        .field input:focus,
        .field select:focus,
        .field textarea:focus {
            border-color: #86b7fe;
            outline: 0;
            box-shadow: 0 0 0 4px rgb(13 110 253 / 20%);
        }

        .field-error {
            margin: 0;
            color: #a32929;
            font-size: 12px;
        }

        .checkbox-field {
            display: flex;
            align-items: center;
            gap: 9px;
            color: #586b9b;
            font-size: 13px;
        }

        .checkbox-field input[type="checkbox"] {
            width: 18px;
            height: 18px;
            min-height: 18px;
            flex: 0 0 18px;
            margin: 0;
            padding: 0;
            accent-color: #3f5eaf;
            cursor: pointer;
        }

        .form-actions {
            display: flex;
            gap: 10px;
            margin-top: 22px;
        }

        .login-header {
            display: flex;
            min-height: 76px;
            align-items: center;
            padding-inline: max(24px, calc((100% - 1120px) / 2));
            border-bottom: 1px solid #d4e1f7;
            background: linear-gradient(90deg, #dce9ff, #f5f8ff);
        }

        .login-brand {
            color: #3455a3;
            font-size: 15px;
            font-weight: 700;
            letter-spacing: 0.04em;
            text-decoration: none;
        }

        .login-wrap {
            display: grid;
            min-height: calc(100vh - 76px);
            place-items: center;
            padding: clamp(24px, 5vw, 56px);
            background:
                radial-gradient(ellipse at 50% 0%, rgb(255 255 255 / 95%), transparent 48%),
                linear-gradient(135deg, #d6e5ff, #edf4ff 56%, #dce9ff);
        }

        .login-card {
            width: min(440px, 100%);
            padding: 0;
            border: 0;
            border-radius: 14px;
            background: transparent;
        }

        .login-card h1 {
            font-size: 30px;
        }

        .login-layout {
            display: grid;
            width: min(100%, 1120px);
            min-height: 600px;
            grid-template-columns: minmax(0, 1.15fr) minmax(360px, 0.85fr);
            gap: 10px;
            padding: 10px;
            overflow: hidden;
            border: 1px solid rgb(255 255 255 / 85%);
            border-radius: 22px;
            background: rgb(255 255 255 / 86%);
            box-shadow: 0 24px 70px rgb(52 85 163 / 17%);
        }

        .login-visual {
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: clamp(26px, 5vw, 54px);
            border-radius: 15px;
            background: linear-gradient(145deg, #e8efff, #f7f9ff);
            color: #304b98;
        }

        .visual-brand {
            display: flex;
            align-items: center;
            gap: 12px;
            color: #344f9e;
            font-size: 14px;
            font-weight: 700;
            letter-spacing: 0.06em;
        }

        .visual-mark {
            display: grid;
            width: 42px;
            height: 42px;
            place-items: center;
            border: 1px solid #bdcbef;
            border-radius: 6px;
            background: #fff;
            font-size: 20px;
        }

        .visual-label {
            color: #4a64aa;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 0.14em;
        }

        .visual-panel {
            margin-block: 34px;
            padding: 22px;
            border: 1px solid #d5def5;
            border-radius: 12px;
            background: rgb(255 255 255 / 70%);
        }

        .visual-step {
            display: grid;
            grid-template-columns: 38px 1fr;
            gap: 12px;
            align-items: center;
            padding-block: 12px;
            border-bottom: 1px solid #e0e6f7;
            color: #40588f;
            font-size: 13px;
        }

        .visual-step:last-child {
            border-bottom: 0;
        }

        .visual-step-number {
            display: grid;
            width: 34px;
            height: 34px;
            place-items: center;
            border-radius: 6px;
            background: #e7edff;
            color: #3455a3;
            font-size: 12px;
            font-weight: 700;
        }

        .visual-copy h2 {
            margin-bottom: 9px;
            font-size: clamp(22px, 3vw, 30px);
            font-weight: 600;
            line-height: 1.25;
        }

        .visual-copy p {
            max-width: 440px;
            margin: 0;
            color: #586b9b;
            font-size: 14px;
            line-height: 1.65;
        }

        .wifi-illustration {
            display: block;
            width: min(100%, 440px);
            height: auto;
            margin: 8px auto 24px;
        }

        .wifi-wave {
            fill: none;
            stroke: #4265c3;
            stroke-linecap: round;
            stroke-width: 7;
            animation: signal-pulse 2.4s ease-in-out infinite;
        }

        .wifi-wave.wave-middle {
            animation-delay: 0.35s;
        }

        .wifi-wave.wave-inner {
            animation-delay: 0.7s;
        }

        .wifi-device {
            animation: device-float 4s ease-in-out infinite;
            transform-box: fill-box;
            transform-origin: center;
        }

        .wifi-orbit {
            animation: orbit-pulse 3s ease-in-out infinite;
            transform-box: fill-box;
            transform-origin: center;
        }

        @keyframes signal-pulse {
            0%, 100% { opacity: 0.35; }
            50% { opacity: 1; }
        }

        @keyframes device-float {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-7px); }
        }

        @keyframes orbit-pulse {
            0%, 100% { opacity: 0.55; transform: scale(0.94); }
            50% { opacity: 1; transform: scale(1.04); }
        }

        .login-form-panel {
            display: grid;
            align-content: center;
            border-radius: 15px;
            background: #f7f9ff;
            padding: clamp(26px, 4vw, 54px);
        }

        .remember {
            display: flex;
            align-items: center;
            gap: 9px;
            margin-block: 18px;
            color: #526a69;
            font-size: 13px;
        }

        .remember input {
            accent-color: #3f5eaf;
        }

        .login-card .button {
            width: 100%;
            min-height: 46px;
        }

        @media (max-width: 850px) {
            .app-shell {
                display: block;
            }

            .sidebar {
                position: fixed;
                z-index: 1040;
                inset: 0 auto 0 0;
                width: min(280px, 85vw);
                gap: 30px;
                overflow-y: auto;
                padding: 28px 18px;
                box-shadow: 12px 0 35px rgb(23 39 82 / 18%);
                transform: translateX(-105%);
                transition: transform 200ms ease;
            }

            .app-shell.sidebar-open .sidebar {
                transform: translateX(0);
            }

            .app-shell.sidebar-open .sidebar-backdrop {
                position: fixed;
                z-index: 1030;
                inset: 0;
                display: block;
                width: 100%;
                height: 100%;
                padding: 0;
                border: 0;
                background: rgb(17 25 40 / 48%);
            }

            .sidebar-nav {
                display: grid;
                overflow: visible;
            }

            .sidebar-nav a {
                white-space: normal;
            }

            .nav-label,
            .sidebar-note {
                display: block;
            }

            .topbar {
                min-height: 60px;
                padding-inline: 16px;
            }

            .topbar-tools {
                gap: 10px;
            }

            .main-content,
            .login-main {
                width: min(100% - 32px, 720px);
                padding-block: 28px 40px;
            }

            .login-main {
                width: 100%;
                padding: 0;
            }

            .login-layout {
                grid-template-columns: 1fr;
                min-height: auto;
            }

            .login-visual {
                min-height: 520px;
            }
        }

        @media (max-width: 620px) {
            .status-grid,
            .form-grid {
                grid-template-columns: 1fr;
            }

            .field.full {
                grid-column: auto;
            }

            .page-heading {
                align-items: start;
                flex-direction: column;
            }

            .login-visual {
                min-height: 440px;
                padding: 24px;
            }

            .login-form-panel {
                padding: 24px 18px;
            }

            .topbar-user {
                max-width: 110px;
            }

            .topbar-tools {
                gap: 8px;
            }

            .topbar button:not(.menu-toggle) {
                padding-inline: 11px;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            *,
            *::before,
            *::after {
                animation-duration: 0.01ms !important;
                animation-iteration-count: 1 !important;
                scroll-behavior: auto !important;
            }

            .app-shell,
            .sidebar {
                transition: none !important;
            }
        }
    </style>
</head>
<body>
    @if (auth()->check() && auth()->user()->is_admin)
        <div class="app-shell">
            <button class="sidebar-backdrop" type="button" aria-label="Tutup menu navigasi" tabindex="-1"></button>
            <aside class="sidebar" id="adminSidebar">
                <a class="brand" href="{{ route('admin.dashboard') }}">KANG IDIN <span>SMART WIFI · ADMIN</span></a>
                <nav aria-label="Menu admin">
                    <p class="nav-label">Utama</p>
                    <div class="sidebar-nav">
                        <a class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">Dashboard</a>
                    </div>
                    <p class="nav-label">Master Data</p>
                    <div class="sidebar-nav">
                        <a class="{{ request()->routeIs('admin.branches.*') ? 'active' : '' }}" href="{{ route('admin.branches.index') }}">Cabang</a>
                        <a class="{{ request()->routeIs('admin.unifi-sites.*') ? 'active' : '' }}" href="{{ route('admin.unifi-sites.index') }}">Site UniFi</a>
                        <a class="{{ request()->routeIs('admin.age-groups.*') ? 'active' : '' }}" href="{{ route('admin.age-groups.index') }}">Kelompok Usia</a>
                        <a class="{{ request()->routeIs('admin.advertisements.*') ? 'active' : '' }}" href="{{ route('admin.advertisements.index') }}">Video Promosi</a>
                    </div>
                </nav>
                <div class="sidebar-note">Integrasi controller UniFi belum aktif. Jangan gunakan portal ini untuk akses produksi.</div>
            </aside>

            <div class="main-panel">
                <header class="topbar">
                    <button class="menu-toggle" id="sidebarToggle" type="button" aria-controls="adminSidebar" aria-expanded="true" aria-label="Tutup menu navigasi">
                        <span class="hamburger-icon" aria-hidden="true"><span></span><span></span><span></span></span>
                    </button>
                    <div class="topbar-tools">
                        <span class="topbar-user">{{ auth()->user()->name }}</span>
                        <form method="POST" action="{{ route('admin.logout') }}">
                            @csrf
                            <button type="submit">Keluar</button>
                        </form>
                    </div>
                </header>
                <main class="main-content">
                    @yield('content')
                </main>
            </div>
        </div>
    @else
        <header class="login-header">
            <a class="login-brand" href="{{ route('login') }}">KANG IDIN · SMART WIFI ADMIN</a>
        </header>
        <main class="login-main">
            @yield('content')
        </main>
    @endif
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        (() => {
            const appShell = document.querySelector('.app-shell');
            const sidebarToggle = document.getElementById('sidebarToggle');

            if (!appShell || !sidebarToggle) return;

            const sidebar = document.getElementById('adminSidebar');
            const backdrop = appShell.querySelector('.sidebar-backdrop');
            const mobileQuery = window.matchMedia('(max-width: 850px)');

            const updateExpandedState = () => {
                const expanded = mobileQuery.matches
                    ? appShell.classList.contains('sidebar-open')
                    : !appShell.classList.contains('sidebar-collapsed');

                sidebarToggle.setAttribute('aria-expanded', expanded ? 'true' : 'false');
                sidebarToggle.setAttribute('aria-label', expanded ? 'Tutup menu navigasi' : 'Buka menu navigasi');
            };

            const closeMobileSidebar = () => {
                appShell.classList.remove('sidebar-open');
                document.body.classList.remove('sidebar-menu-open');
                updateExpandedState();
                sidebarToggle.focus();
            };

            sidebarToggle.addEventListener('click', () => {
                if (mobileQuery.matches) {
                    appShell.classList.toggle('sidebar-open');
                    document.body.classList.toggle('sidebar-menu-open', appShell.classList.contains('sidebar-open'));
                } else {
                    appShell.classList.toggle('sidebar-collapsed');
                }

                updateExpandedState();
            });

            backdrop.addEventListener('click', closeMobileSidebar);
            sidebar.querySelectorAll('a').forEach((link) => {
                link.addEventListener('click', () => {
                    if (mobileQuery.matches) closeMobileSidebar();
                });
            });

            document.addEventListener('keydown', (event) => {
                if (event.key === 'Escape' && mobileQuery.matches && appShell.classList.contains('sidebar-open')) {
                    closeMobileSidebar();
                }
            });

            mobileQuery.addEventListener('change', () => {
                appShell.classList.remove('sidebar-open', 'sidebar-collapsed');
                document.body.classList.remove('sidebar-menu-open');
                updateExpandedState();
            });

            updateExpandedState();
        })();
    </script>
    @stack('scripts')
</body>
</html>
