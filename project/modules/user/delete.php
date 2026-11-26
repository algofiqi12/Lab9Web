<?php
// modules/user/delete.php
// hapus hanya lewat POST + CSRF, bukan lewat link GET

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !cekCsrf()) {
    setFlash('gagal', 'Permintaan hapus tidak valid.');
    redirect('user/list');
}

$id = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT);

if (!$id) {
    setFlash('gagal', 'ID pengguna tidak valid.');
} elseif ($id == $_SESSION['user']['id']) {
    setFlash('gagal', 'Akun yang sedang login tidak bisa dihapus.');
} else {
    $stmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
    $stmt->execute([$id]);
    if ($stmt->rowCount() > 0) {
        setFlash('sukses', 'Pengguna berhasil dihapus.');
    } else {
        setFlash('gagal', 'Pengguna tidak ditemukan.');
    }
}
redirect('user/list');
