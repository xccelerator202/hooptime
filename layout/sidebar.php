<!-- Sidebar navigasi utama admin -->
<aside class="w-64 bg-yellow-600 text-white fixed h-full z-10">
    
    <!-- Navigasi menu -->
    <nav class="mt-4">
        <!-- Link ke Dashboard -->
        <div class="px-4 py-2">
            <a href="dashboard.php" class="flex items-center py-2 px-4 rounded hover:bg-yellow-800 transition duration-200 <?php echo basename($_SERVER['PHP_SELF']) === 'dashboard.php' ? 'bg-yellow-600 font-medium' : ''; ?>">
                <i class="fas fa-tachometer-alt mr-3 w-5 text-center"></i>
                <span>Dashboard</span>
            </a>
        </div>

        <!-- Link ke halaman Edit Profil -->
        <div class="px-4 py-2">
            <a href="kelola_profil.php" class="flex items-center py-2 px-4 rounded hover:bg-yellow-800 transition duration-200 <?php echo basename($_SERVER['PHP_SELF']) === 'kelola_profil.php' ? 'bg-yellow-600 font-medium' : ''; ?>">
                <i class="fas fa-user mr-3 w-5 text-center"></i>
                <span>Kelola Profil</span>
            </a>
        </div>

        <!-- Link ke halaman Kelola Data Lapangan -->
        <div class="px-4 py-2">
            <a href="kelola_lapangan.php" class="flex items-center py-2 px-4 rounded hover:bg-yellow-800 transition duration-200 <?php echo basename($_SERVER['PHP_SELF']) === 'kelola_lapangan.php' ? 'bg-yellow-600 font-medium' : ''; ?>">
                <i class="fas fa-tools mr-3 w-5 text-center"></i>
                <span>Kelola Data Lapangan</span>
            </a>
        </div>

        <!-- Link ke halaman Kelola Transaksi -->
        <div class="px-4 py-2">
            <a href="kelola_transaksi.php" class="flex items-center py-2 px-4 rounded hover:bg-yellow-800 transition duration-200 <?php echo basename($_SERVER['PHP_SELF']) === 'kelola_transaksi.php' ? 'bg-yellow-600 font-medium' : ''; ?>">
                <i class="fas fa-receipt mr-3 w-5 text-center"></i>
                <span>Kelola Transaksi</span>
            </a>
        </div>

        <!-- Tombol Logout di bagian bawah sidebar -->
        <div class="absolute bottom-0 w-full px-4 py-3 border-t border-yellow-700">
            <a href="logout.php" class="flex items-center py-2 px-4 rounded hover:bg-yellow-800 transition duration-200">
                <i class="fas fa-sign-out-alt mr-3 w-5 text-center"></i>
                <span>Logout</span>
            </a>
        </div>
    </nav>
</aside>
