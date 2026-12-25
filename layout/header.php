<!-- Struktur dasar dokumen HTML -->
<!DOCTYPE html>
<html lang="en">
<head>
    <!-- Metadata dan judul halaman -->
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($pageTitle) ? $pageTitle : 'Admin HoopTime!'; ?></title>

    <!-- Import Tailwind CSS via CDN -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Import Font Awesome untuk ikon -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Import DataTables CSS untuk tabel interaktif -->
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.11.5/css/jquery.dataTables.css">

    <!-- Import jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <!-- Import DataTables JS -->
    <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.js"></script>
</head>

<!-- Body utama halaman admin -->
<body class="bg-gray-100 font-sans">

    <!-- Navbar utama -->
    <nav class="bg-yellow-800 shadow-sm fixed w-full z-10">
        <div class="max-w-full px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">

                <!-- Logo dan judul -->
                <div class="flex items-center">
                    <div class="flex-shrink-0 flex items-center">
                        <img src="/basketball_test/img/logo_basket.png" alt="Logo" class="h-8 w-8 mr-2 rounded-full object-cover">
                        <span class="text-xl font-bold text-white">Admin HoopTime!</span>
                    </div>
                </div>

                <!-- Menu dropdown (desktop) -->
                <div class="hidden md:ml-6 md:flex md:items-center">
                    <div class="ml-4 flex items-center md:ml-6">

                        <!-- Dropdown profil -->
                        <div class="ml-3 relative">
                            <div>
                                <button type="button" class="max-w-xs bg-yellow-700 rounded-full flex items-center text-sm focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-yellow-500" id="user-menu" aria-expanded="false" aria-haspopup="true">
                                    <span class="sr-only">Open user menu</span>
                                    <div class="h-8 w-8 rounded-full bg-yellow-600 flex items-center justify-center text-white">
                                        <i class="fas fa-user"></i>
                                    </div>
                                </button>
                            </div>
                            
                            <!-- Dropdown isi -->
                            <div class="origin-top-right absolute right-0 mt-2 w-48 rounded-md shadow-lg py-1 bg-white ring-1 ring-black ring-opacity-5 hidden" role="menu" aria-orientation="vertical" aria-labelledby="user-menu" id="user-dropdown">
                                <div class="px-4 py-2 text-sm text-gray-700 border-b">
                                    <p class="font-medium"><?php echo isset($_SESSION['user_email']) ? htmlspecialchars($_SESSION['user_email']) : 'Admin'; ?></p>
                                </div>
                                <a href="../logout.php" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100" role="menuitem">
                                    <i class="fas fa-sign-out-alt mr-2"></i> Logout
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Tombol menu mobile -->
                <div class="-mr-2 flex items-center md:hidden">
                    <button type="button" class="bg-yellow-700 inline-flex items-center justify-center p-2 rounded-md text-white hover:text-white hover:bg-yellow-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-yellow-500" id="mobile-menu-button" aria-expanded="false">
                        <span class="sr-only">Open main menu</span>
                        <i class="fas fa-bars"></i>
                    </button>
                </div>
            </div>
        </div>
        
        <!-- Menu mobile dropdown -->
        <div class="md:hidden hidden bg-yellow-700" id="mobile-menu">
            <div class="pt-2 pb-3 space-y-1 px-4">

                <!-- Info profil (mobile) -->
                <div class="flex items-center px-3 py-3 border-b border-yellow-600">
                    <div class="h-10 w-10 rounded-full bg-yellow-600 flex items-center justify-center text-white mr-3">
                        <i class="fas fa-user"></i>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-white"><?php echo isset($_SESSION['user_email']) ? htmlspecialchars($_SESSION['user_email']) : 'Admin'; ?></p>
                    </div>
                </div>

                <!-- Link navigasi (mobile) -->
                <a href="dashboard.php" class="block px-3 py-2 rounded-md text-base font-medium text-white hover:bg-yellow-600">
                    <i class="fas fa-tachometer-alt mr-2"></i> Dashboard
                </a>
                <a href="kelola_lapangan.php" class="block px-3 py-2 rounded-md text-base font-medium text-white hover:bg-yellow-600">
                    <i class="fas fa-tools mr-2"></i> Kelola Data Lapangan
                </a>
                <a href="kelola_transaksi.php" class="block px-3 py-2 rounded-md text-base font-medium text-white hover:bg-yellow-600">
                    <i class="fas fa-receipt mr-2"></i> Kelola Transaksi
                </a>
                <a href="/../logout.php" class="block px-3 py-2 rounded-md text-base font-medium text-white hover:bg-yellow-600">
                    <i class="fas fa-sign-out-alt mr-2"></i> Logout
                </a>
            </div>
        </div>
    </nav>

    <!-- Container utama konten halaman -->
    <div class="flex">

        <!-- Konten utama halaman -->
        <div class="flex-1 pt-16">
            <!-- Main content will be included here -->
