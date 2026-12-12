CREATE DATABASE IF NOT EXISTS jellito_db
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE jellito_db;

CREATE TABLE IF NOT EXISTS products (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(120) NOT NULL,
  description TEXT NOT NULL,
  image VARCHAR(255) DEFAULT 'assets/images/jellito-main.jpg',
  price_label VARCHAR(60) NOT NULL DEFAULT 'Hubungi kami',
  is_active TINYINT(1) NOT NULL DEFAULT 1,
  sort_order INT NOT NULL DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS inquiries (
  id INT AUTO_INCREMENT PRIMARY KEY,
  customer_name VARCHAR(120) NOT NULL,
  contact VARCHAR(150) NOT NULL,
  message TEXT NOT NULL,
  status ENUM('baru','diproses','selesai') NOT NULL DEFAULT 'baru',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO products (name, description, image, price_label, sort_order) VALUES
('Jellito Jelly', 'Sajian jelly lembut dengan tampilan ceria dan topping keju.', 'assets/images/jellito-main.jpg', 'Tanyakan harga', 1),
('Jellito Cup', 'Jelly dalam cup praktis untuk menemani momen manismu.', 'assets/images/jellito-cup.jpg', 'Tanyakan harga', 2),
('Jellito Special', 'Pilihan sajian jelly Jellito yang segar dan menggugah selera.', 'assets/images/jellito-main.jpg', 'Tanyakan harga', 3);
