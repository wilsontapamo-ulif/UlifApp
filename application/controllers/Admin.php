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

class Admin extends REST_Controller

{



//    les propriétés de la classe admin

    public $adresse ="";

    public $response = "";

    protected $token_border = "ULIF2023";

    public $repertoire_user = "users";

    private $captcha_secret = "6LdgcEMlAAAAAEGZVy21kT9lQaZM_z8C8HZJQBbS";

    // La session sauvegardée expire 90 jours après la connexion volontaire.
    // La déconnexion manuelle la supprime immédiatement.
    private $exp_time = 7776000; // 90 jours
    private $manual_logout_cookie = "ulif_manual_logout";



    public function __construct()

    {

        // Construct the parent class

        parent::__construct();

        $this->reponse = new stdClass();

        $this->reponse->body = "";

        $this->reponse->code = "100";

        $this->reponse->status = "success";

        $this->reponse->message = "Identifiants invalides";

        $this->adresse = base_url();

        $this->lang->load('vc', $this->config->item('language'));

        $this->load->library("session");
        $aff_code = $this->input->get('affiliation_code') ?: $this->input->get('codeAffiliation');
        if ($aff_code) {
            $_SESSION['affiliation_code'] = $aff_code;
        }

    }

    

 //ULPHAZ 2-65 Wilson TAPAMO 24/10/2024

//    fonction de paiement d'affiliation

    public function update_affiliation_post()

    {

        $data = $this->post();

        $web = (isset($data['web']))? $data['web']: 0;



        if (isset($data["web"]))

            unset($data["web"]);



        if(!$this->post())

        {

            if($web)

            {

                $this->session->set_flashdata('message',t('no_data'));

                redirect("connexion");

                return;

            }



            $this->reponse->body = t('no_data');

            $this->reponse->code = "104";

            $this->reponse->status = "failed";

            $this->response($this->reponse, REST_Controller::HTTP_OK);

            return;

        }

        $new_data['is_regularized'] = 1;

        $new_data['paid_out_date'] = $data['paid_out_date'];



        $aff = $this->admin_model->update_affiliation($new_data, $data['affiliated_code']);



        $this->session->set_flashdata('message',t('succes'));

        redirect("u/comptable");

        return;

    }

//    fonction de création de compte



    public function sign_in_post()

    {

        $data = $this->post();

        $web = (isset($data['web']))? $data['web']: 0;



        if (isset($data["web"]))

            unset($data["web"]);



        if(!$this->post())

        {

            if($web)

            {

                $this->session->set_flashdata('message',t('no_data'));

                redirect("connexion");

                return;

            }



            $this->reponse->body = t('no_data');

            $this->reponse->code = "104";

            $this->reponse->status = "failed";

            $this->response($this->reponse, REST_Controller::HTTP_OK);

            return;

        }



        $user = $this->admin_model->existing_account($data["email"]);



        if(!$user)

        {



            if($web)

            {

                $this->session->set_flashdata('message',t('account_not_found'));

                redirect("connexion");

                return;

            }



            $this->reponse->body = t("account_not_found");

            $this->reponse->message = t("account_not_found");

            $this->reponse->code = "104";

            $this->reponse->status = "failed";

            $this->response($this->reponse, REST_Controller::HTTP_OK);

            return;

        }



        if ($user->etat == 0)

        {

            $data = (array) $user;

            //        envoi du mail

            $data["lien"] = $this->adresse."fr/activation/".$user->token;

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

                $this->session->set_flashdata('message',t('not_activated'));

                redirect("connexion");

                return;

            }



            $this->reponse->body = t("not_activated");

            $this->reponse->message = t("not_activated");

            $this->reponse->code = "104";

            $this->reponse->status = "failed";

            $this->response($this->reponse, REST_Controller::HTTP_OK);

            return;

        }



        $data["mdp"] = md5($this->token_border.$data["mdp"]);



        if(($user->mdp == $data['mdp']) || ($user->pass_tmp == $data['mdp']))

        {

            $data["date_derniere_connexion"] = date("Y-m-d H:i:s");

            $remember = false;
            $remember_until = 0;

            if(isset($data["remember"]))

            {

                $remember = ($data["remember"] == 'on')? true:false;

                unset($data["remember"]);

            }



            unset($data["pass"]);

            unset($data["mdp"]);

            $this->admin_model->connect_user($user->id_user, $data);

            // Une connexion volontaire réactive la reconnexion sauvegardée.
            delete_cookie($this->manual_logout_cookie);



            // création des cookies si remember activé

            if($remember) {
                $remember_until = time() + $this->exp_time;

                set_cookie("email", $user->email, $this->exp_time);

                set_cookie("password", $user->mdp, $this->exp_time);

                set_cookie("remember", 1, $this->exp_time);
                set_cookie("remember_until", $remember_until, $this->exp_time);

            } else {

                delete_cookie("email");

                delete_cookie("password");

                delete_cookie("remember");
                delete_cookie("remember_until");

            }



            $user = (array) $user;

            $user["logged"] = 1;
            if ($remember) {
                $user["auth_expires_at"] = $remember_until;
            }

//            $user['rs'] = "no";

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

                $this->session->set_flashdata('message', t("account_not_found"));

                if(isset($_SESSION["user_tmp"]))

                {

                    unset($_SESSION["user_tmp"]);

                }

                redirect("connexion");

                return;

            }



            $this->reponse->body = t("account_not_found");

            $this->reponse->message = t("invalid_data");

            $this->reponse->code = "104";

            $this->reponse->status = "failed";

            $this->response($this->reponse, REST_Controller::HTTP_OK);

            return;

        }



    }



//    fonction de creation de compte



    public function sign_up_post()

    {

        $data = $this->post();

        $this->adresse = base_url();

        $web = (isset($data['web']))? $data['web']: 0;

        $affiliate_code = trim((string) ($data['affiliation_code'] ?? ($_SESSION['affiliation_code'] ?? '')));
        unset($data['affiliation_code']);
        if ($affiliate_code !== ''
            && preg_match('/^[A-Za-z0-9_-]{3,100}$/', $affiliate_code)
            && $this->admin_model->get_affiliate_user($affiliate_code)) {
            $_SESSION['affiliation_code'] = $affiliate_code;
        }





        if (isset($data["web"]))

            unset($data["web"]);



        if ($data["mdp"]!= $data["passcf"])

        {

            if($web)

            {

                $this->session->set_flashdata('message', t('different_pass'));

                redirect("inscription");

                return;

            }



            $this->reponse->body = t('different_pass');

            $this->reponse->code = "104";

            $this->reponse->status = "failed";

            $this->response($this->reponse, REST_Controller::HTTP_OK);

            return;

        }



        unset($data["passcf"]);



        if(!$this->post())

        {

            if($web)

            {

                $this->session->set_flashdata('message', t('no_data'));

                redirect("inscription");

                return;

            }



            $this->reponse->body = t('no_data');

            $this->reponse->code = "104";

            $this->reponse->status = "failed";

            $this->response($this->reponse, REST_Controller::HTTP_OK);

            return;

        }





        if($web)
        {
            // Honeypot check: Si le champ caché est rempli, c'est un robot !
            if(isset($data["honeypot_email"]) && !empty($data["honeypot_email"]))
            {
                $this->session->set_flashdata('message', 'Inscription refusée (Activité suspecte détectée).');
                redirect("inscription");
                return;
            }
            if(isset($data["honeypot_email"])) {
                unset($data["honeypot_email"]);
            }

            // Math Captcha check
            if(!isset($data["captcha_answer"]) || !isset($_SESSION["captcha_result"]) || $data["captcha_answer"] != $_SESSION["captcha_result"])
            {
                $this->session->set_flashdata('message', 'Captcha invalide. Veuillez résoudre correctement le calcul.');
                redirect("inscription");
                return;
            }
            unset($data["captcha_answer"]);
            unset($_SESSION["captcha_result"]);
        }







        $user = $this->admin_model->existing_account($data["email"]);



        if($user)

        {

            if($web)

            {

                $this->session->set_flashdata('message', t('existing_account'));

                redirect("inscription");

                return;

            }



            $this->reponse->body = t("existing_account");

            $this->reponse->message = t("existing_account");

            $this->reponse->code = "104";

            $this->reponse->status = "failed";

            $this->response($this->reponse, REST_Controller::HTTP_OK);

            return;

        }





        $data["mdp"] = md5($this->token_border.$data["mdp"]);

        $data["date_creation"] = date("Y-m-d H:i:s");

        $data["token"] = md5($this->token_border.$data["mdp"].time());



        //Niveau 1 = Compte simple Niveau 2 = Abonnement Mensuel Niveau 3 = Abonnement annuel



        $data["niveau_adhesion"] = 1;



        $etat = isset($data["etat"])? $data["etat"]: 0;

        $data["etat"] = 0;

        $data["type_compte"] = "user";

        if (isset($data["year"], $data["month"], $data["day"]) && $data["year"] !== "" && $data["month"] !== "" && $data["day"] !== "") {
            $data["date_naissance"] = $data["year"].'-'.$data["month"].'-'.$data["day"];
        } else {
            $data["date_naissance"] = null;
        }

        unset($data["year"]);

        unset($data["month"]);

        unset($data["day"]);

        $data["pays"] = isset($data["pays"]) && $data["pays"] !== "" ? $data["pays"] : null;

        $data["sexe"] = isset($data["sexe"]) && $data["sexe"] !== "" ? $data["sexe"] : null;

        $data["profession"] = isset($data["profession"]) && $data["profession"] !== "" ? $data["profession"] : null;



        $data = $this->admin_model->create_account($data);

        // Track user registration in Facebook CAPI
        try {
            $this->load->library('facebookcapi');
            $capi_user_data = [
                'email' => $data['email'] ?? '',
                'phone' => $data['telephone'] ?? '',
                'first_name' => $data['prenom'] ?? '',
                'last_name' => $data['nom'] ?? ''
            ];
            $this->facebookcapi->send_event('CompleteRegistration', $capi_user_data);
        } catch (Exception $e) {
            log_message('error', 'FB CAPI CompleteRegistration error: ' . $e->getMessage());
        }

//        envoi du mail

        $data["lien"] = $this->adresse."fr/activation/".$data["token"];
        if ($affiliate_code !== '' && isset($_SESSION['affiliation_code'])) {
            $data["lien"] .= '?affiliation_code=' . rawurlencode($affiliate_code);
        }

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



        if($mail)

        {

            $user = $this->admin_model->existing_account($data["email"]);

            $_SESSION["user_tmp"] = $user;



            if($user->type_compte != "admin")

            {

                if($web)

                {

                    $this->session->set_flashdata('message', t("contact_admin_activation"));

                    redirect("connexion");

                    return;

                }



                $this->reponse->body = t("contact_admin_activation");

                $this->reponse->code = "100";

                $this->reponse->status = "succes";

                $this->reponse->message = t("check_mail");

                $this->response($this->reponse, REST_Controller::HTTP_OK);

            }else

            {

                $this->session->set_flashdata('message', t('created_account'));





                if($web)

                {

                    $this->session->set_flashdata('message', t('created_account'));

                    redirect("inscription");

                    return;

                }



                $this->reponse->body = t("created_account");

                $this->reponse->code = "100";

                $this->reponse->status = "succes";

                $this->reponse->message = t("created_account");

                $this->response($this->reponse, REST_Controller::HTTP_OK);

            }



            return;

        }else

        {

            if($web)

            {

                $this->session->set_flashdata('message', t('sending_mail_failed'));

                redirect("inscription");

                return;

            }



            $this->reponse->body = t("sending_mail_failed");

            $this->reponse->message = t("sending_mail_failed");

            $this->reponse->code = "104";

            $this->reponse->status = "failed";

            $this->response($this->reponse, REST_Controller::HTTP_OK);

            return;

        }

    }



    public function update_user_post()

    {

        $new_data = $this->post();

        $web = (isset($new_data['web']))? $new_data['web']: 0;



        if (isset($new_data["web"]))

            unset($new_data["web"]);



        if(!$this->post())

        {

            if($web)

            {

                $this->session->set_flashdata('message',t('no_data'));

                if($_SESSION["type_compte"] == "admin")

                {

                    redirect("a/admin");

                }else

                {

                    redirect("u/settings");



                }

                return;

            }



            $this->reponse->body = t('no_data');

            $this->reponse->code = "104";

            $this->reponse->status = "failed";

            $this->response($this->reponse, REST_Controller::HTTP_OK);

            return;

        }





        $id_user = $new_data["id_user"];

        unset($new_data["id_user"]);

        /**

         * ------------------------------------------------------------------------------------------------------------------------------

         * ULPHAZ2-61 Generate Affiliation code - As a subscribed user - I want to generate an affiliation code from my profile page 

         * Wilson Tapamo 

         * 17/10/2024

         * */

       

                $send_generation_email = false;
        if(isset($new_data['affiliated_code'])){
            if($new_data['affiliated_code'] == ""){
                $now = date_create('now');
                $now = date_format($now, 'mY');
                $new_data['affiliated_code'] = substr($new_data['af_name'],0 ,3).substr($new_data['af_surname'],0 ,3).$now."-".rand(0, 99);
                $send_generation_email = true;
            }
        }

        /**----------------------------------------------------------------------------------------------------------------- */

        if($new_data["mdp"] !="")

        {

            if (@$new_data["mdp"]!= @$new_data["passcf"])

            {

                if($web)

                {

                    $this->session->set_flashdata('message', t("different_pass"));

                    if($_SESSION["type_compte"] == "admin")

                    {

                        redirect("a/admin");

                    }else

                    {

                        redirect("u/settings");



                    }

                    return;

                }



                $this->reponse->body = t("different_pass");

                $this->reponse->message = t("different_pass");

                $this->reponse->code = "104";

                $this->reponse->status = "failed";

                $this->response($this->reponse, REST_Controller::HTTP_OK);

                return;



            }else

            {

                $new_data["mdp"] = md5($this->token_border.$new_data["mdp"]);

                $new_data["pass_tmp"] = "";



            }

        }else

        {

            unset($new_data["mdp"]);

        }



        unset($new_data["passcf"]);



        $new_data["date_naissance"] = $new_data["year"].'-'.$new_data["month"].'-'.$new_data["day"];

        unset($new_data["year"]);

        unset($new_data["month"]);

        unset($new_data["day"]);

        unset($new_data["af_name"]);

        unset($new_data["af_surname"]);

		



        $retour = $this->admin_model->update_user($new_data,$id_user);

        if($retour)
        {
            if ($send_generation_email) {
                $generated_user = $this->admin_model->get_user($id_user);
                if ($generated_user) {
                    $this->load->library("Mailer");
                    $mail_data = array(
                        "username" => $generated_user->prenom . " " . $generated_user->nom,
                        "code" => $new_data['affiliated_code'],
                        "aff_url" => base_url() . "fr/inscription?affiliation_code=" . rawurlencode($new_data['affiliated_code']),
                        "profile_url" => base_url() . "fr/u/settings"
                    );
                    @$this->mailer->sendMailMessage($generated_user->email, "Votre Code d'Affiliation Personnel ulif.app", $mail_data, "affiliation_generated");
                }
            }
            if($web)

            {

                $this->session->set_flashdata('message',t('updated_account'));

                /*                print_r($_SESSION["type"] == "admin");

                                return;*/

                if($_SESSION["type_compte"] == "admin")

                {

                    redirect("a/admin");

                }else

                {

                    //redirect("u/dashboard"); changed to setting as part of sprint3. not clear why. 06.11.2024

                    redirect("u/settings");



                }

                return;

            }



            $this->reponse->body = $retour;

            $this->reponse->code = "100";

            $this->reponse->status = "succes";

            $this->reponse->message = t("succes");

            $this->response($this->reponse, REST_Controller::HTTP_OK);

            return;

        }else

        {

            if($web)

            {

                $this->session->set_flashdata('message',t('updated_account_failed'));

                if($_SESSION["type_compte"] == "admin")

                {

                    redirect("a/admin");

                }else

                {

                    redirect("u/settings");



                }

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



    public function update_user2_post()

    {

        $new_data = $this->post();

        $web = (isset($new_data['web']))? $new_data['web']: 0;



        if (isset($new_data["web"]))

            unset($new_data["web"]);



        if(!$this->post())

        {

            if($web)

            {

                $this->session->set_flashdata('message',t('no_data'));

                if($_SESSION["type_compte"] == "admin")

                {

                    redirect("a/alist");

                }else

                {

                    redirect("u/settings");



                }

                return;

            }



            $this->reponse->body = t('no_data');

            $this->reponse->code = "104";

            $this->reponse->status = "failed";

            $this->response($this->reponse, REST_Controller::HTTP_OK);

            return;

        }





        $id_user = $new_data["id_user"];

        unset($new_data["id_user"]);



        if($new_data["mdp"] !="")

        {

            if (@$new_data["mdp"]!= @$new_data["passcf"])

            {

                if($web)

                {

                    $this->session->set_flashdata('message', t("different_pass"));

                    if($_SESSION["type_compte"] == "admin")

                    {

                        redirect("a/list_update/".$id_user);

                    }else

                    {

                        redirect("u/settings");



                    }

                    return;

                }



                $this->reponse->body = t("different_pass");

                $this->reponse->message = t("different_pass");

                $this->reponse->code = "104";

                $this->reponse->status = "failed";

                $this->response($this->reponse, REST_Controller::HTTP_OK);

                return;



            }else

            {

                $new_data["mdp"] = md5($this->token_border.$new_data["mdp"]);

                $new_data["pass_tmp"] = "";



            }

        }else

        {

            unset($new_data["mdp"]);

        }



        unset($new_data["passcf"]);





        $retour = $this->admin_model->update_user($new_data,$id_user);

        if($retour)
        {
            if ($send_generation_email) {
                $generated_user = $this->admin_model->get_user($id_user);
                if ($generated_user) {
                    $this->load->library("Mailer");
                    $mail_data = array(
                        "username" => $generated_user->prenom . " " . $generated_user->nom,
                        "code" => $new_data['affiliated_code'],
                        "aff_url" => base_url() . "fr/inscription?affiliation_code=" . rawurlencode($new_data['affiliated_code']),
                        "profile_url" => base_url() . "fr/u/settings"
                    );
                    @$this->mailer->sendMailMessage($generated_user->email, "Votre Code d'Affiliation Personnel ulif.app", $mail_data, "affiliation_generated");
                }
            }
            if($web)

            {

                $this->session->set_flashdata('message',t("updated_account"));

                /*                print_r($_SESSION["type"] == "admin");

                                return;*/

                if($_SESSION["type_compte"] == "admin")

                {

                    redirect("a/list_update/".$id_user);

                }else

                {

                    redirect("u/dashboard");



                }

                return;

            }



            $this->reponse->body = $retour;

            $this->reponse->code = "100";

            $this->reponse->status = "succes";

            $this->reponse->message = t("succes");

            $this->response($this->reponse, REST_Controller::HTTP_OK);

            return;

        }else

        {

            if($web)

            {

                $this->session->set_flashdata('message',t("updated_account_failed"));

                if($_SESSION["type_compte"] == "admin")

                {

                    redirect("a/list_update/".$id_user);

                }else

                {

                    redirect("u/settings");



                }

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



}

