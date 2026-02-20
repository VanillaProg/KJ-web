-- Protocol Agency Management System SQL Schema

CREATE DATABASE IF NOT EXISTS protocol_agency
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE protocol_agency;

-- Users
CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(150) NOT NULL,
  email VARCHAR(150) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  role ENUM('admin','employee') NOT NULL DEFAULT 'employee',
  created_at DATETIME NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Clients
CREATE TABLE IF NOT EXISTS clients (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(150) NOT NULL,
  phone VARCHAR(50) NOT NULL,
  email VARCHAR(150) NOT NULL,
  event_type VARCHAR(100),
  event_date DATE DEFAULT NULL,
  event_location VARCHAR(255),
  created_at DATETIME NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Employees
CREATE TABLE IF NOT EXISTS employees (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(150) NOT NULL,
  phone VARCHAR(50) NOT NULL,
  email VARCHAR(150) NOT NULL,
  position VARCHAR(100),
  availability VARCHAR(150),
  created_at DATETIME NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Events
CREATE TABLE IF NOT EXISTS events (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(200) NOT NULL,
  type VARCHAR(100),
  date DATE NOT NULL,
  time TIME NOT NULL,
  location VARCHAR(255),
  client_id INT DEFAULT NULL,
  status VARCHAR(50) NOT NULL DEFAULT 'Planned',
  created_at DATETIME NOT NULL,
  CONSTRAINT fk_events_client
    FOREIGN KEY (client_id) REFERENCES clients(id)
    ON DELETE SET NULL
    ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Schedules
CREATE TABLE IF NOT EXISTS schedules (
  id INT AUTO_INCREMENT PRIMARY KEY,
  event_id INT NOT NULL,
  employee_id INT NOT NULL,
  start_time DATETIME NOT NULL,
  end_time DATETIME NOT NULL,
  created_at DATETIME NOT NULL,
  CONSTRAINT fk_schedules_event
    FOREIGN KEY (event_id) REFERENCES events(id)
    ON DELETE CASCADE
    ON UPDATE CASCADE,
  CONSTRAINT fk_schedules_employee
    FOREIGN KEY (employee_id) REFERENCES employees(id)
    ON DELETE CASCADE
    ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Optional demo admin (the login page also bootstraps one if missing)
INSERT INTO users (name, email, password, role, created_at)
VALUES (
  'Super Admin',
  'admin@protocol.com',
  -- password placeholder; actual admin is created by login.php if none exists
  '$2y$10$placeholderplaceholderplaceholderplaceholderplacehol',
  'admin',
  NOW()
)
ON DUPLICATE KEY UPDATE email = email;

