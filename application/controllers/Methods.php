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

class Methods extends REST_Controller

{



    public $adresse = "www.test.ulif.app/";

    public $url = "www.test.ulif.app/";



    public $response = "";

    public $repertoire_rubrique = "categories";

    public $repertoire_event = "events";

    public $repertoire_testi = "temoignages";

    public $repertoire_partenaire = "partenaires";

    public $repertoire_citation = "citations";

    public $repertoire_banner = "banner";

    public $repertoire_article = "cours";

    public $repertoire_module = "module";

    public $repertoire_audio = "audio";

    public $repertoire_video = "video";

    public $repertoire_pdf = "pdf";

    public $repertoire_pptx = "pptx";

    public $repertoire_ebook = "ebook";



    protected $token_border = "ULIF2023";

    private $cookieExpTime = 2678400;

    public $lg = "fr";

    private $api_key = "36e046248d92a7";

    private $api_secret = "d6770a839188b6e303fa253b9a406b27134efa1ccdaffd7b15a56943c85b5a79";

    private $captcha_secret = "6LdgcEMlAAAAAEGZVy21kT9lQaZM_z8C8HZJQBbS";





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



//    ajouter une nouvelle rubrique

    public function add_categorie_post()

    {

        $data = $this->post();

        $web = (isset($data['web']))? $data['web']: 0;



        if (isset($data["web"]))

            unset($data["web"]);



        if(!$this->post())

        {

            if($web)

            {

                $this->session->set_flashdata('message', t('no_data'));

                $_SESSION["message_prive"] = t("no_data");

                redirect("a/acategories");

                return;

            }



            $this->reponse->body = t('no_data');

            $this->reponse->code = "104";

            $this->reponse->status = "failed";

            $this->response($this->reponse, REST_Controller::HTTP_OK);

            return;

        }



        if($data)

        {

//            upload de l'image de la rubrique

            if (@$_FILES["image"]["size"] > 0)

            {

                $adresse = base_url();

                $_FILES['image']["name"] = "cat" . time() . "." . $ext = pathinfo($_FILES["image"]["name"], PATHINFO_EXTENSION);

                $chemin1 = $this->file->uploader_image($_FILES["image"], $this->repertoire_rubrique);

                $data["img_cat"] = $adresse . $chemin1;



                $chemin_min = $this->resizing2($chemin1, $this->repertoire_rubrique);

//                print_r($data['image']);



                $fichier = str_replace($adresse, "", $data["img_cat"]);

                if (!is_file($fichier)) {

                    $resultat["message"] = "Problème d'upload de l'image";



                    if($web)

                    {

                        $this->session->set_flashdata('message', t('image_failed'));

                        $_SESSION["message_prive"] = t("image_failed");

                        redirect("a/acategories");

                        return;

                    }



                    $this->reponse->body = t('image_failed');

                    $this->reponse->code = "104";

                    $this->reponse->status = "failed";

                    $this->response($this->reponse, REST_Controller::HTTP_OK);

                    return;

                }



                $data["img_cat_min"] = $adresse.$chemin_min;



            }



//            gestion de la langue



//            ajout du data_id et du lien dynamique

            $data["data_id"] = time();

            $data["lien_dynamique"] = $this->reecriture_lien($data["libelle_cat"]).$data["data_id"];

            $retour = $this->admin_model->add_categorie($data);



            if($web)

            {

                $this->session->set_flashdata('message', t('succes'));

                $_SESSION["message_prive"] = t("succes");

                redirect("a/acategories");

                return;

            }



            $this->reponse->body = $data;

            $this->reponse->code = "100";

            $this->reponse->status = "Rubrique crée avec Succès";

            $this->reponse->message = t("succes");

            $this->response($this->reponse, REST_Controller::HTTP_OK);

            return;

        }else

        {

            if($web)

            {

                $this->session->set_flashdata('message', t('invalid_data'));

                $_SESSION["message_prive"] = t("invalid_data");

                redirect("a/acategories");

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





    //    ajouter un nouveau produit

    public function add_product_post()

    {

        $data = $this->post();

        $web = (isset($data['web']))? $data['web']: 0;



        if (isset($data["web"]))

            unset($data["web"]);



        if(!$this->post())

        {

            if($web)

            {

                $this->session->set_flashdata('message', t('no_data'));

                $_SESSION["message_prive"] = t("no_data");

                redirect("a/agadgets");

                return;

            }



            $this->reponse->body = t('no_data');

            $this->reponse->code = "104";

            $this->reponse->status = "failed";

            $this->response($this->reponse, REST_Controller::HTTP_OK);

            return;

        }



        if($data)

        {

//            upload de l'image de la rubrique

            if (@$_FILES["image"]["size"] > 0)

            {

                $adresse = base_url();

                $_FILES['image']["name"] = "cat" . time() . "." . $ext = pathinfo($_FILES["image"]["name"], PATHINFO_EXTENSION);

                $chemin1 = $this->file->uploader_image($_FILES["image"], $this->repertoire_module);

                $data["img"] = $adresse . $chemin1;



//                $chemin_min = $this->resizing2($chemin1, $this->repertoire_module);

//                print_r($data['image']);



                $fichier = str_replace($adresse, "", $data["img"]);

                if (!is_file($fichier)) {

                    $resultat["message"] = "Problème d'upload de l'image";



                    if($web)

                    {

                        $this->session->set_flashdata('message', t('image_failed'));

                        $_SESSION["message_prive"] = t("image_failed");

                        redirect("a/agadgets");

                        return;

                    }



                    $this->reponse->body = t('image_failed');

                    $this->reponse->code = "104";

                    $this->reponse->status = "failed";

                    $this->response($this->reponse, REST_Controller::HTTP_OK);

                    return;

                }



//                $data["img_cat_min"] = $adresse.$chemin_min;



            }



//            gestion de la langue



//            ajout du data_id et du lien dynamique

            $retour = $this->admin_model->add_gadget($data);



            if($web)

            {

                $this->session->set_flashdata('message', t('succes'));

                $_SESSION["message_prive"] = t("succes");

                redirect("a/agadgets");

                return;

            }



            $this->reponse->body = $data;

            $this->reponse->code = "100";

            $this->reponse->status = "Rubrique crée avec Succès";

            $this->reponse->message = t("succes");

            $this->response($this->reponse, REST_Controller::HTTP_OK);

            return;

        }else

        {

            if($web)

            {

                $this->session->set_flashdata('message', t('invalid_data'));

                $_SESSION["message_prive"] = t("invalid_data");

                redirect("a/agadgets");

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





    //    ajouter un nouvel évènement

    public function add_seminar_post()

    {

        $data = $this->post();

        $web = (isset($data['web']))? $data['web']: 0;



        if (isset($data["web"]))

            unset($data["web"]);



        if(!$this->post())

        {

            if($web)

            {

                $this->session->set_flashdata('message', t('no_data'));

                $_SESSION["message_prive"] = t("no_data");

                redirect("a/aseminars");

                return;

            }



            $this->reponse->body = t('no_data');

            $this->reponse->code = "104";

            $this->reponse->status = "failed";

            $this->response($this->reponse, REST_Controller::HTTP_OK);

            return;

        }



        if($data)

        {

//            upload de l'image de la rubrique

            if (@$_FILES["image"]["size"] > 0)

            {

                $adresse = base_url();

                $_FILES['image']["name"] = "cat" . time() . "." . $ext = pathinfo($_FILES["image"]["name"], PATHINFO_EXTENSION);

                $chemin1 = $this->file->uploader_image($_FILES["image"], $this->repertoire_event);

                $data["img_cat"] = $adresse . $chemin1;



//                $chemin_min = $this->resizing2($chemin1, $this->repertoire_event);

//                print_r($data['image']);



                $fichier = str_replace($adresse, "", $data["img_cat"]);

                if (!is_file($fichier)) {

                    $resultat["message"] = "Problème d'upload de l'image";



                    if($web)

                    {

                        $this->session->set_flashdata('message', t('image_failed'));

                        $_SESSION["message_prive"] = t("image_failed");

                        redirect("a/aseminars");

                        return;

                    }



                    $this->reponse->body = t('image_failed');

                    $this->reponse->code = "104";

                    $this->reponse->status = "failed";

                    $this->response($this->reponse, REST_Controller::HTTP_OK);

                    return;

                }



                $data["img_cat_min"] = $data["img_cat"];



            }



//            gestion de la langue



//            ajout du data_id et du lien dynamique

            $data["data_id"] = time();

            $data["lien_dynamique"] = $this->reecriture_lien($data["libelle_cat"]).$data["data_id"];

            $retour = $this->admin_model->add_event($data);



            if($web)

            {

                $this->session->set_flashdata('message', t('succes'));

                $_SESSION["message_prive"] = t("succes");

                redirect("a/aseminars");

                return;

            }



            $this->reponse->body = $data;

            $this->reponse->code = "100";

            $this->reponse->status = "Evenement crée avec Succès";

            $this->reponse->message = t("succes");

            $this->response($this->reponse, REST_Controller::HTTP_OK);

            return;

        }else

        {

            if($web)

            {

                $this->session->set_flashdata('message', t('invalid_data'));

                $_SESSION["message_prive"] = t("invalid_data");

                redirect("a/aseminars");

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



// search user

    public function search_post()

    {

        $data = $this->post();

        $web = (isset($data['web']))? $data['web']: 0;



        if (isset($data["web"]))

            unset($data["web"]);



        if(!$this->post())

        {

            if($web)

            {

                $this->session->set_flashdata('message', t('no_data'));

                $_SESSION["message_prive"] = t("no_data");

                redirect("a/alist");

                return;

            }



            $this->reponse->body = t('no_data');

            $this->reponse->code = "104";

            $this->reponse->status = "failed";

            $this->response($this->reponse, REST_Controller::HTTP_OK);

            return;

        }



        if($data)

        {

            $cle = $data["cle"];

            $retour = $this->admin_model->search_user($cle);



            if($retour)

            {

                $_SESSION["resultat"] = $retour;


            }else

            {

                $_SESSION["resultat"] = false;

            }



            if($web)

            {

                $this->session->set_flashdata('message', t('succes'));

                $_SESSION["message_prive"] = t("succes");

                redirect("a/alist");

                return;

            }



            $this->reponse->body = $data;

            $this->reponse->code = "100";

            $this->reponse->status = "Message crée avec Succès";

            $this->reponse->message = t("succes");

            $this->response($this->reponse, REST_Controller::HTTP_OK);

            return;

        }else

        {

            if($web)

            {

                $this->session->set_flashdata('message', t('invalid_data'));

                $_SESSION["message_prive"] = t("invalid_data");

                redirect("a/alist");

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



//    search module

    public function search_c_post()

    {

        $data = $this->post();

        $web = (isset($data['web']))? $data['web']: 0;



        if (isset($data["web"]))

            unset($data["web"]);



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



        if($data)

        {

            $cle = isset($data["cle"]) ? trim((string) $data["cle"]) : "";

            if ($cle === "")

            {

                if ($web)

                {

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

            $_SESSION["resultat_c_query"] = $cle;

            $retour = $this->admin_model->search_module($cle);



            if($retour)

            {

                $_SESSION["resultat_c"] =  $retour;

                $_SESSION["resultat_c_count"] = count($retour);

				/*13.09.25 Test JIRA ULPHAZ2-13 - Achille - Violette*/
                    /*$element= implode('__',$retour);
				    log_message('info', "TEST-VIOLETTE01: ". $element ); */

                    /*16.09.24 Test JIRA ULPHAZ2-13 - Violette*/

                    $element = json_encode($retour); // Convert array to a JSON formatted string

                    log_message('info','TEST-V :' . $element); // Pass the JSON string as the message parameter to log_message()

                    
				
            }else

            {

                $_SESSION["resultat_c"] = false;

                unset($_SESSION["resultat_c_count"]);

            }



            if($web)

            {

                $this->session->set_flashdata('message', t('succes'));

                $_SESSION["message_prive"] = t("succes");

                redirect("u/courses");

                return;

            }



            $this->reponse->body = $data;

            $this->reponse->code = "100";

            $this->reponse->status = "Message crée avec Succès";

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



    /**
     * Recherche instantanee utilisee par la barre du tableau de bord.
     * La reponse reste volontairement compacte pour garder l'interface rapide.
     */
    public function search_suggestions_get()
    {
        if (empty($_SESSION["id_user"]) || (!empty($_SESSION["type_compte"]) && $_SESSION["type_compte"] !== "user"))
        {
            $this->response(array("results" => array()), REST_Controller::HTTP_UNAUTHORIZED);
            return;
        }

        $query = trim((string) $this->get("q"));
        if ($query === "" || strlen($query) > 100)
        {
            $this->response(array("query" => $query, "results" => array()), REST_Controller::HTTP_OK);
            return;
        }

        $rows = $this->admin_model->search_module_suggestions($query, 48);
        $grouped = array();

        foreach ($rows as $row)
        {
            $module_id = (int) $row->id_module;
            if (!isset($grouped[$module_id]))
            {
                $image = trim((string) $row->img_module);
                if ($image === "")
                {
                    $image = base_url() . "applogo.jpg";
                }
                elseif (!preg_match('#^(?:https?:)?//#i', $image) && strpos($image, 'data:') !== 0)
                {
                    $image = base_url() . ltrim($image, '/');
                }

                $grouped[$module_id] = array(
                    "id" => $module_id,
                    "title" => trim((string) $row->titre_module),
                    "image" => $image,
                    "categories" => array(),
                    "access" => ((float) $row->prix <= 0) ? "Gratuit" : "Abonnement",
                    "url" => base_url() . $this->lg . "/product/" . rawurlencode((string) $row->data_id),
                );
            }

            $category = trim((string) $row->libelle_cat);
            if ($category !== "" && !in_array($category, $grouped[$module_id]["categories"], true))
            {
                $grouped[$module_id]["categories"][] = $category;
            }
        }

        $needle = function_exists('mb_strtolower') ? mb_strtolower($query, 'UTF-8') : strtolower($query);
        $results = array_values($grouped);
        usort($results, function ($left, $right) use ($needle) {
            $left_title = function_exists('mb_strtolower') ? mb_strtolower($left["title"], 'UTF-8') : strtolower($left["title"]);
            $right_title = function_exists('mb_strtolower') ? mb_strtolower($right["title"], 'UTF-8') : strtolower($right["title"]);
            $left_categories = function_exists('mb_strtolower') ? mb_strtolower(implode(' ', $left["categories"]), 'UTF-8') : strtolower(implode(' ', $left["categories"]));
            $right_categories = function_exists('mb_strtolower') ? mb_strtolower(implode(' ', $right["categories"]), 'UTF-8') : strtolower(implode(' ', $right["categories"]));

            $left_score = ($left_title === $needle) ? 0 : ((strpos($left_title, $needle) === 0) ? 1 : ((strpos($left_categories, $needle) === 0) ? 2 : 3));
            $right_score = ($right_title === $needle) ? 0 : ((strpos($right_title, $needle) === 0) ? 1 : ((strpos($right_categories, $needle) === 0) ? 2 : 3));

            return ($left_score === $right_score) ? strcasecmp($left["title"], $right["title"]) : ($left_score - $right_score);
        });

        $this->response(array(
            "query" => $query,
            "results" => array_slice($results, 0, 6),
        ), REST_Controller::HTTP_OK);
    }









    //    ajouter un nouveau message

    public function add_message_post()

    {

        $data = $this->post();

        $web = (isset($data['web']))? $data['web']: 0;



        if (isset($data["web"]))

            unset($data["web"]);



        if(!$this->post())

        {

            if($web)

            {

                $this->session->set_flashdata('message', t('no_data'));

                $_SESSION["message_prive"] = t("no_data");

                redirect("a/amessages");

                return;

            }



            $this->reponse->body = t('no_data');

            $this->reponse->code = "104";

            $this->reponse->status = "failed";

            $this->response($this->reponse, REST_Controller::HTTP_OK);

            return;

        }



        if($data)

        {
            $recipient_type = isset($data['recipient_type']) ? $data['recipient_type'] : 'all';
            $raw_ids = array();
            if (isset($data['id_user'])) {
                $raw_ids = is_array($data['id_user']) ? $data['id_user'] : array($data['id_user']);
            }
            $selected_ids = array();
            foreach ($raw_ids as $uid) {
                $uid = (int) $uid;
                if ($uid > 0) {
                    $selected_ids[$uid] = $uid;
                }
            }
            $selected_ids = array_values($selected_ids);

            // Message global = tous les utilisateurs ; ciblé = une ligne par destinataire
            if ($recipient_type === 'specific') {
                if (empty($selected_ids)) {
                    if ($web) {
                        $this->session->set_flashdata('message', 'Veuillez sélectionner au moins un destinataire.');
                        $_SESSION["message_prive"] = 'Veuillez sélectionner au moins un destinataire.';
                        redirect("a/amessages");
                        return;
                    }
                    $this->reponse->body = 'missing_recipients';
                    $this->reponse->code = "104";
                    $this->reponse->status = "failed";
                    $this->response($this->reponse, REST_Controller::HTTP_OK);
                    return;
                }
                $target_ids = $selected_ids;
            } else {
                $target_ids = array(NULL); // un seul message global
            }

            $created = 0;
            foreach ($target_ids as $uid) {
                $payload = $data;
                $payload['id_user'] = $uid;
                unset($payload['recipient_type'], $payload['id_user[]']);
                $normalized = $this->admin_model->normalize_message_input($payload, FALSE);

                if ($normalized['libelle'] === '') {
                    if ($web) {
                        $this->session->set_flashdata('message', t('invalid_data'));
                        $_SESSION["message_prive"] = t("invalid_data");
                        redirect("a/amessages");
                        return;
                    }
                    $this->reponse->body = t('invalid_data');
                    $this->reponse->code = "104";
                    $this->reponse->status = "failed";
                    $this->response($this->reponse, REST_Controller::HTTP_OK);
                    return;
                }

                // Ciblé : visible uniquement par le destinataire ; global : diffusion
                if ($uid === NULL) {
                    $normalized['id_user'] = NULL;
                    $normalized['show_admin'] = 1;
                } else {
                    $normalized['id_user'] = (int) $uid;
                    $normalized['show_admin'] = 1; // reste listé côté admin
                }

                if ($this->admin_model->add_message($normalized)) {
                    $created++;
                }
            }

            if($web)

            {

                $msg = ($recipient_type === 'specific')
                    ? ('Message ciblé envoyé à ' . $created . ' utilisateur' . ($created > 1 ? 's' : '') . '.')
                    : 'Message global envoyé à tous les utilisateurs.';
                $this->session->set_flashdata('message', $msg);

                $_SESSION["message_prive"] = $msg;

                redirect("a/amessages");

                return;

            }



            $this->reponse->body = array('created' => $created);

            $this->reponse->code = "100";

            $this->reponse->status = "Message crée avec Succès";

            $this->reponse->message = t("succes");

            $this->response($this->reponse, REST_Controller::HTTP_OK);

            return;

        }else

        {

            if($web)

            {

                $this->session->set_flashdata('message', t('invalid_data'));

                $_SESSION["message_prive"] = t("invalid_data");

                redirect("a/amessages");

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

    //    ajouter une nouvelle question

    public function add_question_post()

    {

        $data = $this->post();

        $web = (isset($data['web']))? $data['web']: 0;



        if (isset($data["web"]))

            unset($data["web"]);



        if(!$this->post())

        {

            if($web)

            {

                $this->session->set_flashdata('message', t('no_data'));

                $_SESSION["message_prive"] = t("no_data");

                redirect("a/aeval");

                return;

            }



            $this->reponse->body = t('no_data');

            $this->reponse->code = "104";

            $this->reponse->status = "failed";

            $this->response($this->reponse, REST_Controller::HTTP_OK);

            return;

        }



        if($data)

        {

            $retour = $this->admin_model->add_question($data);



            if($web)

            {

                $this->session->set_flashdata('message', t('succes'));

                $_SESSION["message_prive"] = t("succes");

                redirect("a/aeval");

                return;

            }



            $this->reponse->body = $data;

            $this->reponse->code = "100";

            $this->reponse->status = "Message crée avec Succès";

            $this->reponse->message = t("succes");

            $this->response($this->reponse, REST_Controller::HTTP_OK);

            return;

        }else

        {

            if($web)

            {

                $this->session->set_flashdata('message', t('invalid_data'));

                $_SESSION["message_prive"] = t("invalid_data");

                redirect("a/aeval");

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



    //    ajouter un nouveau faq

    public function add_faq_post()

    {

        $data = $this->post();

        $web = (isset($data['web']))? $data['web']: 0;



        if (isset($data["web"]))

            unset($data["web"]);



        if(!$this->post())

        {

            if($web)

            {

                $this->session->set_flashdata('message', t('no_data'));

                $_SESSION["message_prive"] = t("no_data");

                redirect("a/afaq");

                return;

            }



            $this->reponse->body = t('no_data');

            $this->reponse->code = "104";

            $this->reponse->status = "failed";

            $this->response($this->reponse, REST_Controller::HTTP_OK);

            return;

        }



        if($data)

        {

            $data["date_envoi"] = date("Y-m-d H:i:s");

            $retour = $this->admin_model->add_faq($data);



            if($web)

            {

                $this->session->set_flashdata('message', t('succes'));

                $_SESSION["message_prive"] = t("succes");

                redirect("a/afaq");

                return;

            }



            $this->reponse->body = $data;

            $this->reponse->code = "100";

            $this->reponse->status = "Message crée avec Succès";

            $this->reponse->message = t("succes");

            $this->response($this->reponse, REST_Controller::HTTP_OK);

            return;

        }else

        {

            if($web)

            {

                $this->session->set_flashdata('message', t('invalid_data'));

                $_SESSION["message_prive"] = t("invalid_data");

                redirect("a/afaq");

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





    //    mettre à jour d'une categorie

    public function update_categorie_post()

    {

        $new_data = (array)$this->post();

        $web = (isset($new_data['web']))? $new_data['web']: 0;



        if (isset($new_data["web"]))

            unset($new_data["web"]);



        if(!$this->post())

        {

            if($web)

            {

                $this->session->set_flashdata('message', t('no_data'));

                $_SESSION["message_prive"] = t("no_data");

                redirect("a/acategories");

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

            $adresse = base_url();

            $this->adresse = $adresse;



            $data = $this->admin_model->get_categorie_data_id($new_data["data_id"]);

            if (!$data) {
                if ($web) {
                    $this->session->set_flashdata('message', t('no_data'));
                    $_SESSION["message_prive"] = t("no_data");
                    redirect("a/acategories");
                    return;
                }
                $this->reponse->body = t('no_data');
                $this->reponse->code = "104";
                $this->reponse->status = "failed";
                $this->response($this->reponse, REST_Controller::HTTP_OK);
                return;
            }

//            upload de l'image de la rubrique

            if (isset($_FILES["image"]) && (int) $_FILES["image"]["size"] > 0)

            {



//                suppression de l'image précédente



                if ($data && $data->img_cat != null) {

                    $data->img_cat = str_replace($this->adresse, "", $data->img_cat);

                    if (is_file($data->img_cat))

                    {

                        unlink($data->img_cat);

//                        print_r($data);

//                        echo "supression OK";

                    }



                }

                if ($data && !empty($data->img_cat_min)) {
                    $old_min = str_replace($this->adresse, "", $data->img_cat_min);
                    if (is_file($old_min) && $old_min !== (isset($data->img_cat) ? $data->img_cat : '')) {
                        unlink($old_min);
                    }
                }



                $adresse = base_url();

                $_FILES['image']["name"] = "cat" . time() . "." . $ext = pathinfo($_FILES["image"]["name"], PATHINFO_EXTENSION);

                $chemin1 = $this->file->uploader_image($_FILES["image"], $this->repertoire_rubrique);

                $new_data["img_cat"] = $adresse . $chemin1;



                $chemin_min = $this->resizing2($chemin1, $this->repertoire_rubrique);



//                $fichier = str_replace($adresse, "", $new_data["image"]).$data->data_id;

                $fichier = str_replace($adresse, "", $new_data["img_cat"]);

                if (!is_file($fichier)) {

                    $resultat["message"] = "Problème d'upload de l'image";



                    if($web)

                    {

                        $this->session->set_flashdata('message', t('image_failed'));

                        $_SESSION["message_prive"] = t("image_failed");

                        redirect("a/acategories");

                        return;

                    }



                    $this->reponse->body = t('image_failed');

                    $this->reponse->code = "104";

                    $this->reponse->status = "failed";

                    $this->response($this->reponse, REST_Controller::HTTP_OK);

                    return;

                }



                $new_data["img_cat_min"] = $adresse.$chemin_min;



            }



//            gestion de la langue



//            ajout du data_id et du lien dynamique

//            $data["data_id"] = time();

            $id_r = $data->id_cat;



//            unset($new_data["id_r"]);

            $new_data["lien_dynamique"] = $this->reecriture_lien($new_data["libelle_cat"]).$data->data_id;

            $new_data["description_cat"] = trim($new_data["description_cat"]);

            $retour = $this->admin_model->update_categorie($id_r, $new_data);



            if($web)

            {





                $this->session->set_flashdata('message', t('succes'));

                $_SESSION["message_prive"] = t("succes");

                redirect("a/acategories");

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

                redirect("a/acategories");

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





    //    mettre à jour d'un évènement

    public function update_event_post()

    {

        $new_data = (array)$this->post();

        $web = (isset($new_data['web']))? $new_data['web']: 0;



        if (isset($new_data["web"]))

            unset($new_data["web"]);



        if(!$this->post())

        {

            if($web)

            {

                $this->session->set_flashdata('message', t('no_data'));

                $_SESSION["message_prive"] = t("no_data");

                redirect("a/aseminars");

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

            $adresse = base_url();

            $this->adresse = $adresse;



            $data = $this->admin_model->get_event_data_id($new_data["data_id"]);



//            upload de l'image de la rubrique

            if ($_FILES["image"]["size"] > 0)

            {



//                suppression de l'image précédente



                if ($data->img_cat != null) {

                    $data->img_cat = str_replace($this->adresse, "", $data->img_cat);

                    if (is_file($data->img_cat))

                    {

                        unlink($data->img_cat);

//                        print_r($data);

//                        echo "supression OK";

                    }



                }



                $adresse = base_url();

                $_FILES['image']["name"] = "cat" . time() . "." . $ext = pathinfo($_FILES["image"]["name"], PATHINFO_EXTENSION);

                $chemin1 = $this->file->uploader_image($_FILES["image"], $this->repertoire_event);

                $new_data["img_cat"] = $adresse . $chemin1;



//                $chemin_min = $this->resizing2($chemin1, $this->repertoire_event);



//                $fichier = str_replace($adresse, "", $new_data["image"]).$data->data_id;

                $fichier = str_replace($adresse, "", $new_data["img_cat"]);

                if (!is_file($fichier)) {

                    $resultat["message"] = "Problème d'upload de l'image";



                    if($web)

                    {

                        $this->session->set_flashdata('message', t('image_failed'));

                        $_SESSION["message_prive"] = t("image_failed");

                        redirect("a/aseminars");

                        return;

                    }



                    $this->reponse->body = t('image_failed');

                    $this->reponse->code = "104";

                    $this->reponse->status = "failed";

                    $this->response($this->reponse, REST_Controller::HTTP_OK);

                    return;

                }



                $new_data["img_cat_min"] = $new_data["img_cat"];



            }



//            gestion de la langue



//            ajout du data_id et du lien dynamique

//            $data["data_id"] = time();

            $id_r = $data->id_cat;



//            unset($new_data["id_r"]);

            $new_data["lien_dynamique"] = $this->reecriture_lien($new_data["libelle_cat"]).$data->data_id;

            $new_data["description_cat"] = trim($new_data["description_cat"]);

            $retour = $this->admin_model->update_event($id_r, $new_data);



            if($web)

            {





                $this->session->set_flashdata('message', t('succes'));

                $_SESSION["message_prive"] = t("succes");

                redirect("a/aseminars");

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

                redirect("a/aseminars");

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







    //    mettre à jour les paramètres

    public function update_setting_post()

    {

        $new_data = (array)$this->post();

        $web = (isset($new_data['web']))? $new_data['web']: 0;



        if (isset($new_data["web"]))

            unset($new_data["web"]);



        if(!$this->post())

        {

            if($web)

            {

                $this->session->set_flashdata('message', t('no_data'));

                $_SESSION["message_prive"] = t("no_data");

                redirect("a/asettings");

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

            $retour = $this->admin_model->update_settings($new_data);



            if($web)

            {





                $this->session->set_flashdata('message', t('succes'));

                $_SESSION["message_prive"] = t("succes");

                redirect("a/asettings");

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

                redirect("a/asettings");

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







    /**

     * @param string $chemin

     * @return string

     */

    function resizing($chemin = "")
    {
        $chemin = ltrim(str_replace('\\', '/', (string) $chemin), '/');
        if ($chemin === '' || !is_file($chemin)) {
            return $chemin;
        }

        $pathInfo = pathinfo($chemin);
        $filename = isset($pathInfo['filename']) ? $pathInfo['filename'] : 'image';
        $extension = isset($pathInfo['extension']) ? strtolower($pathInfo['extension']) : 'jpg';
        $new = 'uploads/articles/' . $filename . '_min.' . $extension;

        $this->image_lib->clear();

        $config = array(
            'image_library'  => 'gd2',
            'source_image'   => $chemin,
            'new_image'      => $new,
            'create_thumb'   => FALSE,
            'maintain_ratio' => TRUE,
            'width'          => 300,
            'height'         => 300,
            'quality'        => '90%',
        );

        $this->image_lib->initialize($config);

        if (!$this->image_lib->resize()) {
            log_message('error', 'resizing failed: ' . $this->image_lib->display_errors('', ''));
            $this->image_lib->clear();
            return $chemin;
        }

        $this->image_lib->clear();

        return is_file($new) ? $new : $chemin;
    }



    /**

     * @param string $chemin

     * @return string

     */

    function resizing2($chemin = "", $dossier = "categories")
    {
        $chemin = ltrim(str_replace('\\', '/', (string) $chemin), '/');
        if ($chemin === '' || !is_file($chemin)) {
            return $chemin;
        }

        $pathInfo = pathinfo($chemin);
        $filename = isset($pathInfo['filename']) ? $pathInfo['filename'] : 'image';
        $extension = isset($pathInfo['extension']) ? strtolower($pathInfo['extension']) : 'jpg';
        // Miniature séparée : ne plus écraser l'original en 300×300
        $new = 'uploads/' . trim($dossier, '/') . '/' . $filename . '_min.' . $extension;

        $this->image_lib->clear();

        $config = array(
            'image_library'  => 'gd2',
            'source_image'   => $chemin,
            'new_image'      => $new,
            'create_thumb'   => FALSE,
            'maintain_ratio' => TRUE,
            'width'          => 300,
            'height'         => 300,
            'quality'        => '90%',
        );

        $this->image_lib->initialize($config);

        if (!$this->image_lib->resize()) {
            log_message('error', 'resizing2 failed: ' . $this->image_lib->display_errors('', ''));
            $this->image_lib->clear();
            return $chemin;
        }

        $this->image_lib->clear();

        return is_file($new) ? $new : $chemin;
    }



    //suppression des accents dans les noms réecrits

    function stripAccents($string){

        return strtr(utf8_decode($string), utf8_decode('àáâãäçèéêëìíîïñòóôõöùúûüýÿÀÁÂÃÄÇÈÉÊËÌÍÎÏÑÒÓÔÕÖÙÚÛÜÝ'), 'aaaaaceeeeiiiinooooouuuuyyAAAAACEEEEIIIINOOOOOUUUUY');

    }



//    méthode de réecriture du lien dynamique

    public function reecriture_lien($designation)

    {



        $resultat = str_replace(' ', '-', $designation);

        $resultat2 = str_replace("'", '-', $resultat);



        $resultatFinal = $this->stripAccents($resultat2);

        return $resultatFinal."-";



    }



//    ajouter un nouveau temoignage

    public function add_testi_post()

    {

        $data = $this->post();

        $web = (isset($data['web']))? $data['web']: 0;



        if (isset($data["web"]))

            unset($data["web"]);



        if(!$this->post())

        {

            if($web)

            {

                $this->session->set_flashdata('message', t('no_data'));

                $_SESSION["message_prive"] = t("no_data");

                redirect("a/atesti");

                return;

            }



            $this->reponse->body = t('no_data');

            $this->reponse->code = "104";

            $this->reponse->status = "failed";

            $this->response($this->reponse, REST_Controller::HTTP_OK);

            return;

        }



        if($data)

        {

//            upload de l'image de l'auteur du témoignage

            if (@$_FILES["image"]["size"] > 0)

            {

                $adresse = base_url();

                $_FILES['image']["name"] = "testi" . time() . "." . $ext = pathinfo($_FILES["image"]["name"], PATHINFO_EXTENSION);

                $chemin1 = $this->file->uploader_image($_FILES["image"], $this->repertoire_testi);

                $data["img_auteur"] = $adresse . $chemin1;



                $chemin_min = $this->resizing2($chemin1, $this->repertoire_testi);



                $fichier = str_replace($adresse, "", $data["img_auteur"]);

                if (!is_file($fichier)) {

                    $resultat["message"] = "Problème d'upload de l'image";



                    if($web)

                    {

                        $this->session->set_flashdata('message', t('image_failed'));

                        $_SESSION["message_prive"] = t("image_failed");

                        redirect("a/atesti");

                        return;

                    }



                    $this->reponse->body = t('image_failed');

                    $this->reponse->code = "104";

                    $this->reponse->status = "failed";

                    $this->response($this->reponse, REST_Controller::HTTP_OK);

                    return;

                }



                $data["img_auteur"] = $adresse.$chemin_min;



            }



//            gestion de la langue



            $data["date_t"] = date("Y-m-d H:i:s");

            $retour = $this->admin_model->add_testimony($data);



            if($web)

            {

                $this->session->set_flashdata('message', t('succes'));

                $_SESSION["message_prive"] = t("succes");

                redirect("a/atesti");

                return;

            }



            $this->reponse->body = $data;

            $this->reponse->code = "100";

            $this->reponse->status = "Témoignage crée avec Succès";

            $this->reponse->message = t("succes");

            $this->response($this->reponse, REST_Controller::HTTP_OK);

            return;

        }else

        {

            if($web)

            {

                $this->session->set_flashdata('message', t('invalid_data'));

                $_SESSION["message_prive"] = t("invalid_data");

                redirect("a/atesti");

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





    //    mettre à jour d'un témoignage

    public function update_testi_post()

    {

        $new_data = (array)$this->post();

        $web = (isset($new_data['web']))? $new_data['web']: 0;



        if (isset($new_data["web"]))

            unset($new_data["web"]);



        if(!$this->post())

        {

            if($web)

            {

                $this->session->set_flashdata('message', t('no_data'));

                $_SESSION["message_prive"] = t("no_data");



                redirect("a/atesti");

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

            $adresse = base_url();

            $this->adresse = $adresse;



            $data = $this->admin_model->get_testimony($new_data["id_t"]);



//            upload de l'image de la rubrique

            if (@$_FILES["image"]["size"] > 0)

            {



//                suppression de l'image précédente



                if ($data->img_auteur != null) {

                    $data->img_auteur = str_replace($this->adresse, "", $data->img_auteur);

                    if (is_file($data->img_auteur))

                    {

                        unlink($data->img_auteur);

                    }



                }



                $adresse = base_url();

                $_FILES['image']["name"] = "testi" . time() . "." . $ext = pathinfo($_FILES["image"]["name"], PATHINFO_EXTENSION);

                $chemin1 = $this->file->uploader_image($_FILES["image"], $this->repertoire_testi);

                $new_data["img_auteur"] = $adresse . $chemin1;



                $chemin_min = $this->resizing2($chemin1, $this->repertoire_testi);



                $fichier = str_replace($adresse, "", $new_data["img_auteur"]);

                if (!is_file($fichier)) {

                    $resultat["message"] = "Problème d'upload de l'image";



                    if($web)

                    {

                        $this->session->set_flashdata('message', t('image_failed'));

                        $_SESSION["message_prive"] = t("image_failed");

                        redirect("a/atesti");

                        return;

                    }



                    $this->reponse->body = t('image_failed');

                    $this->reponse->code = "104";

                    $this->reponse->status = "failed";

                    $this->response($this->reponse, REST_Controller::HTTP_OK);

                    return;

                }



                $new_data["img_auteur"] = $adresse.$chemin_min;



            }





            $id_r = $data->id_t;

            $retour = $this->admin_model->update_testi($id_r, $new_data);



            if($web)

            {



                $this->session->set_flashdata('message', t('succes'));

                $_SESSION["message_prive"] = t("succes");

                redirect("a/atesti");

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

                $_SESSION["message_prive"] = t('invalid_data');

                redirect("a/atesti");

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



    //    mettre à jour d'un message

    public function update_message_post()

    {

        $new_data = (array)$this->post();

        $web = (isset($new_data['web']))? $new_data['web']: 0;



        if (isset($new_data["web"]))

            unset($new_data["web"]);



        if(!$this->post())

        {

            if($web)

            {

                $this->session->set_flashdata('message', t('no_data'));

                $_SESSION["message_prive"] = t("no_data");



                redirect("a/amessages");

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

            $id_r = $new_data["id_message"];

            unset($new_data["id_message"]);

            $retour = $this->admin_model->update_message($id_r, $new_data);



            if($web)

            {



                $this->session->set_flashdata('message', t('succes'));

                $_SESSION["message_prive"] = t("succes");

                redirect("a/amessages");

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

                $_SESSION["message_prive"] = t('invalid_data');

                redirect("a/amessages");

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



    //    mettre à jour une question

    public function update_question_post()

    {

        $new_data = (array)$this->post();

        $web = (isset($new_data['web']))? $new_data['web']: 0;



        if (isset($new_data["web"]))

            unset($new_data["web"]);



        if(!$this->post())

        {

            if($web)

            {

                $this->session->set_flashdata('message', t('no_data'));

                $_SESSION["message_prive"] = t("no_data");



                redirect("a/aeval");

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

            $id_r = $new_data["id_question"];

            unset($new_data["id_question"]);

            $retour = $this->admin_model->update_question($id_r, $new_data);



            if($web)

            {



                $this->session->set_flashdata('message', t('succes'));

                $_SESSION["message_prive"] = t("succes");

                redirect("a/aeval");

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

                $_SESSION["message_prive"] = t('invalid_data');

                redirect("a/aeval");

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



    //    mettre à jour d'un faq

    public function update_faq_post()

    {

        $new_data = (array)$this->post();

        $web = (isset($new_data['web']))? $new_data['web']: 0;



        if (isset($new_data["web"]))

            unset($new_data["web"]);



        if(!$this->post())

        {

            if($web)

            {

                $this->session->set_flashdata('message', t('no_data'));

                $_SESSION["message_prive"] = t("no_data");



                redirect("a/afaq");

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

            $id_r = $new_data["id_faq"];

            unset($new_data["id_faq"]);

            $retour = $this->admin_model->update_faq($id_r, $new_data);



            if($web)

            {



                $this->session->set_flashdata('message', t('succes'));

                $_SESSION["message_prive"] = t("succes");

                redirect("a/afaq");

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

                $_SESSION["message_prive"] = t('invalid_data');

                redirect("a/afaq");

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



    //    ajouter un nouveau partenaire

    public function add_partner_post()

    {

        $data = $this->post();

        $web = (isset($data['web']))? $data['web']: 0;



        if (isset($data["web"]))

            unset($data["web"]);



        if(!$this->post())

        {

            if($web)

            {

                $this->session->set_flashdata('message', t('no_data'));

                $_SESSION["message_prive"] = t("no_data");

                redirect("a/apartner");

                return;

            }



            $this->reponse->body = t('no_data');

            $this->reponse->code = "104";

            $this->reponse->status = "failed";

            $this->response($this->reponse, REST_Controller::HTTP_OK);

            return;

        }



        if($data)

        {

//            upload de l'image de l'auteur du témoignage

            if (@$_FILES["image"]["size"] > 0)

            {

                $adresse = base_url();

                $_FILES['image']["name"] = "testi" . time() . "." . $ext = pathinfo($_FILES["image"]["name"], PATHINFO_EXTENSION);

                $chemin1 = $this->file->uploader_image($_FILES["image"], $this->repertoire_partenaire);

                $data["img_p"] = $adresse . $chemin1;



                $chemin_min = $this->resizing2($chemin1, $this->repertoire_partenaire);



                $fichier = str_replace($adresse, "", $data["img_p"]);

                if (!is_file($fichier)) {

                    $resultat["message"] = "Problème d'upload de l'image";



                    if($web)

                    {

                        $this->session->set_flashdata('message', t('image_failed'));

                        $_SESSION["message_prive"] = t("image_failed");

                        redirect("a/apartner");

                        return;

                    }



                    $this->reponse->body = t('image_failed');

                    $this->reponse->code = "104";

                    $this->reponse->status = "failed";

                    $this->response($this->reponse, REST_Controller::HTTP_OK);

                    return;

                }



                $data["img_p"] = $adresse.$chemin_min;



            }



            $retour = $this->admin_model->add_partner($data);



            if($web)

            {

                $this->session->set_flashdata('message', t('succes'));

                $_SESSION["message_prive"] = t("succes");

                redirect("a/apartner");

                return;

            }



            $this->reponse->body = $data;

            $this->reponse->code = "100";

            $this->reponse->status = "Partenaire crée avec Succès";

            $this->reponse->message = t("succes");

            $this->response($this->reponse, REST_Controller::HTTP_OK);

            return;

        }else

        {

            if($web)

            {

                $this->session->set_flashdata('message', t('invalid_data'));

                $_SESSION["message_prive"] = t("invalid_data");

                redirect("a/apartner");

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



    //    ajouter une nouvelle citation

    public function add_citation_post()

    {

        $data = $this->post();

        $web = (isset($data['web']))? $data['web']: 0;



        if (isset($data["web"]))

            unset($data["web"]);



        if(!$this->post())

        {

            if($web)

            {

                $this->session->set_flashdata('message', t('no_data'));

                $_SESSION["message_prive"] = t("no_data");

                redirect("a/acitation");

                return;

            }



            $this->reponse->body = t('no_data');

            $this->reponse->code = "104";

            $this->reponse->status = "failed";

            $this->response($this->reponse, REST_Controller::HTTP_OK);

            return;

        }



        if($data)

        {

//            upload de l'image de l'auteur du témoignage

            if (@$_FILES["image"]["size"] > 0)

            {

                $adresse = base_url();

                $_FILES['image']["name"] = "citation" . time() . "." . $ext = pathinfo($_FILES["image"]["name"], PATHINFO_EXTENSION);

                $chemin1 = $this->file->uploader_image($_FILES["image"], $this->repertoire_citation);

                $data["img_c"] = $adresse . $chemin1;



                $fichier = str_replace($adresse, "", $data["img_c"]);

                if (!is_file($fichier)) {

                    $resultat["message"] = "Problème d'upload de l'image";



                    if($web)

                    {

                        $this->session->set_flashdata('message', t('image_failed'));

                        $_SESSION["message_prive"] = t("image_failed");

                        redirect("a/acitation");

                        return;

                    }



                    $this->reponse->body = t('image_failed');

                    $this->reponse->code = "104";

                    $this->reponse->status = "failed";

                    $this->response($this->reponse, REST_Controller::HTTP_OK);

                    return;

                }



            }



            $retour = $this->admin_model->add_citation($data);



            if($web)

            {

                $this->session->set_flashdata('message', t('succes'));

                $_SESSION["message_prive"] = t("succes");

                redirect("a/acitation");

                return;

            }



            $this->reponse->body = $data;

            $this->reponse->code = "100";

            $this->reponse->status = "Citation ajoutée avec Succès";

            $this->reponse->message = t("succes");

            $this->response($this->reponse, REST_Controller::HTTP_OK);

            return;

        }else

        {

            if($web)

            {

                $this->session->set_flashdata('message', t('invalid_data'));

                $_SESSION["message_prive"] = t("invalid_data");

                redirect("a/acitation");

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





    //    mettre à jour d'une citation

    public function update_citation_post()

    {

        $new_data = (array)$this->post();

        $web = (isset($new_data['web']))? $new_data['web']: 0;



        if (isset($new_data["web"]))

            unset($new_data["web"]);



        if(!$this->post())

        {

            if($web)

            {

                $this->session->set_flashdata('message', t('no_data'));

                $_SESSION["message_prive"] = t("no_data");



                redirect("a/acitation");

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

            $adresse = base_url();

            $this->adresse = $adresse;



            $data = $this->admin_model->get_citation($new_data["id_citation"]);



//            upload de l'image de la rubrique

            if (@$_FILES["image"]["size"] > 0)

            {



//                suppression de l'image précédente



                if ($data->img_c != null) {

                    $data->img_c = str_replace($this->adresse, "", $data->img_c);

                    if (is_file($data->img_c))

                    {

                        unlink($data->img_c);

                    }



                }



                $adresse = base_url();

                $_FILES['image']["name"] = "citation" . time() . "." . $ext = pathinfo($_FILES["image"]["name"], PATHINFO_EXTENSION);

                $chemin1 = $this->file->uploader_image($_FILES["image"], $this->repertoire_citation);

                $new_data["img_c"] = $adresse . $chemin1;





                $fichier = str_replace($adresse, "", $new_data["img_c"]);

                if (!is_file($fichier)) {

                    $resultat["message"] = "Problème d'upload de l'image";



                    if($web)

                    {

                        $this->session->set_flashdata('message', t('image_failed'));

                        $_SESSION["message_prive"] = t("image_failed");

                        redirect("a/acitation");

                        return;

                    }



                    $this->reponse->body = t('image_failed');

                    $this->reponse->code = "104";

                    $this->reponse->status = "failed";

                    $this->response($this->reponse, REST_Controller::HTTP_OK);

                    return;

                }



            }





            $id_r = $data->id_citation;

            $retour = $this->admin_model->update_citation($id_r, $new_data);



            if($web)

            {

                $this->session->set_flashdata('message', t('succes'));

                $_SESSION["message_prive"] = t("succes");

                redirect("a/acitation");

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

                $_SESSION["message_prive"] = t('invalid_data');

                redirect("a/acitation");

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



    //    mettre à jour d'un partenaire

    public function update_partner_post()

    {

        $new_data = (array)$this->post();

        $web = (isset($new_data['web']))? $new_data['web']: 0;



        if (isset($new_data["web"]))

            unset($new_data["web"]);



        if(!$this->post())

        {

            if($web)

            {

                $this->session->set_flashdata('message', t('no_data'));

                $_SESSION["message_prive"] = t("no_data");



                redirect("a/apartner");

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

            $adresse = base_url();

            $this->adresse = $adresse;



            $data = $this->admin_model->get_partner($new_data["id_partner"]);



//            upload de l'image de la rubrique

            if (@$_FILES["image"]["size"] > 0)

            {



//                suppression de l'image précédente



                if ($data->img_p != null) {

                    $data->img_p = str_replace($this->adresse, "", $data->img_p);

                    if (is_file($data->img_p))

                    {

                        unlink($data->img_p);

                    }



                }



                $adresse = base_url();

                $_FILES['image']["name"] = "testi" . time() . "." . $ext = pathinfo($_FILES["image"]["name"], PATHINFO_EXTENSION);

                $chemin1 = $this->file->uploader_image($_FILES["image"], $this->repertoire_partenaire);

                $new_data["img_p"] = $adresse . $chemin1;



                $chemin_min = $this->resizing2($chemin1, $this->repertoire_partenaire);



                $fichier = str_replace($adresse, "", $new_data["img_p"]);

                if (!is_file($fichier)) {

                    $resultat["message"] = "Problème d'upload de l'image";



                    if($web)

                    {

                        $this->session->set_flashdata('message', t('image_failed'));

                        $_SESSION["message_prive"] = t("image_failed");

                        redirect("a/apartner");

                        return;

                    }



                    $this->reponse->body = t('image_failed');

                    $this->reponse->code = "104";

                    $this->reponse->status = "failed";

                    $this->response($this->reponse, REST_Controller::HTTP_OK);

                    return;

                }



                $new_data["img_p"] = $adresse.$chemin_min;



            }





            $id_r = $data->id_partner;

            $retour = $this->admin_model->update_partner($id_r, $new_data);



            if($web)

            {



                $this->session->set_flashdata('message', t('succes'));

                $_SESSION["message_prive"] = t("succes");

                redirect("a/apartner");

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

                $_SESSION["message_prive"] = t('invalid_data');

                redirect("a/apartner");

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



    //    mettre à jour un produit

    public function update_product_post()

    {

        $new_data = (array)$this->post();

        $web = (isset($new_data['web']))? $new_data['web']: 0;



        if (isset($new_data["web"]))

            unset($new_data["web"]);



        if(!$this->post())

        {

            if($web)

            {

                $this->session->set_flashdata('message', t('no_data'));

                $_SESSION["message_prive"] = t("no_data");



                redirect("a/agadgets");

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

            $adresse = base_url();

            $this->adresse = $adresse;



            $data = $this->admin_model->get_gadget($new_data["id_gadget"]);



//            upload de l'image de la rubrique

            if (@$_FILES["image"]["size"] > 0)

            {



//                suppression de l'image précédente



                if ($data->img != null) {

                    $data->img = str_replace($this->adresse, "", $data->img);

                    if (is_file($data->img))

                    {

                        unlink($data->img);

                    }



                }



                $adresse = base_url();

                $_FILES['image']["name"] = "Gadget" . time() . "." . $ext = pathinfo($_FILES["image"]["name"], PATHINFO_EXTENSION);

                $chemin1 = $this->file->uploader_image($_FILES["image"], $this->repertoire_module);

                $new_data["img"] = $adresse . $chemin1;



//                $chemin_min = $this->resizing2($chemin1, $this->repertoire_partenaire);



                $fichier = str_replace($adresse, "", $new_data["img"]);

                if (!is_file($fichier)) {

                    $resultat["message"] = "Problème d'upload de l'image";



                    if($web)

                    {

                        $this->session->set_flashdata('message', t('image_failed'));

                        $_SESSION["message_prive"] = t("image_failed");

                        redirect("a/agadgets");

                        return;

                    }



                    $this->reponse->body = t('image_failed');

                    $this->reponse->code = "104";

                    $this->reponse->status = "failed";

                    $this->response($this->reponse, REST_Controller::HTTP_OK);

                    return;

                }



//                $new_data["img_p"] = $adresse.$chemin_min;



            }





            $id_r = $data->id_gadget;

            $retour = $this->admin_model->update_gadget($id_r, $new_data);



            if($web)

            {



                $this->session->set_flashdata('message', t('succes'));

                $_SESSION["message_prive"] = t("succes");

                redirect("a/agadgets");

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

                $_SESSION["message_prive"] = t('invalid_data');

                redirect("a/agadgets");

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





    //    ajouter un nouveau module

    public function add_module_post()

    {

        $data = $this->post();

        $web = (isset($data['web']))? $data['web']: 0;



        if (isset($data["web"]))

            unset($data["web"]);



        if(!$this->post())

        {

            if($web)

            {

                $this->session->set_flashdata('message', t('no_data'));

                $_SESSION["message_prive"] = t("no_data");

                redirect("a/acourses");

                return;

            }



            $this->reponse->body = t('no_data');

            $this->reponse->code = "104";

            $this->reponse->status = "failed";

            $this->response($this->reponse, REST_Controller::HTTP_OK);

            return;

        }



        if($data)

        {

//            upload de l'image de la rubrique

            if (@$_FILES["image"]["size"] > 0)

            {

                $adresse = base_url();

                $_FILES['image']["name"] = "mod" . time() . "." . $ext = pathinfo($_FILES["image"]["name"], PATHINFO_EXTENSION);

                $chemin1 = $this->file->uploader_image($_FILES["image"], $this->repertoire_module);

                $data["img_module"] = $adresse . $chemin1;



                $fichier = str_replace($adresse, "", $data["img_module"]);

                if (!is_file($fichier)) {

                    $resultat["message"] = "Problème d'upload de l'image";



                    if($web)

                    {

                        $this->session->set_flashdata('message', t('image_failed'));

                        $_SESSION["message_prive"] = t("image_failed");

                        redirect("a/acourses");

                        return;

                    }



                    $this->reponse->body = t('image_failed');

                    $this->reponse->code = "104";

                    $this->reponse->status = "failed";

                    $this->response($this->reponse, REST_Controller::HTTP_OK);

                    return;

                }



            }



//            gestion de la langue



//            ajout du data_id et du lien dynamique

            $data["data_id"] = time();

            $data["date_ajout"] = date("Y-m-d H:i:s");

            $data["lien_dynamique"] = $this->reecriture_lien($data["titre_module"]).$data["data_id"];



            $rel_cat["id_cat"] = $data["id_cat"];

            unset($data["id_cat"]);



            $retour = $this->admin_model->add_module($data);

            $rel_cat["id_module"] = $retour;

//            insertion de la relation entre catégorie et module

            $retour = $this->admin_model->add_rel_cat_module($rel_cat);



            if($web)

            {

                $this->session->set_flashdata('message', t('succes'));

                $_SESSION["message_prive"] = t("succes");

                redirect("a/acourses");

                return;

            }



            $this->reponse->body = $data;

            $this->reponse->code = "100";

            $this->reponse->status = "Module crée avec Succès";

            $this->reponse->message = t("succes");

            $this->response($this->reponse, REST_Controller::HTTP_OK);

            return;

        }else

        {

            if($web)

            {

                $this->session->set_flashdata('message', t('invalid_data'));

                $_SESSION["message_prive"] = t("invalid_data");

                redirect("a/acourse");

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





    //    ajouter une nouvelle leçon

    public function add_lesson_post()

    {

        $data = $this->post();

        $web = (isset($data['web']))? $data['web']: 0;



        if (isset($data["web"]))

            unset($data["web"]);



        if(!$this->post())

        {

            if($web)

            {

                $this->session->set_flashdata('message', t('no_data'));

                $_SESSION["message_prive"] = t("no_data");

                redirect("a/acourse");

                return;

            }



            $this->reponse->body = t('no_data');

            $this->reponse->code = "104";

            $this->reponse->status = "failed";

            $this->response($this->reponse, REST_Controller::HTTP_OK);

            return;

        }



        if($data)

        {

            $lien_retour = "a/module_update/".$data["data_id"];



            unset($data["data_id"]);

//            upload de l'image de la rubrique

            if (@$_FILES["image"]["size"] > 0)

            {

                $adresse = base_url();

                $_FILES['image']["name"] = "lesson" . time() . "." . $ext = pathinfo($_FILES["image"]["name"], PATHINFO_EXTENSION);

                $chemin1 = $this->file->uploader_fichier($_FILES["image"], $this->repertoire_article);

                $data["description"] = $adresse . $chemin1;





                $fichier = str_replace($adresse, "", $data["description"]);

                if (!is_file($fichier)) {

                    $resultat["message"] = "Problème d'upload du fichier";



                    if($web)

                    {

                        $this->session->set_flashdata('message', t('file_failed'));

                        $_SESSION["message_prive"] = t("file_failed");

                        redirect($lien_retour);

                        return;

                    }



                    $this->reponse->body = t('image_failed');

                    $this->reponse->code = "104";

                    $this->reponse->status = "failed";

                    $this->response($this->reponse, REST_Controller::HTTP_OK);

                    return;

                }



            }



//            gestion de la langue



            $retour = $this->admin_model->add_lesson($data);



            if($web)

            {

                $this->session->set_flashdata('message', t('succes'));

                $_SESSION["message_prive"] = t("succes");

                redirect($lien_retour);

                return;

            }



            $this->reponse->body = $data;

            $this->reponse->code = "100";

            $this->reponse->status = "Rubrique crée avec Succès";

            $this->reponse->message = t("succes");

            $this->response($this->reponse, REST_Controller::HTTP_OK);

            return;

        }else

        {

            if($web)

            {

                $this->session->set_flashdata('message', t('invalid_data'));

                $_SESSION["message_prive"] = t("invalid_data");

                redirect("a/acourse");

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



    //    mettre à jour d'une leçon

    public function update_lesson_post()

    {

        $new_data = (array)$this->post();

        $web = (isset($new_data['web']))? $new_data['web']: 0;



        if (isset($new_data["web"]))

            unset($new_data["web"]);



        if(!$this->post())

        {

            if($web)

            {

                $this->session->set_flashdata('message', t('no_data'));

                $_SESSION["message_prive"] = t("no_data");

                redirect("a/acourses");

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

            $adresse = base_url();

            $this->adresse = $adresse;



            $data = $this->admin_model->get_lesson($new_data["id_cours"]);



//            upload de l'image de la rubrique

            if ($_FILES["image"]["size"] > 0)

            {



//                suppression de l'image précédente

//                description == PDF du cours en réalité



                if ($data->description != null) {

                    $data->description = str_replace($this->adresse, "", $data->description);

                    if (is_file($data->description))

                    {

                        unlink($data->description);

//                        print_r($data);

//                        echo "supression OK";

                    }



                }



                $adresse = base_url();

                $_FILES['image']["name"] = "lesson" . time() . "." . $ext = pathinfo($_FILES["image"]["name"], PATHINFO_EXTENSION);

                $chemin1 = $this->file->uploader_image($_FILES["image"], $this->repertoire_article);

                $new_data["description"] = $adresse . $chemin1;



                $fichier = str_replace($adresse, "", $new_data["description"]);



                if (!is_file($fichier)) {

                    $resultat["message"] = "Problème d'upload de l'image";



                    if($web)

                    {

                        $this->session->set_flashdata('message', t('image_failed'));

                        $_SESSION["message_prive"] = t("image_failed");

                        redirect("a/acourses");

                        return;

                    }



                    $this->reponse->body = t('image_failed');

                    $this->reponse->code = "104";

                    $this->reponse->status = "failed";

                    $this->response($this->reponse, REST_Controller::HTTP_OK);

                    return;

                }



            }



//            gestion de la langue



//            ajout du data_id et du lien dynamique

//            $data["data_id"] = time();

            $id_r = $data->id_cours;



//            unset($new_data["id_r"]);

            $new_data["titre"] = trim($new_data["titre"]);

            $new_data["resume"] = trim($new_data["resume"]);

            $retour = $this->admin_model->update_lesson($id_r, $new_data);



            if($web)

            {

                $this->session->set_flashdata('message', t('succes'));

                $_SESSION["message_prive"] = t("succes");

                redirect("a/acourses");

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

                redirect("a/acourses");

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





    //    mettre à jour d'un fichier d'une leçon

    public function update_file_lesson_post()

    {

        $new_data = (array)$this->post();

        $web = (isset($new_data['web']))? $new_data['web']: 0;



        if (isset($new_data["web"]))

            unset($new_data["web"]);



        if(!$this->post())

        {

            if($web)

            {

                $this->session->set_flashdata('message', t('no_data'));

                $_SESSION["message_prive"] = t("no_data");

                redirect("a/acourses");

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

            $adresse = base_url();

            $this->adresse = $adresse;



//            id peut être id_cours ou id_module de module

            $numero = $new_data["id"];

            $data_id ="";

            unset($new_data["id"]);



            if (isset($new_data["data_id"]))

            {

                $data_id = $new_data["data_id"];

                unset($new_data["data_id"]);

            }



            $data = [];



            $extension_fichier = "";

            $repertoire_fichier = "";

            $lien_retour = "";

            $val_id = "";





            if($new_data["type_fichier"] == "PPTX")

            {

                $extension_fichier = "t_pptx";

                $repertoire_fichier = $this->repertoire_pptx;

                $lien_retour = "a/lesson_update/".$numero;

                $data = $this->admin_model->get_lesson($numero);

                $val_id = "id_cours";

            }



            if($new_data["type_fichier"] == "PDF")

            {

                $extension_fichier = "t_pdf";

                $repertoire_fichier = $this->repertoire_pdf;

                $lien_retour = "a/lesson_update/".$numero;

                $data = $this->admin_model->get_lesson($numero);

                $val_id = "id_cours";



            }



            if($new_data["type_fichier"] == "EBOOK")

            {

                $extension_fichier = "t_ebook";

                $repertoire_fichier = $this->repertoire_ebook;

                $lien_retour = "a/module_update/".$data_id;

                $data = $this->admin_model->get_module($numero);

                $val_id = "id_module";

            }



            if($new_data["type_fichier"] == "AUDIO")

            {

                $extension_fichier = "t_audio";

                $repertoire_fichier = $this->repertoire_audio;

                $lien_retour = "a/lesson_update/".$numero;

                $data = $this->admin_model->get_lesson($numero);

                $val_id = "id_cours";

            }



            if($new_data["type_fichier"] == "VIDEO")

            {

                $extension_fichier = "t_video";

                $repertoire_fichier = $this->repertoire_video;

                $lien_retour = "a/lesson_update/".$numero;

                $data = $this->admin_model->get_lesson($numero);

                $val_id = "id_cours";



            }



            unset($new_data["type_fichier"]);





//            upload de l'image de la rubrique

            if ($_FILES["image"]["size"] > 0)

            {

//                suppression de l'image précédente

//                description == PDF du cours en réalité



                if ($data->{$extension_fichier} != null) {

                    $data->{$extension_fichier} = str_replace($this->adresse, "", $data->{$extension_fichier});

                    if (is_file($data->{$extension_fichier}))

                    {

                        unlink($data->{$extension_fichier});

                    }



                }



                $adresse = base_url();

                $_FILES['image']["name"] = "lesson" . time() . "." . $ext = pathinfo($_FILES["image"]["name"], PATHINFO_EXTENSION);

                $chemin1 = $this->file->uploader_image($_FILES["image"], $repertoire_fichier);

                $new_data["{$extension_fichier}"] = $adresse . $chemin1;



                $fichier = str_replace($adresse, "", $new_data["{$extension_fichier}"]);



                if (!is_file($fichier)) {

                    $resultat["message"] = "Problème d'upload de l'image";



                    if($web)

                    {

                        $this->session->set_flashdata('message', t('image_failed'));

                        $_SESSION["message_prive"] = t("image_failed");

                        redirect($lien_retour);

                        return;

                    }



                    $this->reponse->body = t('image_failed');

                    $this->reponse->code = "104";

                    $this->reponse->status = "failed";

                    $this->response($this->reponse, REST_Controller::HTTP_OK);

                    return;

                }



            }





            $id_r = $data->{$val_id};



            if($extension_fichier == "t_ebook")

            {

                $retour = $this->admin_model->update_module($id_r, $new_data);

            }else

            {

                $retour = $this->admin_model->update_lesson($id_r, $new_data);

            }





            if($web)

            {

                $this->session->set_flashdata('message', t('succes'));

                $_SESSION["message_prive"] = t("succes");

                redirect($lien_retour);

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

                redirect("a/acourses");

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



    //    mettre à jour d'un module

    public function update_module_post()

    {

        $new_data = (array)$this->post();

        $web = (isset($new_data['web']))? $new_data['web']: 0;



        if (isset($new_data["web"]))

            unset($new_data["web"]);



        if(!$this->post())

        {

            if($web)

            {

                $this->session->set_flashdata('message', t('no_data'));

                $_SESSION["message_prive"] = t("no_data");

                redirect("a/acourses");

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

            $adresse = base_url();

            $this->adresse = $adresse;



            $data = $this->admin_model->get_module_data_id($new_data["data_id"]);



//            upload de l'image de la rubrique

            if ($_FILES["image"]["size"] > 0)

            {



//                suppression de l'image précédente

                if ($data->img_module != null) {

                    $data->img_module = str_replace($this->adresse, "", $data->img_module);

                    if (is_file($data->img_module))

                    {

                        unlink($data->description);

//                        print_r($data);

//                        echo "supression OK";

                    }



                }



                $adresse = base_url();

                $_FILES['image']["name"] = "mod" . time() . "." . $ext = pathinfo($_FILES["image"]["name"], PATHINFO_EXTENSION);

                $chemin1 = $this->file->uploader_image($_FILES["image"], $this->repertoire_module);

                $new_data["img_module"] = $adresse . $chemin1;



//                $fichier = str_replace($adresse, "", $new_data["image"]).$data->data_id;

                $fichier = str_replace($adresse, "", $new_data["img_module"]);

                if (!is_file($fichier)) {

                    $resultat["message"] = "Problème d'upload de l'image";



                    if($web)

                    {

                        $this->session->set_flashdata('message', t('image_failed'));

                        $_SESSION["message_prive"] = t("image_failed");

                        redirect("a/acourses");

                        return;

                    }



                    $this->reponse->body = t('image_failed');

                    $this->reponse->code = "104";

                    $this->reponse->status = "failed";

                    $this->response($this->reponse, REST_Controller::HTTP_OK);

                    return;

                }



            }



//            gestion de la langue



//            ajout du data_id et du lien dynamique

//            $data["data_id"] = time();



            $id_r = $data->id_module;

            $rel_cat_module["id_cat"] = (int) $new_data["id_cat"];

            unset($new_data["id_cat"]);



/*            var_dump($rel_cat_module);

            var_dump($new_data);

            die();*/



//            unset($new_data["id_r"]);

            $new_data["lien_dynamique"] = $this->reecriture_lien($new_data["titre_module"]).$data->data_id;

            $new_data["description_module"] = trim($new_data["description_module"]);

            $retour = $this->admin_model->update_module($id_r, $new_data);

            $retour = $this->admin_model->update_rel_module($id_r, $rel_cat_module);



            if($web)

            {

                $this->session->set_flashdata('message', t('succes'));

                $_SESSION["message_prive"] = t("succes");

                redirect("a/acourses");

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

                redirect("a/acourses");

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



//    Sélectionner un abonnement











    //    acheter un module

    public function follow_module_post()

    {

        $data = $this->post();

        $web = (isset($data['web']))? $data['web']: 0;



        if (isset($data["web"]))

            unset($data["web"]);



        if(!$this->post())

        {

            if($web)

            {

                $this->session->set_flashdata('message', t('no_data'));

                $_SESSION["message_prive"] = t("no_data");

                redirect("shop");

                return;

            }



            $this->reponse->body = t('no_data');

            $this->reponse->code = "104";

            $this->reponse->status = "failed";

            $this->response($this->reponse, REST_Controller::HTTP_OK);

            return;

        }



        if($data)

        {

            $lien_retour = "a/module_update/".$data["data_id"];



            unset($data["data_id"]);

//            upload de l'image de la rubrique

            if (@$_FILES["image"]["size"] > 0)

            {

                $adresse = base_url();

                $_FILES['image']["name"] = "lesson" . time() . "." . $ext = pathinfo($_FILES["image"]["name"], PATHINFO_EXTENSION);

                $chemin1 = $this->file->uploader_fichier($_FILES["image"], $this->repertoire_article);

                $data["description"] = $adresse . $chemin1;





                $fichier = str_replace($adresse, "", $data["description"]);

                if (!is_file($fichier)) {

                    $resultat["message"] = "Problème d'upload du fichier";



                    if($web)

                    {

                        $this->session->set_flashdata('message', t('file_failed'));

                        $_SESSION["message_prive"] = t("file_failed");

                        redirect($lien_retour);

                        return;

                    }



                    $this->reponse->body = t('image_failed');

                    $this->reponse->code = "104";

                    $this->reponse->status = "failed";

                    $this->response($this->reponse, REST_Controller::HTTP_OK);

                    return;

                }



            }



//            gestion de la langue



            $retour = $this->admin_model->add_lesson($data);



            if($web)

            {

                $this->session->set_flashdata('message', t('succes'));

                $_SESSION["message_prive"] = t("succes");

                redirect($lien_retour);

                return;

            }



            $this->reponse->body = $data;

            $this->reponse->code = "100";

            $this->reponse->status = "Rubrique crée avec Succès";

            $this->reponse->message = t("succes");

            $this->response($this->reponse, REST_Controller::HTTP_OK);

            return;

        }else

        {

            if($web)

            {

                $this->session->set_flashdata('message', t('invalid_data'));

                $_SESSION["message_prive"] = t("invalid_data");

                redirect("a/acourse");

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
 

    //    recherche d'utilisateurs (AJAX) pour le sélecteur de destinataire admin
    public function search_users_get()
    {
        header('Content-Type: application/json; charset=utf-8');
        $query = $this->input->get('q');
        if (!$query || strlen(trim($query)) < 2) {
            echo json_encode([]);
            return;
        }
        $users = $this->admin_model->search_users($query);
        $result = array();
        foreach ($users as $u) {
            $full_name = trim(($u->prenom ?? '') . ' ' . ($u->nom ?? ''));
            if ($full_name === '') {
                $full_name = 'Utilisateur #' . $u->id_user;
            }
            $result[] = array(
                'id_user' => (int) $u->id_user,
                'nom'     => (string) ($u->nom ?? ''),
                'prenom'  => (string) ($u->prenom ?? ''),
                'email'   => (string) ($u->email ?? ''),
                'label'   => $full_name . ' (' . ($u->email ?? '') . ')',
            );
        }
        echo json_encode($result);
    }
    
    //    marquer un message comme lu (appelé en AJAX depuis messages.php)
    public function mark_message_read_post($id_message = 0)
    {
        if (!isset($_SESSION["id_user"])) {
            echo json_encode(['success' => false, 'error' => 'not_logged_in']);
            return;
        }
        $ok = $this->admin_model->mark_message_read($id_message, $_SESSION["id_user"]);
        echo json_encode(['success' => (bool)$ok]);
    }
    
    //    archiver / désarchiver un message (appelé en AJAX depuis messages.php)
    public function toggle_archive_post($id_message = 0)
    {
        if (!isset($_SESSION["id_user"])) {
            echo json_encode(['success' => false, 'error' => 'not_logged_in']);
            return;
        }
        $archived = $this->admin_model->toggle_message_archive($id_message, $_SESSION["id_user"]);
        echo json_encode(['success' => true, 'archived' => $archived]);
    }
    
    //    supprimer un message côté utilisateur uniquement (soft delete)
    public function delete_user_message_post($id_message = 0)
    {
        if (!isset($_SESSION["id_user"])) {
            echo json_encode(['success' => false, 'error' => 'not_logged_in']);
            return;
        }
        $ok = $this->admin_model->delete_user_message($id_message, $_SESSION["id_user"]);
        echo json_encode(['success' => (bool)$ok]);
    }
    








}
