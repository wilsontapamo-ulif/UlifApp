-- Rend les champs de profil avances optionnels a l'inscription.
-- A executer sur la base MySQL avant de publier le formulaire simplifie.

ALTER TABLE `user`
    MODIFY `date_naissance` DATE NULL DEFAULT NULL,
    MODIFY `pays` VARCHAR(255) NULL DEFAULT NULL,
    MODIFY `sexe` VARCHAR(10) NULL DEFAULT NULL,
    MODIFY `profession` VARCHAR(255) NULL DEFAULT NULL;

UPDATE `user`
SET `date_naissance` = NULL
WHERE `date_naissance` = '0000-00-00';

UPDATE `user`
SET `pays` = NULL
WHERE `pays` = '';

UPDATE `user`
SET `sexe` = NULL
WHERE `sexe` = '';

UPDATE `user`
SET `profession` = NULL
WHERE `profession` = '';
