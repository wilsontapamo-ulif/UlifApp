<?php



defined('BASEPATH') or exit('No direct script access allowed');



require APPPATH . 'libraries/REST_Controller.php';



/**

 * This class deals with all admin interactions with the application

 *

 * @package         UserPackage

 * @category        Controller

 * @author          @SteveDeSeed

 * @link            https://gitlab.com/SteveDeSeed

 */

class Pages extends REST_Controller

{



    public $adresse = "www.ulif.app/";

    public $repertoire_categorie = "categories";

    public $page = "home";

    public $url = "www.ulif.app/";

    public $lg = "fr";

    // Durée maximale du cookie « Sauvegarder ma session ».
    private $cookieExpTime = 7776000; // 90 jours
    private $manualLogoutCookie = "ulif_manual_logout";

    protected $token_border = "ULIF2023";



//    paramètres API Paiement

// DEMO

    protected $Id_api_d;
    protected $user_api_d;
    protected $pass_api_d;
    protected $token_permanent_api_d;
    protected $key_hook_d;



    public $footer;



    public function __construct()

    {

        // Construct the parent class

        parent::__construct();

        //        $data["user_art"] = $art;

        // Déclenche MY_Lang avant de lire la langue pour aligner $this->lg sur l'URL courante.
        $this->lang->load('vc', $this->config->item("language"));

        $lg = $this->config->item("language");
        $this->lg = $this->config->item("language_abbr");
        $this->adresse = base_url();
        $this->footer = $this->admin_model->get_settings();
        $this->load->library('pagination');
        $this->load->library("session");

        $this->load->helper('url');

        // Une session sauvegardée possède une échéance absolue de 90 jours.
        if (!empty($_SESSION["auth_expires_at"]) && (int) $_SESSION["auth_expires_at"] <= time()) {
            $this->clearRememberCookies();
            $this->session->sess_destroy();
        }

        // Load Campay config
        $this->config->load('campay');
        // Load credentials from environment variables
        $this->Id_api_d = $this->config->item('campay_app_id');
        $this->user_api_d = $this->config->item('campay_app_username');
        $this->pass_api_d = $this->config->item('campay_app_password');
        $this->token_permanent_api_d = $this->config->item('campay_permanent_access_token');
        $this->key_hook_d = $this->config->item('campay_webhook_key');
        

    }



//    cette méthode permet de vérifier s'il y a des cookies et connecte l'utilisateur si c'est le cas

    public function check_cookie()

    {

        // Après une déconnexion manuelle, ne jamais réutiliser d'anciens
        // cookies de reconnexion qui auraient survécu côté navigateur.
        if (get_cookie($this->manualLogoutCookie)) {
            return;
        }

        if(get_cookie('remember')) {
            $rememberUntil = (int) get_cookie('remember_until');
            if ($rememberUntil <= time()) {
                $this->clearRememberCookies();
                return;
            }

            $username = get_cookie('email');

            $password = get_cookie('password');



            $user = $this->admin_model->existing_account($username);

            $web = 1;



            if(!$user)

            {



//                Les cookies existent, mais ce n'est pas le bon compte

                if($web)

                {

//                    $this->session->set_flashdata('message',t('no_data'));

//                    redirect("connexion");

//                    return;

                }else

                {

                    $this->reponse->body = t("no_data");

                    $this->reponse->message = t("no_data");

                    $this->reponse->code = "104";

                    $this->reponse->status = "failed";

                    $this->response($this->reponse, REST_Controller::HTTP_OK);

                    return;

                }



            }else

            {

                if ($user->etat == 0)

                {

                    $this->adresse = base_url();

                    $data = (array) $user;

                    //        envoi du mail

                    $data["lien"] = $this->adresse.$this->lg."/activation/".$user->token;

                    $_SESSION["user_tmp"] = $user;

                    //        envoi du mail d'activation de compte

                    /****** selection de la langue *****/

                    $langue_defaut = 1;

                    $titre = t("created_account");;

                    $template = "account";

                    //        réponse au client



                    $mail = false;

                    if (base_url() == "http://localhost/ulif/")

                    {

                        $mail = 1;

                    }else

                    {

                        $mail = $this->mailer->sendMail($data["email"], $titre, $data, $template);

                    }



                    if($web)

                    {

//                        $this->session->set_flashdata('message',t('not_activated'));

//                        redirect("connexion");

//                        return;

                    }else

                    {

                        $this->reponse->body = t("not_activated");

                        $this->reponse->message = t("not_activated");

                        $this->reponse->code = "104";

                        $this->reponse->status = "failed";

                        $this->response($this->reponse, REST_Controller::HTTP_OK);

                        return;

                    }



                }else

                {

                    $data["mdp"] = $password;



                    if(($user->mdp == $data['mdp']) || ($user->pass_tmp == $data['mdp']))

                    {

                        $data["date_derniere_connexion"] = date("Y-m-d H:i:s");

//                unset($data["pass"]);

                        unset($data["mdp"]);

                        $this->admin_model->connect_user($user->id_user, $data);

                        $user = (array) $user;

                        $user["logged"] = 1;
                        $user["auth_expires_at"] = $rememberUntil;

//            session_start();

//            création de la session + ouverture de l'espace user

                        $this->session->set_userdata($user);



                        if($web)

                        {

                            if($user["type_compte"] == "user")

                            {

                                if($user["pass_tmp"] !="")

                                {

                                    $this->session->set_flashdata('message',t('update_pass'));

                                    redirect("u/settings");

                                    return;

                                }

                                $this->session->set_flashdata('message',t('succes'));

                                redirect("u/dashboard");

                                return;

                            }else

                            {

                                $this->session->set_flashdata('message',t('succes'));

                                redirect("a/adashboard");

                                return;

                            }

                        }



                        $this->reponse->body = $user;

                        $this->reponse->code = "100";

                        $this->reponse->status = "succes";

                        $this->reponse->message = t("succes");

                        $this->response($this->reponse, REST_Controller::HTTP_OK);

                        return;

                    }else

                    {

                        if($web)

                        {

//                            $this->session->set_flashdata('message', t("account_not_found"));

//                        redirect("connexion");

//                        return;

                        }else

                        {

                            $this->reponse->body = t("account_not_found");

                            $this->reponse->message = t("invalid_data");

                            $this->reponse->code = "104";

                            $this->reponse->status = "failed";

                            $this->response($this->reponse, REST_Controller::HTTP_OK);

                            return;

                        }



                    }



                }



            }



        }

        else

        {

//            On ne fait rien

//            Les cookies n'existent pas

            $cookie =  0;

        }



    }

    private function clearRememberCookies()
    {
        delete_cookie("email");
        delete_cookie("password");
        delete_cookie("remember");
        delete_cookie("remember_until");
    }



    /*** cette méthode permet de visualiser la page d'accueil ***/

    public function index_get($page = "home", $data=[])

    {

        $data["lg"] = $this->lg;

        $data["title"] = "home";

        $data["message"] = (isset($_SESSION['message']))? $_SESSION['message']: "";

        $data["lg"] = $this->lg;

        $data["footer"] = $this->footer;

        $this->home_u($page, $data);

    }



    public function change_language_get($lgn="fr")

    {

        // Valide la langue cible et prépare la redirection vers la même page dans l'autre langue.
        $lang_uri_abbr = $this->config->item('lang_uri_abbr');

        if (!isset($lang_uri_abbr[$lgn])) {

            $lgn = $this->config->item('language_abbr');

        }

        $current_abbr = $this->config->item('language_abbr');

        $referer = isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : '';

        if ($referer !== '') {

            $url = preg_replace(

                '#(/'.preg_quote($current_abbr, '#').')(/|$)#',

                '/'.$lgn.'$2',

                $referer,

                1

            );

        } else {

            $url = base_url().$lgn.'/';

        }

        $this->config->set_item('language', $lang_uri_abbr[$lgn]);

        $this->config->set_item('language_abbr', $lgn);

        $this->lg = $lgn;

        set_cookie('user_lang', $lgn, $this->config->item('sess_expiration'));

        $this->lang->load('vc', $this->config->item("language"));

        redirect($url);

    }



    /*** cette méthode permet de visualiser une page ***/

    public function views($page = "home", $data = [])

    {

        if (!file_exists(APPPATH . 'views/pages/' . $page . '.php')) {

            // Whoops, we don't have a page for that!

            echo APPPATH . 'views/pages/' . $page . '.php';

            show_404();

        }



        if(!isset($data["lien"]))

        {

            $data["lien"] = "femmes";

        }

        $data["page"] = $page;



        $data["lg"] = $this->lg;

        $data["footer"] = $this->footer;



        if($page == "apropos")

        {

            $data["team"] = [];

        }



//        $this->load->view('templates/paiement_error');

        $this->load->view('templates/header', $data);

        $this->load->view('templates/menu_p');

        $this->load->view('templates/menu_cat');

        $this->load->view('templates/arriere');

        $this->load->view('pages/' . $page);

        $this->load->view('templates/app_footer');

        $this->load->view('templates/footer');

        return;



    }



    public function home($page = "home", $data = [])

    {

        if(!isset($data["lien"]))

        {

            $data["lien"] = "femmes";

        }

        $data["page"] = $page;

        $data["lg"] = $this->lg;

        $data["footer"] = $this->footer;



        $data["lg"] = $this->lg;

        $data["categories"] = $this->article_model->get_categories_complete(0, 100);

        $data["recents"] = $this->article_model->get_recents(0, 20);

        $data["partners"] = $this->article_model->get_partners(0, 1000);



        $art = $this->article_model->get_une(0, 1);

        if($art->img1 != "")

            $art->photos[] = $art->img1;

        if($art->img2 != "")

            $art->photos[] = $art->img2;

        if($art->img3 != "")

            $art->photos[] = $art->img3;

        if($art->geoloc != "")

            $art->photos[] = $art->geoloc;

        $data["art"] = $art;



//        $data["agents"] = $this->article_model->get_agents(0, 4);



        $this->load->view('templates/header', $data);

//        $this->load->view('templates/paiement_error');

        $this->load->view('templates/menu_p');

        $this->load->view('templates/menu_cat');

        $this->load->view('templates/slide');

        $this->load->view('templates/recent');

        $this->load->view('templates/chief');

        $this->load->view('templates/agent');

        $this->load->view('templates/playstore');

        $this->load->view('templates/avantage');

        $this->load->view('templates/category');

        $this->load->view('templates/partners');

        $this->load->view('templates/app_footer');

        $this->load->view('templates/footer');

        return;



    }



    public function test_mail_get()

    {



        $this->adresse = base_url();

        $user = $this->admin_model->existing_account("nouyepsteve@gmail.com");



        $data = (array) $user;

        $data["email"] = "nouyepsteve@gmail.com";

        $data["token"] = time();

        //        envoi du mail

        $data["lien"] = $this->adresse."activation/".$data["token"];

//        $data["lien"] = "";



        //        envoi du mail d'activation de compte

        /****** selection de la langue *****/

        $langue_defaut = 1;

        $titre = t("created_account");

        $template = "newsletter_add";



        //        réponse au client



        $mail = false;



        if (base_url() == "http://localhost/ulif/")

        {

            echo "Déjà ici mail = false 2";



            $mail = 1;

        }else

        {

//            echo "Déjà ici mail = false 3";

//            print_r($data);

            $mail = $this->mailer->sendMail("nouyepsteve@gmail.com", $titre, $data, $template);

            $mail = $this->mailer->sendMail("nouyepsteve@yahoo.fr", $titre, $data, $template);

//            die();

        }



//        echo "Déjà ici mail = false 4";

//        die();





        if($mail)

        {

//            print_r($user);

            echo "Mail envoyé les deux";

            return;

        }else

        {

            print_r($user);

            return;

        }

    }





    public function home_u($page = "home", $data = [])

    {

        $data["title"] = $page;

        $data["categories"] = $this->admin_model->get_categories(0, 10);

        $data["testis"] = $this->admin_model->get_testimonies(0, 10);

        $data["partners"] = $this->admin_model->get_partners(0, 10);

        $data["faqs"] = $this->admin_model->get_faqs(0, 5);

        $data["lg"] = $this->lg;

        $data["modules"] = $this->admin_model->get_modules(0, 100);

        $data["citation"] = $this->admin_model->get_citation_today(date("Y-m-d"));





        $this->load->view('templates/header', $data);

        $this->load->view('templates/menu_principal');

        $this->load->view('templates/section_principal');

        $this->load->view('templates/section_categories');

        $this->load->view('templates/section_cours');

        $this->load->view('templates/section_works');

        $this->load->view('templates/section_citation');

        $this->load->view('templates/section_partner');

        $this->load->view('templates/section_temoignages');

        $this->load->view('templates/section_faq');

        $this->load->view('templates/app_footer');

        $this->load->view('templates/footer');

        return;



    }



    public function connexion_get($page="connexion")

    {

        $this->check_cookie();



//        var_dump($_SESSION['user_tmp']);



        $data["title"] = $page;

        $data["lg"] = $this->lg;

        $data["footer"] = $this->footer;



        $this->load->view('templates/header', $data);

        $this->load->view('pages/connexion');
        $this->load->view('templates/auth_footer');

        return;



    }



//    orienter l'utilisateur vers son plan d'abonnement

    public function abonnement_get($page="connexion")

    {

        $data["title"] = $page;

        $data["lg"] = $this->lg;

        $data["footer"] = $this->footer;





        if (!isset($_SESSION["id_user"]))

        {

            $this->session->set_flashdata('message',t('register_to_subscribe'));



            redirect('connexion');



        }else

        {

            if($_SESSION["type_compte"] == "user")

            {

                $this->session->set_flashdata('message',t('choose_plan'));

                $_SESSION["message"] = t('choose_plan');

                redirect("u/dashboard");

                return;

            }else

            {

                $this->session->set_flashdata('message',t('admin_dont_need_plan'));

                $_SESSION["message"] = t('admin_dont_need_plan');

                redirect("a/adashboard");

                return;

            }

        }

    }





//    préparer le paiement d'un document



//    orienter l'utilisateur vers son plan d'abonnement

    public function pay_post()

    {

        $page = "pay";

        $data["title"] = $page;

        $data["lg"] = $this->lg;

        $data["footer"] = $this->footer;



        if (!isset($_SESSION["id_user"]))

        {

            $this->session->set_flashdata('message',t('connect_to_buy'));

            redirect('connexion');

            return;



        }else

        {

//            débloquer pour les tests (changer == par !=)

            if($_SESSION["type_compte"] == "user")

            {

//                déterminer le type de paiement

                $data = $this->post();

                $message = t('check_info_paiement');



/*                if($data["prix"] == 0)

                {

                    $message = "Ce cours est gratuit !";

                    $this->session->set_flashdata('message',$message);

                    $_SESSION["message"] = $message;

                    redirect("u/course");

                }*/



                if ($data["version"] == "adhesion")

                {

                    $id_plan = isset($data["id_plan"]) ? intval($data["id_plan"]) : 0;

                    $plan = $this->plan_model->get_plan_by_id($id_plan);

                    if (!$plan)

                    {

                        $this->session->set_flashdata('message', t('choose_plan'));

                        redirect("u/dashboard");

                        return;

                    }

                    $page = "pay_adhesion";

                    $message = t('info_adhesion');

                    $this->session->set_flashdata('message',$message);

                    $_SESSION["message"] = $message;

                    $data["title"] = $page;

                    $data["plan"] = $plan;

                    $data["prix"] = $plan->prix;
                   

                    $data["prix"] = $plan->prix;




                    $data["devise"] = $plan->devise;

                    $data["duree_mois"] = $plan->duree_mois;

                    $module = $this->admin_model->get_module_data_id($data['data_id']);

                    $data['module'] = $module;

                    $data["reduction"] = 0;

                    $data["version"] = "adhesion";

                    $data["id_plan"] = $plan->id_plan;

                    $data["lg"] = $this->lg;

                    $data["footer"] = $this->footer;

                    $this->load->view('templates/header', $data);

                    $this->load->view('templates/menu_principal');

                    $this->load->view('pages/'.$page);

                    $this->load->view('templates/app_footer');

                    $this->load->view('templates/footer');

                    return;



                }else

                {

//                    Il s'agit de l'achat d'un livre, d'une vidéo ou d'un audio

                    $update_abonnement = "";

                    $reduction = 0;

                    if($_SESSION["niveau_adhesion"] == 1)

                    {

                        $update_abonnement = t('info_adhesion_m');

                    }else

                    {

                        $update_abonnement = t('promo_adhesion');

                        $reduction = 50;

                    }



                    $message = $update_abonnement;





                    $page = "pay";



                    $this->session->set_flashdata('message',$message);

                    $_SESSION["message"] = $message;



                    $data = $this->post();

                    $data["title"] = $page;

                    $module = $this->admin_model->get_module_data_id($data['data_id']);

                    $data['module'] = $module;

                    $data["prix"] = ceil($module->prix / 2);



                    $this->load->view('templates/header', $data);

                    $this->load->view('templates/menu_principal');

                    $this->load->view('pages/'.$page);

                    $this->load->view('templates/app_footer');

                    $this->load->view('templates/footer');

                    return;

                }



            }else

            {

                $this->session->set_flashdata('message',t('admin_dont_need_to_buy'));

                $_SESSION["message"] = t('admin_dont_need_to_buy');

                redirect("a/adashboard");

                return;

            }

        }

    }



    public function collect_paiement_get($amount=5, $from='237656193199', $description="Test", $external_reference = "ID_Paiement_ulif", $operation="livre")

    {

        $lien = "https://campay.net/api/collect/";



        $parameters_array = array(

            "amount" => $amount,

            "from" => $from,

            "description" => $description,

            "external_reference" => $external_reference, //AN-18.08.24 - adding a timestampt to make the reference unique. ifit is not, campay may return the same response

            "currency" => "XAF",

            "extra_first_name" => $operation

        );



        $parameters = json_encode($parameters_array);



        $curl = curl_init();



        curl_setopt_array($curl, array(

            CURLOPT_URL => $lien,

            CURLOPT_RETURNTRANSFER => true,

            CURLOPT_ENCODING => '',

            CURLOPT_MAXREDIRS => 10,

            CURLOPT_TIMEOUT => 0,

            CURLOPT_FOLLOWLOCATION => true,

            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,

            CURLOPT_CUSTOMREQUEST => 'POST',

            CURLOPT_POSTFIELDS => $parameters,

            CURLOPT_HTTPHEADER => array(

                'Authorization: Token '.$this->token_permanent_api_d,

                'Content-Type: application/json'

            ),

        ));



        $response = curl_exec($curl);

        $err = curl_error($curl);

        curl_close($curl);



        $message = "";

        if($err)

        {

            $message = "Erreur de communication avec le serveur de l'opérateur";

            $_SESSION["message"] = $message;

            return false;

        }else

        {

//      "Communication établie";

//      Il faut récupérer

            return json_decode($response, true);

        }

    }

    public function collect_paiement($amount=5, $from='237656193199', $description="Test", $external_reference = "ID_Paiement_ulif")

    {

        $lien = "https://campay.net/api/collect/";



        $parameters_array = array(

            "amount" => $amount,

            "from" => $from,

            "description" => $description,

            "external_reference" => $external_reference . "-" . time(), //AN-18.08.24 - adding a timestampt to make the reference unique. ifit is not, campay may return the same response

            "currency" => "XAF"

        );



        $parameters = json_encode($parameters_array);



        $curl = curl_init();



        curl_setopt_array($curl, array(

            CURLOPT_URL => $lien,

            CURLOPT_RETURNTRANSFER => true,

            CURLOPT_ENCODING => '',

            CURLOPT_MAXREDIRS => 10,

            CURLOPT_TIMEOUT => 0,

            CURLOPT_FOLLOWLOCATION => true,

            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,

            CURLOPT_CUSTOMREQUEST => 'POST',

            CURLOPT_POSTFIELDS => $parameters,

            CURLOPT_HTTPHEADER => array(

                'Authorization: Token '.$this->token_permanent_api_d,

                'Content-Type: application/json'

            ),

        ));



        $response = curl_exec($curl);

        $err = curl_error($curl);

        curl_close($curl);



		log_message('all', 'cURL URL: ' . curl_getinfo($curl, CURLINFO_EFFECTIVE_URL));

		log_message('all', 'cURL POST Fields: ' . $parameters);

		log_message('all', 'cURL Response: ' . $response);

		log_message('all', 'cURL HTTP Code: ' . curl_getinfo($curl, CURLINFO_HTTP_CODE));

		

        $message = "";

        if($err)

        {

            $message = t('failed_to_join_server');

            $_SESSION["message"] = $message;

            return false;

        }else

        {

//      "Communication établie";

//      Il faut récupérer

            return json_decode($response, true);

        }

    }



    public function payout_commission($amount, $to_number, $description, $external_reference)

    {

        $lien = "https://campay.net/api/withdraw/";



        $parameters_array = array(

            "amount" => $amount,

            "to" => $to_number,

            "description" => $description,

            // Cette référence est volontairement stable : CamPay peut ainsi
            // dédupliquer une relance et nous pouvons rapprocher le paiement.
            "external_reference" => $external_reference,

            "currency" => "XAF"

        );



        $parameters = json_encode($parameters_array);



        $curl = curl_init();



        curl_setopt_array($curl, array(

            CURLOPT_URL => $lien,

            CURLOPT_RETURNTRANSFER => true,

            CURLOPT_ENCODING => '',

            CURLOPT_MAXREDIRS => 10,

            CURLOPT_CONNECTTIMEOUT => 8,

            CURLOPT_TIMEOUT => 30,

            CURLOPT_FOLLOWLOCATION => true,

            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,

            CURLOPT_CUSTOMREQUEST => 'POST',

            CURLOPT_POSTFIELDS => $parameters,

            CURLOPT_HTTPHEADER => array(

                'Authorization: Token '.$this->token_permanent_api_d,

                'Content-Type: application/json'

            ),

        ));



        $response = curl_exec($curl);

        $err = curl_error($curl);

        $http_code = (int) curl_getinfo($curl, CURLINFO_HTTP_CODE);

        curl_close($curl);



        log_message('all', 'cURL URL (Withdraw): ' . $lien);

        log_message('all', 'cURL POST Fields (Withdraw): ' . $parameters);

        log_message('all', 'cURL Response (Withdraw): ' . $response);



        if($err || $http_code < 200 || $http_code >= 300)

        {

            log_message('error', 'cURL Error (Withdraw): HTTP ' . $http_code . ' ' . $err);

            return false;

        }else

        {

            return json_decode($response, true);

        }

    }



    private function campay_transaction($reference)
    {
        $reference = trim((string) $reference);
        if ($reference === '' || empty($this->token_permanent_api_d)) {
            return false;
        }

        $curl = curl_init();
        curl_setopt_array($curl, array(
            CURLOPT_URL => 'https://campay.net/api/transaction/' . rawurlencode($reference) . '/',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_CONNECTTIMEOUT => 8,
            CURLOPT_TIMEOUT => 20,
            CURLOPT_HTTPHEADER => array(
                'Authorization: Token ' . $this->token_permanent_api_d,
                'Accept: application/json'
            )
        ));

        $response = curl_exec($curl);
        $error = curl_error($curl);
        $http_code = (int) curl_getinfo($curl, CURLINFO_HTTP_CODE);
        curl_close($curl);

        if ($error || $http_code < 200 || $http_code >= 300) {
            log_message('error', 'CamPay status error for ' . $reference . ': HTTP ' . $http_code . ' ' . $error);
            return false;
        }

        $transaction = json_decode($response, true);
        return is_array($transaction) ? $transaction : false;
    }

    private function campay_json_response($status_code, $data)
    {
        $this->output
            ->set_status_header($status_code)
            ->set_content_type('application/json', 'utf-8')
            ->set_output(json_encode($data));
    }

    public function campay_status_get()
    {
        if (empty($_SESSION['id_user'])) {
            $this->campay_json_response(401, array('status' => 'UNAUTHORIZED'));
            return;
        }

        $reference = trim((string) $this->input->get('reference', true));
        $paiement = $reference !== '' ? $this->admin_model->get_paiement($reference) : null;
        if (!$paiement || (int) $paiement->id_user !== (int) $_SESSION['id_user']) {
            $this->campay_json_response(404, array('status' => 'NOT_FOUND'));
            return;
        }

        $transaction = $this->campay_transaction($reference);
        if (!$transaction) {
            $this->campay_json_response(502, array('status' => 'UNAVAILABLE'));
            return;
        }

        $status = strtoupper(trim((string) ($transaction['status'] ?? 'PENDING')));
        $finalized = false;
        if ($status === 'SUCCESSFUL') {
            $finalized = $this->finalize_campay_payment($paiement, $transaction);
        }

        $this->campay_json_response(200, array(
            'status' => $status,
            'finalized' => $finalized,
            'redirect_url' => site_url($this->lg . '/u/dashboard')
        ));
    }

    public function pay_notification_post()
    {
        $this->process_campay_notification();
    }

    public function pay_notification_get()
    {
        $this->process_campay_notification();
    }

    private function process_campay_notification()
    {
        $payload = json_decode($this->input->raw_input_stream, true);
        if (!is_array($payload)) {
            $payload = array();
        }
        $reference = trim((string) (
            $payload['reference']
            ?? $this->input->post('reference', true)
            ?? $this->input->get('reference', true)
            ?? ''
        ));

        $paiement = $reference !== '' ? $this->admin_model->get_paiement($reference) : null;
        if (!$paiement) {
            $this->campay_json_response(404, array('status' => 'NOT_FOUND'));
            return;
        }

        // Ne jamais faire confiance au statut envoyé au callback : on le
        // confirme directement auprès de CamPay avec le jeton serveur.
        $transaction = $this->campay_transaction($reference);
        if (!$transaction) {
            $this->campay_json_response(502, array('status' => 'UNAVAILABLE'));
            return;
        }

        $status = strtoupper(trim((string) ($transaction['status'] ?? 'PENDING')));
        $finalized = $status === 'SUCCESSFUL'
            ? $this->finalize_campay_payment($paiement, $transaction)
            : false;

        $this->campay_json_response(200, array('status' => $status, 'finalized' => $finalized));
    }

    private function finalize_campay_payment($paiement, $transaction)
    {
        $payment_id = (int) $paiement->id_paiement;
        if ((int) $paiement->etat === 1) {
            $this->refresh_campay_subscription_session($paiement->id_user);
            $this->process_campay_affiliation($paiement);
            return true;
        }

        $provider_reference = trim((string) ($transaction['reference'] ?? $paiement->code_transaction));
        if ($provider_reference !== (string) $paiement->code_transaction
            || strtoupper((string) ($transaction['status'] ?? '')) !== 'SUCCESSFUL') {
            log_message('error', 'CamPay verification mismatch for payment ' . $payment_id);
            return false;
        }

        if (isset($transaction['amount'])
            && abs((float) $transaction['amount'] - (float) $paiement->prix_achat) > 0.01) {
            log_message('error', 'CamPay amount mismatch for payment ' . $payment_id);
            return false;
        }

        $user = $this->admin_model->get_user($paiement->id_user);
        if (!$user) {
            log_message('error', 'CamPay payment user not found: ' . $paiement->id_user);
            return false;
        }

        $payment_data = array(
            'etat' => 1,
            'campay' => (string) ($transaction['code'] ?? $provider_reference)
        );
        $user_data = array();

        if ((string) $paiement->type === 'livre') {
            $module = $this->admin_model->get_module($paiement->id_module);
            if ($module) {
                $download_field = 't_' . strtolower((string) $paiement->version);
                if (isset($module->{$download_field})) {
                    $payment_data['lien_download'] = $module->{$download_field};
                }
            }
        } else {
            $version = strtolower(trim((string) ($paiement->version ?? '')));
            $type = strtolower(trim((string) ($paiement->type ?? '')));
            $id_plan = (int) ($paiement->id_plan ?? 0);

            // Détection dynamique (Dev, Preprod, Prod) sans ID en dur
            $is_annual = false;

            // 1. Détection via la table subscription_plans en BD
            if ($id_plan > 0) {
                $plan_obj = $this->plan_model->get_plan_by_id($id_plan);
                if ($plan_obj) {
                    $duree = (int) ($plan_obj->duree_mois ?? 0);
                    $nom = strtolower((string) ($plan_obj->nom_plan ?? ''));
                    if ($duree >= 12 || strpos($nom, 'annuel') !== false || strpos($nom, 'annual') !== false) {
                        $is_annual = true;
                    }
                }
            }

            // 2. Détection via la chaîne $version (e.g. "Annuel XAF", "Annuel EUR", "annuel")
            if (!$is_annual) {
                $is_annual = (strpos($version, 'annuel') !== false || strpos($version, 'annual') !== false);
            }

            // 3. Pour CamPay, l'offre par défaut d'adhésion/abonnement est le plan annuel (12 mois)
            if (!$is_annual && ($type === 'adhesion' || $type === 'abonnement' || $version === 'adhesion')) {
                if ($id_plan > 0) {
                    $plan_check = $this->plan_model->get_plan_by_id($id_plan);
                    if (!$plan_check || (int) ($plan_check->duree_mois ?? 0) !== 1) {
                        $is_annual = true;
                    }
                } else {
                    $is_annual = true;
                }
            }
            $extension_days = $is_annual ? 395 : 37;
            $current_end = !empty($user->date_fin_abonnement) ? strtotime($user->date_fin_abonnement) : false;
            $extension_start = ($current_end !== false && $current_end > time()) ? $current_end : time();
            $user_data = array(
                'niveau_adhesion' => $is_annual ? 3 : 2,
                'etat' => 1,
                'date_fin_abonnement' => date('Y-m-d H:i:s', strtotime('+' . $extension_days . ' days', $extension_start))
            );
            if (empty($user->date_abonnement)) {
                $user_data['date_abonnement'] = date('Y-m-d H:i:s');
            }
        }

        $this->db->trans_begin();
        if (!$this->admin_model->claim_pending_paiement($payment_id)) {
            $this->db->trans_rollback();
            $latest = $this->admin_model->get_paiement_id($payment_id);
            if ($latest && (int) $latest->etat === 1) {
                $this->refresh_campay_subscription_session($paiement->id_user);
                $this->process_campay_affiliation($latest);
                return true;
            }
            return false;
        }

        $user_updated = empty($user_data) || $this->admin_model->update_user($user_data, $paiement->id_user);
        $payment_updated = $this->admin_model->update_paiement($payment_id, $payment_data);
        if (!$user_updated || !$payment_updated || $this->db->trans_status() === false) {
            $this->db->trans_rollback();
            log_message('error', 'CamPay activation transaction failed for payment ' . $payment_id);
            return false;
        }
        $this->db->trans_commit();

        $this->refresh_campay_subscription_session($paiement->id_user);
        $this->send_campay_confirmation($paiement, $user, $payment_data);
        $this->process_campay_affiliation($paiement, $user);
        return true;
    }

    private function refresh_campay_subscription_session($user_id)
    {
        if (!empty($_SESSION['id_user']) && (int) $_SESSION['id_user'] === (int) $user_id) {
            $user = $this->admin_model->get_user($user_id);
            if ($user) {
                $_SESSION['niveau_adhesion'] = $user->niveau_adhesion;
                $_SESSION['date_fin_abonnement'] = $user->date_fin_abonnement;
            }
        }
    }

    private function send_campay_confirmation($paiement, $user, $payment_data)
    {
        try {
            $link = $payment_data['lien_download'] ?? null;
            $this->mailer->sendMail_paiement(
                $user->email,
                t('paiement_state'),
                array('nom' => trim($user->nom . ' ' . $user->prenom), 'message' => t('paiement_message')),
                'paiement',
                $link
            );
        } catch (Exception $e) {
            log_message('error', 'CamPay confirmation email error: ' . $e->getMessage());
        }

        try {
            $this->load->library('facebookcapi');
            $this->facebookcapi->send_event('Purchase', array(
                'email' => $user->email ?? '', 'phone' => $user->telephone ?? '',
                'first_name' => $user->prenom ?? '', 'last_name' => $user->nom ?? ''
            ), array(
                'value' => (float) ($paiement->prix_achat ?? 0), 'currency' => 'XAF',
                'content_name' => $paiement->type ?? $paiement->version ?? 'Adhesion'
            ));
        } catch (Exception $e) {
            log_message('error', 'FB CAPI CamPay Purchase error: ' . $e->getMessage());
        }
    }

    private function process_campay_affiliation($paiement, $user = null)
    {
        $code = trim((string) ($paiement->affiliated_code ?? $_SESSION['affiliation_code'] ?? $_SESSION['affiliated_code'] ?? ''));
        if ($code === '') {
            return;
        }

        $external_reference = 'PAYOUT-' . (int) $paiement->id_paiement;
        $existing_affiliation = $this->admin_model->get_affiliation_by_payout_transaction_id($external_reference);
        if ($existing_affiliation
            && ((int) $existing_affiliation->is_regularized === 1
                || !empty($existing_affiliation->campay_payout_reference))) {
            return;
        }

        $affiliate = $this->admin_model->get_affiliate_user($code);
        $user = $user ?: $this->admin_model->get_user($paiement->id_user);
        if (!$affiliate || !$user || (int) $affiliate->id_user === (int) $paiement->id_user) {
            return;
        }

        $phone = preg_replace('/\D+/', '', (string) ($affiliate->telephone ?? ''));
        if (strpos($phone, '00') === 0) {
            $phone = substr($phone, 2);
        }
        if (strlen($phone) === 9) {
            $phone = '237' . $phone;
        }
        if (!preg_match('/^2376\d{8}$/', $phone)) {
            log_message('error', 'Invalid affiliate payout phone for user ' . $affiliate->id_user);
            return;
        }

        $plan = $this->admin_model->get_first_subscription_plan();
        $rate = !empty($plan->commission_percentage) ? (float) $plan->commission_percentage / 100 : 0.20;
        $commission = round((float) $paiement->prix_achat * $rate, 2);
        if ($commission <= 0) {
            return;
        }

        // Réserver la commission avant l'appel externe empêche deux callbacks
        // concurrents de déclencher deux retraits CamPay.
        if (!$existing_affiliation) {
            $affiliation_id = $this->admin_model->add_affiliate(array(
                'affiliated_user_id' => $affiliate->id_user,
                'affiliated_code' => $code,
                'subscriber_id' => $paiement->id_user,
                'is_regularized' => 0,
                'subscription_date' => date('Y-m-d H:i:s'),
                'paid_out_amount' => $commission,
                'payout_transaction_id' => $external_reference
            ));
            if (!$affiliation_id) {
                return;
            }
        }

        $initials = strtoupper(substr(trim((string) $user->prenom), 0, 1) . substr(trim((string) $user->nom), 0, 1));
        $response = $this->payout_commission($commission, $phone, 'Commission ulif.app ' . $initials, $external_reference);
        $status = strtoupper((string) ($response['status'] ?? ''));
        $payout_reference = trim((string) ($response['reference'] ?? ''));
        if (!$response || $payout_reference === '' || $status === 'FAILED') {
            log_message('error', 'CamPay affiliate payout failed for payment ' . $paiement->id_paiement . ': ' . json_encode($response));
            return;
        }

        $this->admin_model->update_affiliation_by_payout_transaction_id($external_reference, array(
            'is_regularized' => 1,
            'campay_payout_reference' => $payout_reference,
            'paid_out_date' => date('Y-m-d H:i:s')
        ));

        try {
            $this->load->library('Mailer');
            @$this->mailer->sendMailMessage($affiliate->email,
                'Nouveau Parrainage Réussi - Commission: ' . $commission . ' XAF - ulif.app',
                array(
                    'username' => trim($affiliate->prenom . ' ' . $affiliate->nom),
                    'referred_name' => trim($user->prenom . ' ' . $user->nom),
                    'commission_amount' => $commission,
                    'dashboard_url' => base_url() . 'fr/u/dashboard'
                ), 'affiliation_used');
        } catch (Exception $e) {
            log_message('error', 'CamPay affiliation email error: ' . $e->getMessage());
        }

        if (isset($_SESSION['affiliation_code']) && $_SESSION['affiliation_code'] === $code) {
            unset($_SESSION['affiliation_code']);
        }
    }

    public function handlePayment($amount = 100, $currency="usd", $token="token", $description="description opération")

    {

        require_once('application/libraries/stripe-php/init.php');



        \Stripe\Stripe::setApiKey($this->config->item('stripe_secret'));



        \Stripe\Charge::create ([

            "amount" => 100 * 120,

            "currency" => "inr",

            "source" => $this->input->post('stripeToken'),

            "description" => "Dummy stripe payment."

        ]);



        $this->session->set_flashdata('success', t('paiement_successful'));



//        redirect('pay', 'refresh');

    }





    // Lancer le paiement chez un opérateur

    public function pay_version_post()
    {
        // LOG: Start of method and incoming POST data
        log_message('debug', '--- START pay_version_post ---');
        $data = $this->post();
        log_message('debug', 'POST Data received: ' . json_encode($data));

        $page = "payback";
        $data["title"] = $page;

        if (!isset($_SESSION["id_user"]))
        {
            log_message('debug', 'User not logged in, redirecting to connexion.');
            $this->session->set_flashdata('message',t('connect_to_buy'));
            redirect('connexion');

        }else
        {
            log_message('debug', 'User logged in. ID: ' . $_SESSION["id_user"] . ', Type: ' . $_SESSION["type_compte"]);

            if($_SESSION["type_compte"] == "user")
            {

                $id_plan = isset($data["id_plan"]) ? intval($data["id_plan"]) : 0;

                $plan = $this->plan_model->get_plan_by_id($id_plan);

                if (!$plan)

                {

                    $this->session->set_flashdata('message', t('choose_plan'));

                    redirect("u/dashboard");

                    return;

                }

                $data["prix"] = $plan->prix;

                $data["devise"] = $plan->devise;

                $data["lg"] = $this->lg;
                $data["footer"] = $this->footer;
                $data["telephone"] = "237".$data["telephone"];

                log_message('debug', 'Initiating collect_paiement for amount: ' . $data["prix"] . ' and phone: ' . $data["telephone"]);
                $paiement = $this->collect_paiement($data["prix"], $data["telephone"], "Achat de ".$data["version"], $data["id_module"]);

                if($paiement)
                {
                    log_message('debug', 'Payment initiated successfully. Reference: ' . $paiement["reference"]);

                    $data_new["etat"] = 0;
                    $data_new["id_user"] = $_SESSION["id_user"];
                    $data_new["id_module"] = $data["id_module"];
                    $data_new["prix_achat"] = $data["prix"];
                    $data_new["type"] = $data["type"];
                    $data_new["id_plan"] = $id_plan;
                    $data_new["version"] = (!empty($plan) && !empty($plan->nom_plan)) ? $plan->nom_plan : $data["version"];
                    $data_new["code_transaction"] = $paiement["reference"];
                    $data_new["uuid"] = $paiement["reference"];
                    $data_new["operator"] = $paiement["operator"] ?? "Orange";
                    $data_new["date_transaction"] = date("Y-m-d H:i:s");
                    $data_new["affiliated_code"] = !empty($data["affiliated_code"])
                        ? trim((string) $data["affiliated_code"])
                        : ($_SESSION["affiliation_code"] ?? null);

                    $this->admin_model->add_paiement($data_new);
                    log_message('debug', 'Payment record added to DB: ' . json_encode($data_new));

                    // Track InitiateCheckout in Facebook CAPI
                    try {
                        log_message('debug', 'Sending Facebook CAPI Event [InitiateCheckout]...');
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
                        log_message('error', 'FB CAPI operator InitiateCheckout error: ' . $e->getMessage());
                    }

                    $ussd_code = isset($paiement["ussd_code"])
                        ? trim((string) $paiement["ussd_code"])
                        : '';

                    if ($ussd_code !== '') {
                        $message = t('please_1').$ussd_code.t("please_2");
                    } else {
                        // CamPay peut déclencher directement la demande Mobile Money
                        // sans renvoyer de code USSD dans la réponse d'initialisation.
                        $message = t('payment_request_sent_to_phone');
                        log_message('debug', 'CamPay collect response has no ussd_code; mobile push request initiated.');
                    }

                    $this->session->set_flashdata('message',$message);
                    $_SESSION["message"] = $message;

                    $data["title"] = $page;
                    $data["reference"] = $paiement["reference"];
                    $this->load->view('templates/header', $data);
                    $this->load->view('templates/menu_principal');
                    $this->load->view('pages/'.$page);
                    $this->load->view('templates/app_footer');

                    // BUGFIX: Stocker le code d'affiliation en session pour le récupérer après confirmation du paiement
                    log_message('debug', 'Checking for affiliated_code in POST data...');
                   /*ULPHAZ2-153 anguemnang - 14.04.2026 - the session is not reliable. use the db instead
                    if(isset($data['affiliated_code']) && $data['affiliated_code'] != null && $data['affiliated_code'] != "") 
                    {
                        $_SESSION['affiliated_code'] = $data['affiliated_code'];
                        log_message('debug', 'Affiliate code SET in session: ' . $_SESSION['affiliated_code']);
                    } else {
                        // LOG: If it hits this block, the frontend form is NOT sending the code.
                        log_message('debug', 'No valid affiliated_code found in POST data. Value is: ' . (isset($data['affiliated_code']) ? $data['affiliated_code'] : 'NOT SET'));
                    }*/

                    $this->load->view('templates/footer');
                    log_message('debug', '--- END pay_version_post (Success Branch) ---');
                    return;

                }else
                {
                    log_message('error', 'Payment initiation failed.');
                    $page = "pay";
                    $message = t("error_paiement");
                    $this->session->set_flashdata('message',$message);
                    $_SESSION["message"] = $message;
                    $data["title"] = $page;
                    $data["lg"] = $this->lg;
                    $data["footer"] = $this->footer;


                    if($data["type"] == "livre")
                    {
                        $page = "pay";
                        $module = $this->admin_model->get_module_data_id($data['data_id']);
                        $data['module'] = $module;
                        $data["reduction"] = 50;
                        $data["prix"] = ceil($module->prix / 2);

                    }else
                    {
                        $page = "pay_adhesion";
                    }


                    $this->load->view('templates/header', $data);
                    $this->load->view('templates/menu_principal');
                    $this->load->view('pages/'.$page);
                    $this->load->view('templates/app_footer');
                    $this->load->view('templates/footer');
                    log_message('debug', '--- END pay_version_post (Payment Failed Branch) ---');
                    return;
                }

            }else
            {
                log_message('debug', 'Admin tried to buy. Redirecting.');
                $this->session->set_flashdata('message',t('admin_dont_need_to_buy'));
                $_SESSION["message"] = t("admin_dont_need_to_buy");
                redirect("a/adashboard");
                return;
            }
        }
    }



    //    Déconnecter un utilisateur

    public function deconnexion_get($page="connexion")

    {

        $data["title"] = $page;

        // Une déconnexion manuelle met aussi fin à la session sauvegardée.
        $this->clearRememberCookies();
        set_cookie($this->manualLogoutCookie, 1, $this->cookieExpTime);

        // Détruit les données et le cookie de session gérés par CodeIgniter.
        $this->session->sess_destroy();

        redirect('index');

    }



//    Accéder à l'espace utilisateur en fonction du type de compte

    public function myspace_get($page="connexion")

    {

        $data["title"] = $page;

        $data["lg"] = $this->lg;

        $data["footer"] = $this->footer;



        if (!isset($_SESSION["id_user"]))

        {

            $this->session->set_flashdata('message',t('connect_yourself'));

            redirect('connexion');



        }else

        {

            if($_SESSION["type_compte"] == "user")

            {

                $this->session->set_flashdata('message',t('youre_logged'));

                $_SESSION["message"] = t("youre_logged");

                redirect("u/dashboard");

                return;

            }else

            {

                $this->session->set_flashdata('message', t("youre_logged"));

                $_SESSION["message"] = t("youre_logged");

                redirect("a/adashboard");

                return;

            }

        }

    }

//    ULPHAZ2-65   - Accountant Page - As accountant I want to have a page where I can see and perform actions related to affliation

    public function comptable_space($page="comptable")

    {

        $data["title"] = $page;

        $data["lg"] = $this->lg;

        $data["footer"] = $this->footer;

        

        if (!isset($_SESSION["id_user"]))

        {

            $this->session->set_flashdata('message',t('connect_yourself'));

            redirect('connexion');



        }else

        {

            if($_SESSION["type_compte"] == "admin")

            {

                $this->session->set_flashdata('message',t('youre_logged'));

                $_SESSION["message"] = t("youre_logged");

                redirect("a/comptable");

                return;

            }else

            {

                $this->session->set_flashdata('message', t("youre_logged"));

                $_SESSION["message"] = t("youre_logged");

                redirect("a/adashboard");

                return;

            }

        }

    }



//----------------------------------------------------------------------------

    public function inscription_get($page="inscription")

    {

        $affiliate_code = trim((string) (
            $this->input->get('affiliation_code', true)
            ?: $this->input->get('codeAffiliation', true)
        ));
        if ($affiliate_code !== ''
            && preg_match('/^[A-Za-z0-9_-]{3,100}$/', $affiliate_code)
            && $this->admin_model->get_affiliate_user($affiliate_code)) {
            $_SESSION['affiliation_code'] = $affiliate_code;
        }



        $data["title"] = $page;

        $data["lg"] = $this->lg;

        $data["footer"] = $this->footer;



        $num1 = rand(1, 10);

        $num2 = rand(1, 10);

        $_SESSION['captcha_result'] = $num1 + $num2;

        $data['captcha_num1'] = $num1;

        $data['captcha_num2'] = $num2;



        $this->load->view('templates/header', $data);

        $this->load->view('pages/inscription');
        $this->load->view('templates/auth_footer');

        return;



    }



    // Accès à la page A propos

    // Accès à la page À propos
    public function about_get($page="about")

    {

        $data["title"] = $page;

        $data["lg"] = $this->lg;

        $data["footer"] = $this->footer;

        $data["plans"] = $this->plan_model->get_active_plans();

        // Données dynamiques pour la page about
        $data["partners"] = $this->admin_model->get_partners(0, 100);
        $data["testis"] = $this->admin_model->get_testimonies(0, 100);
        $data["modules"] = $this->admin_model->get_modules(0, 100);
        $data["citation"] = $this->admin_model->get_citation_today(date("Y-m-d"));

        $this->load->view('templates/header', $data);

        $this->load->view('templates/menu_principal');

        $this->load->view('pages/about');

        $this->load->view('templates/app_footer');

        $this->load->view('templates/footer');

        return;

    }



    // Accès à la page 404

    public function not_found($page="connexion")

    {

        $data["title"] = $page;

        $data["lg"] = $this->lg;

        $data["footer"] = $this->footer;



        if(isset($_SESSION["id_user"]))

        {

            $_SESSION["message"] = t("not_found_page");

            if($_SESSION["type_compte"] == "admin")

            {

                redirect("a/adashboard");

            }else

            {

                redirect("u/dashboard");

            }

        }else

        {

            if(isset($_SESSION["user_tmp"]))

            {

                $this->resend_link_get(1);

                $_SESSION["message"] = t("contact_admin_activation");



            }else

            {

                $_SESSION["message"] = t('expired_session');



            }

            redirect('connexion');

        }

        return;



    }



    // Stripe Success

    public function stripe_succcess_get($page="connexion")

    {

        // Ancien callback non vérifié : désactivé pour empêcher l'activation
        // d'un abonnement à partir d'une simple session PHP.
        $this->session->set_flashdata(
            'message',
            "Ce lien de confirmation Stripe a expiré. Le paiement sera vérifié automatiquement."
        );
        redirect(isset($_SESSION["id_user"]) ? "u/dashboard" : "connexion");
        return;

        $data["title"] = $page;

        $data["lg"] = $this->lg;

        $data["footer"] = $this->footer;



        if(isset($_SESSION["id_user"]))

        {

            if($_SESSION["type_compte"] == "admin")

            {

                redirect("a/adashboard");

            }else

            {

                if(isset($_SESSION["id_paiement"]))

                {

                    //            mise à jour du paiement et envoi du mail

                    //                Adhesion

//              Envoi le mail de l'adhesion

                    $titre = t('paiement_state');

                    $template = "paiement";

                    $new_data["message"] = t('paiement_message_adh');



                    $data_adhesion["date_abonnement"] = date("Y-m-d H:i:s");
                    $data_adhesion["niveau_adhesion"] = 3;
                    $data_adhesion["etat"] = 1;

                    $paiement = $this->admin_model->get_paiement_id($_SESSION["id_paiement"]);
                    $user = $this->admin_model->get_user($_SESSION["id_user"]);

//                Si c'est la première adhésion, inscrire la date d'adhésion. Dans le cas contraire, conserver la date en BD
                    if($user->date_abonnement)
                        unset($data_adhesion["date_abonnement"]);

//                Mise à jour du plan d'adhésion (Toujours annuel)
                    $nbre_jours_prolonge = 365+30;
                    $today = date("Y-m-d");
                    $td_2 = strtotime($today);
                    $unJour = 3600 * 24; // nombre de secondes dans une journée
                    $td_2 += $nbre_jours_prolonge * $unJour; // nbre_jours jours de plus
                    $data_adhesion["date_fin_abonnement"] = date("Y-m-d H:i:s", $td_2);
                    $_SESSION["niveau_adhesion"] = 3;
                    $this->admin_model->update_user($data_adhesion, $paiement->id_user);



                    $new_data["nom"] = $user->nom." ".$user->prenom;

                    $mail = $this->mailer->sendMail_paiement($user->email, $titre, $new_data, $template);



                    $new_data["etat"] = 1;

                    $state_paiement["etat"] = 1;

                    $update = $this->admin_model->update_paiement($_SESSION["id_paiement"], $state_paiement);

                    // Track Purchase in Facebook CAPI
                    try {
                        $this->load->library('facebookcapi');
                        $capi_user_data = [
                            'email' => $user->email ?? '',
                            'phone' => $user->telephone ?? '',
                            'first_name' => $user->prenom ?? '',
                            'last_name' => $user->nom ?? ''
                        ];
                        $capi_custom_data = [
                            'value' => (float)($paiement->prix_achat ?? 0),
                            'currency' => 'XAF',
                            'content_name' => $paiement->type ?? $paiement->version ?? 'Adhesion'
                        ];
                        $this->facebookcapi->send_event('Purchase', $capi_user_data, $capi_custom_data);
                    } catch (Exception $e) {
                        log_message('error', 'FB CAPI Stripe Purchase error: ' . $e->getMessage());
                    }

                    // BUGFIX 2-63: Enregistrer l'affiliation APRÈS confirmation du paiement
if(isset($_SESSION['affiliated_code']) && $_SESSION['affiliated_code'] != null && $_SESSION['affiliated_code'] != "")
{
    $userAffiliation = $this->admin_model->get_affiliate_user($_SESSION['affiliated_code']);
    if($userAffiliation != null && ($userAffiliation->id_user != $_SESSION['id_user']))
    {
        $plan = $this->admin_model->get_first_subscription_plan();
        $commission_rate = !empty($plan->commission_percentage) ? ((float)$plan->commission_percentage / 100) : 0.20;

        // Calculer la commission depuis la BD
        $commission = round($paiement->prix_achat * $commission_rate, 2);
                            
                            $data_code["affiliated_user_id"] = $userAffiliation->id_user;
                            $data_code["affiliated_code"] = $_SESSION['affiliated_code'];
                            $data_code["subscriber_id"] = $_SESSION["id_user"];
                            $data_code["is_regularized"] = false;  // À régulariser par l'admin
                            $data_code["subscription_date"] = date("Y-m-d H:i:s");
                            $data_code["paid_out_amount"] = $commission;
                            $data_code["paid_out_date"] = date("Y-m-d H:i:s");
                            $this->admin_model->add_affiliate($data_code);

                            // Send email to sponsor/affiliate
                            $this->load->library("Mailer");
                            $referred_name = (isset($_SESSION["prenom"]) ? $_SESSION["prenom"] : "") . " " . (isset($_SESSION["nom"]) ? $_SESSION["nom"] : "");
                            $mail_data = array(
                                "username" => $userAffiliation->prenom . " " . $userAffiliation->nom,
                                "referred_name" => $referred_name,
                                "commission_amount" => $commission,
                                "dashboard_url" => base_url() . "fr/u/dashboard"
                            );
                            @$this->mailer->sendMailMessage($userAffiliation->email, "Nouveau Parrainage Réussi - Commission: " . $commission . " XAF - ulif.app", $mail_data, "affiliation_used");
                        }
                        // Nettoyer la session
                        unset($_SESSION['affiliated_code']);
                    }

                    $_SESSION["message"] = t('paiement_message_connect');



                }else

                {

                    $_SESSION["message"] = t('paiement_failed_or_canceled');

                }



                redirect("u/dashboard");

            }

        }else

        {

            $_SESSION["message"] = t('expired_session');

            redirect('connexion');

        }

        return;



    }



    // Stripe Failed

    public function stripe_cancel_get($page="connexion")

    {

        $data["title"] = $page;

        $data["lg"] = $this->lg;

        $data["footer"] = $this->footer;



        if(isset($_SESSION["id_user"]))

        {

            $_SESSION["message"] = t('paiement_failed_or_canceled');

            if($_SESSION["type_compte"] == "admin")

            {

                redirect("a/adashboard");

            }else

            {

                $paiement = $this->admin_model->get_paiement_id($_SESSION["id_paiement"]);

                $user = $this->admin_model->get_user($_SESSION["id_user"]);

                //                Adhesion

//                Envoi le mail de l'adhesion

                $titre = "Etat de votre paiement sur ulif.app";

                $template = "paiement";

                $new_data["nom"] = $user->nom." ".$user->prenom;

                $new_data["message"] = t('paiement_not_validated');

                $mail = $this->mailer->sendMail_paiement($user->email, $titre, $new_data, $template);

                // BUGFIX 2-63: Nettoyer la session du code d'affiliation en cas d'annulation
                if(isset($_SESSION['affiliated_code']))
                {
                    unset($_SESSION['affiliated_code']);
                }

                redirect("u/dashboard");

            }

        }else

        {

            $_SESSION["message"] = t('expired_session');

            redirect('connexion');

        }

        return;



    }



    // Accès à la page A propos

    public function faq_get($page="faq")

    {

        $data["title"] = $page;

        $data["lg"] = $this->lg;

        $data["footer"] = $this->footer;

        $data["faqs"] = $this->admin_model->get_faqs(0,100);



        $this->load->view('templates/header', $data);

        $this->load->view('templates/header');

        $this->load->view('templates/menu_principal');

        $this->load->view('pages/faq');

        $this->load->view('templates/app_footer');

        $this->load->view('templates/footer');

        return;



    }



    // Accès à la page Termes et conditions

    public function terms_get($page="terms")

    {

        $data["title"] = $page;

        $data["lg"] = $this->lg;

        $data["footer"] = $this->footer;





        $this->load->view('templates/header', $data);

        $this->load->view('templates/header');

        $this->load->view('templates/menu_principal');

        $this->load->view('pages/terms');

        $this->load->view('templates/app_footer');

        $this->load->view('templates/footer');

        return;



    }



    // Accès à la page Séminaires (lien conservé dans le footer uniquement).

    public function events_get($page="events")

    {

        $data["title"] = $page;

        $data["categories"] = $this->admin_model->get_events(0, 10);

        $data["lg"] = $this->lg;

        $data["footer"] = $this->footer;



        $this->load->view('templates/header', $data);

        $this->load->view('templates/header');

        $this->load->view('templates/menu_principal');

        $this->load->view('pages/events');

        $this->load->view('templates/app_footer');

        $this->load->view('templates/footer');

        return;



    }



    // Accès à la page categories

    public function category_get($page="category")

    {



        $data["title"] = $page;

        $data["lg"] = $this->lg;

        $data["footer"] = $this->footer;





        $this->load->view('templates/header', $data);

        $this->load->view('templates/menu_principal');

        $this->load->view('pages/categories');

        $this->load->view('templates/app_footer');

        $this->load->view('templates/footer');

        return;



    }



    // Page témoignages publique désactivée — redirection vers l'accueil.

    public function testimony_get($page="testimony")

    {

        redirect(base_url() . $this->lg . '/');

        return;

    }



    // Accès à la page Boutique

    public function shop_get($page="shop")

    {

        $data["title"] = "La Boutique ulif.app";

        $data["modules"] = $this->admin_model->get_modules(0, 100);

        $data["gadgets"] = $this->admin_model->get_gadgets(0, 100);

        $data["lg"] = $this->lg;

        $data["footer"] = $this->footer;



        $this->load->view('templates/header', $data);

        $this->load->view('templates/menu_principal');

        $this->load->view('pages/shop');

        $this->load->view('templates/app_footer');

        $this->load->view('templates/footer');

        return;



    }



    // Accès à la page des modules par catégorie

    public function r_get($data_id_cat = "shop")
    {
        $categorie = $this->admin_model->get_categorie_data_id($data_id_cat);

        // Éviter show_404() : Pages/not_found redirige les admins vers a/adashboard.
        if (!$categorie || (!empty($categorie->deleted) && (int) $categorie->deleted === 1)) {
            $this->session->set_flashdata('message', t('cat_detail_empty_title'));
            redirect($this->lg . '/shop');
            return;
        }

        $cat_name = !empty($categorie->libelle_cat) ? trim((string) $categorie->libelle_cat) : 'ulif.app';
        $modules = $this->admin_model->get_modules_by_cat($data_id_cat, 0, 100);
        $other_categories = $this->admin_model->get_categories(0, 24);

        $data["title"] = $cat_name . " · ulif.app";
        $data["og_title"] = $cat_name;
        $data["og_description"] = !empty($categorie->description_cat)
            ? trim(preg_replace('/\s+/u', ' ', html_entity_decode(strip_tags((string) $categorie->description_cat), ENT_QUOTES, 'UTF-8')))
            : t('cat_detail_default_desc');
        if (!empty($categorie->img_cat)) {
            $data["og_image"] = $categorie->img_cat;
        } elseif (!empty($categorie->img_cat_min)) {
            $data["og_image"] = $categorie->img_cat_min;
        }
        $data["categorie"] = $categorie;
        $data["modules"] = is_array($modules) ? $modules : array();
        $data["other_categories"] = is_array($other_categories) ? $other_categories : array();
        $data["is_logged_in"] = isset($_SESSION["id_user"]);
        $data["lg"] = $this->lg;
        $data["footer"] = $this->footer;

        $this->load->view('templates/header', $data);
        $this->load->view('templates/menu_principal');
        $this->load->view('pages/category_detail', $data);
        $this->load->view('templates/app_footer');
        $this->load->view('templates/footer');
        return;
    }



    // Accès à la page Contact - Version modernisée avec données dynamiques

    public function contact_get($page="contact")

    {

        $data["title"] = $page;

        $data["lg"] = $this->lg;

        $data["footer"] = $this->footer;

        // Passer les paramètres de configuration à la vue pour les données réelles du projet
        $data["config"] = $this->footer;

        $this->load->view('templates/header', $data);

        $this->load->view('templates/menu_principal');

        $this->load->view('pages/contact');

        $this->load->view('templates/app_footer');

        $this->load->view('templates/footer');

        return;



    }



    // Accès à la page Product

    public function product_get($id=0)

    {

        $data["title"] = "product";

        $module = $this->admin_model->get_module_data_id($id);

        if (!$module)

        {

            show_404();

            return;

        }

        $data['module'] = $module;

        $data['lessons'] = $this->admin_model->get_module_lessons($module->id_module);

//        $data["modules"] = $this->admin_model->get_modules(0, 10);

        $module_category_id = !empty($module->id_cat) ? (int) $module->id_cat : 0;

        $data["modules"] = $module_category_id > 0

            ? $this->admin_model->get_modules_by_cat_id($module_category_id, 0, 100)

            : $this->admin_model->get_modules(0, 4);

        $data["students"] = $this->admin_model->count_users_module($module->id_module);



        $data["lg"] = $this->lg;

        $data["footer"] = $this->footer;

        $product_description_source = !empty($module->description_module)

            ? $module->description_module

            : (!empty($module->resume_module) ? $module->resume_module : '');

        $product_description = trim(preg_replace('/\s+/u', ' ', html_entity_decode(strip_tags((string) $product_description_source), ENT_QUOTES, 'UTF-8')));

        if (function_exists('mb_strlen') && mb_strlen($product_description, 'UTF-8') > 220)

        {

            $product_description = rtrim(mb_substr($product_description, 0, 217, 'UTF-8')) . '...';

        }

        elseif (strlen($product_description) > 220)

        {

            $product_description = rtrim(substr($product_description, 0, 217)) . '...';

        }

        $product_image = !empty($module->img_module) ? trim((string) $module->img_module) : base_url() . 'applogo.jpg';

        if (!preg_match('#^(?:https?:)?//#i', $product_image) && strpos($product_image, 'data:') !== 0)

        {

            $product_image = base_url() . ltrim($product_image, '/');

        }

        $data["product_share_url"] = base_url() . $this->lg . '/product/' . rawurlencode((string) $module->data_id);

        $data["og_title"] = $module->titre_module;

        $data["og_description"] = $product_description;

        $data["og_image"] = $product_image;

        $data["og_url"] = $data["product_share_url"];

        $data["og_type"] = 'article';

        $data["product_in_account_layout"] = isset($_SESSION["id_user"]);

        if ($data["product_in_account_layout"])

        {

            $data["page"] = "product";

            $data["user"] = $this->admin_model->get_user($_SESSION["id_user"]);

            $data["unread_messages_count"] = $this->admin_model->count_unread_user_messages($_SESSION["id_user"]);

            $data["header_notifications"] = $this->admin_model->get_user_messages($_SESSION["id_user"], 0, 3);

            $data["admin_space"] = (!empty($_SESSION["type_compte"]) && $_SESSION["type_compte"] === "admin") ? 1 : 0;

        }



        $this->load->view('templates/header', $data);



        if ($data["product_in_account_layout"])

        {

            $this->load->view('templates/base_page');

            if (!empty($_SESSION["type_compte"]) && $_SESSION["type_compte"] === "admin")

            {

                $this->load->view('templates/admin_menu');

            }

            else

            {

                $this->load->view('templates/user_menu');

            }

        }

        else

        {

            $this->load->view('templates/menu_principal');

        }

        $this->load->view('pages/product');



        if ($data["product_in_account_layout"])

        {

            $this->load->view('templates/close_page');

        }

        else

        {

            $this->load->view('templates/app_footer');

        }

        $this->load->view('templates/footer');

        return;



    }





    // Accès à la page User_space (espace utilisateur)



    public function user_space_get()

    {



        if (!isset($_SESSION["id_user"]))

        {

            $this->session->set_flashdata('message', t('connect_to_userspace'));

            redirect("connexion");

            return;

        }



        if($_SESSION["type_compte"] == "user")

        {

            $this->session->set_flashdata('message',t('succes'));

            redirect("u/dashboard");

            return;

        }else

        {

            $this->session->set_flashdata('message',t('succes'));

            redirect("a/adashboard");

            return;

        }

    }



    public function user_get()

    {

        $data["flash_message"] = (isset($_SESSION['message']))? $_SESSION['message']: "";

        if(isset($_SESSION["message"]))

        {

            unset($_SESSION["message"]);

        }



        if (!isset($_SESSION["id_user"]))

        {

            $this->session->set_flashdata('message',t('connect_to_userspace'));

            redirect("connexion");

            return;

        }



        // récupération des données de l'utilisateur

        $data["user"] = $this->admin_model->get_user($_SESSION["id_user"]);

        // récupération des modules de l'utilisateur



//        $data['rubriques_news'] = $this->article_model->get_rubriques();

        $this->load->view('templates/header', $data);

//        $this->load->view('templates/menu_user');

//        $this->load->view('templates/user_menu');

        $this->load->view('pages/user');

        $this->load->view('templates/footer');

    }



    public function a_get($page="adashboard", $id_param=0, $id_param2=0)

    {

        $nbre_page = 0;

        $debut = 0;

        $limit = 10;



        $data["flash_message"] = (isset($_SESSION['message']))? $_SESSION['message']: "";

        if(isset($_SESSION["message"]))

        {

            unset($_SESSION["message"]);

        }



        if($data["flash_message"] == "")

        {

            $data["flash_message"] = (isset($_SESSION['message_prive']))? $_SESSION['message_prive']: "";

            if(isset($_SESSION["message_prive"]))

            {

                unset($_SESSION["message_prive"]);

            }

        }



        if (!isset($_SESSION["id_user"]))

        {

            $this->session->set_flashdata('message',t('connect_to_userspace'));

            redirect("connexion");

            return;

        }



        // récupération des données de l'utilisateur

        $data["user"] = $this->admin_model->get_user($_SESSION["id_user"]);

        // Badge header mobile : messages non lus (cloche notifications admin).
        $data["unread_messages_count"] = $this->admin_model->count_unread_user_messages($_SESSION["id_user"]);

        // récupération des modules de l'utilisateur





/*        $data["flash_message"] = (isset($_SESSION['message']))? $_SESSION['message']: "";

        if(isset($_SESSION["message"]))

        {

            unset($_SESSION["message"]);

        }*/



        if (!isset($_SESSION["id_user"]))

        {

            $this->session->set_flashdata('message', t('connect_to_userspace'));

            redirect("connexion");

            return;

        }

//        url pour récupérer un produit préçis en BD à partir de son id

        if($_SESSION["type_compte"] != "admin")

        {

            $data["message"]= t('youre_not_admin');

            redirect("connexion");

            return;

        }



        if($page == "adashboard")

        {

            $data["user"] = $this->admin_model->get_user($_SESSION["id_user"]);



            $data["module_follow"] = $this->admin_model->bests_module();

            $data["nbre_etudiants"] = $this->admin_model->count_user();

            $data["nbre_modules"] = $this->admin_model->count_modules();

            $data["nbre_adhesion_m"] = $this->admin_model->adhesion(5000, "<");

            $data["nbre_adhesion_a"] = $this->admin_model->adhesion(5000, ">");

            $data["solde"] = $this->admin_model->solde();

            $nbre_page = 0;

        }



        if($page == "lesson_update")

        {

//            $data["flash_message"] = (isset($_SESSION['message_prive']))? $_SESSION['message_prive']: "";

            $data['categorie'] = $this->admin_model->get_lesson($id_param);

        }



        if($page == "product_update")

        {

//            $data["flash_message"] = (isset($_SESSION['message_prive']))? $_SESSION['message_prive']: "";

            $data['categorie'] = $this->admin_model->get_gadget($id_param);

        }



        if($page == "acourses")

        {

//            $data["flash_message"] = (isset($_SESSION['message_prive']))? $_SESSION['message_prive']: "";

            $data["courses"] = $this->admin_model->get_admin_modules(0, 100);

            $data["categories"] = $this->admin_model->get_categories(0,100);

            $nbre_page = 0;

        }



        if($page == "agadgets")

        {

/*            $data["flash_message"] = (isset($_SESSION['message_prive']))? $_SESSION['message_prive']: "";

            if(isset($_SESSION['message_prive']))

                unset($_SESSION['message_prive']);*/

            $data["gadgets"] = $this->admin_model->get_gadgets(0, 100);

            $nbre_page = 0;

        }



        if($page == "module_update")

        {

//            $data["flash_message"] = (isset($_SESSION['message_prive']))? $_SESSION['message_prive']: "";



            $module = $this->admin_model->get_module_data_id($id_param);

            $data['module'] = $module;

            $data['categories'] = $this->admin_model->get_categories(0, 100);

            $data['lessons'] = $this->admin_model->get_module_lessons($module->id_module);

        }



        if($page == "acategories")

        {

            $data["categories"] = $this->admin_model->get_categories(0, 100);

/*            $data["flash_message"] = (isset($_SESSION['message_prive']))? $_SESSION['message_prive']: "";

            if(isset($_SESSION['message_prive']))

                unset($_SESSION['message_prive']);*/



            $nbre_page = 0;

        }



        if($page == "cat_update")

        {

            $data['categorie'] = $this->admin_model->get_categorie_data_id($id_param);

            $data['cat_form_mode'] = 'update';

        }



        if($page == "cat_create")

        {

            $data['categorie'] = null;

            $data['cat_form_mode'] = 'create';

        }



        if($page == "ev_update")

        {

            $data['categorie'] = $this->admin_model->get_event_data_id($id_param);

        }



        if($page == "atesti")

        {

            $data["testis"] = $this->admin_model->get_testimonies(0, 100);

/*            $data["flash_message"] = (isset($_SESSION['message_prive']))? $_SESSION['message_prive']: "";

            if(isset($_SESSION['message_prive']))

                unset($_SESSION['message_prive']);*/



            $nbre_page = 0;

        }



        if($page == "testi_update")

        {

            $data['testi'] = $this->admin_model->get_testimony($id_param);

            $data['testi_form_mode'] = 'update';

        }



        if($page == "testi_create")

        {

            $data['testi'] = null;

            $data['testi_form_mode'] = 'create';

        }



        if($page == "apartner")

        {

            $data["partners"] = $this->admin_model->get_partners(0, 100);

/*            $data["flash_message"] = (isset($_SESSION['message_prive']))? $_SESSION['message_prive']: "";

            if(isset($_SESSION['message_prive']))

                unset($_SESSION['message_prive']);*/



            $nbre_page = 0;

        }



        if($page == "partner_update")

        {

            $data['partner'] = $this->admin_model->get_partner($id_param);

        }



        if($page == "acitation")

        {

            $data["partners"] = $this->admin_model->get_citations($id_param, $id_param2);

            /*            $data["flash_message"] = (isset($_SESSION['message_prive']))? $_SESSION['message_prive']: "";

                        if(isset($_SESSION['message_prive']))

                            unset($_SESSION['message_prive']);*/



            $nbre_page = 0;

        }



        if($page == "citation_update")

        {

            $data['partner'] = $this->admin_model->get_citation($id_param);

            $data['cit_form_mode'] = 'update';

        }



        if($page == "citation_create")

        {

            $data['partner'] = null;

            $data['cit_form_mode'] = 'create';

        }



        if($page == "mess_update")

        {

            $data['categorie'] = $this->admin_model->get_message($id_param);

        }



        if($page == "ques_update")

        {

            $data['question'] = $this->admin_model->get_question($id_param);

            $data['modules'] = $this->admin_model->get_modules();

        }



        if($page == "list_update")

        {

            $data['user'] = $this->admin_model->get_user($id_param);

        }



        if($page == "faq_update")

        {

            $data['categorie'] = $this->admin_model->get_faq($id_param);

        }



        if($page == "aeval")

        {

            $nb_user = $this->admin_model->count_eval();

            $nbre_page = ceil($nb_user/$limit);

            $debut = $id_param * $limit;



            $data["nbre_page"] = $nbre_page;

            $data["pos"] = $id_param;



            $data['modules'] = $this->admin_model->get_modules();

            $data['questions'] = $this->admin_model->get_questions_admin($debut, $limit);

        }



        if($page == "aseminars")

        {

            $data["categories"] = $this->admin_model->get_events(0, 100);

/*            $data["flash_message"] = (isset($_SESSION['message_prive']))? $_SESSION['message_prive']: "";

            if(isset($_SESSION['message_prive']))

                unset($_SESSION['message_prive']);*/



            $nbre_page = 0;

        }



        if($page == "apaiements")

        {

            $nb_user = $this->admin_model->count_paiements();

            $nbre_page = ceil($nb_user/$limit);

            $debut = $id_param * $limit;



            $data["nbre_page"] = $nbre_page;

            $data["pos"] = $id_param;



            $data["paiements"] = $this->admin_model->get_paiements_all($debut, $limit);

            $nbre_page = 0;

        }



        if($page == "amessages")

        {



/*            $data["flash_message"] = (isset($_SESSION['message_prive']))? $_SESSION['message_prive']: "";

            if(isset($_SESSION['message_prive']))

                unset($_SESSION['message_prive']);*/

            $data["messages"] = $this->admin_model->get_admin_messages(0, 100);

            $nbre_page = 0;

        }



        if($page == "alist")

        {

            $nb_user = $this->admin_model->count_user();

            $nbre_page = ceil($nb_user/$limit);

            $debut = $id_param * $limit;

            $limit = 50000;





            $data["users"] = $this->admin_model->get_users($debut, $limit);

            $data["nbre_page"] = $nbre_page;

            $data["pos"] = $id_param;



        }



        if($page == "afaq")

        {

/*            $data["flash_message"] = (isset($_SESSION['message_prive']))? $_SESSION['message_prive']: "";

            if(isset($_SESSION['message_prive']))

                unset($_SESSION['message_prive']);*/

            $data["messages"] = $this->admin_model->get_faqs(0, 100);

            $nbre_page = 0;

        }



        if($page == "astats")

        {



            $data["messages"] = $this->article_model->get_paiements($id_param, $id_param2, 0, 100);

            $nbre_page = 0;

        }



        if($page == "asettings")

        {



            $data["settings"] = $this->admin_model->get_settings();

            $nbre_page = 0;

        }



        if($page == "admin")

        {

/*            $data["flash_message"] = (isset($_SESSION['message_prive']))? $_SESSION['message_prive']: "";

            if(isset($_SESSION['message_prive']))

                unset($_SESSION['message_prive']);*/

            $data["user"] = $this->admin_model->get_user($_SESSION["id_user"]);

            $nbre_page = 0;

        }



        if($page == "affiliation")

        {

            $user_id = $_SESSION["id_user"];

            $affiliations = $this->db->select("*")

                ->where("affiliated_user_id", $user_id)

                ->order_by("subscription_date", "DESC")

                ->get("affiliation")

                ->result();



            $data["affiliations_list"] = [];

            foreach ($affiliations as $aff) {

                $subscriber = $this->admin_model->get_user($aff->subscriber_id);

                if ($subscriber) {

                    $data["affiliations_list"][] = [

                        "nom" => $subscriber->prenom . " " . $subscriber->nom,

                        "date" => $aff->subscription_date,

                        "is_regularized" => $aff->is_regularized,

                        "paid_out_amount" => $aff->paid_out_amount,

                        "paid_out_date" => $aff->paid_out_date

                    ];

                }

            }

            $nbre_page = 0;

        }



        if($page == "ahelp")

        {



            $data["help"] = $this->article_model->get_paiements($id_param, $id_param2, 0, 100);

            $nbre_page = 0;

        }



        // Page hub mobile « + » : regroupe les options du menu desktop absentes du bottom nav.
        if($page == "amore")

        {

            $nbre_page = 0;

        }



        $data["lg"] = $this->lg;

        $data["title"] = $page;

        $data["page"] = $page;

        $data["admin_space"] = 0;



        $this->load->view('templates/header', $data);

        $this->load->view('templates/base_page');

        $this->load->view('templates/admin_menu');

        $this->load->view('pages/' . $page);

        $this->load->view('templates/close_page');

//        $this->load->view('templates/user_menu');

        $this->load->view('templates/footer');

    }



    //Suppression d'un temoignage

    public function del_t_get($id_t=0)

    {

        $this->adresse = base_url();

        $data = $this->admin_model->get_testimony($id_t);



        if ($data->img_auteur != null) {

            $data->img_auteur = str_replace($this->adresse, "", $data->img_auteur);

            if (is_file($data->img_auteur))

            {

                unlink($data->img_auteur);

            }



        }



        $retour = $this->admin_model->del_t($id_t);

        $data = [];

//        $this->session->set_flashdata('message','Suppression réussie !');

        $_SESSION["message_prive"] = t('Suppression réussie !');

        redirect("a/atesti");

    }



    //Suppression d'un partenaire

    public function del_p_get($id_p=0)

    {

        $this->adresse = base_url();

        $data = $this->admin_model->get_partner($id_p);



        if ($data->img_p != null) {

            $data->img_p = str_replace($this->adresse, "", $data->img_p);

            if (is_file($data->img_p))

            {

                unlink($data->img_p);

            }



        }



        $retour = $this->admin_model->del_p($id_p);

        $data = [];

//        $this->session->set_flashdata('message','Suppression réussie !');

        $_SESSION["message_prive"] = t('Suppression réussie !');

        redirect("a/apartner");

    }



    //Suppression d'une citation

    public function del_ci_get($id_p=0)

    {

        $this->adresse = base_url();

        $data = $this->admin_model->get_citation($id_p);



        if ($data->img_c != null) {

            $data->img_c = str_replace($this->adresse, "", $data->img_c);

            if (is_file($data->img_c))

            {

                unlink($data->img_c);

            }



        }



        $retour = $this->admin_model->del_ci($id_p);

        $data = [];

//        $this->session->set_flashdata('message','Suppression réussie !');

        $_SESSION["message_prive"] = t('Suppression réussie !');

        redirect("a/acitation");

    }



    //Suppression d'une leçon

    public function del_less_get($id_p=0)

    {

        $this->adresse = base_url();

        $data = $this->admin_model->get_lesson($id_p);



        if ($data->t_audio != null) {

            $data->t_audio = str_replace($this->adresse, "", $data->t_audio);

            if (is_file($data->t_audio))

            {

                unlink($data->t_audio);

            }



        }



        if ($data->t_video != null) {

            $data->t_video = str_replace($this->adresse, "", $data->t_video);

            if (is_file($data->t_video))

            {

                unlink($data->t_video);

            }



        }



        if ($data->t_pdf != null) {

            $data->t_pdf = str_replace($this->adresse, "", $data->t_pdf);

            if (is_file($data->t_pdf))

            {

                unlink($data->t_pdf);

            }

        }



        if ($data->t_pptx != null) {

            $data->t_pptx = str_replace($this->adresse, "", $data->t_pptx);

            if (is_file($data->t_pptx))

            {

                unlink($data->t_pptx);

            }



        }



        $retour = $this->admin_model->del_less($id_p);

        $module = $this->admin_model->get_module($data->id_module);

//        $this->session->set_flashdata('message','Suppression réussie !');

        $data = [];

        $_SESSION["message_prive"] = t('Suppression réussie !');

        redirect("a/module_update/".$module->data_id);

    }



    //Suppression d'un séminaire

    public function del_e_get($id_p=0)

    {

        $this->adresse = base_url();

        $data = $this->admin_model->get_event_data_id($id_p);



        if ($data->img_cat != null) {

            $data->img_cat = str_replace($this->adresse, "", $data->img_cat);

            if (is_file($data->img_cat))

            {

                unlink($data->img_cat);

            }



        }



        if ($data->img_cat_min != null) {

            $data->img_cat_min = str_replace($this->adresse, "", $data->img_cat_min);

            if (is_file($data->img_cat_min))

            {

                unlink($data->img_cat_min);

            }



        }



        $retour = $this->admin_model->del_e($id_p);

        $data = [];

//        $this->session->set_flashdata('message','Suppression réussie !');

        $_SESSION["message_prive"] = t('Suppression réussie !');

        redirect("a/aseminars");

    }





    //Suppression d'une question

    public function del_que_get($id_p=0)

    {

        $retour = $this->admin_model->del_que($id_p);

        $data = [];

//        $this->session->set_flashdata('message','Suppression réussie !');

        $_SESSION["message_prive"] = t('Suppression réussie !');

        redirect("a/aeval");

    }





    //Suppression d'un message

    public function del_me_get($id_p=0)

    {

        $retour = $this->admin_model->del_me($id_p);

        $data = [];

//        $this->session->set_flashdata('message','Suppression réussie !');

        $_SESSION["message_prive"] = t('Suppression réussie !');

        redirect("a/amessages");

    }



    //Suppression d'un faq

    public function del_faq_get($id_p=0)

    {

        $retour = $this->admin_model->del_faq($id_p);

        $data = [];

//        $this->session->set_flashdata('message','Suppression réussie !');

        $_SESSION["message_prive"] = t('Suppression réussie !');

        redirect("a/afaq");

    }



    //Suppression d'un user

    public function del_u_get($id_p=0)

    {

        if($_SESSION["type_compte"] != "admin")

        {

            $data["message"]= "Vous n'avez pas l'autorisation d'effectuer une suppression";

            redirect("u/dashboard");

            return;

        }



        $retour = $this->admin_model->del_user($id_p);

//        $this->session->set_flashdata('message','Suppression réussie !');

        $_SESSION["message_prive"] = t('Suppression réussie !');

        redirect("a/alist");

    }



    //Suppression d'un produit

    public function del_pro_get($id_p=0)

    {

        if($_SESSION["type_compte"] != "admin")

        {

            $data["message"]= "Vous n'avez pas l'autorisation d'effectuer une suppression";

            redirect("u/dashboard");

            return;

        }



        $retour = $this->admin_model->del_pro($id_p);

//        $this->session->set_flashdata('message','Suppression réussie !');

        $_SESSION["message_prive"] = t('Suppression réussie !');

        redirect("a/agadgets");

    }



    //Suppression d'un module

    public function del_m_get($id_p=0)

    {

        if($_SESSION["type_compte"] != "admin")

        {

            $data["message"]= "Vous n'avez pas l'autorisation d'effectuer une suppression";

            redirect("u/dashboard");

            return;

        }



        $retour = $this->admin_model->del_module($id_p);

//        $this->session->set_flashdata('message','Suppression réussie !');

        $_SESSION["message_prive"] = t('Suppression réussie !');

        redirect("a/acourses");

    }



    //Suppression d'une catégorie

    public function del_r_get($id_p=0)

    {

        if($_SESSION["type_compte"] != "admin")

        {

            $data["message"]= "Vous n'avez pas l'autorisation d'effectuer une suppression";

            redirect("u/dashboard");

            return;

        }



        $retour = $this->admin_model->del_cat($id_p);

        $_SESSION["message_prive"] = t('Suppression réussie !');

        redirect("a/acategories");

    }



    //    activation du compte d'un User

    public function activation_get($token="")

    {



        $data = [];

        $user = [];

        if ($token != "")

        {

            $user = $this->admin_model->get_user_by_token($token);

        }



        if(($token == "") || (!$user))

        {



            $data["title"] = t("activation_failed");

            $data["message"] = "not_activated";

            $this->session->set_flashdata('message', t('compte_active'));

            $_SESSION["message"] = t('compte_active');



            redirect("connexion");

            return;

        }



        $data["etat"] = 1;

        $data["token"] = md5($this->token_border.$user->email.time());

        $arts = $this->admin_model->update_user($data, $user->id_user);

        $data["title"] = t("compte_active");

        $data["message"] = t("compte_active");



        if(isset($_SESSION["user_tmp"]))

            unset($_SESSION["user_tmp"]);



        $this->session->set_flashdata('message', t('compte_active'));

        $_SESSION["message"] = t('compte_active');



        redirect("connexion");

        return;



    }





    //    renvoyer le lien d'activation du compte d'un User

    public function resend_link_get($web=1)

    {

        if(isset($_SESSION["user_tmp"]))

        {

            $user = $_SESSION["user_tmp"];



            $data = (array) $user;

            $data["lien"] = $this->adresse."fr/activation/".$user->token;



            //        envoi du mail d'activation de compte

            /****** selection de la langue *****/

            $langue_defaut = 1;

            $titre = t("created_account");;

            $template = "account";

            //        réponse au client



            $mail = false;

            if (base_url() == "http://localhost/ulif/")

            {

                $mail = 1;

            }else

            {

                $mail = $this->mailer->sendMail($data["email"], $titre, $data, $template);

            }



            if($web)

            {

                if(!$mail)

                {

                    $this->session->set_flashdata('message',t('sending_mail_failed'));

                    $_SESSION["message"] = t('sending_mail_failed');



                }else

                {

                    $this->session->set_flashdata('message',t('contact_admin_activation'));

                    $_SESSION["message"] = t('contact_admin_activation');



                }

                redirect("connexion");

                return;

            }



            $this->reponse->body = t("not_activated");

            $this->reponse->message = t("not_activated");

            $this->reponse->code = "104";

            $this->reponse->status = "failed";

            $this->response($this->reponse, REST_Controller::HTTP_OK);

            return;



        }else

        {

            if($web)

            {

                $this->session->set_flashdata('message',t('try_reconnect'));

                $_SESSION["message"] = t('try_reconnect');

                redirect("connexion");

                return;

            }



            $this->reponse->body = t("try_reconnect");

            $this->reponse->message = t("try_reconnect");

            $this->reponse->code = "104";

            $this->reponse->status = "failed";

            $this->response($this->reponse, REST_Controller::HTTP_OK);

            return;

        }



    }





    //    reset password

    public function reset_pass_post()

    {



        $data = $this->post();

        $web = (isset($data['web']))? $data['web']: 0;



        if (isset($data["web"]))

            unset($data["web"]);



        if (!$data)

        {

            if($web)

            {

                $this->session->set_flashdata('message',t('no_data'));

                $_SESSION["message"] = t('no_data');

                $_SESSION["message_type"] = 'error';

                redirect('index');

                return;

            }



            $this->reponse->body = t('no_data');

            $this->reponse->code = "104";

            $this->reponse->status = "failed";

            $this->response($this->reponse, REST_Controller::HTTP_OK);

            return;

        }



        $user = $this->admin_model->get_user_by_email($data["email_reset"]);



        if(!$user)

        {



            if($web)

            {

                $this->session->set_flashdata('message',t('no_data'));

                $_SESSION["message"] = t('no_data');

                $_SESSION["message_type"] = 'error';

                redirect('index');

                return;

            }



            $this->reponse->body = t('no_data');

            $this->reponse->code = "104";

            $this->reponse->status = "failed";

            $this->response($this->reponse, REST_Controller::HTTP_OK);

            return;

        }



        $pass = uniqid();

        $data["password"] = $pass;

        $data["nom"] = $user->nom;

        $new_data["pass_tmp"] = md5($this->token_border.$pass);



//        $new_data["pass_tmp"] = "";

        $arts = $this->admin_model->update_user($new_data, $user->id_user);

        $data["title"] = t("reset_pass");

        $data["message"] = "reset_pass";

        $titre = "Réinitialisation de votre mot de passe";

        $template = "reset";



        $this->session->set_flashdata('message', t('reset_pass_mail'));

        $_SESSION["message"] = t('reset_pass_mail');

        $_SESSION["message_type"] = 'success';



        $mail = $this->mailer->sendMailMessage($user->email, $titre, $data, $template);



        if(!$mail)

        {

            $this->session->set_flashdata('message', t('sending_mail_reset_failed'));

            $_SESSION["message"] = t('sending_mail_reset_failed');

            $_SESSION["message_type"] = 'error';

        }



        redirect('index');

        return;



    }



    //    Envoyer un mail de contact

    public function contact_us_post()

    {

        $titre = t("new_message");

        $template = "contact";



        $data = $this->post();

        $web = (isset($data['web']))? $data['web']: 0;



        if (isset($data["web"]))

            unset($data["web"]);

        // Champ honeypot anti-spam — ne pas l'inclure dans le mail
        if (isset($data["site_web"]))

            unset($data["site_web"]);



        // Destinataire des messages contact
        $receiver = "training@ulif.app";

        $data["prenom"] = "";



        $mail = $this->mailer->sendMailMessage($receiver, $titre, $data, $template);

//        $mail = $this->mailer->sendMailMessage("nouyepsteve@yahoo.fr", $titre, $data, $template);



        if ($mail)

        {

            $this->session->set_flashdata('message', t("message_sent"));

            redirect("contact");



        }else

        {

            if($web)

            {

                $this->session->set_flashdata('message', t('sending_mail_reset_failed'));

                redirect("contact");

                return;

            }



            $this->reponse->body = t("sending_mail_reset_failed");

            $this->reponse->message = t("sending_mail_reset_failed");

            $this->reponse->code = "104";

            $this->reponse->status = "failed";

            $this->response($this->reponse, REST_Controller::HTTP_OK);

            return;

        }



    }



    public function u_get($page="dashboard", $id_param=0, $id_param2=0)

    {

        $nbre_page = 0;

        $debut = 0;



        $data["flash_message"] = (isset($_SESSION['message']))? $_SESSION['message']: "";



        if(isset($_SESSION["message"]))

        {

            unset($_SESSION["message"]);

        }



        if (!isset($_SESSION["id_user"]))

        {

            $this->session->set_flashdata('message',t('connect_to_userspace'));

            redirect("connexion");

            return;

        }



        // récupération des données de l'utilisateur

        $data["user"] = $this->admin_model->get_user($_SESSION["id_user"]);

        // Badge sidebar : messages non lus (inclut les rappels de renouvellement in-app)
        $data["unread_messages_count"] = $this->admin_model->count_unread_user_messages($_SESSION["id_user"]);
        // Apercu commun au header mobile : evite une redirection directe et
        // alimente le menu de notifications sur toutes les pages utilisateur.
        $data["header_notifications"] = $this->admin_model->get_user_messages($_SESSION["id_user"], 0, 3);

        // récupération des modules de l'utilisateur





        if (!isset($_SESSION["id_user"]))

        {

            $this->session->set_flashdata('message',t('connect_to_userspace'));

            redirect("connexion");

            return;

        }

//        url pour récupérer un produit préçis en BD à partir de son id

        if($_SESSION["type_compte"] != "user" && $page != "comptable")

        {

            $data["message"]= "Vous êtes un administrateur";

            redirect("a/adashboard");

            return;

        }



        if($page == "dashboard")

        {

            $data["plans"] = $this->plan_model->get_active_plans();

            $data["user"] = $this->admin_model->get_user($_SESSION["id_user"]);

            // Donnees reelles du tableau de bord. On s'appuie uniquement sur les
            // tables existantes afin de ne pas modifier les contrats du back-end.
            $data["dashboard_user_modules"] = $this->admin_model->get_user_modules($_SESSION["id_user"], 0, 100);
            $data["dashboard_announcements"] = $this->admin_model->get_user_messages($_SESSION["id_user"], 0, 4);
            $data["dashboard_courses"] = $this->admin_model->get_modules(0, 4);

            usort($data["dashboard_user_modules"], function ($left, $right) {
                return strtotime($right->date_achat) - strtotime($left->date_achat);
            });

            $data["dashboard_current_lesson"] = null;
            if (!empty($data["dashboard_user_modules"])) {
                $current_module = $data["dashboard_user_modules"][0];
                $current_position = max(1, (int) $current_module->niveau_progression);
                $data["dashboard_current_lesson"] = $this->admin_model->get_lesson_pos(
                    $current_module->id_module,
                    $current_position
                );
            }

            $_SESSION["niveau_adhesion"] = $data["user"]->niveau_adhesion;
            $_SESSION["date_fin_abonnement"] = $data["user"]->date_fin_abonnement;



            $nbre_page = 0;

        }



        if($page == "stats")

        {

            //            si l'abonnement a expiré

            if(!empty($_SESSION["date_fin_abonnement"]) && (strtotime($_SESSION["date_fin_abonnement"]) < strtotime(date("Y-m-d"))))

            {

//                    L'abonnement a expiré, faire rebasculer sur l'abonnement par défaut

                $_SESSION["niveau_adhesion"] = 1;

            }



            $data["nbre_cours"] = $this->admin_model->count_modules_user($_SESSION["id_user"]);

            $data["user_modules"] = $this->admin_model->bests_module_user($_SESSION["id_user"]);

            $data["solde"] = $this->admin_model->solde_user($_SESSION["id_user"]);

        }



        if($page == "setting")

        {

            $data["user"] = $this->admin_model->get_user($_SESSION["id_user"]);

            $nbre_page = 0;

        }



        if($page == "courses")

        {

//            si l'abonnement a expiré

            if(!empty($_SESSION["date_fin_abonnement"]) && (strtotime($_SESSION["date_fin_abonnement"]) < strtotime(date("Y-m-d"))))

            {

//                    L'abonnement a expiré, faire rebasculer sur l'abonnement par défaut

                $_SESSION["niveau_adhesion"] = 1;

            }



            $data["flash_message"] = (isset($_SESSION['message_prive']))? $_SESSION['message_prive']: "";

            $data["courses"] = $this->admin_model->get_modules(0, 100);



            $nbre_page = 0;

        }



        if($page == "read")

        {

            $data["flash_message"] = (isset($_SESSION['message_prive']))? $_SESSION['message_prive']: "";

            $data['lessons'] = $this->admin_model->get_lesson_complete($id_param);

        }



        if($page == "evaluations")

        {

            $data['questions'] = $this->admin_model->get_questions_by_id($id_param);

            $_SESSION["questions"] = $data["questions"];

//            var_dump($data["questions"]);

            $nbre_page = 0;

        }



        if($page == "result")

        {

            $data['questions'] = $_SESSION["questions"];

//            var_dump($data["questions"]);

            $nbre_page = 0;

        }



        if($page == "paiements")

        {

            $data["paiements"] = $this->admin_model->get_paiements($_SESSION["id_user"], 0, 100);

            $nbre_page = 0;

        }



        if($page == "messages")

        {

            $data["messages"] = $this->admin_model->get_user_messages($_SESSION["id_user"], 0, 100);
            $data["archived_message_ids"] = $this->admin_model->get_archived_message_ids($_SESSION["id_user"]);

            $data["unread_messages_count"] = $this->admin_model->count_unread_user_messages($_SESSION["id_user"]);

            $nbre_page = 0;

        }

         /**

         * ------------------------------------------------------------------------------------------------------------------------------

         * ULPHAZ2-65 Accountant Page - As accountant I want to have a page where I can see and perform actions related to affliation

         * Wilson Tapamo 

         * 17/10/2024

         * */

        if($page == "comptable")

        {

            if($_SESSION["type_compte"] != "admin")

            {

                $this->session->set_flashdata('message', "Accès restreint. Cette page est réservée aux administrateurs.");

                redirect("fr/u/dashboard");

                return;

            }

            $affiliations = $this->admin_model->get_affiliations(0, 100);

            $data["affiliations"] = [];



            foreach($affiliations as $affiliation){

                $user_aff = $this->admin_model->get_affiliate_user($affiliation->affiliated_code);

                $user_sub = $this->admin_model->get_user($affiliation->subscriber_id);

                if(isset($data["affiliations"][$affiliation->affiliated_user_id])){

                    

                    $data["affiliations"][$affiliation->affiliated_user_id]["principal"]["n_prospect"] = $data["affiliations"][$affiliation->affiliated_user_id]["principal"]["n_prospect"] + 1;

                    if($affiliation->is_regularized){

                        $data["affiliations"][$affiliation->affiliated_user_id]["principal"]["n_reg"] = $data["affiliations"][$affiliation->affiliated_user_id]["principal"]["n_reg"] + 1;

                    }

                    $data["affiliations"][$affiliation->affiliated_user_id]["principal"]["montant_total"] = 1000 * ($data["affiliations"][$affiliation->affiliated_user_id]["principal"]["n_prospect"] - $data["affiliations"][$affiliation->affiliated_user_id]["principal"]["n_reg"]);

                    

                }else{

                    if($affiliation->is_regularized){

                        $data["affiliations"][$affiliation->affiliated_user_id]["principal"] = [

                            "userid" => $affiliation->affiliated_user_id,

                            "username" => $user_aff->nom,

                            "code" => $affiliation->affiliated_code,

                            "n_prospect" => 1,

                            "n_reg" => 1,

                            "montant" => 1000,

                            "montant_total" => 1000,

                            "date" => $affiliation->paid_out_date

        

        

                        ];

                    }else{

                        $data["affiliations"][$affiliation->affiliated_user_id]["principal"] = [

                            "userid" => $affiliation->affiliated_user_id,

                            "username" => $user_aff->nom,

                            "code" => $affiliation->affiliated_code,

                            "n_prospect" => 1,

                            "n_reg" => 0,

                            "montant" => 1000,

                            "montant_total" => 1000,

                            "date" => $affiliation->paid_out_date

        

                        ];

                    }

                }

                $temp = [];



                $temp = [

                    "nom" => $user_sub->nom,

                    "date" => $affiliation->subscription_date,

                    "regularized" => $affiliation->is_regularized,

                ];

                array_push($data["affiliations"][$affiliation->affiliated_user_id], $temp);

                

                

            }

            $nbre_page = 0;

        }



        if($page == "affiliation")

        {

            $user_id = $_SESSION["id_user"];

            $affiliations = $this->db->select("*")

                ->where("affiliated_user_id", $user_id)

                ->order_by("subscription_date", "DESC")

                ->get("affiliation")

                ->result();



            $data["affiliations_list"] = [];

            foreach ($affiliations as $aff) {

                $subscriber = $this->admin_model->get_user($aff->subscriber_id);

                if ($subscriber) {

                    $data["affiliations_list"][] = [

                        "nom" => $subscriber->prenom . " " . $subscriber->nom,

                        "date" => $aff->subscription_date,

                        "is_regularized" => $aff->is_regularized,

                        "paid_out_amount" => $aff->paid_out_amount,

                        "paid_out_date" => $aff->paid_out_date

                    ];

                }

            }

            $nbre_page = 0;

        }



        if($page == "ahelp")

        {



            $data["help"] = $this->article_model->get_paiements($id_param, $id_param2, 0, 100);

            $nbre_page = 0;

        }



        $data["lg"] = $this->lg;

        $data["title"] = $page;

        $data["page"] = $page;

        $data["admin_space"] = 0;

        $data["lg"] = $this->lg;

        $data["footer"] = $this->footer;



        $this->load->view('templates/header', $data);

        $this->load->view('templates/base_page');

        // Comptabilité admin : menu admin mobile (bottom nav + header) au lieu du menu user.
        if($page == "comptable" && $_SESSION["type_compte"] == "admin")

        {

            $this->load->view('templates/admin_menu');

        }

        else

        {

            $this->load->view('templates/user_menu');

        }

//        $this->load->view('templates/option_menu');

        // Les messages utilisateur sont rendus dans un toast global. Le message
        // est ensuite vide pour ne pas conserver les anciens bandeaux des pages.
        if($page != "comptable" || $_SESSION["type_compte"] != "admin")
        {
            $this->load->view('templates/app_toast', $data);
            $data["flash_message"] = "";
        }

        $this->load->view('pages/' . $page, $data);

        $this->load->view('templates/close_page');

//        $this->load->view('templates/user_menu');

        $this->load->view('templates/footer');

    }



//    Afficher un module

//id_param correspond à l'id du module à charger

//id_param2 correspond à la leçon à charger

//id_param3 correspond à l'augmentation du nombre de vue du module

    public function f_get($id_param=0, $id_param2=0, $id_param3=0)

    {

        $page = "follow";

        $data["flash_message"] = (isset($_SESSION['message_prive']))? $_SESSION['message_prive']: "";



        if(isset($_SESSION["message_prive"]))

        {

            unset($_SESSION["message_prive"]);

        }



        if (!isset($_SESSION["id_user"]))

        {

            $this->session->set_flashdata('message',t('connect_to_userspace'));

            redirect("connexion");

            return;

        }



        // récupération des données de l'utilisateur

        $data["user"] = $this->admin_model->get_user($_SESSION["id_user"]);

        $module = $this->admin_model->get_module($id_param);

        $data["module"] = $module;

        $data["lessons"] = $this->admin_model->get_module_lessons($id_param);



        if(count($data["lessons"]) < 2)

        {

            $_SESSION["message_prive"] = t('incomplete_module');

            redirect("u/courses");

            return;

        }



//        Cas abonnement gratuit et modules payants



        if(($_SESSION["niveau_adhesion"] == 1) && ($module->prix > 0))

        {

            $_SESSION["message"] = t('subscribe_adh');

            redirect("u/dashboard");

            return;

        }



//      cas abonnement expiré et modules payants

        if((strtotime($_SESSION["date_fin_abonnement"]) < strtotime(date("Y-m-d"))) && (($module->prix > 0)))

        {

//            L'abonnement a expiré

            $_SESSION["message"] = t('expired_sub');

            redirect("u/dashboard");

            return;

        }





        if($id_param2 == 0)

        {

//        par défaut, la leçon courante est la première de la liste.

            $data["lesson"] = $data["lessons"][$id_param2];

        }else

        {

//        Mais si la position est précisée, ça doit être la leçon précisée.

            $data["lesson"] = $this->admin_model->get_lesson_pos($id_param, $id_param2);

        }



//        vérification de l'existence d'une dernière position de lecture

        $pos["id_user"] = $_SESSION["id_user"];

        $pos["id_module"] = $id_param;



        $last_position = $this->admin_model->check_progression($pos);

        if(($last_position) && ($id_param3 == 0))

            $data["lesson"] = $this->admin_model->get_lesson_pos($id_param, $last_position->niveau_progression);



        $data["position"] = $data["lesson"]->position;



//        Mettre à jour le compteur de vues

        if($id_param3 == 0)

        {

//            echo "Mise à jour ok";

//            die();

            $this->admin_model->update_views($module->id_module, 'module', 'id_module');



//            Add_progression

            $new_data["id_user"] = $_SESSION["id_user"];

            $new_data["id_module"] = $module->id_module;

            $new_data["niveau_progression"] = 1;

            $new_data["date_achat"] = date("Y-m-d H:i:s");

            $new_data["nb_lesson"] = count($data["lessons"]);



            $exist = $this->admin_model->check_progression($new_data);

            if(!$exist)

                $retour = $this->admin_model->add_progression($new_data);



        }else

        {

//            echo "pas de mise à jour";

//            die();

        }



        // récupération des modules de l'utilisateur





        $data["flash_message"] = (isset($_SESSION['message']))? $_SESSION['message']: "";

        if(isset($_SESSION["message"]))

        {

            unset($_SESSION["message"]);

        }



        if (!isset($_SESSION["id_user"]))

        {

            $this->session->set_flashdata('message', t('connect_to_userspace'));

            redirect("connexion");

            return;

        }

//        url pour récupérer un produit préçis en BD à partir de son id

        if($_SESSION["type_compte"] != "user")

        {

            $_SESSION["message"]= t('youre_admin');

            redirect("a/adashboard");

            return;

        }



//        Récupération des paiements possibles effectués par l'utilisateur

        $data["paiements"] = $this->admin_model->get_achat($_SESSION["id_user"], $id_param);



        $data["lg"] = $this->lg;

        $data["title"] = $page;

        $data["page"] = $page;

        $data["admin_space"] = 0;



        $this->load->view('templates/header', $data);

        $this->load->view('templates/base_page');

        // Le lecteur conserve la navigation utilisateur globale. Le sommaire
        // du cours est désormais rendu dans la page de lecture, juste à côté.
        $this->load->view('templates/user_menu');

//        $this->load->view('templates/option_menu');

        $this->load->view('templates/app_toast', $data);
        $data["flash_message"] = "";
        $this->load->view('pages/' . $page, $data);

        $this->load->view('templates/close_page');

//        $this->load->view('templates/user_menu');

        $this->load->view('templates/footer');

    }



    public function quiz_get($id_param=0)

    {

        $page = "quiz";

        $data["flash_message"] = (isset($_SESSION['message_prive']))? $_SESSION['message_prive']: "";



        if(isset($_SESSION["message_prive"]))

        {

            unset($_SESSION["message_prive"]);

        }



        if (!isset($_SESSION["id_user"]))

        {

            $this->session->set_flashdata('message',t('connect_to_userspace'));

            redirect("connexion");

            return;

        }



        // récupération des données de l'utilisateur

        $data["user"] = $this->admin_model->get_user($_SESSION["id_user"]);

        $module = $this->admin_model->get_module($id_param);

        $data["module"] = $module;

        $data["lessons"] = $this->admin_model->get_module_lessons($id_param);



        $data["flash_message"] = (isset($_SESSION['message']))? $_SESSION['message']: "";

        if(isset($_SESSION["message"]))

        {

            unset($_SESSION["message"]);

        }



        if (!isset($_SESSION["id_user"]))

        {

            $this->session->set_flashdata('message',t('connect_to_userspace'));

            redirect("connexion");

            return;

        }

//        url pour récupérer un produit préçis en BD à partir de son id

        if($_SESSION["type_compte"] != "user")

        {

            $data["message"]= t('youre_admin');

            redirect("a/adashboard");

            return;

        }





        $data["lg"] = $this->lg;

        $data["title"] = $page;

        $data["page"] = $page;

        $data["admin_space"] = 0;



        $this->load->view('templates/header', $data);

        $this->load->view('templates/base_page');

        $this->load->view('templates/user_menu');

//        $this->load->view('templates/option_menu');

        $this->load->view('templates/app_toast', $data);
        $data["flash_message"] = "";
        $this->load->view('pages/' . $page, $data);

        $this->load->view('templates/close_page');

//        $this->load->view('templates/user_menu');

        $this->load->view('templates/footer');

    }



//    Afficher un module

//id_param correspond à l'id du module à charger

//id_param2 correspond à la leçon à charger

    public function l_get($id_param=0, $id_param2=0, $id_param3=0)

    {

        redirect(base_url().$this->lg."/f/".$id_param.'/'.$id_param2.'/'.$id_param3);

    }



//    Marquer un module comme terminé

    public function e_post()

    {

        if (!isset($_SESSION["id_user"]))

        {

            $this->session->set_flashdata('message', t('connect_to_userspace'));

            redirect("connexion");

            return;

        }



        //        url pour récupérer un produit préçis en BD à partir de son id

        if($_SESSION["type_compte"] != "user")

        {

            $data["message"]= t('youre_admin');

            redirect("a/adashboard");

            return;

        }





        $new_data = (array)$this->post();

        $web = (isset($new_data['web']))? $new_data['web']: 0;

        $adresse = base_url();



        if (isset($new_data["web"]))

            unset($new_data["web"]);



        if(!$this->post())

        {

            if($web)

            {

                $this->session->set_flashdata('message', t('no_data'));

                $_SESSION["message_prive"] = t("no_data");

                redirect("u/courses");

                return;

            }



            $this->reponse->body = t('no_data');

            $this->reponse->code = "104";

            $this->reponse->status = "failed";

            $this->response($this->reponse, REST_Controller::HTTP_OK);

            return;

        }



        if($new_data)

        {

            $page = "follow";

            $message = t('congrats');

            $this->session->set_flashdata('message', $message);

            $_SESSION["message_prive"] = t($message);



            // récupération des données de l'utilisateur

            $data["user"] = $this->admin_model->get_user($_SESSION["id_user"]);

            $data["module"] = $this->admin_model->get_module($new_data["id_module"]);

            $data["lessons"] = $this->admin_model->get_module_lessons($new_data["id_module"]);

            $data["lesson"] = $this->admin_model->get_lesson_pos($new_data["id_module"], $new_data["position_next"]);





//            print_r($data["lesson"]);

            if(!$data["lesson"])

            {

                $message = t('congrats_last');

                $this->session->set_flashdata('message', $message);

                $_SESSION["message_prive"] = t($message);

                $data["lesson"] = $this->admin_model->get_lesson_pos($new_data["id_module"], $new_data["position_next"]-1);

                $new_data["position_next"] = $new_data["position_next"]-1;



//                Envoyer au niveau du QUIZ

                redirect("u/evaluations/".$new_data["id_module"]);

            }



//            echo "nous sommes à ".($new_data["position_next"]-1);

            // récupération des modules de l'utilisateur

            $new_data["niveau_progression"] = (int) $new_data["position_next"];

            $new_data["id_lesson"] = $data["lesson"]->id_cours;

            $new_data["id_user"] = $_SESSION["id_user"];

            $data["position"] = $new_data["niveau_progression"];



            unset($new_data["position_next"]);

            unset($new_data["position_current"]);



            //Check progression

            $exist = $this->admin_model->check_progression($new_data);

            $retour = false;

            $new_data["date_achat"] = date("Y-m-d H:i:s");



            if ($exist)

            {

                if((int) $exist->niveau_progression < (int) $new_data["niveau_progression"])

                {

                    $retour = $this->admin_model->update_progression($new_data);

                }



//                echo "ici";



            }else

            {

                $retour = $this->admin_model->add_progression($new_data);



            }





            $_SESSION["message_prive"] = t($message);



            if($web)

            {



                $data["lg"] = $this->lg;

                $data["title"] = $page;

                $data["page"] = $page;

                $data["admin_space"] = 0;



                redirect(base_url().$this->lg."/f/".$new_data["id_module"].'/'.$data["position"].'/0');

                return;

            }



            $this->reponse->body = $new_data;

            $this->reponse->code = "100";

            $this->reponse->status = "succes";

            $this->reponse->message = t("succes");

            $this->response($this->reponse, REST_Controller::HTTP_OK);

            return;



        }else

        {

            if($web)

            {

                $this->session->set_flashdata('message', t('invalid_data'));

                $_SESSION["message_prive"] = t("invalid_data");

                redirect("u/courses");

                return;

            }



            $this->reponse->body = t("invalid_data");

            $this->reponse->message = t("invalid_data");

            $this->reponse->code = "104";

            $this->reponse->status = "failed";

            $this->response($this->reponse, REST_Controller::HTTP_OK);

            return;



        }



    }



//    Procéder à l'évaluation d'un utilisateur et à l'attribution d'une note

    public function evaluate_post()

    {

        $message = t('discover_answer');



        if (!isset($_SESSION["id_user"]))

        {

            $this->session->set_flashdata('message',t('connect_to_userspace'));

            redirect("connexion");

            return;

        }



        //        url pour récupérer un produit préçis en BD à partir de son id

        if($_SESSION["type_compte"] != "user")

        {

            $data["message"]= t("youre_admin");

            redirect("a/adashboard");

            return;

        }





        $new_data = $this->post();

        $web = (isset($new_data['web']))? $new_data['web']: 0;

        $adresse = base_url();



        if (isset($new_data["web"]))

            unset($new_data["web"]);



        if(!$this->post())

        {

            if($web)

            {

                $this->session->set_flashdata('message', t('no_data'));

                $_SESSION["message_prive"] = t("no_data");

                redirect("u/stats");

                return;

            }



            $this->reponse->body = t('no_data');

            $this->reponse->code = "104";

            $this->reponse->status = "failed";

            $this->response($this->reponse, REST_Controller::HTTP_OK);

            return;

        }



        if($new_data)

        {

            $note = 0;



            $questions = $this->admin_model->get_questions_by_id($new_data["cours"]);

            $i = 1;

            foreach ($questions as $question) {

                if($question->rep1 == $new_data["opf".$question->id_question])

                {

                    $note++;

                }



            }



            $total = count($questions);



            if(($note / $total) > 0)

            {

                $message = t("congrats_note")."$note / $total .";

            }else

            {

                $message = t("unfort_1")."$note / $total ".t("unfort_2");



            }



            $_SESSION["note"] = "$note / $total";



//            print_r($_SESSION["note"]);

            //            update note of user

            $pnote["note"] = $_SESSION["note"];

            $pnote["id_user"] = $_SESSION["id_user"];

            $pnote["id_module"] = $new_data["cours"];

            $this->admin_model->update_note($pnote);



            $page = "result";

            $this->session->set_flashdata('message', $message);

            $_SESSION["message_prive"] = t($message);

            $_SESSION["message"] = t($message);



            if($web)

            {



                $data["lg"] = $this->lg;

                $data["title"] = $page;

                $data["page"] = $page;

                $data["admin_space"] = 0;



                redirect("u/result/".$new_data["cours"]);

                return;

            }



            $this->reponse->body = $new_data;

            $this->reponse->code = "100";

            $this->reponse->status = "succes";

            $this->reponse->message = t("succes");

            $this->response($this->reponse, REST_Controller::HTTP_OK);

            return;



        }else

        {

            if($web)

            {

                $this->session->set_flashdata('message', t('invalid_data'));

                $_SESSION["message_prive"] = t("invalid_data");

                redirect("u/stats");

                return;

            }



            $this->reponse->body = t("invalid_data");

            $this->reponse->message = t("invalid_data");

            $this->reponse->code = "104";

            $this->reponse->status = "failed";

            $this->response($this->reponse, REST_Controller::HTTP_OK);

            return;



        }
    }



    public function export_messages_get()

    {

        if (!isset($_SESSION["id_user"]) || $_SESSION["type_compte"] != "admin")

        {

            http_response_code(403);

            exit('Accès refusé');

        }



        $messages = $this->admin_model->get_admin_messages(0, 10000);



        $format = $this->input->get('format');

        if ($format === 'pdf') {

            show_error('Export PDF non disponible pour le moment. Utilisez CSV.', 400, 'Format non supporté');

            return;

        }



        header('Content-Type: text/csv; charset=UTF-8');

        header('Content-Disposition: attachment; filename="messages_export_' . date('Y-m-d_H-i-s') . '.csv"');



        $output = fopen('php://output', 'w');

        fputs($output, "\xEF\xBB\xBF");



        fputcsv($output, [

            'ID',

            'Titre',

            'Destinataire',

            'Date d\'envoi',

            'Destinataires (estimé)',

            'Taux d\'ouverture',

            'Contenu'

        ]);



        foreach ($messages as $m) {

            $destinataires = $this->admin_model->get_message_recipients_count($m);

            $taux_ouverture = $this->admin_model->get_message_read_rate($m);

            $destinataire_label = $this->admin_model->get_message_recipient_label($m);

            fputcsv($output, [

                $m->id_message,

                $m->libelle,

                $destinataire_label,

                date('d/m/Y H:i', strtotime($m->date_envoi)),

                $destinataires,

                $taux_ouverture . '%',

                str_replace(["\r", "\n"], ' ', strip_tags($m->description))

            ]);

        }



        fclose($output);

        exit;

    }

    /**
     * Réponse JSON pour les actions messages (espace utilisateur).
     */
    private function json_message_response($payload)
    {
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($payload);
    }

    /**
     * AJAX : Marquer un message comme lu (espace utilisateur)
     * Note: méthode suffixée _post car REST_Controller utilise la convention method_http()
     */
    public function mark_message_read_post($id_message)
    {
        $id_user = isset($_SESSION["id_user"]) ? $_SESSION["id_user"] : null;
        if (!$id_user) {
            $this->json_message_response(['success' => false, 'message' => 'Non connecté']);
            return;
        }

        $result = (bool) $this->admin_model->mark_single_message_read($id_user, $id_message);
        $this->json_message_response([
            'success' => $result,
            'message' => $result ? 'Message marqué comme lu' : 'Impossible de marquer ce message comme lu',
            'unread_count' => $this->admin_model->count_unread_user_messages($id_user),
        ]);
    }

    /**
     * AJAX : Marquer comme lu - version GET pour compatibilité
     */
    public function mark_message_read($id_message)
    {
        $this->mark_message_read_post($id_message);
    }

    /**
     * AJAX : Tout marquer comme lu
     */
    public function mark_all_messages_read_post()
    {
        $id_user = isset($_SESSION["id_user"]) ? $_SESSION["id_user"] : null;
        if (!$id_user) {
            $this->json_message_response(['success' => false, 'message' => 'Non connecté']);
            return;
        }

        $this->admin_model->mark_user_messages_as_read($id_user);
        $this->json_message_response([
            'success' => true,
            'message' => 'Tous les messages ont été marqués comme lus',
            'unread_count' => 0,
        ]);
    }

    public function mark_all_messages_read()
    {
        $this->mark_all_messages_read_post();
    }

    /**
     * AJAX : Archiver/Désarchiver un message (espace utilisateur)
     */
    public function toggle_archive_post($id_message)
    {
        $id_user = isset($_SESSION["id_user"]) ? $_SESSION["id_user"] : null;
        if (!$id_user) {
            $this->json_message_response(['success' => false, 'message' => 'Non connecté']);
            return;
        }

        $message = $this->admin_model->get_message((int) $id_message);
        if (!$this->admin_model->user_can_view_message($id_user, $message)) {
            $this->json_message_response(['success' => false, 'message' => 'Message introuvable ou accès refusé']);
            return;
        }

        $archived = $this->admin_model->toggle_message_archive($id_message, $id_user);
        $this->json_message_response([
            'success' => true,
            'archived' => (bool) $archived,
            'message' => $archived ? 'Message archivé' : 'Message désarchivé',
            'unread_count' => $this->admin_model->count_unread_user_messages($id_user),
        ]);
    }

    /**
     * AJAX : Archiver/Désarchiver - version GET pour compatibilité
     */
    public function toggle_archive($id_message)
    {
        $this->toggle_archive_post($id_message);
    }

    /**
     * AJAX : Supprimer un message côté utilisateur (soft delete)
     */
    public function delete_user_message_post($id_message)
    {
        $id_user = isset($_SESSION["id_user"]) ? $_SESSION["id_user"] : null;
        if (!$id_user) {
            $this->json_message_response(['success' => false, 'message' => 'Non connecté']);
            return;
        }

        $result = (bool) $this->admin_model->delete_user_message($id_message, $id_user);
        $this->json_message_response([
            'success' => $result,
            'message' => $result ? 'Message supprimé' : 'Erreur lors de la suppression',
            'unread_count' => $this->admin_model->count_unread_user_messages($id_user),
        ]);
    }

    /**
     * AJAX : Supprimer - version GET pour compatibilité
     */
    public function delete_user_message($id_message)
    {
        $this->delete_user_message_post($id_message);
    }

}

