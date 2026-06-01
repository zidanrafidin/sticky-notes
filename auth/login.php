<?php
// auth/login.php
session_start();

// Jika user sudah login, jangan bolehkan masuk ke halaman login lagi, arahkan ke dashboard
if (isset($_SESSION['user_id'])) {
    header("Location: ../index.php");
    exit;
}

include '../includes/header.php'; 
?>

<div class="flex items-center justify-center min-h-screen p-4">
    <div class="bg-white p-8 w-full max-w-md neo-box">
        <h1 class="text-3xl font-black mb-6 text-center uppercase tracking-wide">
            <i class="bi bi-door-open-fill"></i> Login
        </h1>

        <?php if(isset($_SESSION['success'])): ?>
            <div class="bg-green-400 border-4 border-black p-3 mb-6 font-bold">
                <i class="bi bi-check-circle-fill"></i> <?php echo $_SESSION['success']; ?>
            </div>
            <?php unset($_SESSION['success']); ?>
        <?php endif; ?>

        <?php if(isset($_SESSION['error'])): ?>
            <div class="bg-red-400 border-4 border-black p-3 mb-6 font-bold">
                <i class="bi bi-exclamation-triangle-fill"></i> <?php echo $_SESSION['error']; ?>
            </div>
            <?php unset($_SESSION['error']); ?>
        <?php endif; ?>

        <form action="login_process.php" method="POST" class="space-y-5">
            <div>
                <label class="block font-bold mb-2 text-lg"><i class="bi bi-person"></i> Username atau Email</label>
                <input type="text" name="username_email" required class="w-full p-3 neo-input bg-blue-100 text-lg">
            </div>

            <div>
                <label class="block font-bold mb-2 text-lg"><i class="bi bi-key"></i> Password</label>
                <input type="password" name="password" required class="w-full p-3 neo-input bg-pink-100 text-lg">
            </div>

            <button type="submit" class="w-full bg-blue-400 p-4 font-black text-xl uppercase tracking-widest neo-button mt-4 hover:bg-blue-500">
                Masuk
            </button>
        </form>

        <p class="mt-6 text-center font-bold">
            Belum punya akun? <a href="register.php" class="text-blue-700 underline hover:text-blue-900">Daftar di sini</a>
        </p>
    </div>
</div>

<?php include '../includes/footer.php'; ?>