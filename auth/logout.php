<?php
// auth/logout.php
session_start();

// 1. Kosongkan semua data session
session_unset();

// 2. Hancurkan session dari server
session_destroy();

// 3. (Opsional tapi direkomendasikan) Mulai session baru hanya untuk mengirim pesan sukses
session_start();
$_SESSION['success'] = "Anda berhasil logout.";

// 4. Arahkan kembali ke halaman login
header("Location: login.php");
exit;
?>