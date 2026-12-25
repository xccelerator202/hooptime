<?php
session_start();
require_once __DIR__ . '/../config/database.php';

// Cek login
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$pageTitle = "Laporan Transaksi";

// Koneksi ke database
try {
    $pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME, DB_USER, DB_PASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Koneksi gagal: " . $e->getMessage());
}

// Ambil data transaksi yang sudah APPROVE
$stmt = $pdo->prepare("SELECT t.*, s.nama_lapangan, s.harga AS harga_lapangan 
                       FROM transactions t
                       LEFT JOIN lapangan s ON t.id_lapangan = s.id
                       WHERE t.status = 'APPROVE'
                       ORDER BY t.tanggal DESC");
$stmt->execute();
$transactions = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Include layout
include __DIR__ . '/../layout/header.php';
include __DIR__ . '/../layout/sidebar.php';
?>

<div class="ml-64 p-8 min-h-screen">
    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold">Laporan Transaksi Disetujui</h1>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full bg-white border border-gray-200">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="px-6 py-3 text-center font-semibold text-sm text-gray-700">No</th>
                        <th class="px-6 py-3 text-center font-semibold text-sm text-gray-700">Tanggal</th>
                        <th class="px-6 py-3 text-center font-semibold text-sm text-gray-700">Nama Penyewa</th>
                        <th class="px-6 py-3 text-center font-semibold text-sm text-gray-700">Lapangan</th>
                        <th class="px-6 py-3 text-center font-semibold text-sm text-gray-700">Jam</th>
                        <th class="px-6 py-3 text-center font-semibold text-sm text-gray-700">Harga</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    <?php if (count($transactions) > 0): ?>
                        <?php $no = 1; foreach ($transactions as $row): ?>
                            <?php
                                $jumlahJam = count(explode(', ', $row['jam']));
                                $totalHarga = $jumlahJam * $row['harga_lapangan'];
                            ?>
                            <tr>
                                <td class="px-6 py-4 text-center"><?= $no++ ?></td>
                                <td class="px-6 py-4 text-center"><?= date('d M Y', strtotime($row['tanggal'])) ?></td>
                                <td class="px-6 py-4 text-center"><?= htmlspecialchars($row['customer_name']) ?></td>
                                <td class="px-6 py-4 text-center"><?= htmlspecialchars($row['nama_lapangan']) ?></td>
                                <td class="px-6 py-4 text-center"><?= htmlspecialchars($row['jam']) ?></td>
                                <td class="px-6 py-4 text-center">Rp <?= number_format($totalHarga, 0, ',', '.') ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr><td colspan="6" class="text-center py-4 text-gray-500">Tidak ada transaksi yang disetujui.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../layout/footer.php'; ?>
