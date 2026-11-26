<?php $halaman = basename($_SERVER['PHP_SELF']); ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Aplikasi PHP Modular</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <header>
        <h1>Aplikasi PHP Modular</h1>
        <p>Contoh pemisahan template dan konten</p>
    </header>
    <nav>
        <a href="home.php" class="<?= $halaman == 'home.php' ? 'aktif' : '' ?>">Home</a>
        <a href="about.php" class="<?= $halaman == 'about.php' ? 'aktif' : '' ?>">Tentang</a>
        <a href="profil.php" class="<?= $halaman == 'profil.php' ? 'aktif' : '' ?>">Profil</a>
        <a href="kontak.php" class="<?= $halaman == 'kontak.php' ? 'aktif' : '' ?>">Kontak</a>
    </nav>
    <main>
