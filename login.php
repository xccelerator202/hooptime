<?php
// Memanggil file database.php untuk mendapatkan detail koneksi (DB_HOST, DB_USER, dll)
require_once __DIR__ . '/config/database.php';

// Koneksi ke database menggunakan PDO (lebih aman dari mysqli untuk SQL injection)
try {
    $pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME, DB_USER, DB_PASS); // Membuat objek koneksi
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION); // Mengatur agar error ditampilkan sebagai exception
} catch (PDOException $e) {
    die("Koneksi database gagal: " . $e->getMessage()); // Menampilkan error jika koneksi gagal
}

// Inisialisasi variabel untuk pesan error
$error = '';

// Mengecek apakah form login sudah disubmit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Mengambil input email dan password dari form
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    
    if (!empty($email) && !empty($password)) {
        // Menyiapkan query untuk mencari user berdasarkan email
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]); // Menjalankan query dengan parameter email
        $user = $stmt->fetch(); // Mengambil 1 data user dari hasil query
        
        // Verifikasi password yang dimasukkan dengan hash password di database
        if ($user && password_verify($password, $user['password'])) {
            // Jika cocok, login berhasil dan buat session
            session_start(); // Memulai session PHP
            $_SESSION['user_id'] = $user['id']; // Menyimpan ID user ke session
            $_SESSION['user_email'] = $user['email']; // Menyimpan email user ke session
            
            // Redirect user ke halaman dashboard admin
            header('Location: /basketball_test/admin/dashboard.php');
            exit; // Menghentikan script agar redirect langsung
        } else {
            $error = 'Email atau password salah'; // Jika data tidak cocok
        }
    } else {
        $error = 'Email dan password harus diisi'; // Jika input kosong
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <!-- Menggunakan Tailwind CSS dari CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<!-- Mengatur background dengan gambar lapangan dan overlay gelap -->
<body class="relative min-h-screen flex items-center justify-center bg-cover bg-center" style="background-image: url('img/lapangan_login.jpg');">
<div class="absolute inset-0 bg-black opacity-50 z-0"></div>

    <!-- Kotak form login -->
    <div class="relative z-10 bg-white bg-opacity-90 p-8 rounded-lg shadow-md w-full max-w-md">
        <h1 class="text-2xl font-bold text-center mb-6">Login</h1>
        
        <?php if (!empty($error)): ?>
            <!-- Menampilkan error jika ada -->
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>
        
        <!-- Form login -->
        <form method="POST" action="login.php">
            <div class="mb-4">
                <label for="email" class="block text-gray-700 text-sm font-bold mb-2">Email</label>
                <input 
                    type="email" 
                    id="email" 
                    name="email" 
                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-yellow-500" 
                    placeholder="Email Anda"
                    required
                >
            </div>
            
            <div class="mb-6">
                <label for="password" class="block text-gray-700 text-sm font-bold mb-2">Password</label>
                <input 
                    type="password" 
                    id="password" 
                    name="password" 
                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-yellow-500" 
                    placeholder="Password Anda"
                    required
                >
            </div>
            
            <button 
                type="submit" 
                class="w-full bg-yellow-500 hover:bg-yellow-600 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline"
            >
                Login
            </button>

            <!-- Link kembali ke halaman utama -->
            <div class="text-center mt-4">
                <a href="index.php" class="text-yellow-500 hover:underline">
                    ← Kembali ke Beranda
                </a>
            </div>
        </form>
    </div>
</body>
</html>
