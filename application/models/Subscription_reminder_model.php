<?php
/**
 * Requetes SQL pour les rappels de renouvellement d'abonnement.
 *
 * Date contractuelle = user.date_fin_abonnement (BDD) moins la periode de grace
 * (7 j mensuel, 30 j annuel), alignee sur le dashboard utilisateur.
 *
 * Eligibilite :
 * - 1er rappel : date contractuelle = aujourd'hui + N jours (defaut 10)
 * - 2e rappel : 1er rappel envoye il y a M jours (defaut 3), abonnement toujours actif
 *
 * Anti-doublon : table subscription_reminder (cle unique user + date contractuelle + type).
 */
defined('BASEPATH') OR exit('No direct script access allowed');

class Subscription_reminder_model extends CI_Model
{
    private $reminder_table = 'subscription_reminder';
    private $user_table = 'user';

    /** Jours deduits de date_fin_abonnement pour obtenir la date contractuelle */
    private $grace_days_monthly = 7;
    private $grace_days_annual = 30;

    public function __construct()
    {
        parent::__construct();
        $this->config->load('subscription_reminder', TRUE);
        $monthly = (int) $this->config->item('subscription_reminder_grace_days_monthly', 'subscription_reminder');
        $annual = (int) $this->config->item('subscription_reminder_grace_days_annual', 'subscription_reminder');
        if ($monthly > 0) {
            $this->grace_days_monthly = $monthly;
        }
        if ($annual > 0) {
            $this->grace_days_annual = $annual;
        }
    }

    /**
     * Periode de grace selon le niveau d'adhesion (2 = mensuel, 3 = annuel).
     */
    public function get_grace_days($niveau_adhesion)
    {
        return ((int) $niveau_adhesion === 3) ? $this->grace_days_annual : $this->grace_days_monthly;
    }

    /**
     * Date contractuelle affichee a l'utilisateur (Y-m-d).
     */
    public function get_contractual_end_date($date_fin_abonnement, $niveau_adhesion)
    {
        if (empty($date_fin_abonnement)) {
            return '';
        }
        $grace_days = $this->get_grace_days($niveau_adhesion);
        return date('Y-m-d', strtotime('-' . $grace_days . ' days', strtotime($date_fin_abonnement)));
    }

    /**
     * Fragment SQL DATE(...) de la date contractuelle pour les jointures/filtres.
     */
    private function contractual_date_sql($table_alias = '')
    {
        $prefix = ($table_alias !== '') ? $table_alias . '.' : '';
        $monthly = (int) $this->grace_days_monthly;
        $annual = (int) $this->grace_days_annual;
        $niveau = $prefix . 'niveau_adhesion';
        $date_fin = $prefix . 'date_fin_abonnement';
        return 'DATE(DATE_SUB(' . $date_fin . ', INTERVAL (CASE WHEN ' . $niveau . ' = 3 THEN '
            . $annual . ' ELSE ' . $monthly . ' END) DAY))';
    }

    /**
     * Abonnes actifs eligibles au premier rappel a la date du jour.
     *
     * @param int $days_before Jours avant la fin contractuelle (defaut 10)
     * @param string|null $exclude_reminder_type Exclure ceux ayant deja recu ce type
     */
    public function get_subscribers_due_for_reminder($days_before = 10, $exclude_reminder_type = null)
    {
        $target_date = date('Y-m-d', strtotime('+' . (int) $days_before . ' days'));
        $contractual_date = $this->contractual_date_sql('user');
        $this->db->select('user.id_user, user.nom, user.prenom, user.email, user.niveau_adhesion, user.date_fin_abonnement, user.langue_defaut');
        $this->db->from($this->user_table . ' user');
        $this->db->where_in('user.niveau_adhesion', array(2, 3));
        $this->db->where('user.type_compte', 'user');
        $this->db->where('user.etat', 1);
        $this->db->where('user.is_deleted', 0);
        $this->db->where('user.date_fin_abonnement IS NOT NULL', NULL, FALSE);
        $this->db->where($contractual_date . ' = ' . $this->db->escape($target_date), NULL, FALSE);
        $this->db->where($contractual_date . ' >= CURDATE()', NULL, FALSE);
        if ($exclude_reminder_type !== null && $exclude_reminder_type !== '') {
            $this->db->where(
                'NOT EXISTS (SELECT 1 FROM ' . $this->reminder_table . ' sr_sent'
                . ' WHERE sr_sent.id_user = user.id_user'
                . ' AND sr_sent.reminder_type = ' . $this->db->escape($exclude_reminder_type)
                . ' AND DATE(sr_sent.date_fin_abonnement) = ' . $contractual_date
                . ' AND (sr_sent.email_sent = 1 OR sr_sent.message_sent = 1))',
                NULL,
                FALSE
            );
        }
        return $this->db->get()->result();
    }

    /**
     * Verifie si un rappel a deja ete journalise pour cette echeance contractuelle.
     */
    public function reminder_already_sent($id_user, $date_fin, $reminder_type)
    {
        $count = $this->db->where('id_user', (int) $id_user)
            ->where('date_fin_abonnement', $date_fin)
            ->where('reminder_type', $reminder_type)
            ->group_start()
                ->where('email_sent', 1)
                ->or_where('message_sent', 1)
            ->group_end()
            ->count_all_results($this->reminder_table);
        return $count > 0;
    }

    /**
     * Enregistre un envoi reussi (e-mail et/ou message in-app).
     */
    public function log_reminder($data)
    {
        $inserted = $this->db->insert($this->reminder_table, $data);
        return $inserted ? $this->db->insert_id() : FALSE;
    }

    /**
     * Abonnes eligibles au second rappel : premier envoye il y a $days_after_first jours,
     * abonnement encore actif en BDD, relance pas encore journalisee.
     */
    public function get_subscribers_due_for_followup($days_after_first = 3, $first_reminder_type = 'renewal_10d', $followup_reminder_type = 'renewal_followup_3d')
    {
        $first_sent_date = date('Y-m-d', strtotime('-' . (int) $days_after_first . ' days'));
        $contractual_date_user = $this->contractual_date_sql('user');
        $this->db->select('user.id_user, user.nom, user.prenom, user.email, user.niveau_adhesion, user.date_fin_abonnement, user.langue_defaut');
        $this->db->from($this->user_table . ' user');
        // Jointure sur le premier rappel envoye a la date cible (il y a M jours)
        $this->db->join(
            $this->reminder_table . ' sr_first',
            'sr_first.id_user = user.id_user'
            . ' AND sr_first.reminder_type = ' . $this->db->escape($first_reminder_type)
            . ' AND DATE(sr_first.date_fin_abonnement) = ' . $contractual_date_user,
            'inner',
            FALSE
        );
        $this->db->where('DATE(sr_first.sent_at)', $first_sent_date);
        $this->db->where_in('user.niveau_adhesion', array(2, 3));
        $this->db->where('user.type_compte', 'user');
        $this->db->where('user.etat', 1);
        $this->db->where('user.is_deleted', 0);
        $this->db->where('user.date_fin_abonnement IS NOT NULL', NULL, FALSE);
        $this->db->where('DATE(user.date_fin_abonnement) >', date('Y-m-d'));
        $this->db->where(
            'NOT EXISTS (SELECT 1 FROM ' . $this->reminder_table . ' sr_followup'
            . ' WHERE sr_followup.id_user = user.id_user'
            . ' AND sr_followup.reminder_type = ' . $this->db->escape($followup_reminder_type)
            . ' AND DATE(sr_followup.date_fin_abonnement) = ' . $contractual_date_user
            . ' AND (sr_followup.email_sent = 1 OR sr_followup.message_sent = 1))',
            NULL,
            FALSE
        );
        return $this->db->get()->result();
    }
}
