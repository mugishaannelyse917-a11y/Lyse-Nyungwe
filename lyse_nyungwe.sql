CREATE DATABASE IF NOT EXISTS lyse_nyungwe
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE lyse_nyungwe;

CREATE TABLE utilisateurs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    mot_de_passe VARCHAR(255) NOT NULL,
    date_inscription TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE articles (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titre VARCHAR(200) NOT NULL,
    contenu TEXT NOT NULL,
    image VARCHAR(255) DEFAULT NULL,
    date_publication TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE commentaires (
    id INT AUTO_INCREMENT PRIMARY KEY,
    article_id INT NOT NULL,
    utilisateur_id INT NOT NULL,
    contenu TEXT NOT NULL,
    date_commentaire TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (article_id) REFERENCES articles(id) ON DELETE CASCADE,
    FOREIGN KEY (utilisateur_id) REFERENCES utilisateurs(id) ON DELETE CASCADE
);

CREATE TABLE administrateurs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    mot_de_passe VARCHAR(255) NOT NULL
);

INSERT INTO administrateurs (nom, email, mot_de_passe)
VALUES (
    'Administrateur',
    'admin@nyungwe.com',
    '$2y$12$d5z9a2j6K5EuRnv1iKxZh.kdcdhIEAAfCdSwdzGpFF3so8EhpjnPe'
);

INSERT INTO articles (titre, contenu, image) VALUES
(
    'Bienvenue dans la forêt de Nyungwe',
    'Découvrez la beauté naturelle de Nyungwe, sa biodiversité exceptionnelle et ses paysages magnifiques. Notre site vous présente les principales informations touristiques pour préparer votre découverte.',
    'nyungwe.jpg'
),
(
    'Canopy Walk de Nyungwe',
    'Découvrez une expérience exceptionnelle au-dessus de la forêt grâce au Canopy Walk. Cette activité permet d admirer la canopée et les paysages depuis un pont suspendu.',
    'canopy.jpg'
),
(
    'Les chimpanzés de Nyungwe',
    'Partez à la découverte des chimpanzés avec des guides et observez ces primates dans leur environnement naturel.',
    'chimpanze.jpg'
),
(
    'Randonnée à Nyungwe',
    'Les sentiers de Nyungwe permettent aux visiteurs de découvrir la forêt, ses plantes, ses animaux et ses magnifiques paysages.',
    'randonnee.jpg'
),
(
    'Observation des oiseaux',
    'Nyungwe est un endroit remarquable pour les amateurs d oiseaux. Une randonnée permet d observer différentes espèces dans leur habitat naturel.',
    'oiseaux.jpg'
);