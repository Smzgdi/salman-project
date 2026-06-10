-- Travel Planning and Booking Website
-- CE-231L Software Engineering Lab
-- Run this in phpMyAdmin (XAMPP) to create the database.

CREATE DATABASE IF NOT EXISTS travel_booking
  DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE travel_booking;

-- Users (customers and admins)
CREATE TABLE IF NOT EXISTS users (
  id        INT AUTO_INCREMENT PRIMARY KEY,
  name      VARCHAR(100) NOT NULL,
  email     VARCHAR(150) NOT NULL UNIQUE,
  password  VARCHAR(255) NOT NULL,           -- stored hashed
  role      ENUM('user','admin') NOT NULL DEFAULT 'user',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Travel packages
CREATE TABLE IF NOT EXISTS packages (
  id          INT AUTO_INCREMENT PRIMARY KEY,
  title       VARCHAR(150) NOT NULL,
  destination VARCHAR(100) NOT NULL,
  description TEXT,
  price       DECIMAL(10,2) NOT NULL DEFAULT 0,
  duration_days INT NOT NULL DEFAULT 1,
  image_url   VARCHAR(255),
  created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Bookings
CREATE TABLE IF NOT EXISTS bookings (
  id          INT AUTO_INCREMENT PRIMARY KEY,
  user_id     INT NOT NULL,
  package_id  INT NOT NULL,
  travel_date DATE NOT NULL,
  travelers   INT NOT NULL DEFAULT 1,
  total_price DECIMAL(10,2) NOT NULL DEFAULT 0,
  status      ENUM('pending','confirmed','cancelled') NOT NULL DEFAULT 'pending',
  created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  FOREIGN KEY (package_id) REFERENCES packages(id) ON DELETE CASCADE
);

-- NOTE: The default admin account is created by visiting setup.php once
-- in the browser (it hashes the password correctly via PHP).

-- Sample packages
INSERT INTO packages (title, destination, description, price, duration_days, image_url) VALUES
('Northern Pakistan Adventure', 'Hunza Valley', 'Explore the stunning valleys, lakes and peaks of Hunza over an unforgettable week.', 45000.00, 7, 'https://images.unsplash.com/photo-1506905925346-21bda4d32df4?w=600'),
('Beaches of Karachi', 'Karachi', 'Relax along the Arabian Sea coastline with beach resorts and city tours.', 18000.00, 3, 'https://images.unsplash.com/photo-1507525428034-b723cf961d3e?w=600'),
('Historic Lahore Tour', 'Lahore', 'Discover Mughal heritage, food streets and the Walled City of Lahore.', 22000.00, 4, 'https://images.unsplash.com/photo-1558431382-27e303142255?w=600'),
('Skardu Mountain Expedition', 'Skardu', 'Trek to alpine lakes and base camps in the heart of the Karakoram.', 60000.00, 9, 'https://images.unsplash.com/photo-1464822759023-fed622ff2c3b?w=600');
