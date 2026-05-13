<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Visitor extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Visitor_model');
        $this->load->library('session');
    }

    public function track()
    {
        // Không đếm lại trong cùng session
        if (!$this->session->userdata('visited')) {

            $data = [
                'ip_address' => $this->input->ip_address(),
                'user_agent' => $this->input->user_agent()
            ];

            $this->Visitor_model->save_visit($data);
            $this->session->set_userdata('visited', true);
        }
    }
}