-- Mise à jour optionnelle du branding vers ulif.app (minuscules) en base de données
-- À exécuter manuellement sur la base de production si nécessaire.

UPDATE config
SET nom_site = 'ulif.app'
WHERE nom_site IN ('ULIF', 'ULiF', 'Ulif', 'ULIF.APP', 'ULiF.APP', 'ULiF.app', 'Ulif.app')
   OR nom_site LIKE '%ULIF%'
   OR nom_site LIKE '%ULiF%'
   OR nom_site LIKE '%Ulif%';

UPDATE message
SET libelle = REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(
        libelle,
        'ULIF.APP', 'ulif.app'), 'ULiF.APP', 'ulif.app'), 'ULiF.app', 'ulif.app'), 'Ulif.app', 'ulif.app'),
        'ULIF ', 'ulif.app '), 'ULiF ', 'ulif.app '), 'Ulif ', 'ulif.app '), 'ULiF.', 'ulif.app'),
    description = REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(
        description,
        'ULIF.APP', 'ulif.app'), 'ULiF.APP', 'ulif.app'), 'ULiF.app', 'ulif.app'), 'Ulif.app', 'ulif.app'),
        'ULIF ', 'ulif.app '), 'ULiF ', 'ulif.app '), 'Ulif ', 'ulif.app '), 'ULiF.', 'ulif.app')
WHERE libelle LIKE '%ULIF%' OR description LIKE '%ULIF%'
   OR libelle LIKE '%ULiF%' OR description LIKE '%ULiF%'
   OR libelle LIKE '%Ulif%' OR description LIKE '%Ulif%'
   OR libelle LIKE '%ulif.app%' OR description LIKE '%ulif.app%';

UPDATE temoignage
SET libelle = REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(
        libelle,
        'ULIF.APP', 'ulif.app'), 'ULiF.APP', 'ulif.app'), 'ULiF.app', 'ulif.app'), 'Ulif.app', 'ulif.app'),
        'ULIF ', 'ulif.app '), 'ULiF ', 'ulif.app '), 'Ulif ', 'ulif.app '), 'ULiF.', 'ulif.app'),
    description = REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(
        description,
        'ULIF.APP', 'ulif.app'), 'ULiF.APP', 'ulif.app'), 'ULiF.app', 'ulif.app'), 'Ulif.app', 'ulif.app'),
        'ULIF ', 'ulif.app '), 'ULiF ', 'ulif.app '), 'Ulif ', 'ulif.app '), 'ULiF.', 'ulif.app')
WHERE libelle LIKE '%ULIF%' OR description LIKE '%ULIF%'
   OR libelle LIKE '%ULiF%' OR description LIKE '%ULiF%'
   OR libelle LIKE '%Ulif%' OR description LIKE '%Ulif%'
   OR libelle LIKE '%ulif.app%' OR description LIKE '%ulif.app%';

-- Colonnes optionnelles pour les traductions EN (si vous souhaitez gérer le bilingue en admin)
-- ALTER TABLE message ADD COLUMN libelle_en TEXT NULL AFTER libelle;
-- ALTER TABLE message ADD COLUMN description_en TEXT NULL AFTER description;
-- ALTER TABLE temoignage ADD COLUMN libelle_en VARCHAR(255) NULL AFTER libelle;
-- ALTER TABLE temoignage ADD COLUMN description_en TEXT NULL AFTER description;
