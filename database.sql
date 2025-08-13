
-- Create database
CREATE DATABASE IF NOT EXISTS dts_mock CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE dts_mock;

-- Users
DROP TABLE IF EXISTS users;
CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) UNIQUE NOT NULL,
  password VARCHAR(255) NOT NULL,
  full_name VARCHAR(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO users (username, password, full_name) VALUES
('admin', 'admin123', 'System Administrator');

-- Sections
DROP TABLE IF EXISTS sections;
CREATE TABLE sections (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO sections (name) VALUES
('ICT'),
('Human Resources'),
('Finance'),
('Records'),
('Planning');

-- Documents
DROP TABLE IF EXISTS documents;
CREATE TABLE documents (
  id INT AUTO_INCREMENT PRIMARY KEY,
  reference_no VARCHAR(50) NOT NULL,
  title VARCHAR(255) NOT NULL,
  section_id INT DEFAULT NULL,
  status VARCHAR(20) NOT NULL DEFAULT 'Received',
  date_created DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  remarks TEXT,
  CONSTRAINT fk_section FOREIGN KEY (section_id) REFERENCES sections(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO documents (reference_no, title, section_id, status, remarks) VALUES
('MEMO-001', 'Memorandum: Procurement Schedule', 3, 'Received', 'Initial submission'),
('LTR-2025-15', 'Letter: IT Equipment Request', 1, 'Processing', 'Under review by ICT'),
('IR-2025-08', 'Inspection Report: Building A', 4, 'Completed', 'Filed and archived'),
('DV-2025-21', 'Disbursement Voucher: Training', 3, 'Processing', 'Awaiting signatures'),
('PR-2025-04', 'Project Proposal: Network Upgrade', 5, 'Received', 'For evaluation');
