<?php

class MTeamColor extends CI_Model {
    protected $table;

    function __construct() {
        parent::__construct();
        $this->table = "team_color";
    }

    public function insert($data = []) {
        $data["created_at"] = date('Y-m-d H:i:s');
        $data["updated_at"] = date('Y-m-d H:i:s');
        $this->db->insert($this->table, $data);
        return $this->db->insert_id();
    }

    function update($id, $data = []) {
        $data["updated_at"] = date('Y-m-d H:i:s');
        $this->db->where(["team_color_id" => $id])->update($this->table, $data);
    }

    public function delete($id) {
        return $this->db->where(["team_color_id" => $id])->delete($this->table);
    }

    public function getList($params = []) {
        $this->db->select('*');
        $this->db->from($this->table);
        if(isset($params["status"])) {
            $this->db->where(["status" => $params["status"]]);
        }
        if(isset($params["limit"]) && isset($params["start"]))  {
            $this->db->limit($params["limit"], $params["start"]);
        }
        $this->db->order_by('team_color_id', 'ASC');
        return $this->db->get()->result_array();
    }

    public function getOneByID($id) {
        $this->db->select('*')->where(["team_color_id" => $id]);
        $this->db->from($this->table);
        return $this->db->get()->row();
    }

    public function getOneBy($params = []) {
        $query = $this->db->select('*');
        if(isset($params["id"])) {
            $query = $query->where(["team_color_id" => $params["id"]]);
        }
        if(isset($params["name"])) {
            $query = $query->where(["team_name" => $params["name"]]);
        }
        $query->from($this->table);
        return  $query->get()->row();
    }
    
    public function get($params = [])
    {
        $this->db->select('
            tc.team_color_id,
            tc.team_name,
            tc.min_players,
            tc.created_at,
            GROUP_CONCAT(p.player_name SEPARATOR ", ") as players
        ');
        $this->db->from('team_color tc');
        $this->db->join('team_color_player tcp', 'tcp.team_color_id = tc.team_color_id', 'left');
        $this->db->join('player p', 'p.player_id = tcp.player_id', 'left');
    
        if (isset($params['search'])) {
            $this->db->like('tc.team_name', $params['search']);
        }
    
        $this->db->group_by('tc.team_color_id');
        $this->db->order_by('tc.team_color_id', 'DESC');
    
        return $this->db->get()->result_array();
    }    

    public function getCount($params = []) {
        $this->db->select('count(*) as total');
        $this->db->from($this->table);
        if(isset($params["search"]) && !empty($params["search"])) {
            $this->db->like('team_name', $params["search"]);
        }
        return $this->db->get()->result_array()[0]["total"];
    }

    public function count_all()
    {
        return $this->db->count_all($this->table);
    }
}
