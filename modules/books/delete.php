<?php
// 1. Sertakan Proteksi Halaman (Auth Check)
require_once '../../includes/auth_check.php';

// 2. Sertakan Koneksi Database
require_once '../../config/database.php';

// 3. Validasi Role Pengguna
// Sesuai proposal, hanya Admin yang dapat mengelola data buku
if ($_SESSION['role'] !== 'admin') {
    header("Location: ../dashboard/");
    exit();
}

// 4. Ambil ID Buku dari URL
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// 5. Proses Penghapusan
if ($id > 0) {
    // Cek apakah buku benar-benar ada di database
    $check_query = "SELECT id FROM buku WHERE id='$id'";
    $result = mysqli_query($koneksi, $check_query);

    if (mysqli_num_rows($result) > 0) {
        
        // PENTING: Menghapus Relasi Data
        // Sebelum menghapus buku, kita hapus juga riwayat peminjamannya 
        // agar tidak error di database (Foreign Key Constraint)
        mysqli_query($koneksi, "DELETE FROM peminjaman WHERE buku_id='$id'");

        // Query Hapus Buku
        $delete_query = "DELETE FROM buku WHERE id='$id'";

        if (mysqli_query($koneksi, $delete_query)) {
            // 6. Redirect Sukses
            // Parameter 'success=deleted' akan memicu notifikasi Toast di main.js
            header("Location: index.php?success=deleted");
        } else {
            // 7. Redirect Gagal (Database Error)
            header("Location: index.php?error=Gagal%20menghapus%20data%20dari%20database");
        }
    } else {
        // 8. Redirect Gagal (Data Tidak Ditemukan)
        header("Location: index.php?error=Buku%20tidak%20ditemukan");
    }
} else {
    // 9. Redirect Gagal (ID Tidak Valid)
    header("Location: index.php?error=ID%20buku%20tidak%20valid");
}

exit();
?>