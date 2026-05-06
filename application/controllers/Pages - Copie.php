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
    private $cookieExpTime = 2678400;
    protected $token_border = "UA2023";


    public $footer = "";

    public function __construct()
    {
        // Construct the parent class
        parent::__construct();

        //        $data["user_art"] = $art;
        $lg = $this->config->item("language");
        $lga = $this->config->item("language_abbr");

        $this->lg = $lga;
        $this->adresse = base_url();


        $this->lang->load('vc', $lg);
        $this->load->library('pagination');
    }

    /*** cette méthode permet de visualiser la page d'accueil ***/
    public function index_get($page = "home", $data=[])
    {
        $data["lg"] = $this->lg;
        $data["title"] = "home";
        $data["message"] = (isset($_SESSION['message']))? $_SESSION['message']: "";
        $this->home_u($page, $data);
    }

    public function change_language_get($lgn="fr")
    {

        if($lgn == "en")
        {
            $this->config->set_item("language", "english");
        }else
        {
            $this->config->set_item("language", "french");
        }

        $this->lg = $lgn;
        $this->lang->load('vc', $this->config->item("language"));
        redirect(base_url.$lgn);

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
        $user = $this->admin_model->existing_account("nouyepsteve2@gmail.com");

        $data = (array) $user;
        $data["email"] = "nouyepsteve@gmail.com";
        $data["token"] = time();
        //        envoi du mail
        $data["lien"] = $this->adresse."activation/".$data["token"];
        //        envoi du mail d'activation de compte
        /****** selection de la langue *****/
        $langue_defaut = 1;
        $titre = t("created_account");;
        $template = "createdaccount";
        //        réponse au client

        $mail = false;
        echo "Déjà ici mail = false 1";

        if (base_url() == "http://localhost/ulif/")
        {
            echo "Déjà ici mail = false 2";

            $mail = 1;
        }else
        {
            echo "Déjà ici mail = false 3";
            $mail = $this->mailer->sendMail($data["email"], $titre, $data, $template);
            die();
        }

        echo "Déjà ici mail = false 4";
        die();


        if($mail)
        {
            print_r($user);
            echo "Mail envoyé";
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
        $data["categories"] = $this->admin_model->get_categories(0, 100);
        $data["testis"] = $this->admin_model->get_testimonies(0, 100);
        $data["partners"] = $this->admin_model->get_partners(0, 100);


        $this->load->view('templates/header', $data);
        $this->load->view('templates/menu_principal');
        $this->load->view('templates/section_principal');
        $this->load->view('templates/section_categories');
        $this->load->view('templates/section_cours');
        $this->load->view('templates/section_temoignages');
        $this->load->view('templates/section_works');
        $this->load->view('templates/section_citation');
        $this->load->view('templates/section_partner');
        $this->load->view('templates/app_footer');
        $this->load->view('templates/footer');
        return;

    }

    public function connexion_get($page="connexion")
    {
        $data["title"] = $page;

        $this->load->view('templates/header', $data);
        $this->load->view('templates/menu_principal');
        $this->load->view('pages/connexion');
        $this->load->view('templates/app_footer');
        $this->load->view('templates/footer');
        return;

    }

    public function inscription_get($page="inscription")
    {

        $data["title"] = $page;

        $this->load->view('templates/header', $data);
        $this->load->view('templates/menu_principal');
        $this->load->view('pages/inscription');
        $this->load->view('templates/app_footer');
        $this->load->view('templates/footer');
        return;

    }

    // Accès à la page A propos
    public function about_get($page="about")
    {
        $data["title"] = $page;

        $this->load->view('templates/header', $data);
        $this->load->view('templates/header');
        $this->load->view('templates/menu_principal');
        $this->load->view('pages/about');
        $this->load->view('templates/app_footer');
        $this->load->view('templates/footer');
        return;

    }

    // Accès à la page categories
    public function category_get($page="category")
    {

        $data["title"] = $page;

        $this->load->view('templates/header', $data);
        $this->load->view('templates/menu_principal');
        $this->load->view('pages/categories');
        $this->load->view('templates/app_footer');
        $this->load->view('templates/footer');
        return;

    }

    // Accès à la page temoignanges
    public function testimony_get($page="testimony")
    {
        $data["title"] = $page;

        $this->load->view('templates/header', $data);
        $this->load->view('templates/menu_principal');
        $this->load->view('pages/testimonies');
        $this->load->view('templates/app_footer');
        $this->load->view('templates/footer');
        return;

    }

    // Accès à la page Boutique
    public function shop_get($page="shop")
    {
        $data["title"] = $page;

        $this->load->view('templates/header', $data);
        $this->load->view('templates/menu_principal');
        $this->load->view('pages/shop');
        $this->load->view('templates/app_footer');
        $this->load->view('templates/footer');
        return;

    }

    // Accès à la page Contact
    public function contact_get($page="contact")
    {
        $data["title"] = $page;

        $this->load->view('templates/header', $data);
        $this->load->view('templates/menu_principal');
        $this->load->view('pages/contact');
        $this->load->view('templates/app_footer');
        $this->load->view('templates/footer');
        return;

    }

    // Accès à la page Product
    public function product_get($category = "course", $id=0)
    {
        $data["title"] = "product";

        $this->load->view('templates/header', $data);
        $this->load->view('templates/menu_principal');
        $this->load->view('pages/product');
        $this->load->view('templates/app_footer');
        $this->load->view('templates/footer');
        return;

    }


    // Accès à la page User_space (espace utilisateur)

    public function user_space_get()
    {

        if (!isset($_SESSION["id_user"]))
        {
            $this->index_get();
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
            redirect("a/adashborad");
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
            $this->connexion_get();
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

        $data["flash_message"] = (isset($_SESSION['message']))? $_SESSION['message']: "";
        if(isset($_SESSION["message"]))
        {
            unset($_SESSION["message"]);
        }

        if (!isset($_SESSION["id_user"]))
        {
            $this->connexion_get();
            return;
        }

        // récupération des données de l'utilisateur
        $data["user"] = $this->admin_model->get_user($_SESSION["id_user"]);
        // récupération des modules de l'utilisateur


        $data["flash_message"] = (isset($_SESSION['message']))? $_SESSION['message']: "";
        if(isset($_SESSION["message"]))
        {
            unset($_SESSION["message"]);
        }

        if (!isset($_SESSION["id_user"]))
        {
            $this->connexion_get();
            return;
        }
//        url pour récupérer un produit préçis en BD à partir de son id
        if($_SESSION["type_compte"] != "admin")
        {
            $data["message"]= "Vous n'êtes pas administrateur";
            redirect("connexion");
            return;
        }

        if($page == "adashboard")
        {
            $data["user"] = $this->admin_model->get_user($_SESSION["id_user"]);
            $data["stats_admin"] = $this->admin_model->get_stats();
            $nbre_page = 0;
        }

        if($page == "lesson_update")
        {
            $data["flash_message"] = (isset($_SESSION['message_prive']))? $_SESSION['message_prive']: "";
            $data['categorie'] = $this->admin_model->get_lesson($id_param);
        }

        if($page == "acourses")
        {
            $data["flash_message"] = (isset($_SESSION['message_prive']))? $_SESSION['message_prive']: "";
            $data["courses"] = $this->admin_model->get_admin_modules(0, 100);
            $data["categories"] = $this->admin_model->get_categories(0,100);
            $nbre_page = 0;
        }

        if($page == "module_update")
        {
            $data["flash_message"] = (isset($_SESSION['message_prive']))? $_SESSION['message_prive']: "";

            $module = $this->admin_model->get_module_data_id($id_param);
            $data['module'] = $module;
            $data['lessons'] = $this->admin_model->get_module_lessons($module->id_module);
        }

        if($page == "acategories")
        {
            $data["categories"] = $this->admin_model->get_categories(0, 100);
            $data["flash_message"] = (isset($_SESSION['message_prive']))? $_SESSION['message_prive']: "";
            if(isset($_SESSION['message_prive']))
                unset($_SESSION['message_prive']);

            $nbre_page = 0;
        }

        if($page == "cat_update")
        {
            $data['categorie'] = $this->admin_model->get_categorie_data_id($id_param);
        }

        if($page == "atesti")
        {
            $data["testis"] = $this->admin_model->get_testimonies(0, 100);
            $data["flash_message"] = (isset($_SESSION['message_prive']))? $_SESSION['message_prive']: "";
            if(isset($_SESSION['message_prive']))
                unset($_SESSION['message_prive']);

            $nbre_page = 0;
        }

        if($page == "testi_update")
        {
            $data['testi'] = $this->admin_model->get_testimony($id_param);
        }

        if($page == "apartner")
        {
            $data["partners"] = $this->admin_model->get_partners(0, 100);
            $data["flash_message"] = (isset($_SESSION['message_prive']))? $_SESSION['message_prive']: "";
            if(isset($_SESSION['message_prive']))
                unset($_SESSION['message_prive']);

            $nbre_page = 0;
        }

        if($page == "partner_update")
        {
            $data['partner'] = $this->admin_model->get_partner($id_param);
        }

        if($page == "aevaluations")
        {
            $data['evaluations'] = ["Eval 1", "Eval 2"];
            $nbre_page = 0;
        }

        if($page == "aseminars")
        {

            $data['seminars'] = ["Eval 1", "Eval 2"];
            $nbre_page = 0;
        }

        if($page == "apaiements")
        {

            $data["paiements"] = $this->article_model->get_paiements($id_param, $id_param2, 0, 100);
            $nbre_page = 0;
        }

        if($page == "amessages")
        {

            $data["messages"] = $this->article_model->get_paiements($id_param, $id_param2, 0, 100);
            $nbre_page = 0;
        }

        if($page == "astats")
        {

            $data["messages"] = $this->article_model->get_paiements($id_param, $id_param2, 0, 100);
            $nbre_page = 0;
        }

        if($page == "asettings")
        {

            $data["settings"] = $this->article_model->get_paiements($id_param, $id_param2, 0, 100);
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
        $this->session->set_flashdata('message','Suppression réussie!');
        $_SESSION["message_prive"] = t('Suppression réussie!');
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

        $retour = $this->admin_model->del_t($id_p);
        $data = [];
        $this->session->set_flashdata('message','Suppression réussie!');
        $_SESSION["message_prive"] = t('Suppression réussie!');
        redirect("a/apartner");
    }

    //    activation du compte d'un User
    public function activation_get($token="")
    {

        $data = [];
        $user = [];
        if ($token != "")
        {
            $user = $this->admin_model->get_user_by_token($token);
        }else
        {
            $token = false;
        }

        if((!$token) || (!$user))
        {

            $data["title"] = t("Echec de l'activation de compte");
            $data["message"] = "compte_not_active";
            $this->views('connexion', $data);
            return;
        }

        $data["etat"] = 1;
        $data["token"] = md5($this->token_border.$user->email.time());
        $arts = $this->admin_model->update_user($data, $user->id_user);
        $data["title"] = t("Activation de compte réussie");
        $data["message"] = "compte_active";

        $this->session->set_flashdata('message', t('compte_active'));

        redirect("connexion");
        return;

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
            $this->connexion_get();
            return;
        }

        // récupération des données de l'utilisateur
        $data["user"] = $this->admin_model->get_user($_SESSION["id_user"]);
        // récupération des modules de l'utilisateur


        $data["flash_message"] = (isset($_SESSION['message']))? $_SESSION['message']: "";
        if(isset($_SESSION["message"]))
        {
            unset($_SESSION["message"]);
        }

        if (!isset($_SESSION["id_user"]))
        {
            $this->connexion_get();
            return;
        }
//        url pour récupérer un produit préçis en BD à partir de son id
        if($_SESSION["type_compte"] != "user")
        {
            $data["message"]= "Vous êtes un administrateur";
            redirect("a/adashboard");
            return;
        }

        if($page == "dashboard")
        {
            $data["user"] = $this->admin_model->get_user($_SESSION["id_user"]);
            $data["stats_admin"] = $this->admin_model->get_stats();
            $nbre_page = 0;
        }

        if($page == "courses")
        {
            $data["flash_message"] = (isset($_SESSION['message_prive']))? $_SESSION['message_prive']: "";
            $data["courses"] = $this->admin_model->get_user_modules($_SESSION["id_user"], 0, 100);
            $nbre_page = 0;
        }

        if($page == "read")
        {
            $data["flash_message"] = (isset($_SESSION['message_prive']))? $_SESSION['message_prive']: "";
            $data['lessons'] = $this->admin_model->get_lesson_complete($id_param);
        }

        if($page == "evaluations")
        {
            $data['evaluations'] = ["Eval 1", "Eval 2"];
            $nbre_page = 0;
        }

        if($page == "seminars")
        {

            $data['seminars'] = ["Eval 1", "Eval 2"];
            $nbre_page = 0;
        }

        if($page == "paiements")
        {

            $data["paiements"] = $this->article_model->get_paiements($id_param, $id_param2, 0, 100);
            $nbre_page = 0;
        }

        if($page == "messages")
        {

            $data["messages"] = $this->article_model->get_paiements($id_param, $id_param2, 0, 100);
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

        $this->load->view('templates/header', $data);
        $this->load->view('templates/base_page');
        $this->load->view('templates/user_menu');
//        $this->load->view('templates/option_menu');
        $this->load->view('pages/' . $page);
        $this->load->view('templates/close_page');
//        $this->load->view('templates/user_menu');
        $this->load->view('templates/footer');
    }

//    Afficher un module
    public function f_get($id_param=0)
    {
        $page = "follow";
        $data["flash_message"] = (isset($_SESSION['message']))? $_SESSION['message']: "";
        if(isset($_SESSION["message"]))
        {
            unset($_SESSION["message"]);
        }

        if (!isset($_SESSION["id_user"]))
        {
            $this->connexion_get();
            return;
        }

        // récupération des données de l'utilisateur
        $data["user"] = $this->admin_model->get_user($_SESSION["id_user"]);
        $data["module"] = $this->admin_model->get_module($id_param);
        $data["lessons"] = $this->admin_model->get_module_lessons($id_param);
        // récupération des modules de l'utilisateur


        $data["flash_message"] = (isset($_SESSION['message']))? $_SESSION['message']: "";
        if(isset($_SESSION["message"]))
        {
            unset($_SESSION["message"]);
        }

        if (!isset($_SESSION["id_user"]))
        {
            $this->connexion_get();
            return;
        }
//        url pour récupérer un produit préçis en BD à partir de son id
        if($_SESSION["type_compte"] != "user")
        {
            $data["message"]= "Vous êtes un administrateur";
            redirect("a/adashboard");
            return;
        }


        $data["lg"] = $this->lg;
        $data["title"] = $page;
        $data["page"] = $page;
        $data["admin_space"] = 0;

        $this->load->view('templates/header', $data);
        $this->load->view('templates/base_page');
        $this->load->view('templates/course_menu');
//        $this->load->view('templates/option_menu');
        $this->load->view('pages/' . $page);
        $this->load->view('templates/close_page');
//        $this->load->view('templates/user_menu');
        $this->load->view('templates/footer');
    }

//    Marquer un module comme terminé
    public function e_post()
    {
        if (!isset($_SESSION["id_user"]))
        {
            $this->connexion_get();
            return;
        }

        //        url pour récupérer un produit préçis en BD à partir de son id
        if($_SESSION["type_compte"] != "user")
        {
            $data["message"]= "Vous êtes un administrateur";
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
            $message = "Félicitations! Vous avez terminé la leçon précedente.";

            
        // récupération des données de l'utilisateur
        $data["user"] = $this->admin_model->get_user($_SESSION["id_user"]);
        $data["module"] = $this->admin_model->get_module($id_param);
        $data["lessons"] = [$this->admin_model->get_lesson_pos($id_param2, $id_param3)];
        // récupération des modules de l'utilisateur



        $data["lg"] = $this->lg;
        $data["title"] = $page;
        $data["page"] = $page;
        $data["admin_space"] = 0;

        $this->load->view('templates/header', $data);
        $this->load->view('templates/base_page');
        $this->load->view('templates/course_menu');
//        $this->load->view('templates/option_menu');
        $this->load->view('pages/' . $page);
        $this->load->view('templates/close_page');
//        $this->load->view('templates/user_menu');
        $this->load->view('templates/footer');



            $retour = $this->admin_model->update_lesson($id_r, $new_data);


            if($web)
            {
                $this->session->set_flashdata('message', t($message));
                $_SESSION["message_prive"] = t($message);
                redirect("f/acourses");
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

            $this->reponse->body = "Aucune donnée trouvée";
            $this->reponse->message = t("invalid_data");
            $this->reponse->code = "104";
            $this->reponse->status = "failed";
            $this->response($this->reponse, REST_Controller::HTTP_OK);
            return;

        }


    }

}
