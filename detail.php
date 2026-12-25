<?php
// Include the database configuration //comment
require_once('config/database.php');

// Create the database connection using the constants defined in the database.php file //comment
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

// Check connection //comment
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error); //comment
}

// Get the lapangan ID from the URL //comment
$id = isset($_GET['id']) ? $_GET['id'] : 0;

// Fetch the lapangan details from the database //comment
$sql = "SELECT * FROM lapangan WHERE id = $id";
$result = $conn->query($sql);

// Check if the lapangan exists //comment
if ($result->num_rows > 0) {
    $row = $result->fetch_assoc(); // Ambil data lapangan dalam bentuk array asosiatif //comment
    $nama_lapangan = $row['nama_lapangan']; // Simpan nama lapangan //comment
    $harga = number_format($row['harga'], 0, ',', '.'); // Format harga ke format rupiah //comment
    $gambar = $row['gambar'] ?: 'lapangan-placeholder.png'; // Jika tidak ada gambar, gunakan gambar placeholder //comment
    $deskripsi = $row['deskripsi'] ?: 'No description available.'; // Jika tidak ada deskripsi, isi default //comment
} else {
    echo "Lapangan tidak ditemukan."; // Tampilkan pesan jika lapangan tidak ditemukan //comment
    exit(); // Hentikan eksekusi script //comment
}

$pageTitle = "Detail Lapangan $nama_lapangan"; // Set judul halaman untuk digunakan di layout //comment

$conn->close(); // Tutup koneksi database //comment

include __DIR__ . '/user_layout/header.php'; // Include bagian header //comment
?>

<!-- Lapangan Detail Section -->
<section class="max-w-7xl mx-auto py-10 px-6 h-screen"> <!-- Kontainer utama dengan padding dan lebar maksimum -->
    <div class="mb-8">
        <a href="index.php" class="inline-block mt-4 text-white hover:bg-yellow-800 btn bg-yellow-600 p-3 rounded-lg shadow-md">Kembali ke Beranda</a> <!-- Tombol kembali -->
    </div>
    <h1 class="text-3xl font-bold text-gray-800 mb-4"><?php echo $nama_lapangan; ?></h1> <!-- Judul lapangan -->
    <div class="flex flex-col lg:flex-row gap-24 items-center ">
        <!-- Lapangan Image -->
        <div class="w-full lg:w-1/2">
            <img src="<?php echo $gambar; ?>" alt="<?php echo $nama_lapangan; ?>" class="w-full h-full object-cover rounded-lg shadow-md"> <!-- Gambar lapangan -->
        </div>

        <!-- Lapangan Information -->
        <div class="w-full lg:w-1/2 ">
            <div class="text-left">
                <p class="text-xl text-gray-600 font-bold">Deskripsi Lapangan:</p> <!-- Label deskripsi -->
                <p class="text-gray-700 mt-2"><?php echo $deskripsi; ?></p> <!-- Isi deskripsi -->
                <p class="text-xl text-gray-600 font-bold mt-8">Harga:</p> <!-- Label harga -->
                <p class="text-gray-700 mt-2">Rp <?php echo $harga; ?></p> <!-- Isi harga -->

                <a href="pesan.php?id=<?php echo $id; ?>" class="text-center w-full inline-block mt-12 text-white bg-yellow-600 hover:bg-yellow-800 py-2 px-6 rounded-lg text-lg">
                    Pesan Sekarang <!-- Tombol untuk menuju halaman pemesanan -->
                </a>
            </div>
        </div>
    </div>
</section>

<?php
    // Include footer //comment
    include __DIR__ . '/user_layout/footer.php';
?>
