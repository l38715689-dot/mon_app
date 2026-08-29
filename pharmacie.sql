CREATE DATABASE pharmacie CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE pharmacie;


CREATE TABLE fournisseurs (
  id_fournisseur INT AUTO_INCREMENT PRIMARY KEY,
  nom_fournisseur VARCHAR(100) NOT NULL,
  adresse VARCHAR(255),
  telephone VARCHAR(20),
  email VARCHAR(100)
);


CREATE TABLE medicaments (
  id_medicament INT AUTO_INCREMENT PRIMARY KEY,
  code VARCHAR(50) UNIQUE,
  nom_medicament VARCHAR(150) NOT NULL,
  categorie VARCHAR(50),
  prix_achat DECIMAL(10,2) NOT NULL,
  prix_vente DECIMAL(10,2) NOT NULL,
  quantite_stock INT DEFAULT 0,
  seuil_alerte INT DEFAULT 10,
  date_peremption DATE,
  id_fournisseur INT,
  FOREIGN KEY (id_fournisseur) REFERENCES fournisseurs(id_fournisseur) ON DELETE SET NULL
);


CREATE TABLE entrees (
  id_entree INT AUTO_INCREMENT PRIMARY KEY,
  id_medicament INT NOT NULL,
  quantite INT NOT NULL,
  date_entree DATETIME DEFAULT CURRENT_TIMESTAMP,
  id_fournisseur INT,
  FOREIGN KEY (id_medicament) REFERENCES medicaments(id_medicament),
  FOREIGN KEY (id_fournisseur) REFERENCES fournisseurs(id_fournisseur)
);


CREATE TABLE sorties (
  id_sortie INT AUTO_INCREMENT PRIMARY KEY,
  id_medicament INT NOT NULL,
  quantite INT NOT NULL,
  prix_vente DECIMAL(10,2) NOT NULL,
  date_sortie DATETIME DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (id_medicament) REFERENCES medicaments(id_medicament)
);

CREATE TABLE inventaire (
  id_inventaire INT AUTO_INCREMENT PRIMARY KEY,
  id_medicament INT NOT NULL,
  quantite_comptee INT NOT NULL,
  date_comptage DATETIME DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (id_medicament) REFERENCES medicaments(id_medicament) ON DELETE CASCADE
);

CREATE TABLE utilisateurs (
  id_user INT AUTO_INCREMENT PRIMARY KEY,
  nom VARCHAR(100) NOT NULL,
  login VARCHAR(50) UNIQUE NOT NULL,
  mot_de_passe VARCHAR(255) NOT NULL,
  role ENUM('admin','pharmacien') NOT NULL DEFAULT 'pharmacien'
);

ALTER TABLE utilisateurs
  ADD COLUMN IF NOT EXISTS role ENUM('admin','pharmacien') NOT NULL DEFAULT 'pharmacien';


