<?php require_once __DIR__ . '/header.php'; ?>

<section class="content">
    <h2>Kontak</h2>
    <p>Silakan isi form berikut (form ini hanya contoh, belum disimpan ke database).</p>
    <form method="post" action="">
        <label>Nama</label>
        <input type="text" name="nama" required>
        <label>Email</label>
        <input type="email" name="email" required>
        <label>Pesan</label>
        <textarea name="pesan" rows="4"></textarea>
        <button type="submit">Kirim</button>
    </form>
    <?php if ($_SERVER['REQUEST_METHOD'] === 'POST'): ?>
        <p class="info">Terima kasih, <?= htmlspecialchars($_POST['nama'] ?? '') ?>. Pesan kamu sudah diterima.</p>
    <?php endif; ?>
</section>

<?php require_once __DIR__ . '/footer.php'; ?>
