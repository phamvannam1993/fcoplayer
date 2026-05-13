<?php
error_reporting(1);
defined('BASEPATH') or exit('No direct script access allowed');
class Country extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model(['MCountry', 'MPerson','Madmin', 'MClub']);
        $this->load->database();
        $this->load->helper(array('form', 'url'));
        $this->load->helper(['url', 'func_helper', 'images']);
        $this->load->library(['session', 'pagination311', 'upload']);
        if (!admin()) { 
            redirect('/admin/login/');
        }
    }

    public function copyData()
    {
        for ($i = 1000; $i < 2000; $i++) {
            $url = "https://fo4s.com/storage/property/club/club" . $i . ".png";
            if (file_get_contents($url)) {
                $thumb = 'assets/images/country/' . $i . ".png";
                if (!file_exists($thumb)) {
                    file_put_contents($thumb, file_get_contents($url));
                }
            }
        }

        // $name = $this->input->post("name");
        // $id = $this->input->post("id");
        // $url = $this->input->post("url");
        // $check = $this->MCountry->getOneBy(["country_id" => $id]);
        // if(empty($check) && !empty($name)) {
        //     $data = [
        //         "name" => $name,
        //         "country_id" => $id,
        //     ];
        //     $thumb = 'assets/images/country/'.$id.".png";
        //     if(!file_exists($thumb)) {
        //         file_put_contents($thumb, file_get_contents($url));
        //     }
        //     $this->MCountry->insert($data);
        //     echo json_encode(["success" => true]);
        // }
        // echo json_encode(["success" => false]);
    }

    public function form($id = 0) {
        $data['time_post'] = time();
        $data['content'] = '/back-end/country/form';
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
                    $this->MCountry->update($id, $club);
                } else {
                    $this->MCountry->insert($club);
                }
                redirect('/admin/country');
            } catch (Exception $ex) {
                log_message('error', $ex->getMessage());
                show_error('Có lỗi xảy ra khi lưu dữ liệu');
            }
        }
        if ($id > 0) {
            $club = $this->MCountry->getOneByID($id);
            $data['club'] = $club;

            if (!empty($club->attributes_json)) {
                $data['attributes'] = json_decode($club->attributes_json, true);
            }
        }

        $this->load->view('admin/index', $data);

    }

    public function list()
    {
        $data = [];
        $data["tab"] = 3;
        $seo = $this->Madmin->get_by("id = 2", 'urls');
        $data["title"] = $seo['title'];
        $data["description"] = $seo['description'];
        $data["keywords"] = $seo['keyword'];
        $data["index"] = $seo['index'];
        $data["seo"] = $seo;
        $data['canonical'] = full_path();
        $limit = 40;
        $pageCurrent = 1;
        $request["limit"] =  $limit;
        $request["offset"] = ($pageCurrent - 1) * $limit;
        $data["countries"] = $this->MCountry->get($request);
        $total = $this->MCountry->getCount($request);
        $totalPage = ceil($total / $request["limit"]);
        $data["pageCurrent"] = $pageCurrent;
        $data["totalPage"] = $totalPage;
        $this->load->view('front-end/country/list', $data);
    }

    public function search()
    {
        $request = $this->input->post();
        $limit = $this->input->post("limit") ? $this->input->post("limit") : 100;
        $pageCurrent = $this->input->post("page") ? $this->input->post("page") : 1;
        $request["limit"] =  $limit;
        $request["offset"] = ($pageCurrent - 1) * $limit;
        $data["countries"] = $this->MCountry->get($request);
        $total = $this->MCountry->getCount($request);
        $totalPage = ceil($total / $request["limit"]);
        $data["pageCurrent"] = $pageCurrent;
        $data["totalPage"] = $totalPage;
        $this->load->view('front-end/country/view_list_country', $data);
    }

    public function totalPerson()
    {
        $request = $this->input->post();
        $total = $this->MPerson->getCount(["club_id" => $request["id"]]);
        echo json_encode(["total" => $total]);
    }

    public function detail($slug)
    {
        set_status_header(404);
        return $this->load->view('errors/html/error_404');
        $data = [];
        $data["tab"] = 3;
        $country = $this->MCountry->getOneBy(["slug" => $slug]);
        if (empty($country)) {
            
            set_status_header(404);
            return $this->load->view('errors/html/error_404');
            redirect("/");
        }
        $data["country_id"] = $country->country_id; 
        $data["title"] = $country->title;
        $data["description"] = $country->description;
        $data["keywords"] = $country->keyword;
        $data["index"] = $country->index;
        $data['canonical'] = full_path();
        $this->load->view('front-end/person/list', $data);
    }

    public function index() {
        $data['title'] = "Danh sách quốc gia";
        $page = $this->input->get('page') ? $this->input->get('page') : 1; 
        $perPage = $this->input->get('limit') ? $this->input->get('limit') : 50; // số mục mỗi trang
        $search = $this->input->get('search') ? $this->input->get('search') : ""; 
        $total = $this->MCountry->getCount(['search' => $search]); // tổng số mục
        $totalPage = ceil($total / $perPage);

        // Tính vị trí mục đầu và cuối trên trang hiện tại
        $firstItem = ($page - 1) * $perPage + 1;
        $lastItem = min($firstItem + $perPage - 1, $total);

        // Tạo URL phân trang
        function pageUrl($p) {
            return '?page=' . $p;
        }
        $offset = ($page - 1) * $perPage;
        $persons = $this->MCountry->get(['limit' => $perPage, 'offset' => $offset, 'search' => $search]);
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
        $data['content'] = '/back-end/country/index';
        $this->load->view('admin/index', $data);
    }
}
