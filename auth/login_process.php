<?php
// auth/login_process.php
session_start();
require '../config/database.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // 1. Ambil data dari form
    $username_email = trim($_POST['username_email']);
    $password = $_POST['password'];

    // 2. Validasi input kosong
    if (empty($username_email) || empty($password)) {
        $_SESSION['error'] = "Username/Email dan Password wajib diisi!";
        header("Location: login.php");
        exit;
    }

    try {
        // 3. Cari user di database berdasarkan username ATAU email
        $stmt = $pdo->prepare("SELECT * FROM users WHERE username = :input OR email = :input");
        $stmt->execute([':input' => $username_email]);
        
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        // 4. Jika user ditemukan, cek passwordnya
        if ($user) {
            // Cocokkan password yang diketik dengan password hash di database
            if (password_verify($password, $user['password'])) {
                
                // 5. KEAMANAN: Regenerasi ID Session
                session_regenerate_id(true);

                // 6. Simpan data user ke dalam Session
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];

                // 7. Arahkan ke halaman utama (Dashboard)
                header("Location: ../index.php");
                exit;
            } else {
                $_SESSION['error'] = "Password salah!";
                header("Location: login.php");
                exit;
            }
        } else {
            $_SESSION['error'] = "Akun tidak ditemukan!";
            header("Location: login.php");
            exit;
        }

    } catch (PDOException $e) {
        $_SESSION['error'] = "Terjadi kesalahan sistem.";
        header("Location: login.php");
        exit;
    }
} else {
    header("Location: login.php");
    exit;
}
?>