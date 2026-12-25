<?php
// Mulai session untuk mengecek login
session_start();
require_once __DIR__ . '/../config/database.php';

// Jika user belum login, arahkan ke halaman login
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

// Set judul halaman
$pageTitle = "Kelola Data Lapangan";

// Koneksi ke database menggunakan PDO
try {
    $pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME, DB_USER, DB_PASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Koneksi database gagal: " . $e->getMessage());
}

// Ambil semua data dari tabel lapangan
$stmt = $pdo->query("SELECT * FROM lapangan ORDER BY id DESC");
$lapangan = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Sertakan header dan sidebar layout
include __DIR__ . '/../layout/header.php';
include __DIR__ . '/../layout/sidebar.php';
?>

<!-- Container utama konten -->
<div class="ml-64 p-8 min-h-screen">
    <!-- Card container -->
    <div class="bg-white rounded-lg shadow p-6">
        <!-- Header: judul dan tombol tambah -->
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold">Daftar Lapangan</h1>
            <!-- Tombol untuk menuju ke halaman tambah lapangan -->
            <a href="tambah_lapangan.php" class="bg-yellow-600 hover:bg-yellow-700 text-white px-4 py-2 rounded-md text-sm font-medium transition duration-200">
                <i class="fas fa-plus mr-2"></i> Tambah Lapangan
            </a>
        </div>

        <!-- Tabel daftar lapangan -->
        <div class="overflow-x-auto">
            <table class="min-w-full bg-white border-collapse border border-gray-200">
                <!-- Header tabel -->
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider border border-gray-200">ID</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider border border-gray-200 w-40">GAMBAR</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider border border-gray-200 w-64">NAMA LAYANAN</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider border border-gray-200">DESKRIPSI</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider border border-gray-200">HARGA</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider border border-gray-200">AKSI</th>
                    </tr>
                </thead>

                <!-- Body tabel -->
                <tbody class="bg-white divide-y divide-gray-200">
                    <?php foreach ($lapangan as $lapangan): ?>
                    <!-- Baris data lapangan -->
                    <tr class="border border-gray-200">
                        <!-- Kolom ID -->
                        <td class="px-6 py-4 whitespace-nowrap border border-gray-200"><?= $lapangan['id'] ?></td>
                        
                        <!-- Kolom Gambar -->
                        <td class="px-6 py-4 whitespace-nowrap border border-gray-200">
                        <?php if (!empty($lapangan['gambar'])): ?>
                            <?php
                            $imagePath = '/basketball_test/' . $lapangan['gambar'];
                            $fullPath = $_SERVER['DOCUMENT_ROOT'] . $imagePath;
                            ?>
                            <?php if (file_exists($fullPath)): ?>
                                <!-- Tampilkan gambar jika file ada -->
                                <img src="<?= $imagePath ?>" 
                                     alt="<?= htmlspecialchars($lapangan['nama_lapangan']) ?>" 
                                     class="h-24 w-40 object-cover rounded-md"
                                     onerror="this.onerror=null;this.src='https://via.placeholder.com/150x90';">
                            <?php else: ?>
                                <!-- Tampilkan placeholder jika file tidak ditemukan -->
                                <div class="h-24 w-40 bg-gray-200 rounded-md flex flex-col items-center justify-center">
                                    <i class="fas fa-image text-gray-400 mb-1"></i>
                                    <span class="text-xs text-gray-500 text-center">File tidak ditemukan</span>
                                    <span class="text-xs text-gray-400"><?= basename($lapangan['gambar']) ?></span>
                                </div>
                            <?php endif; ?>
                        <?php else: ?>
                            <!-- Tampilkan ikon jika gambar kosong -->
                            <div class="h-24 w-40 bg-gray-200 rounded-md flex items-center justify-center">
                                <i class="fas fa-image text-gray-400 text-2xl"></i>
                            </div>
                        <?php endif; ?>
                        </td>

                        <!-- Kolom Nama Lapangan -->
                        <td class="px-6 py-4 whitespace-nowrap border border-gray-200 w-64"><?= htmlspecialchars($lapangan['nama_lapangan']) ?></td>

                        <!-- Kolom Deskripsi -->
                        <td class="px-6 py-4"><?= htmlspecialchars($lapangan['deskripsi']) ?></td>

                        <!-- Kolom Harga -->
                        <td class="px-6 py-4 whitespace-nowrap border border-gray-200">Rp <?= number_format($lapangan['harga'], 0, ',', '.') ?></td>

                        <!-- Kolom Aksi (Edit & Hapus) -->
                        <td class="px-6 py-4 whitespace-nowrap border border-gray-200">
                            <div class="flex space-x-2 gap-x-4">
                                <!-- Tombol Edit -->
                                <div class="relative group">
                                    <a href="tambah_lapangan.php?id=<?= $lapangan['id'] ?>" class="text-yellow-600 hover:text-yellow-900">
                                        <i class="fas fa-edit text-xl"></i>
                                    </a>
                                    <!-- Tooltip -->
                                    <span class="absolute -top-8 left-1/2 -translate-x-1/2 bg-gray-800 text-white text-xs px-2 py-1 rounded opacity-0 group-hover:opacity-100 transition-opacity duration-200 whitespace-nowrap">
                                        Edit
                                    </span>
                                </div>

                                <!-- Tombol Hapus -->
                                <div class="relative group">
                                    <a href="#" onclick="confirmDelete(<?= $lapangan['id'] ?>)" class="text-red-600 hover:text-red-900">
                                        <i class="fas fa-trash text-xl"></i>
                                    </a>
                                    <!-- Tooltip -->
                                    <span class="absolute -top-8 left-1/2 -translate-x-1/2 bg-gray-800 text-white text-xs px-2 py-1 rounded opacity-0 group-hover:opacity-100 transition-opacity duration-200 whitespace-nowrap">
                                        Hapus
                                    </span>
                                </div>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- SweetAlert2 JS untuk konfirmasi hapus -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
/* Fungsi konfirmasi hapus dengan SweetAlert */
function confirmDelete(id) {
    Swal.fire({
        title: 'Apakah Anda yakin?',
        text: "Data ini akan terhapus dalam sistem!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Ya',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            window.location.href = 'hapus_lapangan.php?id=' + id;
        }
    });
}
</script>

<?php
// Sertakan footer layout
include __DIR__ . '/../layout/footer.php';
?>
