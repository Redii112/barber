<?php
include 'config.php';

// Ambil data untuk dashboard
$today = date('Y-m-d');
$totalCustomers = 0;
$totalRevenue = 0;
$totalExpenses = 500000; // Default value

// Query untuk statistik hari ini
$sql = "SELECT COUNT(DISTINCT id) as total_customers, 
               COALESCE(SUM(total_amount), 0) as total_revenue 
        FROM transactions 
        WHERE DATE(transaction_date) = '$today'";
$result = $conn->query($sql);
if ($result && $result->num_rows > 0) {
    $row = $result->fetch_assoc();
    $totalCustomers = $row['total_customers'];
    $totalRevenue = $row['total_revenue'];
}

$netProfit = $totalRevenue - $totalExpenses;
$profitMargin = $totalRevenue > 0 ? (($netProfit / $totalRevenue) * 100) : 0;

// Tentukan halaman yang akan ditampilkan
$page = isset($_GET['page']) ? $_GET['page'] : 'dashboard';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kasir Barbershop - Modern POS System</title>
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>
    
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', 'Roboto', sans-serif;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
            background: #000;
            color: #fff;
        }
        
        .card {
            border-radius: 0.5rem;
            overflow: hidden;
        }
        
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 0.375rem;
            font-weight: 500;
            transition: all 0.2s;
            cursor: pointer;
            border: none;
            outline: none;
        }
        
        .btn-primary {
            background: linear-gradient(to right, #FFD700, #FFA500);
            color: #000;
            padding: 0.75rem 1.5rem;
        }
        
        .btn-primary:hover {
            background: linear-gradient(to right, #FFA500, #FF8C00);
        }
        
        .btn-secondary {
            background: #27272a;
            color: #fff;
            padding: 0.75rem 1.5rem;
        }
        
        .input {
            width: 100%;
            padding: 0.75rem;
            border-radius: 0.375rem;
            background: #27272a;
            border: 1px solid #3f3f46;
            color: #fff;
            outline: none;
        }
        
        .input:focus {
            border-color: #FFD700;
        }
        
        .badge {
            display: inline-flex;
            align-items: center;
            padding: 0.25rem 0.75rem;
            border-radius: 9999px;
            font-size: 0.75rem;
            font-weight: 600;
        }
        
        .badge-success {
            background: #22c55e;
            color: #fff;
        }
        
        .badge-secondary {
            background: #FFD700;
            color: #000;
        }
        
        .modal {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.8);
            display: none;
            align-items: center;
            justify-content: center;
            z-index: 999;
            padding: 1rem;
        }
        
        .modal-content {
            background: #18181b;
            border: 1px solid #3f3f46;
            border-radius: 0.5rem;
            width: 100%;
            max-width: 500px;
            max-height: 90vh;
            overflow-y: auto;
        }
        
        .icon {
            width: 24px;
            height: 24px;
            stroke-width: 2;
        }
        
        .icon-sm {
            width: 16px;
            height: 16px;
        }
    </style>
</head>
<body>
    <div id="root">
        <?php
switch($page) {
    case 'dashboard':
        include 'dashboard.php';
        break;
    case 'transaction':
        include 'transaction.php';
        break;
    case 'expenses':
        include 'expenses.php';
        break;
    case 'reports':
        include 'reports.php';
        break;
    case 'journal':
        include 'journal.php';
        break;
    case 'labarugi': // INI HARUS ADA
        include 'labarugi.php';
        break;
    case 'profile':
        include 'profile.php';
        break;
    default:
        include 'dashboard.php';
}
?>
    </div>

    <script>
        // Inisialisasi ikon Lucide
        lucide.createIcons();
        
        // Fungsi untuk menampilkan/menyembunyikan modal
        function toggleModal(modalId, show) {
            const modal = document.getElementById(modalId);
            if (modal) {
                modal.style.display = show ? 'flex' : 'none';
            }
        }
        
        // Event listener untuk semua tombol dengan data-action
        document.addEventListener('DOMContentLoaded', function() {
            // Tombol logout
            document.querySelectorAll('[data-action="logout"]').forEach(button => {
                button.addEventListener('click', function() {
                    if (confirm('Apakah Anda yakin ingin logout?')) {
                        window.location.href = 'logout.php';
                    }
                });
            });
            
            // Tombol untuk membuka modal transaksi baru
            document.querySelectorAll('[data-action="new-transaction"]').forEach(button => {
                button.addEventListener('click', function() {
                    toggleModal('transaction-modal', true);
                });
            });
            
            // Tombol tutup modal
            document.querySelectorAll('[data-action="close-modal"]').forEach(button => {
                button.addEventListener('click', function() {
                    const modalId = this.getAttribute('data-modal');
                    toggleModal(modalId, false);
                });
            });
        });
        
        // Fungsi untuk format angka ke Rupiah
        function formatRupiah(angka) {
            if (!angka) return 'Rp 0';
            return 'Rp ' + angka.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
        }
    </script>
</body>
</html>