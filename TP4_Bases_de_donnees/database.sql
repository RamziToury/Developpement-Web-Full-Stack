-- TP 4 : Accès aux bases de données
-- Création de la base et de la table (à importer dans phpMyAdmin ou avec : mysql -u root < database.sql)

CREATE DATABASE IF NOT EXISTS tp4_etudiants
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_general_ci;

USE tp4_etudiants;

CREATE TABLE IF NOT EXISTS etudiants (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    prenom VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    age INT NOT NULL,
    specialite VARCHAR(50) NOT NULL
);

INSERT INTO etudiants (nom, prenom, email, age, specialite) VALUES
    ('Alaoui', 'Ahmed', 'ahmed.alaoui@example.com', 22, 'IA'),
    ('Bennani', 'Sara', 'sara.bennani@example.com', 21, 'Cybersecurite'),
    ('Idrissi', 'Youssef', 'youssef.idrissi@example.com', 23, 'Cloud');
