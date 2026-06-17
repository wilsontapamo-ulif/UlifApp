<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Plan_model extends CI_Model
{
    public $table_name = "subscription_plans";

    public function __construct()
    {
        parent::__construct();
    }

    public function get_active_plans()
    {
        $this->db->where("statut", 1);
        $query = $this->db->get($this->table_name);
        return $query->result();
    }

    public function get_plan_by_id($id_plan)
    {
        $this->db->where("id_plan", $id_plan);
        $query = $this->db->get($this->table_name);
        return $query->row();
    }

    public function get_plan_by_stripe_price_id($stripe_price_id)
    {
        $this->db->where("stripe_price_id", $stripe_price_id);
        $query = $this->db->get($this->table_name);
        return $query->row();
    }

    public function get_all_plans()
    {
        $query = $this->db->get($this->table_name);
        return $query->result();
    }

    public function add_plan($data)
    {
        $this->db->insert($this->table_name, $data);
        return $this->db->insert_id();
    }

    public function update_plan($id_plan, $data)
    {
        $this->db->where("id_plan", $id_plan);
        return $this->db->update($this->table_name, $data);
    }
}
