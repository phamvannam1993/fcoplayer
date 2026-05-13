<?php
error_reporting(1);
defined('BASEPATH') or exit('No direct script access allowed');
class Account extends CI_Controller
{
    public function __construct() {
        parent::__construct();
        $this->load->model('MAccount');
        $this->load->database();
        $this->load->helper(array('form', 'url'));
        $this->load->helper(['url', 'func_helper', 'images']);
        $this->load->library(['session', 'pagination311', 'upload']);
    }

    public function form($id = 0) {
        $data['content'] = '/back-end/account/form';
        $data['id'] = $id;
        $account = $this->input->post("account");
       
        if(!empty($account)) {
            if($id == 0) {
                $account['created_at'] = date('Y-m-d H:i:s');
            }
            $account['updated_at'] = date('Y-m-d H:i:s');
            try {
                if($id > 0) {
                    $this->MAccount->update($id, $account);
                } else {
                    $this->MAccount->insert($account);
                }
                redirect('/admin/account');
            } catch(Exception $ex) {
               echo $ex;
               die;
            }
            
        }
        if($id > 0) {
            $account = $this->MAccount->getOneByID($id);
            $data["account"] = $account;
        }
        $this->load->view('admin/index', $data);
    }

    public function delete() {
        try {
            $id = $this->input->post("id");
            $this->MAccount->delete($id);
            echo json_encode(["success" => true, "message" => "Xóa thành công"]);
        } catch(\Exception $ex) {
            echo json_encode(["success" => false, "message" => "Xóa thất bại"]);
        }
    }

    public function index() {
        $data['title'] = "Danh sách tài khoản";
        $list = $this->MAccount->get([]);
        $data['list'] = $list;
        $data['content'] = '/back-end/account/index';
        $this->load->view('admin/index', $data);
    }

    public function checkAccount() {
        $code = $this->input->post("code");
        if(empty($code)) {
            echo json_encode(["success" => false, "message" => "Mã nhận quà không tồn tại"]);die;
        }
        $account = $this->MAccount->getOneBy(["code" => $code]);
        if(!$account) {
            echo json_encode(["success" => false, "message" => "Mã nhận quà không tồn tại"]);
        } else {
            echo json_encode(["success" => true, "message" => "Chúc mừng bạn nhận được tài khoản liên quân miễn phí \n Tên tài khoản: ".$account->username." \n Mật khẩu:".$account->password.""]);
        }
    }
}
