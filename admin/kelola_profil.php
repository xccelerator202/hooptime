<?php
// kelola_profil.php
session_start();
require_once __DIR__ . '/../config/database.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$pageTitle = "Kelola Profil";

$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

$sql = "SELECT * FROM tb_profil LIMIT 1";
$result = $conn->query($sql);
$profil = $result->fetch_assoc();

// Jika belum ada data profil, buat default
if (!$profil) {
    $defaultJudul = 'Judul Profil Default';
    $defaultDeskripsi = 'Deskripsi profil default.';
    $defaultTeksSambutan = 'Selamat Datang di HoopTime!';
    $createdAt = date('Y-m-d H:i:s');

    $stmtInsert = $conn->prepare("INSERT INTO tb_profil (judul_profil, deskripsi_profil, teks_sambutan, updated_at) VALUES (?, ?, ?, ?)");
    $stmtInsert->bind_param("ssss", $defaultJudul, $defaultDeskripsi, $defaultTeksSambutan, $createdAt);
    $stmtInsert->execute();

    $result = $conn->query("SELECT * FROM tb_profil LIMIT 1");
    $profil = $result->fetch_assoc();
}

// Proses form
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $judul = $_POST['judul'];
    $deskripsi = $_POST['deskripsi'];
    $teks_sambutan = $_POST['teks_sambutan'];
    $updated_at = date('Y-m-d H:i:s');

    $gambarBaru = $profil['gambar_profil_tentang'];
    $backgroundBaru = $profil['gambar_profil_sambutan'];
    $logoBaru = $profil['gambar_logo'];

    $uploadDir = '../uploads/';
    if (!file_exists($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }

    // Upload gambar profil tentang
    if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] === UPLOAD_ERR_OK) {
        $filename = time() . '_' . basename($_FILES['gambar']['name']);
        $targetFile = $uploadDir . $filename;

        $allowedTypes = ['image/jpeg', 'image/png', 'image/webp'];
        if (in_array($_FILES['gambar']['type'], $allowedTypes)) {
            if (move_uploaded_file($_FILES['gambar']['tmp_name'], $targetFile)) {
                $gambarBaru = 'uploads/' . $filename;
            }
        }
    }

    // Upload background sambutan
    if (isset($_FILES['background']) && $_FILES['background']['error'] === UPLOAD_ERR_OK) {
        $filenameBg = time() . '_bg_' . basename($_FILES['background']['name']);
        $targetBg = $uploadDir . $filenameBg;

        $allowedTypes = ['image/jpeg', 'image/png', 'image/webp'];
        if (in_array($_FILES['background']['type'], $allowedTypes)) {
            if (move_uploaded_file($_FILES['background']['tmp_name'], $targetBg)) {
                $backgroundBaru = 'uploads/' . $filenameBg;
            }
        }
    }

    // Upload logo website
    if (isset($_FILES['logo']) && $_FILES['logo']['error'] === UPLOAD_ERR_OK) {
        $filenameLogo = time() . '_logo_' . basename($_FILES['logo']['name']);
        $targetLogo = $uploadDir . $filenameLogo;

        $allowedTypes = ['image/jpeg', 'image/png', 'image/webp'];
        if (in_array($_FILES['logo']['type'], $allowedTypes)) {
            if (move_uploaded_file($_FILES['logo']['tmp_name'], $targetLogo)) {
                $logoBaru = 'uploads/' . $filenameLogo;
            }
        }
    }

    $sql_update = "UPDATE tb_profil SET judul_profil=?, deskripsi_profil=?, teks_sambutan=?, gambar_profil_tentang=?, gambar_profil_sambutan=?, gambar_logo=?, updated_at=? WHERE id_profil=?";
    $stmt = $conn->prepare($sql_update);
    $stmt->bind_param("sssssssi", $judul, $deskripsi, $teks_sambutan, $gambarBaru, $backgroundBaru, $logoBaru, $updated_at, $profil['id_profil']);

    if ($stmt->execute()) {
        header("Location: kelola_profil.php?success=1");
        exit;
    } else {
        echo "Error: " . $stmt->error;
    }
}

include __DIR__ . '/../layout/header.php';
include __DIR__ . '/../layout/sidebar.php';
?>

<div class="ml-64 p-8 min-h-screen">
    <div class="bg-white rounded-lg shadow p-6">
        <h1 class="text-2xl font-bold mb-6">Kelola Profil Perusahaan/Venue</h1>
        <?php if (isset($_GET['success'])): ?>
            <div class="bg-green-100 text-green-800 p-2 rounded mb-4">
                Profil berhasil diperbarui!
            </div>
        <?php endif; ?>

        <form method="POST" enctype="multipart/form-data" class="space-y-4">
            <div>
                <label class="block text-sm font-medium">Logo Website</label>
                <input type="file" name="logo" accept="image/*" class="w-full border border-gray-300 rounded px-4 py-2">
                <?php if (!empty($profil['gambar_logo'])): ?>
                    <img src="../<?= $profil['gambar_logo'] ?>" class="mt-2 w-20 h-20 object-cover rounded-full shadow border" alt="Logo Website">
                <?php endif; ?>
            </div>
            <div>
                <label class="block text-sm font-medium">Teks Sambutan</label>
                <input type="text" name="teks_sambutan" class="w-full border border-gray-300 rounded px-4 py-2"
                    value="<?= htmlspecialchars($profil['teks_sambutan']) ?>" required>
            </div>
            <div>
                <label class="block text-sm font-medium">Judul Profil</label>
                <input type="text" name="judul" class="w-full border border-gray-300 rounded px-4 py-2"
                    value="<?= htmlspecialchars($profil['judul_profil']) ?>" required>
            </div>
            <div>
                <label class="block text-sm font-medium">Deskripsi Profil</label>
                <textarea name="deskripsi" rows="6" class="w-full border border-gray-300 rounded px-4 py-2" required><?= htmlspecialchars($profil['deskripsi_profil']) ?></textarea>
            </div>
            <div>
                <label class="block text-sm font-medium">Background Sambutan</label>
                <input type="file" name="background" accept="image/*" class="w-full border border-gray-300 rounded px-4 py-2">
                <?php if (!empty($profil['gambar_profil_sambutan'])): ?>
                    <img src="../<?= $profil['gambar_profil_sambutan'] ?>" class="mt-2 w-32 rounded shadow" alt="Background Lama">
                <?php endif; ?>
            </div>
            <div>
                <label class="block text-sm font-medium">Background Tentang</label>
                <input type="file" name="gambar" accept="image/*" class="w-full border border-gray-300 rounded px-4 py-2">
                <?php if (!empty($profil['gambar_profil_tentang'])): ?>
                    <img src="../<?= $profil['gambar_profil_tentang'] ?>" class="mt-2 w-32 rounded shadow" alt="Gambar Profil Lama">
                <?php endif; ?>
            </div>
            <button type="submit" class="bg-yellow-600 text-white px-4 py-2 rounded hover:bg-yellow-700">Simpan Perubahan</button>
        </form>
    </div>
</div>

<?php include __DIR__ . '/../layout/footer.php'; ?>
