<?php
// helpers/functions.php
// Function umum yang dipakai di banyak halaman.

/* ---------- Latihan 2: library function ---------- */

function formatRupiah(float $angka): string {
    return 'Rp ' . number_format($angka, 0, ',', '.');
}

// mengembalikan harga setelah diskon
function hitungDiskon(float $harga, float $persen = 10): float {
    if ($persen < 0) $persen = 0;
    if ($persen > 100) $persen = 100;
    return $harga - ($harga * $persen / 100);
}

function validasiEmail(string $email): bool {
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

// memotong teks panjang, contoh: ringkasTeks("abc def ghi", 5) -> "abc d..."
function ringkasTeks(string $teks, int $batas = 50): string {
    $teks = trim($teks);
    if (mb_strlen($teks) <= $batas) return $teks;
    return rtrim(mb_substr($teks, 0, $batas)) . '...';
}

/* ---------- tampilan ---------- */

function e(?string $nilai): string {
    return htmlspecialchars($nilai ?? '', ENT_QUOTES, 'UTF-8');
}

// membuat link sesuai mode URL
function url(string $page, array $param = []): string {
    if (PRETTY_URL) {
        $link = BASE_URL . '/' . $page;
        return $param ? $link . '?' . http_build_query($param) : $link;
    }
    $link = BASE_URL . '/index.php?page=' . $page;
    return $param ? $link . '&' . http_build_query($param) : $link;
}

function asset(string $path): string {
    return BASE_URL . '/assets/' . ltrim($path, '/');
}

// class "aktif" untuk menu yang sedang dibuka
function menuAktif(string $prefix): string {
    global $page;
    return (strpos($page, $prefix) === 0) ? 'aktif' : '';
}

function redirect(string $page, array $param = []): void {
    header('Location: ' . url($page, $param));
    exit;
}

/* ---------- pesan sukses / gagal (flash message) ---------- */

function setFlash(string $tipe, string $pesan): void {
    $_SESSION['flash'] = ['tipe' => $tipe, 'pesan' => $pesan];
}

function tampilFlash(): string {
    if (empty($_SESSION['flash'])) return '';
    $f = $_SESSION['flash'];
    unset($_SESSION['flash']);
    return '<div class="alert alert-' . e($f['tipe']) . '">' . e($f['pesan']) . '</div>';
}

/* ---------- CSRF ---------- */

function csrfToken(): string {
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(16));
    }
    return $_SESSION['csrf'];
}

function csrfField(): string {
    return '<input type="hidden" name="csrf" value="' . csrfToken() . '">';
}

function cekCsrf(): bool {
    return isset($_POST['csrf']) && hash_equals(csrfToken(), (string) $_POST['csrf']);
}

/* ---------- login ---------- */

function sudahLogin(): bool {
    return isset($_SESSION['user']);
}
