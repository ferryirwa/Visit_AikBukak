CREATE TABLE IF NOT EXISTS editor_details (
    entity VARCHAR(20) NOT NULL,
    record_id INT NOT NULL,
    details LONGTEXT NOT NULL,
    PRIMARY KEY (entity, record_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
