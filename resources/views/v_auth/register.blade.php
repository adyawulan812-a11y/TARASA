<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Sweetella 🍰</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #ffe6f2;
            font-family: "Poppins", sans-serif;
        }
        .card {
            background-color: white;
            border-radius: 20px;
            box-shadow: 0 0 15px rgba(255, 182, 193, 0.4);
        }
        .btn-pink {
            background-color: #ffb6c1;
            color: white;
            font-weight: 600;
            border-radius: 10px;
        }
        .btn-pink:hover {
            background-color: #ff9eb2;
        }
        h2 {
            color: #ff69b4;
            font-weight: bold;
        }
        label {
            color: #ff69b4;
            font-weight: 500;
        }
        a {
            color: #ff69b4;
            text-decoration: none;
        }
        a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
<div class="container d-flex justify-content-center align-items-center vh-100">
    <div class="card p-4" style="width: 400px;">
        <h2 class="text-center mb-3">Daftar Sweetella 🍪</h2>
        <form action="{{ route('register.post') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label>Nama</label>
                <input type="text" name="name" class="form-control" placeholder="Masukkan nama kamu" required>
            </div>
            <div class="mb-3">
                <label>Email</label>
                <input type="email" name="email" class="form-control" placeholder="Masukkan email kamu" required>
            </div>
            <div class="mb-3">
                <label>Password</label>
                <input type="password" name="password" class="form-control" placeholder="Buat password" required>
            </div>
            <div class="mb-3">
                <label>Konfirmasi Password</label>
                <input type="password" name="password_confirmation" class="form-control" placeholder="Ulangi password" required>
            </div>
            <button type="submit" class="btn btn-pink w-100">💖 Daftar Sekarang</button>
            <p class="text-center mt-3">Sudah punya akun? <a href="{{ route('login') }}">Login</a></p>
        </form>
    </div>
</div>
</body>
</html>
