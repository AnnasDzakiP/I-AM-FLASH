CREATE DATABASE IF NOT EXISTS iam_flash;
USE iam_flash;

-- 1. Users Table
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    phone_number VARCHAR(20),
    ktp_number VARCHAR(20),
    sim_number VARCHAR(20),
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'user') DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 2. Vehicles Table
CREATE TABLE IF NOT EXISTS vehicles (
    id INT AUTO_INCREMENT PRIMARY KEY,
    vehicle_name VARCHAR(100) NOT NULL,
    vehicle_type ENUM('car', 'motorcycle') NOT NULL,
    plate_number VARCHAR(20) NOT NULL UNIQUE,
    battery_remaining INT DEFAULT 100, -- Percentage
    total_kwh DECIMAL(10, 2) NOT NULL, -- Battery Capacity
    rental_price DECIMAL(10, 2) NOT NULL, -- Per Day
    status ENUM('available', 'rented', 'maintenance') DEFAULT 'available',
    image VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 3. Rentals Table
CREATE TABLE IF NOT EXISTS rentals (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    vehicle_id INT NOT NULL,
    rental_date DATE NOT NULL,
    duration_days INT NOT NULL,
    total_price DECIMAL(10, 2) NOT NULL,
    status ENUM('pending_payment', 'paid', 'confirmed', 'picked_up', 'active', 'completed', 'cancelled') DEFAULT 'pending_payment',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (vehicle_id) REFERENCES vehicles(id) ON DELETE CASCADE
);

-- 4. Payments Table
CREATE TABLE IF NOT EXISTS payments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    rental_id INT NOT NULL,
    payment_method VARCHAR(50), -- e.g., 'Transfer Bank', 'E-Wallet'
    amount DECIMAL(10, 2) NOT NULL,
    payment_status ENUM('pending', 'paid', 'failed') DEFAULT 'pending',
    payment_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (rental_id) REFERENCES rentals(id) ON DELETE CASCADE
);

-- 5. Financial Reports Table
CREATE TABLE IF NOT EXISTS financial_reports (
    id INT AUTO_INCREMENT PRIMARY KEY,
    month INT NOT NULL,
    year INT NOT NULL,
    total_revenue DECIMAL(15, 2) DEFAULT 0.00,
    operational_cost DECIMAL(15, 2) DEFAULT 0.00,
    net_profit DECIMAL(15, 2) DEFAULT 0.00,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY unique_month_year (month, year)
);

-- SAMPLE DATA

-- Admin Account (password: admin123)
-- Hash: $2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi
INSERT INTO users (name, email, password, role, phone_number, ktp_number) VALUES 
('Admin Flash', 'admin@iamflash.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', '081234567890', '1234567890123456');

-- Regular User (password: user123)
INSERT INTO users (name, email, password, role, phone_number, ktp_number, sim_number) VALUES 
('John Doe', 'user@iamflash.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'user', '08987654321', '6543210987654321', '987654321');

-- Vehicles (Indonesian Market EVs)
INSERT INTO vehicles (vehicle_name, vehicle_type, plate_number, battery_remaining, total_kwh, rental_price, status, image) VALUES 
('Hyundai Ioniq 5', 'car', 'B 1234 EV', 100, 72.6, 1500000.00, 'available', 'ioniq5.jpg'),
('Wuling Air EV', 'car', 'B 5678 EV', 95, 26.7, 750000.00, 'available', 'wuling_air.jpg'),
('MG 4 EV', 'car', 'B 9012 EV', 100, 51.0, 1200000.00, 'available', 'mg4ev.jpg'),
('Alva One', 'motorcycle', 'B 3456 EV', 100, 2.7, 150000.00, 'available', 'alva_one.jpg'),
('Gesits G1', 'motorcycle', 'B 7890 EV', 80, 1.4, 100000.00, 'maintenance', 'gesits.jpg');

-- Sample Financial Report
INSERT INTO financial_reports (month, year, total_revenue, operational_cost, net_profit) VALUES
(12, 2025, 50000000.00, 15000000.00, 35000000.00);
