<?php
error_reporting(1);
defined('BASEPATH') or exit('No direct script access allowed');
class Traits extends CI_Controller
{
    public function __construct() {
        parent::__construct();
        $this->load->model(['MTraits', 'Madmin']);
        $this->load->database();
        $this->load->helper(array('form', 'url'));
        $this->load->helper(['url', 'func_helper', 'images']);
        $this->load->library(['session', 'pagination311', 'upload']);
        if (!admin()) { 
            redirect('/admin/login/');
        }
    }

    public function form($id = 0) {
        $data['content'] = '/back-end/traits/form';
        $data['id'] = $id;
        $post = $this->input->post("post");
        if(!empty($post)) {
            if($id == 0) {
                $post['created_at'] = date('Y-m-d H:i:s');
            }
            $year =  $this->input->post("year");
            $clubReq =  $this->input->post("club");
            $trait =  $this->input->post("trait");
            if(!empty($trait)) {
                $post = $this->Madmin->get_by("id=$id", "traits");
                $this->MTraitPerson->deleteByPersonId($post['person_id']);
                foreach($trait as $key => $trait_id) {
                    $dataSave = [
                        'trait_id' => $trait_id,
                        'person_id' => $post['person_id']
                    ];
                    $this->MTraitPerson->insert($dataSave);
                }
            }
            $post['updated_at'] = date('Y-m-d H:i:s');
            try {
                if($id > 0) {
                    $this->Madmin->update("id = $id", $post,"traits");
                } else {
                    $this->Madmin->insert($post,'traits');
                }
                redirect('/admin/traits');
            } catch(Exception $ex) {
               echo $ex;
               die;
            }
        }
        if($id > 0) {
            $post = $this->Madmin->get_by("id=$id", "traits");
            $data["post"] = $post;
        }
        $this->load->view('admin/index', $data);
    }

    public function index() {
        $data['title'] = "Danh sách chỉ số ẩn";
        $traits = $this->MTraits->get([]);
        $data['datas'] = $traits;
        $data['content'] = '/back-end/traits/index';
        $this->load->view('admin/index', $data);
    }

    public function copyData() {
        $name = $this->input->post("name");
        $id = $this->input->post("id");
        $check = $this->MTraits->getOneBy(["traits_id" => $id]);
        if(empty($check) && !empty($name)) {
            $data = [
                "name" => $name,
                "traits_id" => $id,
            ];
            $this->MTraits->insert($data);
        }
        echo json_encode(["success" => true]);
    }
}
