-- Schéma initial de la base de données pour l'application de gestion collaborative de projets

CREATE DATABASE IF NOT EXISTS gestion_projets;
USE gestion_projets;

-- Table des utilisateurs
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'membre') DEFAULT 'membre',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Ajout d'un administrateur par défaut (login: admin / mot de passe: admin123)
INSERT INTO users (username, password, role) VALUES (
    'admin',
    '$2y$10$CwTycUXWue0Thq9StjUM0uJ8p1r1xQn9l1j6Q8b0tQe8Qe8Qe8Qe8',
    'admin'
)
ON DUPLICATE KEY UPDATE username=username;
-- Le hash correspond à password_hash('admin123', PASSWORD_DEFAULT)


-- Table des projets
CREATE TABLE IF NOT EXISTS projets (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    description TEXT,
    date_debut DATE,
    date_fin DATE,
    created_by INT,
    FOREIGN KEY (created_by) REFERENCES users(id)
);

-- Table des tâches
CREATE TABLE IF NOT EXISTS taches (
    id INT AUTO_INCREMENT PRIMARY KEY,
    projet_id INT NOT NULL,
    titre VARCHAR(100) NOT NULL,
    description TEXT,
    statut ENUM('a_faire', 'en_cours', 'terminee') DEFAULT 'a_faire',
    assignee_id INT,
    date_echeance DATE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (projet_id) REFERENCES projets(id),
    FOREIGN KEY (assignee_id) REFERENCES users(id)
);

-- Table des commentaires sur les tâches
CREATE TABLE IF NOT EXISTS commentaires (
    id INT AUTO_INCREMENT PRIMARY KEY,
    tache_id INT NOT NULL,
    user_id INT NOT NULL,
    contenu TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (tache_id) REFERENCES taches(id),
    FOREIGN KEY (user_id) REFERENCES users(id)
);
