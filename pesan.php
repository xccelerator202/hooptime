<?php
// Include konfigurasi database
require_once('config/database.php');

// Membuat koneksi ke database
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

// Cek apakah koneksi berhasil
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Jika request adalah AJAX untuk mendapatkan jam yang sudah dibooking
if (isset($_GET['action']) && $_GET['action'] === 'get_times') {
    $tanggal = $_GET['tanggal'] ?? '';
    $lapangan_id = $_GET['id'] ?? 0; // Ambil id lapangan dari URL
    $booked = [];

    // Jika data tanggal dan id lapangan tersedia
    if (!empty($tanggal) && !empty($lapangan_id)) {
        // Ambil semua jam booking untuk tanggal dan lapangan tertentu
        $stmt = $conn->prepare("SELECT jam FROM transactions WHERE tanggal = ? AND id_lapangan = ? AND status <> 'REJECT' ");
        $stmt->bind_param("si", $tanggal, $lapangan_id);
        $stmt->execute();
        $res = $stmt->get_result();

        while ($row = $res->fetch_assoc()) {
            // Jika 1 transaksi memiliki banyak jam, pisahkan dengan koma
            $jam_arr = explode(', ', $row['jam']);
            foreach ($jam_arr as $jam) {
                $booked[] = $jam;
            }
        }
        $stmt->close();
    }

    // Kirim data dalam bentuk JSON
    echo json_encode($booked);
    exit;
}

// Ambil id lapangan dari URL
$id = isset($_GET['id']) ? $_GET['id'] : 0;

// Ambil detail data lapangan berdasarkan id
$sql = "SELECT * FROM lapangan WHERE id = $id";
$result = $conn->query($sql);
if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    $nama_lapangan = $row['nama_lapangan'];
    $harga = $row['harga'];
} else {
    // Jika tidak ditemukan, tampilkan pesan dan hentikan eksekusi
    echo "Lapangan tidak ditemukan.";
    exit();
}

// Proses saat form disubmit (POST)
$bookingSuccess = false;
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Ambil data dari form
    $customer_name = $_POST['customer_name'];
    $email = $_POST['email'];
    $booking_date = $_POST['booking_date'];
    $booking_time = $_POST['booking_time'];
    $payment_proof = '';

    // Upload bukti pembayaran jika ada
    if (isset($_FILES['payment_proof']) && $_FILES['payment_proof']['error'] == 0) {
        $payment_proof = 'uploads/' . $_FILES['payment_proof']['name'];
        move_uploaded_file($_FILES['payment_proof']['tmp_name'], $payment_proof);
    }

    // Simpan data booking ke database
    $sql = "INSERT INTO transactions (id_lapangan, customer_name, email, tanggal, jam, status, bukti_pembayaran) 
            VALUES ('$id', '$customer_name', '$email', '$booking_date', '$booking_time', 'PENDING', '$payment_proof')";

    if ($conn->query($sql) === TRUE) {
        $bookingSuccess = true; // Jika berhasil
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}

// Set judul halaman
$pageTitle = "Booking Lapangan $nama_lapangan";

// Include header layout
include __DIR__ . '/user_layout/header.php';
?>

<!-- Bagian konten halaman -->
<section class="max-w-7xl mx-auto py-10 px-6 h-full">
    <div class="mb-8">
        <!-- Tombol kembali -->
        <a href="index.php" class="inline-block mt-4 text-white hover:bg-yellow-800 btn bg-yellow-600 p-3 rounded-lg shadow-md">< Kembali ke Beranda</a>
    </div>

    <!-- Form Booking -->
    <div class="bg-white border border-gray-300 rounded-lg shadow-lg p-6">
        <h1 class="text-3xl font-bold text-gray-800 mb-4">Formulir Sewa Lapangan</h1>

        <form method="POST" enctype="multipart/form-data">
            <!-- Input nama dan email -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <div>
                    <label for="customer_name" class="block text-gray-700">Nama Customer</label>
                    <input type="text" id="customer_name" name="customer_name" class="w-full p-3 border border-gray-300 rounded-lg mt-2" required>
                </div>
                <div>
                    <label for="email" class="block text-gray-700">Email</label>
                    <input type="email" id="email" name="email" class="w-full p-3 border border-gray-300 rounded-lg mt-2" required>
                </div>
            </div>

            <!-- Input tanggal booking -->
            <div class="mb-6">
                <label for="booking_date" class="block text-gray-700">Tanggal Booking</label>
                <input type="date" id="booking_date" name="booking_date" class="w-full p-3 border border-gray-300 rounded-lg mt-2" required>
            </div>

            <!-- Info lapangan dan harga -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <div>
                    <label class="block text-gray-700">Daftar Lapangan</label>
                    <input type="text" class="w-full p-3 border border-gray-300 rounded-lg mt-2" value="<?php echo $nama_lapangan; ?>" readonly>
                </div>
                <div>
                    <label class="block text-gray-700">Harga Sewa per Jam</label>
                    <input type="text" class="w-full p-3 border border-gray-300 rounded-lg mt-2" value="Rp <?php echo number_format($harga, 0, ',', '.'); ?>" readonly>
                </div>
            </div>

            <!-- Pilihan jam booking -->
            <div class="mb-6" id="jam-container" style="display: none;">
                <label class="block text-gray-700 mb-2">Pilih Jam Booking</label>
                <div class="grid grid-cols-3 md:grid-cols-4 gap-4" id="jam-slot"></div>
                <input type="hidden" id="booking_time" name="booking_time" required>
            </div>

            <!-- Upload bukti pembayaran -->
            <div class="mb-6">
                <label for="payment_proof" class="block text-gray-700">Upload Bukti Bayar (No. Rek: 123456789102 A/N JOVAN VIKESHA R)</label>
                <input type="file" id="payment_proof" name="payment_proof" class="w-full p-3 border border-gray-300 rounded-lg mt-2" required>
            </div>

            <!-- Tombol submit -->
            <button type="submit" class="w-full py-3 px-6 bg-yellow-600 text-white rounded-lg hover:bg-yellow-800">Pesan</button>
        </form>
    </div>
</section>

<!-- Jika booking berhasil, tampilkan notifikasi menggunakan SweetAlert -->
<?php if ($bookingSuccess): ?>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
Swal.fire({
    title: 'Berhasil!',
    text: 'Booking berhasil dibuat!',
    icon: 'success',
    confirmButtonText: 'OK'
}).then((result) => {
    if (result.isConfirmed) {
        window.location.href = 'cek_pesanan.php'; // Redirect setelah OK ditekan
    }
});
</script>
<?php endif; ?>

<script>
// Script untuk menampilkan jam yang tersedia saat tanggal dipilih
document.getElementById('booking_date').addEventListener('change', function () {
    const date = this.value;
    const jamContainer = document.getElementById('jam-container');
    const jamSlot = document.getElementById('jam-slot');
    jamSlot.innerHTML = '';

    if (!date) return;

    // Ambil data jam yang sudah dibooking dari server
    fetch(`?action=get_times&tanggal=${date}&id=<?= $id ?>`)
        .then(response => response.json())
        .then(data => {
            jamContainer.style.display = 'block';

            for (let i = 9; i < 21; i++) {
                const start = `${String(i).padStart(2, '0')}:00`;
                const end = `${String(i + 1).padStart(2, '0')}:00`;
                const range = `${start} - ${end}`;
                const isBooked = data.includes(range); // Cek apakah jam sudah dibooking

                // Buat tombol slot jam
                const btn = document.createElement('button');
                btn.type = 'button';
                btn.className = `time-slot w-full p-3 rounded-lg text-center ${isBooked ? 'bg-red-500 text-white cursor-not-allowed' : 'bg-white border border-gray-400 hover:bg-yellow-100'}`;
                btn.disabled = isBooked;
                btn.innerText = range;
                btn.setAttribute('data-time', range);

                // Jika belum dibooking, bisa diklik untuk memilih
                if (!isBooked) {
                    btn.addEventListener('click', function () {
                        document.querySelectorAll('.time-slot').forEach(b => b.classList.remove('bg-yellow-300'));
                        btn.classList.add('bg-yellow-300');
                        document.getElementById('booking_time').value = range;
                    });
                }

                jamSlot.appendChild(btn);
            }
        });
});
</script>

<?php
// Include footer layout
include __DIR__ . '/user_layout/footer.php';
?>
