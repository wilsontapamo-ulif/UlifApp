<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class StripePaymentController extends CI_Controller {

    public $footer;
    
    const PRICE_ID_ANNUEL_PRODUCTION = "price_1N6gf6BWqXCqQdZ27hqrg62z";
    const PRICE_ID_ANNUEL_HORS_PRODUCTION = "price_1Tu9EpBWqXCqQdZ2YZRdI9ey";

    public $price_id_mensuel = "price_1N6eOqBWqXCqQdZ2sEMBYhuc";
    public $price_id_annuel;

    public function __construct() {
        parent::__construct();
        $this->price_id_annuel = (
            defined('ENVIRONMENT') && ENVIRONMENT === 'production'
        ) ? self::PRICE_ID_ANNUEL_PRODUCTION : self::PRICE_ID_ANNUEL_HORS_PRODUCTION;

        $lg = $this->config->item("language");
        $lga = $this->config->item("language_abbr");
        $this->lg = $lga;
        $this->adresse = base_url();
        $this->footer = $this->admin_model->get_settings();
        $this->load->model("plan_model");
        $this->lang->load('vc', $lg);
        $this->load->library('pagination');
        $this->load->library("session");
        $this->load->helper('url');
    }

    public function index()
    {
        $data["lg"] = $this->lg;
        $data["title"] = "home";
        $data["message"] = (isset($_SESSION['message']))? $_SESSION['message']: "";
        $data["footer"] = $this->footer;
        $page = "checkout";

        $this->load->view('templates/header', $data);
        $this->load->view('templates/menu_principal');
        $this->load->view('pages/'.$page);
        $this->load->view('templates/app_footer');
        $this->load->view('templates/footer');
    }

    // Procédure de paiement avec Stripe !
    public function collect_paiement($price_id, $payment_id, $user_id)
    {
        require_once('application/libraries/stripe-php/init.php');
        \Stripe\Stripe::setApiKey($this->config->item('stripe_secret'));
        $YOUR_DOMAIN = base_url();

        try {
            $checkout_session = \Stripe\Checkout\Session::create([
                'line_items' => [[
                    'price' => $price_id,
                    'quantity' => 1,
                ]],
                'mode' => 'payment',
                // L'identifiant est placé dans le chemin afin qu'un proxy ou une
                // redirection HTTPS ne puisse pas perdre la query string.
                'success_url' => $YOUR_DOMAIN . 'stripe_success/{CHECKOUT_SESSION_ID}',
                'cancel_url' => $YOUR_DOMAIN . 'stripe_cancel',
                'client_reference_id' => (string) $payment_id,
                'metadata' => [
                    'payment_id' => (string) $payment_id,
                    'user_id' => (string) $user_id,
                ],
                // ✔️ Désactivation du calcul automatique des taxes incompatibles avec la devise locale
                'automatic_tax' => [
                    'enabled' => false,
                ],
            ]);

            // Secours pour le retour dans le même navigateur. Le webhook reste
            // la source de vérité lorsque le paiement est terminé ailleurs.
            $_SESSION['stripe_checkout_session_id'] = (string) $checkout_session->id;

            header("HTTP/1.1 303 See Other");
            header("Location: " . $checkout_session->url);
            exit();

        } catch (Exception $e) {
            // En cas d'erreur de Stripe, on loggue l'erreur exacte et on redirige proprement
            log_message('error', 'Erreur Stripe Checkout: ' . $e->getMessage());
            $this->session->set_flashdata('message', "Erreur lors de l'initialisation du paiement par carte : " . $e->getMessage());
            redirect('u/dashboard');
        }
    }

    // Récupération du paiement mensuel
    public function handlePayment()
    {
        $data = $_POST;
        $page = "payback_s";
        $data["title"] = $page;
        if (!isset($_SESSION["id_user"]))
        {
            $this->session->set_flashdata('message',"Connectez-vous ou créez votre compte pour procéder à l'achat !");
            redirect('connexion');
        }else
        {
            if($_SESSION["type_compte"] == "user")
            {
                $id_plan = isset($data["id_plan"]) ? intval($data["id_plan"]) : 0;
                $plan = $this->plan_model->get_plan_by_id($id_plan);
                if (!$plan)
                {
                    $this->session->set_flashdata('message', "Plan d'abonnement invalide.");
                    redirect("u/dashboard");
                    return;
                }
                $data["prix"] = $plan->prix;
                $data["devise"] = $plan->devise;
                
                $reference = time().uniqid();
                $data_new["etat"] = 0;
                $data_new["id_user"] = $_SESSION["id_user"];
                $data_new["id_module"] = $data["id_module"] ?? null;
                $data_new["prix_achat"] = $data["prix"];
                // Ces valeurs sont imposées côté serveur : elles déterminent la
                // durée accordée après confirmation Stripe.
                $data_new["type"] = 'Abonnement';
                $data_new["version"] = 'Mensuel';
                $data_new["code_transaction"] = $reference;
                $data_new["uuid"] = $reference;
                $data_new["operator"] = "Stripe";
                $data_new["date_transaction"] = date("Y-m-d H:i:s");
                $data_new["affiliated_code"] = $data["affiliated_code"]
                    ?? ($_SESSION["affiliated_code"] ?? null);
                
                $_SESSION["id_paiement"] = $this->admin_model->add_paiement($data_new);

                // Track InitiateCheckout in Facebook CAPI
                try {
                    $this->load->library('facebookcapi');
                    $capi_user_data = [
                        'email' => $_SESSION['email'] ?? '',
                        'phone' => $_SESSION['telephone'] ?? $_SESSION['phone'] ?? '',
                        'first_name' => $_SESSION['prenom'] ?? '',
                        'last_name' => $_SESSION['nom'] ?? ''
                    ];
                    $capi_custom_data = [
                        'value' => (float)($data_new['prix_achat'] ?? 0),
                        'currency' => 'XAF',
                        'content_name' => $data_new['type'] ?? $data_new['version'] ?? 'Adhesion'
                    ];
                    $this->facebookcapi->send_event('InitiateCheckout', $capi_user_data, $capi_custom_data);
                } catch (Exception $e) {
                    log_message('error', 'FB CAPI Stripe InitiateCheckout error: ' . $e->getMessage());
                }

                $_SESSION["message"] = "Initialisation du paiement...";
                $data["title"] = $page;
                
                // Redirection Stripe Checkout
                $this->collect_paiement(
                    $this->price_id_mensuel,
                    $_SESSION["id_paiement"],
                    $_SESSION["id_user"]
                );
            }else
            {
                $this->session->set_flashdata('message',"Les administrateurs n'ont pas besoin d'effectuer des achats !");
                redirect("a/adashboard");
                return;
            }
        }
    }

    // Récupération du paiement Annuel
    public function handlePayment2()
    {
        $data = $_POST;
        $page = "payback_s";
        $data["title"] = $page;
        if (!isset($_SESSION["id_user"]))
        {
            $this->session->set_flashdata('message',"Connectez-vous ou créez votre compte pour procéder à l'achat !");
            redirect('connexion');
        }else
        {
            if($_SESSION["type_compte"] == "user")
            {
                $id_plan = isset($data["id_plan"]) ? intval($data["id_plan"]) : 0;
                $plan = $this->plan_model->get_plan_by_id($id_plan);
                if (!$plan)
                {
                    $this->session->set_flashdata('message', "Plan d'abonnement invalide.");
                    redirect("u/dashboard");
                    return;
                }
                $data["prix"] = $plan->prix;
                $data["devise"] = $plan->devise;
                
                $reference = time().uniqid();
                $data_new["etat"] = 0;
                $data_new["id_user"] = $_SESSION["id_user"];
                $data_new["id_module"] = $data["id_module"] ?? null;
                $data_new["prix_achat"] = $data["prix"];
                // Ne jamais faire confiance aux champs cachés du formulaire pour
                // choisir le niveau d'abonnement crédité.
                $data_new["type"] = 'Abonnement';
                $data_new["version"] = 'Annuel';
                $data_new["code_transaction"] = $reference;
                $data_new["uuid"] = $reference;
                $data_new["operator"] = "Stripe";
                $data_new["date_transaction"] = date("Y-m-d H:i:s");
                $data_new["affiliated_code"] = $data["affiliated_code"]
                    ?? ($_SESSION["affiliated_code"] ?? null);
                
                $_SESSION["id_paiement"] = $this->admin_model->add_paiement($data_new);

                // Track InitiateCheckout in Facebook CAPI
                try {
                    $this->load->library('facebookcapi');
                    $capi_user_data = [
                        'email' => $_SESSION['email'] ?? '',
                        'phone' => $_SESSION['telephone'] ?? $_SESSION['phone'] ?? '',
                        'first_name' => $_SESSION['prenom'] ?? '',
                        'last_name' => $_SESSION['nom'] ?? ''
                    ];
                    $capi_custom_data = [
                        'value' => (float)($data_new['prix_achat'] ?? 0),
                        'currency' => 'XAF',
                        'content_name' => $data_new['type'] ?? $data_new['version'] ?? 'Adhesion'
                    ];
                    $this->facebookcapi->send_event('InitiateCheckout', $capi_user_data, $capi_custom_data);
                } catch (Exception $e) {
                    log_message('error', 'FB CAPI Stripe InitiateCheckout error: ' . $e->getMessage());
                }

                $_SESSION["message"] = "Initialisation du paiement...";
                $data["title"] = $page;
                
                // Redirection Stripe Checkout
                $this->collect_paiement(
                    $this->price_id_annuel,
                    $_SESSION["id_paiement"],
                    $_SESSION["id_user"]
                );
            }else
            {
                $this->session->set_flashdata('message',"Les administrateurs n'ont pas besoin d'effectuer des achats !");
                redirect("a/adashboard");
                return;
            }
        }
    }

    /**
     * Retour du navigateur après Stripe Checkout.
     * La session est vérifiée auprès de Stripe et non depuis la session PHP.
     */
    public function success($session_id = null)
    {
        $session_id = trim((string) $session_id);

        // Compatibilité avec les anciennes sessions Checkout déjà créées.
        if ($session_id === '') {
            $session_id = trim((string) $this->input->get('session_id', TRUE));
        }

        // Dernier secours si une redirection intermédiaire a supprimé le
        // paramètre ou le segment du retour Stripe.
        if ($session_id === '' && !empty($_SESSION['stripe_checkout_session_id'])) {
            $session_id = trim((string) $_SESSION['stripe_checkout_session_id']);
        }

        if (!preg_match('/^cs_(?:test|live)_[A-Za-z0-9]+$/', $session_id)) {
            log_message('error', 'Stripe success return has no valid Checkout Session ID.');
            $this->session->set_flashdata('message', "Impossible de vérifier le paiement Stripe.");
            redirect(isset($_SESSION["id_user"]) ? 'u/dashboard' : 'connexion');
            return;
        }

        try {
            require_once('application/libraries/stripe-php/init.php');
            \Stripe\Stripe::setApiKey($this->config->item('stripe_secret'));
            $checkout_session = \Stripe\Checkout\Session::retrieve($session_id);

            if ($checkout_session->payment_status === 'paid'
                && $this->finalize_checkout_session($checkout_session)) {
                unset($_SESSION['stripe_checkout_session_id']);
                $this->session->set_flashdata('message_type', 'success');
                $this->session->set_flashdata(
                    'message',
                    "Félicitations ! Votre paiement est confirmé et votre abonnement est maintenant actif."
                );
            } else {
                $this->session->set_flashdata(
                    'message',
                    "Votre paiement est encore en cours de confirmation. L'abonnement sera activé automatiquement."
                );
            }
        } catch (Exception $e) {
            log_message('error', 'Stripe success verification error: ' . $e->getMessage());
            $this->session->set_flashdata(
                'message',
                "Le paiement n'a pas pu être vérifié immédiatement. La confirmation automatique reste en cours."
            );
        }

        redirect(isset($_SESSION["id_user"]) ? 'u/dashboard' : 'connexion');
    }

    /**
     * Confirmation serveur : le paiement peut être lancé sur PC et validé
     * sur téléphone sans dépendre du retour navigateur ni du cookie du PC.
     */
    public function webhook()
    {
        require_once('application/libraries/stripe-php/init.php');

        $webhook_secret = (string) $this->config->item('stripe_webhook_secret');
        if ($webhook_secret === '') {
            log_message('error', 'STRIPE_WEBHOOK_SECRET is not configured.');
            return $this->webhook_response(500, 'Webhook not configured');
        }

        $payload = file_get_contents('php://input');
        $signature = isset($_SERVER['HTTP_STRIPE_SIGNATURE'])
            ? $_SERVER['HTTP_STRIPE_SIGNATURE']
            : '';

        try {
            $event = \Stripe\Webhook::constructEvent(
                $payload,
                $signature,
                $webhook_secret
            );
        } catch (\UnexpectedValueException $e) {
            log_message('error', 'Invalid Stripe webhook payload: ' . $e->getMessage());
            return $this->webhook_response(400, 'Invalid payload');
        } catch (\Stripe\Exception\SignatureVerificationException $e) {
            log_message('error', 'Invalid Stripe webhook signature: ' . $e->getMessage());
            return $this->webhook_response(400, 'Invalid signature');
        }

        if ($event->type === 'checkout.session.completed'
            || $event->type === 'checkout.session.async_payment_succeeded') {
            $checkout_session = $event->data->object;

            if ($checkout_session->payment_status === 'paid'
                && !$this->finalize_checkout_session($checkout_session)) {
                return $this->webhook_response(500, 'Payment activation failed');
            }
        }

        return $this->webhook_response(200, 'ok');
    }

    /**
     * Active une seule fois le paiement associé à une session Checkout payée.
     */
    private function finalize_checkout_session($checkout_session)
    {
        $payment_id = 0;
        $metadata_user_id = 0;

        // Support array-style access and property-style access on StripeObject
        if (!empty($checkout_session->client_reference_id)) {
            $payment_id = (int) $checkout_session->client_reference_id;
        } elseif (isset($checkout_session->metadata['payment_id'])) {
            $payment_id = (int) $checkout_session->metadata['payment_id'];
        } elseif (isset($checkout_session->metadata->payment_id)) {
            $payment_id = (int) $checkout_session->metadata->payment_id;
        }

        if (isset($checkout_session->metadata['user_id'])) {
            $metadata_user_id = (int) $checkout_session->metadata['user_id'];
        } elseif (isset($checkout_session->metadata->user_id)) {
            $metadata_user_id = (int) $checkout_session->metadata->user_id;
        }

        if ($payment_id <= 0 || $checkout_session->payment_status !== 'paid') {
            log_message('error', 'Stripe checkout session has no valid paid payment reference.');
            return false;
        }

        $paiement = $this->admin_model->get_paiement_id($payment_id);
        if (!$paiement) {
            log_message('error', 'Stripe payment not found: ' . $payment_id);
            return false;
        }

        if ($metadata_user_id > 0 && (int) $paiement->id_user !== $metadata_user_id) {
            log_message('error', 'Stripe payment/user metadata mismatch for payment ' . $payment_id);
            return false;
        }

        if ((int) $paiement->etat === 1) {
            $this->refresh_subscription_session($paiement->id_user);
            return true;
        }

        $user = $this->admin_model->get_user($paiement->id_user);
        if (!$user) {
            log_message('error', 'Stripe payment user not found: ' . $paiement->id_user);
            return false;
        }

        // Détection souple du plan annuel (par version, type, plan ID ou prix)
        $version_str = strtolower(trim((string) ($paiement->version ?? '')));
        $type_str = strtolower(trim((string) ($paiement->type ?? '')));
        $is_annual = ($version_str === 'annuel' || $version_str === 'annual' || (int) ($paiement->id_plan ?? 0) === 2);
        if (!$is_annual && ($version_str === 'adhesion' || $type_str === 'adhesion' || $type_str === 'abonnement')) {
            if ((float) ($paiement->prix_achat ?? 0) >= 15000) {
                $is_annual = true;
            }
        }

        $membership_level = $is_annual ? 3 : 2;
        // La date stockée inclut la période de grâce déjà utilisée par l'application.
        $extension_days = $is_annual ? (365 + 30) : (30 + 7);
        $now = time();
        $current_end = !empty($user->date_fin_abonnement)
            ? strtotime($user->date_fin_abonnement)
            : false;
        $extension_start = ($current_end !== false && $current_end > $now)
            ? $current_end
            : $now;

        $user_data = [
            'niveau_adhesion' => $membership_level,
            'etat' => 1,
            'date_fin_abonnement' => date(
                'Y-m-d H:i:s',
                strtotime('+' . $extension_days . ' days', $extension_start)
            ),
        ];
        if (empty($user->date_abonnement)) {
            $user_data['date_abonnement'] = date('Y-m-d H:i:s');
        }

        $this->db->trans_begin();

        // Réservation atomique : évite un double crédit webhook/retour PC.
        if (!$this->admin_model->claim_pending_paiement($payment_id)) {
            $this->db->trans_rollback();
            $latest = $this->admin_model->get_paiement_id($payment_id);
            $is_already_paid = ($latest && (int) $latest->etat === 1);
            if ($is_already_paid) {
                $this->refresh_subscription_session($paiement->id_user);
            }
            return $is_already_paid;
        }

        $user_updated = $this->admin_model->update_user($user_data, $paiement->id_user);
        $payment_updated = $this->admin_model->update_paiement(
            $payment_id,
            ['etat' => 1]
        );

        if (!$user_updated || !$payment_updated || $this->db->trans_status() === false) {
            $this->db->trans_rollback();
            log_message('error', 'Stripe activation transaction failed for payment ' . $payment_id);
            return false;
        }

        $this->db->trans_commit();
        $this->refresh_subscription_session($paiement->id_user);
        $this->send_payment_confirmation($paiement, $user);
        $this->record_affiliation($paiement, $user);

        return true;
    }

    private function refresh_subscription_session($user_id)
    {
        if (isset($_SESSION['id_user']) && (int) $_SESSION['id_user'] === (int) $user_id) {
            $user = $this->admin_model->get_user($user_id);
            if ($user) {
                $_SESSION['niveau_adhesion'] = $user->niveau_adhesion;
                $_SESSION['date_fin_abonnement'] = $user->date_fin_abonnement;
            }
        }
    }

    private function send_payment_confirmation($paiement, $user)
    {
        try {
            $mail_data = [
                'nom' => trim($user->nom . ' ' . $user->prenom),
                'message' => t('paiement_message_adh'),
            ];
            $this->mailer->sendMail_paiement(
                $user->email,
                t('paiement_state'),
                $mail_data,
                'paiement'
            );
        } catch (Exception $e) {
            log_message('error', 'Stripe confirmation email error: ' . $e->getMessage());
        }

        try {
            $this->load->library('facebookcapi');
            $this->facebookcapi->send_event(
                'Purchase',
                [
                    'email' => $user->email ?? '',
                    'phone' => $user->telephone ?? '',
                    'first_name' => $user->prenom ?? '',
                    'last_name' => $user->nom ?? '',
                ],
                [
                    'value' => (float) ($paiement->prix_achat ?? 0),
                    'currency' => 'XAF',
                    'content_name' => $paiement->type ?? $paiement->version ?? 'Adhesion',
                ]
            );
        } catch (Exception $e) {
            log_message('error', 'FB CAPI Stripe Purchase error: ' . $e->getMessage());
        }
    }

    private function record_affiliation($paiement, $user)
    {
        $affiliated_code = isset($paiement->affiliated_code)
            ? trim((string) $paiement->affiliated_code)
            : '';
        if ($affiliated_code === '') {
            return;
        }

        try {
            $affiliate = $this->admin_model->get_affiliate_user($affiliated_code);
            if (!$affiliate || (int) $affiliate->id_user === (int) $paiement->id_user) {
                return;
            }

            $plan = $this->admin_model->get_first_subscription_plan();
            $commission_rate = !empty($plan->commission_percentage)
                ? ((float) $plan->commission_percentage / 100)
                : 0.20;
            $commission = round((float) $paiement->prix_achat * $commission_rate, 2);

            $this->admin_model->add_affiliate([
                'affiliated_user_id' => $affiliate->id_user,
                'affiliated_code' => $affiliated_code,
                'subscriber_id' => $paiement->id_user,
                'is_regularized' => false,
                'subscription_date' => date('Y-m-d H:i:s'),
                'paid_out_amount' => $commission,
                'paid_out_date' => date('Y-m-d H:i:s'),
            ]);

            $this->load->library('Mailer');
            @$this->mailer->sendMailMessage(
                $affiliate->email,
                "Nouveau Parrainage Réussi - Commission: " . $commission . " XAF - ulif.app",
                [
                    'username' => trim($affiliate->prenom . ' ' . $affiliate->nom),
                    'referred_name' => trim($user->prenom . ' ' . $user->nom),
                    'commission_amount' => $commission,
                    'dashboard_url' => base_url() . 'fr/u/dashboard',
                ],
                'affiliation_used'
            );

            if (isset($_SESSION['affiliated_code'])
                && $_SESSION['affiliated_code'] === $affiliated_code) {
                unset($_SESSION['affiliated_code']);
            }
        } catch (Exception $e) {
            log_message('error', 'Stripe affiliation error: ' . $e->getMessage());
        }
    }

    private function webhook_response($status, $message)
    {
        $this->output
            ->set_status_header($status)
            ->set_content_type('text/plain', 'utf-8')
            ->set_output($message);
    }
}
