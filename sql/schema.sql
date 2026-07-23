-- ============================================================
--  Eau-Niger3 — Schéma de base de données
--  Gestion et facturation de l'eau (Niger, FCFA)
-- ============================================================

SET NAMES utf8mb4;
SET time_zone = '+01:00';

CREATE DATABASE IF NOT EXISTS eau_niger3
    CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE eau_niger3;

-- ------------------------------------------------------------
--  Utilisateurs de l'application
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS utilisateurs (
    id            INT AUTO_INCREMENT PRIMARY KEY,
    nom           VARCHAR(120)  NOT NULL,
    login         VARCHAR(60)   NOT NULL UNIQUE,
    mot_de_passe  VARCHAR(255)  NOT NULL,
    role          ENUM('admin','agent','caissier') NOT NULL DEFAULT 'agent',
    actif         TINYINT(1)    NOT NULL DEFAULT 1,
    cree_le       TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
--  Grille tarifaire (prix du m³ par tranche de consommation)
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS tarifs (
    id            INT AUTO_INCREMENT PRIMARY KEY,
    libelle       VARCHAR(80)   NOT NULL,
    tranche_min   INT           NOT NULL DEFAULT 0,   -- m³
    tranche_max   INT           NULL,                  -- m³, NULL = illimité
    prix_m3       DECIMAL(10,2) NOT NULL,              -- FCFA / m³
    actif         TINYINT(1)    NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
--  Abonnés (clients du service d'eau)
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS abonnes (
    id            INT AUTO_INCREMENT PRIMARY KEY,
    code          VARCHAR(30)   NOT NULL UNIQUE,       -- code abonné
    nom           VARCHAR(160)  NOT NULL,
    telephone     VARCHAR(30)   NULL,
    quartier      VARCHAR(120)  NULL,
    adresse       VARCHAR(255)  NULL,
    actif         TINYINT(1)    NOT NULL DEFAULT 1,
    cree_le       TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
--  Compteurs rattachés aux abonnés
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS compteurs (
    id            INT AUTO_INCREMENT PRIMARY KEY,
    abonne_id     INT           NOT NULL,
    numero        VARCHAR(50)   NOT NULL UNIQUE,
    index_initial INT           NOT NULL DEFAULT 0,
    actif         TINYINT(1)    NOT NULL DEFAULT 1,
    pose_le       DATE          NULL,
    CONSTRAINT fk_compteur_abonne FOREIGN KEY (abonne_id)
        REFERENCES abonnes(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
--  Relevés d'index → consommation (m³)
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS releves (
    id             INT AUTO_INCREMENT PRIMARY KEY,
    compteur_id    INT           NOT NULL,
    periode        CHAR(7)       NOT NULL,             -- 'AAAA-MM'
    index_ancien   INT           NOT NULL,
    index_nouveau  INT           NOT NULL,
    consommation   INT AS (GREATEST(index_nouveau - index_ancien, 0)) STORED,
    releve_le      DATE          NOT NULL,
    agent_id       INT           NULL,
    CONSTRAINT fk_releve_compteur FOREIGN KEY (compteur_id)
        REFERENCES compteurs(id) ON DELETE CASCADE,
    CONSTRAINT fk_releve_agent FOREIGN KEY (agent_id)
        REFERENCES utilisateurs(id) ON DELETE SET NULL,
    UNIQUE KEY uniq_releve (compteur_id, periode)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
--  Factures
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS factures (
    id             INT AUTO_INCREMENT PRIMARY KEY,
    numero         VARCHAR(30)   NOT NULL UNIQUE,
    releve_id      INT           NOT NULL,
    abonne_id      INT           NOT NULL,
    periode        CHAR(7)       NOT NULL,
    consommation   INT           NOT NULL,             -- m³ facturés
    montant        DECIMAL(12,2) NOT NULL,             -- FCFA
    statut         ENUM('impayee','payee','annulee') NOT NULL DEFAULT 'impayee',
    emise_le       DATE          NOT NULL,
    echeance_le    DATE          NULL,
    CONSTRAINT fk_facture_releve FOREIGN KEY (releve_id)
        REFERENCES releves(id) ON DELETE CASCADE,
    CONSTRAINT fk_facture_abonne FOREIGN KEY (abonne_id)
        REFERENCES abonnes(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
--  Paiements
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS paiements (
    id             INT AUTO_INCREMENT PRIMARY KEY,
    facture_id     INT           NOT NULL,
    montant        DECIMAL(12,2) NOT NULL,
    mode           ENUM('especes','mobile_money','virement') NOT NULL DEFAULT 'especes',
    reference      VARCHAR(80)   NULL,
    encaisse_le    DATE          NOT NULL,
    caissier_id    INT           NULL,
    CONSTRAINT fk_paiement_facture FOREIGN KEY (facture_id)
        REFERENCES factures(id) ON DELETE CASCADE,
    CONSTRAINT fk_paiement_caissier FOREIGN KEY (caissier_id)
        REFERENCES utilisateurs(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
--  Données de démonstration
-- ============================================================

-- Mot de passe : admin123
INSERT INTO utilisateurs (nom, login, mot_de_passe, role) VALUES
('Administrateur', 'admin',
 '$2y$12$SP9EYnE0UPOtI2deQc4Tg.dsBTLezbIATQP.Ff2TTNS5/uW.5VAcC', 'admin')
ON DUPLICATE KEY UPDATE nom = VALUES(nom);

INSERT INTO tarifs (libelle, tranche_min, tranche_max, prix_m3) VALUES
('Tranche sociale (0-10 m³)',   0, 10,  188.00),
('Tranche normale (11-40 m³)', 11, 40,  309.00),
('Tranche élevée (>40 m³)',    41, NULL, 515.00);
