-- ============================================================
-- Script d'initialisation de la base de données projet_ulif
-- À exécuter dans phpMyAdmin (XAMPP) ou via la ligne de commande
-- ============================================================

CREATE DATABASE IF NOT EXISTS `projet_ulif` DEFAULT CHARACTER SET utf8 COLLATE utf8_general_ci;
USE `projet_ulif`;

-- -----------------------------------------------------------
-- Table `user`
-- -----------------------------------------------------------
CREATE TABLE IF NOT EXISTS `user` (
  `id_user` int(11) NOT NULL AUTO_INCREMENT,
  `nom` varchar(255) DEFAULT NULL,
  `prenom` varchar(255) DEFAULT NULL,
  `email` varchar(255) NOT NULL,
  `telephone` varchar(50) DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `token` varchar(255) DEFAULT NULL,
  `date_inscription` datetime DEFAULT CURRENT_TIMESTAMP,
  `date_fin_abonnement` datetime DEFAULT NULL,
  `statut` tinyint(1) DEFAULT 0,
  `admin` tinyint(1) DEFAULT 0,
  PRIMARY KEY (`id_user`),
  UNIQUE KEY `email` (`email`),
  KEY `token` (`token`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- -----------------------------------------------------------
-- Table `message` (utilisée par l'admin pour les notifications)
-- -----------------------------------------------------------
CREATE TABLE IF NOT EXISTS `message` (
  `id_message` int(11) NOT NULL AUTO_INCREMENT,
  `libelle` varchar(255) DEFAULT NULL,
  `description` text,
  `date_envoi` datetime DEFAULT CURRENT_TIMESTAMP,
  `show_admin` tinyint(1) DEFAULT 1,
  `show_user` tinyint(1) DEFAULT 1,
  `id_user` int(11) DEFAULT NULL,
  `is_read_user` tinyint(1) DEFAULT 0,
  PRIMARY KEY (`id_message`),
  KEY `id_user` (`id_user`),
  CONSTRAINT `message_ibfk_1` FOREIGN KEY (`id_user`) REFERENCES `user` (`id_user`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- -----------------------------------------------------------
-- Table `temoignage`
-- -----------------------------------------------------------
CREATE TABLE IF NOT EXISTS `temoignage` (
  `id_temoignage` int(11) NOT NULL AUTO_INCREMENT,
  `libelle` varchar(255) DEFAULT NULL,
  `description` text,
  `auteur` varchar(255) DEFAULT NULL,
  `date_creation` datetime DEFAULT CURRENT_TIMESTAMP,
  `statut` tinyint(1) DEFAULT 0,
  PRIMARY KEY (`id_temoignage`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- -----------------------------------------------------------
-- Table `categories`
-- -----------------------------------------------------------
CREATE TABLE IF NOT EXISTS `categories` (
  `id_categorie` int(11) NOT NULL AUTO_INCREMENT,
  `libelle` varchar(255) DEFAULT NULL,
  `description` text,
  `date_creation` datetime DEFAULT CURRENT_TIMESTAMP,
  `statut` tinyint(1) DEFAULT 1,
  PRIMARY KEY (`id_categorie`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- -----------------------------------------------------------
-- Table `subscription_reminder`
-- -----------------------------------------------------------
CREATE TABLE IF NOT EXISTS `subscription_reminder` (
  `id_reminder` int(11) NOT NULL AUTO_INCREMENT,
  `id_user` int(11) NOT NULL,
  `date_fin_abonnement` date NOT NULL COMMENT 'Date contractuelle (fin BDD moins periode de grace)',
  `reminder_type` varchar(50) NOT NULL DEFAULT 'renewal_10d',
  `sent_at` datetime NOT NULL,
  `email_sent` tinyint(1) NOT NULL DEFAULT 0,
  `message_sent` tinyint(1) NOT NULL DEFAULT 0,
  PRIMARY KEY (`id_reminder`),
  UNIQUE KEY `unique_user_renewal_reminder` (`id_user`,`date_fin_abonnement`,`reminder_type`),
  KEY `idx_sent_at` (`sent_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- -----------------------------------------------------------
-- Table `article`
-- -----------------------------------------------------------
CREATE TABLE IF NOT EXISTS `article` (
  `id_article` int(11) NOT NULL AUTO_INCREMENT,
  `titre` varchar(255) DEFAULT NULL,
  `contenu` text,
  `date_publication` datetime DEFAULT CURRENT_TIMESTAMP,
  `statut` tinyint(1) DEFAULT 0,
  PRIMARY KEY (`id_article`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- Table pour les plans d'abonnement
CREATE TABLE IF NOT EXISTS `plan` (
  `id_plan` int(11) NOT NULL AUTO_INCREMENT,
  `libelle` varchar(255) DEFAULT NULL,
  `description` text,
  `prix` decimal(10,2) DEFAULT 0.00,
  `duree_jours` int(11) DEFAULT 30,
  `duree_mois` int(11) DEFAULT 12,
  `devise` varchar(10) DEFAULT 'XAF',
  `commission_percentage` decimal(5,2) DEFAULT 0.00,
  `statut` tinyint(1) DEFAULT 1,
  PRIMARY KEY (`id_plan`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- -----------------------------------------------------------
-- Table `config` (paramètres généraux du site)
-- -----------------------------------------------------------
CREATE TABLE IF NOT EXISTS `config` (
  `id_config` int(11) NOT NULL AUTO_INCREMENT,
  `nom_site` varchar(255) DEFAULT 'ulif.app',
  `email_pro` varchar(255) DEFAULT 'training@ulif.app',
  `telephone` varchar(50) DEFAULT '(+237) 690 462 829',
  `adresse` varchar(255) DEFAULT 'Emombo 2e, dernier étage au-dessus de la boulangerie Kelvis — Yaoundé, Cameroun',
  `description` text,
  `logo` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id_config`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- -----------------------------------------------------------
-- Insertion des données de configuration par défaut
-- -----------------------------------------------------------
INSERT INTO `config` (`id_config`, `nom_site`, `email_pro`, `telephone`, `adresse`, `description`, `logo`) VALUES
(1, 'ulif.app', 'training@ulif.app', '(+237) 690 462 829', 'Emombo 2e, dernier étage au-dessus de la boulangerie Kelvis — Yaoundé, Cameroun', 'Liberté financière pour tous', NULL)
ON DUPLICATE KEY UPDATE `id_config` = `id_config`;
