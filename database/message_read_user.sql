-- Colonne pour les badges « messages non lus » dans l'espace utilisateur.
-- Requise pour les notifications in-app des rappels de renouvellement (cron).
-- A executer une fois avant activation du cron.
ALTER TABLE `message`
    ADD COLUMN `is_read_user` TINYINT(1) NOT NULL DEFAULT 0 AFTER `show_user`;

-- Messages existants : consideres comme deja consultes
UPDATE `message` SET `is_read_user` = 1;
