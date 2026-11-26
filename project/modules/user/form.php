<?php
// modules/user/form.php - potongan form yang dipakai add & edit
// variabel yang dibutuhkan: $data, $error, $modeEdit
?>
<form method="post" class="form">
    <?= csrfField() ?>

    <label for="nama">Nama</label>
    <input type="text" id="nama" name="nama" value="<?= e($data['nama']) ?>" required>
    <?php if (isset($error['nama'])): ?><small class="err"><?= e($error['nama']) ?></small><?php endif; ?>

    <label for="email">Email</label>
    <input type="text" id="email" name="email" value="<?= e($data['email']) ?>" required>
    <?php if (isset($error['email'])): ?><small class="err"><?= e($error['email']) ?></small><?php endif; ?>

    <label for="password">Password <?= $modeEdit ? '<i>(kosongkan jika tidak diubah)</i>' : '' ?></label>
    <input type="password" id="password" name="password" <?= $modeEdit ? '' : 'required' ?>>
    <?php if (isset($error['password'])): ?><small class="err"><?= e($error['password']) ?></small><?php endif; ?>

    <label for="alamat">Alamat</label>
    <textarea id="alamat" name="alamat" rows="3"><?= e($data['alamat']) ?></textarea>

    <div class="tombol">
        <button type="submit" class="btn"><?= $modeEdit ? 'Simpan Perubahan' : 'Simpan' ?></button>
        <a href="<?= url('user/list') ?>" class="btn btn-abu">Batal</a>
    </div>
</form>
