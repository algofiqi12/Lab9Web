<?php
// Halaman 2 yang memakai helpers.php
require_once __DIR__ . '/helpers.php';

$keranjang = [
    ['barang' => 'Buku Tulis', 'harga' => 5000,  'jumlah' => 4],
    ['barang' => 'Pulpen',     'harga' => 3500,  'jumlah' => 3],
    ['barang' => 'Flashdisk',  'harga' => 75000, 'jumlah' => 1],
];
$grandTotal = 0;
?>
<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>Total Belanja</title><link rel="stylesheet" href="style.css"></head>
<body>
<div class="box">
    <h2>Total Belanja</h2>
    <table>
        <tr><th>Barang</th><th>Harga</th><th>Jumlah</th><th>Subtotal</th></tr>
        <?php foreach ($keranjang as $item):
            $sub = hitungTotal($item['harga'], $item['jumlah']);
            $grandTotal += $sub; ?>
        <tr>
            <td><?= e($item['barang']) ?></td>
            <td><?= formatRupiah($item['harga']) ?></td>
            <td><?= $item['jumlah'] ?></td>
            <td><?= formatRupiah($sub) ?></td>
        </tr>
        <?php endforeach; ?>
        <tr><th colspan="3">Total</th><th><?= formatRupiah($grandTotal) ?></th></tr>
    </table>
    <p><a href="index.php">&laquo; kembali</a></p>
</div>
</body>
</html>
