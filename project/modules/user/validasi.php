<?php
// modules/user/validasi.php
// validasi form tambah & edit pengguna (dipakai add.php dan edit.php)

function validasiUser(array $data, PDO $pdo, ?int $idKecuali = null, bool $wajibPassword = true): array {
    $error = [];

    if (trim($data['nama']) === '') {
        $error['nama'] = 'Nama wajib diisi.';
    } elseif (mb_strlen($data['nama']) > 100) {
        $error['nama'] = 'Nama maksimal 100 karakter.';
    }

    if (!validasiEmail($data['email'])) {
        $error['email'] = 'Format email tidak valid.';
    } else {
        $sql = "SELECT COUNT(*) FROM users WHERE email = ?" . ($idKecuali ? " AND id != ?" : "");
        $stmt = $pdo->prepare($sql);
        $stmt->execute($idKecuali ? [$data['email'], $idKecuali] : [$data['email']]);
        if ($stmt->fetchColumn() > 0) {
            $error['email'] = 'Email sudah dipakai pengguna lain.';
        }
    }

    if ($wajibPassword || $data['password'] !== '') {
        if (strlen($data['password']) < 6) {
            $error['password'] = 'Password minimal 6 karakter.';
        }
    }

    return $error;
}
