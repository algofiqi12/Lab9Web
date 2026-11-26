<?php
// modules/auth/login.php
$judul = 'Login';

if (sudahLogin()) {
    redirect('dashboard');
}

$email = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (!cekCsrf()) {
        setFlash('gagal', 'Token tidak valid, silakan ulangi.');
        redirect('auth/login');
    }

    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {
        session_regenerate_id(true);
        $_SESSION['user'] = ['id' => $user['id'], 'nama' => $user['nama']];
        setFlash('sukses', 'Login berhasil. Selamat datang, ' . $user['nama'] . '!');
        redirect('user/list');
    }
    setFlash('gagal', 'Email atau password salah.');
    redirect('auth/login');
}
?>
<div class="kotak-login">
    <h2>Login</h2>
    <p class="ket">Halaman Data Pengguna hanya bisa dibuka setelah login.</p>
    <form method="post" class="form">
        <?= csrfField() ?>
        <label for="email">Email</label>
        <input type="text" id="email" name="email" value="<?= e($email) ?>" required>
        <label for="password">Password</label>
        <input type="password" id="password" name="password" required>
        <div class="tombol"><button type="submit" class="btn">Masuk</button></div>
    </form>
    <p class="ket">Akun demo: <code>admin@mail.com</code> / <code>admin123</code></p>
</div>
