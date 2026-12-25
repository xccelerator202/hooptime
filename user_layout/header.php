<?php
require_once __DIR__ . '/../config/database.php';

// Ambil logo dari database
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
$sql_profil = "SELECT gambar_logo FROM tb_profil LIMIT 1";
$result = $conn->query($sql_profil);
$logo = '';

if ($result && $row = $result->fetch_assoc()) {
    $logo = $row['gambar_logo'];
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($pageTitle) ? $pageTitle : 'Admin HoopTime!'; ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50">

    <!-- Navbar -->
    <header class="bg-yellow-500 text-white shadow-md">
        <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">
            <div class="flex items-center space-x-3 text-2xl font-semibold">
                <?php if (!empty($logo)): ?>
                    <img src="<?= htmlspecialchars($logo) ?>" alt="Logo HoopTime" class="h-10 w-10 object-cover rounded-full"> <!-- Logo bulat tanpa border -->
                <?php else: ?>
                    <img src="img/logo_basket.png" alt="Logo Default" class="h-10 w-10 object-cover rounded-full">
                <?php endif; ?>
                <a href="index.php" class="text-white hover:text-gray-200">HoopTime!</a>
            </div>
            <nav>
                <ul class="flex space-x-6">
                    <li><a href="index.php" class="hover:text-gray-400">Beranda</a></li>
                    <li><a href="cek_pesanan.php" class="hover:text-gray-400">Cek Pesanan</a></li>
                    <li><a href="login.php" class="hover:text-gray-400">Login</a></li>
                </ul>
            </nav>
        </div>
    </header>
