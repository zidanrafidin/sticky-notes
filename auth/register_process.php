<?php
// auth/register_process.php
session_start();
require '../config/database.php';

// Pastikan request yang masuk adalah POST (dari form submit)
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // 1. Ambil data dari form dan bersihkan (hindari spasi berlebih)
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    // 2. Validasi dasar
    if (empty($username) || empty($email) || empty($password)) {
        $_SESSION['error'] = "Semua kolom wajib diisi!";
        header("Location: register.php");
        exit;
    }

    if ($password !== $confirm_password) {
        $_SESSION['error'] = "Password dan Konfirmasi Password tidak cocok!";
        header("Location: register.php");
        exit;
    }

    try {
        // 3. Cek apakah username atau email sudah ada di database
        $stmt_check = $pdo->prepare("SELECT id FROM users WHERE username = :username OR email = :email");
        $stmt_check->execute([
            ':username' => $username,
            ':email' => $email
        ]);

        if ($stmt_check->rowCount() > 0) {
            $_SESSION['error'] = "Username atau Email sudah terdaftar!";
            header("Location: register.php");
            exit;
        }

        // 4. Hash password demi keamanan
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        // 5. Simpan user baru ke database
        $stmt_insert = $pdo->prepare("INSERT INTO users (username, email, password) VALUES (:username, :email, :password)");
        $stmt_insert->execute([
            ':username' => $username,
            ':email' => $email,
            ':password' => $hashed_password
        ]);

        // Jika berhasil, kirim pesan sukses dan arahkan ke login
        $_SESSION['success'] = "Pendaftaran berhasil! Silakan login.";
        header("Location: login.php");
        exit;

    } catch (PDOException $e) {
        // Jangan tampilkan error asli database ke user
        $_SESSION['error'] = "Terjadi kesalahan pada sistem pendaftaran.";
        header("Location: register.php");
        exit;
    }
} else {
    // Jika ada yang mencoba mengakses file ini langsung dari URL, kembalikan ke register
    header("Location: register.php");
    exit;
}
?>