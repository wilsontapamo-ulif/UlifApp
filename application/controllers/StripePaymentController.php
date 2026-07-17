<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class StripePaymentController extends CI_Controller {

    public $footer;
    
    const PRICE_ID_ANNUEL_PRODUCTION = "price_1N6gf6BWqXCqQdZ27hqrg62z";
    const PRICE_ID_ANNUEL_HORS_PRODUCTION = "price_1Tu2wsBWqXCqQdZ2dJr9hRJV";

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
    public function collect_paiement($price_id="price_1N6KCqBWqXCqQdZ254CVuinh", $success="stripe_succcess", $cancel="cancel")
    {
        require_once('application/libraries/stripe-php/init.php');
        \Stripe\Stripe::setApiKey($this->config->item('stripe_secret'));
        header('Content-Type: application/json');

        $YOUR_DOMAIN = base_url();

        try {
            $checkout_session = \Stripe\Checkout\Session::create([
                'line_items' => [[
                    'price' => $price_id,
                    'quantity' => 1,
                ]],
                'mode' => 'payment',
                'success_url' => $YOUR_DOMAIN . $success,
                'cancel_url' => $YOUR_DOMAIN . $cancel,
                // ✔️ Désactivation du calcul automatique des taxes incompatibles avec la devise locale
                'automatic_tax' => [
                    'enabled' => false,
                ],
            ]);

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
                $data_new["type"] = $data["type"] ?? 'Abonnement';
                $data_new["version"] = $data["version"] ?? 'Mensuel';
                $data_new["code_transaction"] = $reference;
                $data_new["uuid"] = $reference;
                $data_new["operator"] = "Stripe";
                $data_new["date_transaction"] = date("Y-m-d H:i:s");
                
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
                $this->collect_paiement($this->price_id_mensuel, "stripe_success", "stripe_cancel");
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
                $data_new["type"] = $data["type"] ?? 'Abonnement';
                $data_new["version"] = $data["version"] ?? 'Annuel';
                $data_new["code_transaction"] = $reference;
                $data_new["uuid"] = $reference;
                $data_new["operator"] = "Stripe";
                $data_new["date_transaction"] = date("Y-m-d H:i:s");
                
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
                $this->collect_paiement($this->price_id_annuel, "stripe_success", "stripe_cancel");
            }else
            {
                $this->session->set_flashdata('message',"Les administrateurs n'ont pas besoin d'effectuer des achats !");
                redirect("a/adashboard");
                return;
            }
        }
    }
}
