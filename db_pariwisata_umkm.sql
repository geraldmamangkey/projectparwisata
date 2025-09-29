
CREATE DATABASE IF NOT EXISTS db_pariwisata_umkm;
USE db_pariwisata_umkm;

CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(100) NOT NULL,
  email VARCHAR(100) UNIQUE NOT NULL,
  password VARCHAR(255) DEFAULT NULL,
  google_id VARCHAR(255) DEFAULT NULL,
  oauth_provider VARCHAR(50) DEFAULT NULL,
  no_hp VARCHAR(20),
  alamat TEXT,
  foto VARCHAR(255) DEFAULT '',
  role ENUM('admin','umkm','pengunjung') DEFAULT 'pengunjung',
  email_verified TINYINT(1) DEFAULT 0,
  verify_token VARCHAR(255) DEFAULT NULL,
  reset_token VARCHAR(255) DEFAULT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO users (nama, email, password, role, email_verified) VALUES
('Administrator', 'admin@site.local', '$2y$10$u1r6Qb8ZfKxYH8xg6Z2bpu8S5g2G7mQzKf6Jm7Q2Zb1kQ9Pd6/3wW', 'admin', 1);
