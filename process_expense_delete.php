<?php
include 'config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['expense_id'])) {
    $expense_id = intval($_POST['expense_id']);
    
    // Ambil data pengeluaran sebelum dihapus (untuk pesan)
    $sql_select = "SELECT category, amount FROM expenses WHERE id = ?";
    $stmt_select = $conn->prepare($sql_select);
    $stmt_select->bind_param("i", $expense_id);
    $stmt_select->execute();
    $result = $stmt_select->get_result();
    
    $category = '';
    $amount = 0;
    
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $category = $row['category'];
        $amount = $row['amount'];
    }
    
    // Hapus pengeluaran
    $sql = "DELETE FROM expenses WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $expense_id);
    
    if ($stmt->execute()) {
        $amount_formatted = 'Rp ' . number_format($amount, 0, ',', '.');
        header("Location: index.php?page=expenses&success=Pengeluaran {$category} sebesar {$amount_formatted} berhasil dihapus");
        exit;
    } else {
        header('Location: index.php?page=expenses&error=Gagal menghapus pengeluaran');
        exit;
    }
} else {
    header('Location: index.php');
    exit;
}
?>