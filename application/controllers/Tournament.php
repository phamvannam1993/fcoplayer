<?php
error_reporting(1);
defined('BASEPATH') or exit('No direct script access allowed');
class Tournament extends CI_Controller
{
    public function __construct() {
        parent::__construct(); 
        $this->load->model(['MTournament', 'Madmin', 'MPersonTournament', 'MTraits', 'MTraitPerson', 'MCountry', 'MBlog', 'MPersonInfo', 'MPerson', 'MPersonBlog']);
        $this->load->database();
        $this->load->helper(array('form', 'url'));
        $this->load->helper(['url', 'func_helper', 'images']);
        $this->load->library(['session', 'pagination311', 'upload']);
        if (!admin()) { 
            redirect('/admin/login/');
        }
    }


    public function updateTotalPerson() {
        $tournaments = $this->MTournament->get([]);
        foreach($tournaments as $tournament) {
            $totalPerson = $this->MPerson->count_by(['class_id' => $tournament['tournament_id']]);
            $this->MTournament->update($tournament['id'], ['total_person' => $totalPerson]);
        }
    }

    public function form($id = 0) {
        $data['content'] = '/back-end/tournaments/form';
        $data['id'] = $id;
        $post = $this->input->post("post");
        if(!empty($post)) {
            $content = preg_replace('/(<[^>]+) id=".*?"/i', '$1', $post['content']);
            $post['content'] = preg_replace('/(<[^>]+) style=".*?"/i', '$1', $content);
            if($id == 0) {
                $post['created_at'] = date('Y-m-d H:i:s');
            }
            if (isset($_FILES['meta_image']) && $_FILES['meta_image']['name'] !== "") {
                $folder = "assets/uploads/pages";
                $post["meta_image"] = $this->putFile($_FILES["meta_image"], $folder, "meta_image");
            }
            $post['updated_at'] = date('Y-m-d H:i:s');
            try {
                if($id > 0) {
                    $this->Madmin->update("id = $id", $post,"tournaments");
                }
                redirect('/admin/tournaments');
            } catch(Exception $ex) {
               echo $ex;
               die;
            }
            
        }
        if($id > 0) {
            $post = $this->Madmin->get_by("id=$id", "tournaments");
            $data["post"] = $post;
        }
        $this->load->view('admin/index', $data);
    }


    public function index() {
        // $this->copyImage();
        $this->updatePay();

        $data['title'] = "Danh sách mùa giải";
        $types = $this->MTournament->cardType();
        $data['list'] = $this->MTournament->get(['status' => 1]);
        $data['types'] = $types;
        $data['content'] = '/back-end/tournaments/index';
        $this->load->view('admin/index', $data);
    }

    public function updateType() {
        $id = $this->input->post('id');
        $type = $this->input->post('type');
        $this->MTournament->update($id, ['type' => $type]);
        echo json_encode(['success' => true]);
    }

    public function copyImage() {
        set_time_limit(0); // tăng lên 120 giây
        $persons = $this->MPersonTournament->get(['class_id' => 2017]);
        // echo 11;die;
        foreach($persons as $person) {
            // if($person['id'] < 12000) {
            //     continue;
            // }
        //    $data =  $this->buildFo4PlayerSearchUrl($person['person_name'], $person['class_id']);
            
        //    if($data[0]['name'] != $person['person_name']) {
        //         $data = [$data[1]];
        //     } 
        //    $url = $data[0]['thumb'];

        // //     // $url = 'https://cdn.nghienfco.com/assets/images/persons/'.$person['person_id'].'.png';
        //     $saveDir = 'person_news/';
        //     // Tạo thư mục nếu chưa có
        //     if (!is_dir($saveDir)) {
        //         mkdir($saveDir, 0777, true);
        //     }

        //     $foot = 'two';
        //     $l_foot = $person['l_foot'];
        //     $r_foot = $person['r_foot'];
        //     if ($l_foot > $r_foot) {
        //         $foot = 'left';
        //     } elseif ($r_foot > $l_foot) {
        //         $foot = 'right';
        //     } 
        //     $this->MPersonTournament->update($person['id'],['foot' => $foot]);

            $mua = $this->MTournament->getOneBy(['tournament_id' => $person['class_id']]);
            // if(empty($person['slug'])) {
            //     $person['slug'] = createSlug($person['person_name']);
            //     $this->MPersonTournament->update($person['id'], ['slug' => $person['slug']]);
            // }
            // if(empty($person['pos_all'])) { 
            //     $this->MPersonTournament->update($person['id'], ['pos_all' => json_encode($data[0]["pos_all"])]);
            // }
            // Tên file giữ nguyên
            $filename = 'ho-so-'.$person['slug'].'-mua-'.$mua->slug.'-fcoplayers.jpg';
            $this->MPersonTournament->update($person['id'], ['image_url' => $filename]);
            // Đường dẫn lưu file
            // $savePath = $saveDir . $filename;
            // if(!empty($url)) {
            //     // Tải nội dung ảnh
            //     $imageData = file_get_contents($url);

            //     if ($imageData !== false) {
            //         file_put_contents($savePath, $imageData);
            //         $this->MPersonTournament->update($person['id'], ['image_url' => $filename]);
            //     } else {
            //         echo "Không thể tải ảnh từ URL: $url";
            //     }

            // }
        }
    }

    function buildFo4PlayerSearchUrl($name, $seasonId)
    {
        $url = 'https://fo4players.com/tim-kiem'
        . '?ajax=1'
        . '&q=' . urlencode($name)
        . '&class[]=' . (int)$seasonId;
        
        $data = @file_get_contents($url);

        if ($data === false) {
            return null;
        }

        return json_decode($data, true);
    }

    public function updatePay()
    {
        set_time_limit(0);
        ini_set('memory_limit', '256M');
        $players = [
            "Lê Huỳnh Đức",
            "Lê Công Vinh",
            "Nguyễn Hồng Sơn",
            "Nguyễn Anh Đức",
            "Vũ Như Thành"
        ];
        $class = "vnl";
        $class_id = 1512;
        
        // $persons = $this->MPersonTournament->get(['class_id' => 1907]);
        // foreach($persons as $person) {
        //     $fid = $person['id_fifa'];
        //     $uid = str_replace("pid", "", $fid);
        //     $imageUrl = "https://s1.fifaaddict.com/fo4/players/".$uid.".png?20250613";

        //     $saveDir = 'person_news/';
        //     // Tạo thư mục nếu chưa có
        //     if (!is_dir($saveDir)) {
        //         mkdir($saveDir, 0777, true);
        //     }

        //     $slug = $person['slug'];
        //     $mua = $this->MTournament->getOneBy(['tournament_id' => $class_id]);
        //     // Tên file giữ nguyên
        //     $filename = $person['image_url'];
        //     // Đường dẫn lưu file
        //     $savePath = $saveDir . $filename;
        //     if(!empty($imageUrl)) {
        //         // Tải nội dung ảnh
        //         $imageData = file_get_contents($imageUrl);

        //         if ($imageData !== false) {
        //             file_put_contents($savePath, $imageData);
        //         } else {
        //             // echo "Không thể tải ảnh từ URL: $url";
        //         }
        //     }
        // }
        // die;
        foreach($players as $player) {
           
            $person_id = $this->MPersonTournament->getMaxPersonId();
            $person_id = $person_id + 1;
         
            $checkPerson = $this->MPersonTournament->getOneBy(['person_name' =>  $player, 'class_id' =>  $class_id]);
            if(!empty($checkPerson)) {
                $person_id = $checkPerson->person_id;
              
            }
           
            $checkPerson = $this->MPersonTournament->getOneBy(['short_name' =>  $player, 'class_id' =>  $class_id]);
            if(!empty($checkPerson)) {
                $person_id = $checkPerson->person_id;
                continue;
            }
         
            $url = "http://127.0.0.1:3001/search?" . http_build_query([
                'playername' => $player,
                'class'      => $class,
            ]);
            $data = file_get_contents($url);
           
            $dataJson = json_decode($data, true);
   
            if(!empty($dataJson)) {
                $result =  $dataJson["result"];
                if(count($result) > 1) {
                    for($i = 0; $i < count($result); $i++) {
                        if($result[$i]["name"] == $player) {
                            $result = $result[$i];
                        }
                    }
                } else {
                    $result = $result[0];
                }
              
                $postion[$result['pos1']] = $result['pos1val'] - 3;
                if(isset($result['pos2']) && !empty($result['pos2']))  {
                    $postion[$result['pos2']] = $result['pos2val'] - 3;
                }
                if(isset($result['pos3']) && !empty($result['pos3']))  {
                    $postion[$result['pos3']] = $result['pos3val'] - 3;
                }
               
                $uid = 'pid'.$result['uid'];
               
                $url = "http://localhost:3001/player?pid=".$uid;

              
                $dataUid = file_get_contents($url);
              
                $dataUid = json_decode($dataUid, true);
                if(empty($dataUid)) {
                    $dataUid = file_get_contents($url);
              
                    $dataUid = json_decode($dataUid, true);
                }
                if(empty($dataUid)) { 
                    continue;
                }
                $nation_name = $dataUid['db']['nation_name'];
                $country = $this->MCountry->getOneBy(['name' => $nation_name]);
                $nation_id = 0;
                if(!empty($country)) {
                    $nation_id =  $country->country_id;
                } 

                $imageUrl = "https://s1.fifaaddict.com/fo4/players/".$result['uid'].".png?20250613";

                $saveDir = 'person_news/';
                // Tạo thư mục nếu chưa có
                if (!is_dir($saveDir)) {
                    mkdir($saveDir, 0777, true);
                }

                $slug = createSlug($dataUid['db']['name']);
                $mua = $this->MTournament->getOneBy(['tournament_id' => $class_id]);
                // Tên file giữ nguyên
                $filename = 'ho-so-'.$slug.'-mua-'.$mua->slug.'-fcoplayers.jpg';
                // Đường dẫn lưu file
                $savePath = $saveDir . $filename;
                if(!empty($imageUrl)) {
                    // Tải nội dung ảnh
                    $imageData = file_get_contents($imageUrl);
    
                    if ($imageData !== false) {
                        file_put_contents($savePath, $imageData);
                    } else {
                        echo "Không thể tải ảnh từ URL: $url";
                    }
                }

                $foot_pref = $dataUid['db']['foot_pref'];
                $foot_weak = $dataUid['db']['foot_weak'];
                $l_foot = 5;
                $r_foot = 5;
                if($foot_pref == 'left') {
                    $r_foot = $foot_weak;
                } else {
                    $l_foot = $foot_weak;
                }

                $foot = 'two';
                if ($l_foot > $r_foot) {
                    $foot = 'left';
                } elseif ($r_foot > $l_foot) {
                    $foot = 'right';
                } 

                $dataPlayer =  [
                    'person_id' => $person_id,
                    'mua' => $class,
                    'class_id' => $class_id,
                    'nation_id' => $nation_id,
                    'id_fifa' => $uid,
                    'l_foot' => $l_foot,
                    'r_foot' => $r_foot,
                    'foot' => $foot,
                    'slug' => createSlug($dataUid['db']['name']),
                    'postion' => $postion,
                    'image_url' => $filename,
                ]; 
                // $this->updateTrait($dataUid, $dataPlayer);
                $this->insertPlayerBy($dataPlayer, $dataUid);
            }
        }

        die;
        $tournaments = $this->MPersonTournament->get([], 'person_id, pay, pay_new');
        foreach($tournaments as $item) {
            
            $persons = $this->MPersonTournament->get(
                ['class_id' => $item['tournament_id']],
                'person_name, short_name, class_id, id, pay_new, pay'
            );
           
            for($i = 0; $i < count($persons); $i++) {
                if($persons[$i]['pay_new'] > 0) {
                    $is_success = true;
                    if($persons[$i]['pay_new'] != $persons[$i]['pay']) {
                        $is_success = false;
                    }
                    $this->MPersonTournament->update(
                        $persons[$i]['id'],
                        [
                            'is_success' => $is_success
                        ]
                    );
                    unset($persons[$i]);
                }
            }
           
    
            $class = strtolower($item['short_name']);
            $concurrency = 5; // số request song song (NÊN <= 5)
    
            $chunks = array_chunk($persons, $concurrency);
    
            foreach ($chunks as $group) {
    
                $multiHandle = curl_multi_init();
                $curlHandles = [];
    
                foreach ($group as $person) {
    
                    $url = "http://127.0.0.1:3001/search?" . http_build_query([
                        'playername' => $person['short_name'],
                        'class'      => $class,
                    ]);
    
                    $ch = curl_init($url);
                    curl_setopt_array($ch, [
                        CURLOPT_RETURNTRANSFER => true,
                        CURLOPT_TIMEOUT => 20,
                    ]);
    
                    curl_multi_add_handle($multiHandle, $ch);
    
                    $curlHandles[] = [
                        'handle' => $ch,
                        'person' => $person
                    ];
                }
    
                // ===== EXEC MULTI =====
                do {
                    $status = curl_multi_exec($multiHandle, $running);
                    curl_multi_select($multiHandle);
                } while ($running > 0 && $status == CURLM_OK);
    
                // ===== PROCESS RESULT =====
                foreach ($curlHandles as $item) {
    
                    $ch     = $item['handle'];
                    $person = $item['person'];
    
                    $response = curl_multi_getcontent($ch);
                    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    
                    curl_multi_remove_handle($multiHandle, $ch);
                    curl_close($ch);
    
                    if ($httpCode !== 200 || empty($response)) {
                        // log lỗi, KHÔNG die
                        log_message('error', 'NodeJS error: ' . $person['short_name']);
                        continue;
                    }
    
                    $data = json_decode($response, true);
    
                    if (!isset($data['result'][0])) {
                        continue;
                    }
    
                    $pay = (int)($data['result'][0]['salary'] ?? 0);
                    $uid = $data['result'][0]['uid'] ?? null;
    
                    if ($pay > 0 && $uid) {
                        $this->MPersonTournament->update(
                            $person['id'],
                            [
                                'pay_new' => $pay,
                                'id_fifa' => 'pid' . $uid
                            ]
                        );
                    }
                }
    
                curl_multi_close($multiHandle);
            }
        }
        

        echo "DONE";
    }

    public function updateTrait($json, $dataSave) {
        if(!empty($json['traits'])) {
            $hiddenStats = array_column($json['traits'], 'name');
        } else {
            $hiddenStats = [];
        }
      
        foreach($hiddenStats as $trait) {
            $data = $this->MTraits->getOneBy(['name' => $trait]);
            if(!empty($data)) {
                $checkExist = $this->MTraitPerson->getOneBy(['person_id' =>  $dataSave['person_id'], 'trait_id' => $data->traits_id]);
                if(empty($checkExist)) {
                    $this->MTraitPerson->insert([
                        'person_id' => $dataSave['person_id'],
                        'trait_id' => $data->traits_id
                    ]);
                }
            } else {
                $trait_id = $this->MTraits->getMaxTraitId();
                $trait_id = $trait_id + 1;
                $this->MTraits->insert([
                    'name' => $trait,
                    'traits_id' => $trait_id
                ]);
                $this->MTraitPerson->insert([
                    'person_id' => $dataSave['person_id'],
                    'trait_id' => $trait_id
                ]);
            }
        }
    }

    public function insertPlayerBy($dataPlayer, $json)
    {
        // $data = file_get_contents('assets/data/'.$dataPlayer['name_file'].'.json');
        // $json = json_decode($data, true); // $this->rawJson = JSON bạn gửi
        $person_id = $dataPlayer['person_id'];
        $image_url = $dataPlayer['image_url'];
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
        $dataSave['slug'] =  $dataPlayer['slug'];
        $dataSave['id_fifa'] =  $dataPlayer['id_fifa'];
        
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
        $dataSave['image_url'] = $image_url;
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
        // $dataSave['image_url']   = 'ho-so-'. createSlug($db['name']).'-mua-'.$mua.'-fcoplayers.jpg';
      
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
      
        $checkPerson = $this->MPersonTournament->getOneBy(['person_name' =>  $dataSave['person_name'], 'class_id' => $dataSave['class_id']]);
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
