<?php
// modules/user/edit.php
require_once __DIR__ . '/validasi.php';
$judul = 'Edit Pengguna';

$id = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT);
if (!$id) {
    setFlash('gagal', 'ID pengguna tidak valid.');
    redirect('user/list');
}

$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$id]);
$user = $stmt->fetch();
if (!$user) {
    setFlash('gagal', 'Pengguna tidak ditemukan.');
    redirect('user/list');
}

$data  = ['nama' => $user['nama'], 'email' => $user['email'], 'password' => '', 'alamat' => $user['alamat']];
$error = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!cekCsrf()) {
        setFlash('gagal', 'Token tidak valid, silakan ulangi.');
        redirect('user/edit', ['id' => $id]);
    }

    $data = [
        'nama'     => trim($_POST['nama'] ?? ''),
        'email'    => trim($_POST['email'] ?? ''),
        'password' => $_POST['password'] ?? '',
        'alamat'   => trim($_POST['alamat'] ?? ''),
    ];
    $error = validasiUser($data, $pdo, $id, false);

    if (!$error) {
        if ($data['password'] !== '') {
            $stmt = $pdo->prepare("UPDATE users SET nama = ?, email = ?, alamat = ?, password = ? WHERE id = ?");
            $stmt->execute([$data['nama'], $data['email'], $data['alamat'],
                            password_hash($data['password'], PASSWORD_DEFAULT), $id]);
        } else {
            $stmt = $pdo->prepare("UPDATE users SET nama = ?, email = ?, alamat = ? WHERE id = ?");
            $stmt->execute([$data['nama'], $data['email'], $data['alamat'], $id]);
        }

        // kalau yang diedit akun sendiri, update nama di session
        if ($_SESSION['user']['id'] == $id) {
            $_SESSION['user']['nama'] = $data['nama'];
        }

        setFlash('sukses', 'Data pengguna berhasil diperbarui.');
        redirect('user/list');
    }
}
$modeEdit = true;
?>
<h2>Edit Pengguna</h2>
<?php if ($error): ?><div class="alert alert-gagal">Data belum valid, periksa kembali isian form.</div><?php endif; ?>
<?php require __DIR__ . '/form.php'; ?>
