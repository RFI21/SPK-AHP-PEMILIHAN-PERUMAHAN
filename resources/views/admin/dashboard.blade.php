<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - SPK Konsentrasi</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
            background: #f5f5f5;
            min-height: 100vh;
        }

        /* Header */
        .header {
            background: linear-gradient(135deg, #5f9ea0 0%, #4a7c7e 100%);
            color: white;
            padding: 15px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 100;
        }

        .header-left {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .logo-circle {
            width: 50px;
            height: 50px;
            background: #ffd700;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            color: #1a5c52;
            font-size: 20px;
            border: 3px solid #fff;
        }

        .header-title {
            display: flex;
            flex-direction: column;
        }

        .header-title h1 {
            font-size: 16px;
            font-weight: 600;
            margin-bottom: 2px;
        }

        .header-title p {
            font-size: 13px;
            opacity: 0.9;
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 10px;
            background: rgba(255, 255, 255, 0.2);
            padding: 8px 16px;
            border-radius: 25px;
        }

        .user-icon {
            width: 32px;
            height: 32px;
            background: rgba(255, 255, 255, 0.3);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .user-icon svg {
            width: 20px;
            height: 20px;
            fill: white;
        }

        .user-name {
            font-size: 14px;
            font-weight: 500;
        }

        /* Layout */
        .layout {
            display: flex;
            margin-top: 80px;
            min-height: calc(100vh - 80px);
        }

        /* Sidebar */
        .sidebar {
            width: 250px;
            background: white;
            box-shadow: 2px 0 10px rgba(0, 0, 0, 0.05);
            position: fixed;
            left: 0;
            top: 80px;
            bottom: 0;
            overflow-y: auto;
        }

        .sidebar-menu {
            list-style: none;
            padding: 20px 0;
        }

        .sidebar-menu li {
            margin-bottom: 5px;
        }

        .sidebar-menu a {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 15px 25px;
            color: #555;
            text-decoration: none;
            transition: all 0.3s;
            font-size: 15px;
            border-left: 3px solid transparent;
        }

        .sidebar-menu a:hover {
            background: #f8f9fa;
            color: #2c3e50;
            border-left-color: #5f9ea0;
        }

        .sidebar-menu a.active {
            background: #e8f4f5;
            color: #2c3e50;
            border-left-color: #5f9ea0;
            font-weight: 600;
        }

        .sidebar-menu .menu-icon {
            width: 24px;
            height: 24px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
        }

        /* Main Content */
        .main-content {
            margin-left: 250px;
            padding: 30px;
            flex: 1;
            width: calc(100% - 250px);
        }

        /* Welcome Section */
        .welcome-box {
            background: white;
            padding: 20px 30px;
            border-radius: 10px;
            margin-bottom: 30px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.05);
        }

        .welcome-box h2 {
            font-size: 22px;
            color: #2c3e50;
            font-weight: 600;
        }

        /* Dashboard Cards */
        .dashboard-cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 25px;
        }

        .dashboard-card {
            border-radius: 12px;
            padding: 35px 30px;
            color: white;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.15);
            transition: transform 0.3s, box-shadow 0.3s;
            cursor: pointer;
            position: relative;
            overflow: hidden;
        }

        .dashboard-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.2);
        }

        .dashboard-card::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -50%;
            width: 200px;
            height: 200px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
        }

        .card-red {
            background: linear-gradient(135deg, #e74c3c 0%, #c0392b 100%);
        }

        .card-cyan {
            background: linear-gradient(135deg, #00bcd4 0%, #0097a7 100%);
        }

        .card-orange {
            background: linear-gradient(135deg, #ff9800 0%, #f57c00 100%);
        }

        .dashboard-card h3 {
            font-size: 20px;
            margin-bottom: 10px;
            font-weight: 600;
            position: relative;
            z-index: 1;
        }

        .dashboard-card .card-number {
            font-size: 42px;
            font-weight: 700;
            margin-top: 15px;
            position: relative;
            z-index: 1;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .sidebar {
                width: 200px;
            }

            .main-content {
                margin-left: 200px;
                width: calc(100% - 200px);
                padding: 20px;
            }

            .header {
                padding: 12px 20px;
            }

            .header-title h1 {
                font-size: 14px;
            }

            .header-title p {
                font-size: 11px;
            }

            .dashboard-cards {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 576px) {
            .sidebar {
                transform: translateX(-100%);
                transition: transform 0.3s;
            }

            .sidebar.active {
                transform: translateX(0);
            }

            .main-content {
                margin-left: 0;
                width: 100%;
            }

            .user-info {
                padding: 6px 12px;
            }

            .user-name {
                display: none;
            }
        }

        /* Animations */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .welcome-box,
        .dashboard-card {
            animation: fadeInUp 0.6s ease-out;
        }

        .dashboard-card:nth-child(1) {
            animation-delay: 0.1s;
        }

        .dashboard-card:nth-child(2) {
            animation-delay: 0.2s;
        }

        .dashboard-card:nth-child(3) {
            animation-delay: 0.3s;
        }
        .user-info {
    display: flex;
    align-items: center;
    gap: 8px;
    position: relative;
}

.user-icon {
    width: 38px;
    height: 38px;
    background-color: #eef2ff;
    color: #1e40af;
    transition: background-color 0.3s ease, transform 0.2s ease;
}

.user-icon:hover {
    background-color: #3b82f6;
    color: #fff;
    transform: scale(1.1);
}

.user-name {
    font-weight: 500;
    color: #333;
}

.dropdown-menu-custom {
    position: absolute;
    top: 120%;
    right: 0;
    background-color: rgb(230, 230, 230);
    border-radius: 10px;
    padding: 8px 0;
    display: none;
    min-width: 150px;
    z-index: 999;
}

.dropdown-menu-custom .dropdown-item {
    background: none;
    border: none;
    padding: 10px 16px;
    font-size: 0.95rem;
    cursor: pointer;
    transition: background-color 0.2s;
}



    </style>
</head>
<body>
    <!-- Header -->
    <div class="header">
               <div class="header-left">
            <div class="logo-circle">🏠</div>
            <div class="header-title">
                <h1>Sistem Pendukung Keputusan</h1>
                <p>Pemilihan Perumahan</p>
            </div>
        </div>
     <div class="user-info position-relative" id="userDropdown">
    {{-- Ikon User --}}
    <div class="user-icon d-flex align-items-center justify-content-center rounded-circle" style="cursor: pointer;">
        <svg viewBox="0 0 24 24" width="28" height="28" fill="currentColor" xmlns="http://www.w3.org/2000/svg">
            <path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 
                1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 
                1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/>
        </svg>
    </div>

    {{-- Nama User --}}
    <span class="user-name ms-2" style="cursor: pointer;">
        {{ Auth::check() ? Auth::user()->name : 'Tamu' }}
    </span>

    {{-- Dropdown Menu --}}
    <div class="dropdown-menu-custom shadow" id="userMenu">
        <form action="{{ route('logout') }}" method="POST" class="m-0">
            @csrf
            <button type="submit" class="dropdown-item text-danger w-100 text-start">Keluar</button>
        </form>
    </div>
</div>

    </div>

    <!-- Layout -->
    <div class="layout">
        <!-- Sidebar -->
        <aside class="sidebar">
            <ul class="sidebar-menu">
        <li>
            <a href="{{ route('dashboard') }}" 
               class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <span class="menu-icon">🏠</span>
                <span>Dashboard</span>
            </a>
        </li>

        <li>
            <a href="{{ route('alternatif.index') }}" 
               class="{{ request()->routeIs('alternatif.*') ? 'active' : '' }}">
                <span class="menu-icon">📄</span>
                <span>Data Alternatif</span>
            </a>
        </li>

        <li>
            <a href="{{ route('kriteria.index') }}" 
               class="{{ request()->routeIs('kriteria.*') ? 'active' : '' }}">
                <span class="menu-icon">📋</span>
                <span>Data Kriteria</span>
            </a>
        </li>

        <li>
            <a href="{{ route('perbandingan.index') }}" 
               class="{{ request()->routeIs('perbandingan.index') ? 'active' : '' }}">
                <span class="menu-icon">⚖️</span>
                <span>Perbandingan Kriteria</span>
            </a>
        </li>

        <li>
            <a href="{{ route('perbandingan-alternatif.index') }}" 
               class="{{ request()->routeIs('perbandingan-alternatif.*') ? 'active' : '' }}">
                <span class="menu-icon">📊</span>
                <span>Perbandingan Alternatif</span>
            </a>
        </li>

            
            </ul>
        </aside>

        <!-- Main Content -->
        <main class="main-content">
            <!-- Welcome Section -->
            <div class="welcome-box">
                <h2>Selamat Datang</h2>
            </div>

            <!-- Dashboard Cards -->
            <div class="dashboard-cards">
                <!-- Card 1: Data Alternatif -->
                <div class="dashboard-card card-red">
                    <h3>Data Alternatif</h3>
                    <div class="card-number">{{ $jumlahAlternatif }}</div>
                </div>

                <!-- Card 2: Data Kriteria -->
                <div class="dashboard-card card-cyan">
                    <h3>Data Kriteria</h3>
                    <div class="card-number">{{ $jumlahKriteria }}</div>
                </div>

             
            </div>
        </main>
    </div>


    <script>
document.addEventListener('DOMContentLoaded', function() {
    const userDropdown = document.getElementById('userDropdown');
    const userMenu = document.getElementById('userMenu');

    userDropdown.addEventListener('click', function(event) {
        event.stopPropagation();
        userMenu.style.display = userMenu.style.display === 'block' ? 'none' : 'block';
    });

    // Tutup dropdown jika klik di luar
    document.addEventListener('click', function() {
        userMenu.style.display = 'none';
    });
});
</script>

</body>
</html>

