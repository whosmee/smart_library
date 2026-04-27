<?php
require_once '../../includes/auth_check.php';
require_once __DIR__ . '/../../config/database.php';
include __DIR__ . '/../../includes/header.php';

// Cek apakah user adalah siswa
if ($_SESSION['role'] !== 'siswa') {
    header("Location: ../dashboard/");
    exit();
}

// Ambil ID buku dari URL
$book_id = isset($_GET['book_id']) ? intval($_GET['book_id']) : 0;

// Query detail buku beserta kategori
$book_query = "SELECT b.*, k.nama_kategori 
               FROM buku b 
               LEFT JOIN kategori k ON b.kategori_id = k.id 
               WHERE b.id = '$book_id'";
$book = mysqli_fetch_assoc(mysqli_query($koneksi, $book_query));

// Jika buku tidak ditemukan
if (!$book) {
    echo "<script>alert('Buku tidak ditemukan!'); window.location.href='../books/';</script>";
    exit();
}

// Set default tanggal jatuh tempo (7 hari dari hari ini)
$default_due = date('Y-m-d', strtotime('+7 days'));
?>

<!-- Container Utama -->
<div class="max-w-xl mx-auto mt-8 fade-in">
    
    <!-- Kartu Form -->
    <div class="bg-white rounded-xl shadow-lg overflow-hidden">
        
        <!-- Header Form -->
        <div class="bg-primary p-5 text-white flex justify-between items-center">
            <h2 class="text-lg font-bold"><i class="fas fa-book-reader mr-2"></i> Form Peminjaman</h2>
            <a href="../books/" class="text-white/80 hover:text-white text-sm">
                <i class="fas fa-times"></i>
            </a>
        </div>
        
        <!-- Isi Form -->
        <div class="p-6 space-y-5">
            <form method="POST" action="borrow.php">
                <input type="hidden" name="book_id" value="<?php echo $book['id']; ?>">

                <!-- 1. ID BUKU (Field Baru) -->
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">ID Buku</label>
                    <div class="bg-slate-100 border border-slate-200 text-slate-500 px-4 py-2.5 rounded-lg flex items-center">
                        <!-- Menampilkan Kode Buku jika ada, jika tidak menampilkan ID -->
                        <span class="font-mono font-bold text-primary">
                            <?php echo htmlspecialchars($book['kode_buku'] ? $book['kode_buku'] : 'BK-' . str_pad($book['id'], 3, '0', STR_PAD_LEFT)); ?>
                        </span>
                    </div>
                </div>

                <!-- 2. Judul Buku -->
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Judul Buku</label>
                    <input type="text" value="<?php echo htmlspecialchars($book['judul']); ?>" readonly class="w-full bg-slate-50 border border-slate-200 text-slate-800 px-4 py-2.5 rounded-lg font-medium">
                </div>

                <!-- 3. Kategori -->
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Kategori</label>
                    <input type="text" value="<?php echo htmlspecialchars($book['nama_kategori'] ?? 'Umum'); ?>" readonly class="w-full bg-slate-50 border border-slate-200 text-slate-800 px-4 py-2.5 rounded-lg">
                </div>

                <!-- 4. Stok Tersedia (Info Penting) -->
                <div class="flex gap-4">
                    <div class="w-1/2">
                        <label class="block text-sm font-medium text-slate-700 mb-1">Stok Tersedia</label>
                        <div class="text-green-600 font-bold text-lg px-2"><?php echo $book['stok']; ?></div>
                    </div>
                    
                    <!-- 5. Jumlah Pinjam -->
                    <div class="w-1/2">
                        <label class="block text-sm font-medium text-slate-700 mb-1">Jumlah</label>
                        <input type="number" name="jumlah" value="1" min="1" max="<?php echo $book['stok']; ?>" required 
                               class="w-full border border-slate-300 focus:ring-2 focus:ring-primary focus:border-primary rounded-lg px-3 py-2 text-center">
                    </div>
                </div>

                <!-- 6. Tanggal Pengembalian -->
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Tanggal Jatuh Tempo (Pengembalian)</label>
                    <input type="date" name="tanggal_jatuh_tempo" value="<?php echo $default_due; ?>" required 
                           class="w-full border border-slate-300 focus:ring-2 focus:ring-primary focus:border-primary rounded-lg px-3 py-2.5">
                    <p class="text-xs text-slate-400 mt-1">*Buku harus dikembalikan sebelum tanggal ini</p>
                </div>

                <!-- Tombol Aksi -->
                <div class="flex gap-3 mt-8 pt-4 border-t">
                    <a href="../books/" class="flex-1 px-4 py-2.5 bg-slate-200 text-slate-700 font-medium rounded-lg hover:bg-slate-300 transition text-center">
                        Batal
                    </a>
                    <button type="submit" class="flex-1 px-4 py-2.5 bg-green-600 text-white font-medium rounded-lg hover:bg-green-700 transition shadow-md">
                        <i class="fas fa-check mr-1"></i> Pinjam Buku
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../../includes/footer.php'; ?>