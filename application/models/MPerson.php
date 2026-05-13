<?php

class MPerson extends CI_Model {
    protected $table;

    function __construct() {
        parent::__construct();
        $this->table = "persons";
    }

    public function insert($data = []) {
        $data["created_at"] = date('Y-m-d H:i:s');
        $data["updated_at"] = date('Y-m-d H:i:s');
        $this->db->insert($this->table, $data);
        return $this->db->insert_id();
    }

    function update($id, $data = []) {
        $data["updated_at"] = date('Y-m-d H:i:s');
        $this->db->where(["person_id" => $id])->update($this->table, $data);
    }

    function updateWhere($name, $data = []) {
        $data["updated_at"] = date('Y-m-d H:i:s');
        $this->db->where(["name" => $name])->update($this->table, $data);
    }

    public function delete($id) {
        return $this->db->where(["id" => $id])->delete($this->table);
    }

    public function getOneByID($id) {
        $this->db->select('*')->where(["id" => $id]);
        $this->db->from($this->table);
        return $this->db->get()->row();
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
        if(isset($params["slug"])) {
            $query = $query->where(["slug" => $params["slug"]]);
        }
        if(isset($params["class_id"])) {
            $query = $query->where(["class_id" => $params["class_id"]]);
        }
        $query->order_by('person_id', 'ASC');
        $query->from($this->table);
        if($type == 'row') {
            return  $query->get()->row();
        } else {
            return  $query->get()->result_array();
        }
    }
    
    public function get($params = [], $field = '') {
        if(!empty($field)) {
            $this->db->select($field);
        } else {
            $this->db->select('*');
        }
        $this->db->from($this->table);
        if(isset($params["limit"]) && isset($params["offset"]))  {
            $this->db->limit($params["limit"], $params["offset"]);
        }
        if(isset($params["name"])) {
            $this->db->where(["name" => $params["name"]]);
        }
        if(isset($params["class_ids"])) {
            $this->db->where_in('class_id', $params["class_ids"]);
        }
        if(isset($params["class_id"])) {
            $this->db->where('class_id', $params["class_id"]);
        }
        if(isset($params["person_ids"])) {
            $this->db->where_in("person_id", $params["person_ids"]);
        }
        if (isset($params["search"]) && !empty($params["search"])) {
            $this->db->group_start()
                     ->like('name', $params["search"])
                     ->or_like('name_sort', $params["search"])
                     ->group_end();
        }
        // $this->db->order_by('slug', 'ASC');
        return $this->db->get()->result_array();
    }

    public function getList($params = []) {
        $this->db->select('persons.*');
        $this->db->from($this->table);
        // $this->db->join('person_info', 'person_info.person_id = persons.person_id');
        // if(isset($params["class"])) {
        //     $this->db->where_in('class_id', $params["class"]);
        // }
        // if(isset($params["pos"]) && !empty($params["pos"])) {
        //     $this->db->where_in('person_info.pos_id', $params["pos"]);
        // }
        // if(isset($params["limit"]) && isset($params["start"]))  {
        //     $this->db->limit($params["limit"], $params["start"]);
        // }
        // if(isset($params["l_foot"]) && !empty($params["l_foot"])) {
        //     $this->db->where('person_info.l_foot', $params["l_foot"]);
        // }
        // if(isset($params["skill"]) && !empty($params["skill"])) {
        //     $this->db->where('person_info.skill', $params["skill"]);
        // }
        // if(isset($params["wr_att"]) && !empty($params["wr_att"])) {
        //     $this->db->where('person_info.wr_att_id', $params["wr_att"]);
        // }
        // if(isset($params["wr_def"]) && !empty($params["wr_def"])) {
        //     $this->db->where('person_info.wr_def_id', $params["wr_def"]);
        // }
        // if(isset($params["r_foot"]) && !empty($params["r_foot"])) {
        //     $this->db->where('person_info.r_foot', $params["r_foot"]);
        // }
        // if(isset($params["height_min"]) && !empty($params["height_min"])) {
        //     $this->db->where('person_info.height >=', $params["height_min"]);
        // }
        // if(isset($params["height_max"]) && !empty($params["height_max"])) {
        //     $this->db->where('person_info.height <=', $params["height_max"]);
        // }
        // if(isset($params["weight_min"]) && !empty($params["weight_min"])) {
        //     $this->db->where('person_info.weight >=', $params["weight_min"]);
        // }
        // if(isset($params["weight_max"]) && !empty($params["weight_max"])) {
        //     $this->db->where('person_info.weight >=', $params["weight_max"]);
        // }
        // if(isset($params["ovr_min"]) && !empty($params["ovr_min"])) {
        //     $this->db->where('persons.ovr >=', $params["ovr_min"]);
        // }
        // if(isset($params["ovr_max"]) && !empty($params["ovr_max"])) {
        //     $this->db->where('persons.ovr <=', $params["ovr_max"]);
        // }
        // if(isset($params["price_min"]) && !empty($params["price_min"])) {
        //     $this->db->where('persons.price_vn >=', $params["price_min"]*1000);
        // }
        // if(isset($params["price_max"]) && !empty($params["price_max"])) {
        //     $this->db->where('persons.price_vn <=', $params["price_max"]*1000);
        // }
        // if(isset($params["build"]) && !empty($params["build"])) {
        //     $this->db->where('person_info.build_id >=', $params["build"]);
        // }
        if(isset($params["q"]) && !empty($params["q"])) {
            $this->db->like('persons.name', $params["q"]);
        }
        // if(isset($params["fame"]) && !empty($params["fame"])) {
        //     $this->db->where('person_info.fame_id >=', $params["fame"]);
        // }
        // if(isset($params["age_min"]) && !empty($params["age_min"])) {
        //     $yearCurrent = date('Y');
        //     $year = $yearCurrent - $params["age_min"];
        //     $this->db->where('persons.bt_year >=', $year);
        // }
        // if(isset($params["age_max"]) && !empty($params["age_max"])) {
        //     $yearCurrent = date('Y');
        //     $year = $yearCurrent - $params["age_max"];
        //     $this->db->where('persons.bt_year <=', $year);
        // }
        // if(isset($params["birthyear"]) && !empty($params["birthyear"])) {
        //     $this->db->where('persons.bt_year',  $params["birthyear"]);
        // }
        if(isset($params["limit"]) && isset($params["offset"]))  {
            $this->db->limit($params["limit"], $params["offset"]);
        }
        $this->db->where('persons.is_updated', 0);
        // $this->db->order_by('persons.ovr', 'DESC');
        return $this->db->get()->result_array();
    }

    public function getCount($params = []) {
        $this->db->select('count(*) as total');
        $this->db->from($this->table);
        $this->db->join('person_info', 'person_info.person_id = persons.person_id');
        if(isset($params["class"])) {
            $this->db->where_in('class_id', $params["class"]);
        }
        if(isset($params["class_id"])) {
            $this->db->where('class_id', $params["class_id"]);
        }
        if(isset($params["club_id"])) {
            $this->db->where('persons.club_id', $params["club_id"]);
            $this->db->or_where('nation_id', $params["club_id"]);
        }
        if(isset($params["pos"]) && !empty($params["pos"])) {
            $this->db->where_in('person_info.pos_id', $params["pos"]);
        }
        if(isset($params["limit"]) && isset($params["start"]))  {
            $this->db->limit($params["limit"], $params["start"]);
        }
        if(isset($params["l_foot"]) && !empty($params["l_foot"])) {
            $this->db->where('person_info.l_foot', $params["l_foot"]);
        }
        if(isset($params["skill"]) && !empty($params["skill"])) {
            $this->db->where('person_info.skill', $params["skill"]);
        }
        if(isset($params["wr_att"]) && !empty($params["wr_att"])) {
            $this->db->where('person_info.wr_att_id', $params["wr_att"]);
        }
        if(isset($params["wr_def"]) && !empty($params["wr_def"])) {
            $this->db->where('person_info.wr_def_id', $params["wr_def"]);
        }
        if(isset($params["r_foot"]) && !empty($params["r_foot"])) {
            $this->db->where('person_info.r_foot', $params["r_foot"]);
        }
        if(isset($params["height_min"]) && !empty($params["height_min"])) {
            $this->db->where('person_info.height >=', $params["height_min"]);
        }
        if(isset($params["height_max"]) && !empty($params["height_max"])) {
            $this->db->where('person_info.height <=', $params["height_max"]);
        }
        if(isset($params["weight_min"]) && !empty($params["weight_min"])) {
            $this->db->where('person_info.weight >=', $params["weight_min"]);
        }
        if(isset($params["weight_max"]) && !empty($params["weight_max"])) {
            $this->db->where('person_info.weight >=', $params["weight_max"]);
        }
        if(isset($params["ovr_min"]) && !empty($params["ovr_min"])) {
            $this->db->where('persons.ovr >=', $params["ovr_min"]);
        }
        if(isset($params["ovr_max"]) && !empty($params["ovr_max"])) {
            $this->db->where('persons.ovr <=', $params["ovr_max"]);
        }
        if(isset($params["price_min"]) && !empty($params["price_min"])) {
            $this->db->where('persons.price_vn >=', $params["price_min"]*1000);
        }
        if(isset($params["price_max"]) && !empty($params["price_max"])) {
            $this->db->where('persons.price_vn <=', $params["price_max"]*1000);
        }
        if(isset($params["build"]) && !empty($params["build"])) {
            $this->db->where('person_info.build_id >=', $params["build"]);
        }
        if(isset($params["q"]) && !empty($params["q"])) {
            $this->db->like('persons.name', $params["q"]);
        }
        if(isset($params["fame"]) && !empty($params["fame"])) {
            $this->db->where('person_info.fame_id >=', $params["fame"]);
        }
        if(isset($params["age_min"]) && !empty($params["age_min"])) {
            $yearCurrent = date('Y');
            $year = $yearCurrent - $params["age_min"];
            $this->db->where('persons.bt_year >=', $year);
        }
        if(isset($params["age_max"]) && !empty($params["age_max"])) {
            $yearCurrent = date('Y');
            $year = $yearCurrent - $params["age_max"];
            $this->db->where('persons.bt_year <=', $year);
        }
        if(isset($params["birthyear"]) && !empty($params["birthyear"])) {
            $this->db->where('persons.bt_year',  $params["birthyear"]);
        }
        // $this->db->order_by('persons.ovr', 'DESC');
        return $this->db->get()->result_array()[0]["total"];
    }

    public function buildList() {
        return [
            1435 => 'Nhỏ',
            1436 => 'Trung bình',
            1437 => 'Sức khỏe'
        ];  
    }

    public function fameList() {
        return [
            1438 => 'H.Thoại',
            1439 => 'Siêu sao',
            1440 => 'Ngôi sao',
            1441 => 'Nổi tiếng',
            1442 => 'B.Thường'
        ];  
    }

    public function getNameBuild($id) {
        $data = $this->buildList();
        if(isset($data[$id])) {
            return $data[$id];
        }
        return "";
    }

    public function getNameFame($id) {
        $data = $this->fameList();
        if(isset($data[$id])) {
            return $data[$id];
        }
        return "";
    }

    public function count_by($params) {
        return $this->db->where($params)->count_all_results($this->table);
    }
}
