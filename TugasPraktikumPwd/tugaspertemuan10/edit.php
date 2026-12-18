<?php
require 'koneksi.php';

$id   = (int)($_REQUEST['id'] ?? 0);
$data = ambilBuku();

// Cari buku berdasarkan id
$posisi = null;
foreach ($data as $i => $b) {
    if ($b['id'] === $id) {
        $posisi = $i;
    }
}
if ($posisi === null) {
    header('Location: index.php');
    exit;
}

// UPDATE: proses saat form dikirim (edisi dan stok)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $edisi = trim($_POST['edisi'] ?? '');
    if ($edisi !== '') {
        $data[$posisi]['edisi'] = $edisi;
        $data[$posisi]['stok']  = max(0, (int)($_POST['stok'] ?? 0));
        simpanBuku($data);
        header('Location: index.php?pesan=ubah');
        exit;
    }
}

$buku = $data[$posisi];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit Buku</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="wadah sempit">
    <h1>Edit Buku</h1>
    <p class="info">
        <strong><?= h($buku['judul']) ?></strong><br>
        <?= h($buku['penulis']) ?> &middot; <?= h($buku['penerbit']) ?>
    </p>
    <form method="post" class="form">
        <input type="hidden" name="id" value="<?= $buku['id'] ?>">

        <label>Edisi</label>
        <input type="text" name="edisi" required maxlength="30" value="<?= h($buku['edisi']) ?>">

        <label>Stok</label>
        <input type="number" name="stok" required min="0" value="<?= (int)$buku['stok'] ?>">

        <div class="tombol">
            <button class="btn" type="submit">Perbarui</button>
            <a class="btn abu" href="index.php">Batal</a>
        </div>
    </form>
</div>
</body>
</html>
