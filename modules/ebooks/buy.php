<?php
require_once '../../includes/auth_check.php';
require_once __DIR__ . '/../../config/database.php';

// Validasi Role
if ($_SESSION['role'] !== 'siswa') {
    header("Location: ../dashboard/");
    exit();
}

$user_id = $_SESSION['user_id'];
$ebook_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Ambil Data Ebook
$ebook = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT * FROM ebook WHERE id='$ebook_id'"));

if (!$ebook) {
    echo "<script>alert('Ebook tidak ditemukan!'); window.location.href='index.php';</script>";
    exit();
}

// Proses Pembelian
if (isset($_POST['confirm_buy'])) {
    // Cek apakah sudah pernah membeli
    $check = mysqli_query($koneksi, "SELECT id FROM ebook_transactions WHERE user_id='$user_id' AND ebook_id='$ebook_id'");
    
    if (mysqli_num_rows($check) > 0) {
        echo "<script>alert('Anda sudah memiliki ebook ini!'); window.location.href='index.php';</script>";
        exit();
    }

    // 1. Insert Transaksi ke Database
    $query = "INSERT INTO ebook_transactions (user_id, ebook_id, tanggal_beli, total_harga, status_pembayaran) 
              VALUES ('$user_id', '$ebook_id', CURDATE(), '{$ebook['harga']}', 'lunas')";
    
    if (mysqli_query($koneksi, $query)) {
        // 2. Notifikasi ke Admin (Abaikan jika tabel notifikasi error)
        $adminQuery = mysqli_query($koneksi, "SELECT id FROM users WHERE role='admin'");
        if ($adminQuery) {
            while ($admin = mysqli_fetch_assoc($adminQuery)) {
                $pesan = "Transaksi baru: " . $_SESSION['nama'] . " membeli ebook '" . addslashes($ebook['judul']) . "'";
                // Gunakan @ untuk suppress error jika tabel notifikasi belum ada
                @mysqli_query($koneksi, "INSERT INTO notifikasi (user_id, pesan, tipe, dibaca) VALUES ({$admin['id']}, '$pesan', 'success', 0)");
            }
        }
        
        // 3. Redirect Sukses
        echo "<script>alert('Pembelian berhasil! Terima kasih.'); window.location.href='index.php?success=purchased';</script>";
        exit();
    } else {
        // Jika Query Gagal, Tampilkan Error
        echo "<script>alert('Gagal transaksi: " . addslashes(mysqli_error($koneksi)) . "'); window.history.back();</script>";
        exit();
    }
}

// Jika bukan POST request, Tampilkan Halaman Detail
include __DIR__ . '/../../includes/header.php';
?>

<div class="max-w-3xl mx-auto fade-in">
    <a href="index.php" class="text-primary hover:underline mb-4 inline-block"><i class="fas fa-arrow-left mr-1"></i> Kembali ke Katalog</a>
    
    <div class="bg-white rounded-xl shadow-lg overflow-hidden border border-slate-100">
        <div class="flex flex-col md:flex-row">
            <div class="md:w-2/5 bg-slate-100 flex items-center justify-center p-8">
                <img src="<?php echo htmlspecialchars($ebook['cover']); ?>" class="w-48 h-64 object-cover rounded-lg shadow-md">
            </div>
            <div class="md:w-3/5 p-8 flex flex-col justify-between">
                <div>
                    <span class="bg-blue-100 text-blue-700 px-2 py-1 rounded text-xs font-semibold uppercase">Ebook Digital</span>
                    <h2 class="text-3xl font-bold text-slate-800 mt-4 mb-2"><?php echo htmlspecialchars($ebook['judul']); ?></h2>
                    <p class="text-slate-500 mb-6">Oleh: <span class="text-slate-700 font-medium"><?php echo htmlspecialchars($ebook['penulis']); ?></span></p>
                    <div class="border-t border-slate-200 pt-4 mb-6">
                        <p class="text-slate-400 text-sm mb-1">Harga</p>
                        <p class="text-4xl font-bold text-primary">Rp <?php echo number_format($ebook['harga'], 0, ',', '.'); ?></p>
                    </div>
                </div>
                
                <form method="POST">
                    <button type="submit" name="confirm_buy" class="w-full bg-primary hover:bg-blue-700 text-white font-bold py-3 rounded-lg shadow-lg transition flex items-center justify-center gap-2">
                        <i class="fas fa-shopping-cart"></i> Konfirmasi & Bayar
                    </button>
                    <p class="text-xs text-center text-slate-400 mt-3">* Transaksi tercatat otomatis di laporan admin</p>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../../includes/footer.php'; ?>