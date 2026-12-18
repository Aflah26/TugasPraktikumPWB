<?php
// Data buku disimpan di session PHP; akun pengguna disimpan di MySQL (lihat auth.php)
require_once 'auth.php';
wajibLogin(); // semua halaman yang memuat file ini wajib login

// Data awal (hanya dibuat sekali, saat session pertama kali dibuka)
if (!isset($_SESSION['buku'])) {
    $_SESSION['buku'] = [
        ['id' => 1, 'judul' => 'Laskar Pelangi', 'penulis' => 'Andrea Hirata', 'penerbit' => 'Bentang Pustaka', 'edisi' => 'Edisi 1', 'stok' => 5],
        ['id' => 2, 'judul' => 'Bumi Manusia', 'penulis' => 'Pramoedya Ananta Toer', 'penerbit' => 'Lentera Dipantara', 'edisi' => 'Edisi 2', 'stok' => 3],
        ['id' => 3, 'judul' => 'Pemrograman Web dengan PHP', 'penulis' => 'Budi Raharjo', 'penerbit' => 'Informatika', 'edisi' => 'Edisi 3', 'stok' => 8],
    ];
}

function ambilBuku() {
    return $_SESSION['buku'];
}

function simpanBuku($data) {
    $_SESSION['buku'] = array_values($data);
}

function idBaru($data) {
    $max = 0;
    foreach ($data as $b) {
        $max = max($max, $b['id']);
    }
    return $max + 1;
}

function h($teks) {
    return htmlspecialchars($teks);
}
