<?php
error_reporting(1);
defined('BASEPATH') or exit('No direct script access allowed');
class Club extends CI_Controller
{
    public function __construct() {
        parent::__construct();
        $this->load->model(['MClub','MAccount', 'MLeague', 'MPost']);
        $this->load->database();
        $this->load->helper(array('form', 'url'));
        $this->load->helper(['url', 'func_helper', 'images']);
        $this->load->library(['session', 'pagination311', 'upload']);
        if (!admin()) { 
            redirect('/admin/login/');
        }
    }

    public function form($id = 0) {
        $data['time_post'] = time();
        $data['content'] = '/back-end/club/form';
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
                    $this->MClub->update($id, $club);
                } else {
                    $this->MClub->insert($club);
                }
                redirect('/admin/club');
            } catch (Exception $ex) {
                log_message('error', $ex->getMessage());
                show_error('Có lỗi xảy ra khi lưu dữ liệu');
            }
        }
        if ($id > 0) {
            $club = $this->MClub->getOneByID($id);
            $data['club'] = $club;

            if (!empty($club->attributes_json)) {
                $data['attributes'] = json_decode($club->attributes_json, true);
            }
        }

        $this->load->view('admin/index', $data);

    }

    public function delete() {
        try {
            $id = $this->input->post("id");
            $this->MClub->delete($id);
            echo json_encode(["success" => true, "message" => "Xóa thành công"]);
        } catch(\Exception $ex) {
            echo json_encode(["success" => false, "message" => "Xóa thất bại"]);
        }
    }

    public function index() {
        $data['title'] = "Danh sách câu lạc bộ";
        $page = $this->input->get('page') ? $this->input->get('page') : 1; 
        $perPage = $this->input->get('limit') ? $this->input->get('limit') : 50; // số mục mỗi trang
        $search = $this->input->get('search') ? $this->input->get('search') : ""; 
        $total = $this->MClub->getCount(['search' => $search]); // tổng số mục
        $totalPage = ceil($total / $perPage);

        // Tính vị trí mục đầu và cuối trên trang hiện tại
        $firstItem = ($page - 1) * $perPage + 1;
        $lastItem = min($firstItem + $perPage - 1, $total);

        // Tạo URL phân trang
        function pageUrl($p) {
            return '?page=' . $p;
        }
        $offset = ($page - 1) * $perPage;
        $persons = $this->MClub->get(['limit' => $perPage, 'offset' => $offset, 'search' => $search]);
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
        $data['content'] = '/back-end/club/index';
        $this->load->view('admin/index', $data);
    }
}
