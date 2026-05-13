<?php

class MTraits extends CI_Model {
    protected $table;

    function __construct() {
        parent::__construct();
        $this->table = "traits";
    }

    public function insert($data = []) {
        $data["created_at"] = date('Y-m-d H:i:s');
        $data["updated_at"] = date('Y-m-d H:i:s');
        $this->db->insert($this->table, $data);
        return $this->db->insert_id();
    }

    function update($id, $data = []) {
        $data["updated_at"] = date('Y-m-d H:i:s');
        $this->db->where(["id" => $id])->update($this->table, $data);
    }

    public function getMaxTraitId() {
        $query = $this->db->select_max('traits_id')
                          ->from($this->table)
                          ->get();
    
        $result = $query->row();
        return $result->traits_id ?? null;
    }

    public function delete($id) {
        return $this->db->where(["id" => $id])->delete($this->table);
    }

    public function getOneByID($id) {
        $this->db->select('*')->where(["id" => $id]);
        $this->db->from($this->table);
        return $this->db->get()->row();
    }

    public function getOneBy($params = []) {
        $query = $this->db->select('*');
        if(isset($params["id"])) {
            $query = $query->where(["id" => $params["id"]]);
        }
        if(isset($params["name"])) {
            $query = $query->where(["name" => $params["name"]]);
        }
        if(isset($params["traits_id"])) {
            $query = $query->where(["traits_id" => $params["traits_id"]]);
        }
        $query->from($this->table);
        return  $query->get()->row();
    }
    
    public function count_all()
    {
        return $this->db->count_all($this->table);
    }

    public function get($params = []) {
        $this->db->select('*');
        $this->db->from($this->table);
        if(isset($params["limit"]) && isset($params["start"]))  {
            $this->db->limit($params["limit"], $params["start"]);
        }
        $this->db->order_by('id', 'ASC');
        return $this->db->get()->result_array();
    }
}
