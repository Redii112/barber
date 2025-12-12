<?php
include 'config.php';

// Include library FPDF
require('fpdf/fpdf.php');

// Query data jurnal lengkap dari database
$sql = "
    -- Data Pendapatan (Debit Pendapatan, Kredit Kas)
    SELECT 
        transaction_date as tanggal,
        CONCAT('Pendapatan - ', customer_name) as keterangan,
        '400 - Pendapatan Jasa' as akun,
        total_amount as debit,
        0 as credit,
        'Pendapatan' as jenis
    FROM transactions
    WHERE DATE(transaction_date) = CURDATE()
    
    UNION ALL
    
    -- Data Kas dari Pendapatan (Kredit Kas dari pendapatan)
    SELECT 
        transaction_date as tanggal,
        CONCAT('Kas - ', customer_name) as keterangan,
        '101 - Kas' as akun,
        0 as debit,
        total_amount as credit,
        'Kas' as jenis
    FROM transactions
    WHERE DATE(transaction_date) = CURDATE()
    
    UNION ALL
    
    -- Data Pengeluaran (Debit Beban)
    SELECT 
        expense_date as tanggal,
        CONCAT('Pengeluaran - ', category) as keterangan,
        CONCAT('500 - ', category) as akun,
        amount as debit,
        0 as credit,
        'Pengeluaran' as jenis
    FROM expenses
    WHERE expense_date = CURDATE()
    
    UNION ALL
    
    -- Data Kas dari Pengeluaran (Kredit Kas dari pengeluaran)
    SELECT 
        expense_date as tanggal,
        CONCAT('Kas - ', category) as keterangan,
        '101 - Kas' as akun,
        0 as debit,
        amount as credit,
        'Kas' as jenis
    FROM expenses
    WHERE expense_date = CURDATE()
    
    ORDER BY tanggal, jenis
";

$result = $conn->query($sql);
$journalData = [];
$totalDebit = 0;
$totalCredit = 0;

if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $journalData[] = $row;
        $totalDebit += $row['debit'];
        $totalCredit += $row['credit'];
    }
} else {
    // Data dummy jika tidak ada data
    $journalData = [
        [
            'tanggal' => date('Y-m-d'),
            'keterangan' => 'Tidak ada transaksi hari ini',
            'akun' => '-',
            'debit' => 0,
            'credit' => 0,
            'jenis' => 'Informasi'
        ]
    ];
}

// Buat PDF
class PDF extends FPDF {
    // Header
    function Header() {
        $this->SetFont('Arial','B',16);
        $this->Cell(0,10,'LAPORAN JURNAL HARIAN',0,1,'C');
        $this->SetFont('Arial','B',14);
        $this->Cell(0,8,'BARBERSHOP STYLE',0,1,'C');
        $this->SetFont('Arial','',11);
        $this->Cell(0,6,'Jl. Contoh No. 123, Jakarta - Telp: (021) 123-4567',0,1,'C');
        
        // Garis pembatas
        $this->Line(10, $this->GetY(), 200, $this->GetY());
        $this->Ln(5);
        
        // Informasi laporan
        $this->SetFont('Arial','',10);
        $this->Cell(0,6,'Periode: ' . date('d F Y'),0,1,'L');
        $this->Cell(0,6,'Tanggal Cetak: ' . date('d/m/Y H:i:s'),0,1,'L');
        $this->Ln(5);
    }
    
    // Footer
    function Footer() {
        $this->SetY(-15);
        $this->SetFont('Arial','I',8);
        $this->Cell(0,10,'Halaman ' . $this->PageNo() . '/{nb}',0,0,'C');
    }
    
    // Table Header
    function TableHeader($header) {
        $this->SetFillColor(59, 89, 152); // Warna biru
        $this->SetTextColor(255);
        $this->SetDrawColor(0,0,0);
        $this->SetLineWidth(.3);
        $this->SetFont('','B');
        
        // Lebar kolom
        $w = array(25, 60, 45, 30, 30);
        
        for($i=0; $i<count($header); $i++)
            $this->Cell($w[$i],7,$header[$i],1,0,'C',true);
        $this->Ln();
    }
    
    // Table Data
    function TableData($data) {
        // Warna dan font untuk data
        $this->SetFillColor(255,255,255);
        $this->SetTextColor(0);
        $this->SetFont('');
        
        // Lebar kolom
        $w = array(25, 60, 45, 30, 30);
        $fill = false;
        
        foreach($data as $row) {
            $this->Cell($w[0],6,$row[0],'LR',0,'C',$fill);
            $this->Cell($w[1],6,$row[1],'LR',0,'L',$fill);
            $this->Cell($w[2],6,$row[2],'LR',0,'L',$fill);
            $this->Cell($w[3],6,$row[3],'LR',0,'R',$fill);
            $this->Cell($w[4],6,$row[4],'LR',0,'R',$fill);
            $this->Ln();
            $fill = !$fill;
        }
        
        // Closing line
        $this->Cell(array_sum($w),0,'','T');
    }
}

// Buat instance PDF
$pdf = new PDF();
$pdf->AliasNbPages();
$pdf->AddPage();

// Header tabel
$header = array('Tanggal', 'Keterangan', 'Akun', 'Debit', 'Kredit');

// Format data untuk tabel
$tableData = [];
foreach($journalData as $row) {
    $debit = $row['debit'] > 0 ? 'Rp ' . number_format($row['debit'], 0, ',', '.') : '-';
    $credit = $row['credit'] > 0 ? 'Rp ' . number_format($row['credit'], 0, ',', '.') : '-';
    
    $tableData[] = array(
        date('d/m/Y', strtotime($row['tanggal'])),
        substr($row['keterangan'], 0, 40), // Batasi panjang teks
        $row['akun'],
        $debit,
        $credit
    );
}

// Tambahkan tabel
$pdf->TableHeader($header);
$pdf->TableData($tableData);
$pdf->Ln(10);

// Total section
$pdf->SetFont('Arial','B',12);
$pdf->Cell(130, 10, 'TOTAL:', 1, 0, 'R');
$pdf->Cell(30, 10, 'Rp ' . number_format($totalDebit, 0, ',', '.'), 1, 0, 'R');
$pdf->Cell(30, 10, 'Rp ' . number_format($totalCredit, 0, ',', '.'), 1, 1, 'R');

// Status jurnal
$pdf->Ln(8);
$pdf->SetFont('Arial','B',12);
if ($totalDebit == $totalCredit) {
    $pdf->SetTextColor(0, 128, 0); // Hijau
    $pdf->Cell(0, 10, '✓ JURNAL SEIMBANG (Debit = Kredit)', 0, 1, 'C');
} else {
    $pdf->SetTextColor(255, 0, 0); // Merah
    $pdf->Cell(0, 10, '✗ JURNAL TIDAK SEIMBANG (Debit ≠ Kredit)', 0, 1, 'C');
    $pdf->SetTextColor(0, 0, 0);
    $pdf->SetFont('Arial','',10);
    $pdf->Cell(0, 6, 'Selisih: Rp ' . number_format(abs($totalDebit - $totalCredit), 0, ',', '.'), 0, 1, 'C');
}

// Keterangan akun
$pdf->Ln(10);
$pdf->SetFont('Arial','B',11);
$pdf->Cell(0, 8, 'KETERANGAN AKUN:', 0, 1, 'L');
$pdf->SetFont('Arial','',10);

$accounts = array(
    '101' => 'Kas',
    '400' => 'Pendapatan Jasa',
    '500' => 'Beban Operasional'
);

foreach($accounts as $code => $name) {
    $pdf->Cell(15, 6, $code, 0, 0);
    $pdf->Cell(0, 6, $name, 0, 1);
}

// Tanda tangan
$pdf->Ln(15);
$pdf->SetFont('Arial','',10);
$pdf->Cell(0, 5, 'Mengetahui,', 0, 1, 'R');
$pdf->Ln(15);
$pdf->SetFont('Arial','B',10);
$pdf->Cell(0, 5, '_________________________', 0, 1, 'R');
$pdf->SetFont('Arial','',10);
$pdf->Cell(0, 5, 'Manager Barbershop', 0, 1, 'R');

// Output PDF
$pdf->Output('D', 'Laporan_Jurnal_' . date('Y-m-d') . '.pdf');
exit;
?>