CREATE DATABASE IF NOT EXISTS libmusetrack_q CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE libmusetrack_q;

CREATE TABLE roles (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(80) NOT NULL,
    slug VARCHAR(80) NOT NULL UNIQUE
);

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    role_id INT NOT NULL,
    name VARCHAR(160) NOT NULL,
    email VARCHAR(180) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (role_id) REFERENCES roles(id)
);

CREATE TABLE members (
    id INT AUTO_INCREMENT PRIMARY KEY,
    member_code VARCHAR(40) NOT NULL UNIQUE,
    full_name VARCHAR(160) NOT NULL,
    email VARCHAR(180) NULL,
    phone VARCHAR(40) NULL,
    address TEXT NULL,
    membership_type VARCHAR(60) NOT NULL DEFAULT 'Borrower',
    status VARCHAR(40) NOT NULL DEFAULT 'Active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE visitors (
    id INT AUTO_INCREMENT PRIMARY KEY,
    visitor_code VARCHAR(40) NOT NULL UNIQUE,
    full_name VARCHAR(160) NOT NULL,
    email VARCHAR(180) NULL,
    phone VARCHAR(40) NULL,
    purpose VARCHAR(180) NOT NULL,
    visitor_type VARCHAR(60) NOT NULL DEFAULT 'Walk-in',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE books (
    id INT AUTO_INCREMENT PRIMARY KEY,
    accession_no VARCHAR(80) NOT NULL UNIQUE,
    title VARCHAR(220) NOT NULL,
    author VARCHAR(180) NULL,
    category VARCHAR(120) NULL,
    shelf_location VARCHAR(80) NULL,
    total_copies INT NOT NULL DEFAULT 1,
    available_copies INT NOT NULL DEFAULT 1,
    status VARCHAR(40) NOT NULL DEFAULT 'Available',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE artifacts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    artifact_code VARCHAR(80) NOT NULL UNIQUE,
    name VARCHAR(180) NOT NULL,
    collection VARCHAR(120) NULL,
    period_label VARCHAR(120) NULL,
    condition_status VARCHAR(80) NOT NULL DEFAULT 'Good',
    location VARCHAR(120) NULL,
    description TEXT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE appointments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    appointment_code VARCHAR(40) NOT NULL UNIQUE,
    full_name VARCHAR(160) NOT NULL,
    email VARCHAR(180) NULL,
    service_type VARCHAR(80) NOT NULL,
    visit_date DATE NOT NULL,
    visit_time TIME NULL,
    purpose TEXT NULL,
    status VARCHAR(40) NOT NULL DEFAULT 'Pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE borrowing_transactions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    transaction_code VARCHAR(40) NOT NULL UNIQUE,
    member_code VARCHAR(40) NOT NULL,
    accession_no VARCHAR(80) NOT NULL,
    borrowed_at DATE NOT NULL,
    due_at DATE NOT NULL,
    returned_at DATE NULL,
    status VARCHAR(40) NOT NULL DEFAULT 'Borrowed',
    notes TEXT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE fines (
    id INT AUTO_INCREMENT PRIMARY KEY,
    transaction_code VARCHAR(40) NOT NULL,
    member_code VARCHAR(40) NOT NULL,
    amount DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    reason VARCHAR(180) NOT NULL,
    payment_status VARCHAR(40) NOT NULL DEFAULT 'Unpaid',
    paid_at DATE NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE logbook_entries (
    id INT AUTO_INCREMENT PRIMARY KEY,
    verification_code VARCHAR(40) NOT NULL,
    visitor_name VARCHAR(160) NOT NULL,
    service_type VARCHAR(80) NOT NULL,
    purpose VARCHAR(180) NULL,
    verification_method VARCHAR(60) NOT NULL DEFAULT 'Manual Code',
    time_in DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    time_out DATETIME NULL
);

CREATE TABLE feedback (
    id INT AUTO_INCREMENT PRIMARY KEY,
    respondent_name VARCHAR(160) NOT NULL,
    service_type VARCHAR(80) NOT NULL,
    functionality_rating TINYINT NOT NULL,
    acceptability_rating TINYINT NOT NULL,
    reliability_rating TINYINT NOT NULL,
    comments TEXT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE notifications (
    id INT AUTO_INCREMENT PRIMARY KEY,
    recipient VARCHAR(180) NOT NULL,
    subject VARCHAR(180) NOT NULL,
    message TEXT NOT NULL,
    channel VARCHAR(40) NOT NULL DEFAULT 'email-placeholder',
    status VARCHAR(40) NOT NULL DEFAULT 'Queued',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO roles (name, slug) VALUES
('Administrator', 'admin'),
('Library Staff', 'library_staff'),
('Museum Staff', 'museum_staff'),
('Borrower / Member', 'member'),
('Visitor', 'visitor'),
('Kiosk User', 'kiosk')
ON DUPLICATE KEY UPDATE name = VALUES(name);

INSERT INTO users (role_id, name, email, password_hash)
SELECT id, 'System Administrator', 'admin@libmusetrack.local', '$2y$10$/hLHONcqI8M8lCOWCcmCEejJi81M1lWR/lyUAf8.sAn6O3u5i54Oa' FROM roles WHERE slug = 'admin'
ON DUPLICATE KEY UPDATE name = VALUES(name);

INSERT INTO users (role_id, name, email, password_hash)
SELECT id, 'Library Staff', 'library@libmusetrack.local', '$2y$10$/hLHONcqI8M8lCOWCcmCEejJi81M1lWR/lyUAf8.sAn6O3u5i54Oa' FROM roles WHERE slug = 'library_staff'
ON DUPLICATE KEY UPDATE name = VALUES(name);

INSERT INTO users (role_id, name, email, password_hash)
SELECT id, 'Museum Staff', 'museum@libmusetrack.local', '$2y$10$/hLHONcqI8M8lCOWCcmCEejJi81M1lWR/lyUAf8.sAn6O3u5i54Oa' FROM roles WHERE slug = 'museum_staff'
ON DUPLICATE KEY UPDATE name = VALUES(name);

INSERT INTO users (role_id, name, email, password_hash)
SELECT id, 'Kiosk Terminal', 'kiosk@libmusetrack.local', '$2y$10$/hLHONcqI8M8lCOWCcmCEejJi81M1lWR/lyUAf8.sAn6O3u5i54Oa' FROM roles WHERE slug = 'kiosk'
ON DUPLICATE KEY UPDATE name = VALUES(name);
