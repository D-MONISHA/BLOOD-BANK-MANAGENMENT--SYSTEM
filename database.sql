-- Admin Table
CREATE TABLE admin (
    id INT AUTO_INCREMENT PRIMARY KEY,
    admin_name VARCHAR(100) NOT NULL,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL
);

-- Insert Default Admin (Password: admin123)
INSERT INTO admin (admin_name, username, password) VALUES 
('Super Admin', 'admin', '$2y$10$EixZaYVK1fsbw1ZfbX3OXePaWxn96p36xP6l7uD8sBnbQgTElL8QK');

-- Donor Table
CREATE TABLE donors (
    donor_id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    blood_group VARCHAR(10) NOT NULL,
    age INT NOT NULL,
    contact VARCHAR(15) NOT NULL,
    email VARCHAR(100),
    address TEXT NOT NULL,
    donation_date DATE NOT NULL
);

-- Blood Inventory Table
CREATE TABLE blood_inventory (
    blood_id INT AUTO_INCREMENT PRIMARY KEY,
    blood_group VARCHAR(10) NOT NULL,
    quantity INT NOT NULL CHECK (quantity >= 0)
);

-- Blood Requests Table
CREATE TABLE blood_requests (
    request_id INT AUTO_INCREMENT PRIMARY KEY,
    patient_name VARCHAR(100) NOT NULL,
    blood_group VARCHAR(10) NOT NULL,
    hospital VARCHAR(100) NOT NULL,
    contact VARCHAR(15) NOT NULL,
    request_date DATE NOT NULL,
    status ENUM('Pending', 'Approved', 'Rejected') DEFAULT 'Pending'
);
