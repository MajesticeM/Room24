-- SQL schema for RoomFinders
CREATE DATABASE IF NOT EXISTS roomfinders CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE roomfinders;

CREATE TABLE IF NOT EXISTS listings (
  id INT AUTO_INCREMENT PRIMARY KEY,
  landlord_name VARCHAR(255) NOT NULL,
  phone VARCHAR(64) NOT NULL,
  township VARCHAR(255) NOT NULL,
  section VARCHAR(255) DEFAULT NULL,
  room_type VARCHAR(50) NOT NULL,
  price DECIMAL(12,2) NOT NULL,
  description TEXT,
  status ENUM('pending','approved','rejected') DEFAULT 'pending',
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS listing_images (
  id INT AUTO_INCREMENT PRIMARY KEY,
  listing_id INT NOT NULL,
  image_path VARCHAR(512) NOT NULL,
  FOREIGN KEY (listing_id) REFERENCES listings(id) ON DELETE CASCADE
);

-- Example: create an index for faster township searches
CREATE INDEX idx_township ON listings(township);
