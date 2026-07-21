-- Statut par utilisateur pour les messages (lecture / archive / suppression soft).
-- Sans cette table, archive/suppression/lecture sur un message global
-- toucherait toute la table `message` pour tous les utilisateurs.

CREATE TABLE IF NOT EXISTS `message_user_status` (
  `id_status` int(11) NOT NULL AUTO_INCREMENT,
  `id_message` int(11) NOT NULL,
  `id_user` int(11) NOT NULL,
  `is_read` tinyint(1) NOT NULL DEFAULT 0,
  `is_archived` tinyint(1) NOT NULL DEFAULT 0,
  `is_deleted` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id_status`),
  UNIQUE KEY `uniq_message_user` (`id_message`, `id_user`),
  KEY `idx_user` (`id_user`),
  KEY `idx_message` (`id_message`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
