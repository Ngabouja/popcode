DROP DATABASE IF EXISTS popcode; -- to be removed once the final database is set

CREATE DATABASE IF NOT EXISTS popcode
CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;

USE popcode;
SET NAMES utf8mb4;

-- I had to search online to improve the creation thingy (I have an obsession with precision)

CREATE TABLE IF NOT EXISTS utilisateur (
    uuid            VARCHAR(36) UNIQUE PRIMARY KEY NOT NULL,
    pseudo          VARCHAR(20) UNIQUE NOT NULL,
    mot_de_passe    VARCHAR(255) NOT NULL,
    date_creation   TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP -- sets to the current timestamp on creation
);

CREATE TABLE IF NOT EXISTS administrateur (
    uuid            VARCHAR(36) UNIQUE PRIMARY KEY NOT NULL,
    pseudo          VARCHAR(20) UNIQUE NOT NULL,
    email           VARCHAR(191) UNIQUE NOT NULL,
    mot_de_passe    VARCHAR(255) NOT NULL,
    date_creation   TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP -- sets to the current timestamp on creation
);

CREATE TABLE IF NOT EXISTS langage (
    id                INT AUTO_INCREMENT PRIMARY KEY,
    nom               VARCHAR(50) UNIQUE NOT NULL,
    libelle           VARCHAR(20) NOT NULL,
    description       TEXT NOT NULL DEFAULT '',
    logo              VARCHAR(255) NOT NULL DEFAULT '',
    points            SMALLINT UNSIGNED NOT NULL DEFAULT 0,
    actif             BOOLEAN NOT NULL DEFAULT TRUE,
    date_creation     TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP, -- sets to the current timestamp on creation
    date_modification TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP -- sets to the current timestamp on creation & anytime anyting in the row is updated
);

CREATE TABLE IF NOT EXISTS partie (
    uuid            VARCHAR(36) UNIQUE PRIMARY KEY NOT NULL,
    id_utilisateur  VARCHAR(36) NULL,
    points          TINYINT UNSIGNED NOT NULL DEFAULT 0,
    nb_erreurs      TINYINT UNSIGNED NOT NULL DEFAULT 0,
    nb_erreurs_max  TINYINT UNSIGNED NOT NULL DEFAULT 3,
    won             BOOLEAN NULL DEFAULT NULL,
    date_debut      TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP, -- sets to the current timestamp on creation
    date_fin        TIMESTAMP NULL DEFAULT NULL, -- null by default
    FOREIGN KEY (id_utilisateur) REFERENCES utilisateur(uuid)
);

CREATE TABLE IF NOT EXISTS alternative (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    valeur      VARCHAR(50) UNIQUE NOT NULL,
    id_langage  INT NOT NULL,
    FOREIGN KEY (id_langage) REFERENCES langage(id) ON DELETE CASCADE -- if langage go bye bye, alternative go bye bye too
);

CREATE TABLE IF NOT EXISTS date_trouves (
    date        TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    id_langage  INT NOT NULL,
    id_partie   VARCHAR(36) NOT NULL,
    PRIMARY KEY (id_partie, id_langage),
    FOREIGN KEY (id_langage) REFERENCES langage(id),
    FOREIGN KEY (id_partie) REFERENCES partie(uuid) ON DELETE CASCADE -- if partie go bye bye, date trouves go bye bye too
);

CREATE TABLE IF NOT EXISTS config (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    nom         VARCHAR(50) UNIQUE NOT NULL,
    valeur      JSON NOT NULL
);

-- also, ts wasn't made by ai, I wrote allat + the comments myself lmao

-- shared account for guests, so they can play without having to create an account while the server is still able to communicate
-- might become an unused feature if the frontend just doesn't give a fuck
-- I could've also put it to null, but I thought about that too late
INSERT INTO utilisateur (uuid, pseudo, mot_de_passe) VALUES(
    '00000000-0000-0000-0000-000000000000',
    'Guest',
    ''
);

INSERT INTO config (nom, valeur) VALUES(
    'vies_max',
    '3' -- it needs to be put between singular quotes for it to be recognised as a JSON numner for some reason, go figure why
);