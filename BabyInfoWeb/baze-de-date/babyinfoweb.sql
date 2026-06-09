CREATE DATABASE IF NOT EXISTS babyinfoweb;
USE babyinfoweb;

CREATE TABLE IF NOT EXISTS families (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL,
    password_hash VARCHAR(255) NOT NULL
);

CREATE TABLE IF NOT EXISTS children (
    id INT AUTO_INCREMENT PRIMARY KEY,
    family_id INT NOT NULL,
    name VARCHAR(100) NOT NULL,
    birth_date DATE NOT NULL,
    FOREIGN KEY (family_id) REFERENCES families(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS timeline_events (
    id INT AUTO_INCREMENT PRIMARY KEY,
    child_id INT NOT NULL,
    title VARCHAR(150) NOT NULL,
    description TEXT,
    event_type ENUM('hrana', 'somn', 'medical', 'important') NOT NULL,
    media_path VARCHAR(255) DEFAULT NULL,
    event_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (child_id) REFERENCES children(id) ON DELETE CASCADE
);

-- Inseram o familie de test (Parola criptata este '123456')
INSERT INTO families (id, username, email, password_hash) 
VALUES (1, 'familia_popescu', 'popescu@email.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');

-- Inseram un copil de test
INSERT INTO children (id, family_id, name, birth_date) 
VALUES (1, 1, 'Matei Popescu', '2025-06-15');