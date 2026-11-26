<?php

require '../config/koneksi.php';

$passwordBaru = 'admin123';

$passwordHash = password_hash($passwordBaru, PASSWORD_DEFAULT);

$query = $koneksi->prepare("
    UPDATE users
    SET password = ?
    WHERE username = ?
");

$query->execute([
    $passwordHash,
    'admin1'
]);

echo "Password admin berhasil direset.";

echo password_verify('admin123',
$passwordHash) ? " Password cocok." : " Password tidak cocok."; 