
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Admin Dashboard | KursusKu')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        .admin-shell {
            --admin-deep: #0b2f2c;
            --admin-main: #0f766e;
            --admin-gold: #fbbf24;
            --admin-bg: #f4f8f7;

            display: flex;
            min-height: 100vh;
            background: var(--admin-bg);
            font-family: "Plus Jakarta Sans", sans-serif;
        }

        .admin-sidebar {
            width: 270px;
            min-width: 270px;
            min-height: 100vh;
            background: var(--admin-deep);
            color: white;
            display: flex;
            flex-direction: column;
            padding: 26px 18px;
            transition: transform .3s ease;
            z-index: 1050;
        }

        .admin-brand {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 4px 10px 30px;
            border-bottom: 1px solid rgba(255,255,255,.12);
        }

        .admin-brand-icon {
            width: 43px;
            height: 43px;
            display: grid;
            place-items: center;
            border-radius: 12px;
            background: var(--admin-gold);
            color: var(--admin-deep);
            font-size: 22px;
            font-weight: 800;
        }

        .admin-brand h4 {
            margin: 0;
            font-size: 20px;
            font-weight: 800;
            color: white;
        }

        .admin-brand small {
            color: var(--admin-gold);
            font-size: 9px;
            font-weight: 700;
            letter-spacing: 2px;
        }

        .admin-menu-label {
            margin: 28px 10px 12px;
            color: rgba(255,255,255,.42);
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 1.5px;
        }

        .admin-nav {
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .admin-nav a {
            display: flex;
            align-items: center;
            gap: 13px;
            padding: 12px 14px;
            border-radius: 10px;
            color: rgba(255,255,255,.72);
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
            transition: .2s;
        }

        .admin-nav a:hover,
        .admin-nav a.active {
            color: white;
            background: rgba(255,255,255,.11);
        }

        .admin-nav a.active {
            border-left: 3px solid var(--admin-gold);
            background: rgba(251,191,36,.12);
        }

        .admin-nav .nav-icon {
            width: 20px;
            text-align: center;
            font-size: 17px;
        }

        .admin-sidebar-bottom {
            margin-top: auto;
            padding-top: 20px;
            border-top: 1px solid rgba(255,255,255,.12);
        }

        .admin-main {
            min-width: 0;
            flex: 1;
        }

        .admin-topbar {
            height: 76px;
            padding: 0 34px;
            background: white;
            border-bottom: 1px solid #e7eeeb;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .admin-topbar-title {
            color: var(--admin-deep);
            font-weight: 800;
            font-size: 16px;
        }

        .admin-user {
            display: flex;
            align-items: center;
            gap: 11px;
        }

        .admin-avatar {
            width: 40px;
            height: 40px;
            display: grid;
            place-items: center;
            border-radius: 12px;
            background: #fff5d6;
            color: #80600e;
            font-weight: 800;
        }

        .admin-content {
            padding: 34px;
        }

        .admin-mobile-toggle {
            display: none;
            border: 0;
            background: var(--admin-deep);
            color: white;
            border-radius: 8px;
            padding: 7px 12px;
            font-size: 20px;
        }

        .admin-overlay {
            display: none;
        }

        @media (max-width: 991px) {
            .admin-sidebar {
                position: fixed;
                top: 0;
                bottom: 0;
                left: 0;
                transform: translateX(-100%);
                overflow-y: auto;
            }

            .admin-sidebar.show {
                transform: translateX(0);
            }

            .admin-overlay.show {
                display: block;
                position: fixed;
                inset: 0;
                background: rgba(0,0,0,.45);
                z-index: 1040;
            }

            .admin-mobile-toggle {
                display: inline-block;
            }

            .admin-topbar {
                padding: 0 18px;
            }

            .admin-content {
                padding: 22px 16px;
            }
        }
    </style>

    @stack('admin-styles')
</head>

<body>
<div class="admin-shell">

    <aside class="admin-sidebar" id="adminSidebar">

        <div class="admin-brand">
            <div class="admin-brand-icon">K</div>
            <div>
                <h4>KursusKu</h4>
                <small>ADMINISTRATION</small>
            </div>
        </div>

        <div class="admin-menu-label">MENU UTAMA</div>

        <nav class="admin-nav">
            <a href="{{ route('admin.dashboard') }}"
               class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <span class="nav-icon">▦</span>
                Dashboard
            </a>

            <a href="{{ url('/courses') }}">
                <span class="nav-icon">▤</span>
                Kelola Kursus
            </a>

            <a href="{{ url('/pendaftaran') }}">
                <span class="nav-icon">♧</span>
                Data Pendaftaran
            </a>

            <a href="#">
                <span class="nav-icon">♙</span>
                Data Peserta
            </a>
        </nav>

        <div class="admin-menu-label">PENGATURAN</div>

        <nav class="admin-nav">
            <a href="#">
                <span class="nav-icon">⚙</span>
                Pengguna Admin
            </a>

            <a href="{{ route('profile') }}">
                <span class="nav-icon">◉</span>
                Profil Saya
            </a>
        </nav>

        <div class="admin-sidebar-bottom">
            <a href="{{ url('/') }}" class="admin-nav">
                <span style="color:rgba(255,255,255,.75);font-size:13px;">
                    ← Kembali ke Website
                </span>
            </a>

            <form action="{{ route('logout') }}" method="POST" class="mt-3">
                @csrf
                <button type="submit"
                    class="btn w-100 text-start text-white"
                    style="background:rgba(255,255,255,.10);font-size:13px;">
                    ⇥ &nbsp; Logout
                </button>
            </form>
        </div>

    </aside>

    <div class="admin-overlay" id="adminOverlay"></div>

    <main class="admin-main">

        <header class="admin-topbar">
            <div class="d-flex align-items-center gap-3">
                <button class="admin-mobile-toggle" id="adminToggle"
                    type="button" aria-label="Buka navigasi">
                    ☰
                </button>

                <div class="admin-topbar-title">
                    @yield('page-heading', 'Dashboard Overview')
                </div>
            </div>

            <div class="admin-user">
                <div class="text-end d-none d-sm-block">
                    <div class="fw-bold small">
                        {{ auth()->user()->name }}
                    </div>
                    <small class="text-muted">Administrator</small>
                </div>

                <div class="admin-avatar">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </div>
            </div>
        </header>

        <section class="admin-content">

            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show">
                    {{ session('success') }}
                    <button type="button" class="btn-close"
                        data-bs-dismiss="alert"></button>
                </div>
            @endif

            @yield('content')

        </section>

    </main>
</div>

<script>
    const adminToggle = document.getElementById('adminToggle');
    const adminSidebar = document.getElementById('adminSidebar');
    const adminOverlay = document.getElementById('adminOverlay');

    function toggleAdminSidebar() {
        adminSidebar.classList.toggle('show');
        adminOverlay.classList.toggle('show');
    }

    adminToggle?.addEventListener('click', toggleAdminSidebar);
    adminOverlay?.addEventListener('click', toggleAdminSidebar);
</script>

@stack('admin-scripts')

</body>
</html>
