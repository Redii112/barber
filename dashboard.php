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
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Barber Shop</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
</head>
<body class="bg-black text-white min-h-screen">
<div class="min-h-screen bg-black p-4 pb-24">
    <!-- Header dengan Notifikasi -->
    <div class="mb-6 pt-2">
        <h1 class="text-white text-2xl font-bold mb-1">Dashboard Kasir</h1>
        <p class="text-gray-400"><?php echo date('l, d F Y'); ?></p>
        
        <!-- Notifikasi Success/Error -->
        <?php if (isset($_GET['success'])): ?>
            <div class="mt-4 p-3 bg-green-900/50 border border-green-700 text-green-300 rounded animate-pulse">
                <div class="flex items-center gap-2">
                    <i data-lucide="check-circle" class="icon-sm text-green-500"></i>
                    <span><?php echo htmlspecialchars($_GET['success']); ?></span>
                </div>
            </div>
        <?php endif; ?>
        
        <?php if (isset($_GET['error'])): ?>
            <div class="mt-4 p-3 bg-red-900/50 border border-red-700 text-red-300 rounded animate-pulse">
                <div class="flex items-center gap-2">
                    <i data-lucide="alert-circle" class="icon-sm text-red-500"></i>
                    <span><?php echo htmlspecialchars($_GET['error']); ?></span>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <!-- Quick Actions -->
    <div class="grid grid-cols-2 gap-3 mb-6">
        <button data-action="new-transaction" class="btn btn-primary flex items-center justify-center gap-2" style="height: 3rem;">
            <i data-lucide="plus" class="icon-sm"></i>
            Transaksi Baru
        </button>
        
        <a href="?page=expenses" class="btn flex items-center justify-center gap-2" style="background: #ef4444; color: #fff; height: 3rem;">
            <i data-lucide="trending-down" class="icon-sm"></i>
            Catat Pengeluaran
        </a>
    </div>

    <!-- Statistik Cards -->
    <div class="grid grid-cols-2 gap-4 mb-6">
        <div class="card bg-zinc-900 border border-zinc-800 p-4 hover:border-amber-500 transition-colors">
            <div class="flex items-start justify-between mb-2">
                <i data-lucide="dollar-sign" class="icon text-amber-500"></i>
                <div class="flex items-center gap-1 text-green-500 text-sm">
                    <i data-lucide="arrow-up" class="icon-sm"></i>
                    <span>18%</span>
                </div>
            </div>
            <div class="text-white text-xl font-semibold mb-1">
                Rp <?php echo number_format($totalRevenue, 0, ',', '.'); ?>
            </div>
            <div class="text-gray-400 text-sm">Pendapatan Hari Ini</div>
        </div>

        <div class="card bg-zinc-900 border border-zinc-800 p-4 hover:border-red-500 transition-colors">
            <div class="flex items-start justify-between mb-2">
                <i data-lucide="trending-down" class="icon text-red-500"></i>
                <div class="flex items-center gap-1 text-red-500 text-sm">
                    <i data-lucide="arrow-up" class="icon-sm"></i>
                    <span>12%</span>
                </div>
            </div>
            <div class="text-white text-xl font-semibold mb-1">
                Rp <?php echo number_format($totalExpenses, 0, ',', '.'); ?>
            </div>
            <div class="text-gray-400 text-sm">Pengeluaran Hari Ini</div>
        </div>

        <div class="card border border-amber-500/20 col-span-2 p-4 hover:border-amber-500 transition-colors"
             style="background: linear-gradient(to bottom right, rgba(255, 215, 0, 0.1), rgba(26, 35, 126, 0.1))">
            <div class="flex items-start justify-between mb-2">
                <i data-lucide="wallet" class="icon text-amber-500"></i>
                <div class="text-amber-500 font-semibold flex items-center gap-1">
                    <i data-lucide="<?php echo $profitMargin > 0 ? 'trending-up' : 'trending-down'; ?>" class="icon-sm"></i>
                    <?php echo number_format($profitMargin, 1); ?>%
                </div>
            </div>
            <div class="text-white text-2xl font-bold mb-1">
                Rp <?php echo number_format($netProfit, 0, ',', '.'); ?>
            </div>
            <div class="text-gray-400">Profit Bersih Hari Ini</div>
        </div>
    </div>

    <!-- Info Cards -->
    <div class="space-y-4 mb-6">
        <div class="card bg-zinc-900 border border-zinc-800 p-4 hover:border-blue-500 transition-colors">
            <div class="flex items-center justify-between mb-3">
                <div class="flex items-center gap-3">
                    <i data-lucide="users" class="icon text-blue-500"></i>
                    <h3 class="text-white font-semibold">Total Pelanggan</h3>
                </div>
                <a href="?page=transaction" class="text-gray-400 hover:text-white text-sm">
                    Lihat semua
                </a>
            </div>
            <div class="text-white text-3xl font-bold"><?php echo $totalCustomers; ?></div>
            <p class="text-gray-400 text-sm">Hari ini</p>
        </div>

        <div class="card bg-zinc-900 border border-zinc-800 p-4 hover:border-green-500 transition-colors">
            <div class="flex items-center justify-between mb-3">
                <div class="flex items-center gap-3">
                    <i data-lucide="scissors" class="icon text-green-500"></i>
                    <h3 class="text-white font-semibold">Layanan Terfavorit</h3>
                </div>
                <span class="badge badge-secondary">Popular</span>
            </div>
            <?php
            // Cari layanan paling banyak dipakai hari ini
            $popularService = $conn->query("
                SELECT s.name, COUNT(td.id) as total 
                FROM transaction_details td 
                JOIN services s ON td.service_id = s.id 
                JOIN transactions t ON td.transaction_id = t.id 
                WHERE DATE(t.transaction_date) = '$today' 
                GROUP BY s.id 
                ORDER BY total DESC 
                LIMIT 1
            ");
            
            $serviceName = "Belum ada data";
            $serviceCount = 0;
            
            if ($popularService->num_rows > 0) {
                $service = $popularService->fetch_assoc();
                $serviceName = $service['name'];
                $serviceCount = $service['total'];
            } else {
                // Fallback ke default
                $defaultService = $conn->query("SELECT name FROM services WHERE popular = 1 LIMIT 1");
                if ($defaultService->num_rows > 0) {
                    $service = $defaultService->fetch_assoc();
                    $serviceName = $service['name'];
                    $serviceCount = 12; // Default value
                }
            }
            ?>
            <div class="text-white text-xl font-semibold mb-1"><?php echo $serviceName; ?></div>
            <p class="text-gray-400 text-sm"><?php echo $serviceCount; ?> kali digunakan hari ini</p>
        </div>

        <!-- Card Transaksi Terbaru -->
        <div class="card bg-zinc-900 border border-zinc-800 p-4 hover:border-purple-500 transition-colors">
            <div class="flex items-center justify-between mb-3">
                <div class="flex items-center gap-3">
                    <i data-lucide="clock" class="icon text-purple-500"></i>
                    <h3 class="text-white font-semibold">Transaksi Terbaru</h3>
                </div>
                <a href="?page=transaction" class="text-gray-400 hover:text-white text-sm">
                    Lihat semua
                </a>
            </div>
            
            <?php
            $recentTransactions = $conn->query("
                SELECT t.customer_name, t.total_amount, t.transaction_date 
                FROM transactions t 
                WHERE DATE(t.transaction_date) = '$today' 
                ORDER BY t.transaction_date DESC 
                LIMIT 3
            ");
            
            if ($recentTransactions->num_rows > 0):
                while($tx = $recentTransactions->fetch_assoc()):
            ?>
                <div class="flex justify-between items-center py-2 border-b border-zinc-800 last:border-0">
                    <div>
                        <div class="text-white text-sm"><?php echo $tx['customer_name']; ?></div>
                        <div class="text-gray-400 text-xs">
                            <?php echo date('H:i', strtotime($tx['transaction_date'])); ?>
                        </div>
                    </div>
                    <div class="text-amber-500 font-semibold">
                        Rp <?php echo number_format($tx['total_amount'], 0, ',', '.'); ?>
                    </div>
                </div>
            <?php 
                endwhile;
            else: 
            ?>
                <div class="text-center py-4">
                    <i data-lucide="receipt" class="icon text-gray-400 mx-auto mb-2"></i>
                    <p class="text-gray-400 text-sm">Belum ada transaksi hari ini</p>
                </div>
            <?php endif; ?>
        </div>

        <!-- Card Laporan Laba Rugi - Tambahan Baru -->
        <div class="card bg-zinc-900 border border-zinc-800 p-4 hover:border-amber-500 transition-colors">
            <div class="flex items-center justify-between mb-3">
                <div class="flex items-center gap-3">
                    <div class="bg-amber-500/20 p-2 rounded-lg">
                        <i data-lucide="trending-up" class="icon text-amber-500"></i>
                    </div>
                    <div>
                        <h3 class="text-white font-semibold">Laporan Laba Rugi</h3>
                        <p class="text-gray-400 text-sm mt-1">Analisis keuangan bulanan</p>
                    </div>
                </div>
                <a href="?page=labarugi" class="bg-amber-500 text-black px-3 py-1 rounded-lg text-sm font-medium hover:bg-yellow-400 transition-colors">
                    Buka
                </a>
            </div>
            
            <div class="mt-4 grid grid-cols-2 gap-3">
                <div class="bg-zinc-800 p-3 rounded">
                    <p class="text-gray-400 text-xs">Bulan Ini</p>
                    <p class="text-white font-semibold mt-1"><?= date('F Y') ?></p>
                </div>
                <div class="bg-zinc-800 p-3 rounded">
                    <p class="text-gray-400 text-xs">Aksi Cepat</p>
                    <div class="flex gap-1 mt-1">
                        <button onclick="window.location.href='?page=labarugi&bulan=<?= date('m') ?>&tahun=<?= date('Y') ?>'" 
                                class="text-xs bg-amber-500/20 text-amber-500 px-2 py-1 rounded">
                            Lihat
                        </button>
                        <button onclick="window.print()" 
                                class="text-xs bg-blue-500/20 text-blue-500 px-2 py-1 rounded">
                            Cetak
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Info Tambahan -->
    <div class="grid grid-cols-2 gap-4">
        <div class="card bg-zinc-900 border border-zinc-800 p-4 hover:border-yellow-500 transition-colors">
            <div class="flex items-center gap-2 mb-2">
                <i data-lucide="bar-chart-3" class="icon text-yellow-500"></i>
                <div class="text-gray-400 text-sm">Rata-rata</div>
            </div>
            <div class="text-white text-lg font-semibold">
                <?php
                $avg = $totalCustomers > 0 ? $totalRevenue / $totalCustomers : 0;
                echo 'Rp ' . number_format($avg, 0, ',', '.');
                ?>
            </div>
            <div class="text-gray-500 text-sm">per pelanggan</div>
        </div>
        
        <div class="card bg-zinc-900 border border-zinc-800 p-4 hover:border-cyan-500 transition-colors">
            <div class="flex items-center gap-2 mb-2">
                <i data-lucide="calendar-clock" class="icon text-cyan-500"></i>
                <div class="text-gray-400 text-sm">Waktu</div>
            </div>
            <div class="text-white text-lg font-semibold">08:00 - 18:00</div>
            <div class="text-gray-500 text-sm">jam operasional</div>
        </div>
    </div>
</div>

<!-- Modal Transaksi Baru -->
<div id="transaction-modal" class="modal">
    <div class="modal-content">
        <div class="p-4 border-b border-zinc-800 flex justify-between items-center">
            <h3 class="text-white font-semibold">Transaksi Baru</h3>
            <button data-action="close-modal" data-modal="transaction-modal" class="text-gray-400 hover:text-white">
                <i data-lucide="x" class="icon"></i>
            </button>
        </div>
        <div class="p-4">
            <form action="process_transaction.php" method="POST" id="transaction-form">
                <div class="mb-4">
                    <label class="text-gray-400 mb-2 block">Nama Pelanggan *</label>
                    <input type="text" name="customer_name" class="input" placeholder="Masukkan nama pelanggan" required>
                </div>
                
                <div class="mb-4">
                    <label class="text-gray-400 mb-2 block">Pilih Barber *</label>
                    <select name="barber_id" class="input" required>
                        <option value="">Pilih Barber</option>
                        <?php
                        $barbers = $conn->query("SELECT * FROM barbers WHERE status = 'available'");
                        while($barber = $barbers->fetch_assoc()) {
                            $statusClass = $barber['status'] == 'available' ? 'text-green-500' : 'text-red-500';
                            echo "<option value='{$barber['id']}'>{$barber['name']} 
                                  <span class='{$statusClass}'>(" . ($barber['status'] == 'available' ? 'Tersedia' : 'Sibuk') . ")</span>
                                  </option>";
                        }
                        ?>
                    </select>
                </div>
                
                <div class="mb-4">
                    <label class="text-gray-400 mb-2 block">Pilih Layanan *</label>
                    <div id="service-error" class="text-red-500 text-sm mb-2 hidden">Pilih minimal satu layanan</div>
                    <div class="max-h-48 overflow-y-auto border border-zinc-800 rounded p-2">
                        <?php
                        $services = $conn->query("SELECT * FROM services");
                        while($service = $services->fetch_assoc()) {
                            $popularBadge = $service['popular'] ? "<span class='badge badge-secondary ml-2 text-xs'>Popular</span>" : "";
                            echo "<div class='flex items-center mb-2 p-2 hover:bg-zinc-800 rounded transition-colors'>
                                    <input type='checkbox' name='services[]' value='{$service['id']}' id='service_{$service['id']}' 
                                           data-price='{$service['price']}' class='mr-2 service-checkbox'>
                                    <label for='service_{$service['id']}' class='text-white flex-1 cursor-pointer flex items-center justify-between'>
                                        <span>{$service['name']}</span>
                                        <span class='text-amber-500'>Rp " . number_format($service['price'], 0, ',', '.') . "{$popularBadge}</span>
                                    </label>
                                  </div>";
                        }
                        ?>
                    </div>
                </div>
                
                <div class="mb-4">
                    <label class="text-gray-400 mb-2 block">Metode Pembayaran *</label>
                    <select name="payment_method" id="payment-method" class="input" required>
                        <option value="cash">Tunai</option>
                        <option value="qris">QRIS</option>
                        <option value="transfer">Transfer</option>
                    </select>
                </div>
                
                <div class="mb-4 hidden" id="cash-section">
                    <label class="text-gray-400 mb-2 block">Uang Diterima *</label>
                    <input type="number" id="cash-received" name="cash_received" class="input" placeholder="0" min="0">
                    <div class="mt-2">
                        <span class="text-gray-400">Kembalian: </span>
                        <span id="change-amount" class="text-amber-500">Rp 0</span>
                    </div>
                    <div id="cash-error" class="text-red-500 text-sm mt-1 hidden">Uang kurang dari total</div>
                </div>
                
                <div class="flex items-center justify-between mb-4 p-3 bg-zinc-800 rounded">
                    <div>
                        <span class="text-gray-400">Total</span>
                        <div id="service-count" class="text-gray-400 text-sm">0 layanan</div>
                    </div>
                    <div class="text-right">
                        <div id="display-total" class="text-amber-500 text-2xl font-bold">Rp 0</div>
                        <input type="hidden" id="total-input" name="total_amount" value="0">
                    </div>
                </div>
                
                <div class="flex justify-end gap-2">
                    <button type="button" data-action="close-modal" data-modal="transaction-modal" class="btn btn-secondary">Batal</button>
                    <button type="submit" id="submit-btn" class="btn btn-primary" disabled>
                        <i data-lucide="check" class="icon-sm mr-2"></i>
                        Simpan Transaksi
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Navigation dengan Menu Pengeluaran -->
<div class="fixed bottom-0 left-0 right-0 bg-zinc-900 border-t border-zinc-800" style="z-index: 50;">
    <div class="flex items-center justify-around h-20 max-w-md mx-auto">
        <?php
        // Update navItems untuk include expenses
       // Update navItems untuk include labarugi dengan 6 menu
$navItems = [
    ['id' => 'dashboard', 'label' => 'Home', 'icon' => 'home', 'active' => true],
    ['id' => 'transaction', 'label' => 'Penjualan', 'icon' => 'shopping-cart'],
    ['id' => 'expenses', 'label' => 'Biaya', 'icon' => 'dollar-sign'],
    ['id' => 'labarugi', 'label' => 'Profit', 'icon' => 'bar-chart-3'],  // Ikon chart untuk laba rugi
    ['id' => 'reports', 'label' => 'Laporan', 'icon' => 'file-text'],
    ['id' => 'profile', 'label' => 'Akun', 'icon' => 'user']
];

// Determine which page is active
$page = isset($_GET['page']) ? $_GET['page'] : 'dashboard';
        
        foreach ($navItems as $item) {
            $isActive = $page === $item['id'];
            echo "<a href='?page={$item['id']}' class='flex flex-col items-center justify-center gap-1 px-3 py-2 transition-all relative " . 
                 ($isActive ? 'text-amber-500' : 'text-gray-400') . "'>
                    <i data-lucide='{$item['icon']}' class='icon'></i>
                    <span class='text-xs " . ($isActive ? 'font-semibold' : '') . "'>
                        {$item['label']}
                    </span>
                    " . ($isActive ? "<div class='absolute bottom-0 left-1/2 transform -translate-x-1/2 w-8 h-1 bg-amber-500 rounded-t'></div>" : "") . "
                  </a>";
        }
        ?>
    </div>
</div>

<script>
// JavaScript untuk form transaksi - Enhanced
document.addEventListener('DOMContentLoaded', function() {
    const paymentMethod = document.getElementById('payment-method');
    const cashSection = document.getElementById('cash-section');
    const serviceCheckboxes = document.querySelectorAll('.service-checkbox');
    const totalInput = document.getElementById('total-input');
    const displayTotal = document.getElementById('display-total');
    const cashReceived = document.getElementById('cash-received');
    const changeAmount = document.getElementById('change-amount');
    const submitBtn = document.getElementById('submit-btn');
    const serviceError = document.getElementById('service-error');
    const cashError = document.getElementById('cash-error');
    const serviceCount = document.getElementById('service-count');
    const transactionForm = document.getElementById('transaction-form');

    // Toggle cash section
    if (paymentMethod && cashSection) {
        paymentMethod.addEventListener('change', function() {
            if (this.value === 'cash') {
                cashSection.style.display = 'block';
                cashReceived.setAttribute('required', 'required');
            } else {
                cashSection.style.display = 'none';
                cashReceived.removeAttribute('required');
            }
            validateForm();
        });
    }

    // Hitung total
    serviceCheckboxes.forEach(checkbox => {
        checkbox.addEventListener('change', function() {
            calculateTotal();
            validateForm();
        });
    });

    // Hitung kembalian
    if (cashReceived) {
        cashReceived.addEventListener('input', function() {
            calculateChange();
            validateForm();
        });
    }

    // Validasi form
    function validateForm() {
        const hasServices = document.querySelectorAll('.service-checkbox:checked').length > 0;
        const total = parseFloat(totalInput.value) || 0;
        const paymentMethodValue = paymentMethod.value;
        const cashValue = parseFloat(cashReceived.value) || 0;

        let isValid = hasServices && total > 0;

        if (paymentMethodValue === 'cash') {
            isValid = isValid && cashValue >= total;
            
            // Tampilkan/sembunyikan error cash
            if (cashError) {
                cashError.classList.toggle('hidden', cashValue >= total);
            }
        }

        // Tampilkan/sembunyikan error service
        if (serviceError) {
            serviceError.classList.toggle('hidden', hasServices);
        }

        // Enable/disable submit button
        if (submitBtn) {
            submitBtn.disabled = !isValid;
            submitBtn.innerHTML = isValid ? 
                '<i data-lucide="check" class="icon-sm mr-2"></i> Simpan Transaksi' :
                '<i data-lucide="lock" class="icon-sm mr-2"></i> Lengkapi Data';
        }

        return isValid;
    }

    // Fungsi hitung total
    function calculateTotal() {
        let total = 0;
        let count = 0;
        
        serviceCheckboxes.forEach(checkbox => {
            if (checkbox.checked) {
                const price = parseFloat(checkbox.getAttribute('data-price')) || 0;
                total += price;
                count++;
            }
        });
        
        if (displayTotal) {
            displayTotal.textContent = formatRupiah(total);
        }
        if (totalInput) {
            totalInput.value = total;
        }
        if (serviceCount) {
            serviceCount.textContent = count + ' layanan';
        }
        
        // Update kembalian jika cash received sudah diisi
        calculateChange();
        
        return total;
    }

    // Fungsi hitung kembalian
    function calculateChange() {
        const cashValue = parseFloat(cashReceived.value) || 0;
        const total = parseFloat(totalInput.value) || 0;
        const change = cashValue - total;
        
        if (changeAmount) {
            if (change >= 0) {
                changeAmount.textContent = formatRupiah(change);
                changeAmount.className = 'text-amber-500';
            } else {
                changeAmount.textContent = formatRupiah(Math.abs(change));
                changeAmount.className = 'text-red-500';
            }
        }
    }

    // Format Rupiah
    function formatRupiah(angka) {
        if (!angka && angka !== 0) return 'Rp 0';
        return 'Rp ' + Math.round(angka).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
    }

    // Validasi form sebelum submit
    if (transactionForm) {
        transactionForm.addEventListener('submit', function(e) {
            if (!validateForm()) {
                e.preventDefault();
                alert('Harap lengkapi semua data dengan benar!');
                return false;
            }
            
            // Konfirmasi sebelum submit
            const total = parseFloat(totalInput.value) || 0;
            const customerName = this.querySelector('[name="customer_name"]').value;
            const serviceCount = document.querySelectorAll('.service-checkbox:checked').length;
            
            if (!confirm(`Simpan transaksi untuk ${customerName}?\n\nTotal: ${formatRupiah(total)}\nLayanan: ${serviceCount} item`)) {
                e.preventDefault();
                return false;
            }
        });
    }

    // Reset form ketika modal ditutup
    document.querySelectorAll('[data-action="close-modal"]').forEach(button => {
        button.addEventListener('click', function() {
            // Reset form
            if (transactionForm) {
                transactionForm.reset();
            }
            // Reset tampilan
            calculateTotal();
            if (cashSection) {
                cashSection.style.display = 'none';
            }
            if (submitBtn) {
                submitBtn.disabled = true;
            }
            if (serviceError) {
                serviceError.classList.add('hidden');
            }
            if (cashError) {
                cashError.classList.add('hidden');
            }
            
            // Refresh icons
            setTimeout(() => {
                lucide.createIcons();
            }, 100);
        });
    });

    // Auto-hide notifications after 5 seconds
    setTimeout(() => {
        document.querySelectorAll('.animate-pulse').forEach(notification => {
            notification.style.opacity = '0';
            notification.style.transition = 'opacity 0.5s';
            setTimeout(() => {
                notification.remove();
            }, 500);
        });
    }, 5000);

    // Inisialisasi awal
    calculateTotal();
    validateForm();
    lucide.createIcons();
});
</script>
</body>
</html>