<?php
/**
 * Configuration des rappels de renouvellement d'abonnement.
 *
 * Execution : php index.php cron renewal_reminders (voir application/controllers/Cron.php)
 *
 * Delais :
 * - 1er rappel : subscription_reminder_days_before jours avant la date contractuelle
 * - 2e rappel : subscription_reminder_followup_days_after jours apres le 1er
 *
 * La date contractuelle = date_fin_abonnement (BDD) moins la periode de grace ci-dessous.
 */
defined('BASEPATH') OR exit('No direct script access allowed');

// Jours inclus dans date_fin_abonnement en BDD (aligne sur le dashboard utilisateur)
$config['subscription_reminder_grace_days_monthly'] = 7;
$config['subscription_reminder_grace_days_annual'] = 30;

// Delai avant la date contractuelle pour le premier rappel
$config['subscription_reminder_days_before'] = 10;

// Interrupteur global
$config['subscription_reminder_enabled'] = TRUE;

// En localhost : pas d'envoi SMTP reel (message in-app toujours cree)
$config['subscription_reminder_skip_mail_on_localhost'] = TRUE;

// Identifiant anti-doublon en base pour le premier rappel
$config['subscription_reminder_type'] = 'renewal_10d';

// Second rappel si l'abonne n'a pas renouvele apres le premier
$config['subscription_reminder_followup_enabled'] = TRUE;
$config['subscription_reminder_followup_days_after'] = 3;
$config['subscription_reminder_followup_type'] = 'renewal_followup_3d';
