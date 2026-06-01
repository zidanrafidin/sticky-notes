<?php
// notes/save.php

// 1. Panggil Satpam dan Koneksi Database
require '../includes/auth_check.php';
require '../config/database.php';

// 2. Pastikan file ini diakses melalui metode POST (tombol submit ditekan)
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // 3. Ambil data dari form dan bersihkan spasi berlebih
    $title = trim($_POST['title']);
    $content = trim($_POST['content']);
    
    // Ambil ID User dari Session (Penting! Agar kita tahu siapa pemilik catatan ini)
    $user_id = $_SESSION['user_id'];

    // 4. Validasi input kosong
    if (empty($title) || empty($content)) {
        $_SESSION['error'] = "Judul dan isi catatan tidak boleh kosong!";
        header("Location: create.php");
        exit;
    }

    try {
        // 5. Query SQL untuk memasukkan data baru
        $sql = "INSERT INTO notes (user_id, title, content) VALUES (:user_id, :title, :content)";
        
        // 6. Siapkan Prepared Statement
        $stmt = $pdo->prepare($sql);
        
        // 7. Eksekusi query dengan memasukkan data aslinya
        $stmt->execute([
            ':user_id' => $user_id,
            ':title'   => $title,
            ':content' => $content
        ]);

        // 8. Jika berhasil, buat pesan sukses dan arahkan ke Dashboard
        $_SESSION['success'] = "Catatan baru berhasil ditambahkan!";
        header("Location: ../index.php");
        exit;

    } catch (PDOException $e) {
        // Jika gagal, kembalikan ke halaman create
        $_SESSION['error'] = "Gagal menyimpan catatan ke database.";
        header("Location: create.php");
        exit;
    }
} else {
    // Jika ada yang mencoba mengakses file ini langsung dari URL, tendang ke dashboard
    header("Location: ../index.php");
    exit;
}
?>