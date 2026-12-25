<!-- Memulai sesi dan memastikan hanya user yang login yang bisa mengakses halaman ini -->
<?php
session_start();
require_once __DIR__ . '/../config/database.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}
?>

<!-- Menentukan mode halaman: tambah atau edit -->
<?php
$isEdit = isset($_GET['id']);
$pageTitle = $isEdit ? "Edit Lapangan" : "Tambah Lapangan";
?>

<!-- Koneksi ke database menggunakan PDO -->
<?php
try {
    $pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME, DB_USER, DB_PASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Koneksi database gagal: " . $e->getMessage());
}
?>

<!-- Inisialisasi variabel default untuk form -->
<?php
$lapangan = [
    'id' => '',
    'gambar' => '',
    'nama_lapangan' => '',
    'deskripsi' => '',
    'harga' => ''
];
?>

<!-- Mengambil data lapangan jika dalam mode edit -->
<?php
if ($isEdit) {
    $stmt = $pdo->prepare("SELECT * FROM lapangan WHERE id = ?");
    $stmt->execute([$_GET['id']]);
    $lapangan = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$lapangan) {
        $_SESSION['error'] = "Lapangan tidak ditemukan";
        header('Location: kelola_lapangan.php');
        exit;
    }
}
?>

<!-- Proses simpan data ketika form disubmit -->
<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !isset($_POST['ajax'])) {
    // Ambil data dari form
    $id = $_POST['id'] ?? null;
    $nama_lapangan = $_POST['nama_lapangan'];
    $deskripsi = $_POST['deskripsi'];
    $harga = $_POST['harga'];
    $gambar_lama = $_POST['gambar_lama'] ?? '';

    // Proses upload gambar baru jika ada
    $gambar = $gambar_lama;
    if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] === UPLOAD_ERR_OK) {
        $uploadDir = $_SERVER['DOCUMENT_ROOT'] . '/basketball_test/uploads/lapangan/';
        if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);
        $filename = uniqid() . '.' . pathinfo($_FILES['gambar']['name'], PATHINFO_EXTENSION);
        $destination = $uploadDir . $filename;
        if (move_uploaded_file($_FILES['gambar']['tmp_name'], $destination)) {
            $gambar = 'uploads/lapangan/' . $filename;
            if ($gambar_lama && file_exists($_SERVER['DOCUMENT_ROOT'] . '/basketball_test/' . $gambar_lama)) {
                unlink($_SERVER['DOCUMENT_ROOT'] . '/basketball_test/' . $gambar_lama);
            }
        }
    }

    // Query insert atau update sesuai mode
    if ($isEdit) {
        $stmt = $pdo->prepare("UPDATE lapangan SET gambar = ?, nama_lapangan = ?, deskripsi = ?, harga = ? WHERE id = ?");
        $stmt->execute([$gambar, $nama_lapangan, $deskripsi, $harga, $id]);
        $_SESSION['success'] = "Lapangan berhasil diperbarui";
    } else {
        $stmt = $pdo->prepare("INSERT INTO lapangan (gambar, nama_lapangan, deskripsi, harga) VALUES (?, ?, ?, ?)");
        $stmt->execute([$gambar, $nama_lapangan, $deskripsi, $harga]);
        $_SESSION['success'] = "Lapangan berhasil ditambahkan";
    }

    header('Location: kelola_lapangan.php');
    exit;
}
?>

<!-- Handle permintaan AJAX untuk slot waktu -->
<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['ajax'])) {
    if ($_POST['ajax'] === 'get_slots') {
        // Ambil semua slot jam yang sudah dibooking
        $id = $_POST['id_lapangan'] ?? null;
        $tanggal = $_POST['tanggal'] ?? null;
        if (!$id || !$tanggal) {
            echo "<p class='text-sm text-gray-500'>Tanggal tidak valid.</p>";
            exit;
        }

        $stmt = $pdo->prepare("SELECT jam FROM transactions WHERE id_lapangan = ? AND tanggal = ?");
        $stmt->execute([$id, $tanggal]);
        $jamData = $stmt->fetchAll(PDO::FETCH_COLUMN);

        // Proses data jam yang sudah dibooking
        $bookedSlots = [];
        foreach ($jamData as $jamList) {
            foreach (explode(', ', $jamList) as $jam) {
                $bookedSlots[] = $jam;
            }
        }

        // Daftar semua slot yang tersedia
        $allSlots = [];
        for ($hour = 9; $hour <= 21; $hour++) {
            $slot = sprintf('%02d:00 - %02d:00', $hour, $hour + 1);
            $allSlots[] = $slot;
        }

        // Tampilkan slot ke user
        echo '<div class="grid grid-cols-4 gap-2">';
        foreach ($allSlots as $slot) {
            $status = in_array($slot, $bookedSlots) ? 'booked' : 'available';
            $bgColor = $status === 'booked' ? 'bg-red-500' : 'bg-green-500';
            echo "<div class='slot-button cursor-pointer px-3 py-2 rounded text-center text-white {$bgColor}' data-jam='{$slot}' data-status='{$status}'>{$slot}</div>";
        }
        echo '</div>';
        exit;
    }

    if ($_POST['ajax'] === 'ubah_status') {
        // Proses ubah status jam menjadi available kembali
        $jam = $_POST['jam'] ?? '';
        $tanggal = $_POST['tanggal'] ?? '';
        $idLapangan = $_POST['id_lapangan'] ?? '';

        if (!$jam || !$tanggal || !$idLapangan) {
            http_response_code(400);
            echo "Data tidak lengkap";
            exit;
        }

        $stmt = $pdo->prepare("SELECT id, jam FROM transactions WHERE id_lapangan = ? AND tanggal = ?");
        $stmt->execute([$idLapangan, $tanggal]);
        $transactions = $stmt->fetchAll(PDO::FETCH_ASSOC);

        foreach ($transactions as $trx) {
            $jamArray = explode(', ', $trx['jam']);
            $newJamArray = array_filter($jamArray, fn($j) => $j !== $jam);
            if (count($jamArray) !== count($newJamArray)) {
                $newJamString = implode(', ', $newJamArray);
                if ($newJamString === '') {
                    $pdo->prepare("DELETE FROM transactions WHERE id = ?")->execute([$trx['id']]);
                } else {
                    $pdo->prepare("UPDATE transactions SET jam = ? WHERE id = ?")->execute([$newJamString, $trx['id']]);
                }
                break;
            }
        }

        echo "OK";
        exit;
    }
}
?>

<!-- Import layout header dan sidebar -->
<?php
include __DIR__ . '/../layout/header.php';
include __DIR__ . '/../layout/sidebar.php';
?>

<!-- Form input lapangan -->
<div class="ml-64 p-8 min-h-screen">
    <div class="bg-white rounded-lg shadow p-6">
        <h1 class="text-2xl font-bold mb-6"><?= $pageTitle ?></h1>

        <!-- Form tambah/edit lapangan -->
        <form method="POST" enctype="multipart/form-data">
            <!-- Hidden input untuk id dan gambar lama -->
            <input type="hidden" name="id" value="<?= $lapangan['id'] ?>">
            <input type="hidden" name="gambar_lama" value="<?= $lapangan['gambar'] ?>">

            <div class="grid grid-cols-1 gap-6">
                <!-- Input upload gambar -->
                <div>
                    <label class="block text-sm font-medium text-gray-700">Gambar</label>
                    <input type="file" name="gambar" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3">
                    <?php if ($isEdit && $lapangan['gambar']): ?>
                        <img src="/basketball_test/<?= $lapangan['gambar'] ?>" class="h-20 w-20 object-cover mt-2 rounded">
                    <?php endif; ?>
                </div>

                <!-- Input nama lapangan -->
                <div>
                    <label class="block text-sm font-medium text-gray-700">Nama Lapangan</label>
                    <input type="text" name="nama_lapangan" value="<?= htmlspecialchars($lapangan['nama_lapangan']) ?>" required class="block w-full border rounded py-2 px-3">
                </div>

                <!-- Input deskripsi lapangan -->
                <div>
                    <label class="block text-sm font-medium text-gray-700">Deskripsi</label>
                    <textarea name="deskripsi" rows="3" required class="block w-full border rounded py-2 px-3"><?= htmlspecialchars($lapangan['deskripsi']) ?></textarea>
                </div>

                <!-- Input harga lapangan -->
                <div>
                    <label class="block text-sm font-medium text-gray-700">Harga</label>
                    <div class="relative">
                        <span class="absolute left-3 top-2 text-gray-500">Rp</span>
                        <input type="number" name="harga" value="<?= htmlspecialchars($lapangan['harga']) ?>" required class="pl-10 block w-full border rounded py-2 px-3">
                    </div>
                </div>

                <!-- Tampilkan slot booking jika mode edit -->
                <?php if ($isEdit): ?>
                <div>
                    <h2 class="text-lg font-semibold mb-2 mt-6">Jadwal Booking</h2>
                    <label class="block text-sm font-medium text-gray-700">Pilih Tanggal</label>
                    <input type="date" id="selected_date" class="border rounded py-2 px-3 mt-1 mb-4" value="<?= date('Y-m-d') ?>">
                    <div id="slotContainer" class="text-sm text-gray-600">Loading...</div>
                </div>
                <?php endif; ?>

                <!-- Tombol aksi -->
                <div class="flex justify-end space-x-3">
                    <a href="kelola_lapangan.php" class="bg-gray-300 py-2 px-4 rounded">Batal</a>
                    <button type="submit" class="bg-yellow-600 text-white py-2 px-4 rounded"><?= $isEdit ? 'Update' : 'Simpan' ?></button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Import layout footer -->
<?php include __DIR__ . '/../layout/footer.php'; ?>

<!-- Script untuk handle interaksi slot booking -->
<?php if ($isEdit): ?>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
document.addEventListener('DOMContentLoaded', () => {
    const dateInput = document.getElementById('selected_date');
    const slotContainer = document.getElementById('slotContainer');

    function loadSlots(tanggal) {
        const formData = new FormData();
        formData.append('ajax', 'get_slots');
        formData.append('id_lapangan', <?= json_encode($lapangan['id']) ?>);
        formData.append('tanggal', tanggal);

        fetch('', { method: 'POST', body: formData })
            .then(res => res.text())
            .then(html => {
                slotContainer.innerHTML = html;
                setupClickEvents();
            });
    }

    function ubahStatusSlot(jam) {
        const formData = new FormData();
        formData.append('ajax', 'ubah_status');
        formData.append('jam', jam);
        formData.append('tanggal', dateInput.value);
        formData.append('id_lapangan', <?= json_encode($lapangan['id']) ?>);

        fetch('', { method: 'POST', body: formData })
            .then(res => res.text())
            .then(() => {
                loadSlots(dateInput.value);
            });
    }

    function setupClickEvents() {
        document.querySelectorAll('.slot-button').forEach(slot => {
            slot.addEventListener('click', () => {
                const status = slot.dataset.status;
                const jam = slot.dataset.jam;
                if (status === 'booked') {
                    Swal.fire({
                        title: `Ubah status jam ${jam}?`,
                        text: "Slot ini akan dianggap tersedia kembali.",
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#3085d6',
                        cancelButtonColor: '#d33',
                        confirmButtonText: 'Ya, ubah!',
                        cancelButtonText: 'Batal'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            ubahStatusSlot(jam);
                            Swal.fire({
                                icon: 'success',
                                title: 'Berhasil!',
                                text: `Slot ${jam} kini tersedia.`,
                                timer: 1500,
                                showConfirmButton: false
                            });
                        }
                    });
                }
            });
        });
    }

    dateInput.addEventListener('change', () => {
        loadSlots(dateInput.value);
    });

    loadSlots(dateInput.value);
});
</script>
<?php endif; ?>
