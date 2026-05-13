<?php

class MTournament extends CI_Model {
    protected $table;

    function __construct() {
        parent::__construct();
        $this->table = "tournaments";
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

    public function getOneNew() {
        $this->db->select('*');
        $this->db->from($this->table);
        $this->db->order_by('created_at', 'DESC');
        return $this->db->get()->row();
    }

    public function getOneBy($params = []) {
        $query = $this->db->select('*');
        if(isset($params["id"])) {
            $query = $query->where(["id" => $params["id"]]);
        }
        if(isset($params["tournament_id"])) {
            $query = $query->where(["tournament_id" => $params["tournament_id"]]);
        }
        if(isset($params["class_id"])) {
            $query = $query->where(["tournament_id" => $params["class_id"]]);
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
        if(isset($params["status"])) {
            $this->db->where(["status" => $params["status"]]);
        }
        if(isset($params["limit"]) && isset($params["start"]))  {
            $this->db->limit($params["limit"], $params["start"]);
        }
        $this->db->order_by('total_person', 'DESC');
        return $this->db->get()->result_array();
    }

    public function count_all()
    {
        return $this->db->count_all($this->table);
    }

    public function cardType() {
        return [
            1 => 'Mùa thẻ Tier 1',
            2 => 'Ngân sách tầm trung',
            3 => 'Mùa thẻ cũ'
        ];
    }

    public function generateSchema($breadcrumb = [], $itemList = [], $faqs = [])
    {
        $schema = [
            "@context" => "https://schema.org",
            "@graph" => []
        ];

        /* =========================
        1. Breadcrumb
        ========================== */
        $breadcrumbItems = [];
        foreach ($breadcrumb as $index => $item) {
            $breadcrumbItems[] = [
                "@type" => "ListItem",
                "position" => $index + 1,
                "name" => $item['name'],
                "item" => $item['url']
            ];
        }

        $schema["@graph"][] = [
            "@type" => "BreadcrumbList",
            "itemListElement" => $breadcrumbItems
        ];

        /* =========================
        2. ItemList (Products)
        ========================== */
        $products = [];
        foreach ($itemList['items'] as $index => $product) {
            $products[] = [
                "@type" => "ListItem",
                "position" => $index + 1,
                "item" => [
                    "@type" => "SoftwareApplication",
                    "name" => $product['name'],
                    "description" => $product['description'],
                    "offers" => [
                        "@type" => "Offer",
                        "priceCurrency" => $product['priceCurrency'] ?? "VND",
                        "price" => $product['price'] ?? "0",
                        "priceValidUntil" => "2027-03-04"
                    ]
                ]
            ];
        }

        $schema["@graph"][] = [
            "@type" => "ItemList",
            "name" => $itemList['name'],
            "description" => $itemList['description'],
            "itemListElement" => $products
        ];

        /* =========================
        3. FAQ
        ========================== */
        $faqItems = [];
        foreach ($faqs as $faq) {
            $faqItems[] = [
                "@type" => "Question",
                "name" => $faq['question'],
                "acceptedAnswer" => [
                    "@type" => "Answer",
                    "text" => $faq['answer']
                ]
            ];
        }

        $schema["@graph"][] = [
            "@type" => "FAQPage",
            "mainEntity" => $faqItems
        ];
        $schema["@graph"][] = [
        "@type" => "SoftwareApplication",
        "name" => "Mùa thẻ FCO",
        "applicationCategory" => "UtilityApplication",
        "operatingSystem" => "Web Browser",
        "offers" => [
            "@type" => "Offer",
            "price" => "0",
            "priceCurrency" => "VND",
            "priceValidUntil" => "2027-03-04"
        ]
    ];

        return json_encode($schema, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
    }


    public function generateCollectionSchema($data)
    {
        $websiteId = $data['website']['url'] . "#website";
        $breadcrumbId = $data['page']['url'] . "/#breadcrumb";
        $pageId = $data['page']['url'] . "/#webpage";
        $faqId = $data['page']['url'] . "/#faq";

        /* ========================
        1. Website Schema
        ======================== */
        $websiteSchema = [
            "@type" => "WebSite",
            "@id" => $websiteId,
            "url" => $data['website']['url'],
            "name" => $data['website']['name'],
            "description" => $data['website']['description'],
            "potentialAction" => [
                [
                    "@type" => "SearchAction",
                    "target" => [
                        "@type" => "EntryPoint",
                        "urlTemplate" => $data['website']['searchUrl']
                    ],
                    "query-input" => "required name=search_term_string"
                ]
            ],
            "inLanguage" => "vi-VN"
        ];

        /* ========================
        2. Breadcrumb
        ======================== */
        $breadcrumbItems = [];
        foreach ($data['breadcrumb'] as $index => $item) {
            $breadcrumbItems[] = [
                "@type" => "ListItem",
                "position" => $index + 1,
                "name" => $item['name'],
                "item" => $item['url']
            ];
        }

        $breadcrumbSchema = [
            "@type" => "BreadcrumbList",
            "@id" => $breadcrumbId,
            "itemListElement" => $breadcrumbItems
        ];

        /* ========================
        3. ItemList Players
        ======================== */
        $playerList = [];
        foreach ($data['players'] as $index => $player) {
            $playerList[] = [
                "@type" => "ListItem",
                "position" => $index + 1,
                "url" => $player['url'],
                "name" => $player['name']
            ];
        }

        /* ========================
        4. Collection Page
        ======================== */
        $collectionPage = [
            "@type" => "CollectionPage",
            "@id" => $pageId,
            "url" => $data['page']['url'],
            "name" => $data['page']['name'],
            "headline" => $data['page']['headline'],
            "description" => $data['page']['description'],
            "inLanguage" => "vi-VN",
            "isPartOf" => ["@id" => $websiteId],
            "breadcrumb" => ["@id" => $breadcrumbId],
            "mainEntity" => [
                "@type" => "ItemList",
                "itemListElement" => $playerList
            ]
        ];

        /* ========================
        5. FAQ
        ======================== */
        $faqItems = [];
        foreach ($data['faqs'] as $faq) {
            $faqItems[] = [
                "@type" => "Question",
                "name" => $faq['question'],
                "acceptedAnswer" => [
                    "@type" => "Answer",
                    "text" => $faq['answer']
                ]
            ];
        }

        $faqSchema = [
            "@type" => "FAQPage",
            "@id" => $faqId,
            "mainEntity" => $faqItems
        ];

        return json_encode([
            "@context" => "https://schema.org",
            "@graph" => [
                $websiteSchema,
                $breadcrumbSchema,
                $collectionPage,
                $faqSchema
            ]
        ], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
    }

    public function reviewMuaThe($muaThe) {
        $data = [
            "TB" => [
                "mua_the" => "TB",
                "uu_diem" => [
                    "Lương thấp, dùng để cân lương",
                    "Dễ mua cầu thủ, ít phải bù"
                ],
                "nhuoc_diem" => [
                    "Chỉ số thấp",
                    "AI không thông minh"
                ],
                "cham_diem" => 5,
                "loi_khuyen" => " Chủ yếu dùng mùa này chỉ mua các vị trí như hậu về hoặc thủ môn để cân lương là chính. Chỉ dùng cho người chơi có tài chính eo hẹp"
            ],
        
            "BOE" => [
                "mua_the" => "BOE",
                "uu_diem" => [
                    "Lương thấp, dùng để cân lương",
                    "Dễ mua cầu thủ, ít phải bù"
                ],
                "nhuoc_diem" => [
                    "Chỉ số thấp",
                    "AI không thông minh"
                ],
                "cham_diem" => 6,
                "loi_khuyen" => " Chủ yếu dùng mùa này chỉ mua các vị trí như hậu về hoặc thủ môn để cân lương là chính. Chỉ dùng cho người chơi có tài chính eo hẹp"
            ],
        
            "23UCL" => [
                "mua_the" => "23UCL",
                "uu_diem" => [
                    "Lương trung bình, dễ cân lương",
                    "Đá rất ổn định, giá vừa phải"
                ],
                "nhuoc_diem" => [
                    "Hàng hiếm, mua thẻ +8 thường phải bù tiền"
                ],
                "cham_diem" => 8,
                "loi_khuyen" => "Nên dùng. Hàng ngon , giá vừa phải"
            ],
        
            "LH" => [
                "mua_the" => "LH",
                "uu_diem" => [
                    "Lương thấp, dùng để cân lương",
                    "Dễ mua cầu thủ, giá rẻ"
                ],
                "nhuoc_diem" => [
                    "Chỉ số thấp",
                    "AI không thông minh"
                ],
                "cham_diem" => 6,
                "loi_khuyen" => "Chủ yếu dùng mùa này chỉ mua các vị trí như hậu về hoặc thủ môn để cân lương là chính. Chỉ dùng cho người chơi có tài chính eo hẹp"
            ],
        
            "21UCL" => [
                "mua_the" => "21UCL",
                "uu_diem" => [
                    "Lương trung bình, dễ cân lương",
                    "Đá rất ổn định, giá vừa phải"
                ],
                "nhuoc_diem" => [
                    "Hàng hiếm, mua thẻ +8 thường phải bù tiền"
                ],
                "cham_diem" => 7,
                "loi_khuyen" => "Nên dùng."
            ],
        
            "22UCL" => [
                "mua_the" => "22UCL",
                "uu_diem" => [
                    "Lương trung bình, dễ cân lương",
                    "Đá rất ổn định, giá vừa phải"
                ],
                "nhuoc_diem" => [
                    "Hàng hiếm, mua thẻ +8 thường phải bù tiền"
                ],
                "cham_diem" => 7,
                "loi_khuyen" => "Nên dùng."
            ],
        
            "BOE21" => [
                "mua_the" => "BOE21",
                "uu_diem" => [
                    "Lương thấp, dùng để cân lương",
                    "Dễ mua cầu thủ, ít phải bù"
                ],
                "nhuoc_diem" => [
                    "Chỉ số thấp",
                    "AI không thông minh"
                ],
                "cham_diem" => 5,
                "loi_khuyen" => "Chỉ nên dùng để cân lương, không khuyến khích đá chính."
            ],
        
            "20UCL" => [
                "mua_the" => "20UCL",
                "uu_diem" => [
                    "Lương trung bình, dễ cân lương",
                    "Đá rất ổn định, giá vừa phải"
                ],
                "nhuoc_diem" => [
                    "Hàng hiếm, mua thẻ +8 thường phải bù tiền"
                ],
                "cham_diem" => 7,
                "loi_khuyen" => "Nên dùng nếu muốn đội hình ổn định, ít thay đổi."
            ],
        
            "GR" => [
                "mua_the" => "GR",
                "uu_diem" => [
                    "Lương trung bình, dễ cân lương",
                    "Dễ mua cầu thủ"
                ],
                "nhuoc_diem" => [],
                "cham_diem" => 6,
                "loi_khuyen" => "Chủ yếu dùng mùa này chỉ mua các vị trí như hậu về hoặc thủ môn để cân lương là chính. Chỉ dùng cho người chơi có tài chính eo hẹp."
            ],
        
            "BTB" => [
                "mua_the" => "BTB",
                "uu_diem" => [
                    "Lương thấp, dùng để cân lương",
                    "Dễ mua cầu thủ"
                ],
                "nhuoc_diem" => [
                    "Chỉ số thấp",
                    "AI không thông minh"
                ],
                "cham_diem" => 6,
                "loi_khuyen" => " Chủ yếu dùng mùa này chỉ mua các vị trí như hậu về hoặc thủ môn để cân lương là chính. Chỉ dùng cho người chơi có tài chính eo hẹp"
            ],
            "COC" => [
                "mua_the" => "COC",
                "uu_diem" => [
                    "Lương thấp, dùng để cân lương",
                    "Dễ mua cầu thủ"
                ],
                "nhuoc_diem" => [
                    "Chỉ số thấp",
                    "AI không thông minh"
                ],
                "cham_diem" => 6,
                "loi_khuyen" => "Chủ yếu dùng mùa này chỉ mua các vị trí như hậu về hoặc thủ môn để cân lương là chính. Chỉ dùng cho người chơi có tài chính eo hẹp"
            ],
        
            "TC" => [
                "mua_the" => "TC",
                "uu_diem" => [
                    "Lương thấp, dùng để cân lương",
                    "Dễ mua cầu thủ, giá rẻ"
                ],
                "nhuoc_diem" => [
                    "Chỉ số thấp",
                    "AI không thông minh"
                ],
                "cham_diem" => 6,
                "loi_khuyen" => "Chủ yếu dùng mùa này chỉ mua các vị trí như hậu về hoặc thủ môn để cân lương là chính. Chỉ dùng cho người chơi có tài chính eo hẹp"
            ],
        
            "TT" => [
                "mua_the" => "TT",
                "uu_diem" => [
                    "Lương thấp, dùng để cân lương",
                    "Dễ mua cầu thủ, giá rẻ"
                ],
                "nhuoc_diem" => [
                    "Chỉ số thấp",
                    "AI không thông minh"
                ],
                "cham_diem" => 6,
                "loi_khuyen" => "Chủ yếu dùng mùa này chỉ mua các vị trí như hậu về hoặc thủ môn để cân lương là chính. Chỉ dùng cho người chơi có tài chính eo hẹp"
            ],
        
            "23HW" => [
                "mua_the" => "23HW",
                "uu_diem" => [
                    "Lương trung bình, dễ cân lương",
                    "Dễ mua cầu thủ, giá rẻ"
                ],
                "nhuoc_diem" => [
                    "Khó bán cầu thủ"
                ],
                "cham_diem" => 7,
                "loi_khuyen" => "Chủ yếu dùng các con hàng +8->13 để chơi.  Garena đang xả hàng mùa này nên dễ dính tình trạng có những con hàng k bán được"
            ],
        
            "24EP" => [
                "mua_the" => "24EP",
                "uu_diem" => [
                    "Lương trung bình, dễ cân lương"
                ],
                "nhuoc_diem" => [
                    "Ít hàng để săn thẻ +8"
                ],
                "cham_diem" => 7,
                "loi_khuyen" => "Nên dùng"
            ],
        
            "HOT" => [
                "mua_the" => "HOT",
                "uu_diem" => [
                    "Lương thấp, dùng để cân lương",
                    "Dễ mua cầu thủ, giá rẻ"
                ],
                "nhuoc_diem" => [
                    "Chỉ số thấp",
                    "AI không thông minh"
                ],
                "cham_diem" => 5,
                "loi_khuyen" => "Chủ yếu dùng mùa này chỉ mua các vị trí như hậu về hoặc thủ môn để cân lương là chính. Chỉ dùng cho người chơi có tài chính eo hẹp"
            ],
        
            "NHD" => [
                "mua_the" => "NHD",
                "uu_diem" => [
                    "Lương thấp, dùng để cân lương",
                    "Dễ mua cầu thủ, giá rẻ"
                ],
                "nhuoc_diem" => [
                    "Chỉ số thấp",
                    "AI không thông minh"
                ],
                "cham_diem" => 5,
                "loi_khuyen" => "Chủ yếu dùng mùa này chỉ mua các vị trí như hậu về hoặc thủ môn để cân lương là chính. Chỉ dùng cho người chơi có tài chính eo hẹp"
            ],
        
            "EBS" => [
                "mua_the" => "EBS",
                "uu_diem" => [
                    "Lương thấp, dùng để cân lương",
                    "Dễ mua cầu thủ, giá rẻ"
                ],
                "nhuoc_diem" => [
                    "Chỉ số thấp",
                    "AI không thông minh"
                ],
                "cham_diem" => 5,
                "loi_khuyen" => "Chủ yếu dùng mùa này chỉ mua các vị trí như hậu về hoặc thủ môn để cân lương là chính. Chỉ dùng cho người chơi có tài chính eo hẹp."
            ],
        
            "HG" => [
                "mua_the" => "HG",
                "uu_diem" => [
                    "Lương thấp, dùng để cân lương",
                    "Dễ mua cầu thủ, giá rẻ"
                ],
                "nhuoc_diem" => [
                    "Chỉ số thấp",
                    "AI không thông minh"
                ],
                "cham_diem" => 5,
                "loi_khuyen" => "Chủ yếu dùng mùa này chỉ mua các vị trí như hậu về hoặc thủ môn để cân lương là chính. Chỉ dùng cho người chơi có tài chính eo hẹp."
            ],
        
            "GRU" => [
                "mua_the" => "GRU",
                "uu_diem" => [
                    "Lương trung bình, dễ cân lương",
                    "Đá rất ổn định, giá vừa phải"
                ],
                "nhuoc_diem" => [
                    "Khó mua hàng"
                ],
                "cham_diem" => 7,
                "loi_khuyen" => "Nên dùng."
            ],
        
            "UP" => [
                "mua_the" => "UP",
                "uu_diem" => [
                    "Lương thấp, dùng để cân lương",
                    "Dễ mua cầu thủ, giá rẻ"
                ],
                "nhuoc_diem" => [
                    "Chỉ số thấp",
                    "AI không thông minh"
                ],
                "cham_diem" => 5,
                "loi_khuyen" => "Chủ yếu dùng mùa này chỉ mua các vị trí như hậu về hoặc thủ môn để cân lương là chính. Chỉ dùng cho người chơi có tài chính eo hẹp."
            ],
            "CU" => [
                "mua_the" => "CU",
                "uu_diem" => [
                    "Lương trung bình, dễ cân lương",
                    "Đá rất ổn định, giá vừa phải"
                ],
                "nhuoc_diem" => [
                    "Khó mua hàng",
                    "Giá hơi cao"
                ],
                "cham_diem" => 8,
                "loi_khuyen" => "Nên dùng. Kinh tế ít build team color bạc mùa này đá ổn. Hơi khó săn hàng."
            ],
        
            "MC" => [
                "mua_the" => "MC",
                "uu_diem" => [
                    "Lương thấp, dùng để cân lương",
                    "Dễ mua cầu thủ, giá rẻ"
                ],
                "nhuoc_diem" => [
                    "Chỉ số thấp",
                    "AI không thông minh"
                ],
                "cham_diem" => 5,
                "loi_khuyen" => "Chủ yếu dùng mùa này chỉ mua các vị trí như hậu về hoặc thủ môn để cân lương là chính. Chỉ dùng cho người chơi có tài chính eo hẹp."
            ],
        
            "23TS" => [
                "mua_the" => "23TS",
                "uu_diem" => [
                    "Lương trung bình, dễ cân lương",
                    "Đá rất ổn định, giá vừa phải"
                ],
                "nhuoc_diem" => [
                    "Khó mua hàng"
                ],
                "cham_diem" => 8,
                "loi_khuyen" => "Nên dùng.",
            ],

            "VTR" => [
                "mua_the" => "VTR",
                "uu_diem" => [
                    "Lương thấp, dùng để cân lương",
                    "Dễ mua cầu thủ, giá rẻ"
                ],
                "nhuoc_diem" => [
                    "Chỉ số thấp",
                    "AI không thông minh"
                ],
                "cham_diem" => 5,
                "loi_khuyen" => "Chủ yếu dùng mùa này chỉ mua các vị trí như hậu về hoặc thủ môn để cân lương là chính. Chỉ dùng cho người chơi có tài chính eo hẹp."
            ],
        
            "RTN" => [
                "mua_the" => "RTN",
                "uu_diem" => [
                    "Lương thấp, dùng để cân lương",
                    "Dễ mua cầu thủ, giá rẻ"
                ],
                "nhuoc_diem" => [
                    "Chỉ số thấp",
                    "AI không thông minh"
                ],
                "cham_diem" => 5,
                "loi_khuyen" => "Chủ yếu dùng mùa này chỉ mua các vị trí như hậu về hoặc thủ môn để cân lương là chính. Chỉ dùng cho người chơi có tài chính eo hẹp."
            ],
        
            "CAP" => [
                "mua_the" => "CAP",
                "uu_diem" => [
                    "Lương thấp, dùng để cân lương",
                    "Dễ mua cầu thủ, giá rẻ"
                ],
                "nhuoc_diem" => [
                    "Chỉ số thấp",
                    "AI không thông minh"
                ],
                "cham_diem" => 5,
                "loi_khuyen" => "Chủ yếu dùng mùa này chỉ mua các vị trí như hậu về hoặc thủ môn để cân lương là chính. Chỉ dùng cho người chơi có tài chính eo hẹp."
            ],
        
            "UT" => [
                "mua_the" => "UT",
                "uu_diem" => [
                    "Lương thấp, dùng để cân lương",
                    "Dễ mua cầu thủ, giá rẻ"
                ],
                "nhuoc_diem" => [
                    "Chỉ số thấp",
                    "AI không thông minh"
                ],
                "cham_diem" => 5,
                "loi_khuyen" => "Chủ yếu dùng mùa này chỉ mua các vị trí như hậu về hoặc thủ môn để cân lương là chính. Chỉ dùng cho người chơi có tài chính eo hẹp."
            ],
        
            "ICON" => [
                "mua_the" => "ICON",
                "uu_diem" => [
                    "Lương trung bình, dễ cân lương",
                    "Đá rất ổn định, giá vừa phải"
                ],
                "nhuoc_diem" => [
                    "Khó mua hàng",
                    "Giá hơi cao"
                ],
                "cham_diem" => 8,
                "loi_khuyen" => "Mùa này dùng rất tốt."
            ],
        
            "DC" => [
                "mua_the" => "DC",
                "uu_diem" => [
                    "Lương trung bình, dễ cân lương",
                    "Đá rất ổn định, giá vừa phải"
                ],
                "nhuoc_diem" => [
                    "Phải dùng các con hàng có thể cao"
                ],
                "cham_diem" => 8,
                "loi_khuyen" => "Nên dùng các con hàng có thẻ từ +8->13 đá sẽ ổn định hơn. Tuy nhiên giá sẽ cao."
            ],
        
            "SPL" => [
                "mua_the" => "SPL",
                "uu_diem" => [
                    "Lương thấp, dùng để cân lương",
                    "Dễ mua cầu thủ, giá rẻ"
                ],
                "nhuoc_diem" => [
                    "Chỉ số thấp",
                    "AI không thông minh"
                ],
                "cham_diem" => 5,
                "loi_khuyen" => "Chủ yếu dùng mùa này chỉ mua các vị trí như hậu về hoặc thủ môn để cân lương là chính. Chỉ dùng cho người chơi có tài chính eo hẹp."
            ],
        
            "ICONTM" => [
                "mua_the" => "ICONTM",
                "uu_diem" => [
                    "Chỉ số cao, AI thông minh",
                    "Dễ đá, dễ build đội hình"
                ],
                "nhuoc_diem" => [
                    "Giá đắt, khó mua hàng",
                    "Lương cao, khó cân lương"
                ],
                "cham_diem" => 10,
                "loi_khuyen" => "Mùa này dùng rất oke, Nhưng giá rất cao. Không dành cho anh em tài chính eo hẹp."
            ],
            "CC" => [
                "mua_the" => "CC",
                "uu_diem" => [
                    "Lương trung bình, dễ cân lương",
                    "Đá rất ổn định, giá vừa phải"
                ],
                "nhuoc_diem" => [
                    "Phải dùng các con hàng có thể cao"
                ],
                "cham_diem" => 8,
                "loi_khuyen" => "Nên dùng các con hàng có thẻ từ +8->13 đá sẽ ổn định hơn. Tuy nhiên giá sẽ cao."
            ],
        
            "23NG" => [
                "mua_the" => "23NG",
                "uu_diem" => [
                    "Lương trung bình, dễ cân lương",
                    "Đá rất ổn định, giá vừa phải"
                ],
                "nhuoc_diem" => [
                    "Phải dùng các con hàng có thể cao"
                ],
                "cham_diem" => 8,
                "loi_khuyen" => "Nên dùng các con hàng có thẻ từ +8->13 đá sẽ ổn định hơn. Tuy nhiên giá sẽ cao. ."
            ],
        
            "BDO" => [
                "mua_the" => "BDO",
                "uu_diem" => [
                    "Lương trung bình, dễ cân lương",
                    "Đá rất ổn định"
                ],
                "nhuoc_diem" => [
                    "Giá cao nhưng chỉ số không được đẹp"
                ],
                "cham_diem" => 8,
                "loi_khuyen" => "Nên dùng. Kinh tế ít build team color bạc mùa này đá ổn. Hơi khó săn hàng."
            ],
        
            "FA" => [
                "mua_the" => "FA",
                "uu_diem" => [
                    "Lương thấp, dùng để cân lương",
                    "Dễ mua cầu thủ, giá rẻ"
                ],
                "nhuoc_diem" => [
                    "Chỉ số thấp",
                    "AI không thông minh"
                ],
                "cham_diem" => 5,
                "loi_khuyen" => "Chủ yếu dùng mùa này chỉ mua các vị trí như hậu về hoặc thủ môn để cân lương là chính. Chỉ dùng cho người chơi có tài chính eo hẹp."
            ],
        
            "LOL" => [
                "mua_the" => "LOL",
                "uu_diem" => [
                    "Lương thấp, dùng để cân lương",
                    "Dễ mua cầu thủ, giá rẻ"
                ],
                "nhuoc_diem" => [
                    "Chỉ số thấp",
                    "AI không thông minh"
                ],
                "cham_diem" => 5,
                "loi_khuyen" => "Chủ yếu dùng mùa này chỉ mua các vị trí như hậu về hoặc thủ môn để cân lương là chính. Chỉ dùng cho người chơi có tài chính eo hẹp."
            ],
        
            "OTW" => [
                "mua_the" => "OTW",
                "uu_diem" => [
                    "Lương thấp, dùng để cân lương",
                    "Dễ mua cầu thủ, giá rẻ"
                ],
                "nhuoc_diem" => [
                    "Chỉ số thấp",
                    "AI không thông minh"
                ],
                "cham_diem" => 5,
                "loi_khuyen" => "Chủ yếu dùng mùa này chỉ mua các vị trí như hậu về hoặc thủ môn để cân lương là chính. Chỉ dùng cho người chơi có tài chính eo hẹp."
            ],
        
            "MOG" => [
                "mua_the" => "MOG",
                "uu_diem" => [
                    "Lương thấp, dùng để cân lương",
                    "Dễ mua cầu thủ, giá rẻ"
                ],
                "nhuoc_diem" => [
                    "Chỉ số thấp",
                    "AI không thông minh"
                ],
                "cham_diem" => 5,
                "loi_khuyen" => "Chủ yếu dùng mùa này chỉ mua các vị trí như hậu về hoặc thủ môn để cân lương là chính. Chỉ dùng cho người chơi có tài chính eo hẹp."
            ],
        
            "LN" => [
                "mua_the" => "LN",
                "uu_diem" => [
                    "Lương trung bình, dễ cân lương",
                    "Đá rất ổn định, giá vừa phải"
                ],
                "nhuoc_diem" => [
                    "Phải dùng các con hàng có thể cao"
                ],
                "cham_diem" => 8,
                "loi_khuyen" => "Nên dùng các con hàng có thẻ từ +8->13 đá sẽ ổn định hơn. Tuy nhiên giá sẽ cao."
            ],
        
            "BLD" => [
                "mua_the" => "BLD",
                "uu_diem" => [
                    "Lương trung bình, dễ cân lương",
                    "Đá rất ổn định, giá vừa phải"
                ],
                "nhuoc_diem" => [
                    "Phải dùng các con hàng có thể cao"
                ],
                "cham_diem" => 8,
                "loi_khuyen" => "Nên dùng các con hàng có thẻ từ +8->13 đá sẽ ổn định hơn. Tuy nhiên giá sẽ cao."
            ],
        
            "MDL" => [
                "mua_the" => "MDL",
                "uu_diem" => [
                    "Lương trung bình, dễ cân lương",
                    "Đá rất ổn định, giá vừa phải"
                ],
                "nhuoc_diem" => [
                    "Phải dùng các con hàng có thể cao"
                ],
                "cham_diem" => 8,
                "loi_khuyen" => "Nên dùng các con hàng có thẻ từ +8->13 đá sẽ ổn định hơn. Tuy nhiên giá sẽ cao."
            ],
        
            "JNM" => [
                "mua_the" => "JNM",
                "uu_diem" => [
                    "Lương trung bình, dễ cân lương",
                    "Đá rất ổn định, giá vừa phải"
                ],
                "nhuoc_diem" => [
                    "Phải dùng các con hàng có thể cao"
                ],
                "cham_diem" => 7,
                "loi_khuyen" => "Nên dùng các con hàng có thẻ từ +8->13 đá sẽ ổn định hơn. Tuy nhiên giá sẽ cao."
            ],

            "23HR" => [
                "mua_the" => "23HR",
                "uu_diem" => [
                    "Lương trung bình, dễ cân lương",
                    "Đá rất ổn định, giá vừa phải"
                ],
                "nhuoc_diem" => [
                    "Phải dùng các con hàng có thể cao"
                ],
                "cham_diem" => 8,
                "loi_khuyen" => "Nên dùng các con hàng có thẻ từ +8->13 đá sẽ ổn định hơn. Tuy nhiên giá sẽ cao."
            ],
        
            "24TOTY" => [
                "mua_the" => "24TOTY",
                "uu_diem" => [
                    "Lương trung bình, dễ cân lương",
                    "Đá rất ổn định, giá vừa phải"
                ],
                "nhuoc_diem" => [
                    "Phải dùng các con hàng có thể cao"
                ],
                "cham_diem" => 8,
                "loi_khuyen" => "Nên dùng các con hàng có thẻ từ +8->13 đá sẽ ổn định hơn. Tuy nhiên giá sẽ cao."
            ],
        
            "CFA" => [
                "mua_the" => "CFA",
                "uu_diem" => [
                    "Lương trung bình, dễ cân lương",
                    "Đá rất ổn định, giá vừa phải"
                ],
                "nhuoc_diem" => [
                    "Phải dùng các con hàng có thể cao"
                ],
                "cham_diem" => 8,
                "loi_khuyen" => "Nên dùng các con hàng có thẻ từ +8->13 đá sẽ ổn định hơn. Tuy nhiên giá sẽ cao."
            ],
        
            "24HR" => [
                "mua_the" => "24HR",
                "uu_diem" => [
                    "Lương trung bình, dễ cân lương",
                    "Đá rất ổn định, giá vừa phải"
                ],
                "nhuoc_diem" => [
                    "Phải dùng các con hàng có thể cao"
                ],
                "cham_diem" => 8,
                "loi_khuyen" => "Nên dùng các con hàng có thẻ từ +8->13 đá sẽ ổn định hơn. Tuy nhiên giá sẽ cao."
            ],
        
            "22TOTY" => [
                "mua_the" => "22TOTY",
                "uu_diem" => [
                    "Lương trung bình, dễ cân lương",
                    "Đá rất ổn định, giá vừa phải"
                ],
                "nhuoc_diem" => [
                    "Phải dùng các con hàng có thể cao"
                ],
                "cham_diem" => 8,
                "loi_khuyen" => "Nên dùng các con hàng có thẻ từ +8->13 đá sẽ ổn định hơn. Tuy nhiên giá sẽ cao."
            ],
        
            "19TOTY" => [
                "mua_the" => "19TOTY",
                "uu_diem" => [
                    "Lương thấp, dễ cân lương",
                    "Đá rất ổn định, giá vừa phải"
                ],
                "nhuoc_diem" => [
                    "Phải dùng các con hàng có thể cao"
                ],
                "cham_diem" => 7,
                "loi_khuyen" => "NNên dùng các con hàng có thẻ từ +8->13 đá sẽ ổn định hơn. Tuy nhiên giá sẽ cao."
            ],
        
            "23TOTY" => [
                "mua_the" => "23TOTY",
                "uu_diem" => [
                    "Lương thấp, dễ cân lương",
                    "Đá rất ổn định, giá vừa phải"
                ],
                "nhuoc_diem" => [
                    "Phải dùng các con hàng có thể cao"
                ],
                "cham_diem" => 7,
                "loi_khuyen" => "Nên dùng các con hàng có thẻ từ +8->13 đá sẽ ổn định hơn. Tuy nhiên giá sẽ cao."
            ],
        
            "25TOTY" => [
                "mua_the" => "25TOTY",
                "uu_diem" => [
                    "Lương trung bình, dễ build team",
                    "Đá rất ổn định, giá vừa phải"
                ],
                "nhuoc_diem" => [
                    "Phải dùng các con hàng có thể cao"
                ],
                "cham_diem" => 7,
                "loi_khuyen" => "Nên dùng."
            ],
        
            "20TOTY" => [
                "mua_the" => "20TOTY",
                "uu_diem" => [
                    "Lương thấp, dễ cân lương",
                    "Đá rất ổn định, giá vừa phải"
                ],
                "nhuoc_diem" => [
                    "Phải dùng các con hàng có thể cao"
                ],
                "cham_diem" => 7,
                "loi_khuyen" => "Nên dùng, nhưng ít hàng nên đá số phải bù tiền."
            ],
        
            "21TOTY" => [
                "mua_the" => "21TOTY",
                "uu_diem" => [
                    "Lương thấp, dễ cân lương",
                    "Đá rất ổn định, giá vừa phải"
                ],
                "nhuoc_diem" => [
                    "Phải dùng các con hàng có thể cao"
                ],
                "cham_diem" => 7,
                "loi_khuyen" => "Nên dùng, ít hàng nên đá số phải bù tiền."
            ],
        
            "18TOTY" => [
                "mua_the" => "18TOTY",
                "uu_diem" => [
                    "Lương thấp, dễ cân lương",
                    "Đá rất ổn định, giá vừa phải"
                ],
                "nhuoc_diem" => [
                    "Phải dùng các con hàng có thể cao"
                ],
                "cham_diem" => 7,
                "loi_khuyen" => "Nên dùng, ít hàng nên đá số phải bù tiền."
            ],
        
            "FCA" => [
                "mua_the" => "FCA",
                "uu_diem" => [
                    "Chỉ số cao, AI thông minh",
                    "Đá rất tốt, dễ build team"
                ],
                "nhuoc_diem" => [
                    "Lương cao, khó cân lương",
                    "Giá cao"
                ],
                "cham_diem" => 9,
                "loi_khuyen" => "Nên dùng, giá cao nên chỉ build đc team color bạc. khó build đc team color vàng."
            ],

            "24UCL" => [
                "mua_the" => "24UCL",
                "uu_diem" => [
                    "Lương trung bình, dễ cân lương",
                    "Đá rất ổn định, giá vừa phải"
                ],
                "nhuoc_diem" => [
                    "Hàng hiếm, khó mua hàng"
                ],
                "cham_diem" => 8,
                "loi_khuyen" => "Nên dùng. Kinh tế ít build team color bạc mùa này đá ổn. Hơi khó săn hàng."
            ],
        
            "26TN" => [
                "mua_the" => "26TN (26TOTY_N)",
                "uu_diem" => [
                    "Chỉ số cao, AI thông minh",
                    "Dễ đá, dễ build đội hình"
                ],
                "nhuoc_diem" => [
                    "Lương cao, khó cân lương",
                    "Giá cao, build team color vàng rất khó"
                ],
                "cham_diem" => 9,
                "loi_khuyen" => "Nên dùng. Dành cho game thủ build team color bạc."
            ],
        
            "26TY" => [
                "mua_the" => "26TY",
                "uu_diem" => [
                    "Chỉ số cao, AI thông minh",
                    "Dễ đá, dễ build đội hình"
                ],
                "nhuoc_diem" => [
                    "Lương cao, khó cân lương",
                    "Giá cao, build team color vàng rất khó"
                ],
                "cham_diem" => 9,
                "loi_khuyen" => "Nên dùng. Dành cho game thủ build team color bạc."
            ],
        
            "WS" => [
                "mua_the" => "WS",
                "uu_diem" => [
                    "Chỉ số cao, AI thông minh",
                    "Dễ đá, dễ build đội hình"
                ],
                "nhuoc_diem" => [
                    "Lương cao, khó cân lương",
                    "Giá cao, build team color vàng rất khó"
                ],
                "cham_diem" => 9,
                "loi_khuyen" => "Nên dùng. Dành cho game thủ build team color bạc. Nên mua hàng ở vị trí tiền đạo + tiền vệ."
            ],
        
            "DCB" => [
                "mua_the" => "DCB",
                "uu_diem" => [
                    "Lương trung bình, dễ cân lương",
                    "Đá rất ổn định, giá vừa phải"
                ],
                "nhuoc_diem" => [
                    "Hàng hiếm, khó mua hàng"
                ],
                "cham_diem" => 8,
                "loi_khuyen" => "Nên dùng. Giá ổn, build team color vàng hầu như phải bù tiền."
            ],
        
            "FAC" => [
                "mua_the" => "FAC",
                "uu_diem" => [
                    "Chỉ số cao, AI thông minh",
                    "Dễ đá, dễ build đội hình"
                ],
                "nhuoc_diem" => [
                    "Lương cao, khó cân lương",
                    "Giá cao, build team color vàng rất khó"
                ],
                "cham_diem" => 9,
                "loi_khuyen" => "Nên dùng. Nên mua hàng ở vị trí tiền đạo + tiền vệ."
            ],
        
            "CH" => [
                "mua_the" => "CH",
                "uu_diem" => [
                    "Chỉ số cao, AI thông minh",
                    "Dễ đá, dễ build đội hình"
                ],
                "nhuoc_diem" => [
                    "Lương cao, khó cân lương",
                    "Giá cao, build team color vàng rất khó"
                ],
                "cham_diem" => 9,
                "loi_khuyen" => "Nên dùng. Nên mua hàng ở vị trí tiền đạo + tiền vệ."
            ],
        
            "LE" => [
                "mua_the" => "LE",
                "uu_diem" => [
                    "Lương trung bình, dễ cân lương",
                    "Đá rất ổn định, giá vừa phải"
                ],
                "nhuoc_diem" => [
                    "Phải dùng các con hàng có thể cao"
                ],
                "cham_diem" => 8,
                "loi_khuyen" => "Nên dùng, build team color vàng ổn."
            ],
        
            "WB" => [
                "mua_the" => "WB",
                "uu_diem" => [
                    "Lương trung bình, dễ cân lương",
                    "Đá rất ổn định, giá vừa phải"
                ],
                "nhuoc_diem" => [
                    "Phải dùng các con hàng có thể cao"
                ],
                "cham_diem" => 8,
                "loi_khuyen" => "Nên dùng. Kinh tế ít build team color bạc mùa này đá ổn. Hơi khó săn hàng."
            ],
        
            "25HR" => [
                "mua_the" => "25HR",
                "uu_diem" => [
                    "Lương trung bình, dễ cân lương",
                    "Đá rất ổn định, giá vừa phải"
                ],
                "nhuoc_diem" => [
                    "Phải dùng các con hàng có thể cao"
                ],
                "cham_diem" => 8,
                "loi_khuyen" => "Nên dùng."
            ],
        
            "NO7" => [
                "mua_the" => "NO7",
                "uu_diem" => [
                    "Lương trung bình, dễ cân lương",
                    "Đá rất ổn định, giá vừa phải"
                ],
                "nhuoc_diem" => [
                    "Phải dùng các con hàng có thể cao"
                ],
                "cham_diem" => 8,
                "loi_khuyen" => "Nên dùng."
            ],

            "25DP" => [
                "mua_the" => "25DP",
                "uu_diem" => [
                    "Lương trung bình, dễ cân lương",
                    "Đá rất ổn định, giá vừa phải"
                ],
                "nhuoc_diem" => [
                    "Phải dùng các con hàng có thể cao"
                ],
                "cham_diem" => 8,
                "loi_khuyen" => "Nên dùng."
            ],
        
            "25IM_SP" => [
                "mua_the" => "25IM SP",
                "uu_diem" => [
                    "Lương trung bình, dễ cân lương",
                    "Đá rất ổn định, giá vừa phải"
                ],
                "nhuoc_diem" => [
                    "Phải dùng các con hàng có thể cao"
                ],
                "cham_diem" => 8,
                "loi_khuyen" => "Nên dùng."
            ],
        
            "25IM_FB" => [
                "mua_the" => "25IM FB",
                "uu_diem" => [
                    "Lương trung bình, dễ cân lương",
                    "Đá rất ổn định, giá vừa phải"
                ],
                "nhuoc_diem" => [
                    "Phải dùng các con hàng có thể cao"
                ],
                "cham_diem" => 8,
                "loi_khuyen" => "Nên dùng."
            ],
        
            "24LIVE" => [
                "mua_the" => "24LIVE",
                "uu_diem" => [
                    "Giá rẻ, lương thấp",
                    "Dùng cân lương đội hình tốt"
                ],
                "nhuoc_diem" => [
                    "Chỉ số thấp, AI không thông minh",
                    "GK cân lương build team color vàng giá cao"
                ],
                "cham_diem" => 6,
                "loi_khuyen" => "Dùng GK cân lương là chủ yếu."
            ],
        
            "25 LIVE" => [
                "mua_the" => "25LIVE",
                "uu_diem" => [
                    "Giá rẻ, lương thấp",
                    "Dùng cân lương đội hình tốt"
                ],
                "nhuoc_diem" => [
                    "Chỉ số thấp, AI không thông minh",
                    "GK cân lương build team color vàng giá cao"
                ],
                "cham_diem" => 6,
                "loi_khuyen" => "Dùng GK cân lương là chủ yếu."
            ],
        
            "25PL" => [
                "mua_the" => "25PL",
                "uu_diem" => [
                    "Giá rẻ, lương thấp",
                    "Thủ môn và hậu vệ dùng cân lương đội hình tốt"
                ],
                "nhuoc_diem" => [
                    "Chỉ số thấp, AI không thông minh",
                    "GK cân lương build team color vàng giá cao"
                ],
                "cham_diem" => 6,
                "loi_khuyen" => "Tạm được."
            ],
        
            "24PL" => [
                "mua_the" => "24PL",
                "uu_diem" => [
                    "Giá rẻ, lương thấp",
                    "Dùng cân lương đội hình tốt"
                ],
                "nhuoc_diem" => [
                    "Chỉ số thấp, AI không thông minh"
                ],
                "cham_diem" => 6,
                "loi_khuyen" => "Tạm được."
            ],
        
            "23PL" => [
                "mua_the" => "23PL",
                "uu_diem" => [
                    "Giá rẻ, lương thấp",
                    "Dùng cân lương đội hình tốt"
                ],
                "nhuoc_diem" => [
                    "Chỉ số thấp, AI không thông minh"
                ],
                "cham_diem" => 6,
                "loi_khuyen" => "Tạm được."
            ],
        
            "25TS" => [
                "mua_the" => "25TS",
                "uu_diem" => [
                    "Chỉ số cao, AI thông minh",
                    "Dễ đá, dễ build đội hình"
                ],
                "nhuoc_diem" => [
                    "Lương cao, khó cân lương",
                    "Giá cao, build team color vàng rất khó"
                ],
                "cham_diem" => 9,
                "loi_khuyen" => "Nên dùng. Nên mua các vị trí tiền đạo và tiền vệ."
            ]
        
        ];
        if(isset($data[$muaThe])) {
            return $data[$muaThe];
        }
        return [];
    }
}
