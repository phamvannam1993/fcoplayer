<?php

class MTicket extends CI_Model {
    protected $table;

    function __construct() {
        parent::__construct();
        $this->table = "tickets";
    }

    public function insert($data = []) {
        try {
            $data["created_at"] = date('Y-m-d H:i:s');
            $data["updated_at"] = date('Y-m-d H:i:s');
            $this->db->insert($this->table, $data);
            return $this->db->insert_id();
        } catch(Exception $ex) {
            return true;
        }
    }

    function update($id, $data = []) {
        $data["updated_at"] = date('Y-m-d H:i:s');
        $this->db->where(["id" => $id])->update($this->table, $data);
    }

    public function delete($id) {
        return $this->db->where(["id" => $id])->delete($this->table);
    }

    public function deleteAll() {
        return $this->db->where('1=1')->delete($this->table);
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
        if(isset($params["zalo"])) {
            $query = $query->where(["zalo" => $params["zalo"]]);
        }
        $query->from($this->table);
        return  $query->get()->row();
    }
    
    public function get($params = []) {
        $this->db->select('*');
        $this->db->from($this->table);
        if(isset($params["limit"]) && isset($params["start"]))  {
            $this->db->limit($params["limit"], $params["start"]);
        }
        $this->db->order_by('id', 'DESC');
        return $this->db->get()->result_array();
    }
    public function list($where,$params = []) {
        $this->db->select('*');
        $this->db->from($this->table);
        $this->db->where($where);
        if(isset($params["limit"]) && isset($params["start"]))  {
            $this->db->limit($params["limit"], $params["start"]);
        }
        $this->db->order_by('id', 'DESC');
        return $this->db->get()->result_array();
    }
}
