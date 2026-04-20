-- ==================== BASE DE DONNÉES REVIEWEO ====================
-- Thème : Films & Cinéma
-- Créé le : 2026-03-30

-- ==================== CRÉATION DE LA BASE DE DONNÉES ====================
CREATE DATABASE IF NOT EXISTS revieweo;
USE revieweo;

-- ==================== TABLE UTILISATEURS ====================
CREATE TABLE IF NOT EXISTS user (
    id INT PRIMARY KEY AUTO_INCREMENT,
    pseudo VARCHAR(50) UNIQUE NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role VARCHAR(20) DEFAULT 'user',
    bio TEXT,
    avatar VARCHAR(255) DEFAULT 'default.png',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    is_active TINYINT DEFAULT 1,
    
    INDEX idx_email (email),
    INDEX idx_pseudo (pseudo),
    INDEX idx_role (role)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Rôles: 'user' = utilisateur normal, 'critic' = critique, 'admin' = administrateur

-- ==================== TABLE CATÉGORIES ====================
CREATE TABLE categorie (
    id_categorie INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL UNIQUE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ==================== TABLE CRITIQUES ====================
CREATE TABLE IF NOT EXISTS critique (
    id INT PRIMARY KEY AUTO_INCREMENT,
    titre VARCHAR(150) NOT NULL,
    contenu LONGTEXT NOT NULL,
    note INT CHECK(note >= 0 AND note <= 10),
    id_user INT NOT NULL,
    is_pinned TINYINT DEFAULT 0,
    is_moderated TINYINT DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    FOREIGN KEY (id_user) REFERENCES user(id) ON DELETE CASCADE,
    INDEX idx_user (id_user),
    INDEX idx_pinned (is_pinned),
    INDEX idx_moderated (is_moderated),
    INDEX idx_created_at (created_at),
    FULLTEXT INDEX ft_titre_contenu (titre, contenu)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ==================== TABLE LIKES ====================
CREATE TABLE IF NOT EXISTS liked (
    id_user INT NOT NULL,
    id_critique INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    
    PRIMARY KEY (id_user, id_critique),
    FOREIGN KEY (id_user) REFERENCES user(id) ON DELETE CASCADE,
    FOREIGN KEY (id_critique) REFERENCES critique(id) ON DELETE CASCADE,
    INDEX idx_critique (id_critique),
    INDEX idx_user (id_user)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ==================== TABLE CRITIQUE-CATÉGORIE (Liaison many-to-many) ====================
CREATE TABLE critique_categorie (
    id_critique INT NOT NULL,
    id_categorie INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    PRIMARY KEY (id_critique, id_categorie),

    FOREIGN KEY (id_critique) REFERENCES critique(id) ON DELETE CASCADE,
    FOREIGN KEY (id_categorie) REFERENCES categorie(id_categorie) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;


