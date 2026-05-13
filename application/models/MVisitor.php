<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class MVisitor extends CI_Model {

    protected $table = 'website_visits';

    public function save_visit($data)
    {
        return $this->db->insert($this->table, $data);
    }

    public function count_all()
    {
        return $this->db->count_all($this->table);
    }

    public function count_today()
    {
        $this->db->where('DATE(visited_at)', date('Y-m-d'));
        return $this->db->count_all_results($this->table);
    }
}