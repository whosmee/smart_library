<?php
require_once '../../includes/auth_check.php';
require_once __DIR__ . '/../../config/database.php';
include __DIR__ . '/../../includes/header.php';

// 1. Cek Role: Hanya Siswa yang boleh akses form ini
if ($_SESSION['role'] !== 'siswa') {
    header("Location: ../dashboard/");
    exit();
}

// 2. Ambil ID Buku dari URL (contoh: add.php?book_id=1)
$book_id = isset($_GET['book_id']) ? intval($_GET['book_id']) : 0;

// 3. Query Database: Mengambil data lengkap termasuk kode_buku dan nama_kategori
// PENTING: Pastikan query ini mengambil kolom 'kode_buku'
$query = "SELECT b.id, b.kode_buku, b.judul, b.stok, k.nama_kategori 
          FROM buku b 
          LEFT JOIN kategori k ON b.kategori_id = k.id 
          WHERE b.id = '$book_id'";

$result = mysqli_query($koneksi, $query);
$book = mysqli_fetch_assoc($result);

// Jika buku tidak ditemukan
if (!$book) {
    echo "<script>alert('Buku tidak ditemukan!'); window.location.href='../books/';</script>";
    exit();
}

// Set default tanggal jatuh tempo (7 hari dari sekarang)
$default_due = date('Y-m-d', strtotime('+7 days'));
?>

<!-- Container Form -->
<div class="max-w-lg mx-auto mt-10 fade-in">
    
    <!-- Header Form -->
    <div class="mb-6 flex items-center gap-3">
        <h2 class="text-2xl font-bold text-slate-800">Form Peminjaman</h2>
    </div>

    <!-- Kartu Form -->
    <div class="bg-white p-6 rounded-xl shadow-lg border border-slate-200">
        <form method="POST" action="borrow.php">
            
            <input type="hidden" name="book_id" value="<?php echo $book['id']; ?>">

            <!-- ========================================= -->
            <!-- BAGIAN ID BUKU (YANG DITAMBAHKAN)         -->
            <!-- ========================================= -->
            <div class="mb-4">
                <label class="block text-sm font-medium text-slate-700 mb-1">ID / Kode Buku</label>
                <div class="flex items-center">
                    <!-- Menampilkan kode_buku jika ada, jika tidak tampilkan ID numerik -->
                    <div class="bg-slate-100 border border-slate-300 text-slate-800 font-mono font-bold px-4 py-2.5 rounded-lg w-full flex items-center justify-between">
                        <span>
                            <?php 
                                // Logika: Jika kode_buku ada dan tidak kosong, tampilkan kode_buku. 
                                // Jika kosong, tampilkan 'BK-' diikuti ID.
                                echo !empty($book['kode_buku']) ? htmlspecialchars($book['kode_buku']) : 'BK-' . str_pad($book['id'], 3, '0', STR_PAD_LEFT); 
                            ?>
                        </span>
                        <i class="fas fa-barcode text-slate-400 ml-2"></i>
                    </div>
                </div>
            </div>

            <!-- Judul Buku -->
            <div class="mb-4">
                <label class="block text-sm font-medium text-slate-700 mb-1">Judul Buku</label>
                <input type="text" value="<?php echo htmlspecialchars($book['judul']); ?>" readonly 
                       class="w-full bg-slate-50 border border-slate-200 text-slate-600 px-4 py-2.5 rounded-lg focus:outline-none cursor-not-allowed">
            </div>

            <!-- Kategori -->
            <div class="mb-4">
                <label class="block text-sm font-medium text-slate-700 mb-1">Kategori</label>
                <input type="text" value="<?php echo htmlspecialchars($book['nama_kategori'] ?? 'Umum'); ?>" readonly 
                       class="w-full bg-slate-50 border border-slate-200 text-slate-600 px-4 py-2.5 rounded-lg focus:outline-none cursor-not-allowed">
            </div>

            <!-- Stok & Jumlah -->
            <div class="grid grid-cols-2 gap-4 mb-4">
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Stok Tersedia</label>
                    <div class="text-green-600 font-bold text-lg bg-green-50 px-4 py-2.5 rounded-lg border border-green-100">
                        <?php echo $book['stok']; ?>
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Jumlah Pinjam</label>
                    <input type="number" name="jumlah" value="1" min="1" max="<?php echo $book['stok']; ?>" required 
                           class="w-full border border-slate-300 focus:ring-2 focus:ring-primary focus:border-primary rounded-lg px-3 py-2.5 text-center font-bold">
                </div>
            </div>

            <!-- Tanggal Pengembalian -->
            <div class="mb-6">
                <label class="block text-sm font-medium text-slate-700 mb-1">Tanggal Jatuh Tempo</label>
                <input type="date" name="tanggal_jatuh_tempo" value="<?php echo $default_due; ?>" required 
                       class="w-full border border-slate-300 focus:ring-2 focus:ring-primary focus:border-primary rounded-lg px-3 py-2.5">
                <p class="text-xs text-slate-400 mt-1">*Buku harus dikembalikan sebelum tanggal ini</p>
            </div>

            <!-- Tombol Aksi -->
            <div class="flex gap-3 justify-end pt-4 border-t border-slate-100">
                <a href="../books/" class="px-5 py-2.5 bg-slate-200 text-slate-600 font-medium rounded-lg hover:bg-slate-300 transition">
                    Batal
                </a>
                <button type="submit" class="px-6 py-2.5 bg-green-600 text-white font-bold rounded-lg hover:bg-green-700 transition shadow-md transform hover:-translate-y-1">
                    <i class="fas fa-check mr-2"></i> Pinjam
                </button>
            </div>

        </form>
    </div>
</div>

<?php include __DIR__ . '/../../includes/footer.php'; ?>