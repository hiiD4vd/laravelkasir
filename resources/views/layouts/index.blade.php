<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">

    <style>
        /* Body */
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #CCE4DE, #F4F5F7);
            /* Gradien lembut */
            color: #2F3A4A;
            /* Warna teks utama */
            margin: 0;
            padding: 0;
        }

        /* Sidebar */
        .sidebar {
    background: linear-gradient(180deg, #D7EAE5, #CFE6E2);
    color: #2F3A4A;
    height: 100vh; /* Tinggi penuh */
    width: 250px; /* Lebar sidebar */
    padding: 20px;
    position: fixed; /* Tetap di tempat */
    top: 0;
    left: 0;
    box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.05);
    border-right: 1px solid #B4D4CF;
    z-index: 1000; /* Pastikan di atas konten lain */
}

        .sidebar h2 {
            text-align: center;
            margin-bottom: 30px;
            color: #1F3A3D;
            font-weight: bold;
        }

        .sidebar a {
            color: #2F3A4A;
            /* Warna teks abu-abu gelap */
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 10px;
            margin: 10px 0;
            font-size: 15px;
            padding: 12px 20px;
            border-radius: 12px;
            background: transparent;
            /* Tidak ada warna default */
            transition: all 0.3s ease-in-out;
        }

        /* Hover Effect */
        .sidebar a:hover {
            background: linear-gradient(135deg, #16877B, #1BB39F);
            /* Gradien hijau cerah */
            box-shadow: 0px 2px 10px rgba(0, 0, 0, 0.2);
            color: #FFFFFF;
            /* Teks putih saat hover */
        }

        /* Active/Clicked Effect */
        .sidebar a.active {
            background: linear-gradient(135deg, #1BB39F, #22D5B9);
            /* Gradien hijau cerah untuk active */
            color: #FFFFFF;
            /* Teks putih */
            box-shadow: 0px 4px 15px rgba(0, 0, 0, 0.3);
            font-weight: bold;
        }

        /* Ikon */
        .sidebar a i {
            font-size: 18px;
        }

        /* Content Area */
        .content {
            padding: 20px;
            width: calc(100% - 250px);
            margin-left: 250px;
            background: linear-gradient(135deg, #F4F5F7, #FFFFFF);
            border-radius: 12px;
        }

        /* Navbar */
        .navbar {
            background-color: white;
            border-bottom: 1px solid #E8ECEF;
            padding: 10px 20px;
            display: flex;
            align-items: center;
            
            justify-content: space-between;
            box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.1);
            /* Bayangan */
        }

        .navbar .btn-primary {
            background-color: #84DCCF;
            /* Hijau kebiruan */
            border: none;
            color: #2F3A4A;
            border-radius: 20px;
            padding: 8px 20px;
            font-size: 14px;
            transition: all 0.3s ease-in-out;
        }

        .navbar .btn-primary:hover {
            background-color: #2F3A4A;
            /* Abu-abu gelap */
            color: white;
        }

        .navbar .profile {
            display: flex;
            align-items: center;
        }

        .navbar .profile img {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            margin-right: 10px;
        }

        /* Dropdown */
        .dropdown-menu {
            display: none;
            position: absolute;
            top: 100%;
            right: 0;
            background-color: white;
            box-shadow: 0px 4px 6px rgba(0, 0, 0, 0.1);
            border-radius: 5px;
            z-index: 1000;
            width: 200px;
        }

        .navbar .profile-dropdown:hover .dropdown-menu {
            display: block;
        }

        .dropdown-menu a {
            color: #333;
            padding: 10px;
            display: block;
            text-decoration: none;
        }

        .dropdown-menu a:hover {
            background-color: #F4F5F7;
        }

        /* Responsiveness */
        @media (max-width: 768px) {
            .navbar {
                flex-wrap: wrap;
            }

            .navbar .btn-primary {
                margin-top: 10px;
            }
        }

        .btn-custom {
            background-color: #84DCCF;
            /* Hijau kebiruan */
            color: #2F3A4A;
            /* Abu-abu gelap */
            border: none;
            border-radius: 20px;
            /* Membulatkan tombol */
            padding: 10px 20px;
            /* Padding agar tombol proporsional */
            font-size: 14px;
            /* Ukuran teks tombol */
            font-weight: bold;
            transition: all 0.3s ease-in-out;
            /* Animasi efek hover */
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .btn-custom:hover {
            background-color: #2F3A4A;
            /* Abu-abu gelap */
            color: white;
            /* Teks menjadi putih saat hover */
        }

        .navbar .d-flex {
            gap: 15px;
            /* Jarak antar tombol */
        }

        /* Hover Effect */
        .btn-custom i {
            font-size: 16px;
        }

        /* Foto Profil */
        .profile-dropdown img {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            object-fit: cover;
        }

        /* Dropdown Menu */
        .dropdown-menu {
            box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.1);
            border-radius: 8px;
            padding: 0;
        }

        .dropdown-menu .dropdown-item {
            color: #2F3A4A;
            font-size: 14px;
            padding: 10px 15px;
            transition: background-color 0.3s ease;
        }

        .dropdown-menu .dropdown-item:hover {
            background-color: #F4F5F7;
        }

        /* untuk halaman dashboard */
        .dashboard-title {
            font-size: 3rem;
            /* Ukuran font besar */
            font-weight: 700;
            /* Tebal */
            background: linear-gradient(90deg, #84DCCF, #1BB39F);
            /* Gradien hijau kebiruan */
            -webkit-background-clip: text;
            color: transparent;
            /* Gradien hanya untuk teks */
            margin-bottom: 1.5rem;
            position: relative;
            display: inline-block;
            text-transform: capitalize;
        }

        .dashboard-title span {
            margin-right: 10px;
            font-size: 2.5rem;
            color: #84DCCF;
            /* Warna ikon hijau pastel */
        }

        /* .dashboard-title:after {
            content: "";
            display: block;
            width: 60%;
            height: 4px;
            background: linear-gradient(90deg, #84DCCF, #1BB39F);
            margin: 10px auto 0;
            border-radius: 5px;
            
        } */

        /* halaman tambah produk */
        .card {
            border-radius: 12px;
            box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.1);
        }

        /* Form Input */
        .form-control-custom {
            border: 1px solid #A9DBCE;
            border-radius: 8px;
            padding: 10px 15px;
            transition: all 0.3s ease-in-out;
        }

        .form-control-custom:focus {
            border-color: #1BB39F;
            box-shadow: 0px 0px 5px rgba(27, 179, 159, 0.5);
        }

        /* Button Custom */
        .btn-custom {
            background: linear-gradient(135deg, #16877B, #1BB39F);
            color: white;
            border: none;
            border-radius: 20px;
            padding: 10px 20px;
            font-size: 16px;
            font-weight: bold;
            transition: all 0.3s ease-in-out;
        }

        .btn-custom:hover {
            background: linear-gradient(135deg, #1BB39F, #22D5B9);
            box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.2);
        }

        /* File Input Style */
        input[type="file"] {
            padding: 10px;
            background: #F4F5F7;
            border-radius: 8px;
        }

        /* Card Header */
        .card-header {
            font-size: 1.5rem;
            font-weight: bold;
            text-transform: uppercase;
        }

        /* pagination */

        .pagination {
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 10px; /* Jarak antar tombol */
        margin-top: 20px;
    }

    /* Tombol Pagination */
    .pagination .page-link {
        color: #16877B;
        /* Warna teks */
        background-color: white;
        /* Latar belakang putih */
        border: 1px solid #A9DBCE;
        /* Border hijau pastel */
        border-radius: 8px;
        /* Membulatkan tombol */
        padding: 8px 15px;
        transition: all 0.3s ease-in-out;
        /* Animasi hover */
    }

    /* Hover Effect */
    .pagination .page-link:hover {
        background-color: #A9DBCE;
        /* Latar belakang hijau pastel */
        color: white;
        /* Teks putih */
        box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.2);
        /* Bayangan hover */
    }

    /* Tombol Aktif */
    .pagination .active .page-link {
        background-color: #16877B;
        /* Hijau gelap */
        color: white;
        border: 1px solid #16877B;
        box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.2);
    }

    /* Responsif */
    @media (max-width: 768px) {
        .pagination .page-link {
            padding: 6px 12px;
            font-size: 14px;
        }
    }

    
    </style>
</head>

<body>
    <div class="d-flex">
        <!-- Sidebar -->
        <div class="sidebar">
            <h2>Sudah Pintar</h2>
            <nav>
                <a href="{{ route('dashboard.index') }}"><i class="fas fa-home"></i> Dashboard</a>
                <a href="{{ route('products.index') }}"><i class="fas fa-box"></i> Products</a>
                <a href="{{ route('transaction.index') }}"><i class="fas fa-receipt"></i> Transactions</a>
                <a href="{{ route('categories.index') }}"><i class="fas fa-th"></i> Categories</a>
                <a href="{{ route('discount.index') }}"><i class="fas fa-tags"></i> Discounts</a>
                <a href="{{ route('laporan.keuangan') }}"><i class="fas fa-chart-line"></i> Financial Reports</a>
                <a href="{{ route('karyawan.index') }}"><i class="fas fa-users"></i> Employee Management</a>
                <a href="{{ route('transaction.profit_report') }}"><i class="fas fa-chart-bar"></i> Profit Report</a>
            </nav>
        </div>

        <!-- Main Content -->
        <div class="content">
            <!-- Navbar -->
            <div class="navbar">
                <div class="d-flex align-items-center gap-3">
                    <a href="{{ route('transaction.create') }}" class="btn btn-primary btn-custom">
                        <i class="fas fa-receipt"></i> Create Transaction
                    </a>
                    <a href="{{ route('products.create') }}" class="btn btn-primary btn-custom">
                        <i class="fas fa-box"></i> Tambah Produk
                    </a>
                </div>
                <div class="dropdown profile-dropdown">
                    <div class="d-flex align-items-center" id="dropdownProfile" data-bs-toggle="dropdown"
                        aria-expanded="false" style="cursor: pointer;">
                        @if (auth()->check())
                            <img src="{{ asset('storage/' . auth()->user()->foto_profil) }}" alt="Profile Picture"
                                style="width: 40px; height: 40px; border-radius: 50%; object-fit: cover;">
                        @else
                            <span style="font-size: 14px; color: #2F3A4A;">Guest</span>
                        @endif
                        <span
                            style="font-size: 14px; font-weight: bold; color: #2F3A4A;">{{ Auth::user()->name }}</span>
                        <i class="fas fa-chevron-down ml-2" style="font-size: 12px; color: #2F3A4A;"></i>
                    </div>
                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="dropdownProfile"
                        style="box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.1); border-radius: 8px;">
                        <li><a class="dropdown-item" href="{{ route('profile.edit') }}">Profile</a></li>
                        <li>
                            <a class="dropdown-item" href="#"
                                onclick="event.preventDefault(); document.getElementById('logout-form').submit();">Logout</a>
                            <form id="logout-form" action="{{ route('logout') }}" method="POST"
                                style="display: none;">
                                @csrf
                            </form>
                        </li>
                    </ul>
                </div>


            </div>

            <!-- Page Content -->
            <div class="mt-4">
                @yield('content')
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
