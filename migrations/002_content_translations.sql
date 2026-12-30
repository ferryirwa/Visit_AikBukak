CREATE TABLE IF NOT EXISTS content_translations (
    entity VARCHAR(40) NOT NULL,
    record_id INT NOT NULL,
    field_name VARCHAR(40) NOT NULL,
    lang ENUM('en','id') NOT NULL,
    translated_text LONGTEXT NOT NULL,
    PRIMARY KEY (entity, record_id, field_name, lang)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
