-- Run this file as a database administrator using phpMyAdmin or MariaDB.
CREATE DATABASE IF NOT EXISTS student_management
    CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE student_management;

CREATE TABLE IF NOT EXISTS students (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    major VARCHAR(100) NOT NULL
);

INSERT IGNORE INTO students (name, email, major) VALUES
('Ahmad Hassan', 'ahmad@example.com', 'Computer Engineering'),
('Sara Ali', 'sara@example.com', 'Information Technology'),
('Omar Khaled', 'omar@example.com', 'Software Engineering'),
('Lina Ahmed', 'lina@example.com', 'Computer Science'),
('Mohammed Salem', 'mohammed@example.com', 'Computer Engineering'),
('Huda Ibrahim', 'huda@example.com', 'Information Technology'),
('Nour Sami', 'nour@example.com', 'Intelligent Systems'),
('Khaled Mahmoud', 'khaled@example.com', 'Software Engineering'),
('Mariam Adel', 'mariam@example.com', 'Computer Science'),
('Yousef Fadi', 'yousef@example.com', 'Intelligent Systems'),
('Rana Nabil', 'rana@example.com', 'Computer Engineering'),
('Ali Tamer', 'ali@example.com', 'Information Technology');

-- Dedicated local account for this classroom project.
CREATE USER IF NOT EXISTS 'student_app'@'localhost' IDENTIFIED BY 'student123';
GRANT SELECT, INSERT, UPDATE, DELETE ON student_management.* TO 'student_app'@'localhost';
