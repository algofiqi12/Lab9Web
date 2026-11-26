<?php
$judul = 'Tentang';

// contoh penggunaan helper formatRupiah() dan hitungDiskon()
$paket = [
    ['nama' => 'Hosting Mahasiswa', 'harga' => 150000, 'diskon' => 20],
    ['nama' => 'Domain .my.id',     'harga' => 15000,  'diskon' => 0],
    ['nama' => 'VPS 1GB',           'harga' => 85000,  'diskon' => 10],
];
?>
<h2>Tentang Aplikasi</h2>
<p>Aplikasi ini adalah hasil refactor CRUD dari praktikum sebelumnya menjadi struktur modular:
   konfigurasi di <code>config/</code>, template di <code>views/</code>, function di
   <code>helpers/</code>, dan fitur di <code>modules/</code>.</p>

<h3>Contoh helper: formatRupiah() &amp; hitungDiskon()</h3>
<table class="tabel">
    <tr><th>Paket</th><th>Harga</th><th>Diskon</th><th>Harga Akhir</th></tr>
    <?php foreach ($paket as $p): ?>
    <tr>
        <td><?= e($p['nama']) ?></td>
        <td><?= formatRupiah($p['harga']) ?></td>
        <td><?= $p['diskon'] ?>%</td>
        <td><b><?= formatRupiah(hitungDiskon($p['harga'], $p['diskon'])) ?></b></td>
    </tr>
    <?php endforeach; ?>
</table>

<h3>Contoh helper: validasiEmail() &amp; ringkasTeks()</h3>
<ul>
    <?php foreach (['admin@mail.com', 'bukan-email', 'tes@kampus.ac.id'] as $em): ?>
        <li><code><?= e($em) ?></code> &rarr; <?= validasiEmail($em) ? 'valid' : 'tidak valid' ?></li>
    <?php endforeach; ?>
    <li><?= e(ringkasTeks('Modularisasi adalah teknik membagi aplikasi menjadi bagian-bagian yang lebih kecil.', 40)) ?></li>
</ul>
