<?php
// Mulai session
session_start();

// Include file konfigurasi database
require_once __DIR__ . '/../config/database.php';

// Redirect ke login jika belum login
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

// Judul halaman
$pageTitle = "Kelola Transaksi";

// Koneksi ke database menggunakan PDO
try {
    $pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME, DB_USER, DB_PASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Koneksi database gagal: " . $e->getMessage());
}

// Proses approve atau reject transaksi jika ada parameter action dan id
if (isset($_GET['action']) && isset($_GET['id'])) {
    $id = $_GET['id'];
    $action = $_GET['action'];

    if ($action === 'approve') {
        $stmt = $pdo->prepare("UPDATE transactions SET status = 'APPROVE' WHERE id = ?");
        $stmt->execute([$id]);
        $_SESSION['success'] = "Transaksi berhasil disetujui";
    } elseif ($action === 'reject') {
        $stmt = $pdo->prepare("UPDATE transactions SET status = 'REJECT' WHERE id = ?");
        $stmt->execute([$id]);
        $_SESSION['success'] = "Transaksi berhasil ditolak";
    }

    header('Location: kelola_transaksi.php');
    exit;
}

// Ambil data transaksi dari database
$search = $_GET['search'] ?? '';
$entries = $_GET['entries'] ?? 10;

$query = "SELECT t.*, s.nama_lapangan, s.harga as harga_lapangan 
          FROM transactions t 
          LEFT JOIN lapangan s ON t.id_lapangan = s.id 
          WHERE t.customer_name LIKE ? OR s.nama_lapangan LIKE ? 
          ORDER BY t.tanggal DESC";
$params = ["%$search%", "%$search%"];

$stmt = $pdo->prepare($query);
$stmt->execute($params);
$transactions = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Include header dan sidebar
include __DIR__ . '/../layout/header.php';
include __DIR__ . '/../layout/sidebar.php';
?>

<div class="ml-64 p-8 min-h-screen">
    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold">List Transaksi</h1>
            <a href="laporan_transaksi.php" class="bg-yellow-600 hover:bg-yellow-700 text-white px-4 py-2 rounded shadow inline-flex items-center">
                <i class="fas fa-file-alt mr-2"></i>
                <span>Laporan Transaksi</span>
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full bg-white border-collapse border border-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-center font-semibold text-sm text-gray-700">ID</th>
                        <th class="px-6 py-3 text-center font-semibold text-sm text-gray-700">Tanggal</th>
                        <th class="px-6 py-3 text-center font-semibold text-sm text-gray-700">Customer</th>
                        <th class="px-6 py-3 text-center font-semibold text-sm text-gray-700">Lapangan</th>
                        <th class="px-6 py-3 text-center font-semibold text-sm text-gray-700">Harga</th>
                        <th class="px-6 py-3 text-center font-semibold text-sm text-gray-700">Jam</th>
                        <th class="px-6 py-3 text-center font-semibold text-sm text-gray-700">Status</th>
                        <th class="px-6 py-3 text-center font-semibold text-sm text-gray-700">Aksi</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    <?php foreach ($transactions as $transaction): ?>
                    <tr class="border border-gray-200">
                        <td class="px-6 py-4 text-center"><?= $transaction['id'] ?></td>
                        <td class="px-6 py-4 text-center"><?= date('d F Y', strtotime($transaction['tanggal'])) ?></td>
                        <td class="px-6 py-4 text-center"><?= htmlspecialchars($transaction['customer_name']) ?></td>
                        <td class="px-6 py-4 text-center"><?= htmlspecialchars($transaction['nama_lapangan']) ?></td>
                        <td class="px-6 py-4 text-center">Rp <?= number_format($transaction['harga_lapangan'], 0, ',', '.') ?></td>
                        <td class="px-6 py-4 text-center"><?= htmlspecialchars($transaction['jam']) ?></td>
                        <td class="px-6 py-4 text-center">
                            <span class="px-2 py-1 text-xs rounded-full 
                                <?= $transaction['status'] == 'APPROVE' ? 'bg-green-100 text-green-800' : 
                                   ($transaction['status'] == 'REJECT' ? 'bg-red-100 text-red-800' : 'bg-yellow-100 text-yellow-800') ?>">
                                <?= $transaction['status'] ?>
                            </span>
                        </td>
                        <td class="px-6 py-4 text-center">
                            <div class="flex justify-center items-center space-x-4">
                                <?php if ($transaction['bukti_pembayaran']): ?>
                                    <button onclick="showPayment('<?= $transaction['bukti_pembayaran'] ?>')" class="text-yellow-600 hover:text-yellow-900" title="Lihat Bukti Pembayaran">
                                        <i class="fas fa-eye text-lg"></i>
                                    </button>
                                <?php endif; ?>
                                <?php if ($transaction['status'] == 'PENDING'): ?>
                                    <button onclick="confirmAction('approve', <?= $transaction['id'] ?>)" class="text-green-600 hover:text-green-800" title="Setujui">
                                        <i class="fas fa-check text-lg"></i>
                                    </button>
                                    <button onclick="confirmAction('reject', <?= $transaction['id'] ?>)" class="text-red-600 hover:text-red-800" title="Tolak">
                                        <i class="fas fa-times text-lg"></i>
                                    </button>
                                <?php endif; ?>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div id="payment-modal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center hidden">
    <div class="bg-white rounded-lg p-6 max-w-2xl w-full max-h-[90vh] overflow-y-auto relative">
        <div class="flex justify-between items-center mb-4">
            <h3 class="text-lg font-bold text-center mx-auto">Bukti Pembayaran</h3>
            <button onclick="closeModal()" class="text-gray-500 hover:text-gray-700">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <img id="payment-image" src="" alt="Bukti Pembayaran" class="w-full max-h-[70vh] object-contain rounded-md mx-auto">
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
// Menampilkan gambar bukti pembayaran
function showPayment(imagePath) {
    document.getElementById('payment-image').src = '/basketball_test/' + imagePath;
    document.getElementById('payment-modal').classList.remove('hidden');
}

// Menutup modal
function closeModal() {
    document.getElementById('payment-modal').classList.add('hidden');
}

// Konfirmasi approve/reject
function confirmAction(action, id) {
    const actionText = action === 'approve' ? 'menyetujui' : 'menolak';
    const actionTitle = action === 'approve' ? 'Setujui Transaksi' : 'Tolak Transaksi';
    const actionIcon = action === 'approve' ? 'success' : 'warning';

    Swal.fire({
        title: actionTitle,
        text: `Anda yakin ingin ${actionText} transaksi ini?`,
        icon: actionIcon,
        showCancelButton: true,
        confirmButtonColor: action === 'approve' ? '#3085d6' : '#d33',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Ya',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            window.location.href = `kelola_transaksi.php?action=${action}&id=${id}`;
        }
    });
}

// Tampilkan notifikasi sukses
<?php if (isset($_SESSION['success'])): ?>
Swal.fire({
    icon: 'success',
    title: 'Sukses!',
    text: '<?= $_SESSION['success'] ?>',
    timer: 3000,
    showConfirmButton: false
});
<?php unset($_SESSION['success']); endif; ?>
</script>

<?php
include __DIR__ . '/../layout/footer.php';
?>
