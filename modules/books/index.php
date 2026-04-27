<?php
require_once '../../includes/auth_check.php';
include '../../includes/header.php';

$role = $_SESSION['role'];
$books = mysqli_query($koneksi, "SELECT b.*, k.nama_kategori FROM buku b LEFT JOIN kategori k ON b.kategori_id=k.id");
?>

<div class="flex justify-between items-center mb-6">
    <h1 class="text-2xl font-bold">Katalog Buku</h1>
    <?php if ($role === 'admin'): ?>
        <a href="add.php" class="bg-primary text-white px-4 py-2 rounded hover:bg-blue-700">+ Tambah Buku</a>
    <?php endif; ?>
</div>

<div class="bg-white rounded-lg shadow-sm overflow-hidden">
    <table class="w-full text-sm text-left text-slate-600">
        <thead class="bg-slate-50 text-xs uppercase text-slate-500">
            <tr>
                <th class="px-4 py-3">Cover</th>
                <th class="px-4 py-3">Judul / Penulis</th>
                <th class="px-4 py-3">Kategori</th>
                <th class="px-4 py-3">Stok</th>
                <th class="px-4 py-3 text-center">Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php while($b = mysqli_fetch_assoc($books)): ?>
            <tr class="border-b hover:bg-slate-50">
                <td class="px-4 py-3">
                    <img src="<?php echo $b['cover']; ?>" class="w-10 h-14 object-cover rounded">
                </td>
                <td class="px-4 py-3">
                    <div class="font-bold text-slate-800"><?php echo $b['judul']; ?></div>
                    <div class="text-xs text-slate-400"><?php echo $b['penulis']; ?></div>
                </td>
                <td class="px-4 py-3">
                    <span class="bg-blue-50 text-blue-700 px-2 py-1 rounded text-xs">
                        <?php echo $b['nama_kategori'] ?: 'Umum'; ?>
                    </span>
                </td>
                <td class="px-4 py-3 font-bold"><?php echo $b['stok']; ?></td>
                <td class="px-4 py-3 text-center">
                    <?php if ($role === 'siswa'): ?>
                        <?php if ($b['stok'] > 0): ?>
                            <button 
                                onclick="openModal('<?php echo $b['id']; ?>','<?php echo addslashes($b['judul']); ?>','<?php echo addslashes($b['nama_kategori']); ?>')" 
                                class="bg-green-500 text-white px-3 py-1 rounded text-xs hover:bg-green-600">
                                Pinjam
                            </button>
                        <?php else: ?>
                            <span class="text-xs text-slate-400">Habis</span>
                        <?php endif; ?>
                    <?php else: ?>
                        <a href="edit.php?id=<?php echo $b['id']; ?>" class="text-blue-500 hover:underline">Edit</a> | 
                        <a href="delete.php?id=<?php echo $b['id']; ?>" class="text-red-500 hover:underline">Hapus</a>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

<!-- MODAL PINJAM -->
<div id="modalPinjam" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">
    <div class="bg-white p-6 rounded-lg w-96 shadow-lg">
        <h2 class="text-lg font-bold mb-4">Form Peminjaman</h2>

        <form action="../borrowings/borrow.php" method="POST">
            <input type="hidden" name="id_buku" id="id_buku">
            <input type="hidden" name="judul" id="judul">
            <input type="hidden" name="kategori" id="kategori">

            <div class="mb-3">
                <label class="text-sm">Judul Buku</label>
                <input type="text" id="judul_tampil" class="w-full border p-2 rounded bg-gray-100" readonly>
            </div>

            <div class="mb-3">
                <label class="text-sm">Kategori</label>
                <input type="text" id="kategori_tampil" class="w-full border p-2 rounded bg-gray-100" readonly>
            </div>

            <div class="mb-3">
                <label class="text-sm">Jumlah</label>
                <input type="number" name="jumlah" min="1" required class="w-full border p-2 rounded">
            </div>

            <div class="mb-3">
                <label class="text-sm">Tanggal Pengembalian</label>
                <input type="date" name="tanggal_kembali" required class="w-full border p-2 rounded">
            </div>

            <div class="flex justify-end gap-2 mt-4">
                <button type="button" onclick="closeModal()" class="px-3 py-1 bg-gray-400 text-white rounded">Batal</button>
                <button type="submit" class="px-3 py-1 bg-green-500 text-white rounded">Pinjam</button>
            </div>
        </form>
    </div>
</div>

<script>
function openModal(id, judul, kategori) {
    document.getElementById('modalPinjam').classList.remove('hidden');
    document.getElementById('modalPinjam').classList.add('flex');

    document.getElementById('id_buku').value = id;
    document.getElementById('judul').value = judul;
    document.getElementById('kategori').value = kategori;

    document.getElementById('judul_tampil').value = judul;
    document.getElementById('kategori_tampil').value = kategori;
}

function closeModal() {
    document.getElementById('modalPinjam').classList.add('hidden');
    document.getElementById('modalPinjam').classList.remove('flex');
}
</script>

<?php include '../../includes/footer.php'; ?>