<?php
error_reporting(1);
defined('BASEPATH') or exit('No direct script access allowed');
class PersonTournament extends CI_Controller
{
    public function __construct() {
        parent::__construct();
        $this->load->model(['MPost', 'MCategory', 'MCountry', 'MTeam', 'MPerson','MPlayer', 'Madmin', 'MPersonTournament', 'MTournament', 'MClub', 'MTraits', 'MTraitPerson']);
        $this->load->database();
        $this->load->helper(array('form', 'url'));
        $this->load->helper(['url', 'func_helper', 'images']);
        $this->load->library(['session', 'pagination311', 'upload']);
    }

    public function form($id = 0) {
        if (!admin()) { 
            redirect('/admin/login/');
        }
        if($this->input->get('version')) {
            $version = $this->input->get('version');
            if($version > 0) {
                $version = $version - 1;
                $this->MPersonTournament->update($id, ['version' => $version]);
            }
            return;
        }
        $data['content'] = '/back-end/person_tournament/form';
        $data['id'] = $id;
        $post = $this->input->post("post");
        if(!empty($post)) {
            if($id == 0) {
                $post['created_at'] = date('Y-m-d H:i:s');
            }
            // $year =  $this->input->post("year");
            // $clubReq =  $this->input->post("club");
            // $trait =  $this->input->post("trait");
            // if(!empty($trait)) {
            //     $post = $this->Madmin->get_by("id=$id", "person_tournaments");
            //     $this->MTraitPerson->deleteByPersonId($post['person_id']);
            //     foreach($trait as $key => $trait_id) {
            //         $dataSave = [
            //             'trait_id' => $trait_id,
            //             'person_id' => $post['person_id']
            //         ];
            //         $this->MTraitPerson->insert($dataSave);
            //     }
            // }
            // $club_info = [];
           
            // for($i = 0; $i < count($year); $i++) {
            //     if(!empty($year[$i])) {
            //         $club = $this->MClub->getOneBy(['club_id' => $clubReq[$i]]);
            //         if(!empty($club)) {
            //             $image_url = '';
            //             if(file_exists('assets/images/clubs/club'.$clubReq[$i].'.png'))  {
            //                 $image_url = '/assets/images/clubs/club'.$clubReq[$i].'.png';
            //             }
            //             $club_info[] = [
            //                 'year' => $year[$i],
            //                 'clb' => $club->name,
            //                 'img_url' => $image_url
            //             ];
            //         }
            //     }
            // }
            // $post['clb_infos'] = json_encode($club_info);
            $post['updated_at'] = date('Y-m-d H:i:s');
            try {
                if($id > 0) {
                    $this->Madmin->update("id = $id", $post,"person_tournaments");
                } else {
                    $this->Madmin->insert($post,'person_tournaments');
                }
                redirect('/admin/person_tournament/form/'.$id);
            } catch(Exception $ex) {
               echo $ex;
               die;
            }
        }
        if($id > 0) {
            $post = $this->Madmin->get_by("id=$id", "person_tournaments");
            $club_infos = json_decode($post['clb_infos'], true);
            $data["club_infos"] = $club_infos;
            $data["clubs"] = $this->MClub->get([]);
            $data["traits"] = $this->MTraits->get([]);
            $data["traitPersons"] = $this->MTraitPerson->get(['person_id' => $post['person_id']]);
            $data["post"] = $post;
        }
        $this->load->view('admin/index', $data);
    }

    public function formClb($id = 0) {
        if (!admin()) { 
            redirect('/admin/login/');
        }
        if($this->input->get('version')) {
            $version = $this->input->get('version');
            if($version > 0) {
                $version = $version - 1;
                $this->MPersonTournament->update($id, ['version' => $version]);
            }
            return;
        }
        $data['content'] = '/back-end/person_tournament/form_clb';
        $data['id'] = $id;
        $post = $this->input->post("post");
        if(!empty($post)) {
            if($id == 0) {
                $post['created_at'] = date('Y-m-d H:i:s');
            }
            $year =  $this->input->post("year");
            $clubReq =  $this->input->post("club");
            $club_info = [];
           
            for($i = 0; $i < count($year); $i++) {
                if(!empty($year[$i])) {
                    $club = $this->MClub->getOneBy(['club_id' => $clubReq[$i]]);
                    if(!empty($club)) {
                        $image_url = '';
                        if(file_exists('assets/images/clubs/club'.$clubReq[$i].'.png'))  {
                            $image_url = '/assets/images/clubs/club'.$clubReq[$i].'.png';
                        }
                        $club_info[] = [
                            'year' => $year[$i],
                            'clb' => $club->name,
                            'img_url' => $image_url
                        ];
                    }
                }
            }
            $post['clb_infos'] = json_encode($club_info);
            $post['updated_at'] = date('Y-m-d H:i:s');
            try {
                if($id > 0) {
                    $post = $this->Madmin->get_by("id=$id", "person_tournaments");
                    $person_name = $post['person_name'];
                    $this->Madmin->update("person_name = '$person_name'", ['clb_infos' => json_encode($club_info)],"person_tournaments");
                } else {
                    $this->Madmin->insert($post,'person_tournaments');
                }
                redirect('/admin/person_tournament/form_clb/'.$id);
            } catch(Exception $ex) {
               echo $ex;
               die;
            }
        }
        if($id > 0) {
            $post = $this->Madmin->get_by("id=$id", "person_tournaments");
            $club_infos = json_decode($post['clb_infos'], true);
            $data["club_infos"] = $club_infos;
            $data["clubs"] = $this->MClub->get([]);
            $data["post"] = $post;
        }
        $this->load->view('admin/index', $data);
    }

    function putFile($file, $folder, $name)
    {
        $time = time();
        if ($file['name'] !== "") {
            $ext = getExtensionFile($file['name']);
            if (empty($ext)) {
                return "";
            }
            $fileName = $time . $ext;
            $config['file_name'] = $fileName;
            $config['upload_path'] = $folder;
            $config['allowed_types'] = '*';
            $this->load->library('upload', $config);
            $this->upload->initialize($config);
            if (!$this->upload->do_upload($name)) {
                $error = array('error' => $this->upload->display_errors());
            }
            return $config['upload_path'] . '/' . $fileName;
        }
        return "";
    }

    public function delete() {
        try {
            $id = $this->input->post("id");
            $this->MPost->delete($id);
            echo json_encode(["success" => true, "message" => "Xóa thành công"]);
        } catch(\Exception $ex) {
            echo json_encode(["success" => false, "message" => "Xóa thất bại"]);
        }
    }

    public function detail($slug) {
        $data['canonical'] = full_path();
        $post = $this->MPost->getOneBy(["slug" => $slug]);
        if(empty($post)) {
            
            set_status_header(404);
            return $this->load->view('errors/html/error_404');
            redirect("/");
        }
        $list = $this->MPost->get([]);
        $data['title'] = $post->title;
        $data["description"] = $post->meta_des;
        $data["keyword"] = $post->keyword;
        $data['post'] = $post;
        $data['categories'] = $list;
        $this->load->view('front-end/person_tournament/detail', $data);
    }

    public function index() {
        if (!admin()) { 
            redirect('/admin/login/');
        }
        $data['title'] = "Danh sách cầu thủ";
        $page = $this->input->get('page') ? $this->input->get('page') : 1; 
        $perPage = $this->input->get('limit') ? $this->input->get('limit') : 100; // số mục mỗi trang
        $class_id = $this->input->get('class_id') ? $this->input->get('class_id') : ""; 
        $search = $this->input->get('search') ? $this->input->get('search') : ""; 
        $total = $this->MPersonTournament->getCount(['q' => $search, 'class_id' => $class_id]); // tổng số mục
        $totalPage = ceil($total / $perPage);

        // Tính vị trí mục đầu và cuối trên trang hiện tại
        $firstItem = ($page - 1) * $perPage + 1;
        $lastItem = min($firstItem + $perPage - 1, $total);

        // Tạo URL phân trang
        function pageUrl($p, $search, $class_id) {
            return '?page=' . $p.'&search='.$search.'&class_id='.$class_id;
        }
        $offset = ($page - 1) * $perPage;
        $persons = $this->MPersonTournament->get(['limit' => $perPage, 'offset' => $offset, 'q' => $search, 'class_id' => $class_id, 'order_by' => 'id']);
        $previousPageUrl = $page > 1 ? pageUrl($page - 1, $search, $class_id) : null;
        $nextPageUrl = $page < $totalPage ? pageUrl($page + 1, $search, $class_id) : null;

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
   
        for($i = 0 ; $i < count($persons); $i++) {
            $mua = $this->MTournament->getOneBy(['tournament_id' => $persons[$i]['class_id']]);
            $persons[$i]['ten_mua'] = $mua->name;
            $persons[$i]['slug'] = $persons[$i]['slug'].'-mua-'.$mua->slug;
            $country = $this->MCountry->getOneBy(["country_id" => $persons[$i]['nation_id']]);
            if(!empty($country)) {
                $persons[$i]['country_name'] = $country->name;
                $persons[$i]['country_icon'] = "/assets/images/country/".$persons[$i]['nation_id'].".png";
            }
            $persons[$i]['pos_name'] = "";
            if (!empty($persons[$i]['position'])) {
                $positions = json_decode($persons[$i]['position'], true);
                foreach($positions as $key => $value) {
                    if(empty($persons[$i]['pos_name'])) {
                        $persons[$i]['pos_name'] =strtoupper($key);
                    }
                }
            }
            // if(empty($persons[$i]['pos_all'])) {
            //     $person = $this->MPerson->getOneBy(['person_id' => $persons[$i]['person_id']]);
            //     $this->MPersonTournament->update($persons[$i]['id'], ['pos_all' => $person->pos_all]);
            // }
        }
        $data['tournament'] =  $this->MTournament->get([]);
        $data['class_id'] = $this->input->get('class_id') ? $this->input->get('class_id') : '';
        $data['datas'] = $persons;
        $data['lastItem'] = $lastItem;
        $data['page'] = $page;
        $data['search'] = $search;
        $data['pagesToShow'] = $pagesToShow; 
        $data['perPage'] = $perPage;
        $data['totalPage'] = $totalPage;
        $data['firstItem'] = $firstItem;
        $data['nextPageUrl'] = $nextPageUrl;
        $data['stat_labels'] = $this->stat_labels();
        $data['previousPageUrl'] = $previousPageUrl;
        $data['content'] = '/back-end/person_tournament/index';
        $this->load->view('admin/index', $data);
    }

    public function updateFoot() {
        $persons = $this->MPersonTournament->getList([]);
        foreach($persons as $person) {
            $l_foot = $person['l_foot'];
            $r_foot = $person['r_foot'];
            $foot = 'two';
            if ($l_foot > $r_foot) {
                $foot = 'left';
            } elseif ($r_foot > $l_foot) {
                $foot = 'right';
            } 
            $this->MPersonTournament->update($person['id'], ['foot' => $foot]);
        }
    }

    function stat_labels() {
        $stat_labels = [
            1443 => 'Tốc độ',
            1444 => 'Sút',
            1445 => 'Chuyền bóng', 
            1446 => 'Rê bóng',
            1447 => 'Phòng thủ',
            1448 => 'Thể chất'
        ];
        return $stat_labels;
    }

    public function sitemap()
    {
        $sql = "SELECT persons.id,persons.name,persons.slug,person_tournament.updated_at FROM persons INNER JOIN person_tournament ON  person_tournament.person_name = persons.name WHERE person_tournament.index = 1 group by slug ORDER BY persons.id ASC ";
        $cate = $this->Madmin->query_sql($sql);
        $count = count($cate);
        $page = ceil($count / 400);
        for ($i = 1; $i <= $page; $i++) {
            $check_page = ($i - 1) * 400;
            $sql_limit = "SELECT persons.id,persons.name,persons.slug,person_tournament.updated_at FROM persons INNER JOIN person_tournament ON  person_tournament.person_name = persons.name WHERE person_tournament.index = 1 group by slug ORDER BY persons.id ASC  LIMIT {$check_page}, 400";
            $tag_limit = $this->Madmin->query_sql($sql_limit);
            $doc = new DOMDocument("1.0", "utf-8");
            $doc->formatOutput = true;
            $r = $doc->createElement("urlset");
            $r->setAttribute("xmlns", "http://www.sitemaps.org/schemas/sitemap/0.9");
            $doc->appendChild($r);
            foreach ($tag_limit as $val) {
                $url = $doc->createElement("url");
                $name = $doc->createElement("loc");
                $name->appendChild($doc->createTextNode(base_url()  .'players/'. $val['slug'].'.html'));
                $url->appendChild($name);
                $changefreq = $doc->createElement("changefreq");
                $changefreq->appendChild($doc->createTextNode('daily'));
                $url->appendChild($changefreq);
                $lastmod = $doc->createElement("lastmod");
                $lastmod->appendChild($doc->createTextNode(date('Y-m-d', strtotime($val['updated_at'])) . 'T07:24:06+00:00'));
                $url->appendChild($lastmod);
                $priority = $doc->createElement("priority");
                $priority->appendChild($doc->createTextNode('0.5'));
                $url->appendChild($priority);
                $r->appendChild($url);
            }
            $name = ($i == 1) ? '' : ("-".($i - 1));
            $name_file = 'cau_thu_fo4' . $name . ".xml";
            $doc->save($name_file);
            $date = date('Y-m-d', time());
            $sql_check = "SELECT * FROM sitemap  WHERE name = '$name_file' ";
            $row = $this->Madmin->query_sql_num($sql_check);
            if ($row == 0) {
                $data_insert = [
                    'name' => $name_file,
                    'time' => $date
                ];
                $insert = $this->Madmin->insert($data_insert, 'sitemap');
                //\/\/\/\/\/\/\/\\
                $sql = "SELECT * FROM sitemap";
                $sitemap = $this->Madmin->query_sql($sql);
                $doc = new DOMDocument("1.0", "utf-8");
                $doc->formatOutput = true;
                $doc->appendChild($doc->createProcessingInstruction('xml-stylesheet', 'type="text/xsl" href="https://niicolabs.org/assets/css/css_sitemap.xsl"'));
                $r = $doc->createElement("sitemapindex");
                $r->setAttribute("xmlns", "http://www.sitemaps.org/schemas/sitemap/0.9");
                $doc->appendChild($r);
                foreach ($sitemap as $key => $val) {
                    $url = $doc->createElement("sitemap");
                    $name = $doc->createElement("loc");
                    $name->appendChild($doc->createTextNode(base_url() . $val['name']));
                    $url->appendChild($name);
                    $lastmod = $doc->createElement("lastmod");
                    $lastmod->appendChild($doc->createTextNode($val['time'] . 'T17:28:31+07:00'));
                    $url->appendChild($lastmod);
                    $r->appendChild($url);
                }
                $doc->save("sitemap.xml");
            }
        }
    }

    public function listUser() {
        ini_set('max_execution_time', 0); // Cho chạy không giới hạn
        set_time_limit(0);
        $person =  $this->MPersonTournament->getList(['limit' => 1000, 'start' => 0]);
        foreach ($person as $per) {
            $id = $per['person_id'];
            if($per['id'] > 756) {
                $this->cloneByUser($per);
            }
            // $cmd = "php index.php worker clone_user {$id} > /dev/null 2>&1 &";
            // exec($cmd);
        }
        // echo json_encode(['data' => $person]);
    }

    public function cloneByUser($person) {
        $url = "https://fo4players.com/icontm-pele-p".$person['person_id'];

        $html = file_get_contents($url);

        libxml_use_internal_errors(true);
        $dom = new DOMDocument();
        $dom->loadHTML($html);
        $xpath = new DOMXPath($dom);
        
        // Lấy <div class="d-flex align-items-center mb-2"> đầu tiên
        $node = $xpath->query("//div[contains(@class, 'align-items-center')]/b")->item(0);
        
        $birthday = $node ? trim($node->textContent) : null;
      

        libxml_use_internal_errors(true);
        $dom = new DOMDocument();
        $dom->loadHTML($html);
        $xpath = new DOMXPath($dom);

        $rows = $xpath->query("//table//tr[position() > 1]"); // bỏ dòng th <th>
        $data = [];

        foreach ($rows as $row) {
            $cols = $row->getElementsByTagName("td");

            if ($cols->length < 2) continue;

            // YEAR
            $year = trim($cols->item(0)->textContent);
            if (!preg_match('/^\d{4}~(\d{4})?$/', $year)) {
                continue; // Không hợp lệ → bỏ
            }
            // CLUB NAME
            $clb = "";
            $span = $cols->item(1)->getElementsByTagName("span")->item(0);
            if ($span) {
                $clb = trim($span->textContent);
            } else {
                $clb = trim($cols->item(1)->textContent);
            }

            // IMG URL
            $img = $cols->item(1)->getElementsByTagName("img")->item(0);
            $img_url = "";

            if ($img) {
                $src = $img->getAttribute("src");

                // Lấy tên file clubXXX.png
                if (preg_match('/club(\d+)\.png/', $src, $m)) {
                    $img_url = "/assets/images/clubs/club" . $m[1] . ".png";
                }
            }

            // CHO MƯỢN
            $cho_muon = trim($cols->item(2)->textContent);

            // Tạo record
            $item = [
                "year" => $year,
                "clb" => $clb,
                "cho_muon" => "",
                "img_url" => $img_url
            ];

            // KEY để lọc trùng chính xác 100%
            $key = $year . "|" . $clb . "|" . $img_url;

            $data[$key] = $item; // tự loại trùng
        }
        $result = [];
        if (preg_match('/^(\d{2})\.(\d{2})\.(\d{4})$/', $birthday, $m)) {
            $result = [
                'bt_day'   => $m[1],
                'bt_month' => $m[2],
                'bt_year'  => $m[3],
            ];
        } 
        $data = array_values($data);
        
        // 🎯 Lấy chỉ số ẩn (traits)
        $traits = [];
        $traitImgs = $xpath->query("//div[contains(text(), 'Chỉ số ẩn')]/following-sibling::div//img");

        // Một số trang có cấu trúc hơi khác → fallback
        if ($traitImgs->length == 0) {
            $traitImgs = $xpath->query("//div[contains(@class, 'd-md-flex')]//img[contains(@src, '/client/img/traits/')]");
        }

        foreach ($traitImgs as $img) {
            $traits[] = [
                'ten' => trim($img->getAttribute('alt')),
                'anh' => trim($img->getAttribute('src')),
            ];
        }
        foreach($traits as $trait) {
            $check = $this->MTraits->getOneBy(['name' => $trait['ten']]);
            if(!empty($check)) {
                $checkExist = $this->MTraitPerson->getOneBy(['trait_id' => $check->traits_id, 'person_id' => $person['person_id']]);
                if(empty($checkExist)) {
                    $this->MTraitPerson->insert(['trait_id' => $check->traits_id, 'person_id' => $person['person_id']]);
                }
            }
        }
        if(!empty($result)) {
            $result['clb_infos'] = json_encode($data);
            $this->MPersonTournament->updateWhere($person['person_id'], $result);
        }
    }

    public function importData() { 
        $data['content'] = '/back-end/person_tournament/import';
        $dataJson = $this->input->post('data_json');
        if(!empty($dataJson)) {
            $dataJsonArr = json_decode($dataJson, true);
            foreach($dataJsonArr as $data) {
                $dataUpdate = [
                    'title' => $data['title'],
                    'meta_des' => $data['desc']
                ];
                $this->MPersonTournament->update($data['id'],$dataUpdate);
            }
            redirect('/admin/person_tournament');
        }
        $this->load->view('admin/index', $data);
    }

    // public function getListTeamColor() {
    //     $clubs = $this->input->post('clubs');
    //     $personNames = $this->input->post('personNames');
    //     $levels = $this->input->post('levels');
    //     $personNames = json_decode($personNames, true);
    //     $clubs = json_decode($clubs, true);
    //     $levels = json_decode($levels, true);
    //     $playerIds = [];
    //     foreach($personNames as $person_name) {
    //         $item = $this->MPlayer->getOneBy(['name' => $person_name]);
    //         if($item) {
    //             $playerIds[] = $item->player_id;
    //         }
    //     }
    //     $countryIds =  $this->input->post('countryIds');
    //     $countryIds = json_decode($countryIds, true);

    //     $countryList =  $this->input->post('countryList');
    //     $countryList = json_decode($countryList, true);
    //     $countryListArr = [];
    //     foreach($countryList as $item) {
    //         $countryListArr[$item['id']][] =  $item['person_name'];
    //     }
    //     $quocGia = [];
    //     $counts = array_count_values($countryIds);
    //     $teamColors = [];
    //     $result = [];
    //     foreach ($counts as $id => $total) {
    //         $result[] = [
    //             'id'    => (int)$id,
    //             'total' => $total
    //         ];
    //     }
      
    //     foreach($result as $res) {
    //         if($res['total'] > 2) {
    //             $countryInfo = $this->MCountry->getOneBy(['country_id' => $res['id']]);
    //             $attributes_json = $countryInfo->attributes_json;
    //             $level = 1;
    //             if($res['total'] >= 6) {
    //                 $level = 2;
    //             }
    //             if($res['total'] >= 8) {
    //                 $level = 3;
    //             }
    //             if($res['total'] >= 11) {
    //                 $level = 4;
    //             }
                
    //             if(!empty($attributes_json)) {
    //                 $attributes_json = json_decode($attributes_json, true);
    //                 $quocGia[] = [
    //                     'name' => $countryInfo->name,
    //                     'level' => $level,
    //                     'icon' => 'https://cdn.nghienfco.com/assets/images/country/'.$res['id'].'.png',
    //                     'data' => $attributes_json[$level],
    //                     'person_names' => $countryListArr[$res['id']],
    //                 ];
    //             }
    //         }
    //     }
    //     foreach($clubs as $club) {
    //         if($club['total'] > 2) {
    //             $clubInfo = $this->MClub->getOneBy(['name' => $club['name']]);
    //             $attributes_json = $clubInfo->attributes_json;
    //             $level = 1;
    //             if($club['total'] >= 6) {
    //                 $level = 2;
    //             }
    //             if($club['total'] >= 8) {
    //                 $level = 3;
    //             }
    //             if($club['total'] >= 11) {
    //                 $level = 4;
    //             }
    //             if(!empty($attributes_json)) {
    //                 $attributes_json = json_decode($attributes_json, true);
    //                 $teamColors[] = [
    //                     'name' => $club['name'],
    //                     'level' => $level,
    //                     'person_names' => $club['person_names'],
    //                     'icon' => 'https://cdn.nghienfco.com/assets/images/clubs/club'.$clubInfo->club_id.'.png',
    //                     'data' => $attributes_json[$level]
    //                 ];
    //             }
    //         }
    //     }
    //     usort($teamColors, function ($a, $b) {
    //         return $b['level'] <=> $a['level'];
    //     });
    //     usort($quocGia, function ($a, $b) {
    //         return $b['level'] <=> $a['level'];
    //     });
    //     $teams = $this->MTeam->getActiveTeams($playerIds);
    //     if(!empty($teams)) {
    //         foreach($teams as $team) {
    //             $attributes_json = $team['attributes_json'];
    //             $attributes_json = json_decode($attributes_json, true);
    //             $teamColors[] = [
    //                 'name' => $team['team_name'],
    //                 'level' => 0,
    //                 'person_names' => explode(', ', $team['player_names']),
    //                 'data' => $attributes_json[1],
    //             ];
    //         }
    //     }
    //     $listLevels = $this->calcHighestTeamRank($levels);
    //     foreach($listLevels as $listLevel) {
    //         $rank = $this->checkRank($listLevel['rank'], $levels);
    //         if(!empty($listLevel) && $rank) {
    //             if($listLevel['rank'] == 'đồng') {
    //                 $teamColors[] = [
    //                     'name' => 'Team color đồng',
    //                     'level' => 0,
    //                     'person_names' => [],
    //                     'data' => [
    //                         'general' => $listLevel['bonus']
    //                     ],
    //                 ];
    //             } else {
    //                 $teamColors[] = [
    //                     'name' => 'Team color '.$listLevel['rank'],
    //                     'level' => $listLevel['step'],
    //                     'person_names' => [],
    //                     'data' => [
    //                         'general' => $listLevel['bonus']
    //                     ],
    //                 ];
    //             }
    //         }
    //     }
    //     foreach($quocGia as $item) {
    //         $teamColors[] = $item;
    //     }
    //     $data['attr_names'] = $this->MClub->attrNames();
    //     $data['teamColors'] = $teamColors;
    //     $this->load->view('front-end/ajax/view_team_color', $data);
    // }

    public function getListTeamColor()
    {
        $clubs       = json_decode($this->input->post('clubs'), true);
        $personNames = json_decode($this->input->post('personNames'), true);
        $levels      = json_decode($this->input->post('levels'), true);
        $countryIds  = json_decode($this->input->post('countryIds'), true);
        $countryList = json_decode($this->input->post('countryList'), true);

        $clubs       = is_array($clubs) ? $clubs : [];
        $personNames = is_array($personNames) ? $personNames : [];
        $levels      = is_array($levels) ? $levels : [];
        $countryIds  = is_array($countryIds) ? $countryIds : [];
        $countryList = is_array($countryList) ? $countryList : [];

        $playerIds  = [];
        $teamColors = [];
        $quocGia    = [];

        foreach ($personNames as $person_name) {
            if (empty($person_name)) {
                continue;
            }

            $item = $this->MPlayer->getOneBy([
                'name' => $person_name,
            ]);

            if (!empty($item) && !empty($item->player_id)) {
                $playerIds[] = $item->player_id;
            }
        }

        $countryListArr = [];

        foreach ($countryList as $item) {
            if (
                !empty($item)
                && isset($item['id'])
                && isset($item['person_name'])
                && $item['id'] !== ''
                && $item['person_name'] !== ''
            ) {
                $countryListArr[$item['id']][] = $item['person_name'];
            }
        }

        if (!empty($countryIds)) {
            $counts = array_count_values($countryIds);

            foreach ($counts as $id => $total) {
                if ($total <= 2) {
                    continue;
                }

                $countryInfo = $this->MCountry->getOneBy([
                    'country_id' => $id,
                ]);

                if (empty($countryInfo) || empty($countryInfo->attributes_json)) {
                    continue;
                }

                $attributes_json = json_decode($countryInfo->attributes_json, true);

                if (!is_array($attributes_json)) {
                    continue;
                }

                $level = $this->getTeamColorLevel($total);

                if (empty($attributes_json[$level])) {
                    continue;
                }

                $quocGia[] = [
                    'name' => !empty($countryInfo->name) ? $countryInfo->name : '',
                    'level' => $level,
                    'icon' => 'https://cdn.nghienfco.com/assets/images/country/' . $id . '.png',
                    'data' => $attributes_json[$level],
                    'person_names' => isset($countryListArr[$id]) ? $countryListArr[$id] : [],
                ];
            }
        }

        foreach ($clubs as $club) {
            if (
                empty($club)
                || empty($club['name'])
                || empty($club['total'])
                || $club['total'] <= 2
            ) {
                continue;
            }

            $clubInfo = $this->MClub->getOneBy([
                'name' => $club['name'],
            ]);

            if (empty($clubInfo) || empty($clubInfo->attributes_json)) {
                continue;
            }

            $attributes_json = json_decode($clubInfo->attributes_json, true);

            if (!is_array($attributes_json)) {
                continue;
            }

            $level = $this->getTeamColorLevel($club['total']);

            if (empty($attributes_json[$level])) {
                continue;
            }

            $teamColors[] = [
                'name' => $club['name'],
                'level' => $level,
                'person_names' => !empty($club['person_names']) ? $club['person_names'] : [],
                'icon' => 'https://cdn.nghienfco.com/assets/images/clubs/club' . $clubInfo->club_id . '.png',
                'data' => $attributes_json[$level],
            ];
        }

        usort($teamColors, function ($a, $b) {
            return $b['level'] <=> $a['level'];
        });

        usort($quocGia, function ($a, $b) {
            return $b['level'] <=> $a['level'];
        });

        if (!empty($playerIds)) {
            $teams = $this->MTeam->getActiveTeams($playerIds);

            if (!empty($teams) && is_array($teams)) {
                foreach ($teams as $team) {
                    if (empty($team['attributes_json'])) {
                        continue;
                    }

                    $attributes_json = json_decode($team['attributes_json'], true);

                    if (!is_array($attributes_json) || empty($attributes_json[1])) {
                        continue;
                    }

                    $teamColors[] = [
                        'name' => !empty($team['team_name']) ? $team['team_name'] : '',
                        'level' => 0,
                        'person_names' => !empty($team['player_names'])
                            ? explode(', ', $team['player_names'])
                            : [],
                        'data' => $attributes_json[1],
                    ];
                }
            }
        }

        $listLevels = $this->calcHighestTeamRank($levels);

        if (!empty($listLevels) && is_array($listLevels)) {
            foreach ($listLevels as $listLevel) {
                if (
                    empty($listLevel)
                    || empty($listLevel['rank'])
                    || !isset($listLevel['bonus'])
                ) {
                    continue;
                }

                $rank = $this->checkRank($listLevel['rank'], $levels);

                if (!$rank) {
                    continue;
                }

                if ($listLevel['rank'] == 'đồng') {
                    $teamColors[] = [
                        'name' => 'Team color đồng',
                        'level' => 0,
                        'person_names' => [],
                        'data' => [
                            'general' => $listLevel['bonus'],
                        ],
                    ];
                } else {
                    $teamColors[] = [
                        'name' => 'Team color ' . $listLevel['rank'],
                        'level' => !empty($listLevel['step']) ? $listLevel['step'] : 0,
                        'person_names' => [],
                        'data' => [
                            'general' => $listLevel['bonus'],
                        ],
                    ];
                }
            }
        }

        foreach ($quocGia as $item) {
            $teamColors[] = $item;
        }

        $data['attr_names'] = $this->MClub->attrNames();
        $data['teamColors'] = $teamColors;

        $this->load->view('front-end/ajax/view_team_color', $data);
    }

    private function getTeamColorLevel($total)
    {
        $total = (int) $total;

        if ($total >= 11) {
            return 4;
        }

        if ($total >= 8) {
            return 3;
        }

        if ($total >= 6) {
            return 2;
        }

        return 1;
    }

    function checkRank($rank, $listLevel) {
        $isRank = false;
        foreach($listLevel as $level) {
            if($rank == 'đồng' && $level >= 2 && $level < 5) {
                $isRank = true;
            }
            if($rank == 'bạc' && $level >= 5 && $level < 8) {
                $isRank = true;
            }
            if($rank == 'vàng' && $level >= 8 && $level < 11) {
                $isRank = true;
            }
            if($rank == 'bạch kim') {
                $isRank = true;
            }
        }
        return $isRank;
    }

    public function insertPlayer() {
        set_time_limit(0);
        ini_set('memory_limit', '256M');
        $persons =  $this->MPersonTournament->get([], 'id, person_name, slug');

        foreach($persons as $person) {
            // $foot = 'two';
            // $l_foot = $person['l_foot'];
            // $r_foot = $person['r_foot'];
            // if ($l_foot > $r_foot) {
            //     $foot = 'left';
            // } elseif ($r_foot > $l_foot) {
            //     $foot = 'right';
            // } 
            // $this->MPersonTournament->update($person['id'],['foot' => $foot]);
            $checkExist = $this->MPlayer->getOneBy(['name' => $person['person_name']]);
            if(empty($checkExist)) {
                $this->MPlayer->insert(['player_name' => $person['person_name'], 'slug' => $person['slug']]);
            } else {
                // $this->MPlayer->update($checkExist->player_id,['slug' => $person['slug']]);
            }
        }
    }

    function calcHighestTeamRank(array $levels): array
    {
        $count = [
            'dong' => count(array_filter($levels, fn($lv) => $lv >= 2)),
            'bac'  => count(array_filter($levels, fn($lv) => $lv >= 5)),
            'vang' => count(array_filter($levels, fn($lv) => $lv >= 8)),
            'bk'   => count(array_filter($levels, fn($lv) => $lv >= 11)),
        ];
    
        $results = [];
    
        // Bạch kim
        if ($count['bk'] >= 8) {
            $results[] = ['rank' => 'bạch kim', 'step' => 2, 'bonus' => 5, 'count' => $count['bk']];
        } elseif ($count['bk'] >= 5) {
            $results[] = ['rank' => 'bạch kim', 'step' => 1, 'bonus' => 4, 'count' => $count['bk']];
        }
    
        // Vàng
        if ($count['vang'] >= 8) {
            $results[] = ['rank' => 'vàng', 'step' => 2, 'bonus' => 4, 'count' => $count['vang']];
        } elseif ($count['vang'] >= 5) {
            $results[] = ['rank' => 'vàng', 'step' => 1, 'bonus' => 3, 'count' => $count['vang']];
        }
    
        // Bạc
        if ($count['bac'] >= 8) {
            $results[] = ['rank' => 'bạc', 'step' => 2, 'bonus' => 3, 'count' => $count['bac']];
        } elseif ($count['bac'] >= 5) {
            $results[] = ['rank' => 'bạc', 'step' => 1, 'bonus' => 1, 'count' => $count['bac']];
        }
    
        // Đồng
        if ($count['dong'] >= 5) {
            $results[] = ['rank' => 'đồng', 'step' => 1, 'bonus' => 1, 'count' => $count['dong']];
        }
    
        return $results;
    }


    public function insertPlayerNew() {
        $dataPlayers = [
            [
                'name_file' => 'pidvgvppnvdm',
                'person_id' => 200000,
                'mua' => '24ucl',
                'class_id' => 1981,
                'nation_id' => 777,
                'l_foot' => 5,
                'r_foot' => 2,
                'postion' => [
                    'st' => 108
                ],
            ],
            [
                'name_file' => 'pidbmdzbpowg',
                'person_id' => 200001,
                'mua' => '24ucl',
                'class_id' => 1981,
                'nation_id' => 710,
                'l_foot' => 5,
                'r_foot' => 5,
                'postion' => [
                    'st' => 105,
                ],
            ],
            [
                'name_file' => 'pidnjqrrlmzb',
                'person_id' => 200002,
                'mua' => '24ucl',
                'class_id' => 1981,
                'nation_id' => 692,
                'l_foot' => 4,
                'r_foot' => 5,
                'postion' => [
                    'cm' => 105,
                    'cdm' => 103
                ],
            ],
            [
                'name_file' => 'pidnjqrrpyvn',
                'person_id' => 200003,
                'mua' => '24ucl',
                'class_id' => 1981,
                'nation_id' => 679,
                'postion' => [
                    'rb' => 106,
                    'cm' => 106,
                    'lb' => 106
                ],
            ],
            [
                'name_file' => 'pidkjvrroobn',
                'person_id' => 200004,
                'mua' => '24ucl',
                'class_id' => 1981,
                'nation_id' => 775,
                'l_foot' => 5,
                'r_foot' => 2,
                'postion' => [
                    'rw' => 108,
                    'lw' => 108
                ],
            ],
            [
                'name_file' => 'pidkjvrrrmld',
                'person_id' => 200005,
                'mua' => '24ucl',
                'class_id' => 1981,
                'nation_id' => 544,
                'l_foot' => 3,
                'r_foot' => 5,
                'postion' => [
                    'cm' => 99,
                    'rm' => 99
                ],
            ],
            [
                'name_file' => 'pidvgmrbjvkq',
                'person_id' => 200006,
                'mua' => 'fac',
                'class_id' => 2067,
                'nation_id' => 710,
                'l_foot' => 3,
                'r_foot' => 5,
                'postion' => [
                    'cdm' => 109,
                    'cb' => 108
                ],
            ],
            [
                'name_file' => 'pidjgpgmgdwa',
                'person_id' => 200007,
                'mua' => 'ws',
                'class_id' => 2013,
                'nation_id' => 679,
                'l_foot' => 4,
                'r_foot' => 5,
                'postion' => [
                    'rm' => 117
                ],
            ],
            [
                'name_file' => 'pidwlljkayv',
                'person_id' => 200008,
                'mua' => 'btb',
                'class_id' => 1361,
                'nation_id' => 849,
                'l_foot' => 5,
                'r_foot' => 4,
                'postion' => [
                    'lb' => 99,
                    'lm' => 98
                ],
            ],
            [
                'name_file' => 'pidwqrrdkoj',
                'person_id' => 200009,
                'mua' => 'coc',
                'class_id' => 1375,
                'nation_id' => 703,
                'l_foot' => 3,
                'r_foot' => 5,
                'postion' => [
                    'rb' => 82
                ],
            ],
            [
                'name_file' => 'pidkpnnbqyo',
                'person_id' => 200010,
                'mua' => 'coc',
                'class_id' => 1375,
                'nation_id' => 860,
                'l_foot' => 3,
                'r_foot' => 5,
                'postion' => [
                    'cb' => 73
                ],
            ],
            [
                'name_file' => 'pidkpnnyjrv',
                'person_id' => 200011,
                'mua' => 'coc',
                'class_id' => 1375,
                'nation_id' => 755,
                'l_foot' => 4,
                'r_foot' => 5,
                'postion' => [
                    'rb' => 72
                ],
            ],
            [
                'name_file' => 'pidmlnnnblp',
                'person_id' => 200012,
                'mua' => 'coc',
                'class_id' => 1375,
                'nation_id' => 767,
                'l_foot' => 3,
                'r_foot' => 5,
                'postion' => [
                    'rb' => 76,
                    'cb' => 77
                ],
            ],
            [
                'name_file' => 'piddvammgdn',
                'person_id' => 200013,
                'mua' => 'coc',
                'class_id' => 1375,
                'nation_id' => 775,
                'l_foot' => 3,
                'r_foot' => 5,
                'postion' => [
                    'rb' => 94
                ],
            ],
            [
                'name_file' => 'pidazbblbnr',
                'person_id' => 200014,
                'mua' => 'coc',
                'class_id' => 1375,
                'nation_id' => 767,
                'l_foot' => 3,
                'r_foot' => 5,
                'postion' => [
                    'lm' => 78
                ],
            ],
            [
                'name_file' => 'piddvaalona',
                'person_id' => 200015,
                'mua' => 'coc',
                'class_id' => 1375,
                'nation_id' => 703,
                'l_foot' => 4,
                'r_foot' => 5,
                'postion' => [
                    'rw' => 75
                ],
            ],
            [
                'name_file' => 'pidzqrojnlz',
                'person_id' => 200016,
                'mua' => 'coc',
                'class_id' => 1375,
                'nation_id' => 710,
                'l_foot' => 4,
                'r_foot' => 5,
                'postion' => [
                    'cdm' => 80,
                    'cm' => 79
                ],
            ],

            [
                'name_file' => 'pidmmggppml',
                'person_id' => 200017,
                'mua' => 'coc',
                'class_id' => 1375,
                'nation_id' => 858,
                'l_foot' => 3,
                'r_foot' => 5,
                'postion' => [
                    'st' => 69,
                    'rm' => 61
                ],
            ],

            [
                'name_file' => 'pidovoqyabm',
                'person_id' => 200018,
                'mua' => '25-live',
                'class_id' => 1578,
                'nation_id' => 678,
                'l_foot' => 3,
                'r_foot' => 5,
                'postion' => [
                    'gk' => 67
                ],
            ],
            [
                'name_file' => 'pidalkkqvdj',
                'person_id' => 200019,
                'mua' => '25-live',
                'class_id' => 1578,
                'nation_id' => 781,
                'l_foot' => 3,
                'r_foot' => 5,
                'postion' => [
                    'cmd' => 72,
                    'cm' => 71
                ],
            ],
            [
                'name_file' => 'pidkoadzyyd',
                'person_id' => 200020,
                'mua' => '25-live',
                'class_id' => 1578,
                'nation_id' => 692,
                'l_foot' => 3,
                'r_foot' => 5,
                'postion' => [
                    'gk' => 44
                ],
            ],

            [
                'name_file' => 'pidnpagoqkz',
                'person_id' => 200021,
                'mua' => '25-live',
                'class_id' => 1578,
                'nation_id' => 686,
                'l_foot' => 3,
                'r_foot' => 5,
                'postion' => [
                    'gk' => 50
                ],
            ],

            [
                'name_file' => 'pidpmzgndzw',
                'person_id' => 200022,
                'mua' => '25-live',
                'class_id' => 1578,
                'nation_id' => 686,
                'l_foot' => 3,
                'r_foot' => 5,
                'postion' => [
                    'gk' => 48
                ],
            ],


            [
                'name_file' => 'pidlzwwryrm',
                'person_id' => 200023,
                'mua' => '25-live',
                'class_id' => 1578,
                'nation_id' => 692,
                'l_foot' => 2,
                'r_foot' => 5,
                'postion' => [
                    'gk' => 59
                ],
            ],

            [
                'name_file' => 'pidnpagvwrq',
                'person_id' => 200024,
                'mua' => '25-live',
                'class_id' => 1578,
                'nation_id' => 666,
                'l_foot' => 5,
                'r_foot' => 3,
                'postion' => [
                    'gk' => 56
                ],
            ],
            [
                'name_file' => 'pidzpdapyvk',
                'person_id' => 200025,
                'mua' => '25-live',
                'class_id' => 1578,
                'nation_id' => 692,
                'l_foot' => 1,
                'r_foot' => 5,
                'postion' => [
                    'gk' => 54
                ],
            ],
            
            [
                'name_file' => 'pidrqppwawz',
                'person_id' => 200026,
                'mua' => '25-live',
                'class_id' => 1578,
                'nation_id' => 710,
                'l_foot' => 2,
                'r_foot' => 5,
                'postion' => [
                    'gk' => 67
                ],
            ],
            
            [
                'name_file' => 'pidalkkklpk',
                'person_id' => 200027,
                'mua' => '25-live',
                'class_id' => 1578,
                'nation_id' => 703,
                'postion' => [
                    'gk' => 66
                ],
            ],
            
            [
                'name_file' => 'pidzpddvypb',
                'person_id' => 200028,
                'mua' => '25-live',
                'l_foot' => 2,
                'r_foot' => 5,
                'class_id' => 1578,
                'nation_id' => 703,
                'postion' => [
                    'gk' => 66
                ],
            ],

            [
                'name_file' => 'pidbbzpvdmn',
                'person_id' => 200029,
                'mua' => 'tt',
                'class_id' => 1380,
                'nation_id' => 692,
                'l_foot' => 5,
                'r_foot' => 3,
                'postion' => [
                    'lwb' => 75,
                    'lb' => 74
                ],
            ],

            [
                'name_file' => 'pidgqnamgmd',
                'person_id' => 200030,
                'mua' => 'tt',
                'class_id' => 1380,
                'nation_id' => 775,
                'l_foot' => 3,
                'r_foot' => 5,
                'postion' => [
                    'st' => 73,
                    'lw' => 74,
                    'rw' => 74,
                    'lm' => 73
                ],
            ],

            [
                'name_file' => 'pidmmlrpqlq',
                'person_id' => 200031,
                'mua' => 'tt',
                'class_id' => 1380,
                'nation_id' => 775,
                'l_foot' => 2,
                'r_foot' => 5,
                'postion' => [
                    'cb' => 76,
                    'rb' => 74,
                ],
            ],

            [
                'name_file' => 'pidrbrwazbq',
                'person_id' => 200032,
                'mua' => 'tb',
                'class_id' => 1381,
                'nation_id' => 775,
                'l_foot' => 3,
                'r_foot' => 5,
                'postion' => [
                    'cm' => 75
                ],
            ],

            [
                'name_file' => 'pidbbzwlong',
                'person_id' => 200033,
                'mua' => 'tb',
                'class_id' => 1381,
                'nation_id' => 775,
                'l_foot' => 5,
                'r_foot' => 3,
                'postion' => [
                    'lm' => 75,
                    'lb' => 69,
                    'cam' => 77
                ],
            ],
            [
                'name_file' => 'pidpjrypdnp',
                'person_id' => 200034,
                'mua' => 'tb',
                'class_id' => 1381,
                'nation_id' => 710,
                'l_foot' => 5,
                'r_foot' => 3,
                'postion' => [
                    'cm' => 81,
                    'cdm' => 81
                ],
            ],

            [
                'name_file' => 'pidwqvbpbbl',
                'person_id' => 200035,
                'mua' => 'tb',
                'class_id' => 1381,
                'nation_id' => 755,
                'l_foot' => 3,
                'r_foot' => 5,
                'postion' => [
                    'st' => 66
                ],
            ],

            [
                'name_file' => 'pidnnrdrppk',
                'person_id' => 200036,
                'mua' => 'tb',
                'class_id' => 1381,
                'nation_id' => 710,
                'l_foot' => 3,
                'r_foot' => 5,
                'postion' => [
                    'st' => 76
                ],
            ],

            [
                'name_file' => 'pidygnywwka',
                'person_id' => 200037,
                'mua' => 'tb',
                'class_id' => 1381,
                'nation_id' => 775,
                'l_foot' => 3,
                'r_foot' => 5,
                'postion' => [
                    'cb' => 77
                ],
            ],

            [
                'name_file' => 'pidpjryyjwz',
                'person_id' => 200037,
                'mua' => 'tb',
                'class_id' => 1381,
                'nation_id' => 710,
                'l_foot' => 3,
                'r_foot' => 5,
                'postion' => [
                    'cb' => 77
                ],
            ],
            
            [
                'name_file' => 'pidnnrwbzgv',
                'person_id' => 200038,
                'mua' => 'tb',
                'class_id' => 1381,
                'nation_id' => 775,
                'l_foot' => 5,
                'r_foot' => 3,
                'postion' => [
                    'cb' => 77
                ],
            ],  
            
            [
                'name_file' => 'pidnpakylyq',
                'person_id' => 200040,
                'mua' => '25-live',
                'class_id' => 1578,
                'nation_id' => 673,
                'l_foot' => 2,
                'r_foot' => 5,
                'postion' => [
                    'gk' => 60
                ],
            ], 

             [
                'name_file' => 'pidaavawobvy',
                'person_id' => 200041,
                'mua' => 'ws',
                'class_id' => 2013,
                'nation_id' => 755,
                'l_foot' => 5,
                'r_foot' => 5,
                'postion' => [
                    'st' => 117
                ],
            ],  
            
            [
                'name_file' => 'pidpkdydqnlv',
                'person_id' => 200042,
                'mua' => 'cu',
                'class_id' => 1902,
                'nation_id' => 775,
                'l_foot' => 3,
                'r_foot' => 5,
                'postion' => [
                    'rb' => 108
                ],
            ],  
            [
                'name_file' => 'pidzroabwnr',
                'person_id' => 200043,
                'mua' => 'spl',
                'class_id' => 1571,
                'nation_id' => 679,
                'l_foot' => 4,
                'r_foot' => 5,
                'postion' => [
                    'rb' => 97,
                    'rwb' => 98
                ],
            ],   
        ];
        $dataPlayers = [
            [
                'name_file' => 'pidwgrglvwl',
                'person_id' => 200044,
                'mua' => 'cc',
                'class_id' => 1768,
                'nation_id' => 800,
                'l_foot' => 5,
                'r_foot' => 3,
                'postion' => [
                    'cb' => 97,
                ],
            ], 
            [
                'name_file' => 'pidkqpwvmnr',
                'person_id' => 200045,
                'mua' => 'boe21',
                'class_id' => 1364,
                'nation_id' => 714,
                'l_foot' => 4,
                'r_foot' => 5,
                'postion' => [
                    'rb' => 95,
                ],
            ], 
            [
                'name_file' => 'pidwojwzymg',
                'person_id' => 200046,
                'mua' => '25-live',
                'class_id' => 1578,
                'nation_id' => 692,
                'l_foot' => 4,
                'r_foot' => 5,
                'postion' => [
                    'gk' => 52,
                ],
            ], 
            [
                'name_file' => 'pidmzqndnojw',
                'person_id' => 200047,
                'mua' => 'ch',
                'class_id' => 2011,
                'nation_id' => 692,
                'l_foot' => 5,
                'r_foot' => 5,
                'postion' => [
                    'rw' => 115,
                    'lw' => 115,
                ],
            ], 
            [
                'name_file' => 'pidjgjzlzmyp',
                'person_id' => 200048,
                'mua' => 'le',
                'class_id' => 1985,
                'nation_id' => 692,
                'l_foot' => 4,
                'r_foot' => 5,
                'postion' => [
                    'lwb' => 110,
                    'lb' => 109,
                    'rb' => 109,
                ],
            ], 
            [
                'name_file' => 'pidwlljdmdp',
                'person_id' => 200049,
                'mua' => 'btb',
                'class_id' => 1361,
                'nation_id' => 703,
                'l_foot' => 3,
                'r_foot' => 5,
                'postion' => [
                    'rb' => 98,
                    'rwb' => 98,
                ],
            ], 
            [
                'name_file' => 'pidyongvjgq',
                'person_id' => 200050,
                'mua' => 'icontm',
                'class_id' => 1764,
                'nation_id' => 699,
                'l_foot' => 5,
                'r_foot' => 5,
                'postion' => [
                    'st' => 118,
                ],
            ], 
        ];
        foreach($dataPlayers as $dataPlayer) {
            $this->insertPlayerBy($dataPlayer);
        }
    }
    public function insertPlayerBy($dataPlayer)
    {
        $data = file_get_contents('assets/data/'.$dataPlayer['name_file'].'.json');
        $json = json_decode($data, true); // $this->rawJson = JSON bạn gửi
        $person_id = $dataPlayer['person_id'];

        $r_foot = $dataPlayer['r_foot'];
        $l_foot = $dataPlayer['l_foot'];
        $foot = 'left';
        if($r_foot == $l_foot) {
            $foot = 'two';
        } else if($r_foot > $l_foot) {
            $foot = 'right';
        }

        $class_id = $dataPlayer['class_id'];
        $mua = $dataPlayer['mua'];
        $nation_id = $dataPlayer['nation_id'];
        $postion = $dataPlayer['postion'];
        /* ================= ATTR ================= */
        $attr = $json['attr'];

        $dataSave = [
            'strength'          => $attr['strength']['value'],          // Sức mạnh
            'stamina'           => $attr['stamina']['value'],           // Thể lực
            'slidingtackle'     => $attr['slidingtackle']['value'],     // Xoạc bóng
            'ballcontrol'       => $attr['ballcontrol']['value'],       // Giữ bóng
            'marking'           => $attr['marking']['value'],           // Kèm người
            'standingtackle'    => $attr['standingtackle']['value'],    // Lấy bóng
            'shortpassing'      => $attr['shortpassing']['value'],      // Chuyền ngắn
            'longpassing'       => $attr['longpassing']['value'],       // Chuyền dài
            'interceptions'     => $attr['interceptions']['value'],     // Cắt bóng
            'vision'            => $attr['vision']['value'],            // Tầm nhìn
            'reactions'         => $attr['reactions']['value'],         // Phản ứng
            'aggression'        => $attr['aggression']['value'],        // Quyết đoán
            'sprintspeed'       => $attr['sprintspeed']['value'],       // Tốc độ
            'acceleration'      => $attr['acceleration']['value'],      // Tăng tốc
            'finishing'         => $attr['finishing']['value'],         // Dứt điểm
            'shotpower'         => $attr['shotpower']['value'],         // Lực sút
            'longshots'         => $attr['longshots']['value'],         // Sút xa
            'positioning'       => $attr['positioning']['value'],       // Chọn vị trí
            'volleys'           => $attr['volleys']['value'],           // Vô lê
            'penalties'         => $attr['penalties']['value'],         // Penalty
            'crossing'          => $attr['crossing']['value'],          // Tạt bóng
            'freekickaccuracy'  => $attr['freekickaccuracy']['value'],  // Đá phạt
            'curve'             => $attr['curve']['value'],             // Sút xoáy
            'dribbling'         => $attr['dribbling']['value'],         // Rê bóng
            'agility'           => $attr['agility']['value'],           // Khéo léo
            'balance'           => $attr['balance']['value'],           // Thăng bằng
            'headingaccuracy'   => $attr['headingaccuracy']['value'],   // Đánh đầu
            'jumping'           => $attr['jumping']['value'],           // Nhảy
            'composure'         => $attr['composure']['value'],         // Bình tĩnh

            'gkdiving'          => $attr['gkdiving']['value'],           // TM đổ người
            'gkhandling'        => $attr['gkhandling']['value'],         // TM bắt bóng
            'gkkicking'         => $attr['gkkicking']['value'],          // TM phát bóng
            'gkreflexes'        => $attr['gkreflexes']['value'],         // TM phản xạ
            'gkpositioning'     => $attr['gkpositioning']['value'],     // TM chọn vị trí
        ];
        $dataSave['nation_id'] = $nation_id;
        /* ================= POSITIONS ================= */
        $positions = [];
        foreach ($json['db']['postlist'] as $pos) {
            if(strtoupper($pos['name']) != 'OVR') {
                $positions[] = [
                    'name'  => strtoupper($pos['name']),
                    'value' => $pos['value'],
                    'slug' => createSlug($pos['name'])
                ];
            }
        }
        $dataSave['positions'] = json_encode($positions, JSON_UNESCAPED_UNICODE);
        $dataSave['position'] = json_encode($postion, JSON_UNESCAPED_UNICODE);
        /* ================= POS ALL ================= */
        $pos_all = [];
        foreach ($json['db']['postlist'] as $pos) {
            $pos_all[strtolower($pos['name'])] = $pos['value'];
        }
        $dataSave['pos_all'] = json_encode($pos_all);

        /* ================= CLUB CAREER ================= */
        $clubInfos = [];
        foreach ($json['db']['clubcareer'] as $career) {
            $clubInfos[] = [
                'year'     => $career['year'],
                'clb'      => $career['teamname'],
                'cho_muon' => $career['loan'] ? 'Cho mượn' : '',
                'img_url'  => ''
            ];
        }
        $dataSave['clb_infos'] = json_encode($clubInfos, JSON_UNESCAPED_UNICODE);

        /* ================= GENERAL INFO ================= */
        $db = $json['db'];

        $dataSave['person_name'] = $db['name'];
        $dataSave['short_name']  = $db['name_short'];
        $dataSave['person_id']   = $person_id;
        $dataSave['bt_day']      = (int)explode('.', $db['birthdate'])[0];
        $dataSave['bt_month']    = (int)explode('.', $db['birthdate'])[1];
        $dataSave['bt_year']     = (int)explode('.', $db['birthdate'])[2];
        $dataSave['class_id']    = $db['year'];
        $dataSave['l_foot']      = $l_foot;
        $dataSave['r_foot']      = $r_foot;
        $dataSave['foot']        = $foot;
        $dataSave['slug']        = createSlug($db['name']);
        $dataSave['ovr']         = $db['pos1val'];
        $dataSave['height']         = $db['height'];
        $dataSave['weight']         = $db['weight'];
        $dataSave['pay']         = $db['salary'];
        $dataSave['skill']       = $db['skill_level'];
        $dataSave['image_url']   = 'ho-so-'. createSlug($db['name']).'-mua-'.$mua.'-fcoplayers.jpg';
      
        $dataSave['class_id']        = $class_id;

        /* ================= GENERAL STATS ================= */
        $dataSave['general_stats'] = json_encode([
            1443 => $db['attrgroup']['data'][0] - 3, // tốc độ
            1444 => $db['attrgroup']['data'][1] - 3,  // sút
            1445 => $db['attrgroup']['data'][2] - 3,  // chuyền
            1446 => $db['attrgroup']['data'][3] - 3,  // rê bóng
            1447 => $db['attrgroup']['data'][4] - 3,  // phòng thủ
            1448 => $db['attrgroup']['data'][5] - 3,  // thể lực
        ]);
        
        /* ================= HIDDEN STATS ================= */
        if(!empty($json['traits'])) {
            $hiddenStats = array_column($json['traits'], 'name');
        } else {
            $hiddenStats = [];
        }
      
        $checkPerson = $this->MPersonTournament->getOneBy(['person_id' =>  $dataSave['person_id']]);
        if(empty($checkPerson)) {
            $this->MPersonTournament->insert($dataSave);
            foreach($hiddenStats as $trait) {
                $data = $this->MTraits->getOneBy(['name' => $trait]);
                if(!empty($data)) {
                    $checkExist = $this->MTraitPerson->getOneBy(['person_id' =>  $dataSave['person_id'], 'trait_id' => $data->trait_id]);
                    if(!empty($checkExist)) {
                        $this->MTraitPerson->insert([
                            'person_id' => $dataSave['person_id'],
                            'trait_id' => $data->trait_id
                        ]);
                    }
                }
            }
        } else {
            $this->MPersonTournament->update($checkPerson->id, $dataSave);
        }
        return [
            'data'        => $dataSave,
            'hiddenStats' => $hiddenStats
        ];
    }
    
}
