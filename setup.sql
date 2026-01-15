-- Create Database
CREATE DATABASE IF NOT EXISTS pet_adoption;
USE pet_adoption;

-- Users Table (Admins, Staff, Adopters)
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'staff', 'adopter') NOT NULL DEFAULT 'adopter',
    full_name VARCHAR(100),
    email VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Pets Table
CREATE TABLE IF NOT EXISTS pets (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(50) NOT NULL,
    type VARCHAR(50) NOT NULL, -- Dog, Cat, etc.
    breed VARCHAR(50),
    age INT,
    gender ENUM('Male', 'Female') NOT NULL,
    description TEXT,
    image VARCHAR(255), -- Path to image
    status ENUM('Available', 'Pending', 'Adopted') DEFAULT 'Available',
    vaccination_status TEXT,
    added_by INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (added_by) REFERENCES users(id)
);

-- Adoption Applications Table
CREATE TABLE IF NOT EXISTS adoption_applications (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    pet_id INT NOT NULL,
    application_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    status ENUM('Pending', 'Approved', 'Rejected') DEFAULT 'Pending',
    reason TEXT, -- Optional reason for approval/rejection
    FOREIGN KEY (user_id) REFERENCES users(id),
    FOREIGN KEY (pet_id) REFERENCES pets(id)
);

-- Default Users (Password is '123456' hashed for demo purposes - in real app use password_hash())
-- Using MD5 for simplicity as requested "beginner like codes", but standard PHP password_hash is better.
-- Let's use simple text for now or basic hash if user wants beginner codes. 
-- I will use password_hash() as it is standard PHP but simple one-liner.
-- Admin: admin/123456
-- Staff: staff/123456

INSERT INTO users (username, password, role, full_name, email) VALUES 
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', 'System Admin', 'admin@petadoption.com'),
('staff', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'staff', 'Shelter Staff', 'staff@petadoption.com'),
('adopter', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'adopter', 'John Doe', 'john@example.com');
