<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>MoonTRAVEL</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="d-flex">
        <!-- Sidebar -->
        <div class="bg-dark text-white p-3" style="width: 220px; height: 100vh;">
            <h4>MoonTRAVEL</h4>
            <hr>
            <ul class="nav flex-column">
                <li class="nav-item"><a href="#" class="nav-link text-white">Beranda</a></li>
                <li class="nav-item"><a href="#" class="nav-link text-white">Admin</a></li>
                <li class="nav-item"><a href="#" class="nav-link text-white">Customer</a></li>
                <li class="nav-item"><a href="#" class="nav-link text-white">Paket Wisata</a></li>
                <li class="nav-item"><a href="#" class="nav-link text-white">Transaksi</a></li>
            </ul>
        </div>

        <!-- Konten utama -->
        <div class="flex-grow-1 p-4">
            @yield('content')
        </div>
    </div>
</body>
</html>
