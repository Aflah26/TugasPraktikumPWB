<?php
require 'koneksi.php';

// READ: ambil semua buku (yang terbaru di atas)
$daftar = array_reverse(ambilBuku());

$daftarPesan = [
    'tambah' => 'Buku baru berhasil ditambahkan.',
    'ubah'   => 'Data buku berhasil diperbarui.',
    'hapus'  => 'Buku berhasil dihapus.',
];
$pesan = $daftarPesan[$_GET['pesan'] ?? ''] ?? '';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Perpustakaan - Data Buku</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="wadah">
    <header>
        <h1>📚 Perpustakaan</h1>
        <div class="menu-user">
            <span>Halo, <strong><?= h(userSaatIni()['nama']) ?></strong></span>
            <a class="btn" href="tambah.php">+ Tambah Buku</a>
            <a class="btn abu" href="logout.php">Logout</a>
        </div>
    </header>

    <?php if ($pesan): ?>
        <div class="notif"><?= $pesan ?></div>
    <?php endif; ?>

    <div class="tabel-wrap">
    <table>
        <thead>
            <tr>
                <th>No</th><th>Judul</th><th>Penulis</th><th>Penerbit</th>
                <th>Edisi</th><th>Stok</th><th>Aksi</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($daftar as $no => $b): ?>
            <tr>
                <td><?= $no + 1 ?></td>
                <td><?= h($b['judul']) ?></td>
                <td><?= h($b['penulis']) ?></td>
                <td><?= h($b['penerbit']) ?></td>
                <td><?= h($b['edisi']) ?></td>
                <td><?= (int)$b['stok'] ?></td>
                <td class="aksi">
                    <a class="btn kecil kuning" href="edit.php?id=<?= $b['id'] ?>">Edit</a>
                    <form action="hapus.php" method="post"
                          onsubmit="return confirm('Hapus buku ini?')">
                        <input type="hidden" name="id" value="<?= $b['id'] ?>">
                        <button class="btn kecil merah" type="submit">Hapus</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
        <?php if (!$daftar): ?>
            <tr><td colspan="7" class="kosong">Belum ada data buku.</td></tr>
        <?php endif; ?>
        </tbody>
    </table>
    </div>
</div>
</body>
</html>
