<?php

class MPlayer extends CI_Model {
    protected $table;

    function __construct() {
        parent::__construct();
        $this->table = "player";
    }

    public function insert($data = []) {
        $data["created_at"] = date('Y-m-d H:i:s');
        $data["updated_at"] = date('Y-m-d H:i:s');
        $this->db->insert($this->table, $data);
        return $this->db->insert_id();
    }

    public function getByNames($names)
    {
        if (empty($names)) {
            return [];
        }

        return $this->db
            ->where_in('player_name', $names)
            ->get('player')
            ->result();
    }

    function update($id, $data = []) {
        $data["updated_at"] = date('Y-m-d H:i:s');
        $this->db->where(["player_id" => $id])->update($this->table, $data);
    }

    public function delete($id) {
        return $this->db->where(["player_id" => $id])->delete($this->table);
    }

    public function getOneByID($id) {
        $this->db->select('*')->where(["player_id" => $id]);
        $this->db->from($this->table);
        return $this->db->get()->row();
    }

    public function getOneBy($params = []) {
        $query = $this->db->select('*');
        if(isset($params["id"])) {
            $query = $query->where(["player_id" => $params["id"]]);
        }
        if(isset($params["name"])) {
            $query = $query->where(["player_name" => $params["name"]]);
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
        if(isset($params["search"])) {
            $this->db->like('name', $params["search"]);
        }
        $this->db->order_by('id', 'DESC');
        return $this->db->get()->result_array();
    }

    public function getCount($params = []) {
        $this->db->select('count(*) as total');
        $this->db->from($this->table);
        if(isset($params["search"]) && !empty($params["search"])) {
            $this->db->like('name', $params["search"]);
        }
        return $this->db->get()->result_array()[0]["total"];
    }

    public function count_all()
    {
        return $this->db->count_all($this->table);
    }

    public function attrNames() {
        $attr_names = [
            'general' => 'Chỉ số chung',
            'shortpassing' => 'Chuyền ngắn',
            'shotpower' => 'Lực sút',
            'agility' => 'Khéo léo',
            'ballcontrol' => 'Giữ bóng',
            'crossing' => 'Tạt bóng',
            'sprintspeed' => 'Tốc độ',
            'reactions' => 'Phản ứng',
            'standingtackle' => 'Lấy bóng',
            'marking' => 'Kèm người',
            'dribbling' => 'Rê bóng',
            'vision' => 'Tầm nhìn',
            'curve' => 'Sút xoáy',
            'interceptions' => 'Cắt bóng',
            'finishing' => 'Dứt điểm',
            'longshots' => 'Sút xa',
            'slidingtackle' => 'Xoạc bóng',
            'stamina' => 'Thể lực',
            'aggression' => 'Quyết đoán',
            'strength' => 'Sức mạnh',
            'balance' => 'Thăng bằng',
            'acceleration' => 'Tăng tốc',
            'positioning' => 'Chọn vị trí',
            'headingaccuracy' => 'Đánh đầu',
            'composure' => 'Bình tĩnh',
            'longpassing' => 'Chuyền dài',
        ];
        return  $attr_names;
    }

    function appendToSitemap($filePath, $data, $baseUrl = "https://fcoplayers.com/") {
    
        date_default_timezone_set("Asia/Ho_Chi_Minh");
    
        // Nếu file chưa tồn tại -> tạo mới
        if (!file_exists($filePath)) {
    
            $xmlStart = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
            $xmlStart .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
            $xmlStart .= "</urlset>";
    
            file_put_contents($filePath, $xmlStart);
        }
    
        // Đọc nội dung hiện tại
        $xmlContent = file_get_contents($filePath);
    
        // Tạo block URL mới
        $newUrls = "";
    
        foreach ($data as $item) {
    
            if (!isset($item['slug'])) continue;
    
            $url = $baseUrl . $item['slug'];
            $lastmod = $item['lastmod'];
    
            $changefreq = $item['changefreq'] ?? "always";
            $priority   = $item['priority'] ?? "1.0";
    
            $newUrls .= "  <url>\n";
            $newUrls .= "    <loc>$url</loc>\n";
            $newUrls .= "    <lastmod>$lastmod</lastmod>\n";
            $newUrls .= "    <changefreq>$changefreq</changefreq>\n";
            $newUrls .= "    <priority>$priority</priority>\n";
            $newUrls .= "  </url>\n";
        }
    
        // Chèn trước </urlset>
        $xmlContent = str_replace("</urlset>", $newUrls . "</urlset>", $xmlContent);
    
        file_put_contents($filePath, $xmlContent);
    }
    

    public function getPlayerMeta($key)
    {
        $categories = [
            "CB" => [
                "title" => "Cầu thủ hậu vệ (CB) hoàn hảo nhất FC Online - FCOplayers",
                "description" => "Danh sách các CB có AI cắt bóng, tì đè và chống bóng bổng tốt nhất meta hiện tại."
            ],
            "LB" => [
                "title" => "Hậu Vệ Trái (LB) Lương Thấp & Chất Lượng",
                "description" => "Tổng hợp các hậu vệ cánh trái tốc độ cao, AI phòng ngự ổn định và tối ưu mức lương."
            ],
            "RB" => [
                "title" => "Hậu Vệ Phải (RB) Xuất Sắc Nhất 2026",
                "description" => "Top RB sở hữu khả năng leo biên thần tốc và AI bọc lót thông minh cho trung vệ."
            ],
            "LWB" => [
                "title" => "Hậu Vệ Biên Tấn Công Trái (LWB) Toàn Diện",
                "description" => "Những LWB có khả năng công thủ toàn diện, tạt bóng ảo nhất cho sơ đồ 5 hậu vệ."
            ],
            "RWB" => [
                "title" => "Hậu Vệ Biên Tấn Công Phải (RWB) Meta Mới",
                "description" => "Danh sách RWB sở hữu thể lực bền bỉ và những quả tạt xoáy cực gắt vào vòng cấm."
            ],
            "CDM" => [
                "title" => "Tiền Vệ Phòng Ngự (CDM) Đánh Chặn Meta 2026",
                "description" => "Các máy quét khu trung tuyến có AI chọn vị trí và khả năng thu hồi bóng tốt nhất."
            ],
            "CM" => [
                "title" => "Tiền Vệ Trung Tâm (CM) Điều Tiết Trận Đấu",
                "description" => "Những CM sở hữu khả năng chuyền chọt, thoát pressing và sút xa uy lực nhất mùa này."
            ],
            "CAM" => [
                "title" => "Tiền Vệ Tấn Công (CAM) Kiến Thiết Đẳng Cấp",
                "description" => "Top CAM có AI chạy chỗ thông minh và những đường chọc khe xé toang hàng thủ."
            ],
            "LM" => [
                "title" => "Tiền Vệ Cánh Trái (LM) Tốc Độ & Kỹ Thuật",
                "description" => "Danh sách tiền vệ cánh trái có khả năng rê dắt dẻo và tạt bóng chính xác."
            ],
            "RM" => [
                "title" => "Tiền Vệ Cánh Phải (RM) Bám Biên Hiệu Quả",
                "description" => "Tổng hợp các RM có tốc độ cao và khả năng hỗ trợ tấn công mạnh mẽ mùa 2026."
            ],
            "ST" => [
                "title" => "Cầu thủ tiền đạo cắm (ST) hoàn hảo nhất FC Online - FCOplayers",
                "description" => "Những sát thủ vòng cấm có AI dứt điểm sắc bén và chạy chỗ không thể cản phá."
            ],
            "CF" => [
                "title" => "Tiền Đạo Hộ Công (CF) Di Chuyển Thông Minh",
                "description" => "Top CF có khả năng kết nối tuyến giữa và tiền đạo với những cú sút xa hiểm hóc."
            ],
            "LW" => [
                "title" => "Tiền Đạo Cánh Trái (LW) Đột Phá Đỉnh Cao",
                "description" => "Các LW chuyên trị lối đá cut inside với kỹ thuật cá nhân điêu luyện."
            ],
            "RW" => [
                "title" => "Tiền Đạo Cánh Phải (RW) Tạt Bóng & Dứt Điểm",
                "description" => "Danh sách RW có khả năng tạt bóng kiến tạo và dứt điểm chéo góc đỉnh cao."
            ],
            "GK" => [
                "title" => "Thủ Môn (GK) Phản Xạ Cực Đỉnh Meta 2026",
                "description" => "Những GK có sải tay dài, AI cản phá xuất thần và chống đối mặt uy tín."
            ],
            "LEFT" => [
                "title" => "Chỉ số cầu thủ thuận chân trái trong FC Online - FCOplayers",
                "description" => "Danh sách những cầu thủ sở hữu chân trái điêu luyện cho các cú cứa lòng ảo diệu."
            ],
            "RIGHT" => [
                "title" => "Chỉ số cầu thủ thuận chân phải trong FC Online - FCOplayers",
                "description" => "Tổng hợp các siêu sao thuận chân phải có khả năng dứt điểm uy lực và chính xác."
            ],
            "TWO" => [
                "title" => "Cầu Thủ 2 Chân 5-5 (Ambidextrous) Cực VIP",
                "description" => "Những cầu thủ có khả năng dứt điểm và chuyền bóng hoàn hảo bằng cả hai chân."
            ]
        ];

        return $categories[$key] ?? [
            "title" => "Danh Sách Cầu Thủ FC Online 2026",
            "description" => "Tổng hợp cầu thủ meta, lương thấp, dễ build team và tối ưu chiến thuật."
        ];
    }

}
