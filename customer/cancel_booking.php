<?php
session_start();

require '../config/koneksi.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'customer') {
    header('Location: ../login.php');
    exit;
}

if (!isset($_GET['booking_id']) || empty($_GET['booking_id'])) {
    header('Location: booking_saya.php');
    exit;
}

$booking_id = $_GET['booking_id'];
$query = $koneksi->prepare("
    SELECT * FROM bookings
    WHERE id = ?
    AND user_id = ?
");

$query->execute([
    $booking_id,
    $_SESSION['user_id']
]);

$booking = $query->fetch(PDO::FETCH_ASSOC);

if (!$booking) {
    die("Booking tidak ditemukan.");
}

$waktu_mulai = strtotime($booking['tanggal'] . ' ' . $booking['jam_mulai']);
$waktu_sekarang = time();

if ($waktu_mulai - $waktu_sekarang < 3600) {
    die("Booking hanya dapat dibatalkan maksimal 1 jam sebelum waktu bermain.");
}

// 1. Batalkan status di tabel bookings
$update = $koneksi->prepare("
    UPDATE bookings
    SET status = 'dibatalkan'
    WHERE id = ?
");
$update->execute([$booking_id]);

// 2. Sinkronkan juga status di tabel payments jika sudah ada datanya
$updatePayment = $koneksi->prepare("
    UPDATE payments
    SET status = 'dibatalkan'
    WHERE booking_id = ?
    AND status = 'menunggu'
");
$updatePayment->execute([$booking_id]);

header('Location: booking_saya.php');
exit;
?>