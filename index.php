<?php
require_once __DIR__ . '/config/database.php';

// Koneksi ke database
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

// Cek koneksi
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

$pageTitle = "Beranda";

// Ambil data lapangan
$sql_lapangan = "SELECT * FROM lapangan";
$result_lapangan = $conn->query($sql_lapangan);

// Ambil data profil perusahaan
$sql_profil = "SELECT * FROM tb_profil LIMIT 1";
$result_profil = $conn->query($sql_profil);
$profil = $result_profil->fetch_assoc();

include __DIR__ . '/user_layout/header.php';
?>

<main class="flex-grow">
    <!-- Welcome Section -->
    <section class="relative h-screen flex items-center justify-center overflow-hidden">
        <img src="<?= htmlspecialchars($profil['gambar_profil_sambutan']) ?>" alt="Background HoopTime" class="absolute w-full h-full object-cover object-center">
        <div class="absolute inset-0 bg-black bg-opacity-50"></div>
        <div class="relative z-10 text-center px-4">
            <h1 class="text-4xl md:text-5xl lg:text-6xl font-bold text-white">
                <?= htmlspecialchars($profil['teks_sambutan'] ?? 'Selamat Datang di HoopTime!') ?>
            </h1>
        </div>
    </section>

    <!-- Profil Perusahaan Penyewaan dengan Background Blur -->
    <section class="relative py-16 px-6 bg-cover bg-center bg-no-repeat" style="background-image: url('<?= htmlspecialchars($profil['gambar_profil_tentang']) ?>');">
        <div class="absolute inset-0 bg-black bg-opacity-60 backdrop-blur-sm z-0"></div>

        <div class="relative z-10 max-w-4xl mx-auto text-center text-white">
            <?php if (!empty($profil['gambar_profil'])): ?>
                <img src="<?= htmlspecialchars($profil['gambar_profil']) ?>" alt="Profil" class="mx-auto mb-4 w-40 h-40 object-cover rounded-full shadow-lg border-4 border-yellow-500">
            <?php endif; ?>
            <h2 class="text-3xl font-bold mb-4 text-yellow-400">
                <?= htmlspecialchars($profil['judul_profil']) ?>
            </h2>
            <p class="leading-relaxed text-lg">
                <?= nl2br(htmlspecialchars($profil['deskripsi_profil'])) ?>
            </p>
        </div>
    </section>

    <!-- Daftar Lapangan -->
    <section class="px-6 mt-8 max-w-7xl mx-auto py-4 items-center">
        <h2 class="text-2xl font-bold text-gray-800 mb-8 text-left">Daftar Lapangan</h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
            <?php
            if ($result_lapangan->num_rows > 0) {
                while($row = $result_lapangan->fetch_assoc()) {
                    $id = $row['id'];
                    $nama_lapangan = $row['nama_lapangan'];
                    $harga = number_format($row['harga'], 0, ',', '.');
                    $gambar = $row['gambar'] ?: 'lapangan-placeholder.png';

                    echo "
                    <div class='bg-white border rounded-lg shadow-lg overflow-hidden hover:shadow-xl transition-shadow duration-300 pb-4'>
                        <img src='$gambar' alt='$nama_lapangan' class='w-full h-48 object-cover'>
                        <div class='p-4'>
                            <h3 class='text-xl font-bold text-gray-800 text-left'>$nama_lapangan</h3>
                            <p class='text-gray-500 text-left'>Rp $harga</p>
                            <a href='detail.php?id=$id' class='inline-block mt-4 text-blue-500 hover:bg-yellow-600 float-right btn btn-md bg-yellow-500 text-white px-4 py-1 rounded-lg'>Detail Lapangan</a>
                        </div>
                    </div>";
                }
            } else {
                echo "<p class='text-gray-600'>Tidak ada lapangan yang tersedia saat ini.</p>";
            }

            $conn->close();
            ?>
        </div>
    </section>
</main>

<?php include __DIR__ . '/user_layout/footer.php'; ?>
