<?php
include 'config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Ambil data dari form
    $expense_date = sanitize($_POST['expense_date']);
    $category = sanitize($_POST['category']);
    $description = sanitize($_POST['description']);
    $amount = floatval($_POST['amount']);
    $payment_method = sanitize($_POST['payment_method']);
    $created_by = $_SESSION['user_id'];
    
    // Validasi
    if (empty($expense_date) || empty($category) || $amount <= 0) {
        header('Location: index.php?page=expenses&error=Data tidak lengkap');
        exit;
    }
    
    // Insert ke database
    $sql = "INSERT INTO expenses (expense_date, category, description, amount, payment_method, created_by) 
            VALUES (?, ?, ?, ?, ?, ?)";
    
    $stmt = $conn->prepare($sql);
    if ($stmt) {
        $stmt->bind_param("sssdsi", $expense_date, $category, $description, $amount, $payment_method, $created_by);
        
        if ($stmt->execute()) {
            $amount_formatted = 'Rp ' . number_format($amount, 0, ',', '.');
            header("Location: index.php?page=expenses&success=Pengeluaran {$category} sebesar {$amount_formatted} berhasil disimpan");
            exit;
        } else {
            header('Location: index.php?page=expenses&error=Gagal menyimpan pengeluaran: ' . $stmt->error);
            exit;
        }
    } else {
        header('Location: index.php?page=expenses&error=Gagal mempersiapkan query');
        exit;
    }
} else {
    header('Location: index.php');
    exit;
}
?>