
CREATE DATABASE IF NOT EXISTS bibliotech_php;

USE bibliotech_php;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE adherents (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    prenom VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    telephone VARCHAR(20) NOT NULL,
    date_inscription DATE NOT NULL DEFAULT (CURRENT_DATE),
    statut ENUM('actif', 'suspendu') DEFAULT 'actif'
);

CREATE TABLE ouvrages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titre VARCHAR(100) NOT NULL,
    auteur VARCHAR(100) NOT NULL,
    ISBN VARCHAR(100) NOT NULL UNIQUE,
    annee_publication INT,
    nombre_exemplaires INT DEFAULT 0,
    CONSTRAINT chk_nombre_exemplaires
        CHECK (nombre_exemplaires >= 0)
);

CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    libelle VARCHAR(100) NOT NULL,
    description_book TEXT
);

CREATE TABLE prets (
    id INT AUTO_INCREMENT PRIMARY KEY,
    date_sortie DATE NOT NULL,
    date_retour DATE NOT NULL,
    date_retour_reelle DATE,
    adherent_id INT NOT NULL,
    ouvrage_id INT NOT NULL,

    CONSTRAINT fk_prets_adherents
        FOREIGN KEY (adherent_id)
        REFERENCES adherents(id)
        ON DELETE RESTRICT
        ON UPDATE CASCADE,

    CONSTRAINT fk_prets_ouvrages
        FOREIGN KEY (ouvrage_id)
        REFERENCES ouvrages(id)
        ON DELETE CASCADE
        ON UPDATE CASCADE
);

CREATE TABLE ouvrage_categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    ouvrage_id INT NOT NULL,
    categorie_id INT NOT NULL,

    CONSTRAINT fk_oc_ouvrages
        FOREIGN KEY (ouvrage_id)
        REFERENCES ouvrages(id)
        ON DELETE CASCADE
        ON UPDATE CASCADE,

    CONSTRAINT fk_oc_categories
        FOREIGN KEY (categorie_id)
        REFERENCES categories(id)
        ON DELETE CASCADE
        ON UPDATE CASCADE,

    UNIQUE (ouvrage_id, categorie_id)
);
