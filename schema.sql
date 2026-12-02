CREATE DATABASE IF NOT EXISTS billetterie_nae
CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE billetterie_nae;

-- Cette version remplace l'ancienne table de test. Les anciennes lignes de test seront effacées.
DROP TABLE IF EXISTS tickets;

CREATE TABLE tickets (
    numero_ticket INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    telephone VARCHAR(30) NOT NULL,
    token CHAR(64) NOT NULL UNIQUE,
    statut ENUM('en_attente','valide','annule') NOT NULL DEFAULT 'en_attente',
    date_creation TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    date_validation DATETIME NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
