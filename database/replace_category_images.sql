-- =============================================================================
-- Remplacement des images de catégories (accueil — carrousel)
-- =============================================================================
-- Prérequis côté serveur :
--   1. Déposer les fichiers dans : uploads/categories/
--        - epargne.jpg
--        - communication.jpg
--        - investissement.jpg
--        - entrepreneuriat.jpg
--        - dev_personnel.jpg
--   2. Vérifier qu'une URL s'ouvre bien, ex. :
--        https://dev.ulif.app/uploads/categories/epargne.jpg
--   3. Exécuter CE script (phpMyAdmin / MySQL), sans édition manuelle.
--   4. Tester l'accueil, puis supprimer les anciens cat*.jpg si OK.
--
-- Domaine utilisé = https://dev.ulif.app (comme les URL actuelles en BDD).
-- En production (ulif.app), remplacer le préfixe BASE ci-dessous avant exécution.
-- =============================================================================

-- Aperçu AVANT
SELECT id_cat, libelle_cat, img_cat, img_cat_min
FROM categorie
WHERE deleted = 0
ORDER BY id_cat;

-- Épargne
UPDATE categorie
SET
  img_cat = 'https://dev.ulif.app/uploads/categories/epargne.jpg',
  img_cat_min = 'https://dev.ulif.app/uploads/categories/epargne.jpg'
WHERE id_cat = 1;

-- Communication
UPDATE categorie
SET
  img_cat = 'https://dev.ulif.app/uploads/categories/communication.jpg',
  img_cat_min = 'https://dev.ulif.app/uploads/categories/communication.jpg'
WHERE id_cat = 2;

-- Investissement
UPDATE categorie
SET
  img_cat = 'https://dev.ulif.app/uploads/categories/investissement.jpg',
  img_cat_min = 'https://dev.ulif.app/uploads/categories/investissement.jpg'
WHERE id_cat = 3;

-- Entrepreneuriat
UPDATE categorie
SET
  img_cat = 'https://dev.ulif.app/uploads/categories/entrepreneuriat.jpg',
  img_cat_min = 'https://dev.ulif.app/uploads/categories/entrepreneuriat.jpg'
WHERE id_cat = 4;

-- Développement personnel
UPDATE categorie
SET
  img_cat = 'https://dev.ulif.app/uploads/categories/dev_personnel.jpg',
  img_cat_min = 'https://dev.ulif.app/uploads/categories/dev_personnel.jpg'
WHERE id_cat = 5;

-- Aperçu APRÈS
SELECT id_cat, libelle_cat, img_cat, img_cat_min
FROM categorie
WHERE deleted = 0
ORDER BY id_cat;
