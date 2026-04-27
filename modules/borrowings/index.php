<?php
require_once '../../includes/auth_check.php';
include '../../includes/header.php';

$role = $_SESSION['role'];

// QUERY
if ($role === 'admin') {
    $query = "SELECT p.*, u.nama as siswa_nama, b.id AS id_buku_asli, b.judul
              FROM peminjaman p 
              JOIN users u ON p.user_id=u.id 
              JOIN buku b ON p.buku_id=b.id 
              ORDER BY p.id DESC";
} else {
    $query = "SELECT p.*, b.id AS id_buku_asli, b.judul
              FROM peminjaman p 
              JOIN buku b ON p.buku_id=b.id 
              WHERE p.user_id=" . $_SESSION['user_id'] . "
              ORDER BY p.id DESC";
}

$result = mysqli_query($koneksi, $query);
?>

<h1 class="text-2xl font-bold mb-6">
    <?php echo $role === 'admin' ? 'Data Peminjaman' : 'Riwayat Peminjaman Saya'; ?>
</h1>

<div class="bg-white rounded-lg shadow-sm overflow-hidden">
    <table class="w-full text-sm text-left text-slate-600">
        <thead class="bg-slate-50 text-xs uppercase text-slate-500">
            <tr>
                <?php if($role === 'admin'): ?>
                    <th class="px-4 py-3">Siswa</th>
                <?php endif; ?>

                <th class="px-4 py-3">ID Buku</th>
                <th class="px-4 py-3">Judul Buku</th>
                <th class="px-4 py-3">Tanggal Pinjam</th>
                <th class="px-4 py-3">Jatuh Tempo</th>
                <th class="px-4 py-3">Tanggal Kembali</th>
                <th class="px-4 py-3">Status</th>

                <?php if($role === 'admin'): ?>
                    <th class="px-4 py-3 text-center">Aksi</th>
                <?php endif; ?>
            </tr>
        </thead>

        <tbody>
            <?php while($row = mysqli_fetch_assoc($result)): ?>
            <tr class="border-b hover:bg-slate-50">

                <?php if($role === 'admin'): ?>
                    <td class="px-4 py-3 font-medium"><?= $row['siswa_nama']; ?></td>
                <?php endif; ?>

                <!-- ID BUKU -->
                <td class="px-4 py-3 font-bold text-blue-600">
                    <?= $row['id_buku_asli']; ?>
                </td>

                <td class="px-4 py-3"><?= $row['judul']; ?></td>
                <td class="px-4 py-3"><?= $row['tanggal_pinjam']; ?></td>
                <td class="px-4 py-3"><?= $row['tanggal_jatuh_tempo']; ?></td>

                <td class="px-4 py-3">
                    <?= $row['tanggal_kembali'] ? $row['tanggal_kembali'] : '-' ?>
                </td>

                <!-- STATUS -->
                <td class="px-4 py-3">
                    <?php if($row['status'] == 'dipinjam'): ?>
                        <span class="bg-red-100 text-red-700 px-2 py-1 rounded text-xs">Dipinjam</span>
                    <?php elseif($row['status'] == 'dikembalikan'): ?>
                        <span class="bg-green-100 text-green-700 px-2 py-1 rounded text-xs">Dikembalikan</span>
                    <?php else: ?>
                        <span class="bg-yellow-100 text-yellow-700 px-2 py-1 rounded text-xs">Terlambat</span>
                    <?php endif; ?>
                </td>

                <!-- AKSI ADMIN -->
                <?php if($role === 'admin'): ?>
                <td class="px-4 py-3 text-center">
                    <?php if($row['status'] == 'dipinjam'): ?>
                        <a href="return.php?id=<?= $row['id']; ?>" 
                           class="bg-green-500 text-white px-3 py-1 rounded text-xs hover:bg-green-600">
                           Selesai
                        </a>
                    <?php endif; ?>
                </td>
                <?php endif; ?>

            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

<?php include '../../includes/footer.php'; ?>