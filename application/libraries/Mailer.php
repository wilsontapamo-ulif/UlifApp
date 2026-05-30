<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Mailer {

    public $tableName = "";
    public $mail = null;
    public $language;
    public $datas = [];
    private $email;
    public $from = "info@ulif.app";
    public $senderName = 'ULiF App';

    // AJOUT DE 'smtp_crypto' => 'ssl' POUR LE PORT 465
    public $config = Array(
        'protocol'  => 'smtp',
        'smtp_host' => 'mail.ulif.app',
        'smtp_port' => 465,
        'smtp_crypto'=> 'ssl', 
        'smtp_user' => 'no-reply@ulif.app',
        'smtp_pass' => "]^mePa,yOc^",
        'mailtype'  => 'html',
        'charset'   => 'utf-8',
        'crlf'      => "\r\n",
        'newline'   => "\r\n"
    );

    protected $CI;

    public function __construct($config = array())
    {
        $this->CI =& get_instance();
    }

    public function sendMail($to, $subject, $datas, $templateName)
    {
        // CORRECTION : On charge la librairie, PUIS on l'initialise de force !
        $this->CI->load->library("email");
        $this->CI->email->initialize($this->config);
        
        $this->CI->email->from($this->from, $this->senderName);
        $this->CI->email->to($to);
        $this->CI->email->subject($subject);
        
        $templateName = "account";
        $sendingContent = $this->normalize($templateName, (array)$datas);
        $this->CI->email->message($sendingContent);

        return $this->CI->email->send();
    }

    public function sendMailMessage($to, $subject, $datas, $templateName)
    {
        $this->CI->load->library("email");
        $this->CI->email->initialize($this->config);

        $this->CI->email->from($this->from, $this->senderName);
        $this->CI->email->to($to);
        $this->CI->email->subject($subject);
        
        $sendingContent = $this->normalize($templateName, (array)$datas);
        $this->CI->email->message($sendingContent);

        return $this->CI->email->send();
    }

    public function sendMail_paiement($to="nouyepsteve@gmail.com", $subject="Votre paiement", $datas=[], $templateName="paiement", $file="0")
    {
        $this->CI->load->library("email");
        $this->CI->email->initialize($this->config);

        $this->CI->email->from($this->from, $this->senderName);
        $this->CI->email->to($to);
        $this->CI->email->subject($subject);
        
        $sendingContent = $this->normalize($templateName, (array)$datas);
        $this->CI->email->message($sendingContent);

        if($file != "0") {
            $this->CI->email->attach($file);
        }

        return $this->CI->email->send();
    }

    public function normalize($templateName, $datas)
    {
        // CORRECTION : Suppression du point "." parasite dans le chemin
        $htmlTemplate = $this->get_include(__DIR__ . "/../templates/" . $templateName . ".html");

        foreach ($datas as $key => $value) {
            $regex = '#{{' . $key . '}}#';
            // Sécurité PHP 8 : On s'assure que $value est bien une chaîne de caractères
            if (!is_array($value) && !is_object($value)) {
                $htmlTemplate = preg_replace($regex, (string)$value, $htmlTemplate);
            }
        }
        return $htmlTemplate;
    }

    public function get_include($file)
    {
        if (file_exists($file)) {
            ob_start();
            include($file);
            return ob_get_clean();
        }
        return ""; // Retourne vide si le template n'est pas trouvé, pour éviter un crash
    }

    public function send_mail_to_admin($to = "info@seeds.cm", $subject="", $datas=[], $templateName="")
    {
        $this->CI->load->library("email");
        $this->CI->email->initialize($this->config);

        $this->CI->email->from($this->from, $this->senderName);
        $this->CI->email->to($to);
        $this->CI->email->subject($subject);
        
        $sendingContent = $this->normalize($templateName, (array)$datas);
        $this->CI->email->message($sendingContent); // Note: utf8_decode n'est plus nécessaire si l'email est en utf-8

        return $this->CI->email->send();
    }

    public function send_mail_update($to = [], $subject="Nouvelle Bien sur Ufunde", $datas=[], $templateName="update")
    {
        if(empty($to)) return true;

        $this->CI->load->library("email");
        $this->CI->email->initialize($this->config);

        $this->CI->email->from($this->from, $this->senderName);
        $this->CI->email->bcc($to);
        $this->CI->email->subject($subject);
        
        $sendingContent = $this->normalize($templateName, (array)$datas);
        $this->CI->email->message($sendingContent);

        return $this->CI->email->send();
    }

    public function send_mail_news($to = [], $subject="Message spécifique", $datas=[], $templateName="newsletter_publication")
    {
        if(empty($to)) return true;

        $this->CI->load->library("email");
        $this->CI->email->initialize($this->config);

        $this->CI->email->from($this->from, $this->senderName);
        $this->CI->email->bcc($to);
        $this->CI->email->subject($subject);
        
        $sendingContent = $this->normalize($templateName, (array)$datas);
        $this->CI->email->message($sendingContent);

        return $this->CI->email->send();
    }
}