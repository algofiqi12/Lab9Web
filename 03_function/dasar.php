<?php
// Contoh function dari modul bagian E (1-4)

// 1. function tanpa parameter
function tampilkanSalam() {
    echo "Selamat belajar PHP modular!";
}

// 2. function dengan parameter
function sapaPengguna($nama) {
    echo "Halo, " . htmlspecialchars($nama, ENT_QUOTES, 'UTF-8');
}

// 3. function dengan return
function hitungLuasPersegiPanjang($panjang, $lebar) {
    return $panjang * $lebar;
}

// 4. type declaration dan nilai default
function hitungDiskonPersen(float $harga, float $persen = 10): float {
    return $harga * ($persen / 100);
}
?>
<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>Function Dasar</title><link rel="stylesheet" href="style.css"></head>
<body>
<div class="box">
    <h2>Function Dasar PHP</h2>
    <p><b>1. Tanpa parameter:</b> <?php tampilkanSalam(); ?></p>
    <p><b>2. Dengan parameter:</b> <?php sapaPengguna("Rina"); ?></p>
    <?php $luas = hitungLuasPersegiPanjang(8, 5); ?>
    <p><b>3. Dengan return:</b> Luas: <?= $luas ?></p>
    <p><b>4. Nilai default:</b><br>
        hitungDiskonPersen(200000) = <?= hitungDiskonPersen(200000) ?> (diskon 10%)<br>
        hitungDiskonPersen(200000, 15) = <?= hitungDiskonPersen(200000, 15) ?> (diskon 15%)
    </p>
    <p><a href="index.php">&laquo; kembali</a></p>
</div>
</body>
</html>
