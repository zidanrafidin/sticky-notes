<?php
// index.php

require 'includes/auth_check.php';
require 'config/database.php';

$user_id = $_SESSION['user_id'];
$search_keyword = isset($_GET['search']) ? trim($_GET['search']) : '';

$current_status = isset($_GET['status']) ? $_GET['status'] : 'aktif';
if ($current_status !== 'aktif' && $current_status !== 'arsip') {
    $current_status = 'aktif';
}

try {
    // --- BAGIAN BARU: MENGHITUNG STATISTIK ---
    // 1. Hitung Total Semua Catatan
    $stmt_total = $pdo->prepare("SELECT COUNT(*) FROM notes WHERE user_id = :user_id");
    $stmt_total->execute([':user_id' => $user_id]);
    $total_notes = $stmt_total->fetchColumn(); // Mengambil 1 nilai kolom saja (angkanya)

    // 2. Hitung Total Catatan Aktif
    $stmt_aktif = $pdo->prepare("SELECT COUNT(*) FROM notes WHERE user_id = :user_id AND status = 'aktif'");
    $stmt_aktif->execute([':user_id' => $user_id]);
    $total_aktif = $stmt_aktif->fetchColumn();

    // 3. Hitung Total Catatan Arsip
    $stmt_arsip = $pdo->prepare("SELECT COUNT(*) FROM notes WHERE user_id = :user_id AND status = 'arsip'");
    $stmt_arsip->execute([':user_id' => $user_id]);
    $total_arsip = $stmt_arsip->fetchColumn();
    // -----------------------------------------

    // Logika Pencarian dan Filter Status (Sama seperti sebelumnya)
    if (!empty($search_keyword)) {
        $sql = "SELECT * FROM notes 
                WHERE user_id = :user_id 
                AND status = :status 
                AND title ILIKE :search 
                ORDER BY updated_at DESC";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':user_id' => $user_id,
            ':status'  => $current_status,
            ':search'  => '%' . $search_keyword . '%'
        ]);
    } else {
        $sql = "SELECT * FROM notes WHERE user_id = :user_id AND status = :status ORDER BY updated_at DESC";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':user_id' => $user_id,
            ':status'  => $current_status
        ]);
    }
    
    $notes = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    $notes = [];
    $total_notes = $total_aktif = $total_arsip = 0;
    $_SESSION['error'] = "Gagal mengambil data.";
}

include 'includes/header.php'; 
?>

<div class="p-6 max-w-6xl mx-auto min-h-screen flex flex-col">
    
    <header class="bg-white neo-box p-5 mb-8 flex flex-col md:flex-row justify-between items-center gap-4">
        <h1 class="text-3xl font-black uppercase tracking-wider flex items-center gap-2">
            <i class="bi bi-sticky text-yellow-400" style="-webkit-text-stroke: 2px black;"></i> 
            Sticky Notes
        </h1>
        
        <div class="flex items-center gap-6">
            <div class="font-bold text-xl bg-blue-100 px-4 py-2 neo-box">
                <i class="bi bi-person-circle"></i> <?php echo htmlspecialchars($_SESSION['username']); ?>
            </div>
            
            <a href="auth/logout.php" class="bg-red-400 px-5 py-2 font-black uppercase neo-button hover:bg-red-500">
                <i class="bi bi-box-arrow-right"></i> Logout
            </a>
        </div>
    </header>

    <?php if(isset($_SESSION['success'])): ?>
        <div class="bg-green-400 border-4 border-black p-4 mb-6 font-bold text-lg flex items-center gap-2">
            <i class="bi bi-check-circle-fill text-xl"></i> <?php echo $_SESSION['success']; ?>
        </div>
        <?php unset($_SESSION['success']); ?>
    <?php endif; ?>

    <?php if(isset($_SESSION['error'])): ?>
        <div class="bg-red-400 border-4 border-black p-4 mb-6 font-bold text-lg flex items-center gap-2">
            <i class="bi bi-exclamation-triangle-fill text-xl"></i> <?php echo $_SESSION['error']; ?>
        </div>
        <?php unset($_SESSION['error']); ?>
    <?php endif; ?>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <div class="bg-blue-300 p-6 neo-box flex items-center gap-4">
            <div class="bg-white border-4 border-black p-3 text-3xl">
                <i class="bi bi-journal-album"></i>
            </div>
            <div>
                <p class="font-black uppercase tracking-widest text-sm">Total Catatan</p>
                <p class="text-4xl font-black"><?php echo $total_notes; ?></p>
            </div>
        </div>

        <div class="bg-yellow-300 p-6 neo-box flex items-center gap-4">
            <div class="bg-white border-4 border-black p-3 text-3xl">
                <i class="bi bi-journal-text"></i>
            </div>
            <div>
                <p class="font-black uppercase tracking-widest text-sm">Catatan Aktif</p>
                <p class="text-4xl font-black"><?php echo $total_aktif; ?></p>
            </div>
        </div>

        <div class="bg-purple-300 p-6 neo-box flex items-center gap-4">
            <div class="bg-white border-4 border-black p-3 text-3xl">
                <i class="bi bi-archive-fill"></i>
            </div>
            <div>
                <p class="font-black uppercase tracking-widest text-sm">Catatan Arsip</p>
                <p class="text-4xl font-black"><?php echo $total_arsip; ?></p>
            </div>
        </div>
    </div>
    <div class="flex flex-col md:flex-row justify-between items-center mb-6 gap-4">
        <form action="" method="GET" class="w-full md:w-1/2 flex gap-2">
            <input type="hidden" name="status" value="<?php echo htmlspecialchars($current_status); ?>">
            <input type="text" name="search" placeholder="Cari di catatan <?php echo $current_status; ?>..." 
                   value="<?php echo htmlspecialchars($search_keyword); ?>"
                   class="w-full p-3 neo-input bg-white text-lg font-bold">
            <button type="submit" class="bg-blue-400 px-6 font-black neo-button hover:bg-blue-500">
                <i class="bi bi-search"></i>
            </button>
            <?php if(!empty($search_keyword)): ?>
                <a href="index.php?status=<?php echo htmlspecialchars($current_status); ?>" class="bg-gray-300 px-4 flex items-center font-black neo-button hover:bg-gray-400">
                    <i class="bi bi-x-lg"></i>
                </a>
            <?php endif; ?>
        </form>

        <a href="notes/create.php" class="w-full md:w-auto bg-green-400 px-6 py-3 font-black uppercase tracking-widest neo-button hover:bg-green-500 text-center">
            <i class="bi bi-plus-lg text-xl"></i> Buat Catatan
        </a>
    </div>

    <div class="flex gap-4 mb-6 border-b-4 border-black pb-4 px-2 pt-2 overflow-x-auto">
        <a href="index.php?status=aktif" class="px-6 py-3 font-black uppercase tracking-wider <?php echo $current_status == 'aktif' ? 'bg-yellow-300 neo-box scale-105' : 'bg-white border-4 border-black hover:bg-gray-100'; ?>">
            <i class="bi bi-journal-text"></i> Catatan Aktif
        </a>
        <a href="index.php?status=arsip" class="px-6 py-3 font-black uppercase tracking-wider <?php echo $current_status == 'arsip' ? 'bg-purple-300 neo-box scale-105' : 'bg-white border-4 border-black hover:bg-gray-100'; ?>">
            <i class="bi bi-archive-fill"></i> Arsip
        </a>
    </div>

    <main class="flex-grow">
        <?php if (count($notes) > 0): ?>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <?php foreach ($notes as $note): ?>
                    <div class="<?php echo $note['status'] == 'arsip' ? 'bg-gray-200' : 'bg-white'; ?> p-5 neo-box flex flex-col h-64 relative group hover:-translate-y-1 transition-transform">
                        <div class="flex justify-between items-start border-b-4 border-black pb-2 mb-3">
                            <h3 class="font-black text-xl truncate pr-2" title="<?php echo htmlspecialchars($note['title']); ?>">
                                <?php echo htmlspecialchars($note['title']); ?>
                            </h3>
                            <span class="<?php echo $note['status'] == 'aktif' ? 'bg-yellow-200' : 'bg-purple-300'; ?> border-2 border-black text-xs font-bold px-2 py-1 uppercase">
                                <?php echo htmlspecialchars($note['status']); ?>
                            </span>
                        </div>
                        
                        <div class="font-bold flex-grow overflow-hidden text-gray-800 opacity-90">
                            <?php echo nl2br(htmlspecialchars($note['content'])); ?>
                        </div>
                        
                        <div class="mt-4 pt-3 border-t-4 border-black flex justify-between items-center text-sm font-bold">
                            <span><i class="bi bi-clock"></i> <?php echo date('d M Y, H:i', strtotime($note['updated_at'])); ?></span>
                            
                            <div class="flex gap-2">
                                <a href="notes/archive.php?id=<?php echo $note['id']; ?>" class="bg-purple-300 p-2 neo-button hover:bg-purple-400" title="<?php echo $note['status'] == 'aktif' ? 'Arsipkan' : 'Aktifkan Kembali'; ?>">
                                    <i class="bi <?php echo $note['status'] == 'aktif' ? 'bi-archive-fill' : 'bi-arrow-up-circle-fill'; ?>"></i>
                                </a>

                                <a href="notes/edit.php?id=<?php echo $note['id']; ?>" class="bg-yellow-300 p-2 neo-button hover:bg-yellow-400" title="Edit">
                                    <i class="bi bi-pencil-square"></i>
                                </a>
                                <a href="notes/delete.php?id=<?php echo $note['id']; ?>" onclick="return confirm('Yakin ingin menghapus permanen?');" class="bg-red-400 p-2 neo-button hover:bg-red-500" title="Hapus">
                                    <i class="bi bi-trash-fill"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="bg-gray-100 p-8 neo-box text-center">
                <i class="bi bi-inboxes text-5xl text-gray-400 mb-4 inline-block"></i>
                <h3 class="text-2xl font-black mb-2">Tidak ada catatan <?php echo $current_status; ?>.</h3>
            </div>
        <?php endif; ?>
    </main>

</div>

<?php include 'includes/footer.php'; ?>