<?php
require 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)($_POST['id'] ?? 0);

    // DELETE: buang buku dengan id tersebut
    $data = array_filter(ambilBuku(), fn($b) => $b['id'] !== $id);
    simpanBuku($data);

    header('Location: index.php?pesan=hapus');
    exit;
}

header('Location: index.php');
