<?php

require_once 'Kucing.php';
require_once 'Anjing.php';

$kucing = new Kucing();
$kucing->setNama('Reyniota');
$kucing->setUmur(20);

$anjing = new Anjing();
$anjing->setNama('Risyana');
$anjing->setUmur(20);

$daftarHewan = [$kucing, $anjing];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Hewan</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 24px; }
        .kartu { border: 1px solid #ccc; border-radius: 8px; padding: 14px; margin-bottom: 12px; max-width: 320px; }
    </style>
</head>
<body>
    <h1>Data Hewan</h1>

    <?php foreach ($daftarHewan as $hewan): ?>
        <div class="kartu">
            <p><strong>Nama:</strong> <?= htmlspecialchars($hewan->getNama()) ?></p>
            <p><strong>Umur:</strong> <?= htmlspecialchars((string) $hewan->getUmur()) ?> tahun</p>
            <p><strong>Jenis:</strong> <?= htmlspecialchars($hewan->getJenis()) ?></p>
            <p><strong>Suara:</strong> <?= htmlspecialchars($hewan->getSuara()) ?></p>
        </div>
    <?php endforeach; ?>
</body>
</html>