<?php
// CEGAH MULTIPLE INCLUSION - Tambahkan di paling atas
if (defined('CONFIG_LOADED')) {
    return; // Stop eksekusi jika sudah di-load
}
define('CONFIG_LOADED', true);

// Konfigurasi Database dan Aplikasi

// Aktifkan error reporting (untuk development)
error_reporting(E_ALL);
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);

// Waktu default
date_default_timezone_set('Asia/Jakarta');

// Mulai session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Koneksi database - TAMBAH PENGCECEKAN defined()
if (!defined('DB_HOST')) define('DB_HOST', 'localhost');
if (!defined('DB_USER')) define('DB_USER', 'root');
if (!defined('DB_PASS')) define('DB_PASS', '');
if (!defined('DB_NAME')) define('DB_NAME', 'barbershop_db');
if (!defined('DB_PORT')) define('DB_PORT', 3306);

// Fungsi sanitasi input
if (!function_exists('sanitize')) {
    function sanitize($data) {
        global $conn;
        if (is_array($data)) {
            return array_map('sanitize', $data);
        }
        
        $data = trim($data);
        $data = stripslashes($data);
        $data = htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
        
        if (isset($conn) && $conn instanceof mysqli) {
            $data = mysqli_real_escape_string($conn, $data);
        }
        
        return $data;
    }
}

// Fungsi validasi tanggal
if (!function_exists('validateDate')) {
    function validateDate($date, $format = 'Y-m-d') {
        $d = DateTime::createFromFormat($format, $date);
        return $d && $d->format($format) === $date;
    }
}

// Fungsi format uang
if (!function_exists('formatRupiah')) {
    function formatRupiah($amount) {
        return 'Rp ' . number_format($amount, 0, ',', '.');
    }
}

// Koneksi ke database - Cek apakah koneksi sudah ada
if (!isset($conn)) {
    try {
        $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME, DB_PORT);
        
        if ($conn->connect_error) {
            throw new Exception("Koneksi database gagal: " . $conn->connect_error);
        }
        
        $conn->set_charset("utf8mb4");
        
    } catch (Exception $e) {
        die("Database error: " . $e->getMessage());
    }
}

// Kategori pengeluaran default
if (!isset($expense_categories)) {
    $expense_categories = [
        'Gaji Karyawan' => 'Gaji Karyawan',
        'Bahan Habis Pakai' => 'Bahan Habis Pakai',
        'Sewa Tempat' => 'Sewa Tempat',
        'Listrik & Air' => 'Listrik & Air',
        'Peralatan' => 'Peralatan',
        'Internet' => 'Internet',
        'Pajak' => 'Pajak',
        'Transportasi' => 'Transportasi',
        'Marketing' => 'Marketing',
        'Lain-lain' => 'Lain-lain'
    ];
}

// Metode pembayaran
if (!isset($payment_methods)) {
    $payment_methods = [
        'Cash' => 'Cash',
        'Transfer Bank' => 'Transfer Bank',
        'E-Wallet' => 'E-Wallet',
        'Kartu Kredit' => 'Kartu Kredit',
        'Kartu Debit' => 'Kartu Debit'
    ];
}

// Cek login untuk halaman yang membutuhkan autentikasi
if (!isset($_SESSION['loggedin'])) {
    $_SESSION['loggedin'] = false; // Default value
}

$public_pages = ['login.php', 'register.php', 'forgot-password.php'];
$current_page = basename($_SERVER['PHP_SELF']);

if (!$_SESSION['loggedin'] && !in_array($current_page, $public_pages)) {
    header('Location: login.php');
    exit;
}

// Inisialisasi variabel session messages
if (!isset($_SESSION['messages'])) {
    $_SESSION['messages'] = [
        'success' => [],
        'error' => [],
        'warning' => [],
        'info' => []
    ];
}

// Fungsi untuk menambahkan pesan flash
if (!function_exists('addFlashMessage')) {
    function addFlashMessage($type, $message) {
        if (!in_array($type, ['success', 'error', 'warning', 'info'])) {
            $type = 'info';
        }
        $_SESSION['messages'][$type][] = $message;
    }
}

// Fungsi untuk menampilkan pesan flash
if (!function_exists('displayFlashMessages')) {
    function displayFlashMessages() {
        if (!empty($_SESSION['messages'])) {
            foreach ($_SESSION['messages'] as $type => $messages) {
                if (!empty($messages)) {
                    echo '<div class="alert alert-' . $type . ' alert-dismissible fade show" role="alert">';
                    foreach ($messages as $message) {
                        echo htmlspecialchars($message) . '<br>';
                    }
                    echo '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>';
                    echo '</div>';
                }
            }
            // Clear messages setelah ditampilkan
            $_SESSION['messages'] = [
                'success' => [],
                'error' => [],
                'warning' => [],
                'info' => []
            ];
        }
    }
}
?>