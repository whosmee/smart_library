<?php
require_once '../../includes/auth_check.php';
require_once __DIR__ . '/../../config/database.php';
include __DIR__ . '/../../includes/header.php';

$role = $_SESSION['role'];

// Query diperbaiki: Menghapus filter 'status' karena kolom tidak ada di database
$query = "SELECT * FROM ebook ORDER BY id DESC";
$result = mysqli_query($koneksi, $query);
?>

<div class="max-w-7xl mx-auto fade-in">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-slate-800">Katalog Ebook Digital</h1>
    </div>

    <!-- Grid Layout untuk Ebook -->
    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
        <?php while ($ebook = mysqli_fetch_assoc($result)): ?>
            <div class="bg-white rounded-xl shadow-sm border border-slate-100 overflow-hidden hover:shadow-md transition">
                <!-- Gambar Cover -->
                <div class="h-48 bg-slate-200 flex items-center justify-center overflow-hidden">
                    <img src="<?php echo htmlspecialchars($ebook['cover'] ?: 'https://placehold.co/300x400?text=No+Cover'); ?>" 
                         class="w-full h-full object-cover" alt="Cover">
                </div>
                
                <!-- Detail Buku -->
                <div class="p-4">
                    <h3 class="font-bold text-lg text-slate-800 truncate"><?php echo htmlspecialchars($ebook['judul']); ?></h3>
                    <p class="text-xs text-slate-500 mb-3">Oleh: <?php echo htmlspecialchars($ebook['penulis']); ?></p>
                    
                    <div class="flex items-center justify-between mt-4">
                        <span class="text-blue-600 font-bold">Rp <?php echo number_format($ebook['harga'], 0, ',', '.'); ?></span>
                        
                        <!-- TOMBOL BELI (Hanya muncul untuk siswa) -->
                        <?php if ($role === 'siswa'): ?>
                            <a href="buy.php?id=<?php echo $ebook['id']; ?>" 
                               class="bg-green-500 hover:bg-green-600 text-white px-4 py-1.5 rounded-lg text-sm font-medium transition">
                                Beli
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        <?php endwhile; ?>
        
        <?php if(mysqli_num_rows($result) == 0): ?>
            <div class="col-span-full text-center py-10">
                <p class="text-slate-500">Belum ada ebook yang tersedia.</p>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include __DIR__ . '/../../includes/footer.php'; ?>