CREATE DATABASE IF NOT EXISTS popcode
CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;

USE popcode;
SET NAMES utf8mb4;

-- I had to search online to improve the creation thingy (I have an obsession with precision)

CREATE TABLE IF NOT EXISTS langage (
  id                INT AUTO_INCREMENT PRIMARY KEY,
  nom               VARCHAR(50) UNIQUE NOT NULL,
  libelle           VARCHAR(20) NOT NULL,
  description       VARCHAR(1023),
  logo              VARCHAR(255),
  points            TINYINT UNSIGNED NOT NULL DEFAULT 0,
  actif             BOOLEAN NOT NULL DEFAULT TRUE,
  date_creation     TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  date_modification TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS partie (
    id              INT AUTO_INCREMENT PRIMARY KEY,
    id_utilisateur  INT,
    points          TINYINT UNSIGNED NOT NULL DEFAULT 0,
    nb_erreurs      TINYINT UNSIGNED NOT NULL DEFAULT 0,
    won             BOOLEAN,
    date_debut      TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    date_fin        TIMESTAMP,
    FOREIGN KEY (id_utilisateur) REFERENCES utilisateur(id)
);

CREATE TABLE IF NOT EXISTS date_trouves (
    date        TIMESTAMP NOT NULL,
    id_langage  INT,
    id_partie   INT,
    FOREIGN KEY (id_langage) REFERENCES langage(id),
    FOREIGN KEY (id_partie) REFERENCES partie(id)
);

CREATE TABLE IF NOT EXISTS alternative (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    valeur      VARCHAR(50) UNIQUE NOT NULL,
    id_langage  INT,
    FOREIGN KEY (id_langage) REFERENCES langage(id)
);

CREATE TABLE IF NOT EXISTS administrateur (
    id              INT AUTO_INCREMENT PRIMARY KEY,
    email           VARCHAR(191) UNIQUE NOT NULL,
    mot_de_passe    VARCHAR(255) NOT NULL,
    date_creation   TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS utilisateur (
    id              INT AUTO_INCREMENT PRIMARY KEY,
    pseudo          VARCHAR(30) UNIQUE NOT NULL,
    date_creation   TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
);