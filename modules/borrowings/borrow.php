<?php
require_once '../../includes/auth_check.php';
require_once '../../config/database.php';

$user_id = $_SESSION['user_id'];

// Ambil dari form
$id_buku   = $_POST['id_buku'];
$judul     = $_POST['judul'];
$kategori  = $_POST['kategori'];
$jumlah    = $_POST['jumlah'];
$tanggal_tempo = $_POST['tanggal_kembali']; // tetap pakai nama ini di form

$tanggal_pinjam = date('Y-m-d');

// cek stok
$cek = mysqli_query($koneksi, "SELECT stok FROM buku WHERE id='$id_buku'");
$data = mysqli_fetch_assoc($cek);

if ($data && $data['stok'] >= $jumlah) {

    // simpan
    $query = "INSERT INTO peminjaman 
    (user_id, buku_id, id_buku, judul_buku, kategori, jumlah, tanggal_pinjam, tanggal_jatuh_tempo, status) 
    VALUES 
    ('$user_id','$id_buku','$id_buku','$judul','$kategori','$jumlah','$tanggal_pinjam','$tanggal_tempo','dipinjam')";

    if (mysqli_query($koneksi, $query)) {

        // kurangi stok
        mysqli_query($koneksi, "UPDATE buku SET stok = stok - $jumlah WHERE id='$id_buku'");

        echo "<script>alert('Peminjaman berhasil!'); window.location.href='index.php';</script>";
    } else {
        echo "<script>alert('Error: " . mysqli_error($koneksi) . "'); window.location.href='../books/';</script>";
    }

} else {
    echo "<script>alert('Stok tidak cukup!'); window.location.href='../books/';</script>";
}
?>