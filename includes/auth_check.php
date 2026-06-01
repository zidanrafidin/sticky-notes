<?php
// includes/auth_check.php

// Mulai session jika belum dimulai
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Mengecek apakah ada tiket login (user_id) di dalam session
if (!isset($_SESSION['user_id'])) {
    // Jika tidak ada, beri pesan error dan tendang kembali ke login
    $_SESSION['error'] = "Anda harus login terlebih dahulu!";
    
    // Karena file ini akan di-include dari berbagai tempat, 
    // pastikan arah redirect-nya benar (menggunakan path absolut sederhana dari root web)
    header("Location: /sticky-notes/auth/login.php");
    exit;
}
?>