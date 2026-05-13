<?php

class MCategory extends CI_Model {
    protected $table;

    function __construct() {
        parent::__construct();
        $this->table = "categories";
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

    public function delete($id) {
        return $this->db->where(["id" => $id])->delete($this->table);
    }

    public function getOneByID($id) {
        $this->db->select('*')->where(["id" => $id]);
        $this->db->from($this->table);
        return $this->db->get()->row();
    }

    public function getOneBy($params = []) {
        $this->db->select('*');
        if(isset($params["slug"]))  {
            $this->db->where("slug", $params["slug"]);
        }
        $this->db->from($this->table);
        return $this->db->get()->row();
    }

    public function get($params = []) {
        $this->db->select('*');
        $this->db->from($this->table);
        if(isset($params["limit"]) && isset($params["start"]))  {
            $this->db->limit($params["limit"], $params["start"]);
        }
        if(isset($params["person_id"]))  {
            $this->db->where("person_id", $params["person_id"]);
        }
        if(isset($params["item_id"]))  {
            $this->db->where("item_id", $params["item_id"]);
        }
        if(isset($params["item_type"]))  {
            $this->db->where("item_type", $params["item_type"]);
        }
        $this->db->order_by('id', 'ASC');
        return $this->db->get()->result_array();
    }
}
