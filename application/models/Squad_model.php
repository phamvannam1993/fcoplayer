<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Squad_model extends CI_Model
{
    protected $table = 'squads';

    public function insert($data)
    {
        $data["created_at"] = date('Y-m-d H:i:s');
        $data["updated_at"] = date('Y-m-d H:i:s');
        $this->db->insert($this->table, $data);
        return $this->db->insert_id();
    }

    public function getOneByID($id) {
        $this->db->select('*')->where(["id" => $id]);
        $this->db->from($this->table);
        return $this->db->get()->row();
    }
    
    public function delete($id) {
        return $this->db->where(["id" => $id])->delete($this->table);
    }


    public function update($id, $data)
    {
        $data["updated_at"] = date('Y-m-d H:i:s');
        return $this->db->where('id', $id)->update($this->table, $data);
    }

    public function increase_view($id)
    {
        $this->db->set('view', 'view + 1', false);
        $this->db->where('id', $id);
        return $this->db->update($this->table);
    }

    public function increase_share($id) {
        $this->db->set('share_count', 'share_count + 1', false);
        $this->db->where('id', $id);
        return $this->db->update($this->table);
    }

    public function increase_like($id) {
        $this->db->set('like_count', 'like_count + 1', false);
        $this->db->where('id', $id);
        return $this->db->update($this->table);
    }

    public function getOneBy($params = []) {
        $query = $this->db->select('*');
        if(isset($params["id"])) {
            $query = $query->where(["id" => $params["id"]]);
        }
        if(isset($params["slug"])) {
            $query = $query->where(["slug" => $params["slug"]]);
        }
        if(isset($params["type"])) {
            $query = $query->where(["squad_type" => $params["type"]]);
        }
        if(isset($params["user_id"])) {
            $query = $query->where(["user_id" => $params["user_id"]]);
        }
        if(isset($params["squad_hash"])) {
            $query = $query->where(["squad_hash" => $params["squad_hash"]]);
        }
        $query->from($this->table);
        return  $query->get()->row();
    }

    public function getMaxUserId() {
        $query = $this->db->select_max('user_id')
                          ->from($this->table)
                          ->get();
    
        $result = $query->row();
        return $result->user_id ?? 1;
    }

    public function find($id)
    {
        return $this->db->where('id', $id)->get($this->table)->row_array();
    }

    public function get($params = []) {
        $this->db->select('*');
        $this->db->from($this->table);
        if(isset($params["status"])) {
            $this->db->where(["status" => $params["status"]]);
        }
        if(isset($params["limit"]) && isset($params["offset"]))  {
            $this->db->limit($params["limit"], $params["offset"]);
        }
        if(isset($params["formation"]) && !empty($params["formation"]))  {
            $this->db->where(["formation" => $params["formation"]]);
        }
        if (isset($params["q"]) && !empty($params["q"])) {
            $q = trim($params["q"]);
            $qPrice = str_replace('.', '', $q);
        
            $this->db->group_start();
            $this->db->like('title', $q);
        
            if (is_numeric($qPrice)) {
                $this->db->or_where('price', $qPrice);
            }
        
            $this->db->group_end();
        }
        if(isset($params["not_id"]) && !empty($params["not_id"]))  {
            $this->db->where('id !=', (int) $params['not_id']);
        }
        if (!empty($params["team_color"]) && is_array($params["team_color"])) {
            $this->db->group_start(); // mở ngoặc
        
            foreach ($params["team_color"] as $color) {
                $this->db->or_where("JSON_CONTAINS(team_color, " . $this->db->escape('"' . $color . '"') . ")", null, false);
            }
        
            $this->db->group_end(); // đóng ngoặc
        }
        if(isset($params["type"]) && $params["type"] == 2)  {
            $this->db->where('status', 1);
        }
        if(isset($params["type"]) && $params["type"] == 3)  { 
            $this->db->order_by('view', 'DESC');
        } else {
            $this->db->order_by('id', 'DESC');
        }
        return $this->db->get()->result_array();
    }

    public function getCount($params = []) {
        $this->db->select('count(*) as total');
        $this->db->from($this->table);
        if(isset($params["name"])) {
            $this->db->where(["name" => $params["name"]]);
        }
        if(isset($params["formation"]) && !empty($params["formation"]))  {
            $this->db->where(["formation" => $params["formation"]]);
        }
        if(isset($params["not_id"]) && !empty($params["not_id"]))  {
            $this->db->where('id !=', (int) $params['not_id']);
        }
        if(isset($params["type"]) && $params["type"] == 2)  {
            $this->db->where('status', 1);
        }
        if (!empty($params["team_color"]) && is_array($params["team_color"])) {
            $this->db->group_start(); // mở ngoặc
        
            foreach ($params["team_color"] as $color) {
                $this->db->or_where("JSON_CONTAINS(team_color, " . $this->db->escape('"' . $color . '"') . ")", null, false);
            }
        
            $this->db->group_end(); // đóng ngoặc
        }
        return $this->db->get()->result_array()[0]["total"];
    }

    public function getHeroContents($limit = 10)
    {
        return $this->db
            ->where('is_hero_content', 1)
            ->order_by('id', 'DESC')
            ->limit($limit)
            ->get($this->table)
            ->result_array();
    }
}