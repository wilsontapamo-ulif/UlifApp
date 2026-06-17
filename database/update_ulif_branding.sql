-- Mise à jour optionnelle du branding ULiF -> ULiF.app en base de données
-- À exécuter manuellement sur la base de production si nécessaire.

UPDATE message
SET libelle = REPLACE(REPLACE(libelle, 'ULiF.', 'ULiF.app'), 'ULiF ', 'ULiF.app '),
    description = REPLACE(REPLACE(description, 'ULiF.', 'ULiF.app'), 'ULiF ', 'ULiF.app ')
WHERE libelle LIKE '%ULiF%' OR description LIKE '%ULiF%';

UPDATE temoignage
SET libelle = REPLACE(REPLACE(libelle, 'ULiF.', 'ULiF.app'), 'ULiF ', 'ULiF.app '),
    description = REPLACE(REPLACE(description, 'ULiF.', 'ULiF.app'), 'ULiF ', 'ULiF.app ')
WHERE libelle LIKE '%ULiF%' OR description LIKE '%ULiF%';

-- Colonnes optionnelles pour les traductions EN (si vous souhaitez gérer le bilingue en admin)
-- ALTER TABLE message ADD COLUMN libelle_en TEXT NULL AFTER libelle;
-- ALTER TABLE message ADD COLUMN description_en TEXT NULL AFTER description;
-- ALTER TABLE temoignage ADD COLUMN libelle_en VARCHAR(255) NULL AFTER libelle;
-- ALTER TABLE temoignage ADD COLUMN description_en TEXT NULL AFTER description;
