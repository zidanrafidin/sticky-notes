<?php
// config/database.php

// 1. Konfigurasi Database PostgreSQL
$host     = "localhost";
$port     = "5432"; // Port default PostgreSQL
$dbname   = "sticky_notes_db"; // Nama database yang kamu buat di Langkah 1
$username = "postgres"; // Username default PostgreSQL
$password = "123"; // GANTI dengan password master pgAdmin/PostgreSQL kamu!

try {
    // 2. Membuat Data Source Name (DSN) untuk PostgreSQL
    $dsn = "pgsql:host=$host;port=$port;dbname=$dbname";

    // 3. Eksekusi koneksi menggunakan PDO
    $pdo = new PDO($dsn, $username, $password);

    // 4. Mengatur mode error PDO agar memberikan pesan yang jelas saat tahap development (pengembangan)
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Hapus atau beri komentar (//) pada baris echo di bawah ini setelah koneksi berhasil
    //echo "Koneksi ke PostgreSQL berhasil!";

} catch (PDOException $e) {
    // 5. Menangkap pesan error jika koneksi gagal
    // Keamanan: Jangan tampilkan pesan error asli ($e->getMessage()) ke layar saat aplikasi sudah online
    die("Koneksi database gagal. Silakan periksa konfigurasi Anda.");
}
?>