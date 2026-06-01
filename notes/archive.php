<?php
// notes/archive.php

require '../includes/auth_check.php';
require '../config/database.php';

if (!isset($_GET['id']) || empty($_GET['id'])) {
    $_SESSION['error'] = "Catatan tidak ditemukan.";
    header("Location: ../index.php");
    exit;
}

$note_id = $_GET['id'];
$user_id = $_SESSION['user_id'];

try {
    // 1. Cek dulu status catatan saat ini
    $stmt_check = $pdo->prepare("SELECT status FROM notes WHERE id = :id AND user_id = :user_id");
    $stmt_check->execute([':id' => $note_id, ':user_id' => $user_id]);
    $note = $stmt_check->fetch(PDO::FETCH_ASSOC);

    if ($note) {
        // 2. Tentukan status baru (Sistem saklar/toggle)
        // Jika statusnya sekarang 'aktif', ubah jadi 'arsip'. Jika 'arsip', ubah jadi 'aktif'.
        $new_status = ($note['status'] == 'aktif') ? 'arsip' : 'aktif';

        // 3. Update statusnya di database
        $stmt_update = $pdo->prepare("UPDATE notes SET status = :status, updated_at = CURRENT_TIMESTAMP WHERE id = :id AND user_id = :user_id");
        $stmt_update->execute([
            ':status'  => $new_status,
            ':id'      => $note_id,
            ':user_id' => $user_id
        ]);

        $_SESSION['success'] = "Catatan berhasil dipindahkan ke " . ucfirst($new_status) . "!";
    } else {
        $_SESSION['error'] = "Catatan tidak ditemukan atau Anda tidak punya akses.";
    }

    // 4. Kembali ke halaman index (tetap berada di tab yang sesuai)
    // Jika baru saja diarsipkan, kembali ke tab arsip. Jika baru diaktifkan, kembali ke tab aktif.
    $redirect_tab = isset($new_status) ? $new_status : 'aktif';
    header("Location: ../index.php?status=" . $redirect_tab);
    exit;

} catch (PDOException $e) {
    $_SESSION['error'] = "Terjadi kesalahan sistem.";
    header("Location: ../index.php");
    exit;
}
?>