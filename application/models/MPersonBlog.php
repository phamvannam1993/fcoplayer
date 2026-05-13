<?php

class MPersonBlog extends CI_Model {
    protected $table;

    function __construct() {
        parent::__construct();
        $this->table = "person_tournaments";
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
        $query = $this->db->select('*');
        if(isset($params["id"])) {
            $query = $query->where(["id" => $params["id"]]);
        }
        if(isset($params["person_name"])) {
            $query = $query->where(["person_name" => $params["person_name"]]);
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
        $query->order_by('id', 'DESC');
        $query->from($this->table);
        return  $query->get()->row();
    }
    
    public function get($params = []) {
        $this->db->select('*');
        $this->db->from($this->table);
        if(isset($params["limit"]) && isset($params["offset"]))  {
            $this->db->limit($params["limit"], $params["offset"]);
        }
        if(isset($params["name"])) {
            $this->db->where(["name" => $params["name"]]);
        }
        if(isset($params["q"]) && !empty($params["q"])) {
            $this->db->like('person_name', $params["q"]);
        }
        $this->db->order_by('person_id', 'ASC');
        return $this->db->get()->result_array();
    }

    public function getList($params = []) {
        $this->db->select('*');
        $this->db->from($this->table);
        if(isset($params["limit"]) && isset($params["offset"]))  {
            $this->db->limit($params["limit"], $params["offset"]);
        }
        $this->db->order_by('id', 'DESC');
        return $this->db->get()->result_array();
    }

    public function getCount($params = []) {
        $this->db->select('count(*) as total');
        $this->db->from($this->table);
        $this->db->join('person_info', 'person_info.person_id = persons.person_id');
        if(isset($params["class"])) {
            $this->db->where_in('class_id', $params["class"]);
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
            1438 => 'Huyền thoại',
            1439 => 'Siêu sao',
            1440 => 'Ngôi sao',
            1441 => 'Nổi tiếng',
            1442 => 'Bình thường'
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

    public function count_all()
    {
        return $this->db->count_all($this->table);
    }

    public function get_data($limit, $offset)
    {
        return $this->db->limit($limit, $offset)->get($this->table)->result();
    }

    public static function getPosition($name)
    {
        $listPosition = [
            [
                "name" => "Tiền đạo",
                "positions" => ["ST", "CF", "LF", "RF"]
            ],
            [
                "name" => "Tiền vệ",
                "positions" => ["CAM", "CM", "CDM", "LM", "RM"]
            ],
            [
                "name" => "Tiền đạo cánh",
                "positions" => ["LW", "RW"]
            ],
            [
                "name" => "Hậu vệ",
                "positions" => ["CB", "RB", "LB", "RWB", "LWB", "SW"]
            ],
            [
                "name" => "Thủ môn",
                "positions" => ["GK"]
            ],
        ];
        foreach ($listPosition as $positionGroup) {
            if (in_array($name, $positionGroup['positions'])) {
                return $positionGroup['name'];
            }
        }

        return "";
    }

    public static function positionList() {
        $listPosition = [
            ["id" => 1421, "name" => "ST"],
            ["id" => 1422, "name" => "CF"],
            ["id" => 1423, "name" => "LW"],
            ["id" => 1424, "name" => "RW"],
            ["id" => 1425, "name" => "CM"],
            ["id" => 1426, "name" => "CAM"],
            ["id" => 1427, "name" => "CDM"],
            ["id" => 1428, "name" => "LM"],
            ["id" => 1429, "name" => "RM"],
            ["id" => 1430, "name" => "CB"],
            ["id" => 1431, "name" => "RB"],
            ["id" => 1432, "name" => "LB"],
            ["id" => 1433, "name" => "RWB"],
            ["id" => 1434, "name" => "LWB"],
            ["id" => 1420, "name" => "GK"],
            ["id" => 1496, "name" => "LF"],
            ["id" => 1497, "name" => "RF"],
            ["id" => 1498, "name" => "SW"],
        ];
        return $listPosition;
    }
}
