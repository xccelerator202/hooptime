<?php
// Memulai session untuk memastikan session aktif sebelum dihancurkan
session_start();

// Menghapus semua data session yang tersimpan
session_destroy();

// Mengarahkan pengguna kembali ke halaman beranda setelah logout
header('Location: index.php');

// Menghentikan eksekusi script setelah redirect
exit;
