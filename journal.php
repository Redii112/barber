<div class="min-h-screen bg-black p-4 pb-24">
    <!-- Header dengan tombol back -->
    <div class="mb-6 pt-2">
        <a href="?page=dashboard" class="inline-flex items-center gap-2 text-gray-400 hover:text-white mb-4">
            <i data-lucide="arrow-left" class="icon-sm"></i>
            Kembali ke Dashboard
        </a>
        <div class="flex justify-between items-center">
            <div>
                <h1 class="text-white text-2xl font-bold mb-1">Laporan Jurnal</h1>
                <p class="text-gray-400">Catatan transaksi akuntansi harian</p>
            </div>
            <a href="export_journal.php" class="btn btn-primary">
                <i data-lucide="download" class="icon-sm mr-2"></i>
                Export PDF
            </a>
        </div>
    </div>

    <!-- Filter Tanggal -->
    <div class="card bg-zinc-900 border border-zinc-800 p-4 mb-6">
        <h3 class="text-white font-semibold mb-3">Filter Laporan</h3>
        <form method="GET" class="flex gap-4">
            <input type="hidden" name="page" value="journal">
            <div class="flex-1">
                <label class="text-gray-400 text-sm mb-1 block">Tanggal Mulai</label>
                <input type="date" name="start_date" value="<?php echo date('Y-m-d'); ?>" class="input">
            </div>
            <div class="flex-1">
                <label class="text-gray-400 text-sm mb-1 block">Tanggal Akhir</label>
                <input type="date" name="end_date" value="<?php echo date('Y-m-d'); ?>" class="input">
            </div>
            <div class="flex items-end">
                <button type="submit" class="btn btn-primary h-10">
                    <i data-lucide="filter" class="icon-sm mr-2"></i>
                    Filter
                </button>
            </div>
        </form>
    </div>

    <!-- Ringkasan Jurnal -->
    <?php
    // Tanggal dari filter atau default hari ini
    $start_date = isset($_GET['start_date']) ? $_GET['start_date'] : date('Y-m-d');
    $end_date = isset($_GET['end_date']) ? $_GET['end_date'] : date('Y-m-d');
    
    // Hitung total debit dan kredit
    $totalDebit = 0;
    $totalCredit = 0;
    
    // Query untuk transaksi (pendapatan)
    $sql_transactions = "SELECT COALESCE(SUM(total_amount), 0) as total 
                        FROM transactions 
                        WHERE DATE(transaction_date) BETWEEN '$start_date' AND '$end_date'";
    $result_trans = $conn->query($sql_transactions);
    if ($result_trans->num_rows > 0) {
        $row = $result_trans->fetch_assoc();
        $totalDebit += $row['total'];
    }
    
    // Query untuk pengeluaran
    $sql_expenses = "SELECT COALESCE(SUM(amount), 0) as total 
                    FROM expenses 
                    WHERE expense_date BETWEEN '$start_date' AND '$end_date'";
    $result_exp = $conn->query($sql_expenses);
    if ($result_exp->num_rows > 0) {
        $row = $result_exp->fetch_assoc();
        $totalDebit += $row['total'];
    }
    
    // Total kredit sama dengan total debit (kas)
    $totalCredit = $totalDebit;
    $isBalanced = $totalDebit == $totalCredit;
    ?>
    
    <div class="grid grid-cols-3 gap-4 mb-6">
        <div class="card bg-zinc-900 border border-zinc-800 p-4">
            <div class="text-gray-400 text-sm mb-1">Total Debit</div>
            <div class="text-white text-2xl font-bold">Rp <?php echo number_format($totalDebit, 0, ',', '.'); ?></div>
        </div>
        
        <div class="card bg-zinc-900 border border-zinc-800 p-4">
            <div class="text-gray-400 text-sm mb-1">Total Kredit</div>
            <div class="text-white text-2xl font-bold">Rp <?php echo number_format($totalCredit, 0, ',', '.'); ?></div>
        </div>
        
        <div class="card bg-zinc-900 border border-zinc-800 p-4">
            <div class="text-gray-400 text-sm mb-1">Status Jurnal</div>
            <div class="flex items-center gap-2">
                <?php if ($isBalanced): ?>
                    <span class="badge badge-success flex items-center gap-1">
                        <i data-lucide="check" class="icon-sm"></i>
                        Seimbang
                    </span>
                <?php else: ?>
                    <span class="badge badge-danger flex items-center gap-1">
                        <i data-lucide="alert-circle" class="icon-sm"></i>
                        Tidak Seimbang
                    </span>
                <?php endif; ?>
            </div>
            <div class="text-gray-500 text-xs mt-2">
                Periode: <?php echo date('d M', strtotime($start_date)); ?> - <?php echo date('d M Y', strtotime($end_date)); ?>
            </div>
        </div>
    </div>

    <!-- Tabel Jurnal -->
    <div class="card bg-zinc-900 border border-zinc-800 overflow-hidden">
        <div class="p-4 border-b border-zinc-800">
            <h3 class="text-white font-semibold">Detail Transaksi Jurnal</h3>
            <p class="text-gray-400 text-sm mt-1">
                <?php echo date('d F Y', strtotime($start_date)); ?> 
                <?php if ($start_date != $end_date): ?>
                    s/d <?php echo date('d F Y', strtotime($end_date)); ?>
                <?php endif; ?>
            </p>
        </div>
        
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="border-b border-zinc-800 bg-zinc-900">
                        <th class="text-left p-4 text-gray-400 font-medium">Tanggal</th>
                        <th class="text-left p-4 text-gray-400 font-medium">Keterangan</th>
                        <th class="text-left p-4 text-gray-400 font-medium">Akun</th>
                        <th class="text-right p-4 text-gray-400 font-medium">Debit (Rp)</th>
                        <th class="text-right p-4 text-gray-400 font-medium">Kredit (Rp)</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    // Data jurnal dari database
                    $sql_jurnal = "
                        -- Data Pendapatan
                        SELECT 
                            transaction_date as tanggal,
                            CONCAT('Pendapatan - ', customer_name) as keterangan,
                            '400 - Pendapatan Jasa' as akun,
                            total_amount as debit,
                            0 as credit,
                            'Pendapatan' as jenis
                        FROM transactions
                        WHERE DATE(transaction_date) BETWEEN '$start_date' AND '$end_date'
                        
                        UNION ALL
                        
                        -- Data Kas dari Pendapatan
                        SELECT 
                            transaction_date as tanggal,
                            CONCAT('Kas - ', customer_name) as keterangan,
                            '101 - Kas' as akun,
                            0 as debit,
                            total_amount as credit,
                            'Kas' as jenis
                        FROM transactions
                        WHERE DATE(transaction_date) BETWEEN '$start_date' AND '$end_date'
                        
                        UNION ALL
                        
                        -- Data Pengeluaran
                        SELECT 
                            expense_date as tanggal,
                            CONCAT('Pengeluaran - ', category) as keterangan,
                            CONCAT('500 - ', category) as akun,
                            amount as debit,
                            0 as credit,
                            'Pengeluaran' as jenis
                        FROM expenses
                        WHERE expense_date BETWEEN '$start_date' AND '$end_date'
                        
                        UNION ALL
                        
                        -- Data Kas dari Pengeluaran
                        SELECT 
                            expense_date as tanggal,
                            CONCAT('Kas - ', category) as keterangan,
                            '101 - Kas' as akun,
                            0 as debit,
                            amount as credit,
                            'Kas' as jenis
                        FROM expenses
                        WHERE expense_date BETWEEN '$start_date' AND '$end_date'
                        
                        ORDER BY tanggal, jenis
                    ";
                    
                    $result_jurnal = $conn->query($sql_jurnal);
                    
                    if ($result_jurnal && $result_jurnal->num_rows > 0):
                        $rowNumber = 0;
                        while($row = $result_jurnal->fetch_assoc()):
                            $rowNumber++;
                            $isEven = $rowNumber % 2 == 0;
                    ?>
                        <tr class="<?php echo $isEven ? 'bg-zinc-900' : 'bg-zinc-800/50'; ?> hover:bg-zinc-800 transition-colors">
                            <td class="p-4 text-gray-300">
                                <?php echo date('d/m/Y', strtotime($row['tanggal'])); ?>
                            </td>
                            <td class="p-4 text-white">
                                <?php echo $row['keterangan']; ?>
                            </td>
                            <td class="p-4 text-gray-400">
                                <?php echo $row['akun']; ?>
                            </td>
                            <td class="p-4 text-right">
                                <?php if ($row['debit'] > 0): ?>
                                    <span class="text-green-500 font-semibold">
                                        Rp <?php echo number_format($row['debit'], 0, ',', '.'); ?>
                                    </span>
                                <?php else: ?>
                                    <span class="text-gray-500">-</span>
                                <?php endif; ?>
                            </td>
                            <td class="p-4 text-right">
                                <?php if ($row['credit'] > 0): ?>
                                    <span class="text-red-500 font-semibold">
                                        Rp <?php echo number_format($row['credit'], 0, ',', '.'); ?>
                                    </span>
                                <?php else: ?>
                                    <span class="text-gray-500">-</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php 
                        endwhile;
                    else: 
                    ?>
                        <tr>
                            <td colspan="5" class="p-8 text-center">
                                <i data-lucide="file-text" class="icon text-gray-400 mx-auto mb-4"></i>
                                <p class="text-gray-400">Belum ada data jurnal untuk periode ini</p>
                                <p class="text-gray-500 text-sm mt-2">Pilih tanggal lain atau buat transaksi baru</p>
                            </td>
                        </tr>
                    <?php endif; ?>
                    
                    <!-- Total Row -->
                    <?php if ($result_jurnal && $result_jurnal->num_rows > 0): ?>
                    <tr class="border-t border-zinc-800 bg-zinc-900 font-semibold">
                        <td class="p-4 text-gray-400" colspan="3">
                            <div class="flex items-center gap-2">
                                <i data-lucide="calculator" class="icon-sm"></i>
                                <span>TOTAL</span>
                            </div>
                        </td>
                        <td class="p-4 text-right">
                            <span class="text-green-500 text-lg">
                                Rp <?php echo number_format($totalDebit, 0, ',', '.'); ?>
                            </span>
                        </td>
                        <td class="p-4 text-right">
                            <span class="text-red-500 text-lg">
                                Rp <?php echo number_format($totalCredit, 0, ',', '.'); ?>
                            </span>
                        </td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Info Kode Akun -->
    <div class="mt-6 grid grid-cols-1 md:grid-cols-3 gap-4">
        <div class="card bg-zinc-900 border border-zinc-800 p-4">
            <h4 class="text-white font-semibold mb-3 flex items-center gap-2">
                <i data-lucide="hash" class="icon-sm text-blue-500"></i>
                Kode Akun
            </h4>
            <div class="space-y-3">
                <div class="flex items-center justify-between p-2 bg-zinc-800 rounded">
                    <span class="text-blue-400 font-mono">101</span>
                    <span class="text-white">Kas</span>
                </div>
                <div class="flex items-center justify-between p-2 bg-zinc-800 rounded">
                    <span class="text-green-400 font-mono">400</span>
                    <span class="text-white">Pendapatan Jasa</span>
                </div>
                <div class="flex items-center justify-between p-2 bg-zinc-800 rounded">
                    <span class="text-red-400 font-mono">500</span>
                    <span class="text-white">Beban Operasional</span>
                </div>
            </div>
        </div>
        
        <div class="card bg-zinc-900 border border-zinc-800 p-4">
            <h4 class="text-white font-semibold mb-3 flex items-center gap-2">
                <i data-lucide="info" class="icon-sm text-amber-500"></i>
                Keterangan
            </h4>
            <div class="space-y-3">
                <div class="flex items-center gap-3">
                    <div class="w-8 h-8 rounded bg-green-500/20 flex items-center justify-center">
                        <i data-lucide="arrow-down" class="icon-sm text-green-500"></i>
                    </div>
                    <div>
                        <div class="text-white text-sm">Debit</div>
                        <div class="text-gray-500 text-xs">Penambahan aset/beban</div>
                    </div>
                </div>
                <div class="flex items-center gap-3">
                    <div class="w-8 h-8 rounded bg-red-500/20 flex items-center justify-center">
                        <i data-lucide="arrow-up" class="icon-sm text-red-500"></i>
                    </div>
                    <div>
                        <div class="text-white text-sm">Kredit</div>
                        <div class="text-gray-500 text-xs">Pengurangan aset/penambahan modal</div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="card bg-zinc-900 border border-zinc-800 p-4">
            <h4 class="text-white font-semibold mb-3 flex items-center gap-2">
                <i data-lucide="bar-chart-3" class="icon-sm text-purple-500"></i>
                Statistik
            </h4>
            <div class="space-y-3">
                <div class="flex justify-between">
                    <span class="text-gray-400">Jumlah Transaksi</span>
                    <span class="text-white">
                        <?php 
                        $count_trans = $conn->query("SELECT COUNT(*) as total FROM transactions WHERE DATE(transaction_date) BETWEEN '$start_date' AND '$end_date'");
                        echo $count_trans->fetch_assoc()['total'];
                        ?>
                    </span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-400">Jumlah Pengeluaran</span>
                    <span class="text-white">
                        <?php 
                        $count_exp = $conn->query("SELECT COUNT(*) as total FROM expenses WHERE expense_date BETWEEN '$start_date' AND '$end_date'");
                        echo $count_exp->fetch_assoc()['total'];
                        ?>
                    </span>
                </div>
                                        <div class="flex justify-between">
                            <span class="text-gray-400">Total Entri</span>
                            <span class="text-amber-500">
                                <?php 
                                // Pastikan $rowNumber sudah didefinisikan
                                if(isset($rowNumber) && $rowNumber > 0) {
                                    echo $rowNumber . ' entri';
                                } else {
                                    echo '0 entri';
                                }
                                ?>
                            </span>
                        
                        </div>
            </div>
            
        </div>
    </div>
    
</div>
        
        
        
    

<script>
// Inisialisasi icons
document.addEventListener('DOMContentLoaded', function() {
    lucide.createIcons();
});
    <!-- Tambahkan sebelum </div> penutup -->
    
    
    // Inisialisasi icons
    document.addEventListener('DOMContentLoaded', function() {
        lucide.createIcons();
        
        // Alert jika laba rugi negatif
        <?php if($laba_bersih < 0): ?>
        setTimeout(function() {
            alert('⚠️ PERHATIAN: Laba bersih negatif pada periode ini!');
        }, 1000);
        <?php endif; ?>
    });
    </script>
</div> <!-- Tutup div utama -->
</script>