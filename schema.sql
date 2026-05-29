CREATE DATABASE IF NOT EXISTS rico_api_db;

USE rico_api_db;

CREATE TABLE IF NOT EXISTS students (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    phone VARCHAR(20) NOT NULL,
    course VARCHAR(100) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

INSERT INTO students (name, email, phone, course) VALUES
('Juan Dela Cruz', 'juan@example.com', '09171234567', 'Computer Science'),
('Maria Santos', 'maria@example.com', '09179876543', 'Information Technology'),
('Pedro Reyes', 'pedro@example.com', '09175678901', 'Computer Engineering');
