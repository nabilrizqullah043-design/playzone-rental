# playzone-rental
Sistem Reservasi &amp; Pembayaran PlayStation Berbasis Web (PHP &amp; MySQL
# 🎮 PlayZone Rental — PlayStation Reservation System

Aplikasi reservasi dan manajemen penyewaan konsol PlayStation berbasis web dengan sistem multi-role (**Customer** & **Admin**) serta antarmuka bertema *Cyber-Gaming*.

## Fitur Utama
- **Smart Schedule Conflict Detection:** Validasi otomatis mencegah bentrok jadwal bermain pada unit konsol yang sama.
- **Multi-Step Booking Wizard:** Alur pemesanan bertahap (*Pilih Jadwal → Ringkasan Harga → Konfirmasi*) untuk meminimalkan kesalahan input pengguna.
- **Dynamic Payment Workflow:** Form pembayaran adaptif untuk metode **Cash** maupun **Non-Tunai** (Transfer/QRIS/E-Wallet dengan unggah bukti bayar).
- **Real-Time Status Synchronization:** Sinkronisasi otomatis status pembatalan dan verifikasi antara tabel reservasi dan transaksi.
- **Admin Dashboard & Verification Panel:** Pengelolaan unit PS, jadwal booking, serta persetujuan/penolakan bukti pembayaran.

## Teknologi yang Digunakan
- **Backend:** PHP (PDO)
- **Database:** MySQL
- **Frontend:** HTML5, CSS3 (Custom Glassmorphism & Keyframe Animation), Vanilla JavaScript, SVG

## Cara Menjalankan di Lokal
1. Clone atau download repository ini ke dalam folder `www` (Laragon) atau `htdocs` (XAMPP).
2. Buat database baru di HeidiSQL / phpMyAdmin dengan nama `playzone_rental`.
3. Import file `playzone_rental.sql` yang tersedia di repository ini ke dalam database tersebut.
4. Sesuaikan pengaturan koneksi di `config/koneksi.php` jika diperlukan.
5. Buka browser dan akses `http://localhost/playzone_rental`.
