<?php
// labarugi.php
require_once 'config.php';

// Filter default bulan ini
$bulan = date('m');
$tahun = date('Y');

if(isset($_GET['bulan']) && isset($_GET['tahun'])) {
    $bulan = sanitize($_GET['bulan']);
    $tahun = sanitize($_GET['tahun']);
}

$tgl_awal = "$tahun-$bulan-01";
$tgl_akhir = date('Y-m-t', strtotime($tgl_awal));

// 1. Hitung pendapatan dari transactions
$sql_pendapatan = "SELECT COALESCE(SUM(total_amount), 0) as total_pendapatan
                   FROM transactions 
                   WHERE DATE(transaction_date) BETWEEN '$tgl_awal' AND '$tgl_akhir'";
$result_pendapatan = $conn->query($sql_pendapatan);
$total_pendapatan = $result_pendapatan->fetch_assoc()['total_pendapatan'] ?? 0;

// 2. Hitung GAJI BARU: 40% dari total transaksi per barber
$sql_gaji_per_barber = "SELECT 
                        b.id,
                        b.name as barber_name,
                        COUNT(DISTINCT t.id) as jumlah_transaksi,
                        COALESCE(SUM(t.total_amount), 0) as total_penjualan,
                        COALESCE(SUM(t.total_amount) * 0.4, 0) as gaji
                       FROM barbers b
                       LEFT JOIN transactions t ON t.barber_id = b.id
                       WHERE DATE(t.transaction_date) BETWEEN '$tgl_awal' AND '$tgl_akhir'
                       GROUP BY b.id
                       ORDER BY gaji DESC";

$result_gaji = $conn->query($sql_gaji_per_barber);

// Hitung total gaji semua barber
$total_gaji = 0;
$detail_gaji = [];
while($row = $result_gaji->fetch_assoc()) {
    $total_gaji += $row['gaji'];
    $detail_gaji[] = $row;
}

// Reset pointer untuk query gaji lagi nanti
mysqli_data_seek($result_gaji, 0);

// 3. Hitung pengeluaran dari expenses
$sql_pengeluaran = "SELECT COALESCE(SUM(amount), 0) as total_pengeluaran
                    FROM expenses 
                    WHERE expense_date BETWEEN '$tgl_awal' AND '$tgl_akhir'";
$result_pengeluaran = $conn->query($sql_pengeluaran);
$total_pengeluaran_lain = $result_pengeluaran->fetch_assoc()['total_pengeluaran'] ?? 0;

// 4. Hitung laba bersih
$total_biaya = $total_gaji + $total_pengeluaran_lain;
$laba_bersih = $total_pendapatan - $total_biaya;

// 5. Ambil detail transaksi untuk tabel
$sql_transaksi = "SELECT t.*, b.name as barber_name 
                  FROM transactions t
                  LEFT JOIN barbers b ON t.barber_id = b.id
                  WHERE DATE(t.transaction_date) BETWEEN '$tgl_awal' AND '$tgl_akhir'
                  ORDER BY t.transaction_date DESC";
$result_transaksi = $conn->query($sql_transaksi);

// 6. Ambil detail pengeluaran untuk informasi tambahan
$sql_detail_pengeluaran = "SELECT category, SUM(amount) as total 
                           FROM expenses 
                           WHERE expense_date BETWEEN '$tgl_awal' AND '$tgl_akhir'
                           GROUP BY category
                           ORDER BY total DESC";
$result_detail_pengeluaran = $conn->query($sql_detail_pengeluaran);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Laba Rugi - Barber Shop</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        @media print {
            .no-print { display: none !important; }
            body { background: white !important; color: black !important; }
            .print-only { display: block !important; }
            .card { border: 1px solid #000 !important; box-shadow: none !important; }
            /* Tambahan untuk print */
            .bg-black, .bg-zinc-900, .bg-zinc-800, .bg-green-900\/20, .bg-red-900\/20, 
            .bg-yellow-900\/20, .bg-green-900\/30, .bg-red-900\/30 {
                background: white !important;
            }
            .text-white, .text-gray-300, .text-gray-400, .text-gray-500 {
                color: black !important;
            }
            .text-green-400, .text-green-500, .text-green-300 {
                color: #006400 !important;
            }
            .text-red-400, .text-red-500, .text-red-300 {
                color: #8B0000 !important;
            }
            .text-yellow-400, .text-amber-500, .text-amber-300 {
                color: #8B4513 !important;
            }
            .text-purple-500 {
                color: #000 !important;
            }
        }
        .print-only { display: none; }
        .card-laba { 
            background: linear-gradient(135deg, rgba(255, 215, 0, 0.1), rgba(26, 35, 126, 0.1));
            border: 1px solid rgba(255, 215, 0, 0.3);
        }
        .card-gaji { 
            background: linear-gradient(135deg, rgba(239, 68, 68, 0.1), rgba(153, 27, 27, 0.1));
            border: 1px solid rgba(239, 68, 68, 0.3);
        }
        .card-expense { 
            background: linear-gradient(135deg, rgba(251, 191, 36, 0.1), rgba(180, 83, 9, 0.1));
            border: 1px solid rgba(251, 191, 36, 0.3);
        }
        .card-profit { 
            background: linear-gradient(135deg, rgba(34, 197, 94, 0.1), rgba(21, 128, 61, 0.1));
            border: 1px solid rgba(34, 197, 94, 0.3);
        }
        .card-profit-negative { 
            background: linear-gradient(135deg, rgba(239, 68, 68, 0.1), rgba(153, 27, 27, 0.1));
            border: 1px solid rgba(239, 68, 68, 0.3);
        }
        .btn-primary {
            background: linear-gradient(to right, #FFD700, #FFA500);
            color: #000;
            font-weight: 500;
        }
        .btn-primary:hover {
            background: linear-gradient(to right, #FFA500, #FF8C00);
        }
        .input {
            background: #27272a;
            border: 1px solid #3f3f46;
            color: #fff;
        }
        .input:focus {
            border-color: #FFD700;
        }
    </style>
</head>
<body class="bg-black text-white min-h-screen p-4">
    <!-- Header -->
    <div class="mb-6">
        <a href="?page=dashboard" class="inline-flex items-center gap-2 text-gray-400 hover:text-white mb-4 no-print">
            <i data-lucide="arrow-left" class="icon-sm"></i>
            Kembali ke Dashboard
        </a>
        <div class="flex justify-between items-center">
            <div>
                <h1 class="text-white text-2xl font-bold mb-1">Laporan Laba Rugi</h1>
                <p class="text-gray-400">Periode: <?= date('F Y', strtotime($tgl_awal)) ?></p>
            </div>
            <div class="flex gap-2 no-print">
                <button onclick="window.print()" class="btn-primary px-4 py-2 rounded-lg font-medium flex items-center gap-2">
                    <i data-lucide="printer" class="icon-sm"></i>
                    Cetak Laporan
                </button>
            </div>
        </div>
    </div>
    
    <!-- Filter -->
    <div class="card bg-zinc-900 border border-zinc-800 p-4 mb-6 no-print">
        <h3 class="text-white font-semibold mb-3 flex items-center gap-2">
            <i data-lucide="filter" class="icon-sm text-amber-500"></i>
            Filter Periode
        </h3>
        <form method="GET" class="flex gap-4">
            <input type="hidden" name="page" value="labarugi">
            <div class="flex-1">
                <label class="text-gray-400 text-sm mb-1 block">Bulan</label>
                <select name="bulan" class="input w-full rounded px-3 py-2">
                    <?php for($i=1; $i<=12; $i++): ?>
                    <option value="<?= sprintf('%02d', $i) ?>" <?= $i==$bulan?'selected':'' ?>>
                        <?= date('F', mktime(0,0,0,$i,1)) ?>
                    </option>
                    <?php endfor; ?>
                </select>
            </div>
            <div class="flex-1">
                <label class="text-gray-400 text-sm mb-1 block">Tahun</label>
                <select name="tahun" class="input w-full rounded px-3 py-2">
                    <?php for($i=date('Y')-1; $i<=date('Y'); $i++): ?>
                    <option <?= $i==$tahun?'selected':'' ?>><?= $i ?></option>
                    <?php endfor; ?>
                </select>
            </div>
            <div class="flex items-end">
                <button type="submit" class="btn-primary px-4 py-2 rounded font-medium flex items-center gap-2">
                    <i data-lucide="search" class="icon-sm"></i>
                    Filter
                </button>
            </div>
        </form>
    </div>
    
    <!-- Statistik Cards -->
    <div class="grid grid-cols-2 gap-4 mb-6">
        <div class="card-laba rounded-lg p-4 hover:border-amber-500 transition-colors">
            <div class="flex items-start justify-between mb-2">
                <i data-lucide="dollar-sign" class="icon text-amber-500"></i>
                <div class="flex items-center gap-1 text-green-500 text-sm">
                    <i data-lucide="arrow-up" class="icon-sm"></i>
                </div>
            </div>
            <div class="text-white text-xl font-semibold mb-1"><?= formatRupiah($total_pendapatan) ?></div>
            <div class="text-gray-400 text-sm">Pendapatan</div>
            <p class="text-gray-500 text-xs mt-1">Total transaksi bulan ini</p>
        </div>
        
        <div class="card-gaji rounded-lg p-4 hover:border-red-500 transition-colors">
            <div class="flex items-start justify-between mb-2">
                <i data-lucide="users" class="icon text-red-500"></i>
                <div class="flex items-center gap-1 text-red-500 text-sm">
                    <i data-lucide="arrow-up" class="icon-sm"></i>
                </div>
            </div>
            <div class="text-white text-xl font-semibold mb-1"><?= formatRupiah($total_gaji) ?></div>
            <div class="text-gray-400 text-sm">Gaji (40%)</div>
            <p class="text-gray-500 text-xs mt-1">40% dari penjualan per barber</p>
        </div>
        
        <div class="card-expense rounded-lg p-4 hover:border-yellow-500 transition-colors">
            <div class="flex items-start justify-between mb-2">
                <i data-lucide="trending-down" class="icon text-yellow-500"></i>
                <div class="flex items-center gap-1 text-yellow-500 text-sm">
                    <i data-lucide="arrow-up" class="icon-sm"></i>
                </div>
            </div>
            <div class="text-white text-xl font-semibold mb-1"><?= formatRupiah($total_pengeluaran_lain) ?></div>
            <div class="text-gray-400 text-sm">Pengeluaran</div>
            <p class="text-gray-500 text-xs mt-1">Biaya operasional</p>
        </div>
        
        <div class="<?= $laba_bersih >= 0 ? 'card-profit' : 'card-profit-negative' ?> rounded-lg p-4 hover:border-green-500 transition-colors">
            <div class="flex items-start justify-between mb-2">
                <i data-lucide="wallet" class="icon <?= $laba_bersih >= 0 ? 'text-green-500' : 'text-red-500' ?>"></i>
                <div class="text-amber-500 font-semibold flex items-center gap-1">
                    <i data-lucide="<?= $laba_bersih >= 0 ? 'trending-up' : 'trending-down'; ?>" class="icon-sm"></i>
                    <?= number_format(($total_pendapatan > 0 ? ($laba_bersih / $total_pendapatan) * 100 : 0), 1) ?>%
                </div>
            </div>
            <div class="text-white text-2xl font-bold mb-1 <?= $laba_bersih >= 0 ? 'text-green-300' : 'text-red-300' ?>">
                <?= formatRupiah($laba_bersih) ?>
            </div>
            <div class="text-gray-400">Laba Bersih</div>
        </div>
    </div>
    
    <!-- =============================== -->
    <!-- DETAIL GAJI PER BARBER (BAGIAN BARU) -->
    <!-- =============================== -->
    <div class="card bg-zinc-900 border border-zinc-800 p-6 mb-6">
        <h2 class="text-xl font-bold mb-4 flex items-center gap-2">
            <i data-lucide="users" class="icon text-red-500"></i>
            Detail Gaji Karyawan (40% dari Penjualan)
        </h2>
        
        <div class="space-y-4">
            <div class="grid grid-cols-4 gap-2 mb-3 bg-zinc-800 p-3 rounded-lg">
                <div class="text-gray-400 text-sm font-medium">Nama Barber</div>
                <div class="text-gray-400 text-sm font-medium text-center">Jumlah Transaksi</div>
                <div class="text-gray-400 text-sm font-medium text-right">Total Penjualan</div>
                <div class="text-gray-400 text-sm font-medium text-right">Gaji (40%)</div>
            </div>
            
            <?php 
            $total_transaksi_barber = 0;
            $total_penjualan_barber = 0;
            
            if(count($detail_gaji) > 0): 
                foreach($detail_gaji as $gaji): 
                    $total_transaksi_barber += $gaji['jumlah_transaksi'];
                    $total_penjualan_barber += $gaji['total_penjualan'];
            ?>
            <div class="grid grid-cols-4 gap-2 p-3 bg-zinc-800/50 rounded-lg hover:bg-zinc-800 transition-colors">
                <div class="flex items-center gap-2">
                    <i data-lucide="user" class="icon-sm text-blue-400"></i>
                    <span class="text-white font-medium"><?= htmlspecialchars($gaji['barber_name']) ?></span>
                </div>
                <div class="text-center text-gray-300">
                    <?= $gaji['jumlah_transaksi'] ?>
                    <span class="text-xs text-gray-500">transaksi</span>
                </div>
                <div class="text-right text-green-400 font-medium">
                    <?= formatRupiah($gaji['total_penjualan']) ?>
                </div>
                <div class="text-right text-red-400 font-bold">
                    <?= formatRupiah($gaji['gaji']) ?>
                </div>
            </div>
            <?php 
                endforeach;
            else: 
            ?>
            <div class="text-center py-6">
                <i data-lucide="users" class="icon text-gray-400 mx-auto mb-3"></i>
                <p class="text-gray-400">Belum ada data gaji untuk periode ini</p>
                <p class="text-gray-500 text-sm mt-1">Tidak ada transaksi pada periode ini</p>
            </div>
            <?php endif; ?>
            
            <!-- Total Gaji -->
            <?php if(count($detail_gaji) > 0): ?>
            <div class="mt-4 pt-4 border-t border-zinc-800">
                <div class="flex justify-between items-center p-3 bg-red-900/30 rounded-lg">
                    <div class="flex items-center gap-3">
                        <i data-lucide="calculator" class="icon-sm text-red-500"></i>
                        <div>
                            <span class="font-bold text-white">TOTAL GAJI KARYAWAN</span>
                            <p class="text-gray-300 text-xs mt-1">
                                <?= count($detail_gaji) ?> karyawan • 
                                <?= $total_transaksi_barber ?> transaksi • 
                                <?= formatRupiah($total_penjualan_barber) ?> penjualan
                            </p>
                        </div>
                    </div>
                    <span class="font-bold text-red-400 text-xl">
                        <?= formatRupiah($total_gaji) ?>
                    </span>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </div>
    
    <!-- Perhitungan Detail -->
    <div class="card bg-zinc-900 border border-zinc-800 p-6 mb-6">
        <h2 class="text-xl font-bold mb-4 flex items-center gap-2">
            <i data-lucide="calculator" class="icon text-amber-500"></i>
            Perhitungan Detail Laba Rugi
        </h2>
        
        <div class="space-y-3">
            <!-- Pendapatan -->
            <div class="flex justify-between items-center p-3 bg-green-900/20 rounded-lg">
                <div class="flex items-center gap-3">
                    <i data-lucide="dollar-sign" class="icon-sm text-green-500"></i>
                    <div>
                        <span class="font-medium text-white">Pendapatan Usaha</span>
                        <p class="text-gray-400 text-xs mt-1">Total dari semua transaksi jasa</p>
                    </div>
                </div>
                <span class="font-bold text-green-400"><?= formatRupiah($total_pendapatan) ?></span>
            </div>
            
            <!-- Biaya Gaji -->
            <div class="flex justify-between items-center p-3 bg-red-900/20 rounded-lg">
                <div class="flex items-center gap-3">
                    <i data-lucide="users" class="icon-sm text-red-500"></i>
                    <div>
                        <span class="font-medium text-white">Biaya Gaji Karyawan</span>
                        <p class="text-gray-400 text-xs mt-1">40% dari total penjualan per barber</p>
                    </div>
                </div>
                <span class="font-bold text-red-400">- <?= formatRupiah($total_gaji) ?></span>
            </div>
            
            <!-- Biaya Lain -->
            <div class="flex justify-between items-center p-3 bg-yellow-900/20 rounded-lg">
                <div class="flex items-center gap-3">
                    <i data-lucide="shopping-cart" class="icon-sm text-yellow-500"></i>
                    <div>
                        <span class="font-medium text-white">Biaya Operasional</span>
                        <p class="text-gray-400 text-xs mt-1">Pengeluaran bulanan</p>
                    </div>
                </div>
                <span class="font-bold text-yellow-400">- <?= formatRupiah($total_pengeluaran_lain) ?></span>
            </div>
            
            <!-- Detail Pengeluaran -->
            <?php if($result_detail_pengeluaran->num_rows > 0): ?>
            <div class="p-3 bg-zinc-800/50 rounded-lg border border-zinc-700">
                <h4 class="font-medium text-yellow-300 mb-3 flex items-center gap-2">
                    <i data-lucide="list" class="icon-sm"></i>
                    Detail Pengeluaran per Kategori
                </h4>
                <div class="space-y-2">
                    <?php while($exp = $result_detail_pengeluaran->fetch_assoc()): ?>
                    <div class="flex justify-between items-center p-2 bg-zinc-900/50 rounded">
                        <span class="text-gray-300 text-sm"><?= htmlspecialchars($exp['category']) ?></span>
                        <span class="text-yellow-400 font-medium"><?= formatRupiah($exp['total']) ?></span>
                    </div>
                    <?php endwhile; ?>
                </div>
            </div>
            <?php endif; ?>
            
            <!-- Total Biaya -->
            <div class="flex justify-between items-center p-3 bg-red-900/30 rounded-lg">
                <div class="flex items-center gap-3">
                    <i data-lucide="trending-down" class="icon-sm text-red-500"></i>
                    <span class="font-bold text-white">Total Biaya</span>
                </div>
                <span class="font-bold text-red-400 text-lg">- <?= formatRupiah($total_biaya) ?></span>
            </div>
            
            <!-- Laba Bersih -->
            <div class="flex justify-between items-center p-3 <?= $laba_bersih >= 0 ? 'bg-green-900/30' : 'bg-red-900/30' ?> rounded-lg">
                <div class="flex items-center gap-3">
                    <i data-lucide="<?= $laba_bersih >= 0 ? 'trending-up' : 'trending-down'; ?>" 
                       class="icon-sm <?= $laba_bersih >= 0 ? 'text-green-500' : 'text-red-500' ?>"></i>
                    <div>
                        <span class="font-bold text-lg text-white">LABA BERSIH</span>
                        <p class="text-gray-300 text-xs mt-1">
                            Periode: <?= date('d F Y', strtotime($tgl_awal)) ?> 
                            <?= $tgl_awal != $tgl_akhir ? ' - ' . date('d F Y', strtotime($tgl_akhir)) : '' ?>
                        </p>
                    </div>
                </div>
                <span class="font-bold text-2xl <?= $laba_bersih >= 0 ? 'text-green-300' : 'text-red-300' ?>">
                    <?= formatRupiah($laba_bersih) ?>
                </span>
            </div>
        </div>
    </div>
    
    <!-- Detail Transaksi -->
    <div class="card bg-zinc-900 border border-zinc-800 overflow-hidden mb-6">
        <div class="p-4 border-b border-zinc-800">
            <h3 class="text-white font-semibold flex items-center gap-2">
                <i data-lucide="receipt" class="icon text-purple-500"></i>
                Detail Transaksi
            </h3>
            <p class="text-gray-400 text-sm mt-1">
                <?= date('d F Y', strtotime($tgl_awal)) ?> 
                <?= $tgl_awal != $tgl_akhir ? ' - ' . date('d F Y', strtotime($tgl_akhir)) : '' ?>
            </p>
        </div>
        
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="border-b border-zinc-800 bg-zinc-900">
                        <th class="text-left p-4 text-gray-400 font-medium">Tanggal</th>
                        <th class="text-left p-4 text-gray-400 font-medium">No. Transaksi</th>
                        <th class="text-left p-4 text-gray-400 font-medium">Barber</th>
                        <th class="text-left p-4 text-gray-400 font-medium">Pelanggan</th>
                        <th class="text-right p-4 text-gray-400 font-medium">Total</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $counter = 0;
                    while($row = $result_transaksi->fetch_assoc()): 
                        $counter++;
                        $isEven = $counter % 2 == 0;
                    ?>
                    <tr class="<?= $isEven ? 'bg-zinc-900' : 'bg-zinc-800/50' ?> hover:bg-zinc-800 transition-colors">
                        <td class="p-4 text-gray-300"><?= date('d/m/Y', strtotime($row['transaction_date'])) ?></td>
                        <td class="p-4 text-white"><?= htmlspecialchars($row['transaction_code'] ?? $row['id']) ?></td>
                        <td class="p-4 text-gray-300"><?= htmlspecialchars($row['barber_name'] ?? '-') ?></td>
                        <td class="p-4 text-white"><?= htmlspecialchars($row['customer_name'] ?? 'Walk-in') ?></td>
                        <td class="p-4 text-right text-amber-500 font-medium"><?= formatRupiah($row['total_amount']) ?></td>
                    </tr>
                    <?php endwhile; ?>
                    
                    <?php if($result_transaksi->num_rows == 0): ?>
                    <tr>
                        <td colspan="5" class="p-8 text-center">
                            <i data-lucide="receipt" class="icon text-gray-400 mx-auto mb-4"></i>
                            <p class="text-gray-400">Belum ada transaksi pada periode ini</p>
                            <p class="text-gray-500 text-sm mt-2">Pilih periode lain atau buat transaksi baru</p>
                        </td>
                    </tr>
                    <?php endif; ?>
                </tbody>
                <tfoot class="border-t border-zinc-800 bg-zinc-900 font-semibold">
                    <tr>
                        <td colspan="4" class="p-4 text-gray-400 text-right">
                            <div class="flex items-center gap-2 justify-end">
                                <i data-lucide="calculator" class="icon-sm"></i>
                                <span>TOTAL PENDAPATAN</span>
                            </div>
                        </td>
                        <td class="p-4 text-right text-green-400 text-lg">
                            <?= formatRupiah($total_pendapatan) ?>
                        </td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>

    <!-- ==================== VERSI CETAK ==================== -->
    <div class="print-only">
        <div style="text-align: center; margin-bottom: 30px; padding-top: 20px;">
            <h1 style="font-size: 24pt; font-weight: bold; margin-bottom: 10px; color: #000;">BARBER SHOP</h1>
            <h2 style="font-size: 18pt; margin-bottom: 5px; color: #000;">LAPORAN LABA RUGI</h2>
            <p style="font-size: 11pt; margin: 5px 0; color: #000;">Periode: <?= date('F Y', strtotime($tgl_awal)) ?></p>
            <p style="font-size: 10pt; color: #000; margin: 5px 0;">Dicetak: <?= date('d/m/Y H:i:s') ?></p>
            <hr style="border: 1px solid #000; margin: 20px 0;">
        </div>
        
        <!-- Ringkasan Statistik untuk Print -->
        <div style="margin-bottom: 20px;">
            <table style="width: 100%; border-collapse: collapse; margin-bottom: 20px;">
                <tr>
                    <td style="border: 1px solid #000; padding: 8px; font-weight: bold; width: 25%;">PENDAPATAN</td>
                    <td style="border: 1px solid #000; padding: 8px; text-align: right; width: 25%;"><?= formatRupiah($total_pendapatan) ?></td>
                    <td style="border: 1px solid #000; padding: 8px; font-weight: bold; width: 25%;">GAJI (40%)</td>
                    <td style="border: 1px solid #000; padding: 8px; text-align: right; width: 25%;"><?= formatRupiah($total_gaji) ?></td>
                </tr>
                <tr>
                    <td style="border: 1px solid #000; padding: 8px; font-weight: bold;">PENGELUARAN</td>
                    <td style="border: 1px solid #000; padding: 8px; text-align: right;"><?= formatRupiah($total_pengeluaran_lain) ?></td>
                    <td style="border: 1px solid #000; padding: 8px; font-weight: bold;">LABA BERSIH</td>
                    <td style="border: 1px solid #000; padding: 8px; text-align: right; font-weight: bold; <?= $laba_bersih >= 0 ? 'color: #006400;' : 'color: #8B0000;' ?>">
                        <?= formatRupiah($laba_bersih) ?>
                    </td>
                </tr>
            </table>
        </div>
        
        <!-- Detail Gaji Karyawan untuk Print -->
        <?php if(count($detail_gaji) > 0): ?>
        <div style="margin-bottom: 25px; page-break-inside: avoid;">
            <h3 style="font-size: 14pt; font-weight: bold; margin-bottom: 10px; color: #000; border-bottom: 2px solid #000; padding-bottom: 5px;">
                DETAIL GAJI KARYAWAN
            </h3>
            
            <table style="width: 100%; border-collapse: collapse; font-size: 10pt;">
                <thead>
                    <tr style="background-color: #f2f2f2;">
                        <th style="border: 1px solid #000; padding: 8px; text-align: left;">Nama Barber</th>
                        <th style="border: 1px solid #000; padding: 8px; text-align: center;">Jumlah Transaksi</th>
                        <th style="border: 1px solid #000; padding: 8px; text-align: right;">Total Penjualan</th>
                        <th style="border: 1px solid #000; padding: 8px; text-align: right;">Gaji (40%)</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($detail_gaji as $gaji): ?>
                    <tr>
                        <td style="border: 1px solid #000; padding: 6px 8px;"><?= htmlspecialchars($gaji['barber_name']) ?></td>
                        <td style="border: 1px solid #000; padding: 6px 8px; text-align: center;"><?= $gaji['jumlah_transaksi'] ?></td>
                        <td style="border: 1px solid #000; padding: 6px 8px; text-align: right;"><?= formatRupiah($gaji['total_penjualan']) ?></td>
                        <td style="border: 1px solid #000; padding: 6px 8px; text-align: right; font-weight: bold;"><?= formatRupiah($gaji['gaji']) ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
                <tfoot>
                    <tr style="background-color: #ffe6e6;">
                        <td colspan="2" style="border: 1px solid #000; padding: 10px; font-weight: bold; text-align: right;">TOTAL:</td>
                        <td style="border: 1px solid #000; padding: 10px; font-weight: bold; text-align: right;"><?= formatRupiah($total_penjualan_barber) ?></td>
                        <td style="border: 1px solid #000; padding: 10px; font-weight: bold; text-align: right; color: #8B0000;"><?= formatRupiah($total_gaji) ?></td>
                    </tr>
                </tfoot>
            </table>
        </div>
        <?php endif; ?>
        
        <!-- Detail Perhitungan untuk Print -->
        <div style="margin-bottom: 30px; page-break-inside: avoid;">
            <h3 style="font-size: 14pt; font-weight: bold; margin-bottom: 10px; color: #000; border-bottom: 2px solid #000; padding-bottom: 5px;">
                PERHITUNGAN LABA RUGI
            </h3>
            
            <table style="width: 100%; border-collapse: collapse; margin-bottom: 15px;">
                <tr>
                    <td style="border: 1px solid #000; padding: 10px; font-weight: bold; background-color: #f9f9f9;">Pendapatan Usaha</td>
                    <td style="border: 1px solid #000; padding: 10px; text-align: right; font-weight: bold;"><?= formatRupiah($total_pendapatan) ?></td>
                </tr>
                <tr>
                    <td style="border: 1px solid #000; padding: 10px;">&nbsp;&nbsp;- Biaya Gaji Karyawan (40%)</td>
                    <td style="border: 1px solid #000; padding: 10px; text-align: right;">- <?= formatRupiah($total_gaji) ?></td>
                </tr>
                <tr>
                    <td style="border: 1px solid #000; padding: 10px;">&nbsp;&nbsp;- Biaya Operasional Lain</td>
                    <td style="border: 1px solid #000; padding: 10px; text-align: right;">- <?= formatRupiah($total_pengeluaran_lain) ?></td>
                </tr>
                <tr style="border-top: 2px solid #000;">
                    <td style="border: 1px solid #000; padding: 10px; font-weight: bold; background-color: #f0f0f0;">Total Biaya</td>
                    <td style="border: 1px solid #000; padding: 10px; text-align: right; font-weight: bold;">- <?= formatRupiah($total_biaya) ?></td>
                </tr>
                <tr style="background-color: <?= $laba_bersih >= 0 ? '#e8f5e8' : '#ffebee'; ?>">
                    <td style="border: 1px solid #000; padding: 10px; font-weight: bold; font-size: 12pt;">LABA BERSIH</td>
                    <td style="border: 1px solid #000; padding: 10px; text-align: right; font-weight: bold; font-size: 12pt; <?= $laba_bersih >= 0 ? 'color: #006400;' : 'color: #8B0000;' ?>">
                        <?= formatRupiah($laba_bersih) ?>
                    </td>
                </tr>
            </table>
        </div>
        
        <!-- Footer untuk Print -->
        <div style="margin-top: 50px; text-align: center; font-size: 9pt; color: #666; border-top: 1px solid #ccc; padding-top: 20px;">
            <p>Laporan ini dicetak secara otomatis dari sistem Barber Shop</p>
            <p>© <?= date('Y') ?> Barber Shop - Sistem Gaji: 40% dari total penjualan per barber</p>
        </div>
    </div>
    <!-- ==================== AKHIR VERSI CETAK ==================== -->
    
    <!-- Script JavaScript -->
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        lucide.createIcons();
        
        <?php if($laba_bersih < 0): ?>
        setTimeout(function() {
            alert('⚠️ PERINGATAN: Laba bersih negatif pada periode ini!');
        }, 1000);
        <?php endif; ?>
        
        // Optimasi untuk print
        window.onbeforeprint = function() {
            // Sembunyikan semua element dengan class no-print
            document.querySelectorAll('.no-print').forEach(el => {
                el.style.display = 'none';
            });
            
            // Tampilkan element dengan class print-only
            document.querySelectorAll('.print-only').forEach(el => {
                el.style.display = 'block';
            });
        };
        
        window.onafterprint = function() {
            // Kembalikan tampilan normal setelah print
            document.querySelectorAll('.no-print').forEach(el => {
                el.style.display = '';
            });
            
            document.querySelectorAll('.print-only').forEach(el => {
                el.style.display = 'none';
            });
        };
    });
    </script>
</body>
</html>