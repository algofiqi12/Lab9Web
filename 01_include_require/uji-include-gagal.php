<!-- uji-include-gagal.php : file pesan_x.php sengaja tidak ada -->
<?php
echo "Sebelum pemanggilan<br>";
include __DIR__ . '/pesan_x.php';
echo "Sesudah pemanggilan<br>";   // tetap dijalankan (hanya warning)
?>
