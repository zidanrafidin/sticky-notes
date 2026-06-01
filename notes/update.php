<?php
// notes/update.php

require '../includes/auth_check.php';
require '../config/database.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // 1. Ambil data dari form
    $note_id = $_POST['id'];
    $title = trim($_POST['title']);
    $content = trim($_POST['content']);
    $user_id = $_SESSION['user_id']; // Ambil ID user yang login

    // 2. Validasi input
    if (empty($note_id) || empty($title) || empty($content)) {
        $_SESSION['error'] = "Semua kolom wajib diisi!";
        header("Location: edit.php?id=" . $note_id);
        exit;
    }

    try {
        // 3. Query UPDATE untuk menimpa data lama
        // Kita otomatis memperbarui kolom updated_at ke waktu saat ini (CURRENT_TIMESTAMP)
        // KEAMANAN: Tambahkan AND user_id = :user_id agar user tidak bisa mengedit catatan orang lain 
        // dengan cara memanipulasi inspect element pada input 'hidden' id.
        $sql = "UPDATE notes 
                SET title = :title, 
                    content = :content, 
                    updated_at = CURRENT_TIMESTAMP 
                WHERE id = :id AND user_id = :user_id";
        
        $stmt = $pdo->prepare($sql);
        
        $stmt->execute([
            ':title'   => $title,
            ':content' => $content,
            ':id'      => $note_id,
            ':user_id' => $user_id
        ]);

        // 4. Mengecek apakah ada baris yang benar-benar terupdate
        if ($stmt->rowCount() > 0) {
            $_SESSION['success'] = "Catatan berhasil diperbarui!";
        } else {
            // Bisa jadi tidak ada perubahan data, atau catatan bukan miliknya
            $_SESSION['success'] = "Tidak ada perubahan yang disimpan.";
        }
        
        header("Location: ../index.php");
        exit;

    } catch (PDOException $e) {
        $_SESSION['error'] = "Gagal memperbarui catatan.";
        header("Location: edit.php?id=" . $note_id);
        exit;
    }
} else {
    header("Location: ../index.php");
    exit;
}
?>