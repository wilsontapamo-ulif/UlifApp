<?php
// Controleur dedie aux taches planifiees (cron) de l'application
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * CRON — Rappels de renouvellement d'abonnement ULiF
 * ===================================================
 * Execution CLI uniquement. Toute requete HTTP (navigateur, wget, curl) est
 * rejetee avec le code 403 et le message « Acces interdit ».
 *
 * -------------------------------------------------------------------------
 * 1. PRE-REQUIS AVANT MISE EN PRODUCTION
 * -------------------------------------------------------------------------
 * a) Tables MySQL (a executer une fois sur la BDD de prod) :
 *    - database/subscription_reminder.sql
 *    - database/message_read_user.sql
 *
 * b) Fichier application/config/subscription_reminder.php :
 *    - subscription_reminder_enabled = TRUE
 *    - subscription_reminder_skip_mail_on_localhost = TRUE (ignore l'e-mail si
 *      base_url contient localhost ; en prod avec https://ulif.app/ l'e-mail
 *      part normalement via Mailer / SMTP)
 *
 * c) Verifier que application/logs/ est inscriptible par PHP (chmod 755 ou 775).
 *
 * d) Identifier le chemin PHP CLI du serveur (voir etape 3).
 *
 * -------------------------------------------------------------------------
 * 2. CE QUE FAIT CE CRON (chaque execution quotidienne)
 * -------------------------------------------------------------------------
 * - 1er rappel : abonnes mensuels/annuels actifs (etat=1) dont la date
 *   contractuelle (date_fin_abonnement BDD - 7j mensuel / - 30j annuel) est
 *   dans exactement 10 jours → e-mail + message in-app.
 * - 2e rappel : 3 jours apres le 1er, si pas de renouvellement → relance.
 * - Anti-doublon : table subscription_reminder.
 *
 * -------------------------------------------------------------------------
 * 3. INSTALLATION cPanel — TACHE PLANIFIEE (CRON)
 * -------------------------------------------------------------------------
 * Menu cPanel : « Cron Jobs » / « Taches Cron »
 *
 * Frequence recommandee : tous les jours a 08h00 (heure du serveur)
 * Expression cron : 0 8 * * *
 *
 * Commande a coller (adapter les 3 chemins marques CHANGEZ-MOI) :
 *
 *   CHANGEZ-MOI_PHP CHANGEZ-MOI_RACINE_ULIF/index.php cron renewal_reminders >> CHANGEZ-MOI_RACINE_ULIF/application/logs/cron_renewal_reminders.log 2>&1
 *
 * Exemple concret (hebergeur Linux typique) :
 *
 *   /usr/local/bin/php /home/ulif/public_html/index.php cron renewal_reminders >> /home/ulif/public_html/application/logs/cron_renewal_reminders.log 2>&1
 *
 * Trouver le binaire PHP CLI :
 *   - cPanel affiche souvent le chemin dans la page Cron Jobs
 *   - ou en SSH : which php   ou   /usr/local/bin/php -v
 *   - privilegier PHP 7.4+ ou 8.x (meme version que le site)
 *
 * Racine UlifApp = dossier contenant index.php (souvent public_html ou public_html/UlifApp).
 *
 * -------------------------------------------------------------------------
 * 4. VERIFICATION APRES INSTALLATION
 * -------------------------------------------------------------------------
 * a) Test manuel en SSH (une fois) :
 *
 *   cd /chemin/vers/UlifApp
 *   php index.php cron renewal_reminders
 *
 *    Sortie attendue (exemples) :
 *    - « 1 rappel(s) envoye(s)... » + JSON avec "sent":1
 *    - ou « Aucun abonne eligible aujourd'hui... » + "sent":0 (normal si deja envoye)
 *
 * b) Consulter les logs :
 *    - application/logs/cron_renewal_reminders.log  (sortie brute du cron cPanel)
 *    - application/logs/log-YYYY-MM-DD.php          (detail par id_user via log_message)
 *      Chercher : « Subscription reminder: succes id_user= » ou « echec id_user= »
 *
 * c) Securite HTTP : ouvrir https://ulif.app/cron/renewal_reminders dans un navigateur
 *    doit afficher uniquement « Acces interdit » (aucun envoi).
 *
 * -------------------------------------------------------------------------
 * 5. DEPANNAGE RAPIDE
 * -------------------------------------------------------------------------
 * - Cron ne s'execute pas : verifier chemin php, chemin index.php, droits logs/.
 * - sent=0 chaque jour : normal s'il n'y a aucun abonne a J-10 / J-7 contractuel.
 * - E-mails non recus : verifier SMTP (Mailer), et que base_url prod ne contient pas
 *   « localhost » (sinon skip_mail_on_localhost bloque l'envoi).
 * - Erreurs PHP : lire cron_renewal_reminders.log et log-YYYY-MM-DD.php.
 *
 * -------------------------------------------------------------------------
 * 6. TEST LOCAL (Laragon, XAMPP, etc.)
 * -------------------------------------------------------------------------
 *
 *   cd C:\laragon\www\UlifApp
 *   php index.php cron renewal_reminders
 *
 */
class Cron extends CI_Controller
{
    /**
     * Rejette toute requete HTTP : seul le CLI (cron serveur) est autorise.
     */
    public function __construct()
    {
        parent::__construct();

        if (!is_cli()) {
            set_status_header(403);
            exit('Acces interdit');
        }
    }

    /**
     * Envoie les rappels de renouvellement d'abonnement (1er et 2e rappel).
     * CLI : php index.php cron renewal_reminders
     */
    public function renewal_reminders()
    {
        $this->load->library('subscription_reminder');
        $stats = $this->subscription_reminder->run();

        if (!empty($stats['summary'])) {
            echo $stats['summary'] . PHP_EOL;
        }
        echo json_encode($stats, JSON_UNESCAPED_UNICODE) . PHP_EOL;
    }
}
