-- Database creation for Visitor Management System

CREATE DATABASE IF NOT EXISTS visitor_management;
USE visitor_management;

-- Table structure for table `visitors`
CREATE TABLE IF NOT EXISTS visitors (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    purpose VARCHAR(255) NOT NULL,
    person_to_visit VARCHAR(100) NOT NULL,
    check_in DATETIME DEFAULT CURRENT_TIMESTAMP,
    check_out DATETIME DEFAULT NULL,
    status VARCHAR(20) DEFAULT 'Checked In'
);

