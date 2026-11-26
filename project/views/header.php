<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($judul ?? 'Halaman') ?> - <?= APP_NAME ?></title>
    <link rel="stylesheet" href="<?= asset('css/style.css') ?>">
</head>
<body>
<header class="topbar">
    <div class="wrap">
        <a href="<?= url('dashboard') ?>" class="logo"><?= APP_NAME ?></a>
        <span class="sub">Praktikum 9 &mdash; PHP Modular</span>
        <?php if (sudahLogin()): ?>
            <form action="<?= url('auth/logout') ?>" method="post" class="logout">
                <?= csrfField() ?>
                <span>Halo, <?= e($_SESSION['user']['nama']) ?></span>
                <button type="submit">Logout</button>
            </form>
        <?php endif; ?>
    </div>
</header>
<nav class="menu">
    <div class="wrap">
        <a href="<?= url('dashboard') ?>" class="<?= menuAktif('dashboard') ?>">Dashboard</a>
        <a href="<?= url('user/list') ?>" class="<?= menuAktif('user/') ?>">Data Pengguna</a>
        <a href="<?= url('about') ?>" class="<?= menuAktif('about') ?>">Tentang</a>
        <?php if (!sudahLogin()): ?>
            <a href="<?= url('auth/login') ?>" class="<?= menuAktif('auth/') ?>">Login</a>
        <?php endif; ?>
    </div>
</nav>
<main class="wrap">
    <?= tampilFlash() ?>
