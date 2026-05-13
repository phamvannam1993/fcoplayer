<?php
error_reporting(1);
defined('BASEPATH') or exit('No direct script access allowed');
class BuildTeam extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model(['MPerson', 'MQuestion', 'MTournament', 'Squad_model', 'MPlayer', 'MPageMeta', 'MPersonTournament', 'MPersonBlog', 'MPersonInfo', 'MTraits', 'MTraitPerson', 'MCountry', 'MNation', 'MTeam', 'MSkill', 'MLeague', 'Madmin']);
        $this->load->database();
        $this->load->driver('cache', ['adapter' => 'file']); 
        $this->load->helper(array('form', 'url'));
        $this->load->helper(['url', 'func_helper', 'images']);
        $this->load->helper('cookie');
    }

    public function ajaxSearch()
    {
        $params = $this->input->post();
    
        $page  = (int)($params['page'] ?? 1);
        $limit = (int)($params['limit'] ?? 50);
    
        if ($page < 1) $page = 1;
        if ($limit < 1) $limit = 50;
    
        $offset = ($page - 1) * $limit;
    
        $params['limit'] = $limit;
        $params['offset'] = $offset;
    
        // Tạo cache key theo bộ lọc tìm kiếm
        $cacheKey = $this->buildSearchCacheKey($params);
    
        // Thời gian cache: 5 phút
        $cacheTime = 3000;
    
        // Lấy cache
        $persons = $this->cache->get($cacheKey);
    
        if ($persons === false) {
            // Chỉ gọi DB khi chưa có cache
            $persons = $this->MPersonTournament->getFullData($params);
    
            // Lưu cache
            $this->cache->save($cacheKey, $persons, $cacheTime);
        }
    
        foreach ($persons as &$person) {
            $person = $this->mapStatsFast($person);
            $person['pos_name'] = $this->resolvePosition($person);
        }
        unset($person);
    
        $data['persons'] = $persons;
        $data['attr_names'] = $this->attr_names();
        $data['is_buid_team'] = !empty($params['is_buid_team']);
    
        return $this->renderAjax($params, $data);
    }

    private function buildSearchCacheKey($params)
    {
        // Những tham số chỉ ảnh hưởng cách render, không ảnh hưởng dữ liệu DB
        unset(
            $params['is_buid_team'],
            $params['is_list'],
            $params['is_list_player']
        );

        // Nếu CodeIgniter có CSRF token trong POST thì bỏ ra khỏi cache key
        if (isset($this->security)) {
            $csrfName = $this->security->get_csrf_token_name();
            unset($params[$csrfName]);
        }

        // Sắp xếp để cùng bộ lọc luôn ra cùng key
        ksort($params);

        return 'build_team_search_' . md5(json_encode($params, JSON_UNESCAPED_UNICODE));
    }

    private function resolvePosition($person)
    {
        if (empty($person['positions'])) return '';

        $data = json_decode($person['positions'], true);

        if (empty($data[0]['name'])) return '';

        return MPersonTournament::getPosition($data[0]['name']);
    }

    private function renderAjax($params, $data)
    {
        if (!empty($params['is_buid_team'])) {
            return $this->load->view('front-end/person/show_search_person', $data);
        }

        if (!empty($params['is_list'])) {
            echo json_encode($data);
            return;
        }

        if (!empty($params['is_list_player'])) {
            return $this->load->view('front-end/ajax/show_list_player', $data);
        }

        return $this->load->view('front-end/ajax/show_list_person', $data);
    }

    private function mapStatsFast($person)
    {
        if (empty($person['general_stats'])) return $person;

        $stats = json_decode($person['general_stats'], true);

        $map = [
            'toc_do' => 1443,
            'sut' => 1444,
            'chuyen' => 1445,
            're_bong' => 1446,
        ];

        foreach ($map as $key => $index) {
            $person[$key] = ($stats[$index] ?? 0) + 3;
        }

        return $person;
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
}
