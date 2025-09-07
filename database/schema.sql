-- Base de données Banque Sécurisée
CREATE DATABASE IF NOT EXISTS banque_secure CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE banque_secure;

-- Table users
CREATE TABLE users (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    login VARCHAR(50) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    role ENUM('client', 'employe', 'admin') NOT NULL DEFAULT 'client',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    last_login TIMESTAMP NULL,
    is_active BOOLEAN DEFAULT TRUE,
    
    INDEX idx_login (login),
    CONSTRAINT chk_login_length CHECK (CHAR_LENGTH(login) >= 3)
) ENGINE=InnoDB;

-- Table comptes
CREATE TABLE comptes (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    numero_compte VARCHAR(20) NOT NULL UNIQUE,
    titulaire VARCHAR(100) NOT NULL,
    solde DECIMAL(12,2) NOT NULL DEFAULT 0.00,
    type_compte ENUM('courant', 'epargne', 'entreprise') NOT NULL,
    user_id INT UNSIGNED NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    is_active BOOLEAN DEFAULT TRUE,
    
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE RESTRICT,
    INDEX idx_numero_compte (numero_compte),
    CONSTRAINT chk_numero_format CHECK (numero_compte REGEXP '^FR[0-9]{10}$')
) ENGINE=InnoDB;

-- Utilisateur admin par défaut (mot de passe: Admin123!)
INSERT INTO users (login, password_hash, role) VALUES 
('admin', '$argon2id$v=19$m=65536,t=4,p=3$c2FsdGhlcmUxMjM$qE4P8S3vJ9gV7mU8kL2fN6oR4hT9wX5eQ1aZ7cY3bDx', 'admin');
