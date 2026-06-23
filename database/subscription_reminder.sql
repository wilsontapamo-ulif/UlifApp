-- Suivi anti-doublon des rappels de renouvellement d'abonnement.
-- A executer une fois avant activation du cron (voir application/controllers/Cron.php).
--
-- date_fin_abonnement = date contractuelle affichee (fin BDD moins periode de grace),
-- pas la valeur brute de user.date_fin_abonnement.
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
