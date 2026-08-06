<?php defined('BASEPATH') OR exit('No direct script access allowed');



/**

 * This class deals with all admin interactions with the application

 *

 * @package         AdminPackage

 * @category        Model

 * @author          @SteveDeSeed

 * @link            https://github.com/SteveDeSeed

 */

class Admin_model extends CI_Model

{



    /**

     * @var $tabelName String The database name

     */

    public $article_table = "article";

    public $user_table = "user";

    public $message_user_status_table = "message_user_status";

    public $rubrique_table = "rubrique";



    /**

     * @var activatesStates Array array of states

     * Help to know if a user is activated or not by the admin

     */

    public $activatedStates = array('activated' => 1,

        'unactivated' => 0);



    /**

     * @var $offset Int the pagination offset

     */

    public $offset = 10;

    public $limit = 100;





    public function __construct()

    {

        parent::__construct();



    }



    /**

     * @param $limit Int the ask limit for the request

     * @return Object users

     */


    public function get_first_subscription_plan()
{
    return $this->db->order_by('id_plan', 'ASC')
        ->limit(1)
        ->get('subscription_plans')
        ->row();
}



    public function get_users_by_email($email)

    {

        $user = new stdClass();



        $result = $this->db->select("*")

            ->where("email", $email)

            ->where("is_deleted", 0)

            ->get($this->user_table);

        if ($result->row()) {

            $user = $result->row();

            $user->role = $this->get_roles($user->id_user);



            return $user;

        } else {

            return false;

        }



    }



    /**

     * @param $limit Int the ask limit for the request

     * @return Object users

     */



    public function search_user($cle="")

    {



        $result = $this->db->select("*")

            ->like("email", $cle)

            ->or_like("prenom", $cle)

            ->or_like("nom", $cle)

            ->get("user");



        if ($result->result()) {

            return $result->result();

        } else {

            return false;

        }



    }



    /**

     * @param $limit Int the ask limit for the request

     * @return Object module

     */



    public function search_module($cle="")

    {

        $this->db->select("c.*, m.*");

        $modules = $this->db

            ->from("categorie c")

            ->where('c.deleted', 0)

            ->where('m.is_deleted', 0)

            ->join("rel_cat_module r", "r.id_cat=c.id_cat")

            ->join("module m", "m.id_module=r.id_module")

            ->group_start()

            ->like("titre_module", $cle)

            ->or_like("description_module", $cle)

            ->or_like("libelle_cat", $cle)

            ->group_end()

            ->get();



        if ($modules->result()) {

            return $modules->result();

        } else {

            return false;

        }



    }



    /**
     * Suggestions legeres pour la recherche instantanee du tableau de bord.
     * Les doublons de module sont volontairement conserves ici afin que le
     * controleur puisse regrouper toutes les categories associees.
     */
    public function search_module_suggestions($cle="", $limit=32)
    {
        $this->db->select("m.id_module, m.data_id, m.titre_module, m.img_module, m.prix, c.libelle_cat");

        $modules = $this->db
            ->from("categorie c")
            ->where('c.deleted', 0)
            ->where('m.is_deleted', 0)
            ->join("rel_cat_module r", "r.id_cat=c.id_cat")
            ->join("module m", "m.id_module=r.id_module")
            ->group_start()
            ->like("m.titre_module", $cle)
            ->or_like("m.description_module", $cle)
            ->or_like("c.libelle_cat", $cle)
            ->group_end()
            ->order_by("m.titre_module", "ASC")
            ->limit(max(1, min(64, (int) $limit)))
            ->get();

        return $modules->result();
    }





    public function existing_account($email='')

    {

        $result = $this->db->select("*")

            ->where("email", $email)

            ->where("is_deleted", 0)

            ->get($this->user_table);

        if ($result->row()) {

            return $result->row();

        } else {

            return false;

        }

    }



    public function existing_account_rs($rs_id='',$rs="fb")

    {

        $result = $this->db->select("*")

            ->where($rs, $rs_id)

            ->where("is_deleted", 0)

            ->get($this->user_table);

        if ($result->row()) {

            return $result->row();

        } else {

            return false;

        }

    }



    public function connect_user($id_user=0, $data=[])

    {

        $result = $this->db->where("id_user", $id_user)

            ->update($this->user_table, $data);

        return true;

    }



    /**

     * @param $id_user

     * @return object user

     */



    public function get_user($id_user)

    {

        $result = $this->db->select("*")

            ->where("id_user", $id_user)

            ->where("is_deleted", 0)

            ->get($this->user_table);

        if ($result->row()) {

            return $result->row();

        } else {

            return false;

        }

    }



    /**

     * @param $limit Int the ask limit for the request

     * @return Array The list of all users

     */



    public function get_users($debut=0, $limit=100)

    {

        $result = $this->db->select("*")

            ->where("is_deleted", 0)

            ->limit($limit, $debut)

            ->get($this->user_table);

        return $result->result();

    }





    public function get_users_admin($debut=0, $limit=100)

    {

        $result = $this->db->select("*")

            ->where("is_deleted", 0)

            ->where("type", "admin")

            ->limit($limit, $debut)

            ->get($this->user_table);

        return $result->result();

    }



    /****

     * @param: $data

     * */

    public function create_account($data)

    {

        $result = $this->db->insert($this->user_table, $data);

        $id = $this->db->insert_id();

        $data["id_user"] = $id;

        return $data;

    }





    /**

     * @param: $data

     **/

    public function sign_in($data)

    {

        $this->db->set('logged', $this->activatedStates['activated']);

        return $this->db->set('date_derniere_connexion', date("Y-m-d H:i:s"))

            ->where('id_user', $data["id_user"])

            ->update($this->user_table);

    }



    public function log_out($id_user)

    {

        return $this->db->set('logged', $this->activatedStates['unactivated'])

            ->where('id_user', $id_user)

            ->update($this->user_table);

    }



    /**

     * @param $userId Integer The id of the users admin wanna delete

     * @return Boolean

     */



    public function delete_user($id_user=0)

    {

        $data["is_deleted"] = 1;

        $data["email"] = "";



        $result = false;

        $this->db->where('id_user', $id_user);

        $result = $this->db->update("user", $data);

        return $result;

    }



    /***

     * cette méthode permet de mettre à jour un compte d'utilisateur

     *

     * **/



    /*** cette méthode permet de récupérer un utilisateur à partir de son token ***/

    public function get_user_by_token($token)

    {

        $result = $this->db->select("*")

            ->from("user")

            ->where("token", $token)

            ->get();

        return $result->row();

    }



    /*** cette méthode permet de récupérer un utilisateur à partir de son email ***/

    public function get_user_by_email($email="")

    {

        $result = $this->db->select("*")

            ->from("user")

            ->where("email", $email)

            ->get();

        return $result->row();

    }



    /***

     * cette méthode permet de mettre à jour un compte d'utilisateur

     *

     * **/

     function update_user($data =[], $id_user=0)

     {

 

         $result = false;

 

         $this->db->where('id_user', $id_user);

 

         $result = $this->db->update("user", $data);

 

         return $result;

 

     }

    /*** cette méthode permet de mettre à jour un mot de passe utilisateur à partir de son token ****/

    function update_pass($token, $pass)

    {

        $result = false;

        $data["pass"] = md5($pass);

        $this->db->where('token', $token);

        $result = $this->db->update($this->user_table, $data);

        return $result;

    }



    /*** cette méthode permet de mettre à jour le paiement ****/

    function update_paiement($id_paiement=0, $data=[])

    {

        $result = false;

        $this->db->where('id_paiement', $id_paiement);

        $result = $this->db->update("paiement", $data);

        return $result;

    }

    /**
     * Réserve atomiquement un paiement en attente pour son traitement.
     */
    function claim_pending_paiement($id_paiement=0)
    {
        $this->db->where('id_paiement', $id_paiement);
        $this->db->where('etat', 0);
        $this->db->update('paiement', ['etat' => 2]);

        return $this->db->affected_rows() === 1;
    }



//    changement du mot de passe d'un user à partir de token

    function reset_pass($data)

    {

        $result = false;

        $this->db->where('token', $data['token']);

        $result = $this->db->update($this->user_table, $data);

        return $result;

    }





//ajout d'un user à la newsletter

    public function add_newsletter($data)

    {

        return $this->db->insert('newsletter', $data);

    }





    /*** cette méthode permet de vérifier si un token correspond à un user dans la newsletter***/

    public function get_user_by_token_news($token = -1)

    {

        $this->db->select("*");

        $this->db->where("token", $token);

        $user = $this->db->get("newsletter");

        return $user->row();

    }



    /*** cette méthode permet de récupérer les abonnés à une rubrique précise de la newsletter***/

    public function get_user_news_by_rub($id_r = 0)

    {

        $this->db->select("*");

        $this->db->where("id_r", $id_r);

        $user = $this->db->get("newsletter");

        return $user->result();

    }



    /*** cette méthode permet de vérifier si un token correspond à un user dans la newsletter***/

    public function get_users_news($debut=0,$limit=100)

    {

        $this->db->select("n.*, r.nom_fr, r.nom_en");

        $user = $this->db

            ->from("newsletter n")

            ->limit($limit, $debut)

            ->join("rubrique r", "n.id_r=r.id_r")

            ->get();

        return $user->result();

    }



    /*** cette méthode permet de supprimer un user de la newsletter ***/

    public function delete_user_news($token = -1)

    {

        $this->db->where('token', $token);

        $this->db->delete('newsletter');

        return true;

    }



    /*** cette méthode permet de vérifier si un email correspond à un user dans la newsletter***/

    public function exist_newsletter($email = -1)

    {

        $this->db->select("*");

        $this->db->where("email", $email);

        $user = $this->db->get("newsletter");

        return $user->row();

    }





//    *****************  Footer administration ******************** //

//mise à jour des informations des RS

    function update_footer($data)

    {

        $result = false;

        $this->db->where('id_r', $data["id_r"]);

        $result = $this->db->update("rs", $data);

        return $result;

    }



//    obtention des informations du footer

    public function get_footer()

    {

        $this->db->select("*");

        $user = $this->db->get("rs");

        return $user->result();

    }



//    obtention des stats globales

    public function get_stats_admin()

    {

        $this->db->select("id_user");

        $user = $this->db->get("user");

        return count($user->result());

    }



//    Section des stats d'ULiF

    //    obtention des stats globales

    public function count_user()

    {

        $this->db->select("id_user");

        $this->db->where("etat", 1);

        $user = $this->db->get("user");

        return count($user->result());

    }



    //    compter les evaluations

    public function count_eval()

    {

        $this->db->select("id_question");

        $user = $this->db->get("question");

        return count($user->result());

    }



    //    compter les paiements

    public function count_paiements()

    {

        $this->db->select("id_paiement");

        $user = $this->db->get("paiement");

        return count($user->result());

    }



    public function count_modules()

    {

        $this->db->select("id_module");

        $user = $this->db->get("module");

        return count($user->result());

    }



    public function count_modules_user($id_user=0)

    {

        $this->db->select("id_module");

        $this->db->where("id_user", $id_user);

        $user = $this->db->get("acheter");

        return count($user->result());

    }



    public function count_users_module($id_module=0)

    {

        $this->db->select("id_user");

        $this->db->where("id_module", $id_module);

        $user = $this->db->get("acheter");

        return count($user->result());

    }



//    classification des modules par ordre de suivie

    public function bests_module()

    {

        $this->db->select("acheter.id_module, module.titre_module, COUNT(acheter.id_module) as total");

        $this->db->group_by("acheter.id_module");

        $this->db->join("module", "module.id_module=acheter.id_module");

        $this->db->order_by("total", "desc");

        $user = $this->db->get("acheter");

        return $user->result();

    }



    //    classification des modules par ordre de suivie d'un utilisateur

    public function bests_module_user($id_user=0)

    {

        $this->db->select("acheter.id_module, module.titre_module, acheter.nb_lesson, acheter.niveau_progression, acheter.date_achat, acheter.note");

        $this->db->where("acheter.id_user", $id_user);

        $this->db->join("module", "module.id_module=acheter.id_module");

        $this->db->order_by("acheter.nb_lesson", "desc");

        $user = $this->db->get("acheter");

        return $user->result();

    }



//Nbre adhésions mensuelle/Annuelle

    public function adhesion($prix=5000, $op = "<")

    {

//        mensuelle < 5000

//        annuelle  > 5000



        $this->db->select("id_paiement");

        $this->db->where("version", "adhesion");

        $this->db->where("etat", 1);

        $this->db->where("prix_achat ".$op, 5000);

        $user = $this->db->get("paiement");

        return count($user->result());

    }



    //Nbre paiements

    public function solde()

    {

        $this->db->select("id_paiement, SUM(prix_achat) as total");

        $this->db->where("etat", 1);

        $user = $this->db->get("paiement");

        return $user->row();

    }



    //Nbre paiements

    public function solde_user($id_user=0)

    {

        $this->db->select("id_paiement, SUM(prix_achat) as total");

        $this->db->where("id_user", $id_user);

        $this->db->where("etat", 1);

        $user = $this->db->get("paiement");

        return $user->row();

    }



//    ULIF Methods

    //    insérer une nouvelle catégorie en BD

    public function add_categorie($data)

    {

        $result = $this->db->insert("categorie", $data);

        $id = $this->db->insert_id();

        return $id;

    }



    //    insérer un nouvel évènement en BD

    public function add_event($data)

    {

        $result = $this->db->insert("event", $data);

        $id = $this->db->insert_id();

        return $id;

    }



    /**

     * @param int $debut

     * @param int $limit

     * @return object categories

     */

    public function get_categories($debut=0, $limit=100)

    {

        $this->db->select("*");

        $this->db->from("categorie");

        $this->db->where("deleted", 0);

        $this->db->limit($limit, $debut);

        $this->db->order_by("id_cat", "DESC");

        $result = $this->db->get("");



        $categories = $result->result();

        if ($categories) {

            return $categories;

        } else {

            return [];

        }

    }



    /**

     * @param int $debut

     * @param int $limit

     * @return object event

     */

    public function get_events($debut=0, $limit=100)

    {

        $this->db->select("*");

        $this->db->from("event");

        $this->db->limit($limit, $debut);

        $this->db->order_by("date", "DESC");

        $result = $this->db->get("");



        $categories = $result->result();

        if ($categories) {

            return $categories;

        } else {

            return [];

        }

    }



    /**

     * @param int $id_categorie

     * @return object categorie

     */

    public function get_categorie($id_categorie=0)

    {

        $result = $this->db->select("*")

            ->where("id_cat", $id_categorie)

            ->get("categorie");



        $rubrique = $result->row();

        return $rubrique;

    }



    /**

     * @param int $id_categorie

     * @return object categorie

     */

    public function get_categorie_data_id($data_id=0)

    {

        $result = $this->db->select("*")

            ->where("data_id", $data_id)

            ->get("categorie");



        $rubrique = $result->row();

        return $rubrique;

    }



    /**

     * @param int $id_categorie

     * @return object event

     */

    public function get_event_data_id($data_id=0)

    {

        $result = $this->db->select("*")

            ->where("data_id", $data_id)

            ->get("event");



        $rubrique = $result->row();

        return $rubrique;

    }



    //    Mettre  à jour une rubrique en BD

    /**

     * @param int $id_r

     * @param object $data

     * @return object categorie

     */

    public function update_categorie($id_r=0, $data=[])

    {

        $this->db->where("id_cat", $id_r);

        $result = $this->db->update("categorie", $data);

        return $result;

    }



    //    Mettre  à jour un event en BD

    /**

     * @param int $id_r

     * @param object $data

     * @return object event

     */

    public function update_event($id_r=0, $data=[])

    {

        $this->db->where("id_cat", $id_r);

        $result = $this->db->update("event", $data);

        return $result;

    }





    //    insérer un nouveau témoignage en BD

    public function add_testimony($data)

    {

        $result = $this->db->insert("temoignage", $data);

        $id = $this->db->insert_id();

        return $id;

    }



    /**

     * @param int $debut

     * @param int $limit

     * @return object témoignages

     */

    public function get_testimonies($debut=0, $limit=100)

    {

        $this->db->select("*");

        $this->db->from("temoignage");

        $this->db->limit($limit, $debut);

        $this->db->order_by("id_t", "DESC");

        $result = $this->db->get("");



        $categories = $result->result();

        if ($categories) {

            return $categories;

        } else {

            return [];

        }

    }



    /**

     * @param int $id_t

     * @return object temoignage

     */

    public function get_testimony($id_t=0)

    {

        $result = $this->db->select("*")

            ->where("id_t", $id_t)

            ->get("temoignage");



        $rubrique = $result->row();

        return $rubrique;

    }



    //    Mettre  à jour un témoignage en BD

    /**

     * @param int $id_t

     * @param object $data

     * @return object témoignage

     */

    public function update_testi($id_t=0, $data=[])

    {

        $this->db->where("id_t", $id_t);

        $result = $this->db->update("temoignage", $data);

        return $result;

    }



    /*** cette méthode permet de supprimer un temoignage de la BD ***/

    public function del_t($token = -1)

    {

        $this->db->where('id_t', $token);

        $this->db->delete('temoignage');

        return true;

    }



    public function del_user($id_user=0)

    {

        return $this->db->set('is_deleted', 1)

            ->where('id_user', $id_user)

            ->update("user");

    }



    public function del_pro($id_user=0)

    {

        return $this->db->set('is_deleted', 1)

            ->where('id_gadget', $id_user)

            ->update("gadget");

    }



    public function del_module($id_user=0)

    {

        return $this->db->set('is_deleted', 1)

            ->where('id_module', $id_user)

            ->update("module");

    }



    public function del_cat($id_user=0)

    {

        return $this->db->set('deleted', 1)

            ->where('data_id', $id_user)

            ->update("categorie");

    }









    //    insérer un nouveaux partenaire en BD

    public function add_partner($data)

    {

        $result = $this->db->insert("partner", $data);

        $id = $this->db->insert_id();

        return $id;

    }



    //    insérer une nouvelle citation en BD

    public function add_citation($data)

    {

        $result = $this->db->insert("citation", $data);

        $id = $this->db->insert_id();

        return $id;

    }



    /**

     * @param int $debut

     * @param int $limit

     * @return object partners

     */

    public function get_partners($debut=0, $limit=100)

    {

        $this->db->select("*");

        $this->db->from("partner");

        $this->db->limit($limit, $debut);

        $this->db->order_by("id_partner", "DESC");

        $result = $this->db->get("");



        $categories = $result->result();

        if ($categories) {

            return $categories;

        } else {

            return [];

        }

    }



    /**

     * @param int $id_p

     * @return object partner

     */

    public function get_partner($id_p=0)

    {

        $result = $this->db->select("*")

            ->where("id_partner", $id_p)

            ->get("partner");



        $rubrique = $result->row();

        return $rubrique;

    }





    /**

     * @param int $debut

     * @param int $limit

     * @return object citations

     */

    public function get_citations($debut=0, $limit=100)

    {

        $this->db->select("*");

        $this->db->from("citation");

        $this->db->limit($limit, $debut);

        $this->db->order_by("date_c", "ASC");

        $result = $this->db->get("");



        $categories = $result->result();

        if ($categories) {

            return $categories;

        } else {

            return [];

        }

    }



    /**

     * @param int $id_c

     * @return object citation

     */

    public function get_citation($id_c=0)

    {

        $result = $this->db->select("*")

            ->where("id_citation", $id_c)

            ->get("citation");



        $rubrique = $result->row();

        return $rubrique;

    }



    /**

     * @param int $id_c

     * @return object citation

     */

    public function get_citation_today($today=0)

    {

        $result = $this->db->select("*")

            ->where("date_c", $today)

            ->get("citation");



        $rubrique = $result->row();

        return $rubrique;

    }



    /**

     * @param int $id_message

     * @return object message

     */

    /**
     * Récupère les IDs des messages non lus pour un utilisateur
     */
    public function get_unread_message_ids($id_user)
    {
        if ($this->has_message_user_status_table()) {
            $result = $this->db->select('message.id_message')
                ->from('message')
                ->join($this->message_user_status_table . ' mus', 'mus.id_message = message.id_message AND mus.id_user = ' . (int) $id_user, 'left')
                ->where('message.show_user', 1)
                ->where('message.is_deleted', 0)
                ->where('COALESCE(mus.is_deleted, 0) = 0', NULL, FALSE)
                ->where('COALESCE(mus.is_read, message.is_read_user) = 0', NULL, FALSE);
            $this->apply_user_message_visibility($id_user, 'message');
            $result = $this->db->get()
                ->result();

            $ids = [];
            foreach ($result as $row) {
                $ids[] = $row->id_message;
            }
            return $ids;
        }

        $this->db->select('id_message')
            ->from('message')
            ->where('show_user', 1);
        $this->apply_user_message_visibility($id_user, '');
        $result = $this->db->where('is_read_user', 0)
            ->get()
            ->result();
        
        $ids = [];
        foreach ($result as $row) {
            $ids[] = $row->id_message;
        }
        return $ids;
    }

    /**
     * Archive/Désarchive un message pour un utilisateur
     * Utilise la colonne is_archived de la table message.
     * @deprecated Utiliser toggle_message_archive() à la place
     */
    public function toggle_archive_message($id_message, $id_user)
    {
        return $this->toggle_message_archive($id_message, $id_user);
    }

    /**
     * Vérifie si un message est archivé pour un utilisateur
     */
    public function is_message_archived($id_message, $id_user)
    {
        $status = $this->get_message_user_status($id_user, $id_message);
        if ($status) {
            return (bool) $status->is_archived;
        }

        $message = $this->db->select('is_archived')
            ->from('message')
            ->where('id_message', (int) $id_message)
            ->get()
            ->row();
        return $message ? (bool) $message->is_archived : false;
    }

    /**
     * Récupère tous les IDs des messages archivés visibles par un utilisateur
     */
    public function get_archived_message_ids($id_user)
    {
        if ($this->has_message_user_status_table()) {
            $result = $this->db->select('message.id_message')
                ->from('message')
                ->join($this->message_user_status_table . ' mus', 'mus.id_message = message.id_message AND mus.id_user = ' . (int) $id_user, 'inner')
                ->where('message.show_user', 1)
                ->where('message.is_deleted', 0)
                ->where('mus.is_deleted', 0)
                ->where('mus.is_archived', 1);
            $this->apply_user_message_visibility($id_user, 'message');
            $result = $this->db->get()
                ->result();

            $ids = [];
            foreach ($result as $row) {
                $ids[] = $row->id_message;
            }
            return $ids;
        }

        $this->db->select('id_message')
            ->from('message')
            ->where('show_user', 1)
            ->where('is_archived', 1);
        $this->apply_user_message_visibility($id_user, '');
        $result = $this->db->get()
            ->result();
        
        $ids = [];
        foreach ($result as $row) {
            $ids[] = $row->id_message;
        }
        return $ids;
    }

    /**
     * Compte le nombre de nouveaux messages depuis une date donnée
     */
    public function count_new_messages_since($id_user, $since_date)
    {
        $this->db->from('message')
            ->where('show_user', 1);
        $this->apply_user_message_visibility($id_user, '');
        return (int) $this->db->where('date_envoi >', $since_date)
            ->count_all_results();
    }

    /**
     * @param int $id_question
     * @return object question
     */
    public function get_question($id_q=0)

    {

        $result = $this->db->select("*")

            ->where("id_question", $id_q)

//            ->where("show_admin", 1)

            ->get("question");



        $rubrique = $result->row();

        return $rubrique;

    }



    /**

     * @param int $id_faq

     * @return object faq

     */

    public function get_faq($id_p=0)

    {

        $result = $this->db->select("*")

            ->where("id_faq", $id_p)

//            ->where("show_admin", 1)

            ->get("faq");



        $rubrique = $result->row();

        return $rubrique;

    }



    //    Mettre  à jour un partenaire en BD

    /**

     * @param int $id_t

     * @param object $data

     * @return object partenaire

     */

    public function update_partner($id_t=0, $data=[])

    {

        $this->db->where("id_partner", $id_t);

        $result = $this->db->update("partner", $data);

        return $result;

    }



    public function update_citation($id_t=0, $data=[])

    {

        $this->db->where("id_citation", $id_t);

        $result = $this->db->update("citation", $data);

        return $result;

    }



    /*** cette méthode permet de supprimer un partenaire de la BD ***/

    public function del_p($token = -1)

    {

        $this->db->where('id_partner', $token);

        $this->db->delete('partner');

        return true;

    }



    /*** cette méthode permet de supprimer une citation de la BD ***/

    public function del_ci($token = -1)

    {

        $this->db->where('id_citation', $token);

        $this->db->delete('citation');

        return true;

    }



    /*** cette méthode permet de supprimer une leçon de la BD ***/

    public function del_less($token = -1)

    {

        $this->db->where('id_cours', $token);

        $this->db->delete('leçon');

        return true;

    }



    /*** cette méthode permet de supprimer une question de la BD ***/

    public function del_que($token = -1)

    {

        $this->db->where('id_question', $token);

        $this->db->delete('question');

        return true;

    }



    /*** cette méthode permet de supprimer un séminaire de la BD ***/

    public function del_e($token = -1)

    {

        $this->db->where('data_id', $token);

        $this->db->delete('event');

        return true;

    }



    /*** cette méthode permet de supprimer un message de la BD ***/

    public function del_me($token = -1)

    {

        $this->db->where('id_message', $token);

        $this->db->delete('message');

        return true;

    }



    /*** cette méthode permet de supprimer un faq de la BD ***/

    public function del_faq($token = -1)

    {

        $this->db->where('id_faq', $token);

        $this->db->delete('faq');

        return true;

    }



//    Cette méthode permet de récupérer un module en tant qu'admi

    public function get_admin_modules($debut=0, $limit=100)

    {

        $result = $this->db->select("*")

            ->where("is_deleted", 0)

            ->limit($limit, $debut)

            ->get("module");

        return $result->result();

    }





    //    Cette méthode permet de récupérer les gadgets

    public function get_gadgets($debut=0, $limit=100)

    {

        $result = $this->db->select("*")

            ->where('is_deleted', 0)

            ->limit($limit, $debut)

            ->get("gadget");

        return $result->result();

    }

        //ULPHAZ2- 63 HV 23/10/2024

            //    This method helps to select affliate's information

    public function get_affiliate_user($codeAffiliation)

    {

        $result = $this->db->select("*")

            ->where("affiliated_code", $codeAffiliation)

            ->where("is_deleted", 0)

            ->get($this->user_table);

        if ($result->row()) {

            return $result->row();

        } else {

            return false;

        }

    }



    //    insérer un nouveau module en BD

    public function add_module($data)

    {

        $result = $this->db->insert("module", $data);

        $id = $this->db->insert_id();

        return $id;

    }



    //    insérer un nouveau message en BD

    public function add_message($data)

    {

        $result = $this->db->insert("message", $data);

        $id = $this->db->insert_id();

        return $id;

    }



    //    insérer une nouvelle question en BD

    public function add_question($data)

    {

        $result = $this->db->insert("question", $data);

        $id = $this->db->insert_id();

        return $id;

    }





    //    insérer un nouveau faq en BD

    public function add_faq($data)

    {

        $result = $this->db->insert("faq", $data);

        $id = $this->db->insert_id();

        return $id;

    }



    //    insérer un nouveau paiement en BD

    public function add_paiement($data)

    {

        $result = $this->db->insert("paiement", $data);

        $id = $this->db->insert_id();

        return $id;

    }

    //ULPHAZ 2-63 HV 23/10/2024

    // insert code into affliation db

    public function add_affiliate($data)

    {

        $result = $this->db->insert("affiliation", $data);

        $id = $this->db->insert_id();

        return $id;

    }

    public function get_affiliation_by_payout_transaction_id($transaction_id)
    {
        return $this->db->select('*')
            ->where('payout_transaction_id', $transaction_id)
            ->limit(1)
            ->get('affiliation')
            ->row();
    }

    public function update_affiliation_by_payout_transaction_id($transaction_id, $data)
    {
        return $this->db
            ->where('payout_transaction_id', $transaction_id)
            ->update('affiliation', $data);
    }

    //ULPHAZ 2-65 Wilson TAPAMO 24/10/2024

    // update  affliation db

    public function update_affiliation($data = [], $id_aff)

    {

        $result = false;

        

         $this->db->where('affiliated_code', $id_aff);

        $result = $this->db->update("affiliation", $data);

        return $result;

    }



    //    insérer un nouveau gadget en BD

    public function add_gadget($data)

    {

        $result = $this->db->insert("gadget", $data);

        $id = $this->db->insert_id();

        return $id;

    }



    //    insérer la relation entre le module et la categorie

    public function add_rel_cat_module($data)

    {

        $result = $this->db->insert("rel_cat_module", $data);

        $id = $this->db->insert_id();

        return $id;

    }



    /**

     * Récupérer un module spécifique

     * @param int data_id

     * @return object module

     */

    public function get_module_data_id($data_id=0)

    {

        $this->db->select("c.*, m.*, r.*");

        $module = $this->db

            ->from("categorie c")

            ->join("rel_cat_module r", "r.id_cat=c.id_cat")

            ->join("module m", "m.id_module=r.id_module")

            ->where("m.data_id", $data_id)

            ->where('m.is_deleted', 0)

            ->where('c.deleted', 0)

            ->get();

        return $module->row();

    }



    public function get_module_cat($id_module=0)

    {

        $result = $this->db->select("*")

            ->where("id_module", $id_module)

            ->get("rel_cat_module");



        $rubrique = $result->row();

        return $rubrique;

    }



    /**

     * Récupérer une entrée du paiement

     * @param int data_id

     * @return object paiement

     */

    public function get_paiement($data_id=0)

    {

        $result = $this->db->select("*")

            ->where("code_transaction", $data_id)

            ->get("paiement");



        $rubrique = $result->row();

        return $rubrique;

    }



    /**

     * Récupérer une entrée du paiement

     * @param int data_id

     * @return object paiement

     */

    public function get_paiement_id($data_id=0)

    {

        $result = $this->db->select("*")

            ->where("id_paiement", $data_id)

            ->get("paiement");



        $rubrique = $result->row();

        return $rubrique;

    }



    /**

     * Récupérer les achats liés à un module d'un utilisateur

     * @param int id_module

     * @param int id_user

     * @return object paiement

     */

    public function get_achat($id_user=0, $id_module=0)

    {

        $result = $this->db->select("*")

            ->where("id_user", $id_user)

            ->where("id_module", $id_module)

            ->where("etat", 1)

            ->get("paiement");



        $rubrique = $result->result();

        return $rubrique;

    }





    /**

     * Récupérer les paiements d'un utilisateur

     * @param int id_user

     * @return object paiements

     */

    public function get_paiements($id_user=0, $debut=0, $limit=100)

    {

        $result = $this->db->select("*")

            ->where("id_user", $id_user)

            ->limit($limit, $debut)

            ->get("paiement");



        $rubrique = $result->result();

        return $rubrique;

    }



    /**

     * Récupérer les messages d'un utilisateur

     * @param int id_user

     * @return object messages

     */

    public function get_messages($debut=0, $limit=100)

    {

        $result = $this->db->select("*")

            ->limit($limit, $debut)

            ->order_by("date_envoi", "DESC")

            ->get("message");



        $rubrique = $result->result();

        return $rubrique;

    }

    /**
     * Messages visibles dans l'espace admin (exclut les notifications utilisateur seules)
     */
    public function get_admin_messages($debut = 0, $limit = 100)
    {
        return $this->db->select("*")
            ->where('show_admin', 1)
            ->order_by('date_envoi', 'DESC')
            ->limit($limit, $debut)
            ->get('message')
            ->result();
    }



    /**

     * Récupérer les questions

     * @return object questions

     */

    public function get_questions($debut=0, $limit=100)

    {

        $result = $this->db->select("question.*, titre_module, id_module")

            ->join("module", "id_cours=id_module")

            ->order_by("id_module", "RANDOM")

            ->limit($limit, $debut)

            ->get("question");



        $rubrique = $result->result();

        return $rubrique;

    }

    public function get_affiliations($debut=0, $limit=100)

    {

        $result = $this->db->select("*")

        ->limit($limit, $debut)

        ->order_by("subscription_date", "DESC")

        ->get("affiliation");



        $rubrique = $result->result();

        return $rubrique;

    }



    /**

     * Récupérer les questions

     * @return object questions

     */

    public function get_questions_admin($debut=0, $limit=100)

    {

        $result = $this->db->select("question.*, titre_module, id_module")

            ->join("module", "id_cours=id_module")

            ->order_by("id_module", "DESC")

            ->limit($limit, $debut)

            ->get("question");



        $rubrique = $result->result();

        return $rubrique;

    }



    /**

     * Récupérer les questions

     * @return object questions

     */

    public function get_questions_by_id($id_module=0, $debut=0, $limit=5)

    {

        $result = $this->db->select("*")

            ->where("id_cours", $id_module)

            ->order_by("id_module", "RANDOM")

            ->limit($limit, $debut)

            ->get("question");



        $rubrique = $result->result();

        return $rubrique;

    }



    /**

     * Récupérer les faq

     * @return object FAQ

     */

    public function get_faqs($debut=0, $limit=100)

    {

        $result = $this->db->select("*")

            ->limit($limit, $debut)

            ->order_by("date_envoi", "ASC")

            ->get("faq");



        $rubrique = $result->result();

        return $rubrique;

    }



    /**

     * Récupérer les paiements sur ULIF

     * @return object paiements

     */

    public function get_paiements_all($debut=0, $limit=100)

    {

        $result = $this->db->select("*")

            ->limit($limit, $debut)

            ->get("paiement");



        $rubrique = $result->result();

        return $rubrique;

    }



    /**

     * Récupérer un module spécifique

     * @param int data_id

     * @return object module

     */

    public function get_module($data_id=0)

    {

        $result = $this->db->select("*")

            ->where("id_module", $data_id)

            ->get("module");



        $rubrique = $result->row();

        return $rubrique;

    }



    /**

     * Récupérer un gadget spécifique

     * @param int id_gadget

     * @return object module

     */

    public function get_gadget($data_id=0)

    {

        $result = $this->db->select("*")

            ->where("id_gadget", $data_id)

            ->get("gadget");



        $rubrique = $result->row();

        return $rubrique;

    }



    /**

     * Récupérer les leçons d'un module spécifique

     * @param int id_module

     * @return object module

     */

    public function get_module_lessons($id_module=0)

    {

        $result = $this->db->select("*")

            ->where("id_module", $id_module)

            ->order_by("position", "ASC")

            ->get("leçon");



        $rubrique = $result->result();

        return $rubrique;

    }



    //    insérer une nouvelle leçon en BD

    public function add_lesson($data)

    {

        $result = $this->db->insert("leçon", $data);

        $id = $this->db->insert_id();

        return $id;

    }





    /**

     * @param int $id_cours

     * @return object leçon

     */

    public function get_lesson($id_cours=0)

    {

        $result = $this->db->select("*")

            ->where("id_cours", $id_cours)

            ->get("leçon");



        $rubrique = $result->row();

        return $rubrique;

    }



    /**

     * @param int $id_cours

     * @return object leçon

     */

    public function get_lesson_pos($id_cours=0, $position=0)

    {

        $result = $this->db->select("*")

            ->where("id_module", $id_cours)

            ->where("position", $position)

            ->get("leçon");



        $rubrique = $result->row();

        return $rubrique;

    }



    //    Mettre  à jour une leçon en BD

    /**

     * @param int $id_r

     * @param object $data

     * @return object leçon

     */

    public function update_lesson($id_r=0, $data=[])

    {

        $this->db->where("id_cours", $id_r);

        $result = $this->db->update("leçon", $data);

        return $result;

    }



    /**

     * @param int $id_r

     * @param object $data

     * @return object message

     */

    public function update_message($id_r=0, $data=[])

    {

        $this->db->where("id_message", $id_r);

        $result = $this->db->update("message", $data);

        return $result;

    }



    /**

     * @param int $id_r

     * @param object $data

     * @return object question

     */

    public function update_question($id_r=0, $data=[])

    {

        $this->db->where("id_question", $id_r);

        $result = $this->db->update("question", $data);

        return $result;

    }



    /**

     * @param int $id_r

     * @param object $data

     * @return object faq

     */

    public function update_faq($id_r=0, $data=[])

    {

        $this->db->where("id_faq", $id_r);

        $result = $this->db->update("faq", $data);

        return $result;

    }



    //    Mettre  à jour un module en BD

    /**

     * @param int $id_module

     * @param object $data

     * @return object Module

     */

    public function update_module($id_r=0, $data=[])

    {

        $this->db->where("id_module", $id_r);

        $result = $this->db->update("module", $data);

        return $result;

    }



    public function update_rel_module($id_r=0, $data=[])

    {

        $this->db->where("id_module", $id_r);

        $result = $this->db->update("rel_cat_module", $data);

        return $result;

    }



    //    Mettre  à jour un gadget en BD

    /**

     * @param int $id_gadget

     * @param object $data

     * @return object Module

     */

    public function update_gadget($id_r=0, $data=[])

    {

        $this->db->where("id_gadget", $id_r);

        $result = $this->db->update("gadget", $data);

        return $result;

    }



    /*** récupérer les modules suivis par un utilisateur ***/

    public function get_user_modules($id_user=0, $debut=0,$limit=100)

    {

        $this->db->select("a.*, m.*");

        $modules = $this->db

            ->from("acheter a")

            ->where("a.id_user", $id_user)

            ->join("module m", "a.id_module=m.id_module")

            ->limit($limit, $debut)

            ->get();

        return $modules->result();

    }





    /*** récupérer les modules gratuits suivis par un utilisateur ***/

    public function get_user_modules_free($id_user=0, $debut=0,$limit=100)

    {

        $this->db->select("a.*, m.*");

        $modules = $this->db

            ->from("acheter a")

            ->where("a.id_user", $id_user)

            ->join("module m", "a.id_module=m.id_module")

            ->where("m.prix", 0)

            ->limit($limit, $debut)

            ->get();

        return $modules->result();

    }





    /*** récupérer les modules avec étiquettes en BD ***/

    public function get_modules($debut=0,$limit=100)

    {

        $this->db->select("c.*, m.*");

        $modules = $this->db

            ->from("categorie c")

            ->where('c.deleted', 0)

            ->join("rel_cat_module r", "r.id_cat=c.id_cat")

            ->join("module m", "m.id_module=r.id_module")

            ->where('m.is_deleted', 0)

            ->limit($limit, $debut)

            ->order_by("m.id_module", "ASC")

            ->get();

        return $modules->result();

    }



    /*** récupérer les modules par catégorie en BD ***/

    public function get_modules_by_cat($data_id_cat=0, $debut=0,$limit=100)

    {

        $this->db->select("c.*, m.*");

        $modules = $this->db

            ->from("categorie c")

            ->where('c.deleted', 0)

            ->where('c.data_id', $data_id_cat)

            ->join("rel_cat_module r", "r.id_cat=c.id_cat")

            ->join("module m", "m.id_module=r.id_module")

            ->where('m.is_deleted', 0)

            ->limit($limit, $debut)

            ->get();

        return $modules->result();

    }



    /*** récupérer les modules par catégorie en BD ***/

    public function get_modules_by_cat_id($data_id_cat=0, $debut=0,$limit=100)

    {

        $this->db->select("c.*, m.*");

        $modules = $this->db

            ->from("categorie c")

            ->where('c.deleted', 0)

            ->where('c.id_cat', $data_id_cat)

            ->join("rel_cat_module r", "r.id_cat=c.id_cat")

            ->join("module m", "m.id_module=r.id_module")

            ->where('m.is_deleted', 0)

            ->limit($limit, $debut)

            ->get();

        return $modules->result();

    }



    /**

     * @param: $data

     **/

    public function update_progression($data)

    {

        $this->db->set('niveau_progression', $data["niveau_progression"]);

        return $this->db->set('date_achat', date("Y-m-d H:i:s"))

            ->where('id_module', $data["id_module"])

            ->where('id_user', $data["id_user"])

            ->update("acheter");

    }



    public function update_note($data)

    {

        return $this->db->set('note', $data["note"])

            ->where('id_module', $data["id_module"])

            ->where('id_user', $data["id_user"])

            ->update("acheter");

    }



    /*** récupérer les modules suivis par un utilisateur ***/

    public function check_progression($data)

    {

        $this->db->select("*");

        $modules = $this->db

            ->from("acheter")

            ->where("id_user", $data["id_user"])

            ->where("id_module", $data["id_module"])

            ->get();

        return $modules->row();

    }



    //ajout d'un niveau de progression

    public function add_progression($data)

    {

        return $this->db->insert('acheter', $data);

    }



    //augmenter le nombre de vues

    public function update_views($id=0, $table="module", $id_table='id_module')

    {

        $this->db->set('views', 'views+1', FALSE);

        $this->db->where($id_table, $id);

        $this->db->update($table);



    }



    /*** cette méthode permet de les paramètres ***/

    public function get_settings()

    {

        $this->db->select("*");

        $user = $this->db

            ->from("config")

            ->where("id_config", 1)

            ->get();

        return $user->row();

    }



    /***

     * cette méthode permet de mettre à jour les paramètres ULiF

     *

     * **/

    function update_settings($data =[])

    {

        $result = false;

        $this->db->where('id_config', 1);

        $result = $this->db->update("config", $data);

        return $result;

    }








    /**
     * Récupère un message par son ID.
     */
    public function get_message($id_message)
    {
        return $this->db->select("*")
            ->from('message')
            ->where('id_message', (int) $id_message)
            ->get()
            ->row();
    }

    public function search_users($cle="")
    {
        $cle = trim((string) $cle);
        if ($cle === '' || mb_strlen($cle) < 2) {
            return array();
        }

        $this->db->select('id_user, nom, prenom, email')
            ->from('user')
            ->where('is_deleted', 0);

        if ($this->db->field_exists('etat', 'user')) {
            $this->db->where('etat', 1);
        }

        $this->db->group_start()
                ->like('email', $cle)
                ->or_like('prenom', $cle)
                ->or_like('nom', $cle)
            ->group_end()
            ->order_by('nom', 'ASC')
            ->order_by('prenom', 'ASC')
            ->limit(20);

        $result = $this->db->get()->result();
        return $result ? $result : array();
    }

    private function has_message_user_status_table()
    {
        static $exists = NULL;

        if ($exists === NULL) {
            $exists = $this->db->table_exists($this->message_user_status_table);
        }

        return $exists;
    }

    /**
     * Visibilité espace utilisateur :
     * - message ciblé  : id_user = utilisateur connecté uniquement
     * - message global : id_user vide/NULL et show_admin = 1
     *
     * @param int $id_user
     * @param string $alias préfixe table (ex: "message" ou "")
     */
    private function apply_user_message_visibility($id_user, $alias = 'message')
    {
        $col = ($alias !== '') ? ($alias . '.') : '';
        $id_user = (int) $id_user;

        $this->db->group_start()
                ->where($col . 'id_user', $id_user)
                ->or_group_start()
                    ->where($col . 'show_admin', 1)
                    ->group_start()
                        ->where($col . 'id_user IS NULL', null, false)
                        ->or_where($col . 'id_user', 0)
                    ->group_end()
                ->group_end()
            ->group_end();
    }

    private function get_message_user_status($id_user, $id_message)
    {
        if (!$this->has_message_user_status_table()) {
            return FALSE;
        }

        return $this->db->select("*")
            ->from($this->message_user_status_table)
            ->where('id_user', (int) $id_user)
            ->where('id_message', (int) $id_message)
            ->get()
            ->row();
    }

    private function save_message_user_status($id_user, $id_message, $data)
    {
        if (!$this->has_message_user_status_table()) {
            return FALSE;
        }

        $id_user = (int) $id_user;
        $id_message = (int) $id_message;
        $current = $this->get_message_user_status($id_user, $id_message);
        $data['updated_at'] = date('Y-m-d H:i:s');

        if ($current) {
            return $this->db->where('id_status', (int) $current->id_status)
                ->update($this->message_user_status_table, $data);
        }

        $insert = array_merge(array(
            'id_message' => $id_message,
            'id_user' => $id_user,
            'is_read' => 0,
            'is_archived' => 0,
            'is_deleted' => 0,
            'created_at' => date('Y-m-d H:i:s'),
        ), $data);

        return $this->db->insert($this->message_user_status_table, $insert);
    }

    /**
     * Messages visibles dans l'espace utilisateur :
     * - messages ciblés / personnels (id_user = utilisateur)
     * - messages globaux (id_user vide + show_admin = 1)
     */
    public function get_user_messages($id_user, $debut = 0, $limit = 100)
    {
        if ($this->has_message_user_status_table()) {
            $this->db->select('message.*')
                ->select('COALESCE(mus.is_read, message.is_read_user) AS is_read_user', FALSE)
                ->select('COALESCE(mus.is_archived, message.is_archived) AS is_archived', FALSE)
                ->from('message')
                ->join($this->message_user_status_table . ' mus', 'mus.id_message = message.id_message AND mus.id_user = ' . (int) $id_user, 'left')
                ->where('message.show_user', 1)
                ->where('message.is_deleted', 0)
                ->where('COALESCE(mus.is_deleted, 0) = 0', NULL, FALSE);
            $this->apply_user_message_visibility($id_user, 'message');
            return $this->db->order_by('message.date_envoi', 'DESC')
                ->limit($limit, $debut)
                ->get()
                ->result();
        }

        $this->db->select("*")
            ->from('message')
            ->where('show_user', 1)
            ->where('is_deleted', 0);
        $this->apply_user_message_visibility($id_user, '');
        return $this->db->order_by('date_envoi', 'DESC')
            ->limit($limit, $debut)
            ->get()
            ->result();
    }

    /**
     * Nombre de messages non lus visibles dans l'espace utilisateur.
     * Utilise is_read_user (ex. rappels de renouvellement crees par le cron).
     */
    public function count_unread_user_messages($id_user)
    {
        if ($this->has_message_user_status_table()) {
            $this->db->from('message')
                ->join($this->message_user_status_table . ' mus', 'mus.id_message = message.id_message AND mus.id_user = ' . (int) $id_user, 'left')
                ->where('message.show_user', 1)
                ->where('message.is_deleted', 0)
                ->where('COALESCE(mus.is_deleted, 0) = 0', NULL, FALSE)
                ->where('COALESCE(mus.is_read, message.is_read_user) = 0', NULL, FALSE);
            $this->apply_user_message_visibility($id_user, 'message');
            return (int) $this->db->count_all_results();
        }

        $this->db->from('message')
            ->where('show_user', 1);
        $this->apply_user_message_visibility($id_user, '');
        return (int) $this->db->where('is_read_user', 0)
            ->count_all_results();
    }

    /**
     * Marque comme lus les messages visibles dans l'espace utilisateur
     */
    public function mark_user_messages_as_read($id_user)
    {
        if ($this->has_message_user_status_table()) {
            $messages = $this->get_user_messages($id_user, 0, 10000);

            foreach ($messages as $message) {
                $this->save_message_user_status($id_user, $message->id_message, array('is_read' => 1));
            }

            return TRUE;
        }

        // Fallback sans table de statut : uniquement les messages personnels de cet user
        $this->db->where('show_user', 1)
            ->where('id_user', (int) $id_user)
            ->where('is_read_user', 0)
            ->update('message', array('is_read_user' => 1));

        return TRUE;
    }

    /**
     * Marque un message comme lu pour l'utilisateur connecte.
     */
    public function mark_single_message_read($id_user, $id_message)
    {
        $message = $this->get_message((int) $id_message);
        if (!$this->user_can_view_message($id_user, $message)) {
            return FALSE;
        }

        if ($this->has_message_user_status_table()) {
            return $this->save_message_user_status($id_user, $id_message, array('is_read' => 1));
        }

        $this->db->where('id_message', (int) $id_message)
            ->update('message', array('is_read_user' => 1));

        return $this->db->affected_rows() >= 0;
    }

    /**
     * Nombre de messages admin (annonces globales).
     */
    public function count_admin_messages()
    {
        return (int) $this->db->from('message')
            ->where('show_admin', 1)
            ->count_all_results();
    }

    /**
     * Messages admin envoyes depuis le debut du mois en cours.
     */
    public function count_admin_messages_this_month()
    {
        return (int) $this->db->from('message')
            ->where('show_admin', 1)
            ->where('date_envoi >=', date('Y-m-01 00:00:00'))
            ->count_all_results();
    }

    /**
     * Destinataires estimes pour un message (1 si personnel, sinon tous les utilisateurs actifs).
     */
    public function get_message_recipients_count($message)
    {
        if (!empty($message->id_user)) {
            return 1;
        }

        return max(1, (int) $this->count_user());
    }

    /**
     * Taux de lecture estime pour un message (base sur is_read_user).
     */
    public function get_message_read_rate($message)
    {
        if (!isset($message->is_read_user)) {
            return 0;
        }

        return ((int) $message->is_read_user === 1) ? 100 : 0;
    }

    /**
     * Filtre les champs du formulaire message selon le schema reel de la table.
     */
    public function normalize_message_input($data, $for_update = FALSE)
    {
        $normalized = array();

        if (isset($data['libelle'])) {
            $normalized['libelle'] = trim((string) $data['libelle']);
        }

        if (isset($data['description'])) {
            $normalized['description'] = trim((string) $data['description']);
        }

        if (!$for_update) {
            $normalized['show_admin'] = 1;
            $normalized['show_user'] = (isset($data['show_user']) && (int) $data['show_user'] === 0) ? 0 : 1;
            $normalized['is_read_user'] = 0;
            // id_user : NULL pour diffusion globale, sinon l'ID de l'utilisateur ciblé
            $normalized['id_user'] = (isset($data['id_user']) && $data['id_user'] !== null && $data['id_user'] !== '' && $data['id_user'] !== 'all')
                ? (int) $data['id_user']
                : NULL;
            $normalized['date_envoi'] = date('Y-m-d H:i:s');
        } else {
            if (isset($data['show_user'])) {
                $normalized['show_user'] = ((int) $data['show_user'] === 1) ? 1 : 0;
            }
        }

        return $normalized;
    }

    /**
     * Marque un message comme lu (appel AJAX depuis messages.php).
     * @param int $id_message
     * @param int $id_user
     * @return bool
     */
    public function mark_message_read($id_message, $id_user)
    {
        $message = $this->get_message((int) $id_message);
        if (!$message) {
            return FALSE;
        }
        // Vérifier que l'utilisateur a accès à ce message
        $is_personal = !empty($message->id_user);
        $can_access = $is_personal
            ? ((int) $message->id_user === (int) $id_user)
            : ((int) $message->show_admin === 1);

        if (!$can_access) {
            return FALSE;
        }

        if ($this->has_message_user_status_table()) {
            return $this->save_message_user_status($id_user, $id_message, array('is_read' => 1));
        }

        $this->db->where('id_message', (int) $id_message)
            ->update('message', array('is_read_user' => 1));

        return ($this->db->affected_rows() >= 0) ? TRUE : FALSE;
    }

    /**
     * Bascule l'état archive/désarchive d'un message (appel AJAX).
     * @param int $id_message
     * @param int $id_user
     * @return bool (true = archivé, false = désarchivé)
     */
    public function toggle_message_archive($id_message, $id_user)
    {
        $message = $this->get_message((int) $id_message);
        if (!$this->user_can_view_message($id_user, $message)) {
            return FALSE;
        }

        if ($this->has_message_user_status_table()) {
            $status = $this->get_message_user_status($id_user, $id_message);
            $current = $status ? (int) $status->is_archived : 0;
            $nouvel_etat = $current ? 0 : 1;

            $this->save_message_user_status($id_user, $id_message, array(
                'is_archived' => $nouvel_etat,
                'is_read' => 1,
            ));

            return (bool) $nouvel_etat;
        }

        // Fallback sans table de statut : OK uniquement pour un message ciblé (1 destinataire)
        if ((int) $message->id_user <= 0) {
            return FALSE;
        }

        $nouvel_etat = !empty($message->is_archived) ? 0 : 1;
        $this->db->where('id_message', (int) $id_message)
            ->where('id_user', (int) $id_user)
            ->update('message', array('is_archived' => $nouvel_etat));

        return (bool) $nouvel_etat;
    }

    /**
     * Soft-delete d'un message côté utilisateur.
     * @param int $id_message
     * @param int $id_user
     * @return bool
     */
    public function delete_user_message($id_message, $id_user)
    {
        $message = $this->get_message((int) $id_message);
        if (!$this->user_can_view_message($id_user, $message)) {
            return FALSE;
        }

        if ($this->has_message_user_status_table()) {
            return (bool) $this->save_message_user_status($id_user, $id_message, array(
                'is_deleted' => 1,
                'is_read' => 1,
            ));
        }

        // Fallback : suppression soft uniquement sur message ciblé de cet utilisateur
        if ((int) $message->id_user !== (int) $id_user) {
            return FALSE;
        }

        $this->db->where('id_message', (int) $id_message)
            ->where('id_user', (int) $id_user)
            ->update('message', array('is_deleted' => 1, 'is_read_user' => 1));

        return ($this->db->affected_rows() >= 0) ? TRUE : FALSE;
    }

    /**
     * Nom lisible du destinataire d'un message (pour l'affichage admin)
     */
    public function get_message_recipient_label($message)
    {
        if (empty($message->id_user)) {
            return 'Tous les utilisateurs';
        }
        $user = $this->db->select('nom, prenom')
                          ->where('id_user', $message->id_user)
                          ->get('user')
                          ->row();
        return $user ? trim($user->prenom . ' ' . $user->nom) : 'Utilisateur inconnu';
    }

    /**
     * Récupère tous les utilisateurs actifs pour le sélecteur de destinataire
     */
    public function get_all_users_list()
    {
        return $this->db->select('id_user, nom, prenom, email')
            ->from('user')
            ->where('is_deleted', 0)
            ->where('etat', 1)
            ->order_by('nom', 'ASC')
            ->order_by('prenom', 'ASC')
            ->get()
            ->result();
    }

    /**
     * Verifie qu'un utilisateur peut consulter un message.
     * Ciblé : uniquement le destinataire. Global : tous (id_user vide).
     */
    public function user_can_view_message($id_user, $message)
    {
        if (!$message || (int) $message->show_user !== 1) {
            return FALSE;
        }

        if (!empty($message->is_deleted) && (int) $message->is_deleted === 1) {
            return FALSE;
        }

        $owner = isset($message->id_user) ? (int) $message->id_user : 0;
        if ($owner > 0) {
            return $owner === (int) $id_user;
        }

        return (int) $message->show_admin === 1;
    }

}
