<?php
// notes/create.php

// Panggil Satpam, pastikan hanya user yang sudah login yang bisa membuat catatan
require '../includes/auth_check.php';

// Tampilkan Header
include '../includes/header.php'; 
?>

<div class="p-6 max-w-2xl mx-auto min-h-screen">
    
    <div class="mb-6">
        <a href="../index.php" class="bg-gray-300 px-4 py-2 font-black uppercase neo-button hover:bg-gray-400 inline-block">
            <i class="bi bi-arrow-left"></i> Kembali ke Dashboard
        </a>
    </div>

    <div class="bg-white p-8 neo-box">
        <h2 class="text-3xl font-black mb-6 uppercase tracking-wider border-b-4 border-black pb-2">
            <i class="bi bi-pencil-square"></i> Buat Catatan Baru
        </h2>

        <?php if(isset($_SESSION['error'])): ?>
            <div class="bg-red-400 border-4 border-black p-3 mb-6 font-bold">
                <i class="bi bi-exclamation-triangle-fill"></i> <?php echo $_SESSION['error']; ?>
            </div>
            <?php unset($_SESSION['error']); ?>
        <?php endif; ?>

        <form action="save.php" method="POST" class="space-y-6">
            <div>
                <label class="block font-black mb-2 text-xl">Judul Catatan</label>
                <input type="text" name="title" required maxlength="150" placeholder="Masukkan judul..." 
                       class="w-full p-4 neo-input bg-yellow-100 text-lg font-bold">
            </div>

            <div>
                <label class="block font-black mb-2 text-xl">Isi Catatan</label>
                <textarea name="content" required rows="6" placeholder="Tulis sesuatu yang penting..." 
                          class="w-full p-4 neo-input bg-green-100 text-lg font-bold resize-y"></textarea>
            </div>

            <button type="submit" class="w-full bg-blue-400 p-4 font-black text-2xl uppercase tracking-widest neo-button hover:bg-blue-500">
                <i class="bi bi-save-fill"></i> Simpan Catatan
            </button>
        </form>
    </div>
</div>

<?php include '../includes/footer.php'; ?>