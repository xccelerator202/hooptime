<?php
// Mulai session untuk cek user login
session_start();
require_once __DIR__ . '/../config/database.php';

// Redirect ke login jika belum login
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

// Koneksi ke database menggunakan PDO
try {
    $pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME, DB_USER, DB_PASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    // Jika gagal konek, tampilkan pesan error dan hentikan script
    die("Koneksi database gagal: " . $e->getMessage());
}

// Ambil ID dari parameter URL, jika tidak ada langsung redirect ke halaman kelola
$id = $_GET['id'] ?? null;
if (!$id) {
    header('Location: kelola_lapangan.php');
    exit;
}

// Ambil data lapangan berdasarkan ID untuk mendapatkan nama file gambarnya
$stmt = $pdo->prepare("SELECT gambar FROM lapangan WHERE id = ?");
$stmt->execute([$id]);
$lapangan = $stmt->fetch(PDO::FETCH_ASSOC);

// Jika data lapangan ditemukan dan gambar ada serta file gambar tersedia di server, hapus file gambarnya
if ($lapangan && $lapangan['gambar'] && file_exists(__DIR__ . '/../' . $lapangan['gambar'])) {
    unlink(__DIR__ . '/../' . $lapangan['gambar']);
}

// Hapus data lapangan dari tabel berdasarkan ID
$stmt = $pdo->prepare("DELETE FROM lapangan WHERE id = ?");
$stmt->execute([$id]);

// Setelah penghapusan, redirect kembali ke halaman kelola lapangan
header('Location: kelola_lapangan.php');
exit;
?>
