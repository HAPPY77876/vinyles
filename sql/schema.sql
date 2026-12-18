-- =============================================================
-- Vinyland · SAE 301
-- sql/schema.sql : création des 12 tables (cahier technique, 6.3)
-- MariaDB / MySQL · InnoDB · utf8mb4
-- À importer dans la base « vinyles », avant seed.sql
-- =============================================================

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

-- On repart de zéro à chaque import (ordre inverse des dépendances)
DROP TABLE IF EXISTS evenement;
DROP TABLE IF EXISTS visite;
DROP TABLE IF EXISTS contribution;
DROP TABLE IF EXISTS like_piste;
DROP TABLE IF EXISTS note;
DROP TABLE IF EXISTS bac_album;
DROP TABLE IF EXISTS utilisateur;
DROP TABLE IF EXISTS piste;
DROP TABLE IF EXISTS album;
DROP TABLE IF EXISTS artiste;
DROP TABLE IF EXISTS humeur;
DROP TABLE IF EXISTS porte;

SET FOREIGN_KEY_CHECKS = 1;

-- -------------------------------------------------------------
-- CATALOGUE
-- -------------------------------------------------------------

-- Une porte = une pièce = un genre (Pop, Rock, Électro, Rap)
CREATE TABLE porte (
    id               INT UNSIGNED     NOT NULL AUTO_INCREMENT,
    nom              VARCHAR(50)      NOT NULL,
    slug             VARCHAR(50)      NOT NULL,
    description      TEXT             NULL,
    couleur          CHAR(7)          NOT NULL,                 -- ex. #EB1F72
    image_decor      VARCHAR(255)     NULL,                     -- chemin du décor SVG
    ordre            TINYINT UNSIGNED NOT NULL DEFAULT 0,
    publiee          BOOLEAN          NOT NULL DEFAULT FALSE,
    porte_voisine_id INT UNSIGNED     NULL,                     -- RG09 (jamais elle-même : vérifié dans PorteRepository)
    PRIMARY KEY (id),
    UNIQUE KEY uq_porte_nom (nom),
    UNIQUE KEY uq_porte_slug (slug),
    CONSTRAINT fk_porte_voisine
        FOREIGN KEY (porte_voisine_id) REFERENCES porte (id)
        ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

-- Les 4 humeurs du comptoir (fixes) et la porte conseillée dans le hall
CREATE TABLE humeur (
    id                  INT UNSIGNED NOT NULL AUTO_INCREMENT,
    libelle             VARCHAR(30)  NOT NULL,
    porte_conseillee_id INT UNSIGNED NULL,                      -- F03, A3
    PRIMARY KEY (id),
    UNIQUE KEY uq_humeur_libelle (libelle),
    CONSTRAINT fk_humeur_porte_conseillee
        FOREIGN KEY (porte_conseillee_id) REFERENCES porte (id)
        ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

-- Un artiste = un bac (de 1 à 5) dans une porte
CREATE TABLE artiste (
    id         INT UNSIGNED     NOT NULL AUTO_INCREMENT,
    porte_id   INT UNSIGNED     NOT NULL,
    nom        VARCHAR(100)     NOT NULL,
    biographie TEXT             NULL,                           -- affichée en mode Curieux (RG06)
    numero_bac TINYINT UNSIGNED NOT NULL,
    source     VARCHAR(255)     NULL,                           -- CF1
    PRIMARY KEY (id),
    UNIQUE KEY uq_artiste_bac (porte_id, numero_bac),           -- un artiste par bac
    CONSTRAINT ck_artiste_numero_bac CHECK (numero_bac BETWEEN 1 AND 5),  -- RG02
    CONSTRAINT fk_artiste_porte
        FOREIGN KEY (porte_id) REFERENCES porte (id)
        ON DELETE RESTRICT ON UPDATE CASCADE                    -- RG16
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

-- Un album = un disque (45 tours) d'un artiste, avec une seule humeur
CREATE TABLE album (
    id           INT UNSIGNED      NOT NULL AUTO_INCREMENT,
    artiste_id   INT UNSIGNED      NOT NULL,
    titre        VARCHAR(150)      NOT NULL,
    annee        SMALLINT UNSIGNED NOT NULL,
    pochette_url VARCHAR(255)      NULL,                        -- pochette Spotify, jamais copiée (CF1)
    histoire     TEXT              NULL,                        -- affichée en mode Curieux (RG06)
    spotify_id   VARCHAR(30)       NULL,
    humeur_id    INT UNSIGNED      NOT NULL,                    -- RG04 : une seule humeur
    publie       BOOLEAN           NOT NULL DEFAULT FALSE,      -- RG15
    date_ajout   DATETIME          NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    CONSTRAINT fk_album_artiste
        FOREIGN KEY (artiste_id) REFERENCES artiste (id)
        ON DELETE RESTRICT ON UPDATE CASCADE,                   -- RG03, RG16
    CONSTRAINT fk_album_humeur
        FOREIGN KEY (humeur_id) REFERENCES humeur (id)
        ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

-- La piste = le morceau gravé sur le disque (une seule par 45 tours)
CREATE TABLE piste (
    id         INT UNSIGNED      NOT NULL AUTO_INCREMENT,
    album_id   INT UNSIGNED      NOT NULL,
    numero     TINYINT UNSIGNED  NOT NULL DEFAULT 1,
    titre      VARCHAR(150)      NOT NULL,
    duree_s    SMALLINT UNSIGNED NULL,
    spotify_id VARCHAR(30)       NULL,                          -- lecteur et playlist (B08)
    PRIMARY KEY (id),
    CONSTRAINT fk_piste_album
        FOREIGN KEY (album_id) REFERENCES album (id)
        ON DELETE CASCADE ON UPDATE CASCADE                     -- supprimée avec l'album
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

-- -------------------------------------------------------------
-- MEMBRES ET PARTICIPATION
-- -------------------------------------------------------------

CREATE TABLE utilisateur (
    id                 INT UNSIGNED                NOT NULL AUTO_INCREMENT,
    pseudo             VARCHAR(20)                 NOT NULL,
    email              VARCHAR(255)                NOT NULL,
    mot_de_passe_hash  VARCHAR(255)                NOT NULL,    -- password_hash(), jamais en clair (C7)
    role               ENUM('membre', 'admin')     NOT NULL DEFAULT 'membre',
    mode_prefere       ENUM('ecoute', 'curieux')   NULL,        -- « Je connais la maison » (F02)
    humeur_preferee_id INT UNSIGNED                NULL,
    temps_prefere      ENUM('rapide', 'flanerie')  NULL,
    date_inscription   DATETIME                    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    echecs_connexion   TINYINT UNSIGNED            NOT NULL DEFAULT 0,  -- C7 : 5 échecs
    bloque_jusqu_a     DATETIME                    NULL,                -- C7 : blocage 15 min
    PRIMARY KEY (id),
    UNIQUE KEY uq_utilisateur_pseudo (pseudo),
    UNIQUE KEY uq_utilisateur_email (email),
    CONSTRAINT fk_utilisateur_humeur_preferee
        FOREIGN KEY (humeur_preferee_id) REFERENCES humeur (id)
        ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

-- Mon bac : un album une seule fois par bac (RG10), réservé aux membres
CREATE TABLE bac_album (
    utilisateur_id INT UNSIGNED NOT NULL,
    album_id       INT UNSIGNED NOT NULL,
    date_ajout     DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (utilisateur_id, album_id),
    CONSTRAINT fk_bac_utilisateur
        FOREIGN KEY (utilisateur_id) REFERENCES utilisateur (id)
        ON DELETE CASCADE ON UPDATE CASCADE,                    -- CF5
    CONSTRAINT fk_bac_album
        FOREIGN KEY (album_id) REFERENCES album (id)
        ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

-- Une note de 1 à 5 par membre et par album (RG11)
CREATE TABLE note (
    utilisateur_id INT UNSIGNED     NOT NULL,
    album_id       INT UNSIGNED     NOT NULL,
    valeur         TINYINT UNSIGNED NOT NULL,
    date_note      DATETIME         NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (utilisateur_id, album_id),
    CONSTRAINT ck_note_valeur CHECK (valeur BETWEEN 1 AND 5),
    CONSTRAINT fk_note_utilisateur
        FOREIGN KEY (utilisateur_id) REFERENCES utilisateur (id)
        ON DELETE CASCADE ON UPDATE CASCADE,                    -- CF5
    CONSTRAINT fk_note_album
        FOREIGN KEY (album_id) REFERENCES album (id)
        ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

-- Un like par membre et par titre (RG20)
CREATE TABLE like_piste (
    utilisateur_id INT UNSIGNED NOT NULL,
    piste_id       INT UNSIGNED NOT NULL,
    date_like      DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (utilisateur_id, piste_id),
    CONSTRAINT fk_like_utilisateur
        FOREIGN KEY (utilisateur_id) REFERENCES utilisateur (id)
        ON DELETE CASCADE ON UPDATE CASCADE,                    -- CF5
    CONSTRAINT fk_like_piste
        FOREIGN KEY (piste_id) REFERENCES piste (id)
        ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

-- Avis et souvenirs, modérés par l'admin (CF4, RG12, RG13)
CREATE TABLE contribution (
    id              INT UNSIGNED                              NOT NULL AUTO_INCREMENT,
    utilisateur_id  INT UNSIGNED                              NOT NULL,   -- l'auteur
    album_id        INT UNSIGNED                              NOT NULL,
    type            ENUM('avis', 'souvenir')                  NOT NULL,
    texte           VARCHAR(500)                              NOT NULL,
    statut          ENUM('en_attente', 'validee', 'refusee')  NOT NULL DEFAULT 'en_attente',
    motif_refus     VARCHAR(255)                              NULL,
    date_creation   DATETIME                                  NOT NULL DEFAULT CURRENT_TIMESTAMP,
    date_moderation DATETIME                                  NULL,
    moderateur_id   INT UNSIGNED                              NULL,
    PRIMARY KEY (id),
    KEY idx_contribution_statut (statut),
    CONSTRAINT ck_contribution_texte CHECK (CHAR_LENGTH(texte) BETWEEN 10 AND 500),   -- RG12
    CONSTRAINT ck_contribution_motif CHECK (statut <> 'refusee' OR motif_refus IS NOT NULL),  -- RG13
    CONSTRAINT fk_contribution_auteur
        FOREIGN KEY (utilisateur_id) REFERENCES utilisateur (id)
        ON DELETE CASCADE ON UPDATE CASCADE,                    -- CF5
    CONSTRAINT fk_contribution_album
        FOREIGN KEY (album_id) REFERENCES album (id)
        ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT fk_contribution_moderateur
        FOREIGN KEY (moderateur_id) REFERENCES utilisateur (id)
        ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

-- -------------------------------------------------------------
-- VISITES (anonymes : aucun lien vers utilisateur, CF5)
-- -------------------------------------------------------------

CREATE TABLE visite (
    id        INT UNSIGNED               NOT NULL AUTO_INCREMENT,
    jeton     CHAR(32)                   NOT NULL,              -- bin2hex(random_bytes(16))
    mode      ENUM('ecoute', 'curieux')  NOT NULL,
    humeur_id INT UNSIGNED               NOT NULL,
    temps     ENUM('rapide', 'flanerie') NOT NULL,
    debut     DATETIME                   NOT NULL DEFAULT CURRENT_TIMESTAMP,
    fin       DATETIME                   NULL,
    PRIMARY KEY (id),
    UNIQUE KEY uq_visite_jeton (jeton),
    CONSTRAINT fk_visite_humeur
        FOREIGN KEY (humeur_id) REFERENCES humeur (id)
        ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

-- Le journal de la visite : entrées en pièce et écoutes (RG18)
CREATE TABLE evenement (
    id         INT UNSIGNED                  NOT NULL AUTO_INCREMENT,
    visite_id  INT UNSIGNED                  NOT NULL,
    type       ENUM('entree_piece', 'ecoute') NOT NULL,
    porte_id   INT UNSIGNED                  NULL,              -- rempli pour une entrée en pièce
    album_id   INT UNSIGNED                  NULL,              -- rempli pour une écoute
    date_heure DATETIME                      NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    -- La cohérence type / porte_id / album_id est vérifiée dans EvenementRepository :
    -- MariaDB refuse un CHECK sur une colonne de clé étrangère en ON DELETE CASCADE.
    CONSTRAINT fk_evenement_visite
        FOREIGN KEY (visite_id) REFERENCES visite (id)
        ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT fk_evenement_porte
        FOREIGN KEY (porte_id) REFERENCES porte (id)
        ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT fk_evenement_album
        FOREIGN KEY (album_id) REFERENCES album (id)
        ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;
