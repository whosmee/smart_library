<!-- Mobile Overlay -->
<div id="sidebar-overlay" class="fixed inset-0 bg-black/50 z-20 hidden md:hidden" onclick="toggleSidebar()"></div>

<aside id="sidebar" class="fixed top-0 left-0 z-30 w-64 h-screen bg-slate-900 text-white transform -translate-x-full md:translate-x-0 transition-transform duration-300 flex flex-col shadow-xl">
    
    <!-- BAGIAN LOGO & TEKS -->
    <div class="p-5 border-b border-slate-700 flex items-center justify-between">
        <!-- Link ke Dashboard -->
        <a href="../dashboard/" class="flex items-center gap-3">
            
            <!-- 1. Gambar Logo -->
            <img src="/PWB/smart_library/assets/img/smartlib.png" alt="Logo" class="h-10 w-auto drop-shadow-sm">
            
            <!-- 2. Tulisan SmartLibrary -->
            <h1 class="text-2xl font-bold text-white tracking-wide">SmartLibrary</h1>
            
        </a>
        
        <!-- Tombol Tutup Sidebar (Mobile) -->
        <button onclick="toggleSidebar()" class="md:hidden text-slate-400 hover:text-white">
            <i class="fas fa-times text-lg"></i>
        </button>
    </div>
    
    <!-- Menu Navigasi -->
    <nav class="flex-1 overflow-y-auto py-4 px-3 space-y-1">
        <!-- Menu Dashboard -->
        <a href="../dashboard/" class="sidebar-link flex items-center gap-3 px-3 py-2.5 rounded-lg hover:bg-slate-800 transition <?php echo strpos($_SERVER['REQUEST_URI'], 'dashboard') ? 'active' : ''; ?>">
            <i class="fas fa-home w-5 text-center"></i> Dashboard
        </a>
        
        <!-- Menu Admin -->
        <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
        <div class="pt-4 pb-1 text-xs font-semibold text-slate-500 uppercase tracking-wider">Admin Menu</div>
        <a href="../books/" class="sidebar-link flex items-center gap-3 px-3 py-2.5 rounded-lg hover:bg-slate-800 transition <?php echo strpos($_SERVER['REQUEST_URI'], 'books') ? 'active' : ''; ?>">
            <i class="fas fa-book w-5 text-center"></i> Data Buku
        </a>
        <a href="../borrowings/" class="sidebar-link flex items-center gap-3 px-3 py-2.5 rounded-lg hover:bg-slate-800 transition <?php echo strpos($_SERVER['REQUEST_URI'], 'borrowings') ? 'active' : ''; ?>">
            <i class="fas fa-exchange-alt w-5 text-center"></i> Peminjaman
        </a>
        <a href="../reports/" class="sidebar-link flex items-center gap-3 px-3 py-2.5 rounded-lg hover:bg-slate-800 transition <?php echo strpos($_SERVER['REQUEST_URI'], 'reports') ? 'active' : ''; ?>">
            <i class="fas fa-chart-line w-5 text-center"></i> Laporan
        </a>
        <?php endif; ?>
        
        <!-- Menu Umum -->
        <div class="pt-4 pb-1 text-xs font-semibold text-slate-500 uppercase tracking-wider">Umum</div>
        <a href="../books/" class="sidebar-link flex items-center gap-3 px-3 py-2.5 rounded-lg hover:bg-slate-800 transition <?php echo strpos($_SERVER['REQUEST_URI'], 'books') ? 'active' : ''; ?>">
            <i class="fas fa-search w-5 text-center"></i> Katalog Buku
        </a>
        <a href="../ebooks/" class="sidebar-link flex items-center gap-3 px-3 py-2.5 rounded-lg hover:bg-slate-800 transition <?php echo strpos($_SERVER['REQUEST_URI'], 'ebooks') ? 'active' : ''; ?>">
            <i class="fas fa-tablet-alt w-5 text-center"></i> Toko Ebook
        </a>
    </nav>
    
    <!-- Bagian Bawah (User Info & Logout) -->
    <div class="p-4 border-t border-slate-700">
        <div class="flex items-center gap-3 mb-3">
            <div class="w-9 h-9 rounded-full bg-primary flex items-center justify-center font-bold text-sm shadow-lg">
                <?php echo isset($_SESSION['nama']) ? strtoupper(substr($_SESSION['nama'], 0, 1)) : 'U'; ?>
            </div>
            <div class="flex-1 min-w-0">
                <p class="text-sm font-medium truncate"><?php echo isset($_SESSION['nama']) ? htmlspecialchars($_SESSION['nama']) : 'User'; ?></p>
                <p class="text-xs text-slate-400 capitalize"><?php echo isset($_SESSION['role']) ? htmlspecialchars($_SESSION['role']) : 'Guest'; ?></p>
            </div>
        </div>
        <a href="../auth/logout.php" class="flex items-center justify-center gap-2 w-full bg-red-600 hover:bg-red-700 text-white py-2 rounded-lg text-sm font-medium transition shadow-md">
            <i class="fas fa-sign-out-alt"></i> Logout
        </a>
    </div>
</aside>