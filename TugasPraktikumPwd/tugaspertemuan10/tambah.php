<?php
require 'koneksi.php';

// CREATE: proses saat form dikirim
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $judul    = trim($_POST['judul'] ?? '');
    $penulis  = trim($_POST['penulis'] ?? '');
    $penerbit = trim($_POST['penerbit'] ?? '');
    $edisi    = trim($_POST['edisi'] ?? '');
    $stok     = max(0, (int)($_POST['stok'] ?? 0));

    if ($judul !== '' && $penulis !== '' && $penerbit !== '' && $edisi !== '') {
        $data = ambilBuku();
        $data[] = [
            'id'       => idBaru($data),
            'judul'    => $judul,
            'penulis'  => $penulis,
            'penerbit' => $penerbit,
            'edisi'    => $edisi,
            'stok'     => $stok,
        ];
        simpanBuku($data);
        header('Location: index.php?pesan=tambah');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tambah Buku</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="wadah sempit">
    <h1>Tambah Buku Baru</h1>
    <form method="post" class="form">
        <label>Judul</label>
        <input type="text" name="judul" required maxlength="150">

        <label>Penulis</label>
        <input type="text" name="penulis" required maxlength="100">

        <label>Penerbit</label>
        <input type="text" name="penerbit" required maxlength="100">

        <label>Edisi</label>
        <input type="text" name="edisi" required maxlength="30" placeholder="Contoh: Edisi 1">

        <label>Stok</label>
        <input type="number" name="stok" required min="0" value="1">

        <div class="tombol">
            <button class="btn" type="submit">Simpan</button>
            <a class="btn abu" href="index.php">Batal</a>
        </div>
    </form>
</div>
</body>
</html>
