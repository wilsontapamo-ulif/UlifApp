<?php defined('BASEPATH') OR exit('No direct script access allowed');

/**

 * This class deals with all response messages interactions with the application

 *

 * @package         GLobal Packages

 * @category        Model

 * @author          @steveDeSeed

 * @link            https://gitlab.com/steveDeSeed

 */



class Mailer {



    /**

     * @var $tabelName String The database name

     */

    public $tableName = "";



    /**

     * @var $email String receiver email

     */

    public $mail = null;



    /**

     * @var $language String mail language

     */

    public $language;



    /**

     * @var $datas String The binding datas

     */

    public $datas = [];



    /**

     * @var $email Email instance of CI email class

     */

    private $email;



    /**

     * @var $from String sender Email

     */

    public $from = "no-reply@ulif.app";



    /**

     * @var $senderName String

     */

    public $senderName = 'ulif.app';



    /**

     * @var $config Array

     */





/*Serveur pop/pop3/Imap: mail44.lwspanel.com

Nom d'utilisateur: no-reply@ulif.app

Adresses email: no-reply@ulif.app

Mot de passe: Votre mot de passe email

Serveur smtp: mail44.lwspanel.com

Quota de la boite: 5000 Mo

*/



//    Port sécurisé == 26

//port non sécurisé == 465



/*    public $config = array(

        'protocol' => 'smtp',

        'smtp_host' => 'mail.ulif.app',

        'smtp_port' => 465,

        'smtp_user' => 'training@ulif.app',

        'smtp_pass' => 'cXX{t&L%Wc~M',

        'mailtype' => 'html',

        'charset' => 'utf-8',

    );*/



    public $config = Array(

        'protocol' => 'smtp',

        'smtp_host' => 'mail.ulif.app',

        'smtp_port' => 465,

        'smtp_user' => 'no-reply@ulif.app',

        'smtp_pass' => "]^mePa,yOc^",

        'smtp_crypto' => 'ssl',

        'mailtype'  => 'html',

        'charset'   => 'utf-8',

        'newline'   => "\r\n",

        'crlf'      => "\r\n"

    );



    /**

     * @var $ci CI instance

     */

    protected $CI;



    /**

     * Have to think about how to translate those messages

     * @param $langage String The mail language

     */



    public function __construct($config = array())

    {



        $this->CI =& get_instance();



    }





    public function sendMail($to, $subject, $datas, $templateName)

    {



        $this->CI->load->library("email", $this->config);

        $this->CI->email->set_mailtype("html");

        $this->CI->email->set_newline("\r\n");

        $this->CI->email->set_crlf("\r\n");

//        $this->CI->email->set_header('Content-Type', 'text/html');



        $this->CI->email->from($this->from, $this->senderName);

        $this->CI->email->to($to);

        $this->CI->email->subject($subject);

        $templateName = "account";

        $sendingContent = $this->normalize($templateName, (array)$datas);

        $this->CI->email->message($sendingContent);

//        echo $this->CI->email->print_debugger();



        $mail =  $this->CI->email->send();

        return $mail;

    }



    public function sendMailMessage($to, $subject, $datas, $templateName)

    {



        $this->CI->load->library("email");

        $this->CI->email->initialize($this->config);

        $this->CI->email->set_mailtype("html");

        $this->CI->email->set_newline("\r\n");

        $this->CI->email->set_crlf("\r\n");



        $this->CI->email->from($this->from, $this->senderName);

        $this->CI->email->to($to);

        // Reply-To vers l'expéditeur du formulaire contact si disponible
        if (!empty($datas['email'])) {
            $reply_name = trim((isset($datas['nom']) ? $datas['nom'] : '') . ' ' . (isset($datas['prenom']) ? $datas['prenom'] : ''));
            $this->CI->email->reply_to($datas['email'], $reply_name !== '' ? $reply_name : $datas['email']);
        }

        $this->CI->email->subject($subject);

        $sendingContent = $this->normalize($templateName, (array)$datas);



/*        $sendingContent = str_replace("nom_user", $datas["nom"], $sendingContent);

        $sendingContent = str_replace("email_user", $datas["email"], $sendingContent);

        $sendingContent = str_replace("telephone_user", $datas["telephone"], $sendingContent);

        $sendingContent = str_replace("message_user", $datas["message"], $sendingContent);*/



        $this->CI->email->message($sendingContent);



        $mail =  $this->CI->email->send();



//        echo "Rien ne s'affiche Port 26";

//        echo $this->CI->email->print_debugger();

//        die();

        return $mail;

    }





    public function sendMail_paiement($to="nouyepsteve@gmail.com", $subject="Votre paiement", $datas=[], $templateName="paiement", $file="0")

    {

        $this->CI->load->library("email", $this->config);

        $this->CI->email->set_mailtype("html");

        $this->CI->email->set_newline("\r\n");

        $this->CI->email->set_crlf("\r\n");



        $this->CI->email->from($this->from, $this->senderName);

        $this->CI->email->to($to);

        $this->CI->email->subject($subject);

        $sendingContent = $this->normalize($templateName, (array)$datas);





        $this->CI->email->message($sendingContent);



        if($file != "0")

        {

            $this->CI->email->attach($file);

        }

        /*        echo $this->CI->email->print_debugger();

                die();*/

        return $this->CI->email->send();

    }



    /**

     * @param $templateName String

     * @param $datas Array

     * @return String sendable content

     */



    public function normalize($templateName, $datas)

    {



        $htmlTemplate = $this->get_include(__DIR__ . "./../templates/" . $templateName . ".html");



        foreach ($datas as $key => $value) {

            $regex = '#{{' . $key . '}}#';

            $htmlTemplate = preg_replace($regex, $value, $htmlTemplate);

        }

        return $htmlTemplate;

    }



    public function get_include($file)

    {

        ob_start();

        include($file);

        return ob_get_clean();

    }



    public function send_mail_to_admin($to = "devteam@ulif.app", $subject="", $datas=[], $templateName="")

    {



        $this->CI->load->library("email", $this->config);

        $this->CI->email->set_mailtype("html");

        $this->CI->email->set_newline("\r\n");

        $this->CI->email->set_crlf("\r\n");



        $this->CI->email->from($this->from, $this->senderName);

        $this->CI->email->to($to);

        $this->CI->email->subject($subject);

        $sendingContent = $this->normalize($templateName, (array)$datas);

        $this->CI->email->message(utf8_decode($sendingContent));





        /*        echo $this->CI->email->print_debugger();

                die();*/

        return $this->CI->email->send();

    }



//    envoi de mail à une plage de personnes à partir de leurs @

/**

 * $datas = [lien de l'event, message à envoyer à l'user]

 * message = "Bonjour, une formation a été crée ou a été mise à jour sur Ufunde."

 * lien = "https://www.ufunde.cm/formation/id_formation"

 * */

    public function send_mail_update($to = [], $subject="Nouvelle Bien sur Ufunde", $datas=[], $templateName="update")

    {

        if(empty($to))

        {

            return true;

        }



        $abonnesT = ["nouyepsteve@gmail.com", "nouyepsteve@gmail.com", "nouyepsteve@gmail.com"];

        $this->CI->load->library("email", $this->config);

        $this->CI->email->set_mailtype("html");

        $this->CI->email->set_newline("\r\n");

        $this->CI->email->set_crlf("\r\n");



        $this->CI->email->from($this->from, $this->senderName);

        $this->CI->email->bcc($to);

        $this->CI->email->subject($subject);

        $sendingContent = $this->normalize($templateName, (array)$datas);

        $this->CI->email->message(utf8_decode($sendingContent));





        /*        echo $this->CI->email->print_debugger();

                die();*/

        return $this->CI->email->send();

    }



    public function send_mail_news($to = [], $subject="Message spécifique", $datas=[], $templateName="newsletter_publication")

    {

        if(empty($to))

        {

            return true;

        }



        $abonnesT = ["nouyepsteve@gmail.com", "nouyepsteve@gmail.com", "nouyepsteve@gmail.com"];

        $this->CI->load->library("email", $this->config);

        $this->CI->email->set_mailtype("html");

        $this->CI->email->set_newline("\r\n");

        $this->CI->email->set_crlf("\r\n");



        $this->CI->email->from($this->from, $this->senderName);

        $this->CI->email->bcc($to);

        $this->CI->email->subject($subject);

        $sendingContent = $this->normalize($templateName, (array)$datas);

        $this->CI->email->message(utf8_decode($sendingContent));





        /*        echo $this->CI->email->print_debugger();

                die();*/

        return $this->CI->email->send();

    }





}