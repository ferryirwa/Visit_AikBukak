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
