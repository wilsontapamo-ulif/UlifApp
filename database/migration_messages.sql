-- Migration pour corriger les problèmes de la table message
-- 1. Ajouter les colonnes manquantes (is_archived, is_deleted)
-- 2. S'assurer que id_user accepte NULL pour les messages globaux

-- Ajout de la colonne is_archived si elle n'existe pas--

ALTER TABLE `message`
    ADD COLUMN IF NOT EXISTS `is_archived` TINYINT(1) NOT NULL DEFAULT 0 AFTER `is_read_user`;

-- Ajout de la colonne is_deleted si elle n'existe pas
ALTER TABLE `message`
    ADD COLUMN IF NOT EXISTS `is_deleted` TINYINT(1) NOT NULL DEFAULT 0 AFTER `is_archived`;

-- S'assurer que id_user accepte bien NULL (pour les messages globaux)
ALTER TABLE `message`
    MODIFY COLUMN `id_user` int(11) DEFAULT NULL;