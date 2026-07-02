-- ============================================================
-- config/setup.sql
-- Système de facturation et gestion de stock
-- Boutique de pièces détachées automobiles
-- ============================================================

CREATE DATABASE IF NOT EXISTS gestion_stock_facturation CHARACTER SET utf8 COLLATE utf8_general_ci;

USE gestion_stock_facturation;

-- ------------------------------------------------------------
-- Catégories de pièces
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS categories (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    nom         VARCHAR(100) NOT NULL UNIQUE,
    created_at  DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- ------------------------------------------------------------
-- Produits (pièces détachées)
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS produits (
    id              INT AUTO_INCREMENT PRIMARY KEY,
    reference       VARCHAR(50)   NOT NULL UNIQUE,
    designation     VARCHAR(255)  NOT NULL,
    categorie_id    INT           DEFAULT NULL,
    unite           VARCHAR(20)   NOT NULL DEFAULT 'unité',
    prix_achat      DECIMAL(12,2) NOT NULL DEFAULT 0,
    prix_vente      DECIMAL(12,2) NOT NULL DEFAULT 0,
    quantite_stock  INT           NOT NULL DEFAULT 0,
    seuil_alerte    INT           NOT NULL DEFAULT 5,
    created_at      DATETIME      DEFAULT CURRENT_TIMESTAMP,
    updated_at      DATETIME      DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (categorie_id) REFERENCES categories(id) ON DELETE SET NULL
);

-- ------------------------------------------------------------
-- Clients
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS clients (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    nom         VARCHAR(150) NOT NULL,
    telephone   VARCHAR(30),
    email       VARCHAR(150),
    adresse     VARCHAR(255),
    nif         VARCHAR(50),
    created_at  DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- ------------------------------------------------------------
-- Documents commerciaux (proforma & facture regroupés)
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS documents (
    id                    INT AUTO_INCREMENT PRIMARY KEY,
    type                  VARCHAR(10)  NOT NULL,              -- 'proforma' ou 'facture'
    numero                VARCHAR(30)  NOT NULL UNIQUE,        -- ex: 0109/26
    client_id             INT          NOT NULL,
    date_document         DATE         NOT NULL,
    statut                VARCHAR(20)  NOT NULL DEFAULT 'brouillon', -- brouillon, validee, payee, annulee
    remise                DECIMAL(12,2) NOT NULL DEFAULT 0,
    total_ht              DECIMAL(14,2) NOT NULL DEFAULT 0,
    total_ttc             DECIMAL(14,2) NOT NULL DEFAULT 0,
    notes                 TEXT,
    document_origine_id   INT DEFAULT NULL,                    -- facture générée depuis une proforma
    created_at            DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at            DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (client_id) REFERENCES clients(id),
    FOREIGN KEY (document_origine_id) REFERENCES documents(id) ON DELETE SET NULL
);

-- ------------------------------------------------------------
-- Lignes de documents (produits vendus sur chaque proforma/facture)
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS document_lignes (
    id              INT AUTO_INCREMENT PRIMARY KEY,
    document_id     INT NOT NULL,
    produit_id      INT DEFAULT NULL,
    designation     VARCHAR(255) NOT NULL,
    quantite        INT NOT NULL,
    prix_unitaire   DECIMAL(12,2) NOT NULL,
    total_ligne     DECIMAL(14,2) NOT NULL,
    FOREIGN KEY (document_id) REFERENCES documents(id) ON DELETE CASCADE,
    FOREIGN KEY (produit_id) REFERENCES produits(id) ON DELETE SET NULL
);

-- ------------------------------------------------------------
-- Mouvements de stock (entrées / sorties, historique)
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS mouvements_stock (
    id            INT AUTO_INCREMENT PRIMARY KEY,
    produit_id    INT NOT NULL,
    type          VARCHAR(10) NOT NULL,        -- entree ou sortie
    quantite      INT NOT NULL,
    motif         VARCHAR(255),
    document_id   INT DEFAULT NULL,
    created_at    DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (produit_id) REFERENCES produits(id) ON DELETE CASCADE,
    FOREIGN KEY (document_id) REFERENCES documents(id) ON DELETE SET NULL
);

-- ============================================================
-- Données de test
-- ============================================================

INSERT INTO categories (nom) VALUES
('Freinage'), ('Moteur'), ('Suspension'), ('Carrosserie'), ('Électricité');

INSERT INTO produits (reference, designation, categorie_id, unite, prix_achat, prix_vente, quantite_stock, seuil_alerte) VALUES
('CR0067', 'Disque de frein avant',          1, 'unité', 9500,  13000, 42, 10),
('CR0068', 'Plaquettes de frein arrière',    1, 'jeu',   6000,   9500, 30, 8),
('MT0012', 'Filtre à huile moteur',          2, 'unité', 1500,   2500, 60, 15),
('MT0045', 'Courroie de distribution',       2, 'unité', 8000,  12500, 15, 5),
('SP0021', 'Amortisseur avant',              3, 'unité', 15000, 21000, 20, 6),
('CA0033', 'Rétroviseur latéral droit',      4, 'unité', 7000,  11000, 12, 4),
('EL0010', 'Batterie 12V 60Ah',              5, 'unité', 28000, 38000,  8, 3);

INSERT INTO clients (nom, telephone, email, adresse, nif) VALUES
('DXI', '+225 01 02 03 04 05', 'contact@dxi.ci', 'Abidjan, Côte d''Ivoire', 'CI-DXI-2026'),
('Garage Koffi & Fils', '+225 07 11 22 33 44', 'garagekoffi@email.com', 'Yopougon, Abidjan', NULL);

-- Exemple de proforma correspondant au modèle fourni par la boutique
INSERT INTO documents (type, numero, client_id, date_document, statut, remise, total_ht, total_ttc, notes) VALUES
('proforma', '0109/26', 1, '2026-06-09', 'validee', 0, 1300000, 1300000, NULL);

INSERT INTO document_lignes (document_id, produit_id, designation, quantite, prix_unitaire, total_ligne) VALUES
(1, 1, 'CR0067', 100, 13000, 1300000);
