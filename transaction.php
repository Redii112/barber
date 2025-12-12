<?php


// Ambil data transaksi
$transactions = [];
$sql = "SELECT t.*, b.name as barber_name 
        FROM transactions t 
        LEFT JOIN barbers b ON t.barber_id = b.id 
        ORDER BY t.transaction_date DESC 
        LIMIT 20";
$result = $conn->query($sql);
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $transactions[] = $row;
    }
}
?>

<div class="min-h-screen bg-black p-4 pb-24">
    <!-- Header dengan tombol back -->
    <div class="mb-6 pt-2">
        <a href="?page=dashboard" class="inline-flex items-center gap-2 text-gray-400 hover:text-white mb-4">
            <i data-lucide="arrow-left" class="icon-sm"></i>
            Kembali ke Dashboard
        </a>
        <h1 class="text-white text-2xl font-bold mb-1">Riwayat Transaksi</h1>
        <p class="text-gray-400">Semua transaksi terbaru</p>
    </div>

    <div class="space-y-3">
        <?php if (count($transactions) > 0): ?>
            <?php foreach ($transactions as $tx): ?>
                <div class="card bg-zinc-900 border border-zinc-800 p-4">
                    <div class="flex justify-between items-start mb-2">
                        <div>
                            <div class="text-white font-semibold"><?php echo $tx['customer_name']; ?></div>
                            <div class="text-gray-400 text-sm">Barber: <?php echo $tx['barber_name']; ?></div>
                            <div class="text-gray-400 text-sm"><?php echo date('d M Y H:i', strtotime($tx['transaction_date'])); ?></div>
                        </div>
                        <div class="text-amber-500 font-semibold text-lg">
                            Rp <?php echo number_format($tx['total_amount'], 0, ',', '.'); ?>
                        </div>
                    </div>
                    <div class="flex justify-between items-center text-sm">
                        <span class="text-gray-500">
                            <?php
                            // Ambil detail layanan
                            $detail_sql = "SELECT s.name 
                                          FROM transaction_details td 
                                          JOIN services s ON td.service_id = s.id 
                                          WHERE td.transaction_id = '{$tx['id']}'";
                            $detail_result = $conn->query($detail_sql);
                            $services = [];
                            while ($detail = $detail_result->fetch_assoc()) {
                                $services[] = $detail['name'];
                            }
                            echo implode(', ', $services);
                            ?>
                        </span>
                        <span class="badge badge-secondary">
                            <?php 
                            $payment_methods = [
                                'cash' => 'Tunai',
                                'qris' => 'QRIS', 
                                'transfer' => 'Transfer'
                            ];
                            echo $payment_methods[$tx['payment_method']] ?? $tx['payment_method'];
                            ?>
                        </span>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="card bg-zinc-900 border border-zinc-800 p-8 text-center">
                <i data-lucide="receipt" class="icon text-gray-400 mx-auto mb-4"></i>
                <p class="text-gray-400">Belum ada transaksi</p>
                <a href="?page=dashboard" class="inline-flex items-center gap-2 text-amber-500 mt-4">
                    <i data-lucide="plus" class="icon-sm"></i>
                    Buat Transaksi Baru
                </a>
            </div>
        <?php endif; ?>
    </div>
</div>
<div class="min-h-screen bg-black p-4 pb-24">
    <div class="mb-6 pt-2">
        <h1 class="text-white text-2xl font-bold mb-1">Riwayat Transaksi</h1>
        <p class="text-gray-400">Semua transaksi terbaru</p>
    </div>


    <div class="space-y-3">
        <?php if (count($transactions) > 0): ?>
            <?php foreach ($transactions as $tx): ?>
                <div class="card bg-zinc-900 border border-zinc-800 p-4">
                    <div class="flex justify-between items-start mb-2">
                        <div>
                            <div class="text-white font-semibold"><?php echo $tx['customer_name']; ?></div>
                            <div class="text-gray-400 text-sm">Barber: <?php echo $tx['barber_name']; ?></div>
                            <div class="text-gray-400 text-sm"><?php echo date('d M Y H:i', strtotime($tx['transaction_date'])); ?></div>
                        </div>
                        <div class="text-amber-500 font-semibold text-lg">
                            Rp <?php echo number_format($tx['total_amount'], 0, ',', '.'); ?>
                        </div>
                    </div>
                    <div class="flex justify-between items-center text-sm">
                        <span class="text-gray-500">
                            <?php
                            // Ambil detail layanan
                            $detail_sql = "SELECT s.name 
                                          FROM transaction_details td 
                                          JOIN services s ON td.service_id = s.id 
                                          WHERE td.transaction_id = '{$tx['id']}'";
                            $detail_result = $conn->query($detail_sql);
                            $services = [];
                            while ($detail = $detail_result->fetch_assoc()) {
                                $services[] = $detail['name'];
                            }
                            echo implode(', ', $services);
                            ?>
                        </span>
                        <span class="badge badge-secondary">
                            <?php 
                            $payment_methods = [
                                'cash' => 'Tunai',
                                'qris' => 'QRIS', 
                                'transfer' => 'Transfer'
                            ];
                            echo $payment_methods[$tx['payment_method']] ?? $tx['payment_method'];
                            ?>
                        </span>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="card bg-zinc-900 border border-zinc-800 p-8 text-center">
                <i data-lucide="receipt" class="icon text-gray-400 mx-auto mb-4"></i>
                <p class="text-gray-400">Belum ada transaksi</p>
            </div>
        <?php endif; ?>
    </div>
</div>