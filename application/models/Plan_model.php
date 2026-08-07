<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Plan_model extends CI_Model
{
    public $table_name = "subscription_plans";

    public function __construct()
    {
        parent::__construct();
    }

    private function table_exists()
    {
        return $this->db->table_exists($this->table_name);
    }

    public function get_active_plans()
    {
        if (!$this->table_exists()) return array();
        $this->db->where("statut", 1);
        $query = $this->db->get($this->table_name);
        return $query->result();
    }

    public function get_plan_by_id($id_plan)
    {
        if (!$this->table_exists()) return null;
        $this->db->where("id_plan", $id_plan);
        $query = $this->db->get($this->table_name);
        return $query->row();
    }

    public function get_plan_by_stripe_price_id($stripe_price_id)
    {
        if (!$this->table_exists()) return null;
        $this->db->where("stripe_price_id", $stripe_price_id);
        $query = $this->db->get($this->table_name);
        return $query->row();
    }

    public function get_all_plans()
    {
        if (!$this->table_exists()) return array();
        $query = $this->db->get($this->table_name);
        return $query->result();
    }

    public function add_plan($data)
    {
        if (!$this->table_exists()) return false;
        $this->db->insert($this->table_name, $data);
        return $this->db->insert_id();
    }

    public function update_plan($id_plan, $data)
    {
        if (!$this->table_exists()) return false;
        $this->db->where("id_plan", $id_plan);
        return $this->db->update($this->table_name, $data);
    }

    public function get_annual_plan()
    {
        if (!$this->table_exists()) return null;
        $this->db->where("statut", 1);
        $this->db->group_start();
        $this->db->where("duree_mois >=", 12);
        $this->db->or_like("nom_plan", "Annuel");
        $this->db->group_end();
        $this->db->order_by("id_plan", "ASC");
        $query = $this->db->get($this->table_name, 1);
        return $query->row();
    }
}
