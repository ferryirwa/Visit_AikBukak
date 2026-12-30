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
    tracking_code VARCHAR(64) NOT NULL,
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
    UNIQUE KEY uq_bookings_tracking_code (tracking_code),
    FOREIGN KEY (package_id) REFERENCES packages(id) ON DELETE SET NULL
);

CREATE TABLE IF NOT EXISTS hero_settings (
    id INT PRIMARY KEY,
    kicker VARCHAR(255) NOT NULL DEFAULT '',
    title VARCHAR(255) NOT NULL DEFAULT '',
    subtitle TEXT,
    btn_text VARCHAR(255) NOT NULL DEFAULT '',
    btn_link VARCHAR(500) NOT NULL DEFAULT '',
    bg_image VARCHAR(255) NOT NULL DEFAULT ''
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT IGNORE INTO hero_settings (id, kicker, title, subtitle, btn_text, btn_link, bg_image)
VALUES (1, 'COMFORT • CONNECTION • CALM', 'Travel beyond limits and discover yourself',
    'Explore journeys with Visit Aikbukak.', 'Explore Destinations', 'packages.php', '');

CREATE TABLE IF NOT EXISTS homepage_slides (
    id INT AUTO_INCREMENT PRIMARY KEY,
    judul VARCHAR(150) NOT NULL,
    subjudul VARCHAR(255) NOT NULL DEFAULT '',
    gambar VARCHAR(255) NOT NULL DEFAULT '',
    urutan INT NOT NULL DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS guides (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    peran VARCHAR(150) NOT NULL DEFAULT '',
    bahasa VARCHAR(255) NOT NULL DEFAULT '',
    bio TEXT,
    foto VARCHAR(255) NOT NULL DEFAULT '',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS chats (
    id INT AUTO_INCREMENT PRIMARY KEY,
    session_key VARCHAR(64) NOT NULL,
    nama VARCHAR(100) NOT NULL DEFAULT '',
    pengirim ENUM('user','admin') NOT NULL,
    pesan TEXT NOT NULL,
    dibaca TINYINT(1) NOT NULL DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_chats_session (session_key, id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS content_translations (
    entity VARCHAR(40) NOT NULL,
    record_id INT NOT NULL,
    field_name VARCHAR(40) NOT NULL,
    lang ENUM('en','id') NOT NULL,
    translated_text LONGTEXT NOT NULL,
    PRIMARY KEY (entity, record_id, field_name, lang)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS editor_details (
    entity VARCHAR(20) NOT NULL,
    record_id INT NOT NULL,
    details LONGTEXT NOT NULL,
    PRIMARY KEY (entity, record_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
