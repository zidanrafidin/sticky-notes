<?php
// notes/edit.php

// 1. Panggil Satpam dan Koneksi
require '../includes/auth_check.php';
require '../config/database.php';

// 2. Cek apakah ada parameter 'id' di URL (misal: edit.php?id=1)
if (!isset($_GET['id']) || empty($_GET['id'])) {
    $_SESSION['error'] = "Catatan tidak ditemukan!";
    header("Location: ../index.php");
    exit;
}

$note_id = $_GET['id'];
$user_id = $_SESSION['user_id'];

try {
    // 3. Ambil data catatan dari database
    // KEAMANAN: Pastikan kita hanya mengambil catatan berdasarkan id AND user_id
    $stmt = $pdo->prepare("SELECT * FROM notes WHERE id = :id AND user_id = :user_id");
    $stmt->execute([
        ':id' => $note_id,
        ':user_id' => $user_id
    ]);
    
    $note = $stmt->fetch(PDO::FETCH_ASSOC);

    // 4. Jika catatan tidak ditemukan (atau bukan milik user ini)
    if (!$note) {
        $_SESSION['error'] = "Anda tidak berhak mengedit catatan ini atau catatan tidak ada.";
        header("Location: ../index.php");
        exit;
    }

} catch (PDOException $e) {
    $_SESSION['error'] = "Terjadi kesalahan sistem.";
    header("Location: ../index.php");
    exit;
}

// Tampilkan Header
include '../includes/header.php'; 
?>

<div class="p-6 max-w-2xl mx-auto min-h-screen">
    
    <div class="mb-6">
        <a href="../index.php" class="bg-gray-300 px-4 py-2 font-black uppercase neo-button hover:bg-gray-400 inline-block">
            <i class="bi bi-arrow-left"></i> Batal / Kembali
        </a>
    </div>

    <div class="bg-white p-8 neo-box border-4 border-black">
        <h2 class="text-3xl font-black mb-6 uppercase tracking-wider border-b-4 border-black pb-2 flex items-center gap-2">
            <i class="bi bi-pencil-square text-yellow-500"></i> Edit Catatan
        </h2>

        <?php if(isset($_SESSION['error'])): ?>
            <div class="bg-red-400 border-4 border-black p-3 mb-6 font-bold">
                <i class="bi bi-exclamation-triangle-fill"></i> <?php echo $_SESSION['error']; ?>
            </div>
            <?php unset($_SESSION['error']); ?>
        <?php endif; ?>

        <form action="update.php" method="POST" class="space-y-6">
            
            <input type="hidden" name="id" value="<?php echo $note['id']; ?>">

            <div>
                <label class="block font-black mb-2 text-xl">Judul Catatan</label>
                <input type="text" name="title" required maxlength="150" 
                       value="<?php echo htmlspecialchars($note['title']); ?>"
                       class="w-full p-4 neo-input bg-yellow-100 text-lg font-bold">
            </div>

            <div>
                <label class="block font-black mb-2 text-xl">Isi Catatan</label>
                <textarea name="content" required rows="6" 
                          class="w-full p-4 neo-input bg-green-100 text-lg font-bold resize-y"><?php echo htmlspecialchars($note['content']); ?></textarea>
            </div>

            <button type="submit" class="w-full bg-yellow-400 p-4 font-black text-2xl uppercase tracking-widest neo-button hover:bg-yellow-500 flex justify-center items-center gap-2">
                <i class="bi bi-arrow-repeat"></i> Perbarui Catatan
            </button>
        </form>
    </div>
</div>

<?php include '../includes/footer.php'; ?>