<?php
// Include database configuration //comment
require_once('config/database.php');

// Create database connection //comment
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

// Check connection //comment
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error); //comment
}

// Initialize variables //comment
$email = '';
$transactions = [];
$error = '';
$showResults = false; // Tambahkan variabel untuk menandai apakah hasil perlu ditampilkan //comment

// Check if form is submitted //comment
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']); // Ambil email dari input dan hilangkan spasi //comment
    $showResults = true; // Set true ketika form disubmit //comment

    if (!empty($email)) {
        // Prepare and execute query dengan JOIN ke tabel lapangan //comment
        $stmt = $conn->prepare("
            SELECT t.*, s.nama_lapangan, s.harga 
            FROM transactions t
            LEFT JOIN lapangan s ON t.id_lapangan = s.id
            WHERE t.email = ? 
            ORDER BY t.tanggal DESC
        ");
        $stmt->bind_param("s", $email); // Bind parameter email ke query //comment
        $stmt->execute(); // Jalankan query //comment
        $result = $stmt->get_result(); // Ambil hasil query //comment

        if ($result->num_rows > 0) {
            $transactions = $result->fetch_all(MYSQLI_ASSOC); // Simpan hasil ke array //comment
        } else {
            $error = "Tidak ditemukan pesanan dengan email tersebut."; // Tampilkan error jika tidak ada data //comment
        }

        $stmt->close(); // Tutup statement //comment
    } else {
        $error = "Silakan masukkan email Anda."; // Tampilkan error jika email kosong //comment
    }
}

$conn->close(); // Tutup koneksi database //comment

$pageTitle = "Cek Pesanan"; // Set judul halaman //comment

include __DIR__ . '/user_layout/header.php'; // Include header layout //comment
?>
<!-- Main Content -->
<main class="">
    <!-- Welcome Section -->
    <section class="flex items-center justify-center h-screen bg-black" style="background-image: url('img/mainbasket.jpg'); background-size: cover; background-position: center;">
        <div class="text-center w-full max-w-4xl px-4">
            <h1 class="text-5xl font-bold  px-4 py-2 text-white mb-6 rounded-lg max-w-lg mx-auto">Cek Status Pesanan Anda Di sini</h1>    
            <form method="POST" class="mb-8" id="cekForm"> <!-- Form cek pesanan -->
                <div class="flex flex-col md:flex-row gap-4">
                    <input 
                        type="email" 
                        name="email" 
                        placeholder="Masukkan email anda" 
                        value="<?= htmlspecialchars($email) ?>"
                        class="flex-grow px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-yellow-500"
                        required
                    >
                    <button 
                        type="submit" 
                        class="bg-yellow-600 hover:bg-yellow-700 text-white font-bold px-6 py-3 rounded-lg transition duration-200"
                    >
                        Cek
                    </button>
                </div>
            </form>

            <!-- Error Message -->
            <?php if ($error): ?>
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6 max-w-md mx-auto">
                    <?= htmlspecialchars($error) ?> <!-- Tampilkan pesan error -->
                </div>
            <?php endif; ?>
        </div>
    </section>

    <div id="transaction-details" class="bg-white rounded-lg shadow-md p-8 px-6 mt-8 max-w-7xl mx-auto px-6 py-4 items-center">
        <!-- Transactions Table -->
        <?php if (!empty($transactions)): ?> <!-- Tampilkan tabel jika ada transaksi -->
            <div class="mt-8">
                <h2 class="text-2xl font-bold text-gray-800 mb-4">Detail Pesanan</h2>
                <div class="overflow-x-auto mx-auto">
                    <table class="min-w-full bg-white border border-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <!-- Header kolom tabel -->
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider border border-gray-200">ID</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider border border-gray-200">Tanggal</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider border border-gray-200">Customer</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider border border-gray-200">Lapangan</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider border border-gray-200">Jam</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider border border-gray-200">Harga</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider border border-gray-200">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            <?php foreach ($transactions as $transaction): ?>
                            <tr>
                                <!-- Baris data transaksi -->
                                <td class="px-6 py-4 whitespace-nowrap border border-gray-200"><?= htmlspecialchars($transaction['id']) ?></td>
                                <td class="px-6 py-4 whitespace-nowrap border border-gray-200"><?= date('d F Y', strtotime($transaction['tanggal'])) ?></td>
                                <td class="px-6 py-4 whitespace-nowrap border border-gray-200"><?= htmlspecialchars($transaction['customer_name']) ?></td>
                                <td class="px-6 py-4 whitespace-nowrap border border-gray-200"><?= htmlspecialchars($transaction['nama_lapangan']) ?></td>
                                <td class="px-6 py-4 whitespace-nowrap border border-gray-200"><?= htmlspecialchars($transaction['jam']) ?></td>
                                <td class="px-6 py-4 whitespace-nowrap border border-gray-200">Rp <?= number_format($transaction['harga'], 0, ',', '.') ?></td>
                                <td class="px-6 py-4 whitespace-nowrap border border-gray-200">
                                    <span class="px-2 py-1 text-xs rounded-full 
                                        <?= $transaction['status'] == 'APPROVE' ? 'bg-green-100 text-green-800' : 
                                           ($transaction['status'] == 'REJECT' ? 'bg-red-100 text-red-800' : 'bg-yellow-100 text-yellow-800') ?>">
                                        <?= htmlspecialchars($transaction['status']) ?> <!-- Status pesanan -->
                                    </span>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        <?php endif; ?>
    </div>
</main>

<script>
// Scroll ke hasil pencarian setelah form disubmit //comment
document.addEventListener('DOMContentLoaded', function() {
    <?php if ($showResults && !empty($transactions)): ?>
        // Scroll ke bagian detail transaksi //comment
        const transactionDetails = document.getElementById('transaction-details');
        if (transactionDetails) {
            transactionDetails.scrollIntoView({
                behavior: 'smooth' //comment
            });
        }
    <?php endif; ?>

    // Tambahkan event listener untuk form submission //comment
    const form = document.getElementById('cekForm');
    if (form) {
        form.addEventListener('submit', function() {
            // Simpan data form ke sessionStorage //comment
            sessionStorage.setItem('formSubmitted', 'true');
        });
    }
});
</script>

<?php
    // Include footer //comment
    include __DIR__ . '/user_layout/footer.php';
?>
