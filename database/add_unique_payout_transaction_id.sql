-- Empêche deux callbacks CamPay concurrents de créer deux commissions
-- pour un même paiement. À exécuter après add_payout_transaction_id.sql.
ALTER TABLE `affiliation`
ADD UNIQUE KEY `uniq_affiliation_payout_transaction_id` (`payout_transaction_id`);
