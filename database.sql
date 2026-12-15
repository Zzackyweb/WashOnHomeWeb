CREATE DATABASE IF NOT EXISTS washonhome CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE washonhome;

CREATE TABLE IF NOT EXISTS admins (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(120) NOT NULL,
  email VARCHAR(190) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS partners (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(160) NOT NULL,
  owner_name VARCHAR(120) NULL,
  whatsapp VARCHAR(30) NULL,
  email VARCHAR(190) NULL,
  address VARCHAR(255) NULL,
  area VARCHAR(120) NOT NULL,
  services VARCHAR(500) NOT NULL,
  description TEXT NULL,
  photo_path VARCHAR(255) NULL,
  is_demo TINYINT(1) NOT NULL DEFAULT 0,
  status ENUM('pending','approved','rejected') NOT NULL DEFAULT 'pending',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS packages (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  partner_id INT UNSIGNED NOT NULL,
  name VARCHAR(120) NOT NULL,
  service_type VARCHAR(80) NOT NULL,
  description VARCHAR(500) NULL,
  price INT UNSIGNED NOT NULL,
  FOREIGN KEY (partner_id) REFERENCES partners(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS bookings (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  booking_code VARCHAR(24) NOT NULL UNIQUE,
  customer_name VARCHAR(120) NOT NULL,
  customer_whatsapp VARCHAR(30) NOT NULL,
  partner_id INT UNSIGNED NOT NULL,
  package_id INT UNSIGNED NOT NULL,
  vehicle_type VARCHAR(80) NOT NULL,
  vehicle_model VARCHAR(120) NOT NULL,
  address TEXT NOT NULL,
  booking_date DATE NOT NULL,
  booking_time TIME NOT NULL,
  notes TEXT NULL,
  status ENUM('pending','confirmed','completed','cancelled') NOT NULL DEFAULT 'pending',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (partner_id) REFERENCES partners(id),
  FOREIGN KEY (package_id) REFERENCES packages(id)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS analytics_events (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  event_name VARCHAR(60) NOT NULL,
  partner_id INT UNSIGNED NULL,
  session_key VARCHAR(128) NULL,
  metadata JSON NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  INDEX(event_name), INDEX(created_at),
  FOREIGN KEY (partner_id) REFERENCES partners(id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS learning_notes (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  category ENUM('customer_feedback','complaint','partner_issue','test_result','idea') NOT NULL,
  note TEXT NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

INSERT INTO partners (id,name,area,services,description,whatsapp,is_demo,status) VALUES
(1,'Kilap Auto Care','Ilir Barat I','Reguler, Premium, Interior','Layanan cuci mobil panggilan dengan peralatan ringkas untuk rumah dan kantor. Data mitra simulasi untuk demo MVP.','6281234567891',1,'approved'),
(2,'Bersih Bergerak Palembang','Sukarami, Alang-Alang Lebar','Reguler, Premium, Detailing','Paket perawatan praktis, tersedia untuk area Sukarami dan sekitarnya. Data mitra simulasi untuk demo MVP.','6281234567892',1,'approved'),
(3,'HomeShine Car Wash','Seberang Ulu I','Reguler, Interior, Lengkap','Cuci langsung di lokasi pilihan Anda. Data mitra simulasi untuk demo MVP.','6281234567893',1,'approved')
ON DUPLICATE KEY UPDATE name=VALUES(name);

INSERT INTO packages (partner_id,name,service_type,description,price) VALUES
(1,'Cuci Reguler','Reguler','Cuci eksterior dan pengeringan.',45000),(1,'Cuci Premium','Premium','Cuci eksterior, vakum kabin, dan semir ban.',85000),(1,'Cuci Interior','Interior','Vakum dan pembersihan detail kabin.',70000),
(2,'Cuci Reguler','Reguler','Cuci eksterior dan pengeringan.',40000),(2,'Cuci Premium','Premium','Cuci eksterior, vakum kabin, dan semir ban.',80000),(2,'Detailing','Detailing','Pembersihan dan perawatan detail kendaraan.',250000),
(3,'Cuci Reguler','Reguler','Cuci eksterior dan pengeringan.',42000),(3,'Interior Bersih','Interior','Vakum dan pembersihan permukaan interior.',65000),(3,'Paket Lengkap','Lengkap','Cuci eksterior dan pembersihan kabin.',95000);
