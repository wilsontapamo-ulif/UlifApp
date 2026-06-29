<?php
/**
 * Envoi des rappels de renouvellement d'abonnement (cron CLI uniquement).
 *
 * Canaux : e-mail (template renewal_reminder.html) + message in-app (table message).
 * Declenchement : Cron::renewal_reminders() → run().
 *
 * Regles :
 * - 1er rappel J-10 sur la date contractuelle (voir Subscription_reminder_model)
 * - 2e rappel 3 jours apres le 1er si pas de renouvellement
 * - Horodatage UTC en base ; anti-doublon via subscription_reminder
 */
defined('BASEPATH') OR exit('No direct script access allowed');

class Subscription_reminder
{
    protected $CI;

    public function __construct()
    {
        $this->CI =& get_instance();
        $this->CI->config->load('subscription_reminder', TRUE);
        $this->CI->load->model('subscription_reminder_model');
        $this->CI->load->model('admin_model');
        $this->CI->load->library('mailer');
    }

    /**
     * Point d'entree : premier rappel puis second rappel si active en config.
     *
     * @return array Statistiques (processed, sent, skipped, errors, summary)
     */
    public function run()
    {
        $stats = $this->empty_stats();

        if (empty($this->get_reminder_config('subscription_reminder_enabled'))) {
            $stats['success'] = FALSE;
            $stats['messages'][] = 'Les rappels de renouvellement sont desactives.';
            log_message('info', 'Subscription reminder run: desactive en configuration.');
            return $stats;
        }

        $stats = $this->merge_stats($stats, $this->run_first_reminders());

        if (!empty($this->get_reminder_config('subscription_reminder_followup_enabled'))) {
            $stats = $this->merge_stats($stats, $this->run_followup_reminders());
        }

        $this->log_run_summary($stats);
        $stats['summary'] = $this->build_run_summary($stats);

        return $stats;
    }

    /**
     * Premier rappel : abonnes dont la date contractuelle est dans N jours.
     */
    protected function run_first_reminders()
    {
        $stats = $this->empty_stats();
        $days = (int) $this->get_reminder_config('subscription_reminder_days_before');
        $reminder_type = $this->get_reminder_config('subscription_reminder_type');
        $subscribers = $this->CI->subscription_reminder_model->get_subscribers_due_for_reminder($days, $reminder_type);

        foreach ($subscribers as $subscriber) {
            $stats['processed']++;
            $date_fin = $this->get_contractual_end_date($subscriber);

            // Filet de securite si la requete SQL et la config divergent
            if ($this->CI->subscription_reminder_model->reminder_already_sent(
                $subscriber->id_user,
                $date_fin,
                $reminder_type
            )) {
                $stats['skipped']++;
                continue;
            }

            $send_result = $this->send_to_subscriber($subscriber, $days, $reminder_type, $date_fin, FALSE);

            if (!empty($send_result['success'])) {
                $stats['sent']++;
            } else {
                $stats['errors']++;
                $stats['messages'][] = $send_result['message'];
            }
        }

        return $stats;
    }

    /**
     * Second rappel : premier envoye il y a M jours, sans renouvellement entre-temps.
     */
    protected function run_followup_reminders()
    {
        $stats = $this->empty_stats();
        $days_after = (int) $this->get_reminder_config('subscription_reminder_followup_days_after');
        $first_type = $this->get_reminder_config('subscription_reminder_type');
        $followup_type = $this->get_reminder_config('subscription_reminder_followup_type');
        $subscribers = $this->CI->subscription_reminder_model->get_subscribers_due_for_followup(
            $days_after,
            $first_type,
            $followup_type
        );

        foreach ($subscribers as $subscriber) {
            $stats['processed']++;
            $date_fin = $this->get_contractual_end_date($subscriber);
            $days_before = max(0, (int) floor((strtotime($date_fin) - strtotime(date('Y-m-d'))) / 86400));

            if ($this->CI->subscription_reminder_model->reminder_already_sent(
                $subscriber->id_user,
                $date_fin,
                $followup_type
            )) {
                $stats['skipped']++;
                continue;
            }

            $send_result = $this->send_to_subscriber($subscriber, $days_before, $followup_type, $date_fin, TRUE);

            if (!empty($send_result['success'])) {
                $stats['sent']++;
            } else {
                $stats['errors']++;
                $stats['messages'][] = $send_result['message'];
            }
        }

        return $stats;
    }

    protected function empty_stats()
    {
        return array(
            'success' => TRUE,
            'processed' => 0,
            'sent' => 0,
            'skipped' => 0,
            'errors' => 0,
            'messages' => array()
        );
    }

    protected function merge_stats($base, $add)
    {
        $base['processed'] += (int) $add['processed'];
        $base['sent'] += (int) $add['sent'];
        $base['skipped'] += (int) $add['skipped'];
        $base['errors'] += (int) $add['errors'];
        if (!empty($add['messages'])) {
            $base['messages'] = array_merge($base['messages'], $add['messages']);
        }
        if (empty($add['success'])) {
            $base['success'] = FALSE;
        }
        return $base;
    }

    /**
     * Envoie e-mail + notification in-app, puis journalise dans subscription_reminder.
     */
    protected function send_to_subscriber($subscriber, $days_before, $reminder_type, $date_fin, $is_followup = FALSE)
    {
        $result = array('success' => FALSE, 'message' => '');

        $lang_key = ((int) $subscriber->langue_defaut === 2) ? 'english' : 'french';
        $this->CI->lang->load('vc', $lang_key);

        $email_data = $this->build_email_data($subscriber, $days_before, $is_followup);
        $internal_message = $this->build_internal_message($subscriber, $days_before, $is_followup);

        $email_sent = 0;
        $message_sent = 0;

        if (!$this->should_skip_mail()) {
            $subject = $is_followup
                ? t('renewal_reminder_followup_email_subject')
                : t('renewal_reminder_email_subject');
            $mail_ok = @$this->CI->mailer->sendMailMessage(
                $subscriber->email,
                $subject,
                $email_data,
                'renewal_reminder'
            );
            $email_sent = $mail_ok ? 1 : 0;
        }

        // Message visible dans l'espace utilisateur (badge via is_read_user)
        $message_id = $this->create_user_notification(
            $subscriber->id_user,
            t('renewal_reminder_message_title'),
            $internal_message
        );
        $message_sent = $message_id ? 1 : 0;

        $delivery_ok = $this->should_skip_mail()
            ? ($message_sent === 1)
            : ($email_sent === 1 || $message_sent === 1);

        if (!$delivery_ok) {
            $id_user = (int) $subscriber->id_user;
            $result['message'] = 'Echec envoi id_user=' . $id_user . ' (' . $subscriber->email . ')';
            log_message(
                'error',
                'Subscription reminder: echec id_user=' . $id_user
                . ' type=' . $reminder_type
                . ' email=' . $subscriber->email
                . ' email_sent=' . $email_sent
                . ' message_sent=' . $message_sent
                . ' contractual_end=' . $date_fin
            );
            return $result;
        }

        $this->CI->subscription_reminder_model->log_reminder(array(
            'id_user' => $subscriber->id_user,
            'date_fin_abonnement' => $date_fin,
            'reminder_type' => $reminder_type,
            'sent_at' => $this->reminder_now_utc(),
            'email_sent' => $email_sent,
            'message_sent' => $message_sent
        ));

        log_message(
            'info',
            'Subscription reminder: succes id_user=' . (int) $subscriber->id_user
            . ' type=' . $reminder_type
            . ' email_sent=' . $email_sent
            . ' message_sent=' . $message_sent
            . ' contractual_end=' . $date_fin
        );

        $result['success'] = TRUE;
        return $result;
    }

    protected function log_run_summary($stats)
    {
        log_message(
            'info',
            'Subscription reminder run: sent=' . (int) $stats['sent']
            . ' skipped=' . (int) $stats['skipped']
            . ' errors=' . (int) $stats['errors']
            . ' processed=' . (int) $stats['processed']
        );
        if (!empty($stats['messages'])) {
            foreach ($stats['messages'] as $msg) {
                log_message('error', 'Subscription reminder run: ' . $msg);
            }
        }
        if (empty($stats['success'])) {
            log_message('error', 'Subscription reminder run: termine avec erreur globale.');
        }
    }

    /** Message lisible pour la sortie CLI du cron. */
    protected function build_run_summary($stats)
    {
        $sent = (int) $stats['sent'];
        $skipped = (int) $stats['skipped'];
        $errors = (int) $stats['errors'];

        if ($sent > 0) {
            return $sent . ' rappel(s) envoye(s), ' . $skipped . ' ignore(s), ' . $errors . ' erreur(s).';
        }

        if ($errors > 0) {
            return 'Aucun envoi reussi, ' . $errors . ' erreur(s).';
        }

        return 'Aucun abonne eligible aujourd\'hui (rappels deja envoyes pour cette echeance, ou pas de fin d\'abonnement a J-10 / J-7).';
    }

    protected function build_email_data($subscriber, $days_before, $is_followup = FALSE)
    {
        $plan_label = $this->get_reminder_plan_label($subscriber);
        $date_fin_display = date('d-m-Y', strtotime($this->get_contractual_end_date($subscriber)));
        $renewal_link = $this->get_renewal_url($subscriber);
        $message_title = $is_followup
            ? t('renewal_reminder_followup_email_subject')
            : t('renewal_reminder_email_subject');
        $message_body = $is_followup
            ? sprintf(t('renewal_reminder_followup_email_body'), $days_before)
            : sprintf(t('renewal_reminder_email_body'), $days_before);

        return array(
            'nom' => trim($subscriber->prenom . ' ' . $subscriber->nom),
            'plan' => $plan_label,
            'date_fin' => $date_fin_display,
            'days_before' => (string) $days_before,
            'message_title' => $message_title,
            'message' => $message_body,
            'lien_renouvellement' => $renewal_link,
            'renew_link_label' => t('renewal_reminder_renew_link'),
            'label_plan' => t('renewal_reminder_label_plan'),
            'label_date_fin' => t('renewal_reminder_label_end_date')
        );
    }

    protected function build_internal_message($subscriber, $days_before, $is_followup = FALSE)
    {
        $days_html = '<strong style="color:#E09620;">' . (int) $days_before . '</strong>';
        $renewal_link_html = $this->build_renewal_link_html($subscriber);
        $details = $this->build_subscription_details_html($subscriber);
        $body_key = $is_followup ? 'renewal_reminder_followup_internal_body' : 'renewal_reminder_internal_body';
        return sprintf(t($body_key), $days_html) . '<br><br>' . $details . '<br>' . $renewal_link_html;
    }

    protected function get_reminder_plan_label($subscriber)
    {
        return ((int) $subscriber->niveau_adhesion === 2)
            ? t('renewal_reminder_plan_monthly')
            : t('renewal_reminder_plan_annual');
    }

    protected function build_subscription_details_html($subscriber)
    {
        $date_fin_display = htmlspecialchars(
            date('d-m-Y', strtotime($this->get_contractual_end_date($subscriber))),
            ENT_QUOTES,
            'UTF-8'
        );
        $plan_label = htmlspecialchars($this->get_reminder_plan_label($subscriber), ENT_QUOTES, 'UTF-8');
        $label_date = htmlspecialchars(t('renewal_reminder_label_end_date'), ENT_QUOTES, 'UTF-8');
        $label_plan = htmlspecialchars(t('renewal_reminder_label_plan'), ENT_QUOTES, 'UTF-8');
        $highlight = 'color:#E09620;font-weight:bold;';
        return '<strong>' . $label_date . '</strong> '
            . '<span style="' . $highlight . '">' . $date_fin_display . '</span>'
            . '<br><strong>' . $label_plan . '</strong> '
            . '<span style="' . $highlight . '">' . $plan_label . '</span>';
    }

    protected function get_renewal_lang_abbr($subscriber)
    {
        return ((int) $subscriber->langue_defaut === 2) ? 'en' : 'fr';
    }

    protected function get_renewal_url($subscriber)
    {
        return base_url() . $this->get_renewal_lang_abbr($subscriber) . '/abonnement/';
    }

    protected function build_renewal_link_html($subscriber)
    {
        $url = htmlspecialchars($this->get_renewal_url($subscriber), ENT_QUOTES, 'UTF-8');
        $label = htmlspecialchars(t('renewal_reminder_renew_link'), ENT_QUOTES, 'UTF-8');
        return '<a href="' . $url . '" style="color:#E09620;font-weight:bold;">' . $label . '</a>';
    }

    /**
     * En local (localhost, *.test, etc.), l'e-mail est ignore si skip_mail_on_localhost est actif.
     */
    protected function should_skip_mail()
    {
        if (empty($this->get_reminder_config('subscription_reminder_skip_mail_on_localhost'))) {
            return FALSE;
        }
        return $this->is_local_environment();
    }

    /**
     * Detecte un environnement de developpement local (Laragon, XAMPP, etc.).
     */
    protected function is_local_environment()
    {
        $base = base_url();
        $host = isset($_SERVER['HTTP_HOST']) ? $_SERVER['HTTP_HOST'] : '';
        $host_name = preg_replace('/:\d+$/', '', $host);
        $needles = array('localhost', '127.0.0.1', '::1', '.test', '.local');

        foreach ($needles as $needle) {
            if (stripos($base, $needle) !== FALSE
                || stripos($host, $needle) !== FALSE
                || stripos($host_name, $needle) !== FALSE) {
                return TRUE;
            }
        }

        return FALSE;
    }

    /**
     * Cree une notification in-app ; compatible si la colonne is_read_user n'existe pas encore.
     */
    protected function create_user_notification($id_user, $title, $body)
    {
        $data = array(
            'id_user' => (int) $id_user,
            'libelle' => $title,
            'description' => $body,
            'date_envoi' => $this->reminder_now_utc(),
            'show_admin' => 0,
            'show_user' => 1,
        );

        if ($this->CI->db->field_exists('is_read_user', 'message')) {
            $data['is_read_user'] = 0;
        }

        return $this->CI->admin_model->add_message($data);
    }

    /** Horodatage UTC pour sent_at et date_envoi. */
    protected function reminder_now_utc()
    {
        return gmdate('Y-m-d H:i:s');
    }

    protected function get_contractual_end_date($subscriber)
    {
        return $this->CI->subscription_reminder_model->get_contractual_end_date(
            $subscriber->date_fin_abonnement,
            $subscriber->niveau_adhesion
        );
    }

    protected function get_reminder_config($key)
    {
        return $this->CI->config->item($key, 'subscription_reminder');
    }
}
