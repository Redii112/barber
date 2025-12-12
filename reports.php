<?php


// Hitung statistik mingguan
$weeklyRevenue = 0;
$weeklyExpenses = 3500000;
$weeklyCustomers = 0;

$sql = "SELECT COALESCE(SUM(total_amount), 0) as total_revenue,
               COUNT(DISTINCT id) as total_customers
        FROM transactions 
        WHERE YEARWEEK(transaction_date, 1) = YEARWEEK(CURDATE(), 1)";
$result = $conn->query($sql);
if ($result && $result->num_rows > 0) {
    $row = $result->fetch_assoc();
    $weeklyRevenue = $row['total_revenue'];
    $weeklyCustomers = $row['total_customers'];
}

$weeklyProfit = $weeklyRevenue - $weeklyExpenses;
$weeklyProfitMargin = $weeklyRevenue > 0 ? (($weeklyProfit / $weeklyRevenue) * 100) : 0;

// Data untuk chart
$days = ['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'];
$revenues = [2.8, 3.2, 2.9, 3.4, 3.8, 4.2, 3.5];
?>

<div class="min-h-screen bg-black p-4 pb-24">
    <div class="mb-6 pt-2">
        <!-- Tombol Kembali -->
        <a href="?page=dashboard" class="inline-flex items-center gap-2 text-gray-400 hover:text-white mb-4">
            <i data-lucide="arrow-left" class="icon-sm"></i>
            Kembali
        </a>
        <h1 class="text-white text-2xl font-bold mb-1">Laporan Keuangan</h1>
        <p class="text-gray-400">Analisis performa bisnis Anda</p>
    </div>

  
<div class="min-h-screen bg-black p-4 pb-24">
    <div class="mb-6 pt-2">
        <h1 class="text-white text-2xl font-bold mb-1">Laporan Keuangan</h1>
        <p class="text-gray-400">Analisis performa bisnis Anda</p>
    </div>
    

    <div class="grid grid-cols-2 gap-4 mb-6">
        <div class="card bg-zinc-900 border border-zinc-800 p-4">
            <div class="flex items-start justify-between mb-2">
                <i data-lucide="dollar-sign" class="icon text-amber-500"></i>
                <div class="flex items-center gap-1 text-green-500 text-sm">
                    <i data-lucide="arrow-up" class="icon-sm"></i>
                    <span>18%</span>
                </div>
            </div>
            <div class="text-white text-xl font-semibold mb-1">Rp <?php echo number_format($weeklyRevenue, 0, ',', '.'); ?></div>
            <div class="text-gray-400 text-sm">Pendapatan Minggu Ini</div>
        </div>

        <div class="card bg-zinc-900 border border-zinc-800 p-4">
            <div class="flex items-start justify-between mb-2">
                <i data-lucide="trending-down" class="icon text-red-500"></i>
                <div class="flex items-center gap-1 text-red-500 text-sm">
                    <i data-lucide="arrow-up" class="icon-sm"></i>
                    <span>12%</span>
                </div>
            </div>
            <div class="text-white text-xl font-semibold mb-1">Rp <?php echo number_format($weeklyExpenses, 0, ',', '.'); ?></div>
            <div class="text-gray-400 text-sm">Pengeluaran Minggu Ini</div>
        </div>

        <div class="card border border-amber-500/20 col-span-2 p-4"
             style="background: linear-gradient(to bottom right, rgba(255, 215, 0, 0.1), rgba(26, 35, 126, 0.1))">
            <div class="flex items-start justify-between mb-2">
                <i data-lucide="wallet" class="icon text-amber-500"></i>
                <div class="text-amber-500 font-semibold"><?php echo number_format($weeklyProfitMargin, 1); ?>%</div>
            </div>
            <div class="text-white text-2xl font-bold mb-1">Rp <?php echo number_format($weeklyProfit, 0, ',', '.'); ?></div>
            <div class="text-gray-400">Profit Bersih Minggu Ini</div>
        </div>
    </div>

    <div class="card bg-zinc-900 border border-zinc-800 p-4 mb-4">
        <h3 class="text-white font-semibold mb-4">Performa Minggu Ini</h3>
        <div class="space-y-3">
            <?php for ($i = 0; $i < count($days); $i++): ?>
                <?php
                $day = $days[$i];
                $revenue = $revenues[$i];
                $width = ($revenue / 4.2) * 100;
                ?>
                <div>
                    <div class="flex justify-between text-sm mb-1">
                        <span class="text-gray-400"><?php echo $day; ?></span>
                        <span class="text-white">Rp <?php echo $revenue; ?>jt</span>
                    </div>
                    <div class="w-full bg-zinc-800 rounded-full h-2">
                        <div 
                            class="bg-gradient-to-r from-amber-500 to-yellow-600 h-2 rounded-full"
                            style="width: <?php echo $width; ?>%"
                        ></div>
                    </div>
                </div>
            <?php endfor; ?>
        </div>
    </div>

    <div class="grid grid-cols-3 gap-3">
        <div class="card bg-zinc-900 border border-zinc-800 p-3 text-center">
            <div class="text-gray-400 text-xs mb-1">Pelanggan</div>
            <div class="text-white text-lg font-semibold"><?php echo $weeklyCustomers; ?></div>
        </div>
        <div class="card bg-zinc-900 border border-zinc-800 p-3 text-center">
            <div class="text-gray-400 text-xs mb-1">Transaksi</div>
            <div class="text-white text-lg font-semibold">
                <?php
                $transactionCount = $conn->query("SELECT COUNT(*) as count FROM transactions WHERE YEARWEEK(transaction_date, 1) = YEARWEEK(CURDATE(), 1)");
                $tCount = $transactionCount->fetch_assoc();
                echo $tCount['count'];
                ?>
            </div>
        </div>
        <div class="card bg-zinc-900 border border-zinc-800 p-3 text-center">
            <div class="text-gray-400 text-xs mb-1">Rata-rata</div>
            <div class="text-white text-lg font-semibold">
                <?php
                $avg = $weeklyRevenue > 0 ? $weeklyRevenue / $tCount['count'] : 0;
                echo 'Rp ' . number_format($avg / 1000, 0, ',', '.') . 'k';
                ?>
            </div>
        </div>
    </div>
</div>