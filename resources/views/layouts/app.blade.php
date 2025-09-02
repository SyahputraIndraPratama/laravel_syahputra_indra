<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Rumah Sakit</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        html,
        body {
            height: 100%;
            margin: 0;
            padding: 0;
            overflow-x: hidden;
        }

        body {
            display: flex;
            min-height: 100vh;
        }

        /* Sidebar style */
        .sidebar {
            width: 220px;
            /* lebih ramping */
            background: #343a40;
            color: #fff;
            flex-shrink: 0;
            padding-top: 20px;
        }

        .sidebar a {
            display: block;
            padding: 12px 20px;
            color: #adb5bd;
            text-decoration: none;
            transition: 0.3s;
            border-radius: 4px;
        }

        .sidebar a:hover {
            background: #495057;
            color: #fff;
        }

        .sidebar a.active {
            background: #0d6efd;
            color: #fff !important;
            font-weight: bold;
        }

        .content {
            flex-grow: 1;
            display: flex;
            flex-direction: column;
            min-width: 0;
        }

        .topbar {
            background: #fff;
            padding: 10px 20px;
            border-bottom: 1px solid #ddd;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .dropdown-menu {
            right: 0;
            left: auto;
        }

        .main-content {
            flex-grow: 1;
            padding: 20px;
            background: #f8f9fa;
            overflow-y: auto;
        }

        .sidebar .brand {
            font-size: 20px;
            font-weight: bold;
            text-align: center;
            margin-bottom: 30px;
            color: #fff;
        }

        /* Responsive: sembunyikan sidebar di tablet & HP */
        @media (max-width: 991.98px) {
            .sidebar {
                display: none;
            }
        }

        /* Sesuaikan lebar offcanvas */
        .offcanvas {
            width: 220px !important;
        }

        /* Aktifkan highlight sama dengan sidebar desktop */
        .offcanvas a.active {
            background: #0d6efd;
            color: #fff !important;
            font-weight: bold;
        }
    </style>
</head>

<body>
    <!-- Sidebar (desktop) -->
    <div class="sidebar d-none d-lg-block">
        <div class="brand">Admin RS</div>
        <a href="{{ route('rumah-sakit.index') }}" class="{{ request()->routeIs('rumah-sakit.*') ? 'active' : '' }}">
            🏥 Data Rumah Sakit
        </a>
        <a href="{{ route('pasien.index') ?? '#' }}" class="{{ request()->routeIs('pasien.*') ? 'active' : '' }}">
            🧑‍🤝‍🧑 Data Pasien
        </a>
    </div>

    <!-- Content Area -->
    <div class="content">
        <!-- Topbar -->
        <div class="topbar">
            <!-- Tombol Hamburger (hanya muncul di HP/Tablet) -->
            <button class="btn btn-outline-dark d-lg-none" type="button" data-bs-toggle="offcanvas"
                data-bs-target="#mobileSidebar" aria-controls="mobileSidebar">
                ☰
            </button>

            <!-- Dropdown Admin di pojok kanan -->
            <div class="dropdown ms-auto">
                <a class="btn btn-light dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown"
                    aria-expanded="false">
                    👤 Admin
                </a>
                <ul class="dropdown-menu dropdown-menu-end">
                    <li>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="dropdown-item">🚪 Logout</button>
                        </form>
                    </li>
                </ul>
            </div>
        </div>

        <!-- Main Content -->
        <div class="main-content">
            @yield('content')
        </div>
    </div>

    <!-- Offcanvas Sidebar (untuk mobile/tablet) -->
    <div class="offcanvas offcanvas-start bg-dark text-white" tabindex="-1" id="mobileSidebar"
        aria-labelledby="mobileSidebarLabel">
        <div class="offcanvas-header">
            <h5 class="offcanvas-title" id="mobileSidebarLabel">Admin RS</h5>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas"
                aria-label="Close"></button>
        </div>
        <div class="offcanvas-body">
            <a href="{{ route('rumah-sakit.index') }}"
                class="d-block mb-2 text-decoration-none {{ request()->routeIs('rumah-sakit.*') ? 'active' : 'text-white' }}">
                🏥 Data Rumah Sakit
            </a>
            <a href="{{ route('pasien.index') ?? '#' }}"
                class="d-block mb-2 text-decoration-none {{ request()->routeIs('pasien.*') ? 'active' : 'text-white' }}">
                🧑‍🤝‍🧑 Data Pasien
            </a>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const mobileSidebar = document.getElementById('mobileSidebar');
            const offcanvas = bootstrap.Offcanvas.getOrCreateInstance(mobileSidebar);

            function handleResize() {
                if (window.innerWidth >= 992) {
                    offcanvas.hide(); // Tutup sidebar mobile kalau sudah masuk mode desktop
                }
            }

            // Cek saat load awal
            handleResize();

            // Cek saat resize
            window.addEventListener('resize', handleResize);
        });
    </script>
</body>

</html>
