-- SQL Database Setup for Port Pass Management System
CREATE DATABASE IF NOT EXISTS port_pass_db;
USE port_pass_db;

-- 1. Users Table (holds Visitors, Guards/Checkers, and Admin)
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    phone VARCHAR(15) NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('visitor', 'admin', 'guard') NOT NULL DEFAULT 'visitor',
    gender VARCHAR(10) DEFAULT NULL,
    dob DATE DEFAULT NULL,
    address TEXT DEFAULT NULL,
    id_proof_type VARCHAR(50) DEFAULT NULL,
    id_proof_number VARCHAR(50) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 2. Passes Table (handles Pass requests & check-in/out logging)
CREATE TABLE IF NOT EXISTS passes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    visitor_id INT NOT NULL,
    pass_number VARCHAR(30) NOT NULL UNIQUE,
    purpose VARCHAR(255) NOT NULL,
    destination VARCHAR(100) NOT NULL,
    start_date DATE NOT NULL,
    end_date DATE NOT NULL,
    vehicle_number VARCHAR(20) DEFAULT NULL,
    status ENUM('Pending', 'Approved', 'Rejected', 'Used', 'Expired') DEFAULT 'Pending',
    remarks TEXT DEFAULT NULL,            -- Admin rejection reason or approval comment
    check_in DATETIME DEFAULT NULL,       -- Set by guard upon arrival
    check_out DATETIME DEFAULT NULL,      -- Set by guard upon departure
    applied_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (visitor_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Seed Default Test Accounts (Password is 'password123' for all)
INSERT INTO users (name, email, phone, password, role) 
VALUES 
('Port Administrator', 'admin@port.com', '9999999999', '$2y$10$4LRFYjRJed0SC4y7s6CRMOU84RhUtloPocG0SkQK8qtR5rNU7Ru6S', 'admin'),
('Security Guard Officer', 'guard@port.com', '8888888888', '$2y$10$4LRFYjRJed0SC4y7s6CRMOU84RhUtloPocG0SkQK8qtR5rNU7Ru6S', 'guard')
ON DUPLICATE KEY UPDATE id=id;

INSERT INTO users (name, email, phone, password, role, gender, dob, address, id_proof_type, id_proof_number)
VALUES
('Test Visitor', 'visitor@port.com', '7777777777', '$2y$10$4LRFYjRJed0SC4y7s6CRMOU84RhUtloPocG0SkQK8qtR5rNU7Ru6S', 'visitor', 'Male', '1995-01-01', '123 Port Road, Harbor City', 'Passport', 'PP-TEST-1234')
ON DUPLICATE KEY UPDATE id=id;
