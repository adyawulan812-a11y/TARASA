<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Tambah Admin</title>
</head>
<body>
    <h2>Form Tambah Admin</h2>

    <form action="{{ route('user.store') }}" method="POST">
        @csrf

        <label>Nama:</label><br>
        <input type="text" name="nama" value="Aldi"><br><br>

        <label>Email:</label><br>
        <input type="email" name="email" value="aldi@gmail.com"><br><br>

        <label>Nomor HP:</label><br>
        <input type="text" name="hp" value="085902325455"><br><br>

        <label>Password:</label><br>
        <input type="password" name="password" value="PgS5word"><br><br>

        <label>Konfirmasi Password:</label><br>
        <input type="password" name="password_confirmation" value="PgS5word"><br><br>

        <button type="submit">Kirim</button>
    </form>
</body>
</html>
