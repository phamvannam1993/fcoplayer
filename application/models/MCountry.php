<?php

class MCountry extends CI_Model {
    protected $table;

    function __construct() {
        parent::__construct();
        $this->table = "countries";
    }

    public function insert($data = []) {
        $data["created_at"] = date('Y-m-d H:i:s');
        $data["updated_at"] = date('Y-m-d H:i:s');
        $this->db->insert($this->table, $data);
        return $this->db->insert_id();
    }

    public function getByIds($ids)
    {
        if (empty($ids)) {
            return [];
        }

        return $this->db
            ->where_in('country_id', $ids)
            ->get('countries')
            ->result();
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
        $query = $this->db->select('*');
        if(isset($params["id"])) {
            $query = $query->where(["id" => $params["id"]]);
        }
        if(isset($params["name"])) {
            $query = $query->where(["name" => $params["name"]]);
        }
        if(isset($params["country_id"])) {
            $query = $query->where(["country_id" => $params["country_id"]]);
        }
        if(isset($params["slug"])) {
            $query = $query->where(["slug" => $params["slug"]]);
        }
        $query->from($this->table);
        return  $query->get()->row();
    }
    
    public function get($params = []) {
        $this->db->select('*');
        $this->db->from($this->table);
        if(isset($params["limit"]) && isset($params["offset"]))  {
            $this->db->limit($params["limit"], $params["offset"]);
        }
        if(isset($params["q"]) && !empty($params["q"])) {
            $this->db->like('name', $params["q"]);
        }
        if(isset($params["search"]) && !empty($params["search"])) {
            $this->db->like('name', $params["search"]);
        }
        $this->db->order_by('id', 'ASC');
        return $this->db->get()->result_array();
    }


    public function count_all()
    {
        return $this->db->count_all($this->table);
    }

    public function getCount($params = []) {
        $this->db->select('count(*) as total');
        $this->db->from($this->table);
        if(isset($params["search"]) && !empty($params["search"])) {
            $this->db->like('name', $params["search"]);
        }
        return $this->db->get()->result_array()[0]["total"];
    }
}
