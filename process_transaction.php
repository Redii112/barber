<?php
include 'config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Ambil data dari form dan konversi ke float
    $customer_name = sanitize($_POST['customer_name']);
    $barber_id = sanitize($_POST['barber_id']);
    $payment_method = sanitize($_POST['payment_method']);
    $total_amount = floatval($_POST['total_amount']);
    $cash_received = isset($_POST['cash_received']) ? floatval($_POST['cash_received']) : 0.0;
    
    // Hitung kembalian
    $change_amount = $cash_received - $total_amount;
    
    // Insert transaction
    $sql = "INSERT INTO transactions (customer_name, barber_id, total_amount, payment_method, cash_received, change_amount) 
            VALUES (?, ?, ?, ?, ?, ?)";
    
    $stmt = $conn->prepare($sql);
    if ($stmt) {
        $stmt->bind_param("sidsdd", $customer_name, $barber_id, $total_amount, $payment_method, $cash_received, $change_amount);
        
        if ($stmt->execute()) {
            $transaction_id = $conn->insert_id;
            
            // Insert transaction details
            if (isset($_POST['services']) && is_array($_POST['services'])) {
                foreach ($_POST['services'] as $service_id) {
                    $service_id = sanitize($service_id);
                    
                    // Get service price
                    $service_query = $conn->query("SELECT price FROM services WHERE id = '$service_id'");
                    if ($service_query->num_rows > 0) {
                        $service = $service_query->fetch_assoc();
                        $subtotal = $service['price'];
                        
                        $detail_sql = "INSERT INTO transaction_details (transaction_id, service_id, subtotal) 
                                       VALUES ('$transaction_id', '$service_id', '$subtotal')";
                        $conn->query($detail_sql);
                    }
                }
            }
            
            // Update barber's customer count
            $conn->query("UPDATE barbers SET total_customers_today = total_customers_today + 1 WHERE id = '$barber_id'");
            
            header('Location: index.php?page=dashboard&success=1');
            exit;
        } else {
            header('Location: index.php?page=dashboard&error=1');
            exit;
        }
    } else {
        header('Location: index.php?page=dashboard&error=1');
        exit;
    }
} else {
    header('Location: index.php');
    exit;
}
?>