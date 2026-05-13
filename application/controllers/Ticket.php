<?php
error_reporting(1);
defined('BASEPATH') or exit('No direct script access allowed');
class Ticket extends CI_Controller
{
    public function __construct() {
        parent::__construct();
        $this->load->model(['MTicket','MAccount','MPost']);
        $this->load->database();
        $this->load->helper(array('form', 'url'));
        $this->load->helper(['url', 'func_helper', 'images']);
        $this->load->library(['session', 'pagination311', 'upload']);
    }

    public function save() {
        $fullname = $this->input->post("fullname");
        $db01 = $this->input->post("db01");
        $db02 = $this->input->post("db02");
        $zalo = $this->input->post("zalo");
        $dataSave = [
            'db01' => $db01,
            'fullname' => $fullname,
            'db02' => $db02,
            'zalo' => $zalo,
        ];
        try {
            $this->MTicket->insert($dataSave);
        } catch(Exception $ex) {
            return true;
        }
    }

    public function deleteAll() {
        try {
            $this->MTicket->deleteAll();
            redirect('admin/ticket');
        } catch(\Exception $ex) {
            redirect('admin/ticket');
        }
    }
    
    public function index() {
        $data['title'] = "Danh sách Mini Games";
        $list = $this->MTicket->get([]);
        $data['list'] = $list;
        $data['content'] = '/back-end/ticket/index';
        $this->load->view('admin/index', $data);
    }
}
