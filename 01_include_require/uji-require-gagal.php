<!-- uji-require-gagal.php : file pesan_x.php sengaja tidak ada -->
<?php
echo "Sebelum pemanggilan<br>";
require __DIR__ . '/pesan_x.php';
echo "Sesudah pemanggilan<br>";   // TIDAK dijalankan (fatal error)
?>
