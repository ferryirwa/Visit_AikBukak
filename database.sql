CREATE DATABASE IF NOT EXISTS visit_aikbukak CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE visit_aikbukak;

CREATE TABLE admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    nama_lengkap VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE packages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(150) NOT NULL,
    deskripsi TEXT,
    harga DECIMAL(12,2) NOT NULL,
    durasi VARCHAR(50),
    gambar VARCHAR(255),
    kategori ENUM('lokal','mancanegara') DEFAULT 'lokal',
    status ENUM('aktif','nonaktif') DEFAULT 'aktif',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE gallery (
    id INT AUTO_INCREMENT PRIMARY KEY,
    judul VARCHAR(150),
    gambar VARCHAR(255) NOT NULL,
    deskripsi TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE articles (
    id INT AUTO_INCREMENT PRIMARY KEY,
    judul VARCHAR(200) NOT NULL,
    slug VARCHAR(200) UNIQUE,
    konten LONGTEXT,
    gambar VARCHAR(255),
    penulis VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE experiences (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100),
    negara VARCHAR(100),
    cerita TEXT,
    foto VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE ratings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100),
    email VARCHAR(150),
    nilai TINYINT CHECK (nilai BETWEEN 1 AND 5),
    komentar TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE tripod (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(150) NOT NULL,
    platform ENUM('tripod','google') DEFAULT 'google',
    url VARCHAR(500) NOT NULL,
    deskripsi TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE contacts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100),
    email VARCHAR(150),
    subjek VARCHAR(200),
    pesan TEXT,
    dibaca TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE bookings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    package_id INT,
    nama VARCHAR(100) NOT NULL,
    email VARCHAR(150),
    telepon VARCHAR(30),
    negara VARCHAR(100),
    tanggal_trip DATE,
    jumlah_orang INT DEFAULT 1,
    pesan TEXT,
    status ENUM('baru','diproses','selesai','batal') DEFAULT 'baru',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (package_id) REFERENCES packages(id) ON DELETE SET NULL
);
INSERT INTO admins (username, password, nama_lengkap) VALUES
('admin', '$2y$10$arHdzSUpbE6lu/8DhHeTk.62Jjr5jKRw99RG1I8D.UfPEoLMBzGhO
', 'Administrator');