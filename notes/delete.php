<?php
// notes/delete.php

// 1. Panggil Satpam dan Koneksi
require '../includes/auth_check.php';
require '../config/database.php';

// 2. Cek apakah ada ID yang dikirim lewat URL
if (!isset($_GET['id']) || empty($_GET['id'])) {
    $_SESSION['error'] = "Catatan yang ingin dihapus tidak ditemukan.";
    header("Location: ../index.php");
    exit;
}

$note_id = $_GET['id'];
$user_id = $_SESSION['user_id']; // Ambil ID user yang sedang login

try {
    // 3. Query DELETE (Menghapus baris dari tabel)
    // KEAMANAN SUPER PENTING: Wajib gunakan AND user_id = :user_id !
    $sql = "DELETE FROM notes WHERE id = :id AND user_id = :user_id";
    
    $stmt = $pdo->prepare($sql);
    
    // 4. Eksekusi eksekutor
    $stmt->execute([
        ':id'      => $note_id,
        ':user_id' => $user_id
    ]);

    // 5. Cek apakah ada data yang benar-benar terhapus
    if ($stmt->rowCount() > 0) {
        $_SESSION['success'] = "Catatan berhasil dihapus!";
    } else {
        // Jika rowCount 0, berarti ID tidak ditemukan atau catatan itu BUKAN milik user ini
        $_SESSION['error'] = "Gagal menghapus! Catatan tidak ditemukan atau Anda tidak memiliki akses.";
    }

    // 6. Kembali ke Dashboard
    header("Location: ../index.php");
    exit;

} catch (PDOException $e) {
    // Menangkap error database
    $_SESSION['error'] = "Terjadi kesalahan sistem saat menghapus catatan.";
    header("Location: ../index.php");
    exit;
}
?>