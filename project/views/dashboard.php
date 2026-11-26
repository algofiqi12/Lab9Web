<?php
$judul = 'Dashboard';

$totalUser = $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
$terbaru   = $pdo->query("SELECT nama, email, alamat FROM users ORDER BY id DESC LIMIT 3")->fetchAll();
?>
<h2>Dashboard</h2>
<p>Selamat datang di aplikasi CRUD pengguna versi modular. Semua halaman dimuat lewat
   <code>index.php</code> dengan parameter <code>page</code>.</p>

<div class="kotak-info">
    <div>
        <span class="angka"><?= $totalUser ?></span>
        <span>pengguna terdaftar</span>
    </div>
    <div>
        <span class="angka"><?= count($routes) ?></span>
        <span>rute terdaftar</span>
    </div>
</div>

<h3>Pengguna terbaru</h3>
<table class="tabel">
    <tr><th>Nama</th><th>Email</th><th>Alamat</th></tr>
    <?php foreach ($terbaru as $u): ?>
    <tr>
        <td><?= e($u['nama']) ?></td>
        <td><?= e($u['email']) ?></td>
        <td><?= e(ringkasTeks($u['alamat'] ?? '', 30)) ?></td>
    </tr>
    <?php endforeach; ?>
</table>
