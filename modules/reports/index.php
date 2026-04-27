<?php
// 1. Proteksi Halaman: Hanya Admin yang bisa mengakses
require_once '../../includes/auth_check.php';
include '../../includes/header.php';

// Validasi Role
if ($_SESSION['role'] !== 'admin' && $_SESSION['role'] !== 'superadmin') {
    header("Location: ../dashboard/");
    exit();
}

// 2. Koneksi Database & Query Statistik Ringkasan
$totalBooks = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as total FROM buku"))['total'];
$totalBorrow = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as total FROM peminjaman"))['total'];
$totalActiveBorrow = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as total FROM peminjaman WHERE status='dipinjam'"))['total'];
$revenueData = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COALESCE(SUM(total_harga), 0) as total FROM ebook_transactions"));
$totalRevenue = $revenueData['total'];
?>

<div class="max-w-7xl mx-auto fade-in">
    <!-- Header Laporan -->
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-8">
        <div>
            <h1 class="text-2xl font-bold text-slate-800">Laporan Perpustakaan</h1>
            <p class="text-slate-500 mt-1">Ringkasan data koleksi, peminjaman, dan transaksi.</p>
        </div>
        <button onclick="window.print()" class="mt-4 md:mt-0 bg-slate-100 hover:bg-slate-200 text-slate-700 px-4 py-2 rounded-lg transition flex items-center gap-2">
            <i class="fas fa-print"></i> Cetak Ringkasan
        </button>
    </div>

    <!-- Grid Menu Laporan -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        
        <!-- Card 1: Laporan Data Buku -->
        <a href="books.php" class="group bg-white rounded-xl shadow-sm border border-slate-100 hover:shadow-md transition p-6 flex items-start gap-4">
            <div class="w-12 h-12 bg-blue-100 text-blue-600 rounded-lg flex items-center justify-center text-xl group-hover:scale-110 transition">
                <i class="fas fa-book"></i>
            </div>
            <div class="flex-1">
                <h3 class="font-bold text-lg text-slate-800">Laporan Data Buku</h3>
                <p class="text-sm text-slate-500 mb-2">Ringkasan koleksi dan stok.</p>
                <div class="text-2xl font-bold text-blue-600"><?php echo number_format($totalBooks, 0, ',', '.'); ?> <span class="text-sm font-normal text-slate-400">Judul</span></div>
            </div>
            <div class="text-slate-300 group-hover:text-blue-600 transition mt-1">
                <i class="fas fa-chevron-right"></i>
            </div>
        </a>

        <!-- Card 2: Laporan Peminjaman -->
        <a href="borrowings.php" class="group bg-white rounded-xl shadow-sm border border-slate-100 hover:shadow-md transition p-6 flex items-start gap-4">
            <div class="w-12 h-12 bg-orange-100 text-orange-600 rounded-lg flex items-center justify-center text-xl group-hover:scale-110 transition">
                <i class="fas fa-exchange-alt"></i>
            </div>
            <div class="flex-1">
                <h3 class="font-bold text-lg text-slate-800">Laporan Peminjaman</h3>
                <p class="text-sm text-slate-500 mb-2">Riwayat aktivitas peminjaman.</p>
                <div class="text-2xl font-bold text-orange-600"><?php echo number_format($totalBorrow, 0, ',', '.'); ?> <span class="text-sm font-normal text-slate-400">Transaksi</span></div>
                <p class="text-xs text-orange-500 mt-1 font-medium"><?php echo number_format($totalActiveBorrow, 0, ',', '.'); ?> masih dipinjam</p>
            </div>
            <div class="text-slate-300 group-hover:text-orange-600 transition mt-1">
                <i class="fas fa-chevron-right"></i>
            </div>
        </a>

        <!-- Card 3: Laporan Transaksi Ebook -->
        <a href="ebook_transactions.php" class="group bg-white rounded-xl shadow-sm border border-slate-100 hover:shadow-md transition p-6 flex items-start gap-4">
            <div class="w-12 h-12 bg-green-100 text-green-600 rounded-lg flex items-center justify-center text-xl group-hover:scale-110 transition">
                <i class="fas fa-money-bill-wave"></i>
            </div>
            <div class="flex-1">
                <h3 class="font-bold text-lg text-slate-800">Laporan Transaksi Ebook</h3>
                <p class="text-sm text-slate-500 mb-2">Pendapatan dan penjualan ebook.</p>
                <div class="text-2xl font-bold text-green-600">Rp <?php echo number_format($totalRevenue, 0, ',', '.'); ?></div>
                <p class="text-xs text-green-500 mt-1 font-medium">Total Pendapatan</p>
            </div>
            <div class="text-slate-300 group-hover:text-green-600 transition mt-1">
                <i class="fas fa-chevron-right"></i>
            </div>
        </a>
    </div>

    <!-- Bagian Bawah: Panduan / Info Tambahan -->
    <div class="bg-blue-50 border border-blue-200 rounded-xl p-6 text-blue-800">
        <h3 class="font-bold mb-2"><i class="fas fa-info-circle mr-2"></i>Informasi Laporan</h3>
        <p class="text-sm">
            Klik pada salah satu kartu di atas untuk melihat detail lengkap masing-masing laporan. 
            Pada halaman detail laporan, Anda dapat memfilter data berdasarkan tanggal dan mencetak laporan dalam format PDF.
            Data yang ditampilkan adalah data <strong>real-time</strong> dari database.
        </p>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>