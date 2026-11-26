<?php
// config/app.php - pengaturan umum aplikasi

define('APP_NAME', 'Lab9Web');

// folder tempat index.php berada, misal "/Lab9Web/project"
define('BASE_URL', rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'])), '/'));

// ubah ke true kalau .htaccess (mod_rewrite) sudah aktif
// false -> index.php?page=user/list
// true  -> /user/list
define('PRETTY_URL', false);
