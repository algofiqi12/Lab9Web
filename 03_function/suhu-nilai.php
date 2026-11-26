<?php
// Halaman 1 yang memakai helpers.php
require_once __DIR__ . '/helpers.php';

$daftarSuhu  = [0, 25, 37, 100];
$daftarNilai = ['Andi' => 90, 'Budi' => 72, 'Citra' => 58, 'Dewi' => 45, 'Eko' => 30];
?>
<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>Konversi Suhu & Nilai</title><link rel="stylesheet" href="style.css"></head>
<body>
<div class="box">
    <h2>Konversi Suhu</h2>
    <table>
        <tr><th>Celcius</th><th>Fahrenheit</th></tr>
        <?php foreach ($daftarSuhu as $c): ?>
        <tr><td><?= $c ?> &deg;C</td><td><?= konversiCelciusKeFahrenheit($c) ?> &deg;F</td></tr>
        <?php endforeach; ?>
    </table>

    <h2>Predikat Nilai</h2>
    <table>
        <tr><th>Nama</th><th>Nilai</th><th>Predikat</th></tr>
        <?php foreach ($daftarNilai as $nama => $nilai): ?>
        <tr><td><?= e($nama) ?></td><td><?= $nilai ?></td><td><?= tentukanStatusNilai($nilai) ?></td></tr>
        <?php endforeach; ?>
    </table>
    <p><a href="index.php">&laquo; kembali</a></p>
</div>
</body>
</html>
