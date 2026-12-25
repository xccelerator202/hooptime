<?php
session_start();
require_once __DIR__ . '/../config/database.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: /../login.php');
    exit;
}

$pageTitle = "Dashboard";

// Koneksi database
try {
    $pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME, DB_USER, DB_PASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Koneksi database gagal: " . $e->getMessage());
}

// Ambil jumlah daftar lapangan
$stmtlapangan = $pdo->query("SELECT COUNT(*) as total_lapangan FROM lapangan");
$totallapangan = $stmtlapangan->fetch(PDO::FETCH_ASSOC)['total_lapangan'];

// Ambil jumlah transaksi
$stmtTransactions = $pdo->query("SELECT COUNT(*) as total_transactions FROM transactions");
$totalTransactions = $stmtTransactions->fetch(PDO::FETCH_ASSOC)['total_transactions'];

// Include header
include __DIR__ . '/../layout/header.php';
include __DIR__ . '/../layout/sidebar.php';
?>

<div class="ml-64 min-h-screen">
    <!-- Main Content -->
    <main class="p-8">
        <!-- Header Content -->
        <div class="items-center mb-8">
            <h1 class="text-2xl font-bold text-gray-800">Dashboard</h1>
        </div>

        <!-- Statistics Cards -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
            <!-- Total Card Daftar Lapangan -->
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                <div class="flex justify-between items-start">
                    <div class="bg-yellow-100 p-5 px-6 rounded-full">
                    <i class="fas fa-basketball-ball text-yellow-500 text-5xl"></i>
                    </div>
                    <div>
                        <h3 class="text-gray-500 font-medium">Total Lapangan</h3>
                        <p class="text-4xl font-bold mt-2 text-right"><?= $totallapangan ?></p>
                    </div>
                </div>
            </div>

            <!-- Total Transaksi Card -->
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                <div class="flex justify-between items-start">
                    <div class="bg-green-100 p-5 px-6 rounded-full">
                        <i class="fas fa-file-invoice-dollar text-green-600 text-5xl"></i>
                    </div>
                    <div>
                        <h3 class="text-gray-500 font-medium">Total Transaksi</h3>
                        <p class="text-4xl font-bold mt-2 text-right"><?= $totalTransactions ?></p>
                    </div>
                </div>
            </div>
        </div>
    </main>
</div>

<?php
// Include footer
include __DIR__ . '/../layout/footer.php';
?>

<script>
    // Toggle user dropdown
    const userMenuButton = document.getElementById('user-menu');
    const userDropdown = document.getElementById('user-dropdown');
    
    userMenuButton.addEventListener('click', function() {
        const isExpanded = this.getAttribute('aria-expanded') === 'true';
        this.setAttribute('aria-expanded', !isExpanded);
        userDropdown.classList.toggle('hidden');
    });

    // Close dropdown when clicking outside
    document.addEventListener('click', function(event) {
        if (!userMenuButton.contains(event.target) && !userDropdown.contains(event.target)) {
            userMenuButton.setAttribute('aria-expanded', 'false');
            userDropdown.classList.add('hidden');
        }
    });

    // Toggle mobile menu
    const mobileMenuButton = document.getElementById('mobile-menu-button');
    const mobileMenu = document.getElementById('mobile-menu');
    
    mobileMenuButton.addEventListener('click', function() {
        const isExpanded = this.getAttribute('aria-expanded') === 'true';
        this.setAttribute('aria-expanded', !isExpanded);
        mobileMenu.classList.toggle('hidden');
    });
</script>