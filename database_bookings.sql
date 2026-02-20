-- Add Bookings table for website booking requests
-- Run this SQL to add the bookings table to your existing database

USE protocol_agency;

CREATE TABLE IF NOT EXISTS bookings (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(150) NOT NULL,
  email VARCHAR(150) NOT NULL,
  phone VARCHAR(50) NOT NULL,
  event_type VARCHAR(100) NOT NULL,
  event_date DATE NOT NULL,
  event_location VARCHAR(255) NOT NULL,
  message TEXT,
  status ENUM('Pending', 'Approved', 'Rejected', 'Converted') NOT NULL DEFAULT 'Pending',
  notes TEXT,
  created_at DATETIME NOT NULL,
  updated_at DATETIME DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
