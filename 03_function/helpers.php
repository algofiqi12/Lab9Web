<?php
// helpers.php - kumpulan function untuk latihan function (bagian E)

function formatRupiah(float $angka): string {
    return 'Rp ' . number_format($angka, 0, ',', '.');
}

function e(string $nilai): string {
    return htmlspecialchars($nilai, ENT_QUOTES, 'UTF-8');
}

// Latihan 1: konversi suhu
function konversiCelciusKeFahrenheit(float $c): float {
    return ($c * 9 / 5) + 32;
}

// Latihan 2: predikat nilai
// A >= 85, B >= 70, C >= 55, D >= 40, sisanya E
function tentukanStatusNilai(float $nilai): string {
    if ($nilai >= 85) return 'A';
    if ($nilai >= 70) return 'B';
    if ($nilai >= 55) return 'C';
    if ($nilai >= 40) return 'D';
    return 'E';
}

// Latihan 3: total belanja
function hitungTotal(float $harga, int $jumlah): float {
    return $harga * $jumlah;
}
