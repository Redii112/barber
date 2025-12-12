<?php
// File untuk setup database otomatis
error_reporting(E_ALL);
ini_set('display_errors', 1);

$host = 'localhost';
$user = 'root';
$pass = '';
$port = 3306;

echo "<div style='padding: 20px; font-family: Arial, sans-serif;'>";
echo "<h1>Setup Database Barbershop</h1>";

// Coba koneksi ke MySQL
try {
    $conn = new mysqli($host, $user, $pass, '', $port);
    
    if ($conn->connect_error) {
        throw new Exception($conn->connect_error);
    }
    
    echo "<p style='color: green;'>✓ Terhubung ke MySQL server</p>";
    
    // Buat database jika belum ada
    if ($conn->query("CREATE DATABASE IF NOT EXISTS barbershop_db")) {
        echo "<p style='color: green;'>✓ Database 'barbershop_db' berhasil dibuat/ditemukan</p>";
    }
    
    $conn->select_db("barbershop_db");
    
    // SQL untuk membuat tabel
    $tables_sql = [
        "CREATE TABLE IF NOT EXISTS users (
            id INT AUTO_INCREMENT PRIMARY KEY,
            username VARCHAR(50) NOT NULL UNIQUE,
            password VARCHAR(255) NOT NULL,
            full_name VARCHAR(100) NOT NULL,
            email VARCHAR(100),
            role ENUM('admin', 'kasir') DEFAULT 'kasir',
            shift VARCHAR(50),
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )",
        
        "CREATE TABLE IF NOT EXISTS barbers (
            id INT AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(100) NOT NULL,
            status ENUM('available', 'busy') DEFAULT 'available',
            total_customers_today INT DEFAULT 0,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )",
        
        "CREATE TABLE IF NOT EXISTS services (
            id INT AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(100) NOT NULL,
            price DECIMAL(10,2) NOT NULL,
            popular BOOLEAN DEFAULT FALSE,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )",
        
        "CREATE TABLE IF NOT EXISTS transactions (
            id INT AUTO_INCREMENT PRIMARY KEY,
            customer_name VARCHAR(100) NOT NULL,
            barber_id INT,
            total_amount DECIMAL(10,2) NOT NULL,
            payment_method ENUM('cash', 'qris', 'transfer') DEFAULT 'cash',
            cash_received DECIMAL(10,2) DEFAULT 0,
            change_amount DECIMAL(10,2) DEFAULT 0,
            transaction_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (barber_id) REFERENCES barbers(id)
        )",
        
        "CREATE TABLE IF NOT EXISTS transaction_details (
            id INT AUTO_INCREMENT PRIMARY KEY,
            transaction_id INT,
            service_id INT,
            quantity INT DEFAULT 1,
            subtotal DECIMAL(10,2) NOT NULL,
            FOREIGN KEY (transaction_id) REFERENCES transactions(id) ON DELETE CASCADE,
            FOREIGN KEY (service_id) REFERENCES services(id)
        )"
    ];
    
    // Eksekusi setiap query
    foreach ($tables_sql as $sql) {
        if ($conn->query($sql) === TRUE) {
            echo "<p style='color: green;'>✓ Tabel berhasil dibuat</p>";
        } else {
            echo "<p style='color: red;'>✗ Error membuat tabel: " . $conn->error . "</p>";
        }
    }
    
    // Insert data default
    $default_data = [
        "INSERT IGNORE INTO users (username, password, full_name, email, role, shift) VALUES 
        ('admin', '\$2y\$10\$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Administrator', 'admin@barbershop.com', 'admin', '08:00 - 18:00')",
        
        "INSERT IGNORE INTO barbers (name, status, total_customers_today) VALUES 
        ('Ahmad Rizki', 'available', 8),
        ('Budi Santoso', 'available', 12),
        ('Chandra Wijaya', 'busy', 15)",
        
        "INSERT IGNORE INTO services (name, price, popular) VALUES 
        ('Potong Rambut', 50000, 1),
        ('Potong + Cuci', 75000, 1),
        ('Cat Rambut', 150000, 0),
        ('Creambath', 100000, 0),
        ('Smoothing', 500000, 0)"
    ];
    
    foreach ($default_data as $sql) {
        if ($conn->query($sql) === TRUE) {
            echo "<p style='color: green;'>✓ Data default berhasil dimasukkan</p>";
        } else {
            echo "<p style='color: orange;'>⚠ Data default mungkin sudah ada: " . $conn->error . "</p>";
        }
    }
    
    echo "<div style='margin-top: 20px; padding: 15px; background: #d4edda; color: #155724; border-radius: 5px;'>
            <h3>Setup Berhasil!</h3>
            <p>Database dan tabel berhasil dibuat. Data default telah dimasukkan.</p>
            <p><a href='index.php' style='color: #155724; font-weight: bold;'>Lanjutkan ke Aplikasi</a></p>
          </div>";
    
} catch (Exception $e) {
    echo "<div style='color: red; padding: 15px; background: #f8d7da; border-radius: 5px;'>
            <h3>Error Setup Database</h3>
            <p><strong>Error:</strong> " . $e->getMessage() . "</p>
            <p>Pastikan:</p>
            <ul>
                <li>MySQL service berjalan di XAMPP</li>
                <li>Port MySQL adalah 3306 (default)</li>
                <li>Tidak ada aplikasi lain yang menggunakan port tersebut</li>
            </ul>
          </div>";
}

echo "</div>";
?>