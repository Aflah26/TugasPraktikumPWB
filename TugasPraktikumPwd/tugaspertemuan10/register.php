<?php
require_once 'auth.php';
hanyaTamu();

function h($t) { return htmlspecialchars($t); }

$error = '';
$username = $nama = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama      = trim($_POST['nama'] ?? '');
    $username  = trim($_POST['username'] ?? '');
    $password  = $_POST['password'] ?? '';
    $konfirmasi = $_POST['konfirmasi'] ?? '';

    if ($nama === '' || $username === '' || $password === '') {
        $error = 'Semua kolom wajib diisi.';
    } elseif (!preg_match('/^[A-Za-z0-9_]{3,30}$/', $username)) {
        $error = 'Username 3-30 karakter: huruf, angka, atau underscore.';
    } elseif (strlen($password) < 6) {
        $error = 'Password minimal 6 karakter.';
    } elseif ($password !== $konfirmasi) {
        $error = 'Konfirmasi password tidak sama.';
    } elseif (!registerUser($username, $nama, $password)) {
        $error = 'Username sudah dipakai, pilih yang lain.';
    } else {
        header('Location: login.php?daftar=1');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Register - Perpustakaan</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="wadah sempit">
    <h1>📝 Daftar Akun</h1>
    <?php if ($error): ?><div class="notif galat"><?= $error ?></div><?php endif; ?>
    <form method="post" class="form">
        <label>Nama Lengkap</label>
        <input type="text" name="nama" required maxlength="100" value="<?= h($nama) ?>">

        <label>Username</label>
        <input type="text" name="username" required maxlength="30" value="<?= h($username) ?>">

        <label>Password</label>
        <input type="password" name="password" required minlength="6">

        <label>Konfirmasi Password</label>
        <input type="password" name="konfirmasi" required minlength="6">

        <div class="tombol">
            <button class="btn" type="submit">Daftar</button>
            <a class="btn abu" href="login.php">Batal</a>
        </div>
    </form>
    <p class="tautan">Sudah punya akun? <a href="login.php">Login</a></p>
</div>
</body>
</html>
