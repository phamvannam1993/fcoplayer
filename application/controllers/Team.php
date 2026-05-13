<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Team extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model(['MTeam', 'MTeamColor', 'MTeamColorPlayer', 'MPlayer', 'Madmin', 'MPersonTournament', 'MTournament', 'MClub']);
        $this->load->database();
        $this->load->helper(array('form', 'url'));
        $this->load->helper(['url', 'func_helper', 'images']);
        $this->load->library(['session', 'pagination311', 'upload']);
    }

    public function create() {
        if (!admin()) { 
            redirect('/admin/login/');
        }
        $data['players'] = $this->MTeam->getAllPlayers();
        $data['content'] = '/back-end/team_color/form';
        $data['team'] = null;
        $data['teamPlayersMap'] = []; // [player_id => ct_value]
        $this->load->view('admin/index', $data);
    }

    public function store_ajax() {
        $input = json_decode(trim(file_get_contents('php://input')), true);

        if (!$this->validateTeamPayload($input, $error)) {
            return $this->json(400, ['success'=>false, 'message'=>$error]);
        }

        $teamData = [
            'team_name'   => $input['team_name'],
            'min_players' => (int)$input['min_players'],
        ];

        $playersCT = $input['players_ct']; // [player_id => ct_value]

        $this->db->trans_begin();

        $teamId = $this->MTeam->createTeam($teamData);
        $this->MTeam->addPlayersToTeam($teamId, $playersCT);

        if ($this->db->trans_status() === FALSE) {
            $this->db->trans_rollback();
            return $this->json(500, ['success'=>false, 'message'=>'Lỗi khi tạo team']);
        }

        $this->db->trans_commit();
        return $this->json(200, ['success'=>true, 'team_color_id'=>$teamId]);
    }

    public function form($id = 0) {
        $data['time_post'] = time();
        $data['content'] = '/back-end/team_color/form2';
        $attrNames = $this->MClub->attrNames();
        $data['id'] = $id;
        $data['attrNames'] = $attrNames;

        $club = [];            // rất quan trọng
        $data['attributes'] = [];
        if ($this->input->post()) {

            $attributes = [];

            for ($step = 1; $step <= 4; $step++) {
                $stepData = $this->input->post('step' . $step);
                if (empty($stepData)) continue;

                foreach ($stepData as $key => $value) {
                    $attributes[$step][$key] = is_numeric($value)
                        ? max(0, min(99, intval($value)))
                        : 0;
                }
            }

            // lưu JSON attributes
            $club['attributes_json'] = json_encode($attributes, JSON_UNESCAPED_UNICODE);
            $club['updated_at'] = date('Y-m-d H:i:s');

            if ($id == 0) {
                $club['created_at'] = date('Y-m-d H:i:s');
            }

            try {
                if ($id > 0) {
                    $this->MTeamColor->update($id, $club);
                }
                redirect('/admin/team');
            } catch (Exception $ex) {
                log_message('error', $ex->getMessage());
                show_error('Có lỗi xảy ra khi lưu dữ liệu');
            }
        }
        if ($id > 0) {
            $team = $this->MTeamColor->getOneByID($id);
            $data['team'] = $team;

            if (!empty($team->attributes_json)) {
                $data['attributes'] = json_decode($team->attributes_json, true);
            }
        }

        $this->load->view('admin/index', $data);

    }

    public function edit($teamId) {
        $team = $this->MTeam->getTeam($teamId);
        if (!$team) show_404();
        $data['content'] = '/back-end/team_color/form';
        $data['players'] = $this->MTeam->getAllPlayers();
        $data['team'] = $team;
        $data['teamPlayersMap'] = $this->MTeam->getTeamPlayersMap($teamId);
        $this->load->view('admin/index', $data);
    }

    public function update_ajax($teamId) {
        $team = $this->MTeam->getTeam($teamId);
        if (!$team) return $this->json(404, ['success'=>false, 'message'=>'Team không tồn tại']);

        $input = json_decode(trim(file_get_contents('php://input')), true);

        if (!$this->validateTeamPayload($input, $error)) {
            return $this->json(400, ['success'=>false, 'message'=>$error]);
        }

        $teamData = [
            'team_name'   => $input['team_name'],
            'min_players' => (int)$input['min_players'],
            'description' => isset($input['description']) ? $input['description'] : null
        ];

        $playersCT = $input['players_ct'];

        $this->db->trans_begin();

        $this->MTeam->updateTeam($teamId, $teamData);
        $this->MTeam->syncTeamPlayers($teamId, $playersCT);

        if ($this->db->trans_status() === FALSE) {
            $this->db->trans_rollback();
            return $this->json(500, ['success'=>false, 'message'=>'Lỗi khi cập nhật team']);
        }

        $this->db->trans_commit();
        return $this->json(200, ['success'=>true, 'team_color_id'=>(int)$teamId]);
    }

    private function validateTeamPayload($input, &$error) {
        if (!is_array($input)) { $error = 'Payload không hợp lệ'; return false; }

        $teamName = isset($input['team_name']) ? trim($input['team_name']) : '';
        if ($teamName === '') { $error = 'Thiếu tên team'; return false; }

        if (!isset($input['min_players']) || !is_numeric($input['min_players'])) {
            $error = 'min_players không hợp lệ'; return false;
        }

        if (!isset($input['players_ct']) || !is_array($input['players_ct']) || empty($input['players_ct'])) {
            $error = 'Phải chọn ít nhất 1 cầu thủ'; return false;
        }

        // Validate trùng trong input (ví dụ FE gửi mảng lặp)
        $ids = [];
        foreach ($input['players_ct'] as $pid => $ct) {
            $pid = (int)$pid;
            if ($pid <= 0) { $error = 'player_id không hợp lệ'; return false; }
            if (isset($ids[$pid])) { $error = 'Danh sách cầu thủ bị trùng'; return false; }
            $ids[$pid] = true;

            if ($ct !== '' && $ct !== null && (!is_numeric($ct) || (int)$ct < 0)) {
                $error = 'ct_value không hợp lệ'; return false;
            }
        }

        // Optional: min_players không vượt quá số cầu thủ đã chọn
        if ((int)$input['min_players'] > count($input['players_ct'])) {
            $error = 'min_players không được lớn hơn số cầu thủ đã chọn';
            return false;
        }

        return true;
    }

    private function json($status, $data) {
        $this->output->set_status_header($status);
        $this->output->set_content_type('application/json', 'utf-8');
        $this->output->set_output(json_encode($data));
    }

    public function index() {
        if (!admin()) { 
            redirect('/admin/login/');
        }
        $this->exportData();
        $data['title'] = "Danh sách team color";
        $page = $this->input->get('page') ? $this->input->get('page') : 1; 
        $perPage = $this->input->get('limit') ? $this->input->get('limit') : 50; // số mục mỗi trang
        $search = $this->input->get('search') ? $this->input->get('search') : ""; 
        $total = $this->MTeamColor->getCount(['search' => $search]); // tổng số mục
        $totalPage = ceil($total / $perPage);

        // Tính vị trí mục đầu và cuối trên trang hiện tại
        $firstItem = ($page - 1) * $perPage + 1;
        $lastItem = min($firstItem + $perPage - 1, $total);

        // Tạo URL phân trang
        function pageUrl($p) {
            return '?page=' . $p;
        }
        $offset = ($page - 1) * $perPage;
        $persons = $this->MTeamColor->get(['limit' => $perPage, 'offset' => $offset, 'search' => $search]);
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
        $data['search'] = $search;
        $data['pagesToShow'] = $pagesToShow; 
        $data['perPage'] = $perPage;
        $data['totalPage'] = $totalPage;
        $data['firstItem'] = $firstItem;
        $data['nextPageUrl'] = $nextPageUrl;
        $data['previousPageUrl'] = $previousPageUrl;
        $data['content'] = '/back-end/team_color/index';
        $this->load->view('admin/index', $data);
    }

    public function exportData()
    {
        set_time_limit(0);
        ini_set('memory_limit', '256M');

        $players = $this->MPlayer->get([]);        
        $path = "assets/data/players.json";
        file_put_contents($path, json_encode($players));

        $teamColorPlayer = $this->MTeamColorPlayer->get([]);
        $path = "assets/data/team_color_player.json";
        file_put_contents($path, json_encode($teamColorPlayer));
        $teamColor = $this->MTeamColor->getList([]);
        $path = "assets/data/teamColor.json";
        file_put_contents($path, json_encode($teamColor));
    }

    public function importData() {
        
    }
}
