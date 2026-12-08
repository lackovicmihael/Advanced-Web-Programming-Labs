CREATE DATABASE IF NOT EXISTS radovi
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE radovi;

CREATE TABLE IF NOT EXISTS diplomski_radovi (
    id INT AUTO_INCREMENT PRIMARY KEY,
    naziv_rada VARCHAR(500) NOT NULL,
    tekst_rada TEXT,
    link_rada VARCHAR(500) NOT NULL,
    oib_tvrtke VARCHAR(11) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY unique_link (link_rada),
    KEY idx_oib (oib_tvrtke)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Ako je tablica ranije sadržavala duplikate, zadrži zapis s najmanjim ID-em.
DELETE d1 FROM diplomski_radovi d1
INNER JOIN diplomski_radovi d2
    ON d1.link_rada = d2.link_rada AND d1.id > d2.id;
