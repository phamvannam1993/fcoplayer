<?php
error_reporting(1);
defined('BASEPATH') or exit('No direct script access allowed');
class League extends CI_Controller
{
    public function __construct() {
        parent::__construct();
        $this->load->model(['MLeague']);
        $this->load->database();
        $this->load->helper(array('form', 'url'));
        $this->load->helper(['url', 'func_helper', 'images']);
        $this->load->library(['session', 'pagination311', 'upload']);
        if (!admin()) { 
            redirect('/admin/login/');
        }
    }

    public function copyData() {
        $name = $this->input->post("name");
        $id = $this->input->post("id");
        $check = $this->MLeague->getOneBy(["league_id" => $id]);
        if(empty($check) && !empty($name)) {
            $data = [
                "name" => $name,
                "league_id" => $id,
            ];
            $this->MLeague->insert($data);
        }
        echo json_encode(["success" => true]);
    }
}
