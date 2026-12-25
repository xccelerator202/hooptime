<?php
// Mulai session untuk cek user sudah login atau belum
session_start();
require_once __DIR__ . '/../config/database.php';

// Redirect ke login jika belum login
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

// Judul halaman untuk header
$pageTitle = "Edit Data Lapangan";

// Koneksi ke database menggunakan PDO
try {
    $pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME, DB_USER, DB_PASS);
    // Set error mode supaya error muncul sebagai exception
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    // Jika koneksi gagal, hentikan script dan tampilkan pesan error
    die("Koneksi database gagal: " . $e->getMessage());
}

// Ambil ID dari URL, jika tidak ada langsung redirect ke halaman kelola lapangan
$id = $_GET['id'] ?? null;
if (!$id) {
    header('Location: kelola_lapangan.php');
    exit;
}

// Ambil data lapangan berdasarkan ID untuk ditampilkan di form
$stmt = $pdo->prepare("SELECT * FROM lapangan WHERE id = ?");
$stmt->execute([$id]);
$lapangan = $stmt->fetch(PDO::FETCH_ASSOC);

// Jika data lapangan tidak ditemukan, redirect ke halaman kelola lapangan
if (!$lapangan) {
    header('Location: kelola_lapangan.php');
    exit;
}

// Jika form dikirim (method POST), proses update data
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Ambil data dari form
    $nama_lapangan = $_POST['nama_lapangan'];
    $deskripsi = $_POST['deskripsi'];
    $harga = $_POST['harga'];
    
    // Inisialisasi nama file gambar dengan gambar lama
    $gambar = $lapangan['gambar'];
    
    // Cek apakah ada file gambar baru yang diupload tanpa error
    if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] === UPLOAD_ERR_OK) {
        // Jika ada gambar lama, hapus file gambarnya dulu
        if ($gambar && file_exists(__DIR__ . '/../' . $gambar)) {
            unlink(__DIR__ . '/../' . $gambar);
        }
        
        // Tentukan folder upload
        $uploadDir = __DIR__ . '/../uploads/';
        
        // Buat folder upload jika belum ada
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }
        
        // Ambil ekstensi file dari nama file asli
        $ext = pathinfo($_FILES['gambar']['name'], PATHINFO_EXTENSION);
        
        // Buat nama file unik
        $filename = uniqid() . '.' . $ext;
        $destination = $uploadDir . $filename;
        
        // Pindahkan file yang diupload ke folder tujuan
        if (move_uploaded_file($_FILES['gambar']['tmp_name'], $destination)) {
            // Set path gambar baru untuk disimpan ke database (relatif dari root)
            $gambar = 'uploads/' . $filename;
        }
    }
    
    // Update data lapangan di database dengan data baru
    $stmt = $pdo->prepare("UPDATE lapangan SET gambar = ?, nama_lapangan = ?, deskripsi = ?, harga = ? WHERE id = ?");
    $stmt->execute([$gambar, $nama_lapangan, $deskripsi, $harga, $id]);
    
    // Setelah update selesai, redirect ke halaman kelola lapangan
    header('Location: kelola_lapangan.php');
    exit;
}

// Include header dan sidebar
include __DIR__ . '/../layout/header.php';
include __DIR__ . '/../layout/sidebar.php';
?>

<!-- Konten form edit data lapangan -->
<div class="ml-64 p-8 min-h-screen">
    <div class="bg-white rounded-lg shadow p-6">
        <h1 class="text-2xl font-bold mb-6">Edit Data Lapangan</h1>
        
        <form method="POST" enctype="multipart/form-data">
            <div class="grid grid-cols-1 gap-6">
                <div>
                    <label for="gambar" class="block text-sm font-medium text-gray-700">Gambar</label>
                    <!-- Tampilkan gambar lama jika ada -->
                    <?php if ($lapangan['gambar']): ?>
                    <div class="mb-2">
                        <img src="<?= htmlspecialchars($lapangan['gambar']) ?>" alt="Current Image" class="h-20 w-20 object-cover rounded-md">
                    </div>
                    <?php endif; ?>
                    <!-- Input file untuk upload gambar baru -->
                    <input type="file" id="gambar" name="gambar" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-yellow-500 focus:border-yellow-500">
                </div>
                
                <div>
                    <label for="nama_lapangan" class="block text-sm font-medium text-gray-700">Nama Layanan</label>
                    <!-- Input teks untuk nama layanan -->
                    <input type="text" id="nama_lapangan" name="nama_lapangan" value="<?= htmlspecialchars($lapangan['nama_lapangan']) ?>" required class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-yellow-500 focus:border-yellow-500">
                </div>
                
                <div>
                    <label for="deskripsi" class="block text-sm font-medium text-gray-700">Deskripsi</label>
                    <!-- Textarea untuk deskripsi -->
                    <textarea id="deskripsi" name="deskripsi" rows="3" required class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-yellow-500 focus:border-yellow-500"><?= htmlspecialchars($lapangan['deskripsi']) ?></textarea>
                </div>
                
                <div>
                    <label for="harga" class="block text-sm font-medium text-gray-700">Harga</label>
                    <div class="mt-1 relative rounded-md shadow-sm">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <span class="text-gray-500 sm:text-sm">Rp</span>
                        </div>
                        <!-- Input angka untuk harga -->
                        <input type="number" id="harga" name="harga" value="<?= htmlspecialchars($lapangan['harga']) ?>" required class="focus:ring-yellow-500 focus:border-yellow-500 block w-full pl-10 pr-12 py-2 border-gray-300 rounded-md" placeholder="0">
                    </div>
                </div>
                
                <div class="flex justify-end space-x-3">
                    <!-- Tombol batal kembali ke halaman kelola -->
                    <a href="kelola_lapangan.php" class="bg-gray-200 hover:bg-gray-300 text-gray-800 py-2 px-4 rounded-md">
                        Batal
                    </a>
                    <!-- Tombol submit untuk simpan perubahan -->
                    <button type="submit" class="bg-yellow-600 hover:bg-yellow-700 text-white py-2 px-4 rounded-md">
                        Simpan Perubahan
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<?php
// Include footer
include __DIR__ . '/../layout/footer.php';
?>
