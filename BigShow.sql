-- Active: 1797343081738@@13.140.135.144@3306@etudiant01
USE etudiant01;
CREATE TABLE IF NOT EXISTS Specialite (
    Id_Specialite INT UNSIGNED NOT NULL AUTO_INCREMENT,
    Titre_specialite ENUM('Design', 'Développement', 'Marketing', 'Global') NOT NULL,
    PRIMARY KEY (Id_Specialite)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS Contrat (
    Id_Contrat INT UNSIGNED NOT NULL AUTO_INCREMENT,
    Intitule ENUM('Stage', 'Alternance', 'Stage + Alternance') NOT NULL,
    PRIMARY KEY (Id_Contrat)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS Classe (
    Id_Classe INT UNSIGNED NOT NULL AUTO_INCREMENT,
    Intitule ENUM('B1', 'B2') NOT NULL,
    PRIMARY KEY (Id_Classe)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS Etudiant (
    Id_Etudiant INT UNSIGNED NOT NULL AUTO_INCREMENT,
    Nom VARCHAR(100) NULL,
    Prenom VARCHAR(100) NULL,
    Description VARCHAR(255) NULL,
    Email VARCHAR(255) NOT NULL UNIQUE,
    Telephone VARCHAR(30) NULL,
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
    Logiciels VARCHAR(255) NULL,
    Photo VARCHAR(255) NULL,
    Portfolio_url VARCHAR(255) NOT NULL DEFAULT '#',
    Github_url VARCHAR(255) NULL,
    Linkedin_url VARCHAR(255) NULL,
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

ALTER TABLE Etudiant
    MODIFY Nom VARCHAR(100) NULL,
    MODIFY Prenom VARCHAR(100) NULL;

ALTER TABLE Etudiant
    ADD COLUMN IF NOT EXISTS Telephone VARCHAR(30) NULL;

ALTER TABLE Candidature
    MODIFY Logiciels VARCHAR(255) NULL;

ALTER TABLE Candidature
    ADD COLUMN IF NOT EXISTS Github_url VARCHAR(255) NULL,
    ADD COLUMN IF NOT EXISTS Linkedin_url VARCHAR(255) NULL;

INSERT IGNORE INTO Specialite (Titre_specialite) VALUES
    ('Design'),
    ('Développement'),
    ('Marketing'),
    ('Global');

ALTER TABLE Specialite
    MODIFY Titre_specialite ENUM('Design', 'Développement', 'Marketing', 'Global') NOT NULL;

ALTER TABLE Contrat
    MODIFY Intitule ENUM('Stage', 'Alternance', 'Stage + Alternance') NOT NULL;

INSERT IGNORE INTO Contrat (Intitule) VALUES
    ('Stage'),
    ('Alternance'),
    ('Stage + Alternance');

INSERT IGNORE INTO Classe (Intitule) VALUES
    ('B1'),
    ('B2');

INSERT IGNORE INTO Etudiant
    (Nom, Prenom, Description, Email, Id_Classe, Id_Specialite)
SELECT 'Riviere', 'Lucien', 'Développeur web : sites et applications.', 'lucienriv1710@gmail.com',
       (SELECT Id_Classe FROM Classe WHERE Intitule = 'B2'),
       (SELECT Id_Specialite FROM Specialite WHERE Titre_specialite = 'Développement');

INSERT IGNORE INTO Candidature
    (Id_Etudiant, Id_Contrat, Headline, Competences, Logiciels, Photo, Portfolio_url)
SELECT E.Id_Etudiant,
       (SELECT Id_Contrat FROM Contrat WHERE Intitule = 'Stage + Alternance'),
       'Développeur web : sites et applications.',
       'PHP,SASS,SQL',
       'VSCode,GitHub',
       NULL,
       'https://portfolio-rho-dun-28.vercel.app'
FROM Etudiant E
WHERE E.Email = 'lucienriv1710@gmail.com';

INSERT IGNORE INTO Etudiant
    (Nom, Prenom, Description, Email, Id_Classe, Id_Specialite)
SELECT 'Ait Mokhtar', 'Ange', 'Développeur web : sites et applications.', 'angemokhtar2800@gmail.com',
       (SELECT Id_Classe FROM Classe WHERE Intitule = 'B2'),
       (SELECT Id_Specialite FROM Specialite WHERE Titre_specialite = 'Développement');

INSERT IGNORE INTO Candidature
    (Id_Etudiant, Id_Contrat, Headline, Competences, Logiciels, Photo, Portfolio_url)
SELECT E.Id_Etudiant,
       (SELECT Id_Contrat FROM Contrat WHERE Intitule = 'Stage + Alternance'),
       'Développeur web : sites et applications.',
       'PHP,SASS,SQL',
       'VSCode,GitHub',
       NULL,
       '#'
FROM Etudiant E
WHERE E.Email = 'angemokhtar2800@gmail.com';

INSERT IGNORE INTO Etudiant
    (Nom, Prenom, Description, Email, Id_Classe, Id_Specialite)
SELECT 'Courard', 'Corentin', 'Designer graphique : branding et affiche.', 'corentin.courard1@gmail.com',
       (SELECT Id_Classe FROM Classe WHERE Intitule = 'B2'),
       (SELECT Id_Specialite FROM Specialite WHERE Titre_specialite = 'Design');

INSERT IGNORE INTO Candidature
    (Id_Etudiant, Id_Contrat, Headline, Competences, Logiciels, Photo, Portfolio_url)
SELECT E.Id_Etudiant,
       (SELECT Id_Contrat FROM Contrat WHERE Intitule = 'Stage + Alternance'),
       'Designer graphique : branding et affiche.',
       'Logo,Branding,Design System',
       'Figma,Photoshop,Illustrator',
       NULL,
       '#'
FROM Etudiant E
WHERE E.Email = 'corentin.courard1@gmail.com';

INSERT IGNORE INTO Etudiant
    (Nom, Prenom, Description, Email, Id_Classe, Id_Specialite)
SELECT 'Aymé', 'Benjamin', 'Développement PHP, Sass et MySQL.', 'benjaminayme25@gmail.com',
       (SELECT Id_Classe FROM Classe WHERE Intitule = 'B2'),
       (SELECT Id_Specialite FROM Specialite WHERE Titre_specialite = 'Développement');

INSERT IGNORE INTO Candidature
    (Id_Etudiant, Id_Contrat, Headline, Competences, Logiciels, Photo, Portfolio_url)
SELECT E.Id_Etudiant,
       (SELECT Id_Contrat FROM Contrat WHERE Intitule = 'Stage + Alternance'),
       'Développeur web : PHP, Sass et MySQL.',
       'PHP,Sass,MySQL',
       'VSCode,GitHub,WordPress',
       NULL,
       '#'
FROM Etudiant E
WHERE E.Email = 'benjaminayme25@gmail.com';

INSERT IGNORE INTO Etudiant
    (Nom, Prenom, Description, Email, Id_Classe, Id_Specialite)
SELECT 'Berland-Da Silva Lages', 'Telmo', 'Logo, branding et design systems.', 'telmo.berland@gmail.com',
       (SELECT Id_Classe FROM Classe WHERE Intitule = 'B1'),
       (SELECT Id_Specialite FROM Specialite WHERE Titre_specialite = 'Design');

INSERT IGNORE INTO Candidature
    (Id_Etudiant, Id_Contrat, Headline, Competences, Logiciels, Photo, Portfolio_url)
SELECT E.Id_Etudiant,
       (SELECT Id_Contrat FROM Contrat WHERE Intitule = 'Stage + Alternance'),
       'Designer graphique : logo et identité.',
       'Logo,Branding,Design System',
       'Figma,Première Pro,Illustrator',
       NULL,
       '#'
FROM Etudiant E
WHERE E.Email = 'telmo.berland@gmail.com';

INSERT IGNORE INTO Etudiant
    (Nom, Prenom, Description, Email, Id_Classe, Id_Specialite)
SELECT 'Merhom', 'Adem', 'Développement PHP, Sass et MySQL.', 'adem.merhom@lamanu-student.fr',
       (SELECT Id_Classe FROM Classe WHERE Intitule = 'B2'),
       (SELECT Id_Specialite FROM Specialite WHERE Titre_specialite = 'Développement');

INSERT IGNORE INTO Candidature
    (Id_Etudiant, Id_Contrat, Headline, Competences, Logiciels, Photo, Portfolio_url)
SELECT E.Id_Etudiant,
       (SELECT Id_Contrat FROM Contrat WHERE Intitule = 'Stage + Alternance'),
       'Développeur web : PHP, Sass et MySQL.',
       'PHP,Sass,MySQL',
       'VSCode,GitHub,WordPress',
       NULL,
       'https://portfolio-b2-seven.vercel.app'
FROM Etudiant E
WHERE E.Email = 'adem.merhom@lamanu-student.fr';

INSERT IGNORE INTO Etudiant
    (Nom, Prenom, Description, Email, Id_Classe, Id_Specialite)
SELECT 'Berceron', 'Bastien', 'Logo, branding et design systems.', 'bastienberceron@gmail.com',
       (SELECT Id_Classe FROM Classe WHERE Intitule = 'B2'),
       (SELECT Id_Specialite FROM Specialite WHERE Titre_specialite = 'Design');

INSERT IGNORE INTO Candidature
    (Id_Etudiant, Id_Contrat, Headline, Competences, Logiciels, Photo, Portfolio_url)
SELECT E.Id_Etudiant,
       (SELECT Id_Contrat FROM Contrat WHERE Intitule = 'Alternance'),
       'Designer graphique : logo et identité.',
       'Logo,Branding,Design System',
       'Photoshop,Figma,Illustrator',
       NULL,
       'https://portfolioy2k.vercel.app/'
FROM Etudiant E
WHERE E.Email = 'bastienberceron@gmail.com';

UPDATE Etudiant E
JOIN Classe C ON C.Intitule = 'B2'
SET E.Id_Classe = C.Id_Classe
WHERE E.Email = 'adem.merhom@lamanu-student.fr';

UPDATE Etudiant E
JOIN Classe C ON C.Intitule = 'B1'
SET E.Id_Classe = C.Id_Classe
WHERE E.Email = 'telmo.berland@gmail.com';

UPDATE Candidature C
JOIN Etudiant E ON E.Id_Etudiant = C.Id_Etudiant
JOIN (
    SELECT 'lucienriv1710@gmail.com' AS Email, 'assets/uploads/lucien.png' AS Photo
    UNION ALL SELECT 'angemokhtar2800@gmail.com', 'assets/uploads/ange.png'
    UNION ALL SELECT 'corentin.courard1@gmail.com', 'assets/uploads/corentin.png'
    UNION ALL SELECT 'benjaminayme25@gmail.com', 'assets/uploads/benjamin.png'
    UNION ALL SELECT 'telmo.berland@gmail.com', 'assets/uploads/telmo.png'
    UNION ALL SELECT 'adem.merhom@lamanu-student.fr', 'assets/uploads/adem.png'
    UNION ALL SELECT 'bastienberceron@gmail.com', 'assets/uploads/bastien.png'
) Photos ON Photos.Email = E.Email
SET C.Photo = Photos.Photo;

UPDATE Candidature C
JOIN Etudiant E ON E.Id_Etudiant = C.Id_Etudiant
SET C.Portfolio_url = 'https://corentin-courard-portfolio.vercel.app/'
WHERE E.Email = 'corentin.courard1@gmail.com';

UPDATE Etudiant
SET Telephone = '0768687504'
WHERE Email = 'lucienriv1710@gmail.com';

UPDATE Etudiant
SET Telephone = '0769157333'
WHERE Email = 'corentin.courard1@gmail.com';

UPDATE Etudiant
SET Telephone = '0648300183'
WHERE Email = 'benjaminayme25@gmail.com';

UPDATE Etudiant
SET Telephone = '0624034363'
WHERE Email = 'telmo.berland@gmail.com';

UPDATE Etudiant
SET Telephone = '0781313300'
WHERE Email = 'adem.merhom@lamanu-student.fr';

UPDATE Etudiant
SET Telephone = '06 49 25 90 39'
WHERE Email = 'angemokhtar2800@gmail.com';

UPDATE Etudiant
SET Telephone = '0778928712'
WHERE Email = 'bastienberceron@gmail.com';

SELECT ALL
    E.Nom,
    E.Prenom,
    E.Description,
    E.Email,
    C.Intitule AS Contrat,
    Candidature.Headline,
    Candidature.Competences,
    Candidature.Logiciels,
    Candidature.Photo,
    Candidature.Portfolio_url,
    Candidature.Github_url,
    Candidature.Linkedin_url
FROM Etudiant E
JOIN Candidature ON E.Id_Etudiant = Candidature.Id_Etudiant
JOIN Contrat C ON C.Id_Contrat = Candidature.Id_Contrat
ORDER BY E.Nom, E.Prenom;

SELECT * FROM Demande;