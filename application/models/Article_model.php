<?php defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * This class deals with all admin interactions with the application
 *
 * @package         AdminPackage
 * @category        Model
 * @author          @SteveDeSeed
 * @link            https://github.com/SteveDeSeed
 */
class Article_model extends CI_Model
{

    /**
     * @var $tabelName String The database name
     */
    public $table_name = "leçon";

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


    public function __construct()
    {
        parent::__construct();

    }


    /**
     * @param $id_user
     * @return object user
     */
    public function get_user($id_user=0)
    {
        $result = $this->db->select("*")
            ->where("id_user", $id_user)
            ->where("is_deleted", 0)
            ->get("user");

        $article = $result->row();

        if ($article) {
            return $article;
        }
        else
        {
            return false;
        }
    }

    /**
     * @param $id_user
     * @return object user
     */
    public function get_art($id_bien=0)
    {
        $result = $this->db->select("*")
            ->where("id_bien", $id_bien)
            ->where("is_deleted", 0)
            ->get($this->table_name);

        $article = $result->row();
        if ($article) {
            return $article;
        }
        else
        {
            return false;
        }
    }








}