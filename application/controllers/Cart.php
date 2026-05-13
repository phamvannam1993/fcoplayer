<?php
error_reporting(1);
defined('BASEPATH') or exit('No direct script access allowed');
class Cart extends CI_Controller
{
    public function __construct() {
        parent::__construct();
        $this->load->model(['MOrder','MPersonBlog']);
        $this->load->database();
        $this->load->helper(array('form', 'url'));
        $this->load->helper(['url', 'func_helper', 'images']);
        $this->load->library(['session', 'pagination311', 'upload']);
    } 

    public function addCart() {
        $person_id = $this->input->post('person_id');
        $personInfo = $this->MPersonBlog->getOneBy(['person_id' => $person_id]);
        if(empty($personInfo)) {
            echo json_encode(['success' => false, 'message' => 'Không tồn tại cầu thủ']);die;
        }
        $quantity = $this->input->post('quantity') ? $this->input->post('quantity') : 1;
        $persons = $this->session->userdata('persons');
        $dataPersons = [];
        $isExist = false;
        $total = $quantity;
        if(!empty($persons)) {
            $persons = json_decode($persons, true);
            foreach($persons as $item) {
                if($item['person_id'] == $person_id) {
                    $item['quantity'] =  $item['quantity'] + $quantity;
                    $isExist = true;
                } 
                $dataPersons[] = $item;
                $total = $total + $item['quantity'];
            }
        } 
        if(!$isExist) {
            $dataPersons[] = [
                'quantity' => $quantity,
                'person_id' => $person_id,
                'item' => $personInfo
            ];
        }
       
        $this->session->set_userdata('persons', json_encode($dataPersons));
        echo json_encode(['success' => true, 'data' => $dataPersons, 'total' => $total]);
    }

    public function  getCart() {
        $persons = $this->session->userdata('persons');
        $dataPersons = !empty($persons) ? json_decode($persons, true) : [];
        $total = 0;
        foreach($dataPersons as $item) {
            $total = $item['quantity'] + $total; 
        }
        echo json_encode(['success' => true, 'data' => $dataPersons, 'total' => $total]);
    }

    public function  deleteCart() {
        $person_id = $this->input->post('person_id');
        $persons = $this->session->userdata('persons');
        $persons = !empty($persons) ? json_decode($persons, true) : [];
        $dataPersons = [];
        if(!empty($persons)) {
            foreach($persons as $item) {
                if($item['person_id'] != $person_id) {
                    $dataPersons[] = $item;
                } 
            }
        }
        $total = 0;
        foreach($dataPersons as $item) {
            $total = $item['quantity'] + $total; 
        }
        $this->session->set_userdata('persons', json_encode($dataPersons));
        echo json_encode(['success' => true, 'data' => $dataPersons, 'total' => $total]);
    }

    public function index() {
        $persons = $this->session->userdata('persons');
        $persons = !empty($persons) ? json_decode($persons, true) : [];
        $data = [
            'persons' => $persons
        ];
        $data['title'] = 'Chi tiết thông tin đơn hàng';
        $total = 0;
        foreach( $persons as $person) {
            $total = $total + $person['item']['price']*$person['quantity'];
        }
        $data['discount'] = $total;
        $data['total_all'] = $total - $data['discount'];
        $data['total'] = $total;
        $this->load->view('front-end/cart/index', $data);
    }

    public function payment() {
        $persons = $this->session->userdata('persons');
        $persons = !empty($persons) ? json_decode($persons, true) : [];
        $data = [
            'persons' => $persons
        ];
        $data['title'] = 'Chi tiết thanh toán đơn hàng';
        $total = 0;
        foreach( $persons as $person) {
            $total = $total + $person['item']['price']*$person['quantity'];
        }
        $data['discount'] = $total;
        $data['total_all'] = $total - $data['discount'];
        $data['total'] = $total;
        $this->load->view('front-end/cart/payment', $data);
    }

    public function confirmInfo() {
        $persons = $this->session->userdata('persons');
        $userInfo = $this->session->userdata('user_info');
        $persons = !empty($persons) ? json_decode($persons, true) : [];
        $data = [
            'persons' => $persons
        ];
        $data['title'] = 'Xác nhận thông tin đơn hàng';
        $userInfo =  !empty($userInfo) ? json_decode($userInfo, true) : [];
        if(empty($userInfo)) {
            return redirect('/thanh-toan-don-hang');
        }
        $total = 0;
        foreach( $persons as $person) {
            $total = $total + $person['item']['price']*$person['quantity'];
        }
        $data['discount'] = $total;
        $data['userInfo'] = $userInfo;
        $data['total_all'] = $total - $data['discount'];
        $data['total'] = $total;
        $this->load->view('front-end/cart/confirm_info', $data);
    }

    public function success() { 
        $data = [];
        $data['title'] = 'Hoàn thành đơn hàng';
        $this->session->set_userdata('user_info', '');
        $this->session->set_userdata('persons', '');
        $this->load->view('front-end/cart/success', $data);
    }

    public function addUserInfo() {
        $user_info = $this->input->post('user_info');
        $this->session->set_userdata('user_info', $user_info);
        echo json_encode(['success' => true]);
    }
}