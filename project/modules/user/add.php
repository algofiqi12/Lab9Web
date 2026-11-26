<?php
// modules/user/add.php
require_once __DIR__ . '/validasi.php';
$judul = 'Tambah Pengguna';

$data  = ['nama' => '', 'email' => '', 'password' => '', 'alamat' => ''];
$error = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!cekCsrf()) {
        setFlash('gagal', 'Token tidak valid, silakan ulangi.');
        redirect('user/add');
    }

    $data = [
        'nama'     => trim($_POST['nama'] ?? ''),
        'email'    => trim($_POST['email'] ?? ''),
        'password' => $_POST['password'] ?? '',
        'alamat'   => trim($_POST['alamat'] ?? ''),
    ];
    $error = validasiUser($data, $pdo);

    if (!$error) {
        $stmt = $pdo->prepare("INSERT INTO users (nama, email, password, alamat) VALUES (?, ?, ?, ?)");
        $stmt->execute([
            $data['nama'],
            $data['email'],
            password_hash($data['password'], PASSWORD_DEFAULT),
            $data['alamat'],
        ]);
        setFlash('sukses', 'Pengguna "' . $data['nama'] . '" berhasil ditambahkan.');
        redirect('user/list');
    }
}
$modeEdit = false;
?>
<h2>Tambah Pengguna</h2>
<?php if ($error): ?><div class="alert alert-gagal">Data belum valid, periksa kembali isian form.</div><?php endif; ?>
<?php require __DIR__ . '/form.php'; ?>
