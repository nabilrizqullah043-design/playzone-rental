<?php

session_start();

require '../config/koneksi.php';

if (!isset($_SESSION['user_id']) ||
$_SESSION['role'] !== 'admin') {
    header('Location: ../login.php');
    exit;
}

$payment_id = $_GET['id'];

$query = $koneksi->prepare("
SELECT * FROM payments
WHERE id = ?
");

$query->execute([$payment_id]);

$payment =
$query->fetch(PDO::FETCH_ASSOC);

if (!$payment) {
    die("pembayaran tidak ditemukan.");
}

$aksi = $_GET['aksi'];

if ($aksi === 'terima') {
    $update = $koneksi->prepare("
    UPDATE payments
    SET status = 'diterima'
    WHERE id = ?
    ");

    $update->execute([$payment_id]);

    $updateBooking = $koneksi->prepare("
    UPDATE bookings
    SET status = 'dikonfirmasi'
    WHERE id = ?
    ");

    $updateBooking->execute([$payment['booking_id']]);
    
} elseif ($aksi === 'tolak') {
    $update = $koneksi->prepare("
    UPDATE payments
    SET status = 'ditolak'
    WHERE id = ?
    ");

    $update->execute([$payment_id]);
}

header('Location: pembayaran.php');
exit;

?>