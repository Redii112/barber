<?php
session_start();
require_once 'config.php'; // Sesuaikan dengan koneksi Anda

// Proses filter
$bulan = date('m');
$tahun = date('Y');
$barber_id = isset($_GET['barber_id']) ? $_GET['barber_id'] : 'all';

if(isset($_GET['bulan']) && isset($_GET['tahun'])) {
    $bulan = $_GET['bulan'];
    $tahun = $_GET['tahun'];
}

$tgl_awal = "$tahun-$bulan-01";
$tgl_akhir = date('Y-m-t', strtotime($tgl_awal));

// Fungsi format rupiah
function rupiah($angka) {
    return 'Rp ' . number_format($angka, 0, ',', '.');
}

// 1. HITUNG TOTAL PENDAPATAN
$sql_pendapatan = "SELECT SUM(td.subtotal) as total_pendapatan
                  FROM transactions t
                  JOIN transaction_details td ON t.id = td.transaction_id
                  WHERE DATE(t.transaction_date) BETWEEN '$tgl_awal' AND '$tgl_akhir'
                  AND t.status = 'completed'";

if($barber_id != 'all') {
    $sql_pendapatan .= " AND t.barber_id = $barber_id";
}

$result_pendapatan = mysqli_query($conn, $sql_pendapatan);
$total_pendapatan = mysqli_fetch_assoc($result_pendapatan)['total_pendapatan'] ?? 0;

// 2. HITUNG TOTAL GAJI BARBER
$sql_gaji = "SELECT SUM(td.subtotal * 0.6) as total_gaji, 
             b.name as barber_name
             FROM transactions t
             JOIN transaction_details td ON t.id = td.transaction_id
             JOIN barbers b ON t.barber_id = b.id
             WHERE DATE(t.transaction_date) BETWEEN '$tgl_awal' AND '$tgl_akhir'
             AND t.status = 'completed'";

if($barber_id != 'all') {
    $sql_gaji .= " AND t.barber_id = $barber_id";
}

$sql_gaji .= " GROUP BY t.barber_id";
$result_gaji = mysqli_query($conn, $sql_gaji);

$total_gaji = 0;
$detail_gaji = [];
while($row = mysqli_fetch_assoc($result_gaji)) {
    $total_gaji += $row['total_gaji'];
    $detail_gaji[] = $row;
}

// 3. HITUNG PENGELUARAN LAIN (EXPENSES)
$sql_expenses = "SELECT SUM(amount) as total_expenses
                FROM expenses
                WHERE DATE(date) BETWEEN '$tgl_awal' AND '$tgl_akhir'";
$result_expenses = mysqli_query($conn, $sql_expenses);
$total_expenses = mysqli_fetch_assoc($result_expenses)['total_expenses'] ?? 0;

// 4. HITUNG LABA BERSIH
$total_pengeluaran = $total_gaji + $total_expenses;
$laba_bersih = $total_pendapatan - $total_pengeluaran;

// 5. AMBIL DETAIL TRANSAKSI
$sql_detail = "SELECT t.*, td.*, s.name as service_name, 
               b.name as barber_name, c.name as customer_name
               FROM transactions t
               JOIN transaction_details td ON t.id = td.transaction_id
               JOIN services s ON td.service_id = s.id
               LEFT JOIN barbers b ON t.barber_id = b.id
               LEFT JOIN customers c ON t.customer_id = c.id
               WHERE DATE(t.transaction_date) BETWEEN '$tgl_awal' AND '$tgl_akhir'
               AND t.status = 'completed'";

if($barber_id != 'all') {
    $sql_detail .= " AND t.barber_id = $barber_id";
}

$sql_detail .= " ORDER BY t.transaction_date DESC";
$result_detail = mysqli_query($conn, $sql_detail);

// 6. AMBIL DATA BARBER UNTUK FILTER
$sql_barbers = "SELECT * FROM barbers ORDER BY name";
$result_barbers = mysqli_query($conn, $sql_barbers);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Laba Rugi - Barber Shop</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        @media print {
            .no-print { display: none !important; }
            body { font-size: 11pt; }
            .table th, .table td { padding: 4px; }
            .card { border: none; }
        }
        .summary-card {
            border-radius: 10px;
            color: white;
            padding: 15px;
            margin-bottom: 15px;
        }
        .card-income { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); }
        .card-salary { background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); }
        .card-expense { background: linear-gradient(135deg, #f6d365 0%, #fda085 100%); }
        .card-profit { background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); }
        .table-sm th, .table-sm td { font-size: 0.9rem; }
        .profit-positive { color: #28a745; }
        .profit-negative { color: #dc3545; }
    </style>
</head>
<body>
    <div class="container-fluid mt-3">
        <div class="card shadow">
            <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                <h4 class="mb-0"><i class="fas fa-chart-line"></i> LAPORAN LABA RUGI</h4>
                <div class="no-print">
                    <button onclick="window.print()" class="btn btn-light btn-sm">
                        <i class="fas fa-print"></i> Cetak
                    </button>
                </div>
            </div>
            
            <div class="card-body">
                <!-- Filter Form -->
                <form method="GET" class="row g-3 mb-4 no-print">
                    <div class="col-md-3">
                        <label>Bulan</label>
                        <select name="bulan" class="form-select form-select-sm">
                            <?php for($i=1; $i<=12; $i++): ?>
                            <option value="<?= sprintf('%02d', $i) ?>" <?= $i == $bulan ? 'selected' : '' ?>>
                                <?= date('F', mktime(0,0,0,$i,1)) ?>
                            </option>
                            <?php endfor; ?>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label>Tahun</label>
                        <select name="tahun" class="form-select form-select-sm">
                            <?php for($i=date('Y')-1; $i<=date('Y'); $i++): ?>
                            <option value="<?= $i ?>" <?= $i == $tahun ? 'selected' : '' ?>><?= $i ?></option>
                            <?php endfor; ?>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label>Barber</label>
                        <select name="barber_id" class="form-select form-select-sm">
                            <option value="all">Semua Barber</option>
                            <?php while($barber = mysqli_fetch_assoc($result_barbers)): ?>
                            <option value="<?= $barber['id'] ?>" <?= $barber['id'] == $barber_id ? 'selected' : '' ?>>
                                <?= $barber['name'] ?>
                            </option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="col-md-3 d-flex align-items-end">
                        <button type="submit" class="btn btn-primary btn-sm">
                            <i class="fas fa-filter"></i> Filter
                        </button>
                    </div>
                </form>
                
                <!-- Header untuk Cetak -->
                <div class="text-center mb-4 d-print-block">
                    <h3 class="mb-1">BARBER SHOP SYSTEM</h3>
                    <h5 class="mb-1">Laporan Laba Rugi</h5>
                    <p class="mb-0">Periode: <?= date('F Y', strtotime($tgl_awal)) ?></p>
                    <p class="mb-0">
                        <?= $barber_id != 'all' ? 'Barber: ' . mysqli_fetch_assoc(mysqli_query($conn, "SELECT name FROM barbers WHERE id = $barber_id"))['name'] : 'Semua Barber' ?>
                    </p>
                    <hr>
                </div>
                
                <!-- Ringkasan Statistik -->
                <div class="row mb-4">
                    <div class="col-md-3">
                        <div class="summary-card card-income shadow">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="mb-1"><i class="fas fa-money-bill-wave"></i> PENDAPATAN</h6>
                                    <h3 class="mb-0"><?= rupiah($total_pendapatan) ?></h3>
                                </div>
                                <i class="fas fa-chart-bar fa-2x opacity-75"></i>
                            </div>
                            <small class="d-block mt-2">Total transaksi jasa</small>
                        </div>
                    </div>
                    
                    <div class="col-md-3">
                        <div class="summary-card card-salary shadow">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="mb-1"><i class="fas fa-user-tie"></i> GAJI (60%)</h6>
                                    <h3 class="mb-0"><?= rupiah($total_gaji) ?></h3>
                                </div>
                                <i class="fas fa-users fa-2x opacity-75"></i>
                            </div>
                            <small class="d-block mt-2">60% dari pendapatan</small>
                        </div>
                    </div>
                    
                    <div class="col-md-3">
                        <div class="summary-card card-expense shadow">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="mb-1"><i class="fas fa-shopping-cart"></i> PENGELUARAN</h6>
                                    <h3 class="mb-0"><?= rupiah($total_expenses) ?></h3>
                                </div>
                                <i class="fas fa-cart-arrow-down fa-2x opacity-75"></i>
                            </div>
                            <small class="d-block mt-2">Biaya operasional</small>
                        </div>
                    </div>
                    
                    <div class="col-md-3">
                        <div class="summary-card card-profit shadow">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="mb-1"><i class="fas fa-coins"></i> LABA BERSIH</h6>
                                    <h3 class="mb-0 <?= $laba_bersih >= 0 ? 'profit-positive' : 'profit-negative' ?>">
                                        <?= rupiah($laba_bersih) ?>
                                    </h3>
                                </div>
                                <i class="fas fa-hand-holding-usd fa-2x opacity-75"></i>
                            </div>
                            <small class="d-block mt-2">Pendapatan - Pengeluaran</small>
                        </div>
                    </div>
                </div>
                
                <!-- Detail Perhitungan Laba Rugi -->
                <div class="card mb-4">
                    <div class="card-header bg-light">
                        <h5 class="mb-0"><i class="fas fa-calculator"></i> PERHITUNGAN LABA RUGI</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered">
                                <tbody>
                                    <!-- PENDAPATAN -->
                                    <tr class="table-light">
                                        <td colspan="2"><strong>A. PENDAPATAN USAHA</strong></td>
                                    </tr>
                                    <tr>
                                        <td width="70%">&nbsp;&nbsp;Penjualan Jasa Potong Rambut</td>
                                        <td width="30%" class="text-end"><?= rupiah($total_pendapatan) ?></td>
                                    </tr>
                                    <tr class="table-success">
                                        <td><strong>TOTAL PENDAPATAN</strong></td>
                                        <td class="text-end"><strong><?= rupiah($total_pendapatan) ?></strong></td>
                                    </tr>
                                    
                                    <tr><td colspan="2" style="height: 10px;"></td></tr>
                                    
                                    <!-- BEBAN OPERASIONAL -->
                                    <tr class="table-light">
                                        <td colspan="2"><strong>B. BEBAN OPERASIONAL</strong></td>
                                    </tr>
                                    
                                    <!-- Detail Gaji Per Barber -->
                                    <?php if(!empty($detail_gaji)): ?>
                                    <tr>
                                        <td colspan="2"><strong>&nbsp;&nbsp;1. Beban Gaji Karyawan (60%)</strong></td>
                                    </tr>
                                    <?php foreach($detail_gaji as $gaji): ?>
                                    <tr>
                                        <td>&nbsp;&nbsp;&nbsp;&nbsp;• <?= $gaji['barber_name'] ?></td>
                                        <td class="text-end"><?= rupiah($gaji['total_gaji']) ?></td>
                                    </tr>
                                    <?php endforeach; ?>
                                    <?php endif; ?>
                                    
                                    <tr>
                                        <td>&nbsp;&nbsp;2. Beban Operasional Lainnya</td>
                                        <td class="text-end"><?= rupiah($total_expenses) ?></td>
                                    </tr>
                                    
                                    <tr class="table-danger">
                                        <td><strong>TOTAL BEBAN OPERASIONAL</strong></td>
                                        <td class="text-end"><strong><?= rupiah($total_pengeluaran) ?></strong></td>
                                    </tr>
                                    
                                    <tr><td colspan="2" style="height: 10px;"></td></tr>
                                    
                                    <!-- LABA BERSIH -->
                                    <tr class="table-primary">
                                        <td><strong>C. LABA BERSIH (A - B)</strong></td>
                                        <td class="text-end">
                                            <strong class="<?= $laba_bersih >= 0 ? 'profit-positive' : 'profit-negative' ?>">
                                                <?= rupiah($laba_bersih) ?>
                                            </strong>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                
                <!-- Detail Transaksi -->
                <div class="card">
                    <div class="card-header bg-light d-flex justify-content-between align-items-center">
                        <h5 class="mb-0"><i class="fas fa-list"></i> DETAIL TRANSAKSI</h5>
                        <span class="badge bg-primary"><?= mysqli_num_rows($result_detail) ?> transaksi</span>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-sm table-hover table-striped">
                                <thead class="table-dark">
                                    <tr>
                                        <th>#</th>
                                        <th>Tanggal</th>
                                        <th>No. Transaksi</th>
                                        <th>Pelanggan</th>
                                        <th>Barber</th>
                                        <th>Jasa</th>
                                        <th class="text-end">Harga</th>
                                        <th class="text-end">Subtotal</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                    $no = 1;
                                    mysqli_data_seek($result_detail, 0); // Reset pointer
                                    while($row = mysqli_fetch_assoc($result_detail)): 
                                    ?>
                                    <tr>
                                        <td><?= $no++ ?></td>
                                        <td><?= date('d/m/y', strtotime($row['transaction_date'])) ?></td>
                                        <td><?= $row['transaction_code'] ?? $row['id'] ?></td>
                                        <td><?= $row['customer_name'] ?? 'Walk-in' ?></td>
                                        <td><?= $row['barber_name'] ?? '-' ?></td>
                                        <td><?= $row['service_name'] ?></td>
                                        <td class="text-end"><?= rupiah($row['price']) ?></td>
                                        <td class="text-end"><?= rupiah($row['subtotal']) ?></td>
                                    </tr>
                                    <?php endwhile; ?>
                                    
                                    <?php if(mysqli_num_rows($result_detail) == 0): ?>
                                    <tr>
                                        <td colspan="8" class="text-center text-muted py-3">
                                            <i class="fas fa-info-circle"></i> Tidak ada transaksi pada periode ini
                                        </td>
                                    </tr>
                                    <?php endif; ?>
                                </tbody>
                                <tfoot class="table-success">
                                    <tr>
                                        <td colspan="7" class="text-end"><strong>TOTAL PENDAPATAN:</strong></td>
                                        <td class="text-end"><strong><?= rupiah($total_pendapatan) ?></strong></td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>
                </div>
                
                <!-- Catatan Kaki -->
                <div class="row mt-4 no-print">
                    <div class="col-md-6">
                        <div class="alert alert-info">
                            <h6><i class="fas fa-info-circle"></i> Informasi:</h6>
                            <ul class="mb-0">
                                <li>Perhitungan gaji menggunakan 60% dari setiap transaksi</li>
                                <li>Data pengeluaran diambil dari tabel <code>expenses</code></li>
                                <li>Laporan dapat difilter berdasarkan barber tertentu</li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="alert alert-warning">
                            <h6><i class="fas fa-lightbulb"></i> Saran:</h6>
                            <ul class="mb-0">
                                <li>Cetak laporan ini setiap akhir bulan untuk arsip</li>
                                <li>Simpan laporan untuk perhitungan pajak tahunan</li>
                                <li>Review pengeluaran untuk efisiensi biaya</li>
                            </ul>
                        </div>
                    </div>
                </div>
                
                <!-- Tombol Aksi -->
                <div class="d-flex justify-content-between mt-3 no-print">
                    <a href="dashboard.php" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Kembali ke Dashboard
                    </a>
                    <div>
                        <button onclick="exportToExcel()" class="btn btn-success">
                            <i class="fas fa-file-excel"></i> Export Excel
                        </button>
                        <button onclick="window.print()" class="btn btn-primary">
                            <i class="fas fa-print"></i> Cetak Laporan
                        </button>
                    </div>
                </div>
            </div>
            
            <!-- Footer -->
            <div class="card-footer text-muted text-center no-print">
                <small>
                    Laporan dihasilkan pada: <?= date('d/m/Y H:i:s') ?> | 
                    Periode: <?= date('d/m/Y', strtotime($tgl_awal)) ?> - <?= date('d/m/Y', strtotime($tgl_akhir)) ?>
                </small>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
    // Fungsi export ke Excel sederhana
    function exportToExcel() {
        let table = document.querySelector('.table');
        let html = table.outerHTML;
        
        // Buat blob dan download
        let blob = new Blob([html], {type: 'application/vnd.ms-excel'});
        let url = URL.createObjectURL(blob);
        let a = document.createElement('a');
        a.href = url;
        a.download = 'Laporan_Laba_Rugi_<?= date('Y-m-d') ?>.xls';
        document.body.appendChild(a);
        a.click();
        document.body.removeChild(a);
    }
    
    // Alert jika laba rugi negatif
    <?php if($laba_bersih < 0): ?>
    window.onload = function() {
        alert('⚠️ PERHATIAN: Laba bersih negatif pada periode ini. Perlu evaluasi pengeluaran!');
    };
    <?php endif; ?>
    </script>
</body>
</html>