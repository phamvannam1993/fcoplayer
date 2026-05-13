<?php

class MPersonInfo extends CI_Model {
    protected $table;

    function __construct() {
        parent::__construct();
        $this->table = "person_info";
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

    public function getOneByField($params = [], $field = 'class_id') {
        $query = $this->db->select($field);
        if(isset($params["id"])) {
            $query = $query->where(["id" => $params["id"]]);
        }
        if(isset($params["name"])) {
            $query = $query->where(["name" => $params["name"]]);
        }
        if(isset($params["person_id"])) {
            $query = $query->where(["person_id" => $params["person_id"]]);
        }
        $query->from($this->table);
        return  $query->get()->row();
    }

    public function getOneBy($params = [], $type = 'row') {
        $query = $this->db->select('*');
        if(isset($params["id"])) {
            $query = $query->where(["id" => $params["id"]]);
        }
        if(isset($params["name"])) {
            $query = $query->where(["name" => $params["name"]]);
        }
        if(isset($params["person_id"])) {
            $query = $query->where(["person_id" => $params["person_id"]]);
        }
        $query->from($this->table);
        if($type == 'row') {
            return  $query->get()->row();
        } else {
            return  $query->get()->result_array();
        }
    }
    
    public function get($params = []) {
        $this->db->select('*');
        $this->db->from($this->table);
        if(isset($params["limit"]) && isset($params["start"]))  {
            $this->db->limit($params["limit"], $params["start"]);
        }
        if(isset($params["name"])) {
            $this->db->where(["name" => $params["name"]]);
        }
        $this->db->order_by('id', 'DESC');
        return $this->db->get()->result_array();
    }
}
