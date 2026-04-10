-- Pharmacy Management System Database Schema

CREATE DATABASE IF NOT EXISTS pharmacare DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE pharmacare;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    fullname VARCHAR(150) NOT NULL,
    role VARCHAR(50) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS suppliers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(150) NOT NULL,
    phone VARCHAR(50),
    company VARCHAR(150),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS medicines (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(200) NOT NULL,
    batch_number VARCHAR(100) NOT NULL,
    supplier_id INT,
    purchase_price DECIMAL(10,2) NOT NULL,
    sale_price DECIMAL(10,2) NOT NULL,
    quantity INT NOT NULL DEFAULT 0,
    expiry_date DATE NOT NULL,
    low_stock_threshold INT NOT NULL DEFAULT 5,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (supplier_id) REFERENCES suppliers(id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS purchases (
    id INT AUTO_INCREMENT PRIMARY KEY,
    medicine_id INT NOT NULL,
    supplier_id INT NOT NULL,
    quantity INT NOT NULL,
    purchase_price DECIMAL(10,2) NOT NULL,
    batch_number VARCHAR(100),
    expiry_date DATE,
    purchased_by INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (medicine_id) REFERENCES medicines(id) ON DELETE CASCADE,
    FOREIGN KEY (supplier_id) REFERENCES suppliers(id) ON DELETE CASCADE,
    FOREIGN KEY (purchased_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS sales (
    id INT AUTO_INCREMENT PRIMARY KEY,
    medicine_id INT NOT NULL,
    quantity INT NOT NULL,
    unit_price DECIMAL(10,2) NOT NULL,
    total_price DECIMAL(12,2) NOT NULL,
    payment_type VARCHAR(100) NOT NULL,
    customer_name VARCHAR(150),
    sold_by INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (medicine_id) REFERENCES medicines(id) ON DELETE CASCADE,
    FOREIGN KEY (sold_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS employees (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(150) NOT NULL,
    role VARCHAR(100) NOT NULL,
    phone VARCHAR(50),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

INSERT INTO users (username, password, fullname, role) VALUES
('admin', '$2y$10$uaYDhgApRgmwJCb7TvoGnuVAIihqOMQlWugn79tCC7QINh7YiE9mK', 'Administrator', 'admin'),
('cashier', '$2y$10$uaYDhgApRgmwJCb7TvoGnuVAIihqOMQlWugn79tCC7QINh7YiE9mK', 'Cashier User', 'cashier');

INSERT INTO suppliers (name, phone, company) VALUES
('Reliable Pharma', '0300-1234567', 'Reliable Distributors'),
('Care Supplies', '0311-7654321', 'Care Wholesale'),
('HealthCorp', '0321-9876543', 'HealthCorp Ltd');

INSERT INTO medicines (name, batch_number, supplier_id, purchase_price, sale_price, quantity, expiry_date, low_stock_threshold) VALUES
('Paracetamol 500mg', 'BATCH001', 1, 5.00, 10.00, 100, '2025-12-31', 10),
('Ibuprofen 200mg', 'BATCH002', 2, 8.00, 15.00, 50, '2025-10-15', 5),
('Amoxicillin 250mg', 'BATCH003', 1, 12.00, 20.00, 75, '2025-08-20', 8),
('Vitamin C 1000mg', 'BATCH004', 3, 3.00, 7.00, 200, '2026-01-01', 20);

INSERT INTO employees (name, role, phone) VALUES
('John Doe', 'Pharmacist', '0300-1111111'),
('Jane Smith', 'Assistant', '0311-2222222');

INSERT INTO purchases (medicine_id, supplier_id, quantity, purchase_price, batch_number, expiry_date, purchased_by) VALUES
(1, 1, 100, 5.00, 'BATCH001', '2025-12-31', 1),
(2, 2, 50, 8.00, 'BATCH002', '2025-10-15', 1);

INSERT INTO sales (medicine_id, quantity, unit_price, total_price, payment_type, customer_name, sold_by) VALUES
(1, 5, 10.00, 50.00, 'Cash', 'Customer A', 1),
(2, 2, 15.00, 30.00, 'Card', 'Customer B', 2);
