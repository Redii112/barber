-- Buat database
CREATE DATABASE IF NOT EXISTS barbershop_db;
USE barbershop_db;

-- Tabel users untuk login kasir
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(100),
    role ENUM('admin', 'kasir') DEFAULT 'kasir',
    shift VARCHAR(50),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabel barbers
CREATE TABLE IF NOT EXISTS barbers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    status ENUM('available', 'busy') DEFAULT 'available',
    total_customers_today INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabel services
CREATE TABLE IF NOT EXISTS services (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    popular BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabel transactions
CREATE TABLE IF NOT EXISTS transactions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    customer_name VARCHAR(100) NOT NULL,
    barber_id INT,
    total_amount DECIMAL(10,2) NOT NULL,
    payment_method ENUM('cash', 'qris', 'transfer') DEFAULT 'cash',
    cash_received DECIMAL(10,2) DEFAULT 0,
    change_amount DECIMAL(10,2) DEFAULT 0,
    transaction_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (barber_id) REFERENCES barbers(id)
);

-- Tabel transaction_details
CREATE TABLE IF NOT EXISTS transaction_details (
    id INT AUTO_INCREMENT PRIMARY KEY,
    transaction_id INT,
    service_id INT,
    quantity INT DEFAULT 1,
    subtotal DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (transaction_id) REFERENCES transactions(id) ON DELETE CASCADE,
    FOREIGN KEY (service_id) REFERENCES services(id)
);

-- Tabel journal_entries (untuk laporan jurnal)
CREATE TABLE IF NOT EXISTS journal_entries (
    id INT AUTO_INCREMENT PRIMARY KEY,
    date DATE NOT NULL,
    transaction_number VARCHAR(50) NOT NULL UNIQUE,
    type VARCHAR(50) DEFAULT 'Jurnal Umum',
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabel journal_entry_items
CREATE TABLE IF NOT EXISTS journal_entry_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    journal_entry_id INT,
    account_code VARCHAR(20) NOT NULL,
    account_name VARCHAR(100) NOT NULL,
    debit DECIMAL(15,2) DEFAULT 0,
    credit DECIMAL(15,2) DEFAULT 0,
    FOREIGN KEY (journal_entry_id) REFERENCES journal_entries(id) ON DELETE CASCADE
);

-- Insert data dummy
INSERT INTO users (username, password, full_name, email, role, shift) VALUES 
('admin', 'aci112', 'Administrator', 'admin@barbershop.com', 'admin', '08:00 - 18:00');

INSERT INTO barbers (name, status, total_customers_today) VALUES 
('Ahmad Rizki', 'available', 8),
('Budi Santoso', 'available', 12),
('Chandra Wijaya', 'busy', 15);

INSERT INTO services (name, price, popular) VALUES 
('Potong Rambut', 50000, 1),
('Potong + Cuci', 75000, 1),
('Cat Rambut', 150000, 0),
('Creambath', 100000, 0),
('Smoothing', 500000, 0);

-- Insert sample journal entries
INSERT INTO journal_entries (date, transaction_number, description) VALUES
('2021-01-01', 'JV.2021.01.00001', 'MODAL AWAL SALON ELLY'),
('2021-01-02', 'JV.2021.01.00002', 'PEMBELIAN PERALATAN CASH');

INSERT INTO journal_entry_items (journal_entry_id, account_code, account_name, debit, credit) VALUES
(1, '110102', 'Kas', 15800000, 0),
(1, '300003', 'Modal Usaha', 0, 15800000),
(2, '120004', 'Peralatan', 1300000, 0),
(2, '110102', 'Kas', 0, 1300000);