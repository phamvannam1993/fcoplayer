<?php
class Master_squad_model extends CI_Model {

    public function get_by_hash($hash)
    {
        return $this->db
            ->where("squad_hash",$hash)
            ->get("master_squads")
            ->row();
    }

    public function insert($data)
    {
        $this->db->insert("master_squads",$data);
        return $this->db->insert_id();
    }

}