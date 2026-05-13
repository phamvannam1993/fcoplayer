<?php

defined('BASEPATH') or exit('No direct script access allowed');

class AccGames extends CI_Controller
{
    /**
     * Index Page for this controller.
     *
     * Maps to the following URL
     * 		http://example.com/index.php/welcome
     *	- or -
     * 		http://example.com/index.php/welcome/index
     *	- or -
     * Since this controller is set as the default controller in
     * config/routes.php, it's displayed at http://example.com/
     *
     * So any other public methods not prefixed with an underscore will
     * map to /index.php/welcome/<method_name>
     * @see https://codeigniter.com/userguide3/general/urls.html
     */
    public function __construct()
    {
        parent::__construct();
        $this->load->database();
        $this->load->model(['MCategory','MAccount']);
        $this->load->helper(['url', 'func_helper', 'images']);
    }

    public function accgames(){$categories = $this->MCategory->get([]);
      $data['categories'] = $categories;
      $list = $this->MAccount->get([]);
      var_dump($list);
      $data['list'] = $list;
      $this->load->view('front-end/acc_games/index',$data);
    }
  
}