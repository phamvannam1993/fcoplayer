<?php
error_reporting(1);
defined('BASEPATH') or exit('No direct script access allowed');
class Person extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model(['MPerson', 'MQuestion', 'MTournament', 'Squad_model', 'MPlayer', 'MPageMeta', 'MPersonTournament', 'MPersonBlog', 'MPersonInfo', 'MTraits', 'MTraitPerson', 'MCountry', 'MNation', 'MTeam', 'MSkill', 'MLeague', 'Madmin']);
        $this->load->database();
        $this->load->helper(array('form', 'url'));
        $this->load->helper(['url', 'func_helper', 'images']);
        $this->load->helper('cookie');
        $this->load->driver('cache', [
            'adapter' => 'file',
            'backup'  => 'file'
        ]);
    }

    public function copyData()
    {
        $country = $this->MCountry->get([]);
        foreach ($country as $item) {
            // for($page = 4; $page < 100; $page++) {
            $slug = $this->slug($item["name"]);
            $this->MCountry->update($item["id"], ["slug" => $slug]);
            // $slug = $slug."-".$item["country_id"];
            // $url = "https://fo4s.com/fo4-team-color/spain-710?page=".$page;
            // $response = file_get_contents($url);
            // $data = json_decode($response, true);
            // foreach($data["result"] as $key => $dt) {
            //     $check = $this->MPerson->getOneBy(["person_id" => $dt["id"]]);
            //     $dt["person_id"] = $dt["id"];
            //     unset($dt["id"]);
            //     $dt["position"] = json_encode($dt["position"]);
            //     $dt["properties"] = json_encode($dt["properties"]);

            //     if(empty($check)) {
            //         $thumPath = "assets/images/persons/".$dt["person_id"].".png";
            //         $thumb = $dt["thumb"];
            //         file_put_contents($thumPath, file_get_contents($thumb));
            //         $dt["thumb"] = $thumPath;
            //         $this->MPerson->insert($dt);
            //         $urlNew = "https://fo4s.com/ajax?action=player_popup&id=".$dt["person_id"];
            //         $response = file_get_contents($urlNew);
            //         $dataNew = json_decode($response, true);
            //         unset($dataNew["id"]);
            //         $dataNew["general_stats"] = json_encode($dataNew["general_stats"]);
            //         $dataNew["properties"] = json_encode($dataNew["properties"]);
            //         $dataNew["person_id"] = $dt["person_id"];
            //         $checkNew = $this->MPersonInfo->getOneBy(["person_id" => $dt["person_id"]]);
            //         if(!$checkNew) {
            //             $this->MPersonInfo->insert($dataNew);
            //         }
            //     } else {
            //         // $url = "http://localhost:8002/?tab=".$dt["person_id"];
            //         // $response = file_get_contents($url);
            //         // var_dump($dt["person_id"]);die;
            //         // $this->MPerson->update($check ->id, ["position_items" => json_encode($position_items)]);
            //         // $this->MPerson->update($check ->id, $dt);
            //         // $urlNew = "https://fo4s.com/ajax?action=player_popup&id=".$dt["person_id"];
            //         // $response = file_get_contents($urlNew);
            //         // $dataNew = json_decode($response, true);
            //         // unset($dataNew["id"]);
            //         // $dataNew["general_stats"] = json_encode($dataNew["general_stats"]);
            //         // $dataNew["properties"] = json_encode($dataNew["properties"]);
            //         // $dataNew["person_id"] = $dt["person_id"];
            //         // $checkNew = $this->MPersonInfo->getOneBy(["person_id" => $dt["person_id"]]);
            //         // if(!$checkNew) {
            //         //     $this->MPersonInfo->insert($dataNew);
            //         // }
            //     }
            // }
            // }
        }
    }

    public function update()
    {
        $position_items = $this->input->post("position_items");
        $id = $this->input->post("id");
        $person = $this->MPerson->getOneBy(["person_id" => $id]);
        $this->MPerson->update($person->id, ["position_items" => $position_items]);
    }

    public function apiList()
    {
        $limit = $this->input->post("limit");
        $page = $this->input->post("page");
        $lists = $this->MPerson->getList(["limit" => $limit, "offset" => 0]);
        // $list = [];
        // foreach($lists as $item) {
        //    $slug = $this->slug($item["name"]);
        //    $this->MPerson->update($item["id"], ["slug" => $slug]);
        // }
        echo json_encode(["data" => $lists]);
    }

    function slug($str)
    {
        $str = trim(mb_strtolower($str)); // Chuyển thành chữ thường

        // Danh sách ký tự có dấu và không dấu
        $unicode = [
            'a' => 'á|à|ả|ã|ạ|ă|ắ|ằ|ẳ|ẵ|ặ|â|ấ|ầ|ẩ|ẫ|ậ',
            'd' => 'đ',
            'e' => 'é|è|ẻ|ẽ|ẹ|ê|ế|ề|ể|ễ|ệ',
            'i' => 'í|ì|ỉ|ĩ|ị',
            'o' => 'ó|ò|ỏ|õ|ọ|ô|ố|ồ|ổ|ỗ|ộ|ơ|ớ|ờ|ở|ỡ|ợ',
            'u' => 'ú|ù|ủ|ũ|ụ|ư|ứ|ừ|ử|ữ|ự',
            'y' => 'ý|ỳ|ỷ|ỹ|ỵ'
        ];

        foreach ($unicode as $nonAccent => $accented) {
            $str = preg_replace("/($accented)/i", $nonAccent, $str);
        }

        $str = preg_replace('/[^a-z0-9-\s]/', '', $str); // Xóa ký tự đặc biệt
        $str = preg_replace('/[\s]+/', '-', $str); // Thay khoảng trắng bằng dấu "-"
        $str = trim($str, '-'); // Xóa dấu "-" thừa ở đầu và cuối

        return $str;
    }

    public function convertName($str)
    {
        $str = trim($str);
        $str = mb_strtolower($str, 'UTF-8');
    
        // Nếu có ext-intl thì tách dấu ra (NFD)
        if (class_exists('Normalizer')) {
            $str = Normalizer::normalize($str, Normalizer::FORM_D);
        }
    
        // Xoá dấu kết hợp (accents) => Ç, ğ, ö, ü, ş... sẽ về C, g, o, u, s...
        $str = preg_replace('/\p{Mn}+/u', '', $str);
    
        // Xử lý vài ký tự "khó" không phải dấu kết hợp
        $str = str_replace(
            ['đ', 'Đ', 'ı', 'İ'],
            ['d', 'd', 'i', 'i'],
            $str
        );
    
        // (Tuỳ chọn) Chuẩn hoá ký tự phân tách: giữ chữ + số + khoảng trắng
        $str = preg_replace('/[^a-z0-9\s]/u', ' ', $str);
        $str = preg_replace('/\s+/u', ' ', $str);
    
        return trim($str);
    }

    public function getHtml($personId)
    {
        $person = $this->MPerson->getOneBy(["person_id" => $personId]);
        $url = "https://fo4player.top/p" . $personId;
        $response = file_get_contents($url, true);
        $resArr = explode('<div class="d-lg-flex justify-content-between">', $response);
        $resArr2 = explode('<div id="thecomment" class="shadow block-border">', $resArr[1]);
        $position_items = $resArr2[0];
        echo $position_items;
    }

    public function detail($slug, $slug2)
    {
        $tournament = $this->MTournament->getOneBy(["slug" => $slug2]);
        if (!$tournament) {
            set_status_header(404);
            return $this->load->view('errors/html/error_404');
        }
        $person = $this->MPersonTournament->getOneBy(["slug" => $slug, 'class_id' => $tournament->tournament_id]);
        if (!$person) {
            set_status_header(404);
            return $this->load->view('errors/html/error_404');
        }
        $person->pos_name = "";
        $person->pos_name_short = "";
        $point = 0;
        $comment = '';
        $question2 = [];
        if (!empty($person->positions)) {

            $properties = json_decode($person->positions, true);
            if(isset($properties[0])) {
              $propertie = $properties[0]; // Giả sử properties là mảng PHP
            } else {
              $propertie = $properties;
            }
            $person->positions = json_decode($person->positions, true);
            $person->pos_name = MPersonBlog::getPosition($propertie['name']);
            $person->pos_name_short = $propertie['name'];

            $general_stats = json_decode($person->general_stats, true);
            
            $dataIndex = [
                'chon_vi_tri' => $person->positioning + 3,
                'dut_diem' => $person->finishing + 3,
                'suc_manh' => $person->strength + 3,
                'chuyen_bong' => isset($general_stats[1445]) ? $general_stats[1445] + 3 : 0,
                'sut_xa' => $person->longshots + 3,
                'tat_bong' => $person->crossing + 3,
                'kem_nguoi' => $person->marking + 3,
                'toc_do' => $person->sprintspeed + 3,
                'bat_bong' => $person->gkhandling + 3,
                'phan_xa' => $person->gkreflexes + 3,
                'tm_vi_tri' => $person->gkpositioning + 3,
            ];
            $dataPoint = $this->MPersonTournament->getScoreByPositionAndOVR($propertie['name'], $person->ovr+3, $person->short_name, $tournament->short_name, $dataIndex);
            $point = $dataPoint['point'];
            $comment = $dataPoint['comment'];
            $question2 = $dataPoint['questions'];
        }
        $data['question2'] = $question2;
        $data['comment'] = $comment;
        $l_foot = $person->l_foot;
        $r_foot = $person->r_foot;
        $foot = 'two';
        $textFoot = 'Hai chân';
        if ($l_foot > $r_foot) {
            $textFoot = "Chân trái";
            $foot = 'left';
        } elseif ($r_foot > $l_foot) {
            $textFoot = "Chân phải";
            $foot = 'right';
        } 
        $data['foot'] = $foot;
        $data['textFoot'] = $textFoot;
        $person->position = json_decode($person->position , true);
        $data["person"] = $person;

        if (!$person) {
            set_status_header(404);
            return $this->load->view('errors/html/error_404');
            return redirect("/");
        }
        $traitPersons = $this->MTraitPerson->get(["person_id" =>  $person->person_id]);
        $traitPersonNews = [];
        for ($i = 0; $i < count($traitPersons); $i++) {
            $traitPersonNews[$traitPersons[$i]["trait_id"]]["trait"] = $this->MTraits->getOneBy(["traits_id" => $traitPersons[$i]["trait_id"]]);
        }
        $traitPersons = [];
        foreach($traitPersonNews as $traitPersonNew) {
            $traitPersons[] = $traitPersonNew;
        }
        $data["point"] = $point;
        $data["traitPersons"] = $traitPersons;
        $listPerson = $this->MPersonTournament->get(["name" =>  $person->person_name]);
        $listPersons = [];
        $tongChiSo = 0;
        $tongChiSoMuaHienTai = 0;
        for ($i = 0; $i < count($listPerson); $i++) {
            $personItem =  $this->MPersonTournament->getOneBy(["person_id" => $listPerson[$i]["person_id"]]);
            if($listPerson[$i]["class_id"] != $person->class_id) {
                $listPerson[$i]["tournament"] = $this->MTournament->getOneBy(["tournament_id" => $listPerson[$i]["class_id"]]);
                $total = $this->getTotalAttr($personItem);
                if($tongChiSo <  $total) {
                    $tongChiSo = $total;
                    $listPerson[$i]["tongChiSo"] = $tongChiSo;
                }
                $listPersons[] = $listPerson[$i];
            } else {
                $tongChiSoMuaHienTai = $this->getTotalAttr($personItem);
            }
        }
        $data["tournament"] = $this->MTournament->getOneBy(["tournament_id" => $person->class_id]);
        $dataParams = [
            'base_url'         => base_url(),
            'current_page_url' => current_url(),
            'player_name'      => $person->person_name,
            'season'           =>  $data["tournament"]->short_name,
            'position'         => $person->pos_name_short,
            'position_slug'    => strtolower($person->pos_name_short),
            'hub_slug'         => $person->slug,
            'avatar_url'       => 'https://cdn.fcoplayers.com/assets/images/persons/'.$person->person_id.'.png',
            'ovr_score'        => $person->ovr + 3,
            'rating_score'     => 9.6,
            "created_date" => date('d-m-Y', strtotime($person->created_at)),
            "updated_date" => date('d-m-Y', strtotime($person->updated_at))
        ];
        $data['schema'] = '<script type="application/ld+json">'.$this->generatePlayerSchema($dataParams).'</script>';
      
        $data["club"] =  isset($person->club_id) && !empty($person->club_id) ? $this->MCountry->getOneBy(["country_id" => $person->club_id]) : '';
        $data["questions"] = $this->MQuestion->get();
        $data["listPerson"] = $listPersons;
        $data["tongChiSo"] = $tongChiSo;
        $data["tongChiSoMuaHienTai"] = $tongChiSoMuaHienTai;
        $data['levelType1'] = $this->MPersonTournament->levelType1();
        $data["country"] = $this->MCountry->getOneBy(["country_id" => $person->nation_id]);
        $data["pos_all"] = json_decode($person->pos_all, true);
        $person->build = $this->MPerson->getNameBuild($person->build_id);
        $person->fame = $this->MPerson->getNameFame($person->fame_id);
        $data['attributes'] = ['sprintspeed', 'acceleration', 'finishing', 'shotpower', 'longshots', 'positioning', 'volleys', 'penalties', 'shortpassing', 'vision', 'crossing', 'longpassing', 'freekickaccuracy', 'curve', 'dribbling', 'ballcontrol', 'agility', 'balance', 'reactions', 'marking', 'standingtackle', 'interceptions', 'headingaccuracy', 'slidingtackle', 'strength', 'stamina', 'aggression', 'jumping', 'composure', 'gkdiving', 'gkhandling', 'gkkicking', 'gkreflexes', 'gkpositioning'];
        $data['attr_names'] = $this->attr_names();
        $data['positions'] = $this->positions();
        $data['persons'] = $this->getListPerson($person->class_id);
        $data['title'] = "$person->person_name $tournament->short_name : Full Chỉ Số, Traits & Review AI";
        $data["description"] = "Profile $person->person_name $tournament->short_name chuẩn xác. Tra cứu Max OVR, 5 sao chân nghịch, chỉ số ẩn (Traits) và Team Color. Xem review thực chiến & lối đá tối ưu (Meta)";
        if(!empty($person->title)) {
            $data['title'] = $person->title;
        }
        if(!empty($description->title)) {
            $data['description'] = $person->description;
        }
        $data['meta_image'] = '';
        $y = date("Y") - $person->bt_year;
        $data["year"] = $y;
       
        $data["keywords"] = "Chỉ số cầu thủ $person->person_name fo4, dữ liệu cầu thủ $person->person_name fco, tra cứu chỉ số $person->person_name fo4";
        $data['canonical'] =full_path();
        $data["tab"] = 1;
        // $data["index"] = 1;
        $this->load->view('front-end/person/detail', $data);
    } 

    public function getListPerson($class_id) {
        $persons = $this->MPersonTournament->get(['limit' => 6, 'offset' => 0, 'class_id' => $class_id], 'id, short_name, image_url, person_id, bt_day, bt_month, bt_year, class_id, slug, person_name, club_id, position, positions, nation_id, weight, height, pay');
        $personArr = [];
        foreach($persons as $person) {
            $person['pos_name'] = "";
            if(!empty($person['positions'])) {
                $properties = json_decode($person['positions'], true);
                $propertie = $properties[0]; // Giả sử properties là mảng PHP
                $person['pos_name'] = MPersonBlog::getPosition($propertie['name']);
            }
            $tournament = $this->MTournament->getOneBy(["tournament_id" => $person['class_id']]);
            $person['tournament'] = $tournament;
            $country = $this->MCountry->getOneBy(["country_id" => $person['nation_id']]);
            if(!empty($country)) {
                $person['country_name'] = $country->name;
                $person['country_icon'] = "/assets/images/country/".$person['nation_id'].".png";
            }
            $icon_url = '';
            if (!empty($person['club_id'])) {
                $icon_url = "/assets/images/country/" . $person['club_id'] . ".png";
            } 
            $person['icon_clb'] = $icon_url;
            $personArr[] = $person;
        }
        return $personArr;
    }

    function generatePlayerSchema(array $params)
    {
        $schema = [
            "@context" => "https://schema.org",
            "@graph" => [
                [
                    "@type" => "ProfilePage",
                    "@id"   => $params['current_page_url'] . "#webpage",
                    "url"   => $params['current_page_url'],
                    "name"  => "{$params['player_name']} - {$params['season']} | FC Online Database",
                    "description" => "Chỉ số, giá trị và đánh giá chi tiết cho {$params['player_name']} mùa giải {$params['season']}. Xem OVR, chỉ số ẩn và build team tối ưu.",
                    "breadcrumb" => [
                        "@id" => $params['current_page_url'] . "#breadcrumb"
                    ],
                    "mainEntity" => [
                        "@id" => $params['current_page_url'] . "#person"
                    ]
                ],
                [
                    "@type" => "BreadcrumbList",
                    "@id"   => $params['current_page_url'] . "#breadcrumb",
                    "itemListElement" => [
                        [
                            "@type" => "ListItem",
                            "position" => 1,
                            "name" => "Trang chủ",
                            "item" => $params['base_url']
                        ],
                        [
                            "@type" => "ListItem",
                            "position" => 2,
                            "name" => "Database",
                            "item" => $params['base_url'] . "players/"
                        ],
                        [
                            "@type" => "ListItem",
                            "position" => 3,
                            "name" => "Tiền đạo ({$params['position']})",
                            "item" => $params['base_url'] . "players/?pos=" . $params['position_slug']
                        ],
                        [
                            "@type" => "ListItem",
                            "position" => 4,
                            "name" => $params['player_name'],
                            "item" => $params['base_url'] . "players/" . $params['hub_slug']
                        ],
                        [
                            "@type" => "ListItem",
                            "position" => 5,
                            "name" => $params['season'],
                            "item" => $params['current_page_url']
                        ]
                    ]
                ],
                [
                    "@type" => "Person",
                    "@id"   => $params['current_page_url'] . "#person",
                    "name"  => $params['player_name'],
                    "alternateName" => "{$params['player_name']} {$params['season']}",
                    "image" => $params['avatar_url'],
                    "url"   => $params['current_page_url'],
                    "affiliation" => [
                        "@type" => "SportsTeam",
                        "name" => "FC Online Database"
                    ],
                    "additionalProperty" => [
                        [
                            "@type" => "PropertyValue",
                            "name" => "Season",
                            "value" => $params['season']
                        ],
                        [
                            "@type" => "PropertyValue",
                            "name" => "Position",
                            "value" => $params['position']
                        ],
                        [
                            "@type" => "PropertyValue",
                            "name" => "OVR",
                            "value" => $params['ovr_score']
                        ]
                    ]
                ],
                [
                "@type" => "Product",
                "@id"   => $params['current_page_url'] . "#product",
                "name"  => "{$params['player_name']} Mùa {$params['season']}",
                "image" => $params['avatar_url'],
                "url"   => $params['current_page_url'],
                "category" => "Virtual Game Item - Player Card",
                "sku"   => "{$params['season']}-{$params['player_id']}", // Kết hợp mùa và ID cầu thủ
                "description" => "Chỉ số và giá trị của {$params['player_name']} mùa {$params['season']} trong FC Online.",
                "offers" => [
                    "@type" => "Offer",
                    "price" => $params['market_price'] ?? "0",
                    "priceCurrency" => "VND",
                    "priceValidUntil" => date('Y-m-d', strtotime('+7 days')),
                    "availability" => "https://schema.org/InStock",
                    "itemCondition" => "https://schema.org/NewCondition",
                    "description" => "Giá trị quy đổi tương đương dòng tiền trong hệ thống Game FC Online: " . number_format($params['market_price'] ?? 0) . " BP"
                ],
                // Kết nối Product với thực thể Person đã khai báo ở trên
                "mainEntityOfPage" => ["@id" => $params['current_page_url'] . "#webpage"]
            ],
                [
                    "@type" => "Review",
                    "@id"   => $params['current_page_url'] . "#review",
                    "itemReviewed" => [
                        "@id" => $params['current_page_url'] . "#person"
                    ],
                    "author" => [
                        "@type" => "Person",
                        "name" => "The Scout",
                        "url"  => $params['base_url'] . "about/the-scout"
                    ],
                    "reviewRating" => [
                        "@type" => "Rating",
                        "ratingValue" => $params['rating_score'],
                        "bestRating" => "10",
                        "worstRating" => "1"
                    ],
                    "datePublished" => $params['update_date'],
                    "reviewBody" => "Chuyên gia The Scout đánh giá: {$params['player_name']} là nhân tố Meta hàng đầu cho vị trí {$params['position']}."
                ],
                [
                    "@type" => "Dataset",
                    "@id"   => $params['current_page_url'] . "#dataset",
                    "name"  => "Stats Data: {$params['player_name']} {$params['season']}",
                    "description" => "Bộ chỉ số ingame chi tiết của {$params['player_name']}.",
                    "about" => [
                        "@id" => $params['current_page_url'] . "#person"
                    ],
                    "license" => $params['base_url'] . "terms",
                    "distribution" => [
                        "@type" => "DataDownload",
                        "contentUrl" => $params['current_page_url'],
                        "encodingFormat" => "text/html"
                    ]
                ]
            ]
        ];

        return json_encode($schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT);
    }

    function positions() {
        return [
            'ST' => 'Tiền đạo cắm',
            'CF' => 'Hộ công',
            'LW' => 'Tiền đạo cánh trái',
            'RW' => 'Tiền đạo cánh phải',
            'LF' => 'Tiền đạo lệch trái',
            'RF' => 'Tiền đạo lệch phải',
            'CAM' => 'Tiền vệ tấn công',
            'LM' => 'Tiền vệ trái',
            'RM' => 'Tiền vệ phải',
            'CM' => 'Tiền vệ trung tâm',
            'CDM' => 'Tiền vệ phòng ngự',
            'LWB' => 'Hậu vệ cánh trái (tấn công)',
            'RWB' => 'Hậu vệ cánh phải (tấn công)',
            'LB' => 'Hậu vệ trái',
            'RB' => 'Hậu vệ phải',
            'CB' => 'Trung vệ',
            'GK' => 'Thủ môn',
            'SW' => 'Trung vệ quét',
            'CBM' => 'Trung vệ quét (tấn công)',
            'CBR' => 'Trung vệ phải (phòng ngự)',
            'CBL' => 'Trung vệ trái (phòng ngự)'
        ];
    }

    function attr_names() {
        return [
            'sprintspeed' => 'Tốc độ',
            'acceleration' => 'Tăng tốc',
            'finishing' => 'Dứt điểm',
            'shotpower' => 'Lực sút',
            'longshots' => 'Sút xa',
            'positioning' => 'Chọn vị trí',
            'volleys' => 'Vô lê',
            'penalties' => 'Penalty',
            'shortpassing' => 'Chuyền ngắn',
            'vision' => 'Tầm nhìn',
            'crossing' => 'Tạt bóng',
            'longpassing' => 'Chuyền dài',
            'freekickaccuracy' => 'Đá phạt',
            'curve' => 'Sút xoáy',
            'dribbling' => 'Rê bóng',
            'ballcontrol' => 'Giữ bóng',
            'agility' => 'Khéo léo',
            'balance' => 'Thăng bằng',
            'reactions' => 'Phản ứng',
            'marking' => 'Kèm người',
            'standingtackle' => 'Lấy bóng',
            'interceptions' => 'Cắt bóng',
            'headingaccuracy' => 'Đánh đầu',
            'slidingtackle' => 'Xoạc bóng',
            'strength' => 'Sức mạnh',
            'stamina' => 'Thể lực',
            'aggression' => 'Quyết đoán',
            'jumping' => 'Nhảy',
            'composure' => 'Bình tĩnh',
            'gkdiving' => 'TM đổ người',
            'gkhandling' => 'TM bắt bóng',
            'gkkicking' => 'TM phát bóng',
            'gkreflexes' => 'TM phản xạ',
            'gkpositioning' => 'TM chọn vị trí'
        ];
    }

    function getSchema($person, $tournament, $listPerson) {
        $club = $this->MCountry->getOneBy(["country_id" => $person->club_id]);
        $country = $this->MCountry->getOneBy(["country_id" => $person->nation_id]);
        $statLabels = [
            1443 => "TỐC ĐỘ",
            1444 => "SÚT",
            1445 => "CHUYỀN BÓNG",
            1446 => "RÊ BÓNG",
            1447 => "PHÒNG THỦ",
            1448 => "THỂ CHẤT",
        ];
        $total = $this->getTotalAttr($person);
        $related = [];
        foreach($listPerson as $item) {
            // $related[] = [
            //     'name' => $item['person_name'].' mùa '.$item['tournament']->name,
            //     'url' => base_url('cau-thu/'.$item['slug'].'-mua-'.$item['tournament']->slug),
            // ];
            $related[] = [
                "url" =>  base_url('players/'.$item['slug'].'-mua-'.$item['tournament']->slug).'',
                "identifier" => $item['person_id'],
                "name" =>  $item['person_name'],
                "season" => $item['tournament']->name,
                "image" => 'https://cdn.fcoplayers.com/assets/images/persons/'.$item['person_id'].'.png',
                "sku" => $item['person_id'],
                "price" => $item['price'],
                "priceValidUntil" => date('d-m-Y'),
                "seller" =>  base_url(),
                "ratingValue" => $item['skill'],
                "ratingCount" => rand(100, 1000)
            ];
        }
        $data = [
            'url' => base_url('players/'.$person->slug.'-mua-'.$tournament->slug).'',
            'identifier' => $person->person_id,
            'name' => $person->person_name.' mùa '.$tournament->name,
            'description' => 'Thông tin chỉ số FO4 của '.$person->person_name.' mùa '.$tournament->name.': Chỉ số cơ bản, chỉ số ẩn, vị trí thi đấu, câu lạc bộ và đánh giá hiệu quả',
            'image' => 'https://cdn.fcoplayers.com/assets/images/persons/'.$person->person_id.'.png',
            'sku' => $person->person_id,
            'brandName' => 'FO4 Stats',
            'priceCurrency' => 'VND',
            'price' => $person->price,
            'sellerName' => base_url(),
            'additionalProperty' => [
                'Mùa thẻ' => $tournament->name,
                'Câu lạc bộ' =>  !empty($club) ? $club->name : '',
                'Quốc tịch' =>  !empty($country) ? $country->name : '',
                'Vị trí' => $person->pos_name,
                'Tổng chỉ số' => $total,
                'Tốc độ' => $statLabels[1443],
                'Sút' => $statLabels[1444],
                'Chuyền bóng' => $statLabels[1445],
                'Rê bóng' => $statLabels[1446],
                'Phòng thủ' => $statLabels[1447],
                'Thể chất' => $statLabels[1448],
            ],
            'reviews' => [$person->skill],
            'related' => $related
        ];
        return MPersonTournament::generateProductSchema($data);
    }

    public function getTotalAttr($person) {
        $total_point = 0;
        $attr_names = [
            'sprintspeed' => 'Tốc độ',
            'acceleration' => 'Tăng tốc',
            'finishing' => 'Dứt điểm',
            'shotpower' => 'Lực sút',
            'longshots' => 'Sút xa',
            'positioning' => 'Chọn vị trí',
            'volleys' => 'Vô lê',
            'penalties' => 'Penalty',
            'shortpassing' => 'Chuyền ngắn',
            'vision' => 'Tầm nhìn',
            'crossing' => 'Tạt bóng',
            'longpassing' => 'Chuyền dài',
            'freekickaccuracy' => 'Đá phạt',
            'curve' => 'Sút xoáy',
            'dribbling' => 'Rê bóng',
            'ballcontrol' => 'Giữ bóng',
            'agility' => 'Khéo léo',
            'balance' => 'Thăng bằng',
            'reactions' => 'Phản ứng',
            'marking' => 'Kèm người',
            'standingtackle' => 'Lấy bóng',
            'interceptions' => 'Cắt bóng',
            'headingaccuracy' => 'Đánh đầu',
            'slidingtackle' => 'Xoạc bóng',
            'strength' => 'Sức mạnh',
            'stamina' => 'Thể lực',
            'aggression' => 'Quyết đoán',
            'jumping' => 'Nhảy',
            'composure' => 'Bình tĩnh',
            'gkdiving' => 'TM đổ người',
            'gkhandling' => 'TM bắt bóng',
            'gkkicking' => 'TM phát bóng',
            'gkreflexes' => 'TM phản xạ',
            'gkpositioning' => 'TM chọn vị trí'
        ];

        foreach ($attr_names as $property => $label) {
            $base = isset($person->$property) ? $person->$property : 0;
            $level = 3; // mặc định level 3 khi load trang
            $total_point += $base + $level;
        }
        return  $total_point;
    }

    public function showDetail()
    {
        $personId = $this->input->post("person_id");
        $person = $this->MPerson->getOneBy(["person_id" => $personId]);
        if (!$person) {
            echo "";
            die;
        }
        $person_id = $person->person_id;
        $person_info = $this->MPersonInfo->getOneBy(["person_id" => $person_id]);
        if (!empty($person->position)) {
            $person->position = !empty($person->position) ? json_decode($person->position, true) : [];
        }
        if (!empty($person->properties)) {
            $person->properties = json_decode($person->properties, true);
        }
        $data["person"] = $person;
        $data["person_info"] = $person_info;
        if (!$person || !$person_info) {
            set_status_header(404);
            return $this->load->view('errors/html/error_404');
            return redirect("/");
        }
        $traitPersons = $this->MTraitPerson->get(["person_id" => $person_id]);
        for ($i = 0; $i < count($traitPersons); $i++) {
            $traitPersons[$i]["trait"] = $this->MTraits->getOneBy(["traits_id" => $traitPersons[$i]["trait_id"]]);
        }
        $data["traitPersons"] = $traitPersons;
        $listPerson = $this->MPerson->get(["name" =>  $person->name]);
        for ($i = 0; $i < count($listPerson); $i++) {
            $listPerson[$i]["tournament"] = $this->MTournament->getOneBy(["tournament_id" => $listPerson[$i]["class_id"]]);
        }
        $data["tournament"] = $this->MTournament->getOneBy(["tournament_id" => $person->class_id]);
        $data["listPerson"] = $listPerson;
        $data["country"] = $country = $this->MCountry->getOneBy(["country_id" => $person->country_id]);
        $person_info->build = $this->MPerson->getNameBuild($person_info->build_id);
        $person_info->fame = $this->MPerson->getNameFame($person_info->fame_id);
        $data["person_blog"] = $person_blog = $this->Madmin->get_by("person_name like '" . addslashes($person->name) . "'", "person_blog");
        $data['title'] = "$person->name FO4: Chỉ số, vị trí, mùa thẻ, sự nghiệp cầu thủ FC Online";
        $data['meta_image'] = $person->thumb;
        $y = date("Y") - $person->bt_year;
        $data["year"] = $y;
        $data["description"] = "Cầu thủ $person->name FO4 ($person->bt_day tháng $person->bt_month năm $person->bt_year), $y tuổi, $person->name hiện đang là một cầu thủ vô cùng ấn tượng của Quốc gia $country->name được sử dụng trong FO4 (FC Online).";
        $data["keywords"] = $person_blog['keyword'];
        $data['canonical'] = full_path();
        $this->load->view('front-end/person/show_detail', $data);
    }

    public function search()
    {
        $request = $this->input->post();

        $personId = isset($request['person_id']) ? (int) $request['person_id'] : 0;
        $cartId   = isset($request['cart_id']) ? (int) $request['cart_id'] : 0;

        if ($personId <= 0) {
            echo json_encode([
                'success' => false,
                'message' => 'person_id không hợp lệ'
            ]);
            return;
        }

        /*
        * Nếu increase_used_by_person chỉ để thống kê lượt dùng,
        * nên cân nhắc chuyển sang cron/job/log riêng để tránh lag khi search.
        */
        $this->MPersonTournament->increase_used_by_person($personId);

        /*
        * Tối ưu: lấy luôn person + tournament + country bằng 1 query
        */
        $person = $this->MPersonTournament->getPersonDetail($personId);


        if (empty($person)) {
            echo json_encode([
                'success' => false,
                'message' => 'Không tìm thấy cầu thủ'
            ]);
            return;
        }
        $person->tournament = [
            'name' => $person->tournament_name,
            'slug' => $person->tournament_slug,
            'card' => $person->tournament_card,
            'tournament_id' => $person->tournament_id,
        ];
        /*
        * Position name
        */
        $person->pos_name = '';

        if (!empty($person->positions)) {
            $positions = json_decode($person->positions, true);

            if (!empty($positions[0]['name'])) {
                $person->pos_name = MPersonTournament::getPosition($positions[0]['name']);
            }
        }

        /*
        * Country
        */
        $person->country_name = $person->country_name ?? '';
        $person->country_icon = '';

        if (!empty($person->nation_id)) {
            $person->country_icon = '/assets/images/country/' . $person->nation_id . '.png';
        }

        /*
        * Club icon
        * Lưu ý: code cũ đang dùng đường dẫn country cho club_id.
        * Nếu icon CLB nằm trong thư mục clubs thì nên dùng /assets/images/clubs/
        */
        $person->icon_clb = '';

        if (!empty($person->club_id)) {
            $person->icon_clb = '/assets/images/clubs/club' . $person->club_id . '.png';
        }

        /*
        * Decode position
        */
        $personPosition = [];

        if (!empty($person->position)) {
            $decodedPosition = json_decode($person->position, true);
            $personPosition = is_array($decodedPosition) ? $decodedPosition : [];
        }

        $person->position = $personPosition;
        $person->total_positions = $this->callPosition($personPosition);

        /*
        * Decode properties
        */
        if (!empty($person->properties)) {
            $decodedProperties = json_decode($person->properties, true);
            $person->properties = is_array($decodedProperties) ? $decodedProperties : [];
        } else {
            $person->properties = [];
        }

        /*
        * Nếu calcPlayerStats nặng, nên cache theo personId + cartId
        */
        $person->stats = $this->getCachedPlayerStats($person, $cartId);

        echo json_encode([
            'success' => true,
            'person' => $person
        ]);
    }

    private function getCachedPlayerStats($person, $cartId)
    {
        $cacheKey = 'player_stats_' . $person->person_id . '_' . $cartId;

        $cached = $this->cache->file->get($cacheKey);

        if ($cached !== false) {
            return $cached;
        }

        $stats = $this->calcPlayerStats($person, $cartId);

        /*
        * Cache 30 giây hoặc 60 giây là đủ để giảm lag khi nhiều người bấm cùng lúc.
        * Nếu dữ liệu stats thay đổi liên tục thì giảm xuống 10–15 giây.
        */
        $this->cache->file->save($cacheKey, $stats, 60);

        return $stats;
    }

    function calcPlayerStats($person, $cartId) {
        $general_stats = json_decode($person->general_stats, true);
        return [
            'toc_do' => isset($general_stats[1443]) && $cartId != 1  ? $general_stats[1443] + 3 : 0,
            'sut' => isset($general_stats[1444])  && $cartId != 1  ? $general_stats[1444] + 3 : 0,
            'chuyen_bong' => isset($general_stats[1445])  && $cartId != 1 ? $general_stats[1445] + 3 : 0,
            're_bong' => isset($general_stats[1446]) && $cartId != 1 ? $general_stats[1446] + 3 : 0,
            'phong_thu' => isset($general_stats[1447]) && $cartId != 1 ? $general_stats[1447] + 3 : 0,
            'the_chat' => isset($general_stats[1448]) && $cartId != 1 ? $general_stats[1448] + 3 : 0
        ];
    }    

    public function callPosition($positions) {
        $data = $positions;
        $fw_positions = ['st', 'cf', 'lw', 'rw', 'lf', 'rf'];
        $mf_positions = ['cm', 'cam', 'cdm', 'lm', 'rm'];
        $df_positions = ['cb', 'rb', 'lb', 'rwb', 'lwb', 'sw'];
        $fw_total = 0;
        $fw_count = 0;
        
        $mf_total = 0;
        $mf_count = 0;
        
        $df_total = 0;
        $df_count = 0;
   
        foreach ($data as $pos => $value) {
            if (in_array($pos, $fw_positions)) {
                $fw_total += $value;
                $fw_count++;
            } elseif (in_array($pos, $mf_positions)) {
                $mf_total += $value;
                $mf_count++;
            } elseif (in_array($pos, $df_positions)) {
                $df_total += $value;
                $df_count++;
            }
        }
        $fw = $fw_count > 0 ? round($fw_total / $fw_count) : 0;
        $mf = $mf_count > 0 ? round($mf_total / $mf_count) : 0;
        $df = $df_count > 0 ? round($df_total / $df_count) : 0;
        return [
            'fw' => $fw,
            'mf' => $mf,
            'df' => $df,
        ];
    }

    public function list()
    {
        $pageMeta = $this->MPageMeta->getOneBy(['url' => 'cau-thu']);
        $foot = $this->input->get('foot') ? $this->input->get('foot') : '';
        $pos = $this->input->get('pos') ? $this->input->get('pos') : '';
        $postId = $this->getPostIdBy($pos);
        $page = $this->input->get('page') ? $this->input->get('page') : 1;
        $data = $this->getPersonPage($page, 24, ['foot' => $foot, 'pos' => $postId]);

        $persons = $data['datas'];
        $data["title"] = !empty($pageMeta) ? $pageMeta->meta_title : '';
        $data["description"] =  !empty($pageMeta) ? $pageMeta->meta_des : '';
        $data["title_content"] = !empty($pageMeta) ? $pageMeta->title_content : '';
        $data["content"] = !empty($pageMeta) ? $pageMeta->content : '';
        $data["keywords"] = !empty($pageMeta) ? $pageMeta->keyword : '';
        $data["meta_image"] = 'https://cdn.fcoplayers.com/assets/images/fcoplayers-cau-thu.jpg';
        $data["schema"] = !empty($pageMeta) ? $pageMeta->schema : '';
        $data["pageMeta"] = $data['pageMeta'];
        $data["tab"] = 1;
        $data["cauthu"] = 1;
        $personArr = [];
        $players = [];
        foreach($persons as $person) {
          $person['pos_name'] = "";
          $general_stats = json_decode($person['general_stats'], true);
          $person['toc_do'] = isset($general_stats[1443]) ? $general_stats[1443] + 3 : 0;
          $person['sut'] = isset($general_stats[1444]) ? $general_stats[1444] + 3 : 0;
          $person['chuyen'] = isset($general_stats[1445]) ? $general_stats[1445] + 3 : 0;
          $person['re_bong'] = isset($general_stats[1446]) ? $general_stats[1446] + 3 : 0;
          if(!empty($person['positions'])) {
            $properties = json_decode($person['positions'], true);
            $propertie = $properties[0]; // Giả sử properties là mảng PHP
            $person['pos_name'] = MPersonTournament::getPosition($propertie['name']);
          }
          $tournament = $this->MTournament->getOneBy(["tournament_id" => $person['class_id']]);
          $person['tournament'] = $tournament;
          $country = $this->MCountry->getOneBy(["country_id" => $person['nation_id']]);
          if(!empty($country)) {
            $person['country_name'] = $country->name;
            $person['country_icon'] = "/assets/images/country/".$person['nation_id'].".png";
          }
          $icon_url = '';
          if (!empty($person['club_id'])) {
            $icon_url = "/assets/images/country/" . $person['club_id'] . ".png";
          } 
          $person['icon_clb'] = $icon_url;
          $personArr[] = $person;
          $players[] = [
            "name" => $person['person_name'],
            "image" => "https://cdn.fcoplayers.com/assets/images/persons/".$person['person_id'].".png",
            "url" => "https://fcoplayers.com/players/".$person['slug']."-mua-".$tournament->slug."",
            "description" => "Xem ngay dữ liệu cầu thủ ".$person['person_name']." FO4 mùa $tournament->short_name: thông tin cơ bản, chỉ số, vị trí phù hợp, các mùa thẻ và lịch sử CLB của ".$person['person_name']." trong FC Online.",
            "price" => 0
         ];
        }
        $options = [
            "title" => "Cầu thủ FC Online Garena",
            "description" => "Tra cứu chỉ số, thông tin chi tiết, tìm kiếm và lọc cầu thủ với kho dữ liệu toàn diện nhất cho mọi HLV FC Online.",
            "image" => "https://fcoplayers.com/assets/uploads/pages/1760429078.jpg",
            "min_price" => 0,
            "max_price" => 0
        ];
        if($foot) {
            $meta = $this->MPlayer->getPlayerMeta(strtoupper($foot));
        } else if($pos) {
            $meta = $this->MPlayer->getPlayerMeta(strtoupper($pos));
        }
        if(isset($meta) && !empty($meta)) {
            $data["des"] = $meta['description'];
            $data["title_h1"] = $meta['title'];
        }
        $data["questions"] = $this->MQuestion->get();
        $data['schemas'] = $this->generatePlayersSchemas($players, $options);
        $data['positionList'] = MPersonTournament::positionList();
        $data['buildList'] = $this->MPersonTournament->buildList();
        $data['fameList'] = $this->MPersonTournament->fameList();
        $data['canonical'] = full_path();
        $data["tournaments"] = $this->MTournament->get(['status' => 1]);
        $data["persons"] = $personArr;
        // $data["index"] = 1;
        $data['page_css'] = '/assets/css/home.css';
        $this->load->view('front-end/person/player_list', $data);
    }

    function getPostIdBy($pos) {
        $positions = [
            1421 => 'ST',
            1422 => 'CF',
            1423 => 'LW',
            1424 => 'RW',
            1425 => 'CM',
            1426 => 'CAM',
            1427 => 'CDM',
            1428 => 'LM',
            1429 => 'RM',
            1430 => 'CB',
            1431 => 'RB',
            1432 => 'LB',
            1433 => 'RWB',
            1434 => 'LWB',
            1420 => 'GK',
            1496 => 'LF',
            1497 => 'RF',
            1498 => 'SW',
        ];    
        foreach($positions as $key => $value) {
            if(strtolower($value) == strtolower($pos)) {
                return $key;
            }
        }   
        return 0; 
    }

    public function ajaxSearch() {
        $page = $this->input->post('page') ? $this->input->post('page') : 1;
        $limit = $this->input->post('limit') ? $this->input->post('limit') : 18;
        $params = $this->input->post();
        if(isset($params['is_buid_team'])) {
            // $limit = 100;
            $data = $this->getPersonPageCache($page, $limit, $params);
            // $data = $this->getPersonPage($page, $limit, $params, false);
        } else {
            $data = $this->getPersonPage($page, $limit, $params, false);
        }
        $persons = $data['datas'];
        foreach($persons as $person) {
            $person['pos_name'] = "";
            if(!empty($person['positions'])) {
              $properties = json_decode($person['positions'], true);
              $propertie = $properties[0]; // Giả sử properties là mảng PHP
              $person['pos_name'] = MPersonTournament::getPosition($propertie['name']);
            }
            if(isset($params['is_buid_team'])) { 
                $tournamentCache = file_get_contents('assets/data/tournaments/'.$person['class_id'].'.json');
                $person['tournament'] = json_decode($tournamentCache, true);
            } else {
                $tournament = $this->MTournament->getOneBy(["tournament_id" => $person['class_id']]);
                $person['tournament'] = $tournament;
            }
           
            $general_stats = json_decode($person['general_stats'], true);
            $person['toc_do'] = isset($general_stats[1443]) ? $general_stats[1443] + 3 : 0;
            $person['sut'] = isset($general_stats[1444]) ? $general_stats[1444] + 3 : 0;
            $person['chuyen'] = isset($general_stats[1445]) ? $general_stats[1445] + 3 : 0;
            $person['re_bong'] = isset($general_stats[1446]) ? $general_stats[1446] + 3 : 0;
            
            $countryCache = file_get_contents('assets/data/countries/'.$person['nation_id'].'.json');
            $country = json_decode($countryCache, true);
            if(!empty($country)) {
              $person['country_name'] = $country['name'];
              $person['country_icon'] = "/assets/images/country/".$person['nation_id'].".png";
            }
            $icon_url = '';
            if (!empty($person['club_id'])) {
                $icon_url = "/assets/images/country/" . $person['club_id'] . ".png";
            } 
            $person['icon_clb'] = $icon_url;
            $personArr[] = $person;
        }
        $data["persons"] = $personArr;
        $data['attr_names'] = $this->attr_names();
        $data['is_buid_team'] = $params['is_buid_team'];
        if(isset($params['is_buid_team'])) {
            $this->load->view('front-end/person/show_search_person', $data);
        } else if(isset($params['is_list'])) {
            echo json_encode($data);die;
        }  else if(isset($params['is_list_player'])) {  
            $this->load->view('front-end/ajax/show_list_player', $data);
        }
        else {
            $this->load->view('front-end/ajax/show_list_person', $data);
        }
    }

    public function getPersonPageCache($page, $limit, $params) {
        $params['offset'] = 0;
        $params['limit'] = 40;
        if(isset($params['pos_ids']) && !empty($params['pos_ids'])) {
            $params['pos_ids'] = explode(',', $params['pos_ids']);
        }
        $persons = $this->MPersonTournament->get($params,'person_id');
        $personAffter = [];
        foreach($persons as $key => $person) {
           
            $personCache = file_get_contents('assets/data/persons/'.$person['person_id'].'.json');
            if(!empty($personCache)) {
                $person = json_decode($personCache, true);
                $personAffter[] = $person;
            }
        }
        return [
            'datas' => $personAffter
        ];
        // // ini_set('memory_limit', '256M');
        // $persons = file_get_contents('assets/data/person.json');
        // $personArr = json_decode($persons, true);
        // $personArr = $this->getSearchBy($personArr, $params);
        // $personAffter = [];
        // foreach($personArr as $key => $person) {
        //     $personCache = file_get_contents('assets/data/persons/'.$person['person_id'].'.json');
        //     if(!empty($personCache)) {
        //         $person = json_decode($personCache, true);
        //         if($key < 100) {
        //             $personAffter[] = $person;
        //         }
        //     }
            
        // }
        // return [
        //     'datas' => $personAffter
        // ];
    }


    public function listThayCauThu() {
        $persons = [];
        $request = $this->input->post();
        $card_id = $request['card_id'];
        $person_id =  $request['person_id'];
        $personDetail = $this->MPersonTournament->getOneBy(["person_id" => $request["person_id"]]);
        if(isset($request['search_name'])) {
            $persons = $this->MPersonTournament->get(["name" => $request["search_name"]]);
            for($i = 0; $i < count($persons); $i++) {
                $positions = json_decode($persons[$i]['position'], true);
                $postisonArr = [];
                foreach( $positions as $key => $value) {
                    $postisonArr[] = [
                        'name' => $key,
                        'value' => $value
                    ];
                }
                $persons[$i]['positions'] = $postisonArr;
                $persons[$i]['tournament'] = $this->MTournament->getOneBy(["tournament_id" =>  $persons[$i]['class_id']]);
            }
            
            $cauThuChinh = [];
            if(isset($request['person_ids']) && !empty($request['person_ids'])) {
                $person_ids = explode(',', $request['person_ids']);
                foreach($person_ids as $person_id) {
                    $person = $this->MPersonTournament->getOneBy(["person_id" => $person_id]);
                    $positions = json_decode($person->position, true);
                    $postisonArr = [];
                    foreach( $positions as $key => $value) {
                        $postisonArr[] = [
                            'name' => $key,
                            'value' => $value
                        ];
                    }
                    $person->positions = $postisonArr;
                    $person->tournament = $this->MTournament->getOneBy(["tournament_id" =>  $person->class_id]);
                    $cauThuChinh[] = $person;
                }
            }
            $personDetail->tournament =  $this->MTournament->getOneBy(["tournament_id" =>  $person->class_id]);
            $this->load->view('front-end/ajax/modal_thay_cau_thu', ["persons" => $persons, 'cauThuChinh' => $cauThuChinh, 'card_id' => $card_id, 'person' => $personDetail]);
        }
    }

    public function getPersonPage($page, $perPage, $params = [],$isField = true ) {
        if(isset($params['pos_ids']) && !empty($params['pos_ids'])) {
            $params['pos_ids'] = explode(',', $params['pos_ids']);
        }
        if(isset($params['class_ids']) && !empty($params['class_ids'])) {
            $params['class_ids'] = explode(',', $params['class_ids']);
        }
        $total = $this->MPersonTournament->getCount($params); // tổng số mục
        $totalPage = ceil($total / $perPage);

        // Tính vị trí mục đầu và cuối trên trang hiện tại
        $firstItem = ($page - 1) * $perPage + 1;
        $lastItem = min($firstItem + $perPage - 1, $total);

        // Tạo URL phân trang
        function pageUrl($p) {
            return '?page=' . $p;
        }
        $offset = ($page - 1) * $perPage;
        $params['offset'] = $offset;
        $params['limit'] = $perPage;
        if($isField == true) {
            $persons = $this->MPersonTournament->get($params,'id, person_id, person_name, image_url, short_name, bt_day, ovr, bt_month, bt_year, class_id, club_id, general_stats, positions, position, nation_id, weight, height, slug, skill, pay, r_foot, l_foot');
        } else {
            $persons = $this->MPersonTournament->get($params);
        }
    
        $previousPageUrl = $page > 1 ? pageUrl($page - 1) : null;
        $nextPageUrl = $page < $totalPage ? pageUrl($page + 1) : null;

        // Tạo danh sách trang sẽ hiển thị
        $pagesToShow = [];

        if ($totalPage <= 5) {
            // Nếu <= 5 trang thì hiển thị hết
            for ($i = 1; $i <= $totalPage; $i++) {
                $pagesToShow[] = $i;
            }
        } else {
            // Luôn hiển thị trang 1
            $pagesToShow[] = 1;

            // Các trang ở giữa
            $start = max(2, $page - 1);
            $end = min($totalPage - 1, $page + 1);

            if ($start > 2) {
                $pagesToShow[] = '...';
            }

            for ($i = $start; $i <= $end; $i++) {
                $pagesToShow[] = $i;
            }

            if ($end < $totalPage - 1) {
                $pagesToShow[] = '...';
            }
            // Luôn hiển thị trang cuối
            $pagesToShow[] = $totalPage;
        }
        $data['datas'] = $persons;
        $data['lastItem'] = $lastItem;
        $data['page'] = $page;
        $data['pagesToShow'] = $pagesToShow; 
        $data['perPage'] = $perPage;
        $data['totalPage'] = $totalPage;
        $data['firstItem'] = $firstItem;
        $data['nextPageUrl'] = $nextPageUrl;
        $data['previousPageUrl'] = $previousPageUrl;
        return $data;
    }

    public function searchCauThu() {
        $class_id = $this->input->get('class_id');
        $build_id = $this->input->get('build_id');
        $search = $this->input->get('search');
        $page = $this->input->get('page') ? $this->input->get('page') : 1;
        $data = $this->getPersonPage($page, 20, ['class_id' => $class_id, 'build_id' => $build_id, 'q' => $search]);
        $persons = $data['datas'];
        $data["tab"] = 1;
        $data["cauthu"] = 1;
        $personArr = [];
        foreach($persons as $person) {
          $person['pos_name'] = "";
          if(!empty($person['positions'])) {
            $properties = json_decode($person['positions'], true);
            $propertie = $properties[0]; // Giả sử properties là mảng PHP
            $person['pos_name'] = MPersonTournament::getPosition($propertie['name']);
          }
          $tournament = $this->MTournament->getOneBy(["tournament_id" => $person['class_id']]);
          $person['tournament'] = $tournament;
          $country = $this->MCountry->getOneBy(["country_id" => $person['nation_id']]);
          if(!empty($country)) {
            $person['country_name'] = $country->name;
            $person['country_icon'] = "/assets/images/country/".$person['nation_id'].".png";
          }
          $icon_url = '';
          if (!empty($person['club_id'])) {
              $icon_url = "/assets/images/country/" . $person['club_id'] . ".png";
          }
          $person['icon_clb'] = $icon_url;
          $personArr[] = $person;
        }
        $data['positionList'] = MPersonTournament::positionList();
        $data['buildList'] = $this->MPersonTournament->buildList();
        $data['fameList'] = $this->MPersonTournament->fameList();
        $data['canonical'] = full_path();
        $data["tournaments"] = $this->MTournament->get(['status' => 1]);
        $data["persons"] = $personArr;
        $data["title"] = "Kết quả tìm kiếm cầu thủ FC Online - Nghiền FC Online";
        $data["title_content"] = $data["title"];
        $data["keywords"] = $data["title"];
        $data["title_h1"] = $data["title"];
        $data["class_id"] = $tournament->tournament_id;
        $data["tournament"] = $tournament;
        $data["meta_image"] = base_url($tournament->icon);
        $data['total_person'] = $this->MPersonTournament->getCount(['class_id' => $tournament->tournament_id]);
        $listCauthu = $this->MPersonTournament->listCauthu($tournament->tournament_id, 3);
        $listCauthu = array_column($listCauthu, 'short_name');
        $listCauthu = implode(', ', $listCauthu);
        $listCauthu2 = $this->MPersonTournament->listCauthu($tournament->tournament_id, 5);
        $listCauthu2 = array_column($listCauthu2, 'short_name');
        $listCauthu2 = implode(', ', $listCauthu2);
        $topPost = $this->MPersonTournament->top_positions($tournament->tournament_id);
        $topPostText = [];
        $topPostTextTop3 = [];
        foreach ($topPost as $pos => $count) {
            $topPostText[] = strtoupper($pos);
            if(count($topPostTextTop3) < 3) {
                $topPostTextTop3[] = strtoupper($pos);
            }
        }
        $topPostText = implode(', ', $topPostText);
        $topPostTextTop3 = implode(', ', $topPostTextTop3);
        $ovrMax = $this->MPersonTournament->getOneByClassId($tournament->tournament_id, 'DESC');
        $ovrMin = $this->MPersonTournament->getOneByClassId($tournament->tournament_id, 'ASC');
        $data["description_2"] = "Mùa thẻ $tournament->name trong FO4 quy tụ ". $data['total_person']." ngôi sao hàng đầu như: $listCauthu2. Chỉ số tổng cao nhất là $ovrMax->ovr, thấp nhất là $ovrMin->ovr. Các vị trí có nhiều cầu thủ nhất là $topPostTextTop3. Những cầu thủ tiêu biểu của mùa này gồm $listCauthu2.";
        $data["description"] = "Danh sách các cầu thủ mùa thẻ  $tournament->name trong FO4 (FIFA Online 4), với các cầu thủ tiêu biểu: $listCauthu";
        $data["ovr_max"] = $ovrMax->ovr;
        $data['topPostText'] = $topPostText;
        $data["listCauthu2"] = $listCauthu2;
        $data["content"] = $tournament->content;
        $data['page_css'] = '/assets/css/home.css';
        $this->load->view('front-end/person/search', $data);
    }

    public function cardDetail($slug)
    {
        $request['is_person'] = 1;
        $request['is_list'] = 1;
        $tournamentDetail = $this->MTournament->getOneBy(['slug' => $slug]);
        if ($tournamentDetail == null ||  $tournamentDetail->status != 1) {
            set_status_header(404);
            return $this->load->view('errors/html/error_404');
        }
        $request['class_id'] = $tournamentDetail->tournament_id;
        $data = $this->getPersonPage(1, 18, ['class_id' => $tournamentDetail->tournament_id]);
        $data2 = $this->MPersonTournament->get(['limit' => 6, 'offset' => 0, 'class_id' => $tournamentDetail->tournament_id]);
        $personArr2 = [];
        foreach($data2 as $person) {
            $tournament = $this->MTournament->getOneBy(["tournament_id" => $person['class_id']]);
            $person['tournament'] = $tournament;
            $personArr2[] = $person;
        }
   
        $persons = $data['datas'];
        $data["tab"] = 1;
        $data["cauthu"] = 1;
        $personArr = [];
        foreach($persons as $person) {
          $tournament = $this->MTournament->getOneBy(["tournament_id" => $person['class_id']]);
          $person['tournament'] = $tournament;
          $personArr[] = $person;
        }
        $shortName = $tournamentDetail->short_name;
        $data['reviewMua'] = $this->MTournament->reviewMuaThe(strtoupper($shortName));
        $data["title"] = $tournament->short_name.' FC Online: Full Database, Chỉ Số Ẩn & Review AI';
        $data["description"] =  'Thư viện Data mùa thẻ FC Online (FO4) đầy đủ nhất. Phân loại mùa giải Meta vs Phôi. Cập nhật chỉ số ẩn, Team Color và đánh giá thực chiến từ cao thủ';
        $data["index"] = 1;
        $data["class_id"] = $tournamentDetail->tournament_id;
        $data['positionList'] = MPersonTournament::positionList();
        $data['buildList'] = $this->MPersonTournament->buildList();
        $data['fameList'] = $this->MPersonTournament->fameList();
        $data['canonical'] = full_path();
        $data["tournaments"] = $this->MTournament->get(['status' => 1]);
        $data['person2'] = $personArr2;
        $data['persons'] = $personArr;
        $data['tournament'] = $tournamentDetail;
        $palyers = [];
        foreach($personArr as $item) {
            $palyers[] = [
                "name" => $item['person_name']." ".$item['tournament']->short_name,
                "url" => base_url()."player/".$item['slug']."-mua-".$item['tournament']->slug
            ];
        }
        $schemaData = [
            "website" => [
                "url" => base_url(),
                "name" => "FCOPlayers",
                "description" => "Cơ sở dữ liệu và chỉ số cầu thủ FC Online chính xác nhất.",
                "searchUrl" => base_url()."search?q={search_term_string}"
            ],
            "breadcrumb" => [
                ["name" => "Trang chủ", "url" => base_url()],
                ["name" => "Mùa thẻ", "url" => base_url()."/mua-the"],
                ["name" => $tournamentDetail->short_name, "url" => base_url()."mua-the/".$slug]
            ],
            "page" => [
                "url" => base_url()."mua-the/".$slug,
                "name" => "Danh sách cầu thủ Mùa ".$tournamentDetail->short_name." (".$tournamentDetail->name.") - FC Online",
                "headline" => "Hệ thống mùa thẻ FC Online: Danh sách ".$tournamentDetail->short_name." (Tier 1)",
                "description" => "Danh sách chi tiết, bảng giá và review các cầu thủ mùa ".$tournamentDetail->short_name." xuất sắc nhất."
            ],
            "players" => $palyers,
            "faqs" => [
                [
                    "question" => "Có nên mua cầu thủ mùa $tournament->short_name?",
                    "answer" => "  Nên mua nếu bạn cần đúng vai trò mà cầu thủ mùa $tournament->short_name đảm nhiệm trong meta hiện tại. Cầu thủ mùa $tournament->short_name phát huy tốt nhất khi được dùng ở đúng vị trí sở trường, đúng chiến thuật và đúng team color; nếu mua chỉ vì OVR hoặc theo trend thì hiệu quả sẽ không tối ưu."
                ],
                [
                    "question" => "Cầu thủ mùa $tournament->short_name có bị “chỉ số ảo” (Fake Stats) không?",
                    "answer" => "  Không, cầu thủ mùa $tournament->short_name không phải dạng chỉ số ảo nếu xét theo hiệu năng ingame. So với OVR hiển thị, các chỉ số quan trọng như AI di chuyển, thăng bằng, tranh chấp hoặc dứt điểm của cầu thủ mùa $tournament->short_name thể hiện khá sát thực tế khi vào trận, đặc biệt ở các tình huống quyết định."
                ],
                [
                    "question" => "Giá của cầu thủ mùa $tournament->short_name đang là giá thực hay bong bóng?",
                    "answer" => " Hiện tại, giá của cầu thủ mùa $tournament->short_name phản ánh đúng nhu cầu sử dụng hơn là bong bóng ngắn hạn. Dòng tiền tập trung vào mùa $tournament->short_name do khả năng gánh team color và hiệu suất ổn định, tuy nhiên giá có thể điều chỉnh nếu xuất hiện mùa thẻ mới cùng vị trí và cùng phân khúc."
                ],
                [
                    "question" => "Cầu thủ mùa $tournament->short_name có bị nerf hoặc fix AI chưa?",
                    "answer" => " hông, AI của cầu thủ mùa $tournament->short_name chưa bị fix và các trait là vĩnh viễn. Các chỉ số ẩn và trait đặc trưng của cầu thủ mùa $tournament->short_name không bị chỉnh âm thầm theo thời gian; cảm giác “yếu đi” thường đến từ thay đổi meta hoặc chiến thuật người chơi."
                ],
                [
                    "question" => "Cầu thủ mùa $tournament->short_name phù hợp với lối chơi nào?",
                    "answer" => "Cầu thủ mùa $tournament->short_name phù hợp nhất với lối chơi khai thác đúng AI và không phụ thuộc quá nhiều vào skill spam."
                ]
            ]
        ];
        
        $schemaJson = $this->MTournament->generateCollectionSchema($schemaData);
        $data['schema']=  "<script type=\"application/ld+json\">" .$schemaJson.
        "</script>";
        $this->load->view('front-end/person/list', $data);
    }

    public function cardList()
    {
        $tournaments = $this->MTournament->get(['status' => 1]);
        $data['total'] = count($tournaments);
        $latestTournament = null;
        for($i = 0; $i < count($tournaments); $i++) {
            // Các mùa được nhập gần đây có thể chưa có created_at.
            if ($latestTournament === null || (int) $tournaments[$i]['id'] > (int) $latestTournament['id']) {
                $latestTournament = $tournaments[$i];
            }
            $personDetail = $this->MPersonTournament->getOneOvr(['class_id' => $tournaments[$i]['tournament_id']]);
            $tournaments[$i]['ovr_min'] = $personDetail->ovr;
        }
        $data['tournamentNew'] = $latestTournament;
        $data["index"] = 1;
        $data["meta_image"] = 'https://cdn.fcoplayers.com/assets/images/fcoplayers-mua-the.jpg';
        $data["title"] = 'Tổng Hợp Mùa Thẻ FC Online: Tra Cứu Chỉ Số & Review Chuyên Sâu';
        $data["description"] =  'Thư viện Data mùa thẻ FC Online (FO4) đầy đủ nhất. Phân loại mùa giải Meta vs Phôi. Cập nhật chỉ số ẩn, Team Color và đánh giá thực chiến từ cao thủ';
        $data['tournaments']= $tournaments;

        $breadcrumb = [
            ["name" => "Trang chủ", "url" => base_url()],
            ["name" => "Mùa thẻ", "url" => base_url()."mua-the"]
        ];
        $items = [];
        foreach($tournaments as $item) {
            $items[] = [
                "name" => $item['short_name'], 
                "description" => "Best for ".$item['name']." - OVR ".$item['ovr_min']."+"
            ];
        }
        $itemList = [
            "name" => "Tổng Hợp Mùa Thẻ FC Online: Tra Cứu Chỉ Số & Review Chuyên Sâu",
            "description" => "Thư viện Data mùa thẻ FC Online (FO4) đầy đủ nhất...",
            "items" => $items
        ];
        
        $faqs = [
            [
                "question" => "Cầu thủ nào đắt giá nhất mùa ?",
                "answer" => "Cầu thủ đắt giá nhất mùa được xác định dựa trên tổng chỉ số, phong độ thi đấu và giá trị thị trường tại thời điểm cập nhật."
            ],
            [
                "question" => "50 tỷ BP nên mua đội hình +1 mùa mới hay +5 mùa cũ?",
                "answer" => "Nên mua +5 mùa cũ vì AI ổn định hơn và team color dễ kích hoạt. Mùa cũ đã được cộng đồng test đủ lâu, lối đá ít biến động, trong khi mùa mới thường đắt – biến động meta – dễ tụt giá."
            ],
            [
                "question" => "Mùa thẻ cũ như LH, MC giờ còn đá được không?",
                "answer" => "Còn đá tốt ở rank thấp đến trung bình, nhưng không còn hợp meta rank cao. Các mùa như LH, MC vẫn có AI tốt, nhưng thua thiệt về pace, thể lực và body khi lên rank cao."
            ],
            [
                "question" => "Top rank thách đấu đang dùng mùa thẻ nào nhiều nhất?",
                "answer" => "Các mùa đang được dùng nhiều nhất là ICON, EBS, BWC và một số mùa Live cao cấp.Dữ liệu thống kê top tier cho thấy người chơi rank cao ưu tiên AI ổn định + body chuẩn + trait quan trọng, hơn là OVR đẹp."
            ],
            [
                "question" => "Mùa mới ra có được buff ảo không?",
                "answer" => "Có cảm giác buff, nhưng phần lớn đến từ hiệu ứng tâm lý và phong độ Live. Người chơi thường thấy cầu thủ mùa mới “đá hay” vì kỳ vọng cao + chỉ số Live tăng, không phải vì AI thật sự vượt trội ngay."
            ],
            [
                "question" => "Mùa nào ngon bổ rẻ nhất cho học sinh sinh viên?",
                "answer" => "Các mùa 20UCL và BOE21 là lựa chọn tối ưu nhất về giá/hiệu năng. Hai mùa này có nhiều cầu thủ chỉ số thật cao, giá mềm, dễ build team color, rất phù hợp người chơi BP hạn chế."
            ],
            [
                "question" => "Nâng +5 một cầu thủ mùa cũ có hiệu quả hơn mua +1 mùa mới không?",
                "answer" => "Có, trong đa số trường hợp +5 mùa cũ cho hiệu năng ổn định và tiết kiệm BP hơn. Chỉ số tăng đều, AI quen meta và ít rủi ro tụt giá."
            ],
            [
                "question" => "Đầu tư mùa Live có rủi ro không?",
                "answer" => "Có rủi ro cao vì chỉ số phụ thuộc phong độ ngoài đời. Phù hợp với người chơi lướt sóng BP, không khuyến nghị cho team đá lâu dài."
            ],
            [
                "question" => "Sau mỗi bản update gameplay, mùa thẻ nào thường hưởng lợi nhất?",
                "answer" => "Các mùa có AI tốt và body chuẩn thường ít bị ảnh hưởng bởi patch. Đây là lý do ICON, EBS, BWC vẫn giữ giá và được dùng lâu dài."
            ]
        ];
        
        $schemaJson = $this->MTournament->generateSchema($breadcrumb, $itemList, $faqs);
        $data['schema']=  "<script type=\"application/ld+json\">" .$schemaJson.
        "</script>";

        $this->load->view('front-end/person/list_card', $data);
    }

    public function teamColor($slug) {
        $request['is_person'] = 0;
        $request['is_list'] = 1;
        $country = $this->MCountry->getOneBy(['slug' => $slug]);
        
        if ($country == null) {
            set_status_header(404);
            return $this->load->view('errors/html/error_404');
        }
        $request['country_id'] = $country->country_id;
        $data = $this->getData($request);

        $count_peson = $this->Madmin->num_rows("nation_id = $country->country_id ", 'persons');
        $list_persons = $this->Madmin->query_sql("SELECT p.name_sort, p.position, pi.ovr  FROM person_info AS pi INNER JOIN persons AS p ON pi.person_id = p.id  WHERE p.class_id = {$country->country_id} ORDER BY pi.ovr DESC LIMIT 5");
        $used_positions = [];
        $final_positions = [];      // Lưu vị trí cầu thủ

        foreach ($list_persons as $person) {
            $positions = json_decode($person['position'], true);
            if (!empty($positions)) {
                arsort($positions);
                foreach ($positions as $pos => $stat) {
                    if (!in_array($pos, $used_positions)) {
                        $used_positions[] = $pos;
                        $final_positions[] = $pos;
                        break;
                    }
                }
            }
        }
        $list_positions = implode(", ", $final_positions);
        $list__3_positions = implode(", ", array_slice($final_positions, 0, 3));
        $list_persons_min = $this->Madmin->query_sql("SELECT p.name_sort, p.position, pi.ovr  FROM person_info AS pi INNER JOIN persons AS p ON pi.person_id = p.id  WHERE p.class_id = {$country->country_id} ORDER BY pi.ovr ASC LIMIT 5");
        $list_name_persons = array_slice(array_column($list_persons, 'name_sort'), 0, 2);
        $data['list_name_persons'] = implode(", ", array_column($list_persons, 'name_sort'));
        $data['ovr_max'] = $list_persons[0]['ovr'] ?? 0;
        $data['ovr_min'] = $list_persons_min[0]['ovr'] ?? 0;
        $data['count_peson'] = $count_peson;
        $data['list_positions'] = $list_positions;
        $data['list__3_positions'] = $list__3_positions;
        $data["canonical"] = full_path();
        $data["tab"] = 1;
        $data["index"] = 1;
        $data["muathe"] = 1;
        $data["title"] = "$country->name FO4: Danh sách cầu thủ $country->name dữ liệu mới nhất";
        $data["country_id"] = $country->country_id;
        $data["country"] = $country;
        $data["description"] = "$country->name FO4 với đầy đủ dữ liệu cầu thủ. Danh sách $count_peson cầu thủ trong team $country->short_name FO4: $list_name_persons,...";
        $this->load->view('front-end/person/list', $data);
    }

    public function taxCaculator()
    {
        $data = [];
        $data["tab"] = 6;
        $data["index"] = 1;
        $pageMeta = $this->MPageMeta->getOneBy(['url' => 'tax-caculator']);
        $data["title"] = !empty($pageMeta) ? $pageMeta->meta_title : '';
        $data["description"] =  !empty($pageMeta) ? $pageMeta->meta_des : '';
        $data["title_content"] = !empty($pageMeta) ? $pageMeta->title_content : '';
        $data["content"] = !empty($pageMeta) ? $pageMeta->content : '';
        $data["meta_image"] = !empty($pageMeta) ? base_url($pageMeta->image) : '';
        $data["schema"] = !empty($pageMeta) ? $pageMeta->schema : '';
        $data['canonical'] = full_path();
        $this->load->view('front-end/person/tax_caculator', $data);
    }
    function getSearchBy($data, $request)
    {
        $dataNew = [];
        
        for ($i = 0; $i < count($data); $i++) {
            if ($request["position"] != "") {
                $properties = $data[$i]["properties"];
                if (count($properties) == 0 || $properties[0]["name"] != $request["position"]) {
                    continue;
                }
            }
            if ($request["country_id"] > 0) {
                if ($data[$i]["club_id"] != $request["country_id"] && $data[$i]["nation_id"] != $request["country_id"]) {
                    continue;
                }
            }

            if (!$this->checkExistPosition($request, $data[$i]["properties"], $data[$i]["position"])) {
                continue;
            }

            if (!$this->checkExistClassID($request, $data[$i]["class_id"])) {
                continue;
            }
            if ($this->checkExistUser($request,  $data[$i]["person_id"])) {
                continue;
            }
            if (isset($request["search_name"])) { 
                if ($request['search_name'] != $data[$i]["person_name"]) { 
                    continue;
                }
            }
           if (isset($request['q']) && $request['q'] !== '') {
                    $name  = $data[$i]['person_name'];
                    $nameShort  = $data[$i]['short_name'];
                    $slug  = $this->convertName($name);
                    $slugShort  = $this->convertName($nameShort);
                    $qSlug = $this->convertName($request['q']);

                    if ($this->contains($slug, $qSlug) || $this->contains($slugShort, $qSlug)) {
                        $dataNew[] = $data[$i];
                    }
                } else if (isset($request['person_id'])) {
                if ($request['person_id'] == $data[$i]["person_id"]) {
                    $dataNew[] = $data[$i];
                }
            } else {
                $dataNew[] = $data[$i];
            }
        }
       
        return $dataNew;
    }

    function checkExistClassID($request, $class_id) {
        $classIds = $request["class_ids"];
        if(!empty($classIds)) {
            $classIds = explode(',', $classIds);
            if(in_array($class_id, $classIds)) {
                return true;
            }
            return false;
        }
        
        return true;
    }

    function checkExistPosition($request, $properties, $position)
    {
        if(isset($request["pos_ids"]) && !empty($request["pos_ids"])) {
            $request["pos"] = explode(',', $request["pos_ids"]);
        }
        if ($request["positions"] != "") {
            $postions = explode(",", $request["positions"]);
            if (count($postions) > 0) {
                foreach ($postions as $key => $value) {
                    if ($value == $properties[0]["name"]) {
                        return true;
                    }
                }
                return false;
            }
        } else if($request["pos"] && count($request["pos"]) > 0) {
            if (!empty($position)) {

                $position = json_decode($position, true);
            
                if (is_array($position)) {
                    foreach ($position as $key => $value) {
                        if (in_array($key, $request['pos'])) {
                            return true;
                        }
                    }
                }
            }
            return false;
        }
        return true;
    }

    function checkExistPersonName($data, $name)
    {
        if (!empty($data)) {
            for ($i = 0; $i < count($data); $i++) {
                if ($data[$i]['name'] == $name) {
                    return true;
                }
            }
        }
        return false;
    }

    function checkExistUser($request, $personId)
    {
        $personIds = json_decode($request["person_ids"], true);
        if (!empty($personIds)) {
            for ($i = 0; $i < count($personIds); $i++) {
                if ($personIds[$i] == $personId) {
                    return true;
                }
            }
        }
        return false;
    }

    public function contains($haystack, $needle)
    {
        return $needle === '' ? true : (mb_strpos($haystack, $needle, 0, 'UTF-8') !== false);
    }

    public function exportDataTableUser()
    {
        set_time_limit(0);
        ini_set('memory_limit', '256M');
        $listPerson = [];

        $persons = $this->MPersonTournament->get([]);
        $tournaments = $this->MTournament->get(["status" => 1]);
        $countries = $this->MCountry->get([]);
        foreach($tournaments as $tournament) {
            $pathTDetail = "assets/data/tournaments/".$tournament['tournament_id'].".json";
            file_put_contents($pathTDetail, json_encode($tournament));
        }
       
        foreach($countries as $country) {
            $pathCDetail = "assets/data/countries/".$country['country_id'].".json";
            file_put_contents($pathCDetail, json_encode($country));
        }
        // country_id
        // for ($page = 1; $page < 50; $page++) {
        //     $offset = ($page - 1) * 1000;
        //     $persons = $this->MPersonTournament->get(["limit" => 1000, "offset" => $offset]);
            for ($i = 0; $i < count($persons); $i++) {
                // $country = $this->MCountry->getOneBy(["country_id" => $persons[$i]["nation_id"]]);
                // $dataPeson = [
                //     "person_id" => $persons[$i]["person_id"],
                //     "position" => json_decode($persons[$i]["position"], true),
                //     "general_stats" => $persons[$i]['general_stats'],
                //     "name" => $persons[$i]["name"],
                //     "slug" => $persons[$i]["slug"],
                //     "col1" => $persons[$i]["col1"],
                //     "col2" => $persons[$i]["col2"],
                //     "country_name" => $country->name,
                //     "col3" => $persons[$i]["col3"],
                //     "height" => $persons[$i]['height'],
                //     "skill" => $persons[$i]['skill'],
                //     "weight" => $persons[$i]['weight'],
                //     "ovr" => $persons[$i]["ovr"],
                //     "pay" => $persons[$i]["pay"],
                //     "bt_month" => $persons[$i]["bt_month"],
                //     "bt_day" => $persons[$i]["bt_day"],
                //     "bt_year" => $persons[$i]["bt_year"],
                //     "properties" => json_decode($persons[$i]["properties"], true),
                //     "nation_id" => $persons[$i]["nation_id"],
                //     "club_id" => $persons[$i]["club_id"],
                //     "class_id" => $persons[$i]["class_id"],
                // ];
                unset($persons[$i]['position_items']);
                unset($persons[$i]['clb_infos']);
                unset($persons[$i]['general_stats']);
                $personItem = [
                    'person_id' => $persons[$i]['person_id'],
                    'person_name' => $persons[$i]['person_name'],
                    'class_id' => $persons[$i]['class_id'],
                    'short_name' => $persons[$i]['short_name'],
                    'position' => $persons[$i]['position'],
                ];
                $listPerson[] = $personItem;
                $pathDetail = "assets/data/persons/".$persons[$i]['person_id'].".json";
                file_put_contents($pathDetail, json_encode($persons[$i]));
            }
        // }
        
        $dataPerson = json_encode($listPerson);
        $path = "assets/data/person.json";
        file_put_contents($path, $dataPerson);
    }

    public function getBoxSearch()
    {
        $data['tournaments'] = $this->MTournament->get([]);
        $data['skills'] = $this->MSkill->get([]);
        $data['nations'] = $this->MNation->get([]);
        $data['league'] = $this->MLeague->get([]);
        $data['countries'] = $this->MCountry->get([]);
        $data['teams'] = $this->MTeam->get([]);
        $data['traits'] = $this->MTraits->get([]);
        $this->load->view('includes/search_value', $data);
    }

    public function buildTeam()
    {
        $page = $this->input->get('page') ? $this->input->get('page') : 1;
        $data = $this->getSquadPage($page, 16, ['type' => 3]);
        $squads = isset($data['squads']) ? $data['squads'] : [];
        $pageMeta = $this->MPageMeta->getOneBy(['url' => 'squad-builder']);
        $data["title"] = 'Cân lương đội hình cầu thủ FC Online - FCOplayers';
        $data["description"] = 'Công cụ hỗ trợ cân lương FC Online (FO4) chính xác tuyệt đối. Giúp bạn tối ưu đội hình, tra cứu chỉ số và thử nghiệm sơ đồ chiến thuật trước khi đầu tư.';
        if($page > 1) {
            $data["title"] = 'Cân lương đội hình cầu thủ FC Online | FCOPlayers - Trang '.$page;
            $data["description"] = 'Công cụ hỗ trợ cân lương FC Online (FO4) chính xác tuyệt đối. Giúp bạn tối ưu đội hình, tra cứu chỉ số và thử nghiệm sơ đồ chiến thuật trước khi đầu tư - Trang '.$page;
        }
        $data["title_content"] = !empty($pageMeta) ? $pageMeta->title_content : '';
        $data["keywords"] =  !empty($pageMeta) ? $pageMeta->keyword : '';
        $data["content"] = !empty($pageMeta) ? $pageMeta->content : '';
        $data["meta_image"] = !empty($pageMeta) ? base_url($pageMeta->image) : '';
        $squasSche = [];
        foreach($squads as $squad) {
            $url = "/squad/".$squad['user_id']."-".$squad['squad_hash'];
            if($squad['squad_type'] == 1) { 
                $url = "/squad/master/".$squad['squad_hash'];
            } else if($squad['squad_type'] == 3) {
                $url = "/squad-reviews/".$squad['slug']."-".$squad['id'];
            }
            $squasSche[] =  [
                'name' => $squad['title'],
                'url' => 'https://fcoplayers.com'.$url,
                'description' => 'Đội hình kết hợp Real Madrid và AC Milan trong FC Online.',
                'salary' => $squad['salary'].'/295',
                'price' => $squad['price'],
                'priceCurrency' => 'VND',
                'sellerName' => 'Giá BP Thực tế'
            ];
        }
        $schema = $this->renderSquadBuilderJsonLd(
             'https://fcoplayers.com', $page, 'Kho Đội Hình Vừa Tạo FO4 - Trang '.$page.' | FCOplayers',
             'Danh sách các đội hình cầu thủ FC Online (FO4) được người dùng xây dựng và cân lương - Trang '.$page,
             [
                [
                    'name' => 'Trang chủ',
                    'item' => 'https://fcoplayers.com/'
                ],
                [
                    'name' => 'Squad Builder',
                    'item' => 'https://fcoplayers.com/squad-builder'
                ],
                [
                    'name' => 'Đội hình vừa tạo (Trang '.$page.')',
                    'item' => 'https://fcoplayers.com/squad-builder?page='.$page
                ]
            ],
            $squasSche
        );
        $data["schema"] = $schema;
        $tournaments = $this->MTournament->get(['status' => 1]);
        $data["tournaments"] = $tournaments;
        $data['canonical'] = full_path();
        $data['attr_names'] = $this->attr_names();
        $data["tab"] = 4;
        if(!$this->input->get('page')) {
            $data["index"] = 1;
        }
       
        $this->load->view('front-end/person/build_team', $data);
    }

    function renderSquadBuilderJsonLd($baseUrl, $page, $pageName, $pageDescription, $breadcrumbs, $squads) {
        $pageUrl = $baseUrl . '/squad-builder?page=' . $page;
    
        $itemListElement = [];
        foreach ($squads as $index => $squad) {
            $sportsTeam = [
                '@type' => 'SportsTeam',
                'name'  => $squad['name'],
                'url'   => $squad['url'],
            ];
    
            if (!empty($squad['description'])) {
                $sportsTeam['description'] = $squad['description'];
            }
    
            if (!empty($squad['salary'])) {
                $sportsTeam['additionalProperty'] = [
                    [
                        '@type' => 'PropertyValue',
                        'name'  => 'Mức Lương',
                        'value' => $squad['salary']
                    ]
                ];
            }
    
            if (!empty($squad['price'])) {
                $sportsTeam['offers'] = [
                    '@type'         => 'Offer',
                    'priceCurrency' => !empty($squad['priceCurrency']) ? $squad['priceCurrency'] : 'VND',
                    'price'         => (string)$squad['price'],
                    'seller'        => [
                        '@type' => 'Organization',
                        'name'  => !empty($squad['sellerName']) ? $squad['sellerName'] : 'Giá BP Thực tế'
                    ]
                ];
            }
    
            $itemListElement[] = [
                '@type'    => 'ListItem',
                'position' => $index + 1,
                'item'     => $sportsTeam
            ];
        }
    
        $breadcrumbItems = [];
        foreach ($breadcrumbs as $index => $breadcrumb) {
            $breadcrumbItems[] = [
                '@type'    => 'ListItem',
                'position' => $index + 1,
                'name'     => $breadcrumb['name'],
                'item'     => $breadcrumb['item']
            ];
        }
    
        $schema = [
            '@context' => 'https://schema.org',
            '@graph'   => [
                [
                    '@type'       => 'WebPage',
                    '@id'         => $pageUrl . '/#webpage',
                    'url'         => $pageUrl,
                    'name'        => $pageName,
                    'description' => $pageDescription,
                    'breadcrumb'  => [
                        '@id' => $pageUrl . '/#breadcrumb'
                    ],
                    'mainEntity'  => [
                        '@id' => $pageUrl . '/#squadlist'
                    ]
                ],
                [
                    '@type'           => 'BreadcrumbList',
                    '@id'             => $pageUrl . '/#breadcrumb',
                    'itemListElement' => $breadcrumbItems
                ],
                [
                    '@type'           => 'ItemList',
                    '@id'             => $pageUrl . '/#squadlist',
                    'name'            => 'Danh sách Đội hình FC Online - Trang ' . $page,
                    'itemListElement' => $itemListElement
                ]
            ]
        ];
    
        return '<script type="application/ld+json">' .
            json_encode($schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) .
            '</script>';
    }

    public function upgradeCard()
    {
        $request['page'] = 1;
        $request['is_upgrade_card'] = true;
        $request['limit'] = 20;
        $data = $this->getData($request);
        $pageMeta = $this->MPageMeta->getOneBy(['url' => 'nang-cap-the']);
        $data["title"] = !empty($pageMeta) ? $pageMeta->meta_title : '';
        $data["description"] =  !empty($pageMeta) ? $pageMeta->meta_des : '';
        $data["title_content"] = !empty($pageMeta) ? $pageMeta->title_content : '';
        $data["keywords"] =  !empty($pageMeta) ? $pageMeta->keyword : '';
        $data["meta_image"] = !empty($pageMeta) ? base_url($pageMeta->image) : '';
        $data["schema"] = !empty($pageMeta) ? $pageMeta->schema : '';

        $data['canonical'] = full_path();
        $data["tab"] = 5;
        $this->load->view('front-end/card/upgrade_card', $data);
    }

    public function customCard()
    {
        $data = [];
        $data["tab"] = 7;
        $data['traits'] = $this->MTraits->get([]);
        $data['tournaments'] = $this->MTournament->get([]);

        $pageMeta = $this->MPageMeta->getOneBy(['url' => 'custom-card']);
        $data["title"] = !empty($pageMeta) ? $pageMeta->meta_title : '';
        $data["description"] =  !empty($pageMeta) ? $pageMeta->meta_des : '';
        $data["title_content"] = !empty($pageMeta) ? $pageMeta->title_content : '';
        $data["keywords"] =  !empty($pageMeta) ? $pageMeta->keyword : '';
        $data["meta_image"] = !empty($pageMeta) ? base_url($pageMeta->image) : '';
        $data["schema"] = !empty($pageMeta) ? $pageMeta->schema : '';
        $data['canonical'] = full_path();
        $this->load->view('front-end/person/custom_card', $data);
    }

    function generatePlayersSchemas(array $players, array $options = [])
    {
        // ========================
        // 1. BREADCRUMB LIST
        // ========================
        $breadcrumb = [
            "@context" => "https://schema.org",
            "@type" => "BreadcrumbList",
            "itemListElement" => [
                [
                    "@type" => "ListItem",
                    "position" => 1,
                    "name" => "Trang chủ",
                    "item" => "https://fcoplayers.com/"
                ],
                [
                    "@type" => "ListItem",
                    "position" => 2,
                    "name" => "Players",
                    "item" => "https://fcoplayers.com/players"
                ]
            ]
        ];

        // ========================
        // 2. ITEM LIST (LOOP PLAYERS)
        // ========================
        $itemList = [
            "@context" => "https://schema.org",
            "@type" => "ItemList",
            "itemListElement" => []
        ];

        $pos = 1;

        foreach ($players as $p) {
            $itemList["itemListElement"][] = [
                "@type" => "ListItem",
                "position" => $pos++,
                "item" => [
                    "@type" => "Product",
                    "name" => $p["name"],
                    "image" => $p["image"],
                    "url" => $p["url"],
                    "description" => $p["description"],
                    "brand" => [
                        "@type" => "Brand",
                        "name" => "FC Online"
                    ],
                    "offers" => [
                        "@type" => "Offer",
                        "availability" => "https://schema.org/InStock",
                        "price" => $p["price"] ?? "0",
                        "priceCurrency" => "VND"
                    ]
                ]
            ];
        }

        // ========================
        // 3. PRODUCT AGGREGATE (TRANG LIST)
        // ========================
        $productSchema = [
            "@context" => "https://schema.org",
            "@type" => "Product",
            "name" => $options["title"] ?? "Cầu thủ FC Online Garena Việt Nam",
            "description" => $options["description"] ?? "Tra cứu chỉ số, thông tin chi tiết, tìm kiếm và lọc cầu thủ với kho dữ liệu toàn diện nhất cho mọi HLV FC Online.",
            "image" => $options["image"] ?? "https://fcoplayers.com/assets/uploads/pages/1760429078.jpg",
            "brand" => [
                "@type" => "Brand",
                "name" => "FC Online"
            ],
            "offers" => [
                "@type" => "AggregateOffer",
                "url" => "https://fcoplayers.com/players",
                "priceCurrency" => "VND",
                "lowPrice" => (string)($options["min_price"] ?? 0),
                "highPrice" => (string)($options["max_price"] ?? 0),
                "offerCount" => (string)count($players),
                "availability" => "https://schema.org/InStock"
            ]
        ];

        // ========================
        // TRẢ VỀ 3 BOX JSON-LD
        // ========================
        return [
            "breadcrumb" => "<script type=\"application/ld+json\">" .
                json_encode($breadcrumb, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) .
                "</script>",

            "item_list" => "<script type=\"application/ld+json\">" .
                json_encode($itemList, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) .
                "</script>",

            "product" => "<script type=\"application/ld+json\">" .
                json_encode($productSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) .
                "</script>"
        ];
    }

    public function playerDetail($slug) {
        $player = $this->MPlayer->getOneBy(['slug' => $slug]);
        if ($player == null) {
            set_status_header(404);
            return $this->load->view('errors/html/error_404');
        }
        $persons = $this->MPersonTournament->get(['name' => $player->player_name]);
        $teamColor = $this->MTeam->getTeamByPlayer($player->player_id);
        $teamColors = [];
        if(!empty($teamColor)) {
            foreach( $teamColor as $team) {
                $teamColors[] = $team['team_name'];
            }
        }
        $ovr = 0;
        $l_foot = 0;
        $r_foot = 0;
        $pos_name = '';
        $pos_short_name = '';
        foreach($persons as $person) {
            $person['pos_name'] = "";
            if(!empty($person['positions'])) {
              $properties = json_decode($person['positions'], true);
              $propertie = $properties[0]; // Giả sử properties là mảng PHP
              $person['pos_name'] = MPersonBlog::getPosition($propertie['name']);
              $pos_name = $person['pos_name'];
              $pos_short_name = $propertie['name'];
            }
            $tournament = $this->MTournament->getOneBy(["tournament_id" => $person['class_id']]);
            $person['tournament'] = $tournament;
            $country = $this->MCountry->getOneBy(["country_id" => $person['nation_id']]);
            if(!empty($country)) {
              $person['country_name'] = $country->name;
              $person['country_icon'] = "/assets/images/country/".$person['nation_id'].".png";
            }
            $icon_url = '';
            if (!empty($person['club_id'])) {
                $icon_url = "/assets/images/country/" . $person['club_id'] . ".png";
            } 
            $person['icon_clb'] = $icon_url;
            $personArr[] = $person;
            if($person['ovr'] > $ovr) {
                $data["person_max"] = $person;
            }
            $l_foot = $person['l_foot'];
            $r_foot = $person['r_foot'];
        }
        $foot = 'two';
        $textFoot = 'Hai chân';
        $keo = 'Hai chân';
        if ($l_foot > $r_foot) {
            $textFoot = "Chân trái";
            $foot = 'left';
            $keo = 'Kèo Trái';
        } elseif ($r_foot > $l_foot) {
            $textFoot = "Chân phải";
            $foot = 'right';
            $keo = 'Kèo Phải';
        } 
        $breadcrumbs = [
            ["name" => "Trang chủ", "url" => base_url()],
            ["name" => "Database", "url" => base_url()."players"],
            ["name" => "Tiền Đạo (FW)", "url" => base_url()."players?pos=fw"],
            ["name" => $keo, "url" => base_url()."players?foot=".$foot],
            ["name" => $player->player_name, "url" => base_url()."players/".$slug]
        ];
        
        $data["schema"] = '<script type="application/ld+json">'.$this->MPersonTournament->generateBreadcrumbSchema($breadcrumbs).'</script>';
        $data['buildList'] = $this->MPersonTournament->buildList();
        $data["persons"] = $personArr;
        $data["pos_name"] = $pos_name;
        $data["pos_short_name"] = $pos_short_name;
        $data["textFoot"] = $textFoot; 
        $data['foot'] = $foot;
        $data["persons"] = $personArr;
        $data["teamColor"] = $teamColors;
        $pageMeta = $this->MPageMeta->getOneBy(['url' => 'custom-card']);
        $data['player'] = $player;
        $data["title"] = $player->player_name.' FC Online: Chỉ số các mùa giải & Review mới nhất';
        $data["description"] =  'Tra cứu toàn bộ mùa giải của '.$player->player_name.' trong FC Online. Tổng hợp chỉ số OVR, vị trí sở trường, Team Color và so sánh chi tiết các mùa thẻ '.$player->player_name.' mới nhất.';
        $data["title_content"] = !empty($pageMeta) ? $pageMeta->title_content : '';
        $data["keywords"] =  !empty($pageMeta) ? $pageMeta->keyword : '';
        $data["meta_image"] = !empty($pageMeta) ? base_url($pageMeta->image) : '';
        $data['canonical'] = full_path();
        $this->load->view('front-end/person/player_detail', $data);
    }

    public function getSquadPage($page, $perPage, $params = []) {
        $total = $this->Squad_model->getCount($params); // tổng số mục
        $totalPage = ceil($total / $perPage);

        // Tính vị trí mục đầu và cuối trên trang hiện tại
        $firstItem = ($page - 1) * $perPage + 1;
        $lastItem = min($firstItem + $perPage - 1, $total);

        $offset = ($page - 1) * $perPage;
        $params['offset'] = $offset;
        $params['limit'] = $perPage;
        $persons = $this->Squad_model->get($params);
        function pageUrl($p) {
            return '?page=' . $p;
        }
        $previousPageUrl = $page > 1 ? pageUrl($page - 1) : null;
        $nextPageUrl = $page < $totalPage ? pageUrl($page + 1) : null;

        // Tạo danh sách trang sẽ hiển thị
        $pagesToShow = [];

        if ($totalPage <= 5) {
            // Nếu <= 5 trang thì hiển thị hết
            for ($i = 1; $i <= $totalPage; $i++) {
                $pagesToShow[] = $i;
            }
        } else {
            // Luôn hiển thị trang 1
            $pagesToShow[] = 1;

            // Các trang ở giữa
            $start = max(2, $page - 1);
            $end = min($totalPage - 1, $page + 1);

            if ($start > 2) {
                $pagesToShow[] = '...';
            }

            for ($i = $start; $i <= $end; $i++) {
                $pagesToShow[] = $i;
            }

            if ($end < $totalPage - 1) {
                $pagesToShow[] = '...';
            }
            // Luôn hiển thị trang cuối
            $pagesToShow[] = $totalPage;
        }
        $data['squads'] = $persons;
        $data['lastItem'] = $lastItem;
        $data['page'] = $page;
        $data['pagesToShow'] = $pagesToShow; 
        $data['perPage'] = $perPage;
        $data['totalPage'] = $totalPage;
        $data['firstItem'] = $firstItem;
        $data['nextPageUrl'] = $nextPageUrl;
        $data['previousPageUrl'] = $previousPageUrl;
        return $data;
    }
}
