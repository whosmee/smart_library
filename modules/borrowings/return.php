<?php
require_once '../../includes/auth_check.php';
require_once '../../config/database.php';

if ($_SESSION['role'] !== 'admin') {
    header("Location: ../dashboard/");
    exit();
}

$peminjaman_id = $_GET['id'];

// Ambil data buku
$data = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT buku_id FROM peminjaman WHERE id='$peminjaman_id'"));
$buku_id = $data['buku_id'];

// Update status jadi dikembalikan
mysqli_query($koneksi, "UPDATE peminjaman SET status='dikembalikan', tanggal_kembali=NOW() WHERE id='$peminjaman_id'");

// Kembalikan Stok Buku
mysqli_query($koneksi, "UPDATE buku SET stok = stok + 1 WHERE id='$buku_id'");

echo "<script>alert('Buku berhasil dikembalikan!'); window.location.href='index.php';</script>";
?>