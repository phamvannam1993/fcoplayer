<?php

class MPersonTournament extends CI_Model {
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

    public function getPersonDetail($personId)
    {
        return $this->db
            ->select('
                p.*,
                t.name AS tournament_name,
                t.slug AS tournament_slug,
                t.card AS tournament_card,
                t.tournament_id,
                c.name AS country_name
            ')
            ->from('person_tournaments p')
            ->join('tournaments t', 't.tournament_id = p.class_id', 'left')
            ->join('countries c', 'c.country_id = p.nation_id', 'left')
            ->where('p.person_id', $personId)
            ->get()
            ->row();
    }

    public function increase_used_by_person($person_id, $step = 1)
    {
        $now = date('Y-m-d H:i:s');

        $this->db->trans_start();

        $this->db->set('is_used', 'is_used + ' . (int)$step, FALSE);
        $this->db->set('updated_at', $now);
        $this->db->where('person_id', $person_id);
        $this->db->update($this->table);

        $this->db->trans_complete();

        return $this->db->trans_status();
    }

    function updateWhere($id, $data = []) {
        $data["updated_at"] = date('Y-m-d H:i:s');
        $this->db->where(["person_id" => $id])->update($this->table, $data);
    }

    public function delete($id) {
        return $this->db->where(["id" => $id])->delete($this->table);
    }

    public function deleteBy($person_id) {
        return $this->db->where(["person_id" => $person_id])->delete($this->table);
    }

    public function getOneByID($id, $result = 'ob') {
        $this->db->select('*')->where(["id" => $id]);
        $this->db->from($this->table);
        if($result == 'ob') {
            return $this->db->get()->row();
        } else {
            return $this->db->get()->row_array();
        }
    }

    public function getOneByClassId($class_id, $orderBy) { 
        $query = $this->db->select('id, ovr');
        $query = $query->where(["class_id" => $class_id]);
        $query->order_by('ovr', $orderBy);
        $query->from($this->table);
        return  $query->get()->row();
    }

    public function top_positions($class_id)
    {
        // Lấy dữ liệu từ DB
        $query = $this->db->select('position');
        $query->from($this->table);
        $query = $query->where(["class_id" => $class_id])->get();
        $result = $query->result_array();
        $countPositions = [];

        // Lặp qua từng dòng JSON
        foreach ($result as $row) {
            $data = json_decode($row['position'], true);
            if (is_array($data)) {
                foreach ($data as $pos => $val) {
                    
                    $countPositions[$pos] = isset($countPositions[$pos])
                        ? $countPositions[$pos] + 1
                        : 1;
                }
            }
        }
        // Sắp xếp giảm dần
        arsort($countPositions);
        // Lấy top 5
        $top5 = array_slice($countPositions, 0, 5, true);

        return $top5;
    }

    public function getOneBy($params = []) {
        $query = $this->db->select('*');
        if(isset($params["id"])) {
            $query = $query->where(["id" => $params["id"]]);
        }
        if(isset($params["person_name"])) {
            $query = $query->where(["person_name" => $params["person_name"]]);
        }
        if(isset($params["short_name"])) {
            $query = $query->where(["short_name" => $params["short_name"]]);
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
        $query->order_by('person_id', 'DESC');
        $query->from($this->table);
        return  $query->get()->row();
    }

    public function getMaxPersonId() {
        $query = $this->db->select_max('person_id')
                          ->from($this->table)
                          ->get();
    
        $result = $query->row();
        return $result->person_id ?? null;
    }

    public function getOneOvr($params = []) {
        $query = $this->db->select('id, ovr');
        if(isset($params["class_id"])) {
            $query = $query->where(["class_id" => $params["class_id"]]);
        }
        $query = $query->where("ovr > ", 0);
        $query->order_by('ovr', 'ASC');
        $query->from($this->table);
        return  $query->get()->row();
    }
    
    public function get($params = [], $field = '') {
        if(!empty($field)) {
            $fields = explode(',', $field);
            $prefixed = [];

            foreach ($fields as $f) {
                $f = trim($f);
                // Nếu không có dấu chấm (tức là chưa chỉ bảng)
                if (strpos($f, '.') === false && $f !== '*') {
                    $prefixed[] = $this->table . '.' . $f;
                } else {
                    $prefixed[] = $f;
                }
            }

            $this->db->select(implode(', ', $prefixed));
        } else {
            $this->db->select($this->table . '.*');
        }
        $params = $this->convertParams($params);
        $this->db->from($this->table);
        $this->db->join('tournaments', 'tournaments.tournament_id = ' . $this->table . '.class_id'); 
        $this->db->where('tournaments.status', 1);
        if(isset($params["limit"]) && isset($params["offset"]))  {
            $this->db->limit($params["limit"], $params["offset"]);
        }
     
        if(isset($params["name"])) {
            $this->db->where(["person_name" => $params["name"]]);
        }
        if(isset($params["foot"]) && !empty($params["foot"])) {
            $this->db->where(["foot" => $params["foot"]]);
        }
        
        if (isset($params["q"]) && !empty($params["q"])) {
            $this->db->group_start();
                $this->db->like('person_tournaments.person_name', $params["q"]);
                $this->db->or_like('person_tournaments.short_name', $params["q"]);
            $this->db->group_end();
        }
        if(isset($params["pos_ids"]) && !empty($params["pos_ids"])) {
            $this->db->where_in('pos_id', $params["pos_ids"]);
        }
        if(isset($params["class_ids"]) && !empty($params["class_ids"])) {
            $this->db->where_in('class_id', $params["class_ids"]);
        }
        if(isset($params["pos"]) && !empty($params["pos"])) {
            $this->db->where('pos_id', $params["pos"]);
        }
        if(isset($params["fame_id"]) && !empty($params["fame_id"])) {
            $this->db->where('fame_id', $params["fame_id"]);
        }
        if(isset($params["person_id"]) && !empty($params["person_id"])) {
            $this->db->where('person_id', $params["person_id"]);
        }
        if(isset($params["build_id"]) && !empty($params["build_id"])) {
            $this->db->where('build_id', $params["build_id"]);
        }
        if(isset($params["height_min"]) && !empty($params["height_min"])) {
            $this->db->where('height >=', $params["height_min"]);
        }
        if(isset($params["height_max"]) && !empty($params["height_max"])) {
            $this->db->where('height <=', $params["height_max"]);
        }
        if(isset($params["weight_min"]) && !empty($params["weight_min"])) {
            $this->db->where('weight >=', $params["weight_min"]);
        }
        if(isset($params["weight_max"]) && !empty($params["weight_max"])) {
            $this->db->where('weight <=', $params["weight_max"]);
        }
        if(isset($params["ovr_min"]) && !empty($params["ovr_min"])) {
            $this->db->where('ovr >=', $params["ovr_min"]);
        }
        if(isset($params["ovr_max"]) && !empty($params["ovr_max"])) {
            $this->db->where('ovr <=', $params["ovr_max"]);
        }
        if(isset($params["class_id"]) && !empty($params["class_id"])) {
            $this->db->where('class_id', $params["class_id"]);
        }
        if(isset($params['order_by'])) {
            $this->db->order_by($params['order_by'], 'DESC');
        } else {
            $this->db->order_by('ovr', 'DESC');
        }
        return $this->db->get()->result_array();
    }

    public function getFullData($params = [])
    {
       
         // 🔥 tạo cache key
        $key = 'person_search_' . md5(json_encode($params));

        // ✅ lấy từ cache
        $cached = $this->cache->get($key);
        if ($cached !== FALSE) {
            // return $cached;
        }

        $this->db->select("
            p.person_id,
            p.person_name,
            p.short_name,
            p.ovr,
            p.pos_id,
            p.class_id,
            p.pay,
            p.image_url,
    
            p.sprintspeed,
            p.acceleration,
            p.finishing,
            p.shotpower,
            p.longshots,
            p.positioning,
            p.volleys,
            p.penalties,
            p.shortpassing,
            p.vision,
            p.crossing,
            p.longpassing,
            p.freekickaccuracy,
            p.curve,
            p.dribbling,
            p.ballcontrol,
            p.agility,
            p.balance,
            p.reactions,
            p.marking,
            p.standingtackle,
            p.interceptions,
            p.headingaccuracy,
            p.slidingtackle,
            p.strength,
            p.stamina,
            p.aggression,
            p.jumping,
            p.composure,
            p.gkdiving,
            p.gkhandling,
            p.gkkicking,
            p.gkreflexes,
            p.gkpositioning,

            t.name as tournament_name,
            t.icon as tournament_image,
            c.name as country_name
        ");

        $this->db->from('person_tournaments p');

        // ✅ JOIN DB (thay JSON)
        $this->db->join('tournaments t', 't.tournament_id = p.class_id AND t.status = 1', 'LEFT');
        $this->db->join('countries c', 'c.nation_id = p.nation_id', 'LEFT');

        // =========================
        // FILTER
        // =========================

        if (!empty($params["q"])) {
            $this->db->group_start();
                $this->db->like('p.person_name', $params["q"]);
                $this->db->or_like('p.short_name', $params["q"]);
            $this->db->group_end();
        }
        if(isset($params['pos_ids']) && !empty($params['pos_ids'])) {
            $params['pos_ids'] = explode(',', $params['pos_ids']);
        }
        
        if (isset($params["pos_ids"]) && is_array($params["pos_ids"]) && !empty($params["pos_ids"])) {
            $validPos = [];
           
            foreach ($params["pos_ids"] as $pos) {
                $pos = trim($pos);
                if ($pos !== '') {
                    $validPos[] = $pos;
                }
            }
           
            if (!empty($validPos)) {
                $this->db->group_start();
                foreach ($validPos as $index => $pos) {
                    $escapedPos = $this->db->escape_str($pos);
                    if ($index === 0) {
                        $this->db->where("JSON_EXTRACT(position, '$.\"{$escapedPos}\"') IS NOT NULL", null, false);
                    } else {
                        $this->db->or_where("JSON_EXTRACT(position, '$.\"{$escapedPos}\"') IS NOT NULL", null, false);
                    }
                }
                $this->db->group_end();
            }
        }

        if (!empty($params["class_ids"])) {
            $this->db->where_in('p.class_id', $params["class_ids"]);
        }

        if (!empty($params["ovr_min"])) {
            $this->db->where('p.ovr >=', $params["ovr_min"]);
        }

        if (!empty($params["ovr_max"])) {
            $this->db->where('p.ovr <=', $params["ovr_max"]);
        }

        // =========================
        // SORT + LIMIT
        // =========================

        $this->db->order_by('p.ovr', 'DESC');

        if (!empty($params["limit"])) {
            $this->db->limit($params["limit"], $params["offset"] ?? 0);
        }

        $result = $this->db->get()->result_array();

        // =========================
        // 🔥 LƯU CACHE (60s)
        // =========================
        $this->cache->save($key, $result, 60);

        return $result;
    }

    public function getList($params = []) {
        $this->db->select('*');
        $this->db->from($this->table);
        if(isset($params["limit"]) && isset($params["offset"]))  {
            $this->db->limit($params["limit"], $params["offset"]);
        }
        if(isset($params["ids"]) && !empty($params["ids"])) {
            $this->db->where_in('person_id', $params["ids"]);
        }
        $this->db->order_by('id', 'DESC');
        return $this->db->get()->result_array();
    }

    public function getCount($params = []) {
        $params = $this->convertParams($params);
        $this->db->select('count(*) as total');
        $this->db->from($this->table);
        $this->db->join('tournaments', 'tournaments.tournament_id = ' . $this->table . '.class_id'); 
        $this->db->where('tournaments.status', 1);
        if(isset($params["name"])) {
            $this->db->where(["name" => $params["name"]]);
        }
        if(isset($params["q"]) && !empty($params["q"])) {
            $this->db->like('person_name', $params["q"]);
        }
        if(isset($params["foot"]) && !empty($params["foot"])) {
            $this->db->where(["foot" => $params["foot"]]);
        }
        if(isset($params["pos"]) && !empty($params["pos"])) {
            $this->db->where('pos_id', $params["pos"]);
        }
        if(isset($params["class_id"]) && !empty($params["class_id"])) {
            $this->db->where('class_id', $params["class_id"]);
        }
        
        if(isset($params["fame_id"]) && !empty($params["fame_id"])) {
            $this->db->where('fame_id', $params["fame_id"]);
        }
        if(isset($params["build_id"]) && !empty($params["build_id"])) {
            $this->db->where('build_id', $params["build_id"]);
        }
        if(isset($params["height_min"]) && !empty($params["height_min"])) {
            $this->db->where('height >=', $params["height_min"]);
        }
        if(isset($params["height_max"]) && !empty($params["height_max"])) {
            $this->db->where('height <=', $params["height_max"]);
        }
        if(isset($params["weight_min"]) && !empty($params["weight_min"])) {
            $this->db->where('weight >=', $params["weight_min"]);
        }
        if(isset($params["weight_max"]) && !empty($params["weight_max"])) {
            $this->db->where('weight <=', $params["weight_max"]);
        }
        if(isset($params["ovr_min"]) && !empty($params["ovr_min"])) {
            $this->db->where('ovr >=', $params["ovr_min"]);
        }
        if(isset($params["ovr_max"]) && !empty($params["ovr_max"])) {
            $this->db->where('ovr <=', $params["ovr_max"]);
        }
        if(isset($params["search"]) && !empty($params["search"])) {
            $this->db->where('search', 'like', '%'.$params["search"].'%');
        }
        return $this->db->get()->result_array()[0]["total"];
    }

    public function listCauthu($class_id, $limit = 3) {
        $this->db->select('short_name');
        $this->db->from('person_tournaments');
        $this->db->where('class_id', $class_id);
        $this->db->order_by('ovr', 'DESC');
        $this->db->limit($limit);
        return $this->db->get()->result_array();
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

    public function convertParams($params) {
        if(isset($params['ovr']) && $params['ovr'] > 0) {
            if($params['ovr'] == 1) {
                $params['ovr_min'] = 0;
                $params['ovr_max'] = 50;
            }
            if($params['ovr'] == 2) {
                $params['ovr_min'] = 51;
                $params['ovr_max'] = 70;
            }
            if($params['ovr'] == 3) {
                $params['ovr_min'] = 71;
                $params['ovr_max'] = 99;
            }
            if($params['ovr'] == 3) {
                $params['ovr_min'] = 100;
            }
        }

        if(isset($params['height']) && $params['height'] > 0) {
            if($params['height'] == 1) {
                $params['height_min'] = 0;
                $params['height_max'] = 170;
            }
            if($params['height'] == 2) {
                $params['height_min'] = 170;
                $params['height_max'] = 190;
            }
            if($params['height'] == 3) {
                $params['height_min'] = 190;
            }
        }

        if(isset($params['weight']) && $params['weight'] > 0) {
            if($params['weight'] == 1) {
                $params['weight_min'] = 0;
                $params['weight_max'] = 70;
            }
            if($params['weight'] == 2) {
                $params['weight_min'] = 70;
                $params['weight_max'] = 90;
            }
            if($params['weight'] == 3) {
                $params['weight_min'] = 90;
            }
        }
        return $params;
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

    public static function generateProductSchema(array $data): string
    {
        // helper defaults
        $now = new DateTimeImmutable('now');
        $defaultPriceValidUntil = $now->modify('+30 days')->format('Y-m-d');

        // normalize image to array
        $images = [];
        if (!empty($data['image'])) {
            if (is_array($data['image'])) $images = $data['image'];
            else $images = [(string)$data['image']];
        }

        // aggregateRating: if reviews array provided, compute avg
        $ratingValue = null;
        $ratingCount = 0;
        if (!empty($data['reviews']) && is_array($data['reviews'])) {
            $valid = array_filter($data['reviews'], 'is_numeric');
            $ratingCount = count($valid);
            if ($ratingCount > 0) {
                $ratingValue = array_sum($valid) / $ratingCount;
                // round to 2 decimals
                $ratingValue = round($ratingValue, 2);
            }
        } else {
            if (isset($data['ratingValue'])) $ratingValue = (float)$data['ratingValue'];
            if (isset($data['ratingCount'])) $ratingCount = (int)$data['ratingCount'];
        }

        // additionalProperty: convert associative to array of PropertyValue
        $additionalProperty = [];
        if (!empty($data['additionalProperty']) && is_array($data['additionalProperty'])) {
            foreach ($data['additionalProperty'] as $propName => $propValue) {
                $additionalProperty[] = [
                    "@type" => "PropertyValue",
                    "name" => (string)$propName,
                    "value" => $propValue === null ? "" : (string)$propValue
                ];
            }
        }

        // related products
        $isRelatedTo = [];
        if (!empty($data['related']) && is_array($data['related'])) {
            foreach ($data['related'] as $rel) {
                if (!empty($rel['name']) || !empty($rel['url'])) {
                    $isRelatedTo[] = array_filter([
                        "@type" => "Product",
                        "url" => isset($rel['url']) ? (string)$rel['url'] : null,
                        "identifier" => isset($rel['identifier']) ? (string)$rel['identifier'] : null,
                        "name" => isset($rel['name']) && isset($rel['season']) 
                                    ? $rel['name'] . " mùa " . $rel['season'] 
                                    : (isset($rel['name']) ? $rel['name'] : null),
                        "description" => isset($rel['name']) && isset($rel['season']) 
                                    ? "Thông tin chỉ số FO4 của " . $rel['name'] . " mùa " . $rel['season'] 
                                    : null,
                        "image" => !empty($rel['image']) ? [(string)$rel['image']] : null,
                        "sku" => isset($rel['sku']) ? (string)$rel['sku'] : null,
                        "brand" => [
                            "@type" => "Brand",
                            "name" => "FO4 Stats"
                        ],
                        "offers" => array_filter([
                            "@type" => "Offer",
                            "url" => isset($rel['url']) ? (string)$rel['url'] : null,
                            "priceCurrency" => "VND",
                            "price" => isset($rel['price']) ? (float)$rel['price'] : null,
                            "priceValidUntil" => isset($rel['priceValidUntil']) ? (string)$rel['priceValidUntil'] : null,
                            "availability" => "https://schema.org/InStock",
                            "itemCondition" => "https://schema.org/NewCondition",
                            "seller" => [
                                "@type" => "Organization",
                                "name" => isset($rel['seller']) ? (string)$rel['seller'] : "{{TÊN_WEBSITE}}"
                            ]
                        ]),
                        "aggregateRating" => array_filter([
                            "@type" => "AggregateRating",
                            "ratingValue" => isset($rel['ratingValue']) ? (float)$rel['ratingValue'] : null,
                            "bestRating" => 5,
                            "worstRating" => 1,
                            "ratingCount" => isset($rel['ratingCount']) ? (int)$rel['ratingCount'] : null,
                        ])
                    ]);
                }
            }
        }        

        // Build base schema array
        $schema = [
            "@context" => "https://schema.org",
            "@type" => "Product",
            "url" => $data['url'] ?? '',
            "identifier" => $data['identifier'] ?? '',
            "name" => $data['name'] ?? '',
            "description" => $data['description'] ?? '',
        ];

        if (!empty($images)) $schema['image'] = $images;
        if (!empty($data['sku'])) $schema['sku'] = (string)$data['sku'];

        // brand
        $schema['brand'] = [
            "@type" => "Brand",
            "name" => $data['brandName'] ?? 'FO4 Stats'
        ];

        // offers
        $offer = [
            "@type" => "Offer",
            "url" => $data['url'] ?? '',
            "priceCurrency" => $data['priceCurrency'] ?? 'VND',
            // price should be a number or string without quotes in JSON-LD; we'll keep numeric if possible
            "price" => isset($data['price']) ? (is_numeric($data['price']) ? (float)$data['price'] : (string)$data['price']) : 0,
            "priceValidUntil" => $data['priceValidUntil'] ?? $defaultPriceValidUntil,
            "availability" => $data['availability'] ?? "https://schema.org/InStock",
            "itemCondition" => $data['itemCondition'] ?? "https://schema.org/NewCondition",
            "seller" => [
                "@type" => "Organization",
                "name" => $data['sellerName'] ?? ($data['siteName'] ?? '')
            ]
        ];
        $schema['offers'] = $offer;

        if (!empty($additionalProperty)) $schema['additionalProperty'] = $additionalProperty;

        if ($ratingValue !== null && $ratingCount > 0) {
            $schema['aggregateRating'] = [
                "@type" => "AggregateRating",
                "ratingValue" => $ratingValue,
                "bestRating" => 5,
                "worstRating" => 1,
                "ratingCount" => $ratingCount
            ];
        }

        if (!empty($isRelatedTo)) $schema['isRelatedTo'] = $isRelatedTo;

        // JSON encode with unicode & slashes unescaped for readability
        $json = json_encode($schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT);

        // Return script tag
        return "<script type=\"application/ld+json\">\n" . $json . "\n</script>";
    }

    public function levelType1() {
        return [
            1 => 0,
            2 => 1,
            3 => 2,
            4 => 4,
            5 => 6,
            6 => 8,
            7 => 11,
            8 => 15,
            9 => 17,
            10 => 19,
            11 => 21,
            12 => 24,
            13 => 27,
        ];  
    }

    public function levelType2() {
        return [
            2 => 1,
            3 => 2,
            4 => 3,
            5 => 4,
        ];  
    }

    function generateBreadcrumbSchema($items) {
        $breadcrumbItems = [];
    
        foreach ($items as $index => $item) {
            $breadcrumbItems[] = [
                "@type"    => "ListItem",
                "position" => $index + 1,
                "name"     => $item["name"],
                "item"     => $item["url"]
            ];
        }
    
        $schema = [
            "@context" => "https://schema.org",
            "@type"    => "BreadcrumbList",
            "itemListElement" => $breadcrumbItems
        ];

        return json_encode($schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT);
    }
    

    function getScoreByPositionAndOVR($position, $ovr, $person_name, $muathe, $numIndex) {
        // Chuẩn hóa vị trí
        $position = strtoupper(trim($position));
    
        // Nhóm vị trí
        $fw = ['ST','CF','LW','RW','RS','LS'];
        $mf = ['CM','CAM','CDM','RM','LM'];
        $df = ['CB','RB','LB','LWB','RWB','SW'];
        $gk = ['GK'];
        $value1 = 0;
        $value2 = 0;
        $value3 = 0;
        // Xác định nhóm
        if (in_array($position, $fw)) {
            $group = 'FW';
            $value1 = $numIndex['chon_vi_tri'];
            $value2 = $numIndex['dut_diem'];
            $value3 = $numIndex['suc_manh'];
        } elseif (in_array($position, $mf)) {
            $group = 'MF';
            $value1 = $numIndex['chuyen_bong'];
            $value2 = $numIndex['chon_vi_tri'];
            $value3 = $numIndex['sut_xa'];
        } elseif (in_array($position, $df)) {
            $group = 'DF';
            $value1 = $numIndex['tat_bong'];
            $value2 = $numIndex['kem_nguoi'];
            $value3 = $numIndex['toc_do'];
        } elseif (in_array($position, $gk)) {
            $group = 'GK';
            $value1 = $numIndex['bat_bong'];
            $value2 = $numIndex['phan_xa'];
            $value3 = $numIndex['tm_vi_tri'];
        } else {
            return null; // vị trí không hợp lệ
        }
        // Bảng điểm
        $scoreTable = [
            'FW' => [
                [126,150,10],[123,125,9.5],[120,122,9],[117,119,8.5],[114,116,8],
                [111,113,7.5],[108,110,7],[105,107,6.5],[102,104,6],[99,101,5.5],
                [96,98,5],[93,95,4.5],[90,92,4],[87,89,3.5],[84,86,3],[0,83,2.5]
            ],
            'MF' => [
                [124,150,10],[120,123,9.5],[117,119,9],[114,116,8.5],[111,113,8],
                [108,110,7.5],[105,107,7],[102,104,6.5],[99,101,6],[96,98,5.5],
                [93,95,5],[89,92,4.5],[86,88,4],[83,85,3.5],[80,82,3],[0,79,2.5]
            ],
            'DF' => [
                [123,150,10],[120,122,9.5],[117,119,9],[114,116,8.5],[111,113,8],
                [108,110,7.5],[105,107,7],[102,104,6.5],[99,101,6],[96,98,5.5],
                [93,95,5],[90,92,4.5],[87,89,4],[84,86,3.5],[81,83,3],[0,80,2.5]
            ],
            'GK' => [
                [121,150,10],[119,120,9.5],[117,118,9],[115,116,8.5],[113,114,8],
                [111,112,7.5],[99,110,7],[90,98,6.5],[80,89,6],[70,79,5.5],[0,69,5]
            ]
        ];
        
        $commentTable = [ 
            'FW' => [
                [
                    'point' => 9,
                    'text' => 'Sát thủ thượng hạng: Sở hữu AI chạy chỗ cực khôn và khả năng dứt điểm thành bàn trong mọi tư thế.'
                ],
                [
                    'point' => 7.5,
                    'text' => 'Tiền đạo Meta: Dứt điểm sắc bén, thể chất ổn định, là lựa chọn hàng đầu cho các giải đấu Rank.'
                ],
                [
                    'point' => 6,
                    'text' => 'Tiền đạo tròn vai: Chạy chỗ ổn, dứt điểm tốt trong tư thế thuận lợi nhưng khó tự tạo đột biến.'
                ],
                [
                    'point' => 4.5,
                    'text' => 'Dự bị chiến lược: Chỉ số trung bình, phù hợp cho các tình huống thay người hoặc team color giá rẻ.'
                ],
                [
                    'point' => 0,
                    'text' => 'Hàng phôi/Cân lương: Chỉ số dứt điểm thấp, chủ yếu dùng để tối ưu lương hoặc làm phôi nâng cấp.'
                ]
            ],
            'MF' => [
                [
                    'point' => 9,
                    'text' => 'Ông chủ tuyến giữa: Khả năng điều tiết trận đấu hoàn hảo, những đường chuyền có độ chính xác tuyệt đối.'
                ],
                [
                    'point' => 7.5,
                    'text' => 'Nhạc trưởng đáng tin cậy: Giữ nhịp tốt, AI hỗ trợ tấn công và phòng ngự rất chủ động.'
                ],
                [
                    'point' => 6,
                    'text' => 'Tiền vệ cần mẫn: Chuyền ngắn tốt, tranh chấp ở mức khá, đáp ứng tốt yêu cầu chiến thuật cơ bản.'
                ],
                [
                    'point' => 4.5,
                    'text' => 'Phương án thay thế: Chỉ số chuyền và thể lực ở mức trung bình, dễ bị hụt hơi trước các hàng tiền vệ mạnh.'
                ],
                [
                    'point' => 0,
                    'text' => 'Tiền vệ sơ cấp: Chỉ số thấp, khả năng tranh chấp và thoát pressing hạn chế.'
                ]
            ],
            'DF' => [
                [
                    'point' => 9,
                    'text' => 'Lá chắn thép: AI phòng ngự cực đỉnh, tự động cắt bóng và gần như không thể bị vượt qua trong đấu tay đôi.'
                ],
                [
                    'point' => 7.5,
                    'text' => 'Hậu vệ Meta: Tốc độ tốt, tranh chấp mạnh mẽ, luôn có mặt ở các điểm nóng để giải nguy.'
                ],
                [
                    'point' => 6,
                    'text' => 'Chốt chặn ổn định: Kèm người chắc chắn, bọc lót tốt nhưng cần cChỉ số ẩn thận với các tiền đạo quá nhanh.'
                ],
                [
                    'point' => 4.5,
                    'text' => 'Hậu vệ tiềm năng: Chỉ số phòng ngự vừa đủ, cần sự hỗ trợ của các tiền vệ trụ để đảm bảo an toàn.'
                ],
                [
                    'point' => 0,
                    'text' => 'Hậu vệ cân lương: Tốc độ và sức mạnh hạn chế, chủ yếu dùng để giảm quỹ lương cho hàng công.'
                ]
            ],
            'GK' => [
                [
                    'point' => 9,
                    'text' => 'Người nhện trong khung gỗ: Phản xạ xuất thần, thường xuyên có những pha cứu thua không tưởng (Save game).'
                ],
                [
                    'point' => 7.5,
                    'text' => 'Thủ môn quốc dân: AI ổn định, sải tay dài giúp cản phá hiệu quả các cú sút xa và ZD.'
                ],
                [
                    'point' => 6,
                    'text' => 'Thủ môn tầm trung: Chỉ số phản xạ trung bình, dễ bị khuất phục bởi các cú sút hiểm hóc.'
                ],
                [
                    'point' => 5,
                    'text' => 'Thủ môn cân lương: Chỉ số thấp, AI đôi khi xử lý chậm, phù hợp để "ép" lương xuống mức tối thiểu.'
                ],
                [
                    'point' => 0,
                    'text' => ''
                ]
            ]
        ];

        $typeTable = [ 
            'FW' => [
                [
                    [
                        'ovr' => 125,
                        'text' => 'Chạy chỗ thông minh'
                    ],
                    [
                        'ovr' => 124,
                        'text' => 'Chạy chỗ ở mức tròn vai'
                    ],
                    [
                        'ovr' => 0,
                        'text' => 'Chạy chỗ kém'
                    ],
                ],
                [
                    [
                        'ovr' => 126,
                        'text' => 'sút rất ổn định'
                    ],
                    [
                        'ovr' => 115,
                        'text' => 'sút ở mức chấp nhận được'
                    ],
                    [
                        'ovr' => 0,
                        'text' => 'sút thiếu ổn định'
                    ],
                ],
                [
                    [
                        'ovr' => 112,
                        'text' => 'khả năng giữ bóng và nhả bóng tốt'
                    ],
                    [
                        'ovr' => 105,
                        'text' => 'làm tường ở mức tròn vai'
                    ],
                    [
                        'ovr' => 0,
                        'text' => 'làm tường chưa hiệu quả'
                    ],
                ],
            ],
            'MF' => [
                [
                    [
                        'ovr' => 123,
                        'text' => 'rất mượt và chính xác'
                    ],
                    [
                        'ovr' => 115,
                        'text' => 'ở mức tròn vai'
                    ],
                    [
                        'ovr' => 0,
                        'text' => 'Chạy chỗ kém'
                    ],
                ],
                [
                    [
                        'ovr' => 120,
                        'text' => 'khả năng di chuyển thông minh'
                    ],
                    [
                        'ovr' => 110,
                        'text' => 'di chuyển ở mức cơ bản'
                    ],
                    [
                        'ovr' => 0,
                        'text' => 'di chuyển còn hạn chế'
                    ],
                ],
                [
                    [
                        'ovr' => 120,
                        'text' => 'rất đáng tin'
                    ],
                    [
                        'ovr' => 110,
                        'text' => 'có thể gây đột biến nhẹ'
                    ],
                    [
                        'ovr' => 0,
                        'text' => 'ít tạo ra nguy hiểm'
                    ],
                ],
            ],
            'DF' => [
                [
                    [
                        'ovr' => 124,
                        'text' => 'đạt độ chính xác cao'
                    ],
                    [
                        'ovr' => 115,
                        'text' => 'ở mức tròn vai'
                    ],
                    [
                        'ovr' => 0,
                        'text' => 'thiếu ổn định'
                    ],
                ],
                [
                    [
                        'ovr' => 125,
                        'text' => 'rất chắc chắn'
                    ],
                    [
                        'ovr' => 115,
                        'text' => 'kèm người tròn vai'
                    ],
                    [
                        'ovr' => 0,
                        'text' => 'kèm người chưa tốt'
                    ],
                ],
                [
                    [
                        'ovr' => 118,
                        'text' => 'xử lý tốt'
                    ],
                    [
                        'ovr' => 110,
                        'text' => 'gặp chút khó khăn'
                    ],
                    [
                        'ovr' => 0,
                        'text' => 'khá lép vế'
                    ],
                ],
            ],
            'GK' => [
                [
                    [
                        'ovr' => 120,
                        'text' => 'chắc tay và an toàn'
                    ],
                    [
                        'ovr' => 110,
                        'text' => 'ở mức tròn vai'
                    ],
                    [
                        'ovr' => 0,
                        'text' => 'bắt bóng kém'
                    ],
                ],
                [
                    [
                        'ovr' => 125,
                        'text' => 'nhanh nhạy'
                    ],
                    [
                        'ovr' => 115,
                        'text' => 'ở mức ổn'
                    ],
                    [
                        'ovr' => 0,
                        'text' => 'phản xạ kém, chậm chạp'
                    ],
                ],
                [
                    [
                        'ovr' => 120,
                        'text' => 'đứng vị trí hợp lý'
                    ],
                    [
                        'ovr' => 110,
                        'text' => 'ở mức tròn vai'
                    ],
                    [
                        'ovr' => 0,
                        'text' => 'chọn vị trí kém'
                    ],
                ],
            ]
        ];
        // Tính điểm
        $point = 0;
        $comment = '';
        foreach ($scoreTable[$group] as $range) {
            if ($ovr >= $range[0] && $ovr <= $range[1]) {
                $point = $range[2];
            }
        }
        $commentTableG = $commentTable[$group];
        foreach ($commentTableG as $range) {
            if ($point >= $range['point']) {
                $comment = $range['text'];
                break;
            }
        }

        $typeTableItems = $typeTable[$group];
        $text1 = '';
        $text2 = '';
        $text3 = '';
        foreach ($typeTableItems[0] as $range) {
            if ($value1 >= $range['ovr']) {
                $text1 = $range['text'];
                break;
            }
        }
        foreach ($typeTableItems[1] as $range) {
            if ($value2 >= $range['ovr']) {
                $text2 = $range['text'];
                break;
            }
        }
        foreach ($typeTableItems[2] as $range) {
            if ($value3 >= $range['ovr']) {
                $text3 = $range['text'];
                break;
            }
        }
        $texts =  [
            'text1' => $text1,
            'text2' => $text2,
            'text3' => $text3,
        ];   
        return [
            'point' => $point,
            'comment' => $comment,
            'questions' => $this->listQuestion($texts, $group, $person_name, $muathe)
        ];
    }

    public function listQuestion($texts, $group, $person_name, $muathe) {
        if($group == 'FW') {
            return [
                [
                    'question' => $person_name.' '.$muathe.' chạy chỗ hợp lý không?',
                    'answer' => $person_name.' '.$muathe.' có xu hướng '.$texts['text1'].', thể hiện rõ trong các tình huống xâm nhập vòng cấm. Khi đá đúng sơ đồ, cầu thủ này vẫn biết chọn vị trí để nhận bóng và dứt điểm, tuy nhiên hiệu quả sẽ phụ thuộc nhiều vào mức độ di chuyển không bóng của mùa thẻ'
                ],
                [
                    'question' => 'Khả năng sút của '.$person_name.' '.$muathe.' có ổn định không?',
                    'answer' => 'Khả năng dứt điểm của '.$person_name.' '.$muathe.' được đánh giá là '.$texts['text2'].'. Trong các pha đối mặt hoặc sút một chạm, cầu thủ này có thể tạo ra sự yên tâm nhất định, nhưng vẫn sẽ có khác biệt rõ ràng giữa các tình huống dễ và khó.'
                ],
                [
                    'question' => $person_name.' '.$muathe.' có làm tường tốt không?',
                    'answer' => 'Ở vai trò làm tường, '.$person_name.' '.$muathe.' thể hiện '.$texts['text3'].' Khi có đồng đội băng lên hỗ trợ, cầu thủ này vẫn tham gia phối hợp được, nhưng không phải lúc nào cũng là lựa chọn tối ưu cho lối chơi ban bật nhanh.'
                ],
            ];
        } else if($group == 'MF') {
            return [ 
                [
                    'question' => $person_name.' '.$muathe.' chuyền bóng tốt không?',
                    'answer' => 'Khả năng chuyền bóng của '.$person_name.' '.$muathe.' được đánh giá là '.$texts['text1'].'.Trong các pha chọc khe hay phối hợp ngắn, cầu thủ này vẫn tham gia được vào nhịp chung của đội hình.'
                ],
                [
                    'question' => ''.$person_name.' '.$muathe.' di chuyển không bóng có tốt không?',
                    'answer' => 'Khi không cầm bóng, '.$person_name.' '.$muathe.' thể hiện '.$texts['text2'].'. Điều này ảnh hưởng trực tiếp đến việc cầu thủ có thường xuyên xuất hiện ở vị trí thuận lợi hay không.'
                ],
                [
                    'question' => ''.$person_name.' '.$muathe.' sút xa có nguy hiểm không?',
                    'answer' => 'Những pha sút xa của '.$person_name.' '.$muathe.' được đánh giá là '.$texts['text3'].'. Trong các tình huống tuyến hai, cầu thủ này có thể thử vận may nhưng không phải lúc nào cũng mang lại hiệu quả cao.'
                ],
            ];
        } else if($group == 'DF') {
            return [ 
                [
                    'question' => ''.$person_name.' '.$muathe.' tạt bóng có chính xác không?',
                    'answer' => 'Những quả tạt của '.$person_name.' '.$muathe.' '.$texts['text1'].', chủ yếu dùng để kéo giãn hàng thủ đối phương.'
                ],
                [
                    'question' => ''.$person_name.' '.$muathe.' kèm người có chắc không?',
                    'answer' => 'Khả năng theo kèm của '.$person_name.' '.$muathe.' '.$texts['text2'].', đặc biệt thể hiện rõ khi đối đầu tiền đạo mạnh.'
                ],
                [
                    'question' => ''.$person_name.' '.$muathe.' có sợ tiền đạo tốc độ không?',
                    'answer' => 'Khi gặp tiền đạo nhanh, '.$person_name.' '.$muathe.' '.$texts['text3'].', đòi hỏi người chơi phải chủ động chọn vị trí bọc lót.'
                ],
            ];
        } else {
            return [ 
                [
                    'question' => ''.$person_name.' '.$muathe.' bắt bóng có chắc tay không?',
                    'answer' => 'Thực tế sử dụng cho thấy '.$person_name.' '.$muathe.' có khả năng bắt bóng ở mức '.$texts['text1'].'. Nhìn chung, hiệu quả bắt bóng của thủ môn này còn phụ thuộc khá nhiều vào cách bạn tổ chức hàng phòng ngự và tình huống cụ thể trong trận đấu'
                ],
                [
                    'question' => 'Phản xạ của '.$person_name.' '.$muathe.' trong game như thế nào?',
                    'answer' => 'Phản xạ của '.$person_name.' '.$muathe.' được đánh giá là '.$texts['text2'].'. Trong thực tế thi đấu, khả năng cản phá vẫn mang tính tình huống và chịu ảnh hưởng lớn từ thế trận cũng như áp lực từ đối phương.'
                ],
                [
                    'question' => 'Khả năng chọn vị trí của '.$person_name.' '.$muathe.' có tốt không?',
                    'answer' => 'Khả năng chọn vị trí của '.$person_name.' '.$muathe.' được nhận xét là '.$texts['text3'].'. Hiệu quả phòng ngự tổng thể vẫn phụ thuộc nhiều vào lối chơi và cách bạn giữ cự ly đội hình trong suốt trận đấu.'
                ],
            ];
        }
    }
}

