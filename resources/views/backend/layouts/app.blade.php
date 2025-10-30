<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>MoonTRAVEL - Admin</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    {{-- Bootstrap & Font Awesome --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f4f6f9;
        }
        .sidebar {
            width: 230px;
            height: 100vh;
            background-color: #1f2a44;
            position: fixed;
            left: 0;
            top: 0;
            color: white;
            padding: 20px 15px;
        }
        .sidebar h4 {
            font-weight: 700;
            text-align: center;
        }
        .sidebar .admin-info {
            text-align: center;
            margin-bottom: 20px;
        }
        .sidebar .admin-info img {
            width: 60px;
            height: 60px;
            border-radius: 50%;
        }
        .sidebar .admin-info p {
            margin: 5px 0;
        }
        .sidebar a {
            color: #fff;
            text-decoration: none;
            display: block;
            padding: 10px;
            border-radius: 6px;
            transition: 0.2s;
        }
        .sidebar a:hover {
            background-color: #304166;
        }
        .content {
            margin-left: 250px;
            padding: 25px;
        }
    </style>
</head>
<body>

    {{-- Sidebar --}}
    <div class="sidebar">
        <h4>MoonTRAVEL</h4>
        <div class="admin-info">
            <img src="/assets/img/logo.png.webp" alt="Logo" width="80" height="80" class="mb-2 rounded-circle">
            <p><strong>Administrator</strong></p>
            <small>Super Admin</small>
        </div>
        <a href="#"><i class="fa fa-home me-2"></i> Beranda</a>
        <a href="#"><i class="fa fa-user-tie me-2"></i> Admin</a>
        <a href="#"><i class="fa fa-users me-2"></i> Customer</a>

        <p class="mt-3 text-secondary text-uppercase" style="font-size: 12px;">Features</p>

        <a href="#"><i class="fa fa-map me-2"></i> Paket Wisata</a>
        <a href="#"><i class="fa fa-exchange-alt me-2"></i> Transaksi</a>
        <a href="#"><i class="fa fa-sign-out-alt me-2"></i> Logout</a>
    </div>

    {{-- Konten utama --}}
    <div class="content">
        @yield('content')
    </div>

</body>
</html>
