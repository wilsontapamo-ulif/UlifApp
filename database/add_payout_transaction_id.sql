-- Ajout des colonnes pour le suivi des paiements de commission automatique par CamPay
ALTER TABLE `affiliation`
ADD COLUMN `campay_payout_reference` VARCHAR(255) NULL COMMENT 'Référence du retrait retournée par CamPay',
ADD COLUMN `payout_transaction_id` VARCHAR(255) NULL COMMENT 'ID de la transaction de décaissement CamPay pour rapprochement comptable';
