<?php
require_once '../../includes/auth_check.php';
include '../../includes/header.php';

// Proteksi: Hanya admin yang bisa mengakses halaman edit
if ($_SESSION['role'] !== 'admin') {
    header("Location: ../dashboard/");
    exit();
}

// Ambil ID buku dari URL
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Query data buku berdasarkan ID
$book = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT * FROM buku WHERE id='$id'"));

// Jika buku tidak ditemukan, kembalikan ke halaman index
if (!$book) {
    echo "<script>alert('Buku tidak ditemukan!'); window.location.href='index.php';</script>";
    exit();
}

// Query data kategori untuk dropdown
$categories = mysqli_query($koneksi, "SELECT * FROM kategori");

// Proses Update Data
if (isset($_POST['update'])) {
    $judul = mysqli_real_escape_string($koneksi, $_POST['judul']);
    $penulis = mysqli_real_escape_string($koneksi, $_POST['penulis']);
    $stok = intval($_POST['stok']);
    $kategori = intval($_POST['kategori']);
    
    // Jalankan query update
    if (mysqli_query($koneksi, "UPDATE buku SET judul='$judul', penulis='$penulis', stok='$stok', kategori_id='$kategori' WHERE id='$id'")) {
        // Jika berhasil, redirect dengan pesan sukses
        header("Location: index.php?success=updated");
    } else {
        $error = "Gagal memperbarui data buku: " . mysqli_error($koneksi);
    }
}
?>
<!-- Konten Halaman Edit Buku -->
<h1 class="text-2xl font-bold mb-6 text-slate-800">Edit Buku</h1>

<div class="bg-white p-6 rounded-lg shadow-sm max-w-2xl fade-in">
    
    <!-- Tampilkan Error Jika Ada -->
    <?php if(isset($error)): ?>
        <div class="bg-red-50 border border-red-200 text-red-700 p-3 rounded mb-4">
            <?php echo $error; ?>
        </div>
    <?php endif; ?>

    <form method="POST" action="">
        <!-- Baris 1: Judul & Penulis -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
            <div>
                <label class="block text-sm font-medium mb-1 text-slate-600">Judul Buku</label>
                <input type="text" name="judul" value="<?php echo htmlspecialchars($book['judul']); ?>" 
                       class="w-full border border-slate-300 p-2 rounded focus:ring-2 focus:ring-primary focus:border-transparent outline-none transition" required>
            </div>
            <div>
                <label class="block text-sm font-medium mb-1 text-slate-600">Penulis</label>
                <input type="text" name="penulis" value="<?php echo htmlspecialchars($book['penulis']); ?>" 
                       class="w-full border border-slate-300 p-2 rounded focus:ring-2 focus:ring-primary focus:border-transparent outline-none transition" required>
            </div>
        </div>

        <!-- Baris 2: Kategori & Stok -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
            <div>
                <label class="block text-sm font-medium mb-1 text-slate-600">Kategori</label>
                <select name="kategori" class="w-full border border-slate-300 p-2 rounded focus:ring-2 focus:ring-primary focus:border-transparent outline-none transition bg-white">
                    <option value="">Pilih Kategori</option>
                    <?php while($k = mysqli_fetch_assoc($categories)): ?>
                        <option value="<?php echo $k['id']; ?>" <?php echo $book['kategori_id'] == $k['id'] ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($k['nama_kategori']); ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium mb-1 text-slate-600">Stok Buku</label>
                <input type="number" name="stok" value="<?php echo $book['stok']; ?>" 
                       class="w-full border border-slate-300 p-2 rounded focus:ring-2 focus:ring-primary focus:border-transparent outline-none transition" required min="0">
            </div>
            
        </div>
        <!-- Tombol Aksi -->
        <div class="flex gap-3 mt-6 pt-4 border-t border-slate-200">
            <button type="submit" name="update" class="bg-primary text-white px-5 py-2 rounded hover:bg-blue-700 transition shadow-md flex items-center gap-2">
                <i class="fas fa-save"></i> Simpan Perubahan
            </button>
            <a href="index.php" class="px-5 py-2 border border-slate-300 text-slate-600 rounded hover:bg-slate-50 transition flex items-center gap-2">
                <i class="fas fa-times"></i> Batal
            </a>
        </div>
    </form>
</div>

<?php include '../../includes/footer.php'; ?>