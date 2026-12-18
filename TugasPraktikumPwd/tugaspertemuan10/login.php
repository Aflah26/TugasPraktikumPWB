<?php
require_once 'auth.php';
hanyaTamu();

function h($t) { return htmlspecialchars($t); }

$error = '';
$info  = isset($_GET['daftar']) ? 'Registrasi berhasil, silakan login.' : '';
$username = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    if (loginUser($username, $password)) {
        header('Location: index.php');
        exit;
    }
    $error = 'Username atau password salah.';
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login - Perpustakaan</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="wadah sempit">
    <h1>🔐 Login</h1>
    <?php if ($info): ?><div class="notif"><?= $info ?></div><?php endif; ?>
    <?php if ($error): ?><div class="notif galat"><?= $error ?></div><?php endif; ?>
    <form method="post" class="form">
        <label>Username</label>
        <input type="text" name="username" required value="<?= h($username) ?>">

        <label>Password</label>
        <input type="password" name="password" required>

        <div class="tombol">
            <button class="btn" type="submit">Masuk</button>
        </div>
    </form>
    <p class="tautan">Belum punya akun? <a href="register.php">Daftar di sini</a></p>
</div>
</body>
</html>
