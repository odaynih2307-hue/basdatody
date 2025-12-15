<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aplikasi Master Data UTS</title>

    {{-- Bootstrap 5 --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    {{-- Font Awesome --}}
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #f2f4f7;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        /* =============================== */
        /*         SIDEBAR BARU           */
        /* =============================== */
        .sidebar {
            height: 100vh;
            width: 240px;
            background: linear-gradient(180deg, #4f46e5, #3b82f6);
            color: white;
            position: fixed;
            top: 0;
            left: 0;
            padding: 25px 0;
            box-shadow: 5px 0 20px rgba(0,0,0,0.2);
            transition: 0.3s ease;
        }

        .sidebar .brand-title {
            font-size: 20px;
            font-weight: bold;
            color: #fff;
            letter-spacing: 1px;
        }

        .sidebar .username {
            color: #e0e0e0;
            font-size: 13px;
        }

        .sidebar a {
            color: #e0e7ff;
            text-decoration: none;
            display: block;
            padding: 12px 25px;
            font-size: 15px;
            border-radius: 8px;
            margin: 3px 15px;
            transition: all 0.25s ease-in-out;
            font-weight: 500;
        }

        .sidebar a:hover {
            background: rgba(255,255,255,0.2);
            transform: translateX(6px);
            color: #fff;
            box-shadow: 0 4px 8px rgba(255,255,255,0.15);
        }

        .sidebar a.active {
            background: #ffffff;
            color: #3b82f6;
            font-weight: 700;
            transform: translateX(6px);
            box-shadow: 0 4px 15px rgba(255,255,255,0.4);
        }

        .sidebar a i {
            width: 20px;
            font-size: 17px;
            margin-right: 8px;
            opacity: 0.9;
            transition: 0.2s ease-in-out;
        }

        .sidebar a:hover i,
        .sidebar a.active i {
            transform: scale(1.2);
        }

        /* MAIN CONTENT */
        .main-content {
            @if(session('logged_in'))
                margin-left: 260px;
            @endif
            padding: 25px;
            transition: 0.3s ease;
        }

        .page-header {
            border-bottom: 3px solid #3b82f6;
            padding-bottom: 8px;
        }

        .card {
            border: none;
        }
    </style>
</head>

<body>

   
    {{--       SIDEBAR          --}}
    @if(session('logged_in'))
        <div class="sidebar d-flex flex-column">
            <div class="text-center mb-4">
                <h4 class="brand-title">📦 Aplikasi Master</h4>
                <p class="username">Halo, {{ session('username') }}</p>
                <a href="{{ route('logout') }}" class="btn btn-sm btn-danger mt-2">Logout</a>
            </div>

            <a href="{{ route('dashboard.index') }}" class="{{ request()->is('/') ? 'active' : '' }}">
                <i class="fa-solid fa-house"></i> Dashboard
            </a>

            <a href="{{ route('barang.index') }}" class="{{ request()->is('barang') ? 'active' : '' }}">
                <i class="fa-solid fa-box"></i> Barang
            </a>

            <a href="{{ route('role.index') }}" class="{{ request()->is('role') ? 'active' : '' }}">
                <i class="fa-solid fa-user-shield"></i> Role
            </a>

            <a href="{{ route('user.index') }}" class="{{ request()->is('user') ? 'active' : '' }}">
                <i class="fa-solid fa-users"></i> User
            </a>

            <a href="{{ route('satuan.index') }}" class="{{ request()->is('satuan') ? 'active' : '' }}">
                <i class="fa-solid fa-ruler-combined"></i> Satuan
            </a>

            <a href="{{ route('vendor.index') }}" class="{{ request()->is('vendor') ? 'active' : '' }}">
                <i class="fa-solid fa-truck"></i> Vendor
            </a>

            <a href="{{ route('marginpenjualan.index') }}" class="{{ request()->is('margin-penjualan') ? 'active' : '' }}">
                <i class="fa-solid fa-percent"></i> Margin Penjualan
            </a>
            <a href="{{ route('pengadaan.index') }}" class="{{ request()->is('pengadaan') ? 'active' : '' }}">
                <i class="fa-solid fa-cart-plus"></i> Pengadaan
            </a>
            <a href="{{ route('penjualan.index') }}" class="{{ request()->is('penjualan') ? 'active' : '' }}">
                <i class="fa-solid fa-cash-register"></i> Penjualan
            </a>
            <a href="{{ route('penerimaan.index') }}" class="{{ request()->is('penerimaan') ? 'active' : '' }}">
                <i class="fa-solid fa-truck-loading"></i> Penerimaan
            </a>
            
        </div>
    @endif

    {{-- MAIN CONTENT --}}
    <div class="main-content">
        <div class="container-fluid">
            @yield('content')
        </div>
    </div>

    {{-- Bootstrap JS --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
