CREATE DATABASE IF NOT EXISTS gestionscolaire CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE gestionscolaire;

CREATE TABLE etudiants (
    id INT AUTO_INCREMENT PRIMARY KEY,
    matricule VARCHAR(20) UNIQUE NOT NULL,
    nom VARCHAR(100) NOT NULL,
    prenoms VARCHAR(150) NOT NULL,
    date_naissance DATE,
    lieu_naissance VARCHAR(100),
    serie_bac VARCHAR(50),
    annee_bac YEAR,
    niveau_postbac VARCHAR(100),
    derniere_ecole VARCHAR(150),
    adresse VARCHAR(255),
    telephone VARCHAR(20),
    whatsapp VARCHAR(20),
    email VARCHAR(100),
    photo VARCHAR(255),
    date_creation TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;
-- Table programmes
CREATE TABLE programmes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    domaine VARCHAR(100),
    mention VARCHAR(100),
    specialite VARCHAR(100),
    grade VARCHAR(50),
    niveau VARCHAR(50)
);

-- Table unités d’enseignement
CREATE TABLE ue (
    id INT AUTO_INCREMENT PRIMARY KEY,
    programme_id INT NOT NULL,
    nom VARCHAR(100),
    semestre INT,
    FOREIGN KEY (programme_id) REFERENCES programmes(id) ON DELETE CASCADE
);

-- Table éléments constitutifs
CREATE TABLE ec (
    id INT AUTO_INCREMENT PRIMARY KEY,
    ue_id INT NOT NULL,
    nom VARCHAR(100),
    vht INT,  -- volume horaire total
    vhp INT,  -- volume horaire présentiel
    vhtp INT, -- travail personnel
    credits INT,
    FOREIGN KEY (ue_id) REFERENCES ue(id) ON DELETE CASCADE
);

-- Table parents
CREATE TABLE parents (
    id INT AUTO_INCREMENT PRIMARY KEY,
    etudiant_id INT NOT NULL,
    nom VARCHAR(100),
    telephone VARCHAR(20),
    whatsapp VARCHAR(20),
    email VARCHAR(100),
    FOREIGN KEY (etudiant_id) REFERENCES etudiants(id) ON DELETE CASCADE
);

-- Table évaluations
CREATE TABLE evaluations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    ec_id INT NOT NULL,
    etudiant_id INT NOT NULL,
    mds FLOAT,   -- moyenne devoirs surveillés
    nef FLOAT,   -- note examen final
    FOREIGN KEY (ec_id) REFERENCES ec(id) ON DELETE CASCADE,
    FOREIGN KEY (etudiant_id) REFERENCES etudiants(id) ON DELETE CASCADE
);
ALTER TABLE evaluations
  ADD COLUMN presence ENUM('Présent','Absent','Justifié') DEFAULT 'Présent',
  ADD COLUMN commentaire TEXT NULL;
CREATE TABLE utilisateurs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    email VARCHAR(150) UNIQUE NOT NULL,
    mot_de_passe VARCHAR(255) NOT NULL,
    role ENUM('admin', 'prof', 'etudiant') DEFAULT 'admin',
    date_creation TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
