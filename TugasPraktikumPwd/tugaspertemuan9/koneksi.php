<?php
// Pengganti koneksi database: data buku disimpan di file JSON (data_buku.json)
define('FILE_DATA', __DIR__ . '/data_buku.json');

function simpanBuku($data) {
    file_put_contents(
        FILE_DATA,
        json_encode(array_values($data), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE),
        LOCK_EX
    );
}

function ambilBuku() {
    // Kalau file belum ada, buat otomatis dengan 3 data contoh
    if (!file_exists(FILE_DATA)) {
        simpanBuku([
            ['id' => 1, 'judul' => 'Laskar Pelangi', 'penulis' => 'Andrea Hirata', 'penerbit' => 'Bentang Pustaka', 'edisi' => 'Edisi 1', 'stok' => 5],
            ['id' => 2, 'judul' => 'Bumi Manusia', 'penulis' => 'Pramoedya Ananta Toer', 'penerbit' => 'Lentera Dipantara', 'edisi' => 'Edisi 2', 'stok' => 3],
            ['id' => 3, 'judul' => 'Pemrograman Web dengan PHP', 'penulis' => 'Budi Raharjo', 'penerbit' => 'Informatika', 'edisi' => 'Edisi 3', 'stok' => 8],
        ]);
    }
    $data = json_decode(file_get_contents(FILE_DATA), true);
    return is_array($data) ? $data : [];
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
