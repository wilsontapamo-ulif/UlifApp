-- Mise à jour optionnelle du branding vers ulif.app (minuscules) en base de données
-- À exécuter manuellement sur la base de production si nécessaire.

UPDATE message
SET libelle = REPLACE(REPLACE(REPLACE(REPLACE(libelle, 'ULiF.APP', 'ulif.app'), 'ULiF.app', 'ulif.app'), 'ULiF.', 'ulif.app'), 'ULiF ', 'ulif.app '),
    description = REPLACE(REPLACE(REPLACE(REPLACE(description, 'ULiF.APP', 'ulif.app'), 'ULiF.app', 'ulif.app'), 'ULiF.', 'ulif.app'), 'ULiF ', 'ulif.app ')
WHERE libelle LIKE '%ULiF%' OR description LIKE '%ULiF%'
   OR libelle LIKE '%ulif.app%' OR description LIKE '%ulif.app%';

UPDATE temoignage
SET libelle = REPLACE(REPLACE(REPLACE(REPLACE(libelle, 'ULiF.APP', 'ulif.app'), 'ULiF.app', 'ulif.app'), 'ULiF.', 'ulif.app'), 'ULiF ', 'ulif.app '),
    description = REPLACE(REPLACE(REPLACE(REPLACE(description, 'ULiF.APP', 'ulif.app'), 'ULiF.app', 'ulif.app'), 'ULiF.', 'ulif.app'), 'ULiF ', 'ulif.app ')
WHERE libelle LIKE '%ULiF%' OR description LIKE '%ULiF%'
   OR libelle LIKE '%ulif.app%' OR description LIKE '%ulif.app%';

-- Colonnes optionnelles pour les traductions EN (si vous souhaitez gérer le bilingue en admin)
-- ALTER TABLE message ADD COLUMN libelle_en TEXT NULL AFTER libelle;
-- ALTER TABLE message ADD COLUMN description_en TEXT NULL AFTER description;
-- ALTER TABLE temoignage ADD COLUMN libelle_en VARCHAR(255) NULL AFTER libelle;
-- ALTER TABLE temoignage ADD COLUMN description_en TEXT NULL AFTER description;
