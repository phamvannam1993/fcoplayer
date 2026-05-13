<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Squad extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->helper(['url', 'func_helper', 'images']);
        $this->load->helper(array('form', 'url'));
        $this->load->model(['Squad_model', 'Madmin', 'MPersonTournament', 'MTournament', 'MCountry']);
        $this->load->library('SquadSeo');
    }

    public function save()
    {
        $coach_name   = trim($this->input->post('user_name'));
        $title        = trim($this->input->post('title'));
        $description  = trim($this->input->post('description'));
        $price        = trim($this->input->post('price'));
        $salary       = trim($this->input->post('salary'));
        $formation    = trim($this->input->post('formation'));
        $team_color   = trim($this->input->post('team_color'));
        $has_upgrade  = (int)$this->input->post('has_upgrade');
        $has_tactics  = (int)$this->input->post('has_tactics');
       

        $players_json = $this->input->post('players');
        $players      = json_decode($players_json, true);

        $level_all    = $this->input->post('level_all');
        $bonus = $this->input->post('bonus');
        $isLevel = false;
        if (empty($coach_name) || mb_strlen($coach_name) < 2) {
            echo json_encode([
                'status' => false,
                'message' => 'Tên HLV không hợp lệ'
            ]);
            return;
        }

        if (empty($title) || mb_strlen($title) < 1) {
            echo json_encode([
                'status' => false,
                'message' => 'Tiêu đề tối thiểu 1 ký tự'
            ]);
            return;
        }

        if (!is_array($players) || count($players) < 11) {
            echo json_encode([
                'status' => false,
                'message' => 'Cần đủ 11 cầu thủ'
            ]);
            return;
        }

        if (empty($team_color)) {
            echo json_encode([
                'status' => false,
                'message' => 'Thiếu team color'
            ]);
            return;
        }

        $player_ids = [];
       
        foreach ($players as $p) {
            if (!empty($p['name'])) {
                $player_ids[] = $p['person_id'];
            }
            if($p['level'] > 1) {
                $isLevel = true;
            }
        }

        // Tạo hash từ tên cầu thủ + sơ đồ
        $squad_hash = $this->squadseo->generate_hash($player_ids, $formation.date('d-m-Y H:i:s'));

        $spam_score = $this->squadseo->spam_score($title, $description);

        $word_count = $this->squadseo->count_words($description);

        $type = $this->squadseo->classify(
            $spam_score,
            $word_count,
            $has_upgrade,
            $has_tactics
        );
        $isHero = false;
        $type = 1;
        if($isLevel && $spam_score < 5) {
            $type = 2;
            if($word_count >= 300) {
                $isHero = true;
                $type = 3;
            }
        }
        $meta = $this->squadseo->generate_meta([
            'title'       => $title,
            'description' => $description,
            'formation'   => $formation,
            'team_color'  => $team_color,
            'salary'      => $salary,
            'spam_score'  => $spam_score,
            'player_1'    => $players[0]['name'],
            'player_2'    => $players[1]['name'],
            'coach_name'  => $coach_name
        ]);

        $slug = createSlug($title);
        if ($slug === '') {
            $slug = 'doi-hinh';
        }

        $user_id = $this->Squad_model->getMaxUserId() + 1;
        usort($players, function ($a, $b) {
            return $b['ovr'] <=> $a['ovr'];
        });

        $insert_id = $this->Squad_model->insert([
            'user_id'           => $user_id,
            'user_name'        => $coach_name,
            'squad_hash'        => $squad_hash,
            'title'             => $title,
            'description'       => $description,
            // 'user_raw_title'    => $title,
            // 'user_raw_review'   => $description,
            'spam_score'        => $spam_score,
            'squad_type'        => $type,
            'is_hero_content'   =>  $isHero,
            'slug'              => $slug,
            // 'meta_title'        => $meta['title'],
            // 'meta_description'  => $meta['description'],
            'review_word_count' => $word_count,
            'has_card_upgrade'  => $has_upgrade,
            'has_custom_tactics'=> $has_tactics,
            'salary' => $salary,
            'price'             => preg_replace('/\D/', '', $price),
            'team_color'        => $team_color,
            'players_json' => $players_json,
            'formation'         => $formation,
            'level_all'    => $level_all,
            'bonus'    => $bonus,
            'player_1'          => $players[0]['name'],
            'player_2'          => $players[1]['name'],
        ]);

        $url_data = $this->squadseo->build_url(
            $type,
            $squad_hash,
            $user_id,
            $slug,
            $insert_id
        );

        echo json_encode([
            'status' => true,
            'message' => 'Lưu đội hình thành công',
            'type' => $type,
            'user_squad_id' => $insert_id,
            'spam_score' => $spam_score,
            'url' => $url_data['url'],
            'canonical' => $url_data['canonical']
        ]);
    }

    public function form($id = 0) {
        if (!admin()) { 
            redirect('/admin/login/');
        }
        $data['content'] = '/back-end/squad/form';
        $data['id'] = $id;
        $post = $this->input->post("post");
        if(!empty($post)) {
            try {
                if($id > 0) {
                    $this->Madmin->update("id = $id", $post,"squads");
                }
                redirect('/admin/squad');
            } catch(Exception $ex) {
               echo $ex;
               die;
            }
            
        }
        $post = $this->Madmin->get_by("id=$id", "squads");
        if(empty($post)) {
            redirect('/admin/squad');
        }
        $data["post"] = $post;
        $this->load->view('admin/index', $data);
    }

    public function master($hash) {
        $squad = $this->Squad_model->getOneBy(['squad_hash' => $hash, 'type' => 1]);
        if(empty($squad)) {
            set_status_header(404);
            return $this->load->view('errors/html/error_404');
        }
        $team_color = json_decode($squad->team_color, true);
        $title = 'Đội hình '.implode(',', $team_color).' '.$squad->formation.' - HLV '.$squad->user_name.' | FCO Players.';
        $page = $this->input->get('page') ? $this->input->get('page') : 1;
        $params = [
            'team_color' => json_decode($squad->team_color, true),
            'formation' => $squad->formation,
            'not_id' => $squad->id,
        ];
        $this->Squad_model->increase_view($squad->id);
        $data = $this->getPersonPage($page, 16, $params);
        $data['title'] = $title;
        $data['description'] = 'Tham khảo đội hình '.implode(',', $team_color).' '.$squad->user_name.' mức lương '.$squad->salary.'. Nổi bật với '.$squad->player_1.', '.$squad->player_2.'. Xem chiến thuật chi tiết tại FCO Players.';
        $data['squad'] = $squad;
        $players = json_decode($squad->players_json, true);
        for($i = 0; $i < count($players); $i++) {
            $person_id = $players[$i]['person_id'];
            $cart_id = $i +1;
            $players[$i]['person'] = $this->getDetailPerson($person_id, $cart_id);
        }
        $data['is_detail'] = true;
        $data['players'] = $players;
        $data['squad_id'] = $squad->id;
        $this->load->view('front-end/person/build_team_detail', $data);
    }

    public function custom($slug) {
        $parts = explode('-', $slug);
        if(count($parts) != 2) {
            set_status_header(404);
            return $this->load->view('errors/html/error_404');
        }
        $user_id = $parts[0];
        $squad_hash = $parts[1];
        $squad = $this->Squad_model->getOneBy(['user_id' => $user_id, 'squad_hash' => $squad_hash, 'type' => 2]);
        if(empty($squad)) {
            set_status_header(404);
            return $this->load->view('errors/html/error_404');
        }
        $team_color = json_decode($squad->team_color, true);
        $title = $squad->title.' Team '.implode(', ',  $team_color).'  | FCO Players.';
        $description = $this->limit_chars($squad->description);
        $page = $this->input->get('page') ? $this->input->get('page') : 1;
        $params = [
            'team_color' => json_decode($squad->team_color, true),
            'formation' => $squad->formation,
            'not_id' => $squad->id,
        ];
        $this->Squad_model->increase_view($squad->id);
        $data = $this->getPersonPage($page, 16, $params);
        $data['title'] = $title;
        $data['description'] = $description;
        $data['squad'] = $squad;
        $data['is_detail'] = true;
        $players = json_decode($squad->players_json, true);
        for($i = 0; $i < count($players); $i++) {
            $person_id = $players[$i]['person_id'];
            $cart_id = $i +1;
            $players[$i]['person'] = $this->getDetailPerson($person_id, $cart_id);
        }
        $data['squad_id'] = $squad->id;
        $data['players'] = $players;
        $this->load->view('front-end/person/build_team_detail', $data);
    }

    public function hero($slug) {
        $slugArr = $this->parseSlug($slug);
        $id = $slugArr['id'];
        $slug = $slugArr['slug'];
        $squad = $this->Squad_model->getOneBy(['id' => $id, 'slug' => $slug, 'type' => 3]);
        if(empty($squad)) {
            set_status_header(404);
            return $this->load->view('errors/html/error_404');
        }
        $team_color = json_decode($squad->team_color, true);
        $title = $squad->title.' Team '.implode(',',  $team_color).'  | FCO Players.';
        $description = $this->limit_chars($squad->description);
        $page = $this->input->get('page') ? $this->input->get('page') : 1;
        $params = [
            'team_color' => json_decode($squad->team_color, true),
            'formation' => $squad->formation,
            'not_id' => $squad->id,
        ];
        $this->Squad_model->increase_view($squad->id);
        $data = $this->getPersonPage($page, 16, $params);
        $data['title'] = $title;
        $data['description'] = $description;
        $data['squad'] = $squad;
        $data['is_detail'] = true;
        $players = json_decode($squad->players_json, true);
        for($i = 0; $i < count($players); $i++) {
            $person_id = $players[$i]['person_id'];
            $cart_id = $i +1;
            $players[$i]['person'] = $this->getDetailPerson($person_id, $cart_id);
        }
        $data['squad_id'] = $squad->id;
        $data['players'] = $players;
        $this->load->view('front-end/person/build_team_detail', $data);
    }

    function parseSlug($str)
    {
        $parts = explode('-', $str);

        $id = array_pop($parts); // lấy phần tử cuối
        $slug = implode('-', $parts); // ghép lại slug

        return [
            'id' => (int)$id,
            'slug' => $slug
        ];
    }

    function limit_chars($text, $limit = 150)
    {
        $text = trim($text);

        if (mb_strlen($text, 'UTF-8') <= $limit) {
            return $text;
        }

        return mb_substr($text, 0, $limit, 'UTF-8') . '...';
    }

    function getDetailPerson($person_id, $cart_id) {
        $person = $this->MPersonTournament->getOneBy(['person_id' => $person_id]);
        $person->pos_name = "";
        if(!empty($person->positions)) {
            $properties = json_decode($person->positions, true);
            if(isset($properties[0]['name'])) {
                $propertie = $properties[0];
            } else {
                $propertie = $properties; 
            }
            $person->pos_name = MPersonTournament::getPosition($propertie['name']);
        }
        $person->tournament = $this->MTournament->getOneBy(["tournament_id" => $person->class_id]);
        $person->country = $this->MCountry->getOneBy(["country_id" => $person->nation_id]);
        if(!empty($person->country)) {
            $person->country_name = $person->country->name;
            $person->country_icon = "/assets/images/country/".$person->nation_id.".png";
        }
        $icon_url = '';
        if (!empty($person->club_id)) {
            $icon_url = "/assets/images/country/" . $person->club_id . ".png";
        } 
        $person->position = json_decode($person->position, true);
        if (!empty($person->properties)) {
            $person->properties = json_decode($person->properties, true);
        }
        $person->icon_clb = $icon_url;
        $person->stats = $this->calcPlayerStats($person, $cart_id);
        return $person;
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

    public function getPersonPage($page, $perPage, $params = []) {
        $total = $this->Squad_model->getCount($params); // tổng số mục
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
        $persons = $this->Squad_model->get($params);
      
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

    public function share() {
        // chỉ cho POST
        if ($this->input->method() !== 'post') {
            return $this->output
                ->set_status_header(405)
                ->set_output(json_encode(['success' => false, 'message' => 'Method not allowed']));
        }


        $squad_id = $this->input->post('squad_id');
        $squad = $this->Squad_model->getOneByID($squad_id);
        $share_count = 0;
        if(!empty($squad)) {
            $share_count = (int)$squad->share_count + 1;
            $this->Squad_model->update($squad_id, ['share_count' => $share_count]); 
        }
        return $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode([
                'success' => true,
                'share_count' => $share_count
            ]));
    }


    public function like() {
        // chỉ cho POST
        if ($this->input->method() !== 'post') {
            return $this->output
                ->set_status_header(405)
                ->set_output(json_encode(['success' => false, 'message' => 'Method not allowed']));
        }

        $squad_id = $this->input->post('squad_id');
        $squad = $this->Squad_model->getOneByID($squad_id);
        $like_count = 0;
        if(!empty($squad)) {
            $like_count = (int)$squad->like_count + 1;
            $this->Squad_model->update($squad_id, ['like_count' => $like_count]); 
        }
        return $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode([
                'success' => true,
                'like_count' => $like_count
            ]));
    }

    public function list() {
        $q = $this->input->get('q') ? $this->input->get('q')  : '';
        $boxNew = $this->Squad_model->get(['type' => 1, 'limit' => 16, 'offset' => 0, 'q' => $q]);
        $boxApproved =  $this->Squad_model->get(['type' => 2, 'limit' => 16, 'offset' => 0]);
        $boxView =  $this->Squad_model->get(['type' => 3, 'limit' => 16, 'offset' => 0]);
        $listTopView =  $this->Squad_model->get(['type' => 3, 'limit' => 4, 'offset' => 0]);
        $data['boxNew'] = $boxNew;
        $data['boxTopView'] = $listTopView;
        $data['boxApproved'] = $boxApproved;
        $data['boxView'] = $boxView;
        $total = $this->Squad_model->getCount([]);
        $data["title"] = 'Kho Dữ Liệu Đội Hình Meta FC Online | FCO Players';
        $data["description"] = 'Khám phá ngay danh sách '.$total.' sơ đồ chiến thuật và đội hình tối ưu mức lương FC Online cực cháy do cộng đồng game thủ đánh giá.';
        $data["keywords"] = 'đội hình fo4, chiến thuật fc online, build team color, cân lương fo4';
        
        $topViews = [];
        $verified = [];
        $newSquads = [];
        foreach($boxView as $item) {
            $url = "/squad/" . $item['user_id'] . "-" . $item['squad_hash'];
            if ($item['squad_type'] == 1) {
                $url = "/squad/master/" . $item['squad_hash'];
            } else if ($item['squad_type'] == 3) {
                $url = "/squad-reviews/" . $item['slug'] . "-" . $item['id'];
            }
            $topViews[] = [
                'url' => 'https://fcoplayers.com'.$url,
                'name' => $item['title'],
                'author' => $item['user_name'],
                'views' => $item['view']
            ];
        }

        foreach($boxApproved as $item) {
            $url = "/squad/" . $item['user_id'] . "-" . $item['squad_hash'];
            if ($item['squad_type'] == 1) {
                $url = "/squad/master/" . $item['squad_hash'];
            } else if ($item['squad_type'] == 3) {
                $url = "/squad-reviews/" . $item['slug'] . "-" . $item['id'];
            }
            $verified[] = [
                'url' => 'https://fcoplayers.com'.$url,
                'name' => $item['title'],
                'author' => $item['user_name'],
                'likes' => $item['like_count'],
                'contentRating' => "Editor's Choice"
            ];
        }

        foreach($boxNew as $item) {
            $url = "/squad/" . $item['user_id'] . "-" . $item['squad_hash'];
            if ($item['squad_type'] == 1) {
                $url = "/squad/master/" . $item['squad_hash'];
            } else if ($item['squad_type'] == 3) {
                $url = "/squad-reviews/" . $item['slug'] . "-" . $item['id'];
            }
            $newSquads[] = [
                'url' => 'https://fcoplayers.com'.$url,
                'name' => $item['title'],
                'author' => $item['user_name'],
                'dateCreated' => $item['created_at'],
                'views' => $item['view']
            ];
        }
        $params = [
            'topView' => $topViews,
            'verified' => $verified,
            'newSquads' => $newSquads
        ];
        
        $data['schema'] = $this->renderSquadsSchema($params);

        $this->load->view('front-end/person/squad_list', $data);
    }

    function buildInteractionStatistic(string $actionType, int $count = 0): array
    {
        return [
            "@type" => "InteractionCounter",
            "interactionType" => "https://schema.org/" . $actionType,
            "userInteractionCount" => $count
        ];
    }

    function mapListItems(array $items, callable $extraFieldsCallback): array
    {
        $result = [];

        foreach ($items as $index => $squad) {
            $creativeWork = [
                "@type" => "CreativeWork",
                "url" => $squad['url'] ?? '',
                "name" => $squad['name'] ?? '',
                "author" => [
                    "@type" => "Person",
                    "name" => $squad['author'] ?? ''
                ]
            ];

            $extraFields = $extraFieldsCallback($squad);

            $result[] = [
                "@type" => "ListItem",
                "position" => $index + 1,
                "item" => array_merge($creativeWork, $extraFields)
            ];
        }

        return $result;
    }

    function buildSquadsSchema(array $params = []): array
    {
        $baseUrl = $params['baseUrl'] ?? 'https://fcoplayers.com';
        $pagePath = $params['pagePath'] ?? '/squads';
        $pageName = $params['pageName'] ?? 'Kho Đội Hình FC Online - Lọc Theo Ranking';
        $softwareName = $params['softwareName'] ?? 'FC Online (FIFA Online 4)';

        $topView = $params['topView'] ?? [];
        $verified = $params['verified'] ?? [];
        $newSquads = $params['newSquads'] ?? [];

        $pageUrl = rtrim($baseUrl, '/') . $pagePath;
        $softwareId = rtrim($baseUrl, '/') . '/#software';

        return [
            "@context" => "https://schema.org",
            "@graph" => [
                [
                    "@type" => "SoftwareApplication",
                    "@id" => $softwareId,
                    "name" => $softwareName,
                    "applicationCategory" => "GameApplication"
                ],
                [
                    "@type" => "CollectionPage",
                    "@id" => $pageUrl . '/#webpage',
                    "url" => $pageUrl,
                    "name" => $pageName,
                    "about" => [
                        "@id" => $softwareId
                    ],
                    "mainEntity" => [
                        ["@id" => $pageUrl . '/#top-view'],
                        ["@id" => $pageUrl . '/#verified'],
                        ["@id" => $pageUrl . '/#new-squads']
                    ]
                ],
                [
                    "@type" => "ItemList",
                    "@id" => $pageUrl . '/#top-view',
                    "name" => "Đội Hình FC Online Top View (Được xem nhiều nhất)",
                    "itemListOrder" => "https://schema.org/ItemListOrderDescending",
                    "itemListElement" => $this->mapListItems($topView, function ($squad) {
                        return [
                            "interactionStatistic" => $this->buildInteractionStatistic(
                                "ViewAction",
                                (int)($squad['views'] ?? 0)
                            )
                        ];
                    })
                ],
                [
                    "@type" => "ItemList",
                    "@id" => $pageUrl . '/#verified',
                    "name" => "Đội Hình Meta FC Online Đã Kiểm Duyệt (Verified Meta)",
                    "description" => "Các sơ đồ chiến thuật đã qua đợt thẩm định từ Admin và cao thủ Thách Đấu.",
                    "itemListElement" => $this->mapListItems($verified, function ($squad) {
                        return [
                            "contentRating" => $squad['contentRating'] ?? "Editor's Choice",
                            "interactionStatistic" => $this->buildInteractionStatistic(
                                "LikeAction",
                                (int)($squad['likes'] ?? 0)
                            )
                        ];
                    })
                ],
                [
                    "@type" => "ItemList",
                    "@id" => $pageUrl . '/#new-squads',
                    "name" => "Đội Hình FC Online Mới Cập Nhật",
                    "itemListOrder" => "https://schema.org/ItemListUnordered",
                    "itemListElement" => $this->mapListItems($newSquads, function ($squad) {
                        return [
                            "dateCreated" => $squad['dateCreated'] ?? '',
                            "interactionStatistic" => $this->buildInteractionStatistic(
                                "ViewAction",
                                (int)($squad['views'] ?? 0)
                            )
                        ];
                    })
                ]
            ]
        ];
    }

    function renderSquadsSchema(array $params = []): string
    {
        $schema = $this->buildSquadsSchema($params);

        return '<script type="application/ld+json">' .
            json_encode($schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) .
            '</script>';
    }
    

    public function getSquadApi()
    {
        $page = $this->input->get('page') ? (int)$this->input->get('page') : 1;
        $limit = $this->input->get('limit') ? $this->input->get('limit')  : 16;

        if ($page <= 0) $page = 1;
        if ($limit <= 0 || $limit > 50) $limit = 16;

        $filters = $this->input->get();
        $id = $this->input->get('id') ? $this->input->get('id') : 0;
        if($id > 0) {
            $squad = $this->Squad_model->getOneBy(['id' => $id]);
            if(!empty($squad)) {
                $filters['team_color'] = json_decode($squad->team_color, true);
                $filters['formation'] = $squad->formation;
                $filters['not_id'] = $squad->id;
            }
        }
        try {
            $data = $this->getPersonPage($page, $limit, $filters);

            $response = [
                'success' => true,
                'data' => $data['squads'],
                'pagination' => [
                    'page' => $page,
                    'limit' => $limit
                ]
            ];

        } catch (Exception $e) {

            $response = [
                'success' => false,
                'message' => $e->getMessage()
            ];
        }

        return $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($response));
    }

}

