<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class User_squad_model extends CI_Model {

    public function insert($data)
    {
        $this->db->insert('user_squads', $data);
        return $this->db->insert_id();
    }

    public function update($id, $data)
    {
        return $this->db->where('id', $id)->update('user_squads', $data);
    }

    public function get_hero_by_hash($squad_hash, $limit = 10)
    {
        return $this->db
            ->where('squad_hash', $squad_hash)
            ->where('is_hero_content', 1)
            ->order_by('id', 'DESC')
            ->limit($limit)
            ->get('user_squads')
            ->result();
    }
}