<?php
// modules/user/list.php
$judul = 'Data Pengguna';

$cari = trim($_GET['cari'] ?? '');
if ($cari !== '') {
    $stmt = $pdo->prepare("SELECT * FROM users WHERE nama LIKE ? OR email LIKE ? ORDER BY id");
    $stmt->execute(["%$cari%", "%$cari%"]);
} else {
    $stmt = $pdo->query("SELECT * FROM users ORDER BY id");
}
$users = $stmt->fetchAll();
?>
<h2>Data Pengguna</h2>

<div class="toolbar">
    <a href="<?= url('user/add') ?>" class="btn">+ Tambah Pengguna</a>
    <form method="get" action="<?= BASE_URL ?>/index.php" class="form-cari">
        <input type="hidden" name="page" value="user/list">
        <input type="text" name="cari" value="<?= e($cari) ?>" placeholder="Cari nama / email">
        <button type="submit">Cari</button>
    </form>
</div>

<table class="tabel">
    <tr>
        <th>No</th><th>Nama</th><th>Email</th><th>Alamat</th><th>Terdaftar</th><th>Aksi</th>
    </tr>
    <?php if (!$users): ?>
        <tr><td colspan="6" class="kosong">Data tidak ditemukan.</td></tr>
    <?php endif; ?>
    <?php foreach ($users as $i => $u): ?>
    <tr>
        <td><?= $i + 1 ?></td>
        <td><?= e($u['nama']) ?></td>
        <td><?= e($u['email']) ?></td>
        <td title="<?= e($u['alamat']) ?>"><?= e(ringkasTeks($u['alamat'] ?? '', 35)) ?></td>
        <td><?= date('d-m-Y', strtotime($u['created_at'])) ?></td>
        <td class="aksi">
            <a href="<?= url('user/edit', ['id' => $u['id']]) ?>" class="btn btn-kecil btn-edit">Edit</a>
            <form action="<?= url('user/delete') ?>" method="post"
                  onsubmit="return confirm('Yakin hapus <?= e($u['nama']) ?>?')">
                <?= csrfField() ?>
                <input type="hidden" name="id" value="<?= $u['id'] ?>">
                <button type="submit" class="btn btn-kecil btn-hapus">Hapus</button>
            </form>
        </td>
    </tr>
    <?php endforeach; ?>
</table>
