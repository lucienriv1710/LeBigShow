-- Active: 1793954588823@@127.0.0.1@3306@BigShow
CREATE DATABASE IF NOT EXISTS BigShow CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE BigShow;
CREATE TABLE IF NOT EXISTS Specialite (
    Id_Specialite INT UNSIGNED NOT NULL AUTO_INCREMENT,
    Titre_specialite ENUM('Design', 'Développement', 'Marketing', 'Global') NOT NULL,
    PRIMARY KEY (Id_Specialite)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS Contrat (
    Id_Contrat INT UNSIGNED NOT NULL AUTO_INCREMENT,
    Intitule ENUM('Stage', 'Alternance') NOT NULL,
    PRIMARY KEY (Id_Contrat)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS Classe (
    Id_Classe INT UNSIGNED NOT NULL AUTO_INCREMENT,
    Intitule ENUM('B1', 'B2') NOT NULL,
    PRIMARY KEY (Id_Classe)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS Etudiant (
    Id_Etudiant INT UNSIGNED NOT NULL AUTO_INCREMENT,
    Nom VARCHAR(100) NOT NULL,
    Prenom VARCHAR(100) NOT NULL,
    Description VARCHAR(255) NULL,
    Email VARCHAR(255) NOT NULL UNIQUE,
    Id_Classe INT UNSIGNED NOT NULL,
    Id_Specialite INT UNSIGNED NOT NULL,
    PRIMARY KEY (Id_Etudiant),
    FOREIGN KEY (Id_Classe) REFERENCES Classe(Id_Classe),
    FOREIGN KEY (Id_Specialite) REFERENCES Specialite(Id_Specialite)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS CV (
    Id_CV INT UNSIGNED NOT NULL AUTO_INCREMENT,
    Lien_pdf VARCHAR(255) NOT NULL,
    Id_Etudiant INT UNSIGNED NOT NULL,
    PRIMARY KEY (Id_CV),
    FOREIGN KEY (Id_Etudiant) REFERENCES Etudiant(Id_Etudiant) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS Candidature (
    Id_Candidature INT UNSIGNED NOT NULL AUTO_INCREMENT,
    Id_Etudiant INT UNSIGNED NOT NULL,
    Id_Contrat INT UNSIGNED NOT NULL,
    Headline VARCHAR(255) NOT NULL,
    Competences VARCHAR(255) NOT NULL,
    Logiciels VARCHAR(255) NOT NULL,
    Photo VARCHAR(255) NULL,
    Portfolio_url VARCHAR(255) NOT NULL DEFAULT '#',
    PRIMARY KEY (Id_Candidature),
    UNIQUE KEY Unq_Candidature_Etudiant (Id_Etudiant),
    FOREIGN KEY (Id_Etudiant) REFERENCES Etudiant(Id_Etudiant) ON DELETE CASCADE,
    FOREIGN KEY (Id_Contrat) REFERENCES Contrat(Id_Contrat)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS Demande (
    Id_Demande INT UNSIGNED NOT NULL AUTO_INCREMENT,
    Id_Contrat INT UNSIGNED NULL,
    Id_Classe INT UNSIGNED NOT NULL,
    Id_Specialite INT UNSIGNED NOT NULL,
    PRIMARY KEY (Id_Demande),
    FOREIGN KEY (Id_Contrat) REFERENCES Contrat(Id_Contrat),
    FOREIGN KEY (Id_Classe) REFERENCES Classe(Id_Classe),
    FOREIGN KEY (Id_Specialite) REFERENCES Specialite(Id_Specialite)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT IGNORE INTO Specialite (Titre_specialite) VALUES
    ('Design'),
    ('Développement'),
    ('Marketing'),
    ('Global');

ALTER TABLE Specialite
    MODIFY Titre_specialite ENUM('Design', 'Développement', 'Marketing', 'Global') NOT NULL;

INSERT IGNORE INTO Contrat (Intitule) VALUES
    ('Stage'),
    ('Alternance');

INSERT IGNORE INTO Classe (Intitule) VALUES
    ('B1'),
    ('B2');

INSERT IGNORE INTO Etudiant (Nom, Prenom, Description, Email, Id_Classe, Id_Specialite)
SELECT 'MBB', 'Lucien', 'Développeur web : sites et applications.', 'lucien.mbb@example.com',
       (SELECT Id_Classe FROM Classe WHERE Intitule = 'B2'),
       (SELECT Id_Specialite FROM Specialite WHERE Titre_specialite = 'Développement');

INSERT IGNORE INTO Etudiant (Nom, Prenom, Description, Email, Id_Classe, Id_Specialite)
SELECT 'Martin', 'Camille', 'UI/UX designer spécialisée dans les interfaces accessibles.', 'camille.martin@example.com',
       (SELECT Id_Classe FROM Classe WHERE Intitule = 'B1'),
       (SELECT Id_Specialite FROM Specialite WHERE Titre_specialite = 'Design');

INSERT IGNORE INTO Etudiant (Nom, Prenom, Description, Email, Id_Classe, Id_Specialite)
SELECT 'Durand', 'Alex', 'Chargé de communication et de stratégie de marque.', 'alex.durand@example.com',
       (SELECT Id_Classe FROM Classe WHERE Intitule = 'B2'),
       (SELECT Id_Specialite FROM Specialite WHERE Titre_specialite = 'Marketing');

INSERT IGNORE INTO Candidature
    (Id_Etudiant, Id_Contrat, Headline, Competences, Logiciels, Photo, Portfolio_url)
SELECT E.Id_Etudiant,
       (SELECT Id_Contrat FROM Contrat WHERE Intitule = 'Alternance'),
       'Développeur web : sites et applications.',
       'HTML,CSS,JavaScript',
       'VS Code,GitHub,Postman',
       NULL,
       'https://portfolio-rho-dun-28.vercel.app'
FROM Etudiant E
WHERE E.Email = 'lucien.mbb@example.com';

INSERT IGNORE INTO Candidature
    (Id_Etudiant, Id_Contrat, Headline, Competences, Logiciels, Photo, Portfolio_url)
SELECT E.Id_Etudiant,
       (SELECT Id_Contrat FROM Contrat WHERE Intitule = 'Stage'),
       'Designer UI/UX : identité et expériences digitales.',
       'Figma,Prototypage,Design system',
       'Figma,Adobe XD,Illustrator',
       NULL,
       '#'
FROM Etudiant E
WHERE E.Email = 'camille.martin@example.com';

INSERT IGNORE INTO Candidature
    (Id_Etudiant, Id_Contrat, Headline, Competences, Logiciels, Photo, Portfolio_url)
SELECT E.Id_Etudiant,
       (SELECT Id_Contrat FROM Contrat WHERE Intitule = 'Alternance'),
       'Marketing digital : contenus et campagnes.',
       'SEO,Communication,Analyse',
       'Google Analytics,Canva,Meta Business',
       NULL,
       '#'
FROM Etudiant E
WHERE E.Email = 'alex.durand@example.com';
