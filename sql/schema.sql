-- day 2
SET
    NAMES utf8mb4;

DROP DATABASE IF EXISTS skillnest_db;

CREATE DATABASE skillnest_db CHARACTER
SET
    utf8mb4 COLLATE utf8mb4_unicode_ci;

USE skillnest_db;

CREATE TABLE
    catégories (
        catégorie_id INT AUTO_INCREMENT PRIMARY KEY,
        nom VARCHAR(50) NOT NULL UNIQUE,
        description_catégorie VARCHAR(150),
        date_creation DATE NOT NULL DEFAULT (CURRENT_DATE)
    );

CREATE TABLE
    courses (
        cours_id INT AUTO_INCREMENT PRIMARY KEY,
        titre VARCHAR(100) NOT NULL,
        cours_description TEXT NOT NULL,
        formateur VARCHAR(100) NOT NULL,
        niveau ENUM ('débutant', 'intermédiaire', 'avancé') NOT NULL,
        langue ENUM ('fr', 'ar', 'en') DEFAULT 'fr' NOT NULL,
        duree_heure DECIMAL(8, 2) CHECK (duree_heure > 0) NOT NULL,
        prix DECIMAL(8, 2) NOT NULL DEFAULT 0 CHECK (prix >= 0),
        note_cours DECIMAL(2, 1) CHECK (
            note_cours >= 0
            AND note_cours <= 5
        ),
        nombre_inscrit INT NOT NULL DEFAULT 0 CHECK (nombre_inscrit >= 0),
        etat ENUM ('publie', 'brouillon') NOT NULL DEFAULT 'brouillon',
        date_publication DATE NULL,
        catégorie_id INT NOT NULL,
        CONSTRAINT fk_course_catégorie FOREIGN KEY (catégorie_id) REFERENCES catégories (catégorie_id) ON DELETE RESTRICT ON UPDATE CASCADE
    );

CREATE TABLE
    lessons (
        lecon_id INT AUTO_INCREMENT PRIMARY KEY,
        titre VARCHAR(100) NOT NULL,
        position INT NOT NULL CHECK (position > 0),
        duree_lecon INT NOT NULL CHECK (duree_lecon > 0),
        cours_id INT NOT NULL,
        CONSTRAINT uq_cours_position UNIQUE (cours_id, position),
        CONSTRAINT fk_lecon_cours FOREIGN KEY (cours_id) REFERENCES courses (cours_id) ON DELETE CASCADE
    );

CREATE TABLE
    users (
        user_id INT AUTO_INCREMENT PRIMARY KEY,
        nom VARCHAR(100) NOT NULL,
        email VARCHAR(150) NOT NULL UNIQUE,
        password_hash VARCHAR(255) NOT NULL,
        role_user ENUM ('apprenant', 'admin') DEFAULT 'apprenant' NOT NULL,
        date_compte DATE NOT NULL DEFAULT (CURRENT_DATE)
    );

CREATE TABLE
    enrollments (
        enroll_id INT AUTO_INCREMENT PRIMARY KEY,
        user_id INT NOT NULL,
        cours_id INT NOT NULL,
        date_inscription DATE NOT NULL DEFAULT (CURRENT_DATE),
        progression INT NOT NULL DEFAULT 0 CHECK (progression BETWEEN 0 AND 100),
        CONSTRAINT uq_user_cours UNIQUE (user_id, cours_id),
        CONSTRAINT fk_enroll_cours FOREIGN KEY (cours_id) REFERENCES courses (cours_id) ON DELETE RESTRICT,
        CONSTRAINT fk_enroll_user FOREIGN KEY (user_id) REFERENCES users (user_id) ON DELETE CASCADE
    );